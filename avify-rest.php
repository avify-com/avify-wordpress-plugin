<?php

class WC_Avify_Rest {
	/**
	 * Endpoint namespace.
	 *
	 * @var string
	 */
	protected $namespace = 'avify/v1';

	/**
	 *
	 */
	public function __construct() {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
	}

	/**
	 * @return void
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/product/categories/(?P<id>[\d]+)',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'avify_v1_products_categories' ),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/attachment',
			array(
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'avify_v1_attachment' ),
				),
			)
		);

		// Namespace `wc-*`: WooCommerce autentica con sus llaves de API (basic auth o consumer_key) las rutas de
		// terceros que empiezan así, igual que el resto de la integración. No usa `avify/v1`, que es público.
		register_rest_route(
			'wc-avify/v1',
			'/orders/(?P<order_id>\d+)/checkout-files/(?P<uploader>\d+)/(?P<file_key>\d+)',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'avify_v1_checkout_file' ),
					'permission_callback' => array( $this, 'checkout_file_permissions_check' ),
				),
			)
		);
	}

	/**
	 * Solo quien se autenticó con llaves de WooCommerce y puede administrar pedidos.
	 *
	 * @return bool
	 */
	public function checkout_file_permissions_check() {
		return current_user_can( 'manage_woocommerce' );
	}

	/**
	 * Archivo subido en el checkout con "Checkout Files Upload for WooCommerce". Desde la 2.4.1 ese plugin lo guarda como
	 * `<pedido>_<n>_<clave>.<aleatorio>.bin` en una carpeta sin acceso directo y solo lo sirve por su propia descarga,
	 * que exige sesión: Avify lo pide por acá y lo guarda en su almacenamiento.
	 *
	 * @param WP_REST_Request $request
	 *
	 * @return WP_Error|WP_REST_Response
	 */
	public function avify_v1_checkout_file( WP_REST_Request $request ) {
		$max_bytes = 5 * 1024 * 1024;
		$order     = wc_get_order( absint( $request['order_id'] ) );
		if ( ! $order ) {
			return new WP_Error( 'avify_order_not_found', 'Pedido no encontrado', array( 'status' => 404 ) );
		}

		$uploader = absint( $request['uploader'] );
		$files    = $order->get_meta( '_alg_checkout_files_upload_' . $uploader );
		$file     = is_array( $files ) ? ( $files[ absint( $request['file_key'] ) ] ?? null ) : null;
		if ( ! is_array( $file ) || empty( $file['tmp_name'] ) ) {
			return new WP_Error( 'avify_file_not_found', 'Archivo no encontrado', array( 'status' => 404 ) );
		}

		$uploads_dir = function_exists( 'alg_get_alg_uploads_dir' )
			? alg_get_alg_uploads_dir( 'checkout_files_upload' )
			: wp_upload_dir()['basedir'] . '/woocommerce_uploads/alg_uploads/checkout_files_upload';
		$base_dir    = realpath( $uploads_dir );
		$path        = realpath( $uploads_dir . '/' . basename( $file['tmp_name'] ) );
		if ( ! $base_dir || ! $path || 0 !== strpos( $path, $base_dir . DIRECTORY_SEPARATOR ) || ! is_file( $path ) ) {
			return new WP_Error( 'avify_file_not_found', 'Archivo no encontrado', array( 'status' => 404 ) );
		}
		if ( filesize( $path ) > $max_bytes ) {
			return new WP_Error( 'avify_file_too_large', 'Archivo demasiado grande', array( 'status' => 413 ) );
		}

		return rest_ensure_response(
			array(
				'name'    => isset( $file['name'] ) ? sanitize_file_name( $file['name'] ) : '',
				'size'    => filesize( $path ),
				'content' => base64_encode( file_get_contents( $path ) ), // phpcs:ignore WordPress.WP.AlternativeFunctions
			)
		);
	}

	//

	/**
	 * @param WP_REST_Request $request
	 *
	 * @return WP_Error|WP_HTTP_Response|WP_REST_Response
	 */
	public function avify_v1_products_categories( WP_REST_Request $request ) {
		$product_id = $request->get_param( 'id' );
		$categories = wp_get_post_terms( $product_id, 'product_cat' );
		if ( empty( $categories ) || is_wp_error( $categories ) ) {
			return new WP_Error( 'no_categories', 'No se encontraron categorías para este producto', [ 'status' => 404 ] );
		}

		$category_tree = [];
		foreach ( $categories as $category ) {
			$category_tree = array_merge( $category_tree, $this->avify_get_category_parents( $category ) );
		}
		$category_tree = array_values( array_unique( $category_tree, SORT_REGULAR ) );

		return rest_ensure_response( $category_tree );
	}

	/**
	 * @param WP_REST_Request $request
	 *
	 * @return WP_Error|WP_HTTP_Response|WP_REST_Response
	 */
	public function avify_v1_attachment( WP_REST_Request $request ) {
		//$attachment_id = $request->get_param( 'id' );
		$jsonRequest = $request->get_json_params();
		$attachment_id = $jsonRequest['id'] ?? '';
		$src         = wp_get_attachment_url( $attachment_id );

		return rest_ensure_response( [
			'src' => $src
		] );
	}

	//

	/**
	 * Return the user data for the given consumer_key.
	 *
	 * @param string $consumer_key Consumer key.
	 * @return stdClass
	 */
	private function get_user_data_by_consumer_key( $consumer_key ) {
		global $wpdb;

		return $wpdb->get_row(
			$wpdb->prepare(
				"
			SELECT key_id, user_id, permissions, consumer_key, consumer_secret, nonces
			FROM {$wpdb->prefix}woocommerce_api_keys
			WHERE consumer_key = %s
		",
				wc_api_hash( sanitize_text_field( $consumer_key ) )
			)
		);
	}

	/**
	 * @return false|mixed
	 */
	private function perform_basic_authentication() {
		$consumer_key      = '';
		$consumer_secret   = '';

		// If the $_GET parameters are present, use those first.
		if ( ! empty( $_GET['consumer_key'] ) && ! empty( $_GET['consumer_secret'] ) ) { // WPCS: CSRF ok.
			$consumer_key    = $_GET['consumer_key']; // WPCS: CSRF ok, sanitization ok.
			$consumer_secret = $_GET['consumer_secret']; // WPCS: CSRF ok, sanitization ok.
		}

		// If the above is not present, we will do full basic auth.
		if ( ! $consumer_key && ! empty( $_SERVER['PHP_AUTH_USER'] ) && ! empty( $_SERVER['PHP_AUTH_PW'] ) ) {
			$consumer_key    = $_SERVER['PHP_AUTH_USER']; // WPCS: CSRF ok, sanitization ok.
			$consumer_secret = $_SERVER['PHP_AUTH_PW']; // WPCS: CSRF ok, sanitization ok.
		}

		// Stop if don't have any key.
		if ( ! $consumer_key || ! $consumer_secret ) {
			return false;
		}

		// Get user data.
		$user = $this->get_user_data_by_consumer_key( $consumer_key );
		if ( empty( $user ) ) {
			return false;
		}

		// Validate user secret.
		if ( ! hash_equals( $user->consumer_secret, $consumer_secret ) ) { // @codingStandardsIgnoreLine
			return false;
		}

		return $user->user_id;
	}

	/**
	 * @param $category
	 *
	 * @return array
	 */
	private function avify_get_category_parents( $category ) {
		$hierarchy = [];
		while ( $category ) {
			$hierarchy[] = [
				'id'          => $category->term_id,
				'name'        => $category->name,
				'slug'        => $category->slug,
				'parent'      => $category->parent,
				'description' => $category->description,
			];
			if ( $category->parent == 0 ) {
				break;
			}
			$category = get_term( $category->parent, 'product_cat' );
		}

		return array_reverse( $hierarchy );
	}
}

new WC_Avify_Rest();