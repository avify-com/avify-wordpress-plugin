=== Avify ===
Contributors: juanescobar06, tubipapilla, jupagar77
Tags: avify, checkout, orders, payment gateway, woocommerce
Requires at least: 5.6
Tested up to: 7.0
Stable tag: 1.4.3
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Connect your WooCommerce account to Avify and send all your orders to one centralized inventory.

== Description ==

[Avify is a platform that gives you a WhatsApp CRM](https://avify.com/?utm_source=WP.PLUGIN.PAGE&utm_medium=LINK.WEB), an online store (or connection to an existing one), and a point of sale system for physical stores, all in one place. 

By using [Avify](https://avify.com/?utm_source=WP.PLUGIN.PAGE&utm_medium=LINK.WEB), SMBs do not have to worry about maintaining inventory control manually since all sales channels affect a single centralized inventory. 

With our technology you can receive orders and payments coming from WordPress and merge them with any other one coming from social media interaction like Instagram, Facebook or WhatsApp. You can connect your logistics, payment and billing services so that any order that enters the business can process shipping price calculations, payment or transfer receipts, and receipts or invoices automatically.

With our plugin you will be able to sync orders and online payments in WooCommerce via Avify Integration. Also, you can connect multiple card payment systems and [Avify](https://avify.com/?utm_source=WP.PLUGIN.PAGE&utm_medium=LINK.WEB) displays them at your checkout.

Contact your dedicated support channel to get your API Key and the ID of your store.

= Multiple currencies =
Process payments and display prices in USD, CRC, MXN.

= Current version features =
* Customer data and card encryption.
* Processing of payments in USD or CRC.
* Sandbox testing.
* Synchronize orders

Do you want to know more about Avify? Please visit our [website](https://avify.com/?utm_source=WP.PLUGIN.PAGE&utm_medium=LINK.WEB) and find out what we can do.

== Frequently Asked Questions ==

= Does Avify generate the order in WooCommerce? =

No, Avify only updates WooCommerce inventory. All orders including WooCommerce orders are managed from [Avify.](https://avify.com/?utm_source=WP.PLUGIN.PAGE&utm_medium=LINK.WEB)

= Does Avify charge commissions for orders? =

No, we do not have any charge for orders. Avify only charges a monthly subscription for its use and the value of the subscription varies depending on the plan each business chooses.

To know more about [Avify](https://avify.com/?utm_source=WP.PLUGIN.PAGE&utm_medium=LINK.WEB) subscription plans visit [avify.com/pricing](http://avify.com/pricing)

= Where can I find my dedicated support channel? =

When you sign up for a monthly subscription, our customer success department will provide you a personal support channel to attend any request you have.

== Installation ==

* Make sure that you have at least PHP Version 7.4 and [WooCommerce](https://wordpress.org/plugins/woocommerce/) installed.
* Upload the plugin zip file in Plugins > Add New > Upload Plugin > Choose the zip file and click "Install Now".
* Enable the plugin under Woocommerce > Settings > Payments.
* Press the "Manage" button and add your provided Store ID and Client Secret.
* To connect the orders enable in the avify dashboard Integrations > Woocommerce
== Changelog ==

### 1.4.3

* Authenticated REST endpoint (WooCommerce API keys) so Avify can read the files uploaded at checkout with "Checkout Files Upload for WooCommerce" 2.4.1+, which no longer serves them by direct URL

= 1.4.2 =

* Fix orphan SKU cleanup tool to also clear stale WooCommerce product lookup table entries, including SKUs still held by trashed products

= 1.4.1 =

* Add delete orphan SKUs tool

= 1.4.0 =

* Fix compatibility errors

= 1.3.9 =

* Tested up to: 7.0
* Minimum PHP version: 7.4
* Block external refunds via REST API for orders paid with Tilopay

= 1.3.8 =

* Add country selector for phone input

= 1.3.7 =

* Avoid sending orders emails and stock reduction on orders coming from Avify

= 1.3.6 =

* Tested up to: 6.7.2

= 1.3.5 =

* Disable auth check on Avify REST

= 1.3.4 =

* Avify product categories REST endpoint

= 1.3.3 =

* Fix subtotal visual error on checkout page

= 1.3.2 =

* Add attachment src REST endpoint
* Fix tax total error when prices include tax setting is enabled

= 1.3.1 =

* Allow user to customize state,city,district labels
* Allow user to make zip code optional

= 1.3.0 =

* Fix loader UX
* Allow user to customize loader asset
* Allow user to customize buttons color

= 1.2.9 =

* Fix custom options critical error

= 1.2.8 =

* Send full address on rates calculation

= 1.2.7 =

* Fix pickup error on empty address

= 1.2.6 =

* Fix loaders errors

= 1.2.5 =

* Manage regions selectors.

= 1.2.4 =

* Avify checkout show multiple totals.

= 1.2.3 =

* Avify checkout hide woo summary on success.

= 1.2.2 =

* Avify checkout allow hide city field fix.

= 1.2.1 =

* Avify checkout allow hide city field.

= 1.2.0 =

* Avify checkout fixes.

= 1.1.9 =

Avify checkout fix payments.

= 1.1.8 =

* Avify checkout fix city error.

= 1.1.7 =

* Avify checkout visual fixes.

= 1.1.6 =

* Avify checkout visual updates.

= 1.1.5 =

* Avify checkout bug fixing.

= 1.1.4 =

* Avify checkout bug fixing.

= 1.1.3 =

* WordPress 6.3.1.

= 1.1.2 =

* Avify checkout.

= 1.1.1 =

* Remove cache shipping.

= 1.1.0 =

* Fix configurable products custom option pricing.

= 1.0.9 =

* Add max width and height for image custom option.
* Add missing spanish translations.

= 1.0.8 =

* Add support to Avify custom options.

= 1.0.7 =

* Fix locked bug.

= 1.0.6 =

* Upgrade tested up to.

= 1.0.5 =

* Fix package bug.

= 1.0.4 =

* Improve Avify rates collect.

= 1.0.3 =

* Remove avify url as default value.

= 1.0.2 =

* Fixed bug when updating status of failed orders.

= 1.0.1 =

* Fixed minor bug with localization.

= 1.0.0 =

* Get shipping options from Avify
* Sincronize orders from woocommerce to Avify
* Process payments through our [Avify PHP Client Library](https://packagist.org/packages/avify/avify-php-client).
* Custom card payment form.
* Error handling with custom error messages.
* Plugin localization: en_US (by default) and es_CR.
* Gateway's custom settings: API mode, API version, store ID and client secret.
* Sandbox testing capability.

