<?php
/**
 * Generated stub declarations for woocommerce-services 3.7.8.
 * @see https://github.com/woocommerce/php-stubs
 */

namespace {
    class WC_Connect_Account_Settings
    {
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $settings_store;
        /**
         * @var WC_Connect_Payment_Methods_Store
         */
        protected $payment_methods_store;
        public function __construct(\WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Payment_Methods_Store $payment_methods_store)
        {
        }
        public function get()
        {
        }
    }
    abstract class WC_Connect_API_Client
    {
        const API_VERSION = \WOOCOMMERCE_CONNECT_SERVER_API_VERSION;
        const SIFT_CONFIG_TRANSIENT_KEY = 'wc_connect_sift_configuration';
        /**
         * @var WC_Connect_Services_Validator
         */
        protected $validator;
        /**
         * @var WC_Connect_Loader
         */
        protected $wc_connect_loader;
        /**
         * Time limit in seconds for the requests an admin waits on when a label screen loads.
         * If the server is too slow, the screen carries on with what the store has saved.
         *
         * @var int
         */
        private const LABEL_SCREEN_REQUEST_TIMEOUT = 10;
        /**
         * Whether the heartbeat in is_alive_cached() already failed in this page request.
         *
         * @var bool
         */
        private $is_alive_failed_in_request = \false;
        public function __construct(\WC_Connect_Service_Schemas_Validator $validator, \WC_Connect_Loader $wc_connect_loader)
        {
        }
        /**
         * Requests the available services for this site from the WooCommerce Tax Server
         *
         * @return array|WP_Error
         */
        public function get_service_schemas()
        {
        }
        /**
         * Validates the settings for a given service with the WooCommerce Tax Server
         *
         * @param $service_slug
         * @param $service_settings
         *
         * @return bool|WP_Error
         */
        public function validate_service_settings($service_slug, $service_settings)
        {
        }
        /**
         * Build the server's expected contents array, for rates requests.
         *
         * @param $package Package provided to WC_Shipping_Method::calculate_shipping()
         *
         * @return array|WP_Error {
         *      @type float $height Product height.
         *      @type float $width Product width.
         *      @type float $length Product length.
         *      @type int $product_id Product ID (or Variation ID).
         *      @type int $quantity Quantity of product in shipment.
         *      @type float $weight Product weight.
         * }
         */
        public function build_shipment_contents($package)
        {
        }
        /**
         * Gets shipping rates (for checkout) from the WooCommerce Tax Server
         *
         * @param $services All settings for all services we want rates for
         * @param $package Package provided to WC_Shipping_Method::calculate_shipping()
         * @param $custom_boxes array of custom boxes definitions (objects)
         * @param $predefined_boxes array of enabled predefined box IDs (strings)
         *
         * @return object|WP_Error
         */
        public function get_shipping_rates($services, $package, $custom_boxes, $predefined_boxes)
        {
        }
        /**
         * Send rates request information to track subscription events
         *
         * @param array $services Array of service settings for shipping methods.
         *
         * @return object|WP_Error
         */
        public function track_subscription_event($services)
        {
        }
        public function send_shipping_label_request($body)
        {
        }
        public function send_address_normalization_request($body)
        {
        }
        /**
         * Asks the WooCommerce Tax server for an array of payment methods
         *
         * @return mixed|WP_Error
         */
        public function get_payment_methods()
        {
        }
        /**
         * Retrieve Sift configurations.
         *
         * @param bool $blocking Whether to make a blocking request if not cached. Default false.
         * @return object|WP_Error
         */
        public function get_sift_configuration($blocking = \false)
        {
        }
        /**
         * Gets shipping rates (for labels) from the WooCommerce Tax Server
         *
         * @param array $request - array(
         *  'packages' => array(
         *      array(
         *          'id' => 'box_1',
         *          'height' => 10,
         *          'length' => 10,
         *          'width' => 10,
         *          'weight' => 10,
         *      ),
         *      array(
         *          'id' => 'box_2',
         *          'box_id' => 'medium_flat_box_top',
         *          'weight' => 5,
         *      ),
         *      ...
         *  ),
         *  'carrier' => 'usps',
         *  'origin' => array(
         *      'address' => '132 Hawthorne St',
         *      'address_2' => '',
         *      'city' => 'San Francisco',
         *      'state' => 'CA',
         *      'postcode' => '94107',
         *      'country' => 'US',
         *  ),
         *  'destination' => array(
         *      'address' => '1550 Snow Creek Dr',
         *      'address_2' => '',
         *      'city' => 'Park City',
         *      'state' => 'UT',
         *      'postcode' => '84060',
         *      'country' => 'US',
         *  ),
         * )
         * @return object|WP_Error
         */
        public function get_label_rates($request)
        {
        }
        /**
         * Gets a PDF with the set of dummy labels specified in the request
         *
         * @param $request
         * @return object|WP_Error
         */
        public function get_labels_preview_pdf($request)
        {
        }
        /**
         * Gets a PDF with the requested shipping labels in it
         *
         * @param $request
         * @return object|WP_Error
         */
        public function get_labels_print_pdf($request)
        {
        }
        /**
         * Gets the shipping label status (refund status, tracking code, etc)
         *
         * @param $label_id integer
         * @return object|WP_Error
         */
        public function get_label_status($label_id)
        {
        }
        /**
         * Gets the shipping label status (refund status, tracking code, etc)
         *
         * @param $order_id integer
         * @return object|WP_Error
         */
        public function anonymize_order($order_id)
        {
        }
        /**
         * Request a refund for a given shipping label
         *
         * @param $label_id integer
         * @return object|WP_Error
         */
        public function send_shipping_label_refund_request($label_id)
        {
        }
        /**
         * Gets the configured carrier accounts
         *
         * @param $request
         * @return object|WP_Error
         */
        public function get_carrier_accounts()
        {
        }
        /**
         * Disconnects the provided carrier account
         *
         * @param $carrier_id
         * @return object|WP_Error
         */
        public function disconnect_carrier_account($carrier_id)
        {
        }
        /**
         * Register a new carrier account
         *
         * @param $body
         * @return object|WP_Error
         */
        public function create_shipping_carrier_account($body)
        {
        }
        /**
         * Get a list of the subscriptions for WooCommerce.com linked account.
         *
         * @param $body
         * @param object|WP_Error
         */
        public function get_wccom_subscriptions()
        {
        }
        /**
         * Get all carriers we support for registration. This end point
         * returns a list of "fields" that we use to register the carrier
         * account.
         *
         * @return object|WP_Error
         */
        public function get_carrier_types()
        {
        }
        /**
         * Tests the connection to the WooCommerce Tax Server
         *
         * @return true|WP_Error
         */
        public function auth_test()
        {
        }
        /** Heartbeat test.
         *
         * @return true|WP_Error
         */
        public function is_alive()
        {
        }
        /** Heartbeat test with a transient cache.
         *
         * @return true|WP_Error
         */
        public function is_alive_cached()
        {
        }
        /**
         * Run a request with the label screen's time limit.
         *
         * The callback runs first on the filter, so a store's own callback can still set the limit.
         *
         * @param callable $send_request Sends the request.
         * @return mixed What $send_request returned.
         */
        private function with_label_screen_timeout($send_request)
        {
        }
        /**
         * Activate a subscrption with WCCOM API.
         *
         * @param  string $subscription_key Product Key on WCCOM.
         * @return WP_Error|Array  API Response.
         */
        public function activate_subscription($subscription_key)
        {
        }
        /**
         * Sends a request to the WooCommerce Tax Server
         *
         * @param $method
         * @param $path
         * @param $body
         * @return mixed|WP_Error
         */
        abstract protected function request($method, $path, $body = array());
        /**
         * Proxy an HTTP request through the WCS Server
         *
         * @param $path Path of proxy route
         * @param $args WP_Http request args
         *
         * @return array|WP_Error
         */
        public function proxy_request($path, $args)
        {
        }
        /**
         * Get useful settings values for use in a requests
         *
         * @return array
         */
        protected function get_settings_values()
        {
        }
        /**
         * Add useful WP/WC/WCC information for use in a request header
         *
         * @return json
         */
        protected function get_request_additional_header()
        {
        }
        /**
         * Adds useful WP/WC/WCC information to request bodies
         *
         * @param array $initial_body
         * @return array
         */
        protected function request_body($initial_body = array())
        {
        }
        /**
         * Generates headers for our request to the WooCommerce Tax Server
         *
         * @return array|WP_Error
         */
        protected function request_headers()
        {
        }
        protected function authorization_header()
        {
        }
        /**
         * Generate a signature for WCCOM API request validation.
         *
         * @param string $token_secret
         * @param string $endpoint
         * @param string $method
         * @param array  $body
         * @return string
         */
        protected function request_signature_wccom($token_secret, $endpoint, $method, $body = array())
        {
        }
        protected function request_signature($token_key, $token_secret, $timestamp, $nonce, $time_diff)
        {
        }
        private function get_guid()
        {
        }
        /**
         * Generates a GUID.
         * This code is based of a snippet found in https://github.com/alixaxel/phunction,
         * which was referenced in http://php.net/manual/en/function.com-create-guid.php
         *
         * @return string
         */
        private function generate_guid()
        {
        }
    }
    class WC_Connect_API_Client_Live extends \WC_Connect_API_Client
    {
        protected function request($method, $path, $body = array())
        {
        }
    }
    /**
     * Validates the shipping info in the cart.
     */
    class WC_Connect_Cart_Validation
    {
        /**
         * Needed to keep track of the current package being processed.
         *
         * @var array
         */
        private $current_package;
        /**
         * Register actions when required instead of using constructor.
         */
        public function register_actions()
        {
        }
        /**
         * Register filters when required instead of using constructor.
         */
        public function register_filters()
        {
        }
        /**
         * We use this filter to store the current package array because it's not passed to the woocommerce_cart_no_shipping_available_html filter.
         *
         * @param string $package_name Package Name.
         * @param int    $i Index.
         * @param array  $package Current package we need to store.
         *
         * @return mixed
         */
        public function set_current_package($package_name, $i, $package)
        {
        }
        /**
         * More friendly error message when WCS has an error.
         *
         * @param string $error_html Generic error message from WC.
         * @return string
         */
        public function error_no_shipping_available_html($error_html)
        {
        }
        /**
         * Check the error on the first load at Cart and Checkout page that has cart block or checkout block.
         *
         * @param \WP_Error $cart_errors List of errors in the cart.
         * @param \WC_Cart  $cart Cart object.
         */
        public function add_api_cart_errors($cart_errors, $cart)
        {
        }
    }
    /**
     * WC_Connect_Compatibility class.
     */
    abstract class WC_Connect_Compatibility
    {
        /**
         * WC_Connect_Compatibility.
         *
         * @var WC_Connect_Compatibility
         */
        private static $singleton;
        /**
         * Woocommerce version.
         *
         * @var string
         */
        private static $version = \WC_VERSION;
        /**
         * WC_Connect_Compatibility singleton instance.
         *
         * @return WC_Connect_Compatibility
         */
        public static function instance()
        {
        }
        /**
         * Return subclass for active version of WooCommerce.
         *
         * @return WC_Connect_Compatibility subclass for active version of WooCommerce
         */
        private static function select_compatibility()
        {
        }
        /**
         * Overwrite default WooCommerce Version.
         *
         * @param string $value WooCommerce Version.
         * @return void
         */
        public static function set_version($value)
        {
        }
        /**
         * Revert to current WooCommerce Version.
         *
         * @return void
         */
        public static function reset_version()
        {
        }
        /**
         * Return the order admin screen
         *
         * @return string The order admin screen
         */
        abstract public function get_order_admin_screen();
        /**
         * Helper function to initialize the global $theorder object, mostly used during order meta boxes rendering.
         *
         * @param WC_Order|WP_Post $post_or_order_object Post or order object.
         *
         * @return bool|WC_Order|WC_Order_Refund.
         */
        abstract public function init_theorder_object($post_or_order_object);
    }
    /**
     * WC_Connect_Compatibility class.
     */
    class WC_Connect_Compatibility_WC30 extends \WC_Connect_Compatibility
    {
        /**
         * Return the order admin screen
         *
         * @return string The order admin screen
         */
        public function get_order_admin_screen()
        {
        }
        /**
         * Helper function to initialize the global $theorder object, mostly used during order meta boxes rendering.
         *
         * @param WC_Order|WP_Post $post_or_order_object Post or order object.
         *
         * @return bool|WC_Order|WC_Order_Refund
         */
        public function init_theorder_object($post_or_order_object)
        {
        }
    }
    /**
     * WC_Connect_Compatibility class.
     */
    class WC_Connect_Compatibility_WC69 extends \WC_Connect_Compatibility
    {
        /**
         * Return the order admin screen
         *
         * @return string The order admin screen
         */
        public function get_order_admin_screen(): string
        {
        }
        /**
         * Helper function to initialize the global $theorder object, mostly used during order meta boxes rendering.
         *
         * @param WC_Order|WP_Post $post_or_order_object Post or order object.
         *
         * @return bool|WC_Order|WC_Order_Refund WC_Order object.
         */
        public function init_theorder_object($post_or_order_object)
        {
        }
    }
    /**
     * Replaces saved package data with WooCommerce Shipping's if it is active.
     *
     * Redirects reads of and writes to wc_connect_options[packages] to wcshipping_options[packages].
     *
     * @since x.x.x
     */
    class WC_Connect_Compatibility_WCShipping_Packages
    {
        /**
         * Number WCShipping uses to indicate data migration from WCS&T has completed.
         *
         * @var int
         */
        const WCSHIP_DATA_MIGRATION_COMPLETED = 14;
        /**
         * Mapping of WCShipping keys => WCS&T keys.
         *
         * @var array
         */
        const WCSHIPPING_TO_WCSERVICES_KEY_MAP = array('boxWeight' => 'box_weight', 'dimensions' => 'inner_dimensions', 'maxWeight' => 'max_weight');
        /**
         * Keys that are allowed in packages mapped to the WCS&T package data format.
         *
         * Other keys will be removed.
         *
         * @var array
         */
        const KEYS_USED_BY_WCSERVICES = array('box_weight', 'inner_dimensions', 'is_letter', 'is_user_defined', 'max_weight', 'name');
        /**
         * Keys that are allowed in packages mapped to the WCShipping package data format.
         *
         * Other keys will be removed.
         *
         * @var array
         */
        const KEYS_USED_BY_WCSHIPPING = array('boxWeight', 'dimensions', 'id', 'is_user_defined', 'maxWeight', 'name', 'type');
        /**
         * Registers all, some, or no hooks based on store configuration.
         *
         * @return void
         */
        public static function maybe_enable()
        {
        }
        /**
         * Enqueue REST controller registration after WCS&T has finished initializing its other controllers.
         *
         * @return void
         */
        public static function register_rest_controller_hooks()
        {
        }
        /**
         * Registers hooks intercepting reads/writes to "wc_connect_options".
         *
         * This is done to replace the keys "packages" and "predefined_packages" with values from WCShipping's options
         * after doing some mapping.
         *
         * @return void
         */
        public static function register_option_overwriting_hooks()
        {
        }
        /**
         * Replaces `wc_connect_options[packages]` with mapped values from `wcshipping_options[packages]`.
         *
         * Leaves the rest of `wc_connect_options` intact.
         *
         * @param mixed $wc_connect_options "wc_connect_options" value from the WP options table.
         *
         * @return mixed
         */
        public static function intercept_packages_read($wc_connect_options)
        {
        }
        /**
         * Replaces `wc_connect_options[predefined_packages]` with values from `wcshipping_options[predefined_packages]`.
         *
         * Leaves the rest of `wc_connect_options` intact.
         *
         * @param mixed $wc_connect_options "wc_connect_options" value from the WP options table.
         *
         * @return mixed
         */
        public static function intercept_predefined_packages_read($wc_connect_options)
        {
        }
        /**
         * Saves the mapped value of `wc_connect_options[packages]` to `wcshipping_options[packages]`.
         *
         * Reverts `wc_connect_options[packages]` to old value so that only the packages
         * in `wcshipping_options` get updated.
         *
         * Leaves the rest of `wcshipping_options` intact.
         *
         * @param mixed $value New value for "wc_connect_options" to extract packages from.
         * @param mixed $old_value Old value of "wc_connect_options".
         *
         * @return array `$value` with the `packages` field reverted to current DB value to prevent updating.
         */
        public static function intercept_packages_update($value, $old_value)
        {
        }
        /**
         * Saves the mapped value of `wc_connect_options[predefined_packages]` to `wcshipping_options[predefined_packages]`.
         *
         * Reverts `wc_connect_options[predefined_packages]` to old value so that only the predefined packages
         * in `wcshipping_options` get updated.
         *
         * Leaves the rest of `wcshipping_options` intact.
         *
         * @param mixed $value New value for "wc_connect_options" to extract predefined packages from.
         * @param mixed $old_value Old value of "wc_connect_options".
         *
         * @return array `$value` with the `predefined_packages` field reverted to current DB value to prevent updating.
         */
        public static function intercept_predefined_packages_update($value, $old_value)
        {
        }
        /**
         * Register a REST controller that reads "wc_connect_options".
         *
         * We do this because if WCShipping is active, it registers its own controller under /wc/v1/connect/packages
         * that accesses "wcshipping_options". For the purpose of the WCS&T settings page, we still want the page
         * accessing `wc_connect_options` that we'll possibly overwrite with the option read/write-intercepting filters
         * if migration of options from WCS&T to WCShipping has been completed.
         *
         * This is so that we can always modify the value of "wc_connect_options" but leave the value of
         * "wcshipping_options" intact.
         *
         * If migration has been completed, the controller will overwrite the value of "wc_connect_options[packages]" with
         * WCShipping's packages.
         *
         * If migration hasn't been completed, it will return the value of "wc_connect_options[packages]" with no changes.
         *
         * @see self::register_option_overwriting_hooks
         *
         * @param WC_Connect_Loader $loader WCS&T's main class.
         */
        public static function register_wcshipping_compatibility_rest_controller(\WC_Connect_Loader $loader)
        {
        }
        /**
         * Maps package data from WCShipping's to WCS&T's format.
         *
         * @param array $custom_packages The custom packages to map from WCShipping's to WCS&T's format.
         *
         * @return array
         */
        public static function map_packages_to_wcservices_format($custom_packages)
        {
        }
        /**
         * Maps package data from WCS&T's to WCShipping's format.
         *
         * @param array $custom_packages The custom packages to map from WCS&T's to WCShipping's format.
         *
         * @return array
         */
        public static function map_packages_to_wcshipping_format($custom_packages)
        {
        }
        /**
         * Renames keys according to provided key map then unsets the original keys.
         *
         * @param array $package Package data.
         * @param array $key_map Mapping to follow.
         *
         * @return array
         */
        private static function rename_keys($package, $key_map)
        {
        }
        /**
         * Unsets keys that aren't in `$allowed_keys`.
         *
         * @param array $package Package data.
         * @param array $allowed_keys Keys that will be left in the array, if present. Other keys are unset.
         *
         * @return array
         */
        private static function unset_unused_keys($package, $allowed_keys)
        {
        }
        /**
         * Maps a package's "type" prop ("box"/"envelope") to "is_letter" (true/false).
         *
         * "type" is the format used by WCShipping.
         * "is_letter" is the format used by WCS&T.
         *
         * @param array $package Package data.
         *
         * @return array
         */
        private static function map_type_to_is_letter($package)
        {
        }
        /**
         * Maps a package's "is_letter" prop (true/false) to "type" ("box"/"envelope").
         *
         * "type" is the format used by WCShipping.
         * "is_letter" is the format used by WCS&T.
         *
         * @param array $package Package data.
         *
         * @return array
         */
        private static function map_is_letter_to_type($package)
        {
        }
    }
    class WC_Connect_Continents
    {
        /**
         * Return the list of countries and states for a given continent.
         *
         * @since  3.1.0
         * @param  string $continent_code
         * @return array|mixed Response data, ready for insertion into collection data.
         */
        public function get_continent($continent_code = \false)
        {
        }
        public function get()
        {
        }
    }
    /**
     * WC_Connect_Custom_Surcharge class.
     */
    class WC_Connect_Custom_Surcharge
    {
        /**
         * Initialize the class and set up action hooks.
         */
        public static function init()
        {
        }
        /**
         * Add US Colorado Retail Delivery Fee Tax.
         * Uses the WooCommerce fees API `$cart->add_fee()`.
         *
         * Colorado Retail Delivery Fee Tax:
         * https://www.avalara.com/blog/en/north-america/2022/10/what-you-need-to-know-about-the-colorado-retail-delivery-fee-now.html
         *
         * RDF fee is DISABLED by default - not all business are required to charge the fee.
         * To apply the fee use `wc_services_enable_us_co_retail_delivery_fee` filter.
         * Change boolean flag to `true`
         * Example: `add_filter( 'wc_services_enable_us_co_retail_delivery_fee', '__return_true' );`
         *
         * @param WC_Cart $cart WooCommerce Cart object.
         */
        public static function add_us_co_retail_delivery_fee($cart)
        {
        }
    }
    class WC_Connect_Debug_Tools
    {
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        function __construct(\WC_Connect_API_Client $api_client)
        {
        }
        function woocommerce_debug_tools($tools)
        {
        }
        function test_connection()
        {
        }
        /**
         * Back up all existing tax rates from the database in a CSV file.
         * Then, if successfully backed up, loop through the tax rates
         * in the database and delete rates where:
         * tax_rate_country = 'US' and
         * tax_rate_state = 'CA' and
         * tax_rate_name LIKE '% Tax'
         *
         * @return void
         */
        function delete_california_tax_rates()
        {
        }
        /**
         * Deletes the all the transients in the database that represent cached Tax Rates responses.
         *
         * @return void
         */
        function delete_cached_tax_server_responses()
        {
        }
    }
    class WC_Connect_Error_Notice
    {
        /**
         * Nonce action guarding the "dismiss this notice" link.
         *
         * @var string
         */
        const DISMISS_NONCE_ACTION = 'wc_connect_dismiss_error_notice';
        /**
         * Query argument carrying the dismissal nonce.
         *
         * A dedicated name (rather than `_wpnonce`) so the dismiss link cannot overwrite a
         * nonce the surrounding admin screen already put on the current URL.
         *
         * @var string
         */
        const DISMISS_NONCE_NAME = '_wc_connect_notice_nonce';
        private static $inst = \null;
        public static function instance()
        {
        }
        public function enable_notice($error = \true)
        {
        }
        public function disable_notice()
        {
        }
        public function render_notice()
        {
        }
        private function notice_enabled()
        {
        }
        private function show_notice()
        {
        }
    }
    class WC_Connect_Extension_Compatibility
    {
        /**
         * Function called when a new tracking number is added to the order
         *
         * @param $order_id - order ID
         * @param $carrier_id - carrier ID, as returned on the label objects returned by the server
         * @param $tracking_number - tracking number string
         */
        public static function on_new_tracking_number($order_id, $carrier_id, $tracking_number)
        {
        }
        /**
         * Checks if WooCommerce Tax should email the tracking details, or if another extension is taking care of that already
         *
         * @param $order_id - order ID
         * @return boolean true if WCS should send the tracking info, false otherwise
         */
        public static function should_email_tracking_details($order_id)
        {
        }
    }
    class WC_Connect_Functions
    {
        /**
         * Checks if the potentially expensive Shipping/Tax API requests should be sent
         * based on the context in which they are initialized.
         *
         * @return bool true if the request can be sent, false otherwise
         */
        public static function should_send_cart_api_request()
        {
        }
        /**
         * Get the WC Helper authorization information to use with WC Connect Server requests( e.g. site ID, access token).
         *
         * @return array|WP_Error
         */
        public static function get_wc_helper_auth_info()
        {
        }
        /**
         * Check if we are currently in Rest API request for the wc/store/cart or wc/store/checkout API call.
         *
         * @return bool
         */
        public static function is_store_api_call()
        {
        }
        /**
         * Check if current page is a cart page or has woocommerce cart block.
         *
         * @return bool
         */
        public static function is_cart()
        {
        }
        /**
         * Check if current page is a checkout page or has woocommerce checkout block.
         *
         * @return bool
         */
        public static function is_checkout()
        {
        }
        /**
         * Check if current page has woocommerce cart block.
         *
         * @return bool
         */
        public static function has_cart_block()
        {
        }
        /**
         * Check if current page has woocommerce checkout block.
         *
         * @return bool
         */
        public static function has_checkout_block()
        {
        }
        /**
         * Check if current page has woocommerce cart or checkout block.
         *
         * @return bool
         */
        public static function has_cart_or_checkout_block()
        {
        }
        /**
         * Checks whether the current user has permissions to manage shipping labels.
         *
         * @return boolean
         */
        public static function user_can_manage_labels()
        {
        }
        /**
         * Exports existing tax rates to a CSV and clears the table.
         *
         * Ported from TaxJar's plugin.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/42cd4cd0/taxjar-woocommerce.php#L75
         *
         * @return boolean
         */
        public static function backup_existing_tax_rates()
        {
        }
        /**
         * Serialises rows of values into CSV text.
         *
         * Uses PHP's own CSV writer so that separators, quotes and line breaks inside a value
         * are quoted correctly instead of splitting the row, and neutralises every cell against
         * spreadsheet formula evaluation on the way out. Escaping is applied here, in one place,
         * so no caller can forget it for an individual column.
         *
         * @param array $rows List of rows; each row is a list of cell values.
         * @return string The CSV text, or an empty string if the temporary stream is unavailable.
         */
        public static function rows_to_csv($rows)
        {
        }
        /**
         * Neutralises a single CSV cell against spreadsheet formula evaluation.
         *
         * Excel, Numbers and Google Sheets start evaluating a cell as a formula when its first
         * character is `=`, `+`, `-`, `@`, a tab or a carriage return. Values in the tax rate
         * tables come from customer checkout addresses and from remote API responses, so a cell
         * can be planted that runs when the merchant opens the downloaded file. Prefixing the
         * value with a single quote makes spreadsheet applications treat the cell as text.
         *
         * Numeric values are returned untouched: a number cannot open a formula, and prefixing it
         * would corrupt the value when the file is imported back (a negative tax rate is the
         * realistic case). Quoting of separators, quotes and line breaks is left to the CSV
         * writer; this function only removes the formula leader.
         *
         * @param mixed $value The raw cell value.
         * @return string The value, safe to hand to a CSV writer.
         */
        public static function escape_csv_value($value)
        {
        }
        /**
         * Creates protection files in the backup directory to prevent direct HTTP access.
         *
         * Follows the same pattern used by WooCommerce's ReportCSVExporter::maybe_create_directory().
         *
         * @param string $dir The directory to protect.
         */
        private static function protect_backup_directory($dir)
        {
        }
        /**
         * Search the uploads directory and return all backed up
         * tax rate files.
         *
         * @return array|false
         */
        public static function get_backed_up_tax_rate_files()
        {
        }
    }
    class WC_Connect_Help_View
    {
        /**
         * @var WC_Connect_Service_Schemas_Store
         */
        protected $service_schemas_store;
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $service_settings_store;
        /**
         * @var WC_Connect_Logger
         */
        protected $logger;
        /**
         * @var WC_Connect_TaxJar_Integration
         */
        protected $taxjar_integration;
        /**
         * @array
         */
        protected $fieldsets;
        public function __construct(\WC_Connect_Service_Schemas_Store $service_schemas_store, \WC_Connect_TaxJar_Integration $taxjar_integration, \WC_Connect_Service_Settings_Store $service_settings_store, \WC_Connect_Logger $logger)
        {
        }
        protected function get_health_items()
        {
        }
        protected function is_shipping_loaded()
        {
        }
        protected function get_services_items()
        {
        }
        /**
         * Gets the last 10 lines from the WooCommerce Tax log by feature, if it exists
         */
        protected function get_debug_log_data($feature = '')
        {
        }
        /**
         * Filters the WooCommerce System Status Tabs to add connect
         *
         * @param array $tabs
         * @return array
         */
        public function status_tabs($tabs)
        {
        }
        /**
         * Returns the data bootstrap for the help page
         *
         * @return array
         */
        protected function get_form_data()
        {
        }
        /**
         * Localizes the bootstrap, enqueues the script and styles for the help page
         */
        public function page()
        {
        }
        /**
         * @return array
         */
        protected function get_tax_health_item()
        {
        }
        /**
         * AJAX handler for secure tax backup file downloads.
         *
         * Verifies nonce and capability before streaming the file.
         */
        public function handle_tax_backup_download()
        {
        }
    }
    class WC_Connect_Jetpack
    {
        const JETPACK_PLUGIN_SLUG = 'woocommerce-services';
        public static function get_connection_manager()
        {
        }
        /**
         * Returns the Blog Token.
         *
         * @return stdClass|WP_Error
         */
        public static function get_blog_access_token()
        {
        }
        /**
         * Helper method to get if Jetpack is in offline mode
         *
         * @return bool
         */
        public static function is_offline_mode()
        {
        }
        /**
         * Helper method to get if Jetpack is connected (aka active).
         *
         * @deprecated 2.3.0 Use self::is_connected() instead.
         *
         * @return bool
         */
        public static function is_active()
        {
        }
        /**
         * Helper method to get if the current Jetpack website is marked as staging
         *
         * @return bool
         */
        public static function is_staging_site()
        {
        }
        /**
         * Helper method to get whether the current site is an Atomic site
         *
         * @return bool
         */
        public static function is_atomic_site()
        {
        }
        public static function get_connection_owner_wpcom_data()
        {
        }
        /**
         * Helper method to get the Jetpack connection owner, IF we are connected
         *
         * @return WP_User | false
         */
        public static function get_connection_owner()
        {
        }
        /**
         * Records a Tracks event
         *
         * @param $user
         * @param $event_type
         * @param
         */
        public static function tracks_record_event($user, $event_type, $data)
        {
        }
        /**
         * Determines if the current user is the site's Jetpack connection owner.
         *
         * @return bool Whether the current user is the Jetpack connection owner.
         */
        public static function is_current_user_connection_owner()
        {
        }
        /**
         * Determines if both the blog and a blog owner account are connected to Jetpack.
         *
         * @return bool Whether or nor Jetpack is connected
         */
        public static function is_connected()
        {
        }
        /**
         * Determines whether the site holds a WordPress.com token but has no connected owner.
         *
         * This is the "half connected" state: registration completed and left a blog token
         * behind, but nobody finished signing in with a WordPress.com account. Everything
         * that needs a user token - automated taxes included - stays unavailable, while
         * self::is_connected() reports false exactly as it does for a site that was never
         * connected at all. Callers that want to tell those two apart use this method.
         *
         * @return bool Whether the connection is site-level only.
         */
        public static function is_site_only_connection()
        {
        }
        /**
         * Connects the site to Jetpack.
         * This code performs a redirection, so anything executed after it will be ignored.
         *
         * @param $redirect_url
         */
        public static function connect_site($redirect_url)
        {
        }
        /**
         * Jetpack Connection package version.
         *
         * @return string
         */
        public static function get_jetpack_connection_package_version()
        {
        }
        /**
         * Get the WPCOM or self-hosted site ID.
         *
         * @return int|WP_Error
         */
        public static function get_wpcom_site_id()
        {
        }
    }
    class WC_Connect_Label_Reports extends \WC_Admin_Report
    {
        const LABELS_TRANSIENT_KEY = 'wcs_label_reports';
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $settings_store;
        public function __construct(\WC_Connect_Service_Settings_Store $settings_store)
        {
        }
        public function get_export_button()
        {
        }
        private function compare_label_dates_desc($label_a, $label_b)
        {
        }
        private function get_all_labels()
        {
        }
        private function query_labels()
        {
        }
        public function output_report()
        {
        }
        private function get_edit_order_link($post_id)
        {
        }
        private function get_label_refund_status($label)
        {
        }
        /**
         * Get the main chart.
         */
        public function get_main_chart()
        {
        }
    }
    class WC_Connect_Logger
    {
        /**
         * @var WC_Logger
         */
        private $logger;
        private $is_logging_enabled = \false;
        private $is_debug_enabled = \false;
        private $feature;
        public function __construct(\WC_Logger $logger, $feature = '')
        {
        }
        /**
         * Longest message kept in a log entry, in bytes of the original text.
         */
        private const MESSAGE_LIMIT = 65536;
        /**
         * Longest context kept in a log entry, in bytes of the original text.
         */
        private const CONTEXT_LIMIT = 8192;
        /**
         * Keep logged text on one line and within a length limit.
         *
         * Messages can carry text from a server, such as an error page, which may hold line
         * breaks or be very long. Control characters and the Unicode line breaks (U+0085, U+2028,
         * U+2029) are written the way wp_json_encode() writes them (a line break becomes \n), so
         * one entry stays one line. Backslashes already in the text are left as they are, so the
         * result is for reading, not for decoding back. Text over the limit is cut on a character
         * boundary and marked with its length. Text that needs neither is returned as it is.
         *
         * @param mixed $text  Text to log. Anything that is not a string is returned as it is.
         * @param int   $limit Most bytes of the original text to keep.
         * @return mixed
         */
        private function clean_for_log($text, $limit)
        {
        }
        /**
         * The characters clean_for_log() escapes, each mapped to the text wp_json_encode() writes for it.
         *
         * Built once from wp_json_encode() itself, so the escaped text cannot differ from it.
         *
         * @return array
         */
        private static function get_escape_map()
        {
        }
        /**
         * Format a message with optional context for logging.
         *
         * Each part is kept on one line and cut when it is too long, see clean_for_log().
         *
         * @param string|WP_Error $message Either a string message, or WP_Error object.
         * @param string          $context Optional. Context for the logged message.
         * @return string The formatted log message.
         */
        protected function format_message($message, $context = '')
        {
        }
        public function enable_logging()
        {
        }
        public function disable_logging()
        {
        }
        public function enable_debug()
        {
        }
        public function disable_debug()
        {
        }
        public function is_debug_enabled()
        {
        }
        public function is_logging_enabled()
        {
        }
        /**
         * Log debug by printing it as notice when debugging is enabled.
         *
         * @param string $message Debug message.
         * @param string $type    Notice type.
         */
        public function debug($message, $type = 'notice')
        {
        }
        /**
         * Logs messages even if debugging is disabled
         *
         * @param string $message Message to log
         * @param string $context Optional context (e.g. a class or function name)
         */
        public function error($message, $context = '')
        {
        }
        /**
         * Logs messages to file and error_log if WP_DEBUG
         *
         * @param WP_Error|string $message Message to log
         * @param string          $context Optional context (e.g. a class or function name)
         */
        public function log($message, $context = '', $force = \false)
        {
        }
    }
    class WC_Connect_Migration_Survey
    {
        /**
         * Maximum number of times to show the survey
         */
        const MAX_DISPLAY_COUNT = 2;
        /**
         * Cooldown period between survey displays (in seconds)
         */
        const COOLDOWN_PERIOD = 259200;
        // 3 days
        /**
         * Initialize the migration survey
         */
        public function __construct()
        {
        }
        /**
         * Check if survey should be shown to current user
         */
        public function should_show_survey()
        {
        }
        /**
         * Add survey data to shipping label script localization
         */
        public function add_survey_data_to_script($root_view, $payload)
        {
        }
        /**
         * Handle survey submission via AJAX
         */
        public function handle_survey_submission()
        {
        }
        /**
         * Handle survey dismissal
         */
        public function handle_survey_dismissal()
        {
        }
        /**
         * Handle survey display tracking (update user meta when survey is actually shown)
         */
        public function handle_survey_display_tracking()
        {
        }
        /**
         * Track survey events
         */
        private function track_event($event_name, $properties = array())
        {
        }
    }
    /**
     * WooCommerce Shipping note: DHL live rates available.
     *
     * Only for legacy customers that had the feature available.
     */
    class WC_Connect_Note_DHL_Live_Rates_Available
    {
        use \Automattic\WooCommerce\Admin\Notes\NoteTraits;
        /**
         * Name of the note for use in the database.
         */
        const NOTE_NAME = 'wc-services-dhl-live-rates-available';
        /**
         * Maybe add note to inform WooCommerce Shipping users with legacy live rates about new DHL live rates.
         *
         * @param WC_Connect_Service_Schemas_Store $schemas   Store schemas.
         */
        public static function init(\WC_Connect_Service_Schemas_Store $schemas)
        {
        }
        /**
         * Get the note.
         *
         * @return Automattic\WooCommerce\Admin\Notes\Note
         */
        public static function get_note()
        {
        }
    }
    class WC_Connect_Nux
    {
        /**
         * Jetpack status constants.
         */
        const JETPACK_NOT_CONNECTED = 'not-connected';
        const JETPACK_OFFLINE_MODE = 'offline-mode';
        const JETPACK_CONNECTED = 'connected';
        const IS_NEW_LABEL_USER = 'wcc_is_new_label_user';
        /**
         * Option name for dismissing success banner
         * after the JP connection flow
         */
        const SHOULD_SHOW_AFTER_CXN_BANNER = 'should_display_nux_after_jp_cxn_banner';
        /**
         * Nonce action guarding the "accept the Terms of Service" link on the connection banner.
         */
        const ACCEPT_TOS_NONCE_ACTION = 'wcs-nux-tos-accept';
        /**
         * Nonce action guarding the "dismiss" link on the post-connection banner.
         */
        const DISMISS_AFTER_CXN_BANNER_NONCE_ACTION = 'wcs-nux-notice-dismiss';
        /**
         * @var WC_Connect_Tracks
         */
        protected $tracks;
        /**
         * @var WC_Connect_Shipping_Label
         */
        private $shipping_label;
        function __construct(\WC_Connect_Tracks $tracks, \WC_Connect_Shipping_Label $shipping_label)
        {
        }
        private function get_notice_states()
        {
        }
        public function is_notice_dismissed($notice)
        {
        }
        public function dismiss_notice($notice)
        {
        }
        public function ajax_dismiss_notice()
        {
        }
        private function init_pointers()
        {
        }
        public function show_pointers($hook)
        {
        }
        public function get_dismissed_pointers()
        {
        }
        /**
         * Dismiss a WP pointer for the current user.
         *
         * @param string $pointer_to_dismiss Pointer ID to dismiss for the current user
         */
        public function dismiss_pointer($pointer_to_dismiss)
        {
        }
        public function is_new_labels_user()
        {
        }
        public function register_order_page_labels_pointer($pointers)
        {
        }
        public function register_new_carrier_dhl_pointer($pointers)
        {
        }
        public static function get_banner_type_to_display($status = array())
        {
        }
        public function get_jetpack_install_status()
        {
        }
        /**
         * Whether the current user may accept the Terms of Service.
         *
         * Only the Jetpack connection owner may, or any user while Jetpack is in offline mode.
         * This checks no capability, so in offline mode it is true for every user: callers must
         * check capabilities themselves.
         *
         * @since 3.7.1
         *
         * @return bool
         */
        public static function current_user_can_accept_tos()
        {
        }
        /**
         * Refuse a WooCommerce core options update that could lead to an accepted Terms of
         * Service when the current user may not accept the terms.
         *
         * The core wc-admin/options route lets any shop manager write wc_connect_options,
         * which holds the acceptance and the flag that makes the owner's next admin page
         * accept it, and woocommerce_setup_jetpack_opted_in, which pre_wc_init() turns into
         * an accepted ToS on the next request by a user who can manage WooCommerce and may
         * accept the terms. A user who may not accept them may not change wc_connect_options
         * there at all; writing back its stored value is allowed. Other names must be in
         * WooCommerce's default allow-list or its two legacy setup dismissals. Legacy grouped
         * options can migrate into the ToS, and Jetpack options can change the owner or enable
         * offline mode. Unknown names
         * are refused even for unchanged values or alternative spellings. Without an owner (not
         * connected, or a site-only connection) the opt-in stays writable, as WooCommerce
         * sets it in its tax task and when Jetpack registers the site, before the store has
         * an owner. The handler is matched rather than the route, so every way of reaching
         * it is covered, and the whole request is refused.
         *
         * Hooked to rest_dispatch_request, which runs after the route's permission check, so
         * a user without access to the route gets WooCommerce's own error.
         *
         * @internal
         *
         * @since 3.7.7
         *
         * @param mixed           $dispatch_result Result from an earlier filter, or null to dispatch.
         * @param WP_REST_Request $request         Request used to generate the response.
         * @param string          $route           Route matched for the request.
         * @param array           $handler         Route handler used for the request.
         * @return mixed The incoming result, null to let the request run, or a WP_Error to refuse it.
         */
        public static function restrict_tos_change_through_core_options($dispatch_result, $request, $route, $handler)
        {
        }
        /**
         * Whether a value written through the core options route differs from the stored option.
         *
         * The stored value goes through JSON like the request did, so objects in it (such as
         * cached payment methods) compare as arrays, and key order is ignored.
         *
         * @param string $option_name Option name.
         * @param mixed  $value       Value from the request.
         * @return bool
         */
        private static function differs_from_stored_option($option_name, $value)
        {
        }
        /**
         * Sort array keys at every level, so values that differ only in key order compare equal.
         *
         * @param mixed $value Value to normalize.
         * @return mixed
         */
        private static function sort_keys_recursively($value)
        {
        }
        /**
         * Whether a REST handler is the WooCommerce core options update.
         *
         * @param array|mixed $handler Route handler used for the request.
         * @return bool
         */
        private static function is_core_options_update_handler($handler)
        {
        }
        /**
         * Whether the WooCommerce Tax connection banner may render on the given screen.
         *
         * The banner only offers WooCommerce Tax, so it is confined to where WooCommerce
         * Tax is configured: WooCommerce » Settings » Tax, including that tab's rate-table
         * sections. The Plugins page is kept as well, since that is where a store lands
         * right after activating the plugin and has not connected yet.
         *
         * @param WP_Screen|null $screen Current admin screen.
         * @return bool
         */
        public function should_display_nux_notice_on_screen($screen)
        {
        }
        /**
         * https://developers.taxjar.com/api/reference/#countries
         */
        public function is_taxjar_supported_country($country_code)
        {
        }
        public function should_display_nux_notice_for_current_store_locale()
        {
        }
        /**
         * The features the connect banners promise a store in the given country.
         *
         * US stores get "automated sales tax calculation for US stores"; other stores that can turn on
         * automated taxes get "automated tax calculation".
         *
         * @param string $country Store country code.
         * @return string|false The feature list, or false when the store gets none of the features.
         */
        public function get_feature_list_for_country($country)
        {
        }
        /**
         * Fill a connect banner description with the features the store gets.
         *
         * For a store outside the US that can turn on automated taxes, the description is
         * followed by a sentence saying that WooCommerce Tax is designed for stores based in
         * the United States.
         *
         * @param string $description_base Description with a %s placeholder for the feature list.
         * @param string $country          Store country code.
         * @return string
         */
        public function get_banner_description($description_base, $country)
        {
        }
        public function get_jetpack_redirect_url()
        {
        }
        public function set_up_nux_notices()
        {
        }
        public function show_banner_before_connection()
        {
        }
        /**
         * Banner for a site that is registered with WordPress.com but has no connected owner.
         *
         * Without it this store sees the same "connect your site" banner as a store that never
         * connected, and the Automated taxes setting is simply absent from WooCommerce >
         * Settings > Tax with nothing naming the reason. Both symptoms come from the same
         * place: WC_Connect_Jetpack::is_connected() requires a connected owner, so the plugin
         * never boots its tax integration. The sign-in is the only missing step, and the
         * existing connect handler already takes the merchant straight to it - a site that is
         * already registered skips registration and goes to the authorization flow.
         */
        public function show_banner_site_only_connection()
        {
        }
        /**
         * Verifies the nonce carried by a banner link before it is allowed to change any state.
         *
         * The banner links are plain GET links rendered into an admin notice, so without this
         * an attacker could make a logged-in admin accept the Terms of Service or dismiss the
         * banner just by getting them to load a URL.
         *
         * @param string $action Nonce action the link was created with.
         * @return bool True when the request carries a valid nonce for $action.
         */
        private static function is_nux_action_verified($action)
        {
        }
        public function show_banner_after_connection()
        {
        }
        public function show_tos_banner()
        {
        }
        public function show_tos_informational_banner()
        {
        }
        public function show_nux_banner($content)
        {
        }
        /**
         * Connects the site to Jetpack.
         */
        public function register_woocommerce_services_jetpack()
        {
        }
    }
    class WC_Connect_Options
    {
        /**
         * An array that maps a grouped option type to an option name.
         *
         * @var array
         */
        private static $grouped_options = array('compact' => 'wc_connect_options');
        /**
         * Non-compact options stored with autoload off.
         *
         * The service schemas are large and only the pages that use them read them,
         * so loading them on every request costs memory for nothing.
         *
         * @var array
         */
        private static $not_autoloaded = array('services');
        /**
         * Returns an array of option names for a given type.
         *
         * @param string $type The type of option to return. Defaults to 'compact'.
         *
         * @return array
         */
        public static function get_option_names($type = 'compact')
        {
        }
        /**
         * Deletes all options created by WooCommerce Tax, including shipping method options
         */
        public static function delete_all_options()
        {
        }
        /**
         * Returns the requested option.  Looks in wc_connect_options or wc_connect_$name as appropriate.
         *
         * @param string $name Option name
         * @param mixed  $default (optional)
         *
         * @return mixed
         */
        public static function get_option($name, $default = \false)
        {
        }
        /**
         * Updates the single given option.  Updates wc_connect_options or wc_connect_$name as appropriate.
         *
         * @param string $name Option name
         * @param mixed  $value Option value
         *
         * @return bool Was the option successfully updated?
         */
        public static function update_option($name, $value)
        {
        }
        /**
         * Turns autoload off for options that older versions saved as autoloaded.
         *
         * An unchanged schema refresh does not save the option again, so its autoload
         * value would never change by itself. The check is a lookup in the autoloaded
         * options WordPress has already loaded, so it runs no query once the row is off.
         *
         * @since 3.7.8
         */
        public static function maybe_disable_autoload()
        {
        }
        /**
         * Deletes the given option.  May be passed multiple option names as an array.
         * Updates wc_connect_options and/or deletes wc_connect_$name as appropriate.
         *
         * @param string|array $names
         *
         * @return bool Was the option successfully deleted?
         */
        public static function delete_option($names)
        {
        }
        /**
         * Gets a shipping method option
         *
         * @param $name
         * @param $default
         * @param $service_id
         * @param $service_instance
         *
         * @return mixed
         */
        public static function get_shipping_method_option($name, $default, $service_id, $service_instance = \false)
        {
        }
        /**
         * Updates a shipping method option
         *
         * @param $name
         * @param $value
         * @param $service_id
         * @param $service_instance
         *
         * @return bool
         */
        public static function update_shipping_method_option($name, $value, $service_id, $service_instance = \false)
        {
        }
        /**
         * Deletes a shipping method option
         *
         * @param $name
         * @param $service_id
         * @param $service_instance
         *
         * @return bool
         */
        public static function delete_shipping_method_option($name, $service_id, $service_instance = \false)
        {
        }
        /**
         * Deletes all options related to a shipping method
         *
         * @param $service_id
         * @param $service_instance
         */
        public static function delete_shipping_method_options($service_id, $service_instance = \false)
        {
        }
        private static function get_grouped_option($group, $name, $default)
        {
        }
        private static function update_grouped_option($group, $name, $value)
        {
        }
        private static function delete_grouped_option($group, $names)
        {
        }
        /**
         * Based on the service id and optional instance, generates the option name
         *
         * @param $name
         * @param $service_id
         * @param $service_instance
         *
         * @return string|bool
         */
        private static function get_shipping_method_option_name($name, $service_id, $service_instance = \false)
        {
        }
        /**
         * Is the option name valid?
         *
         * @param string $name  The name of the option
         * @param string $group The name of the group that the option is in. Defaults to compact.
         *
         * @return bool Is the option name valid?
         */
        private static function is_valid($name, $group = 'non_compact')
        {
        }
        /**
         * Deletes all options of all shipping methods
         */
        private static function delete_all_shipping_methods_options()
        {
        }
    }
    class WC_Connect_Order_Presenter
    {
        /**
         * This function transform the WC_Order object to a representational JSON form for the react app.
         * This is based on WooCommerce v3's get_order API woocommerce/includes/legacy/api/v3/class-wc-api-orders.php
         *
         * @param WC_Order $order
         * @return array
         */
        public function get_order_for_api(\WC_Order $order)
        {
        }
    }
    class WC_Connect_Package_Settings
    {
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $settings_store;
        /**
         * @var WC_Connect_Service_Schemas_Store
         */
        protected $service_schemas_store;
        public function __construct(\WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Service_Schemas_Store $service_schemas_store)
        {
        }
        public function get()
        {
        }
    }
    class WC_Connect_Payment_Gateway extends \WC_Payment_Gateway
    {
        public function __construct($settings)
        {
        }
    }
    class WC_Connect_Payment_Methods_Store
    {
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $service_settings_store;
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        /**
         * @var WC_Connect_Logger
         */
        protected $logger;
        /**
         * Result of the fetch made in this page request, or null if there was none yet.
         *
         * @var bool|null
         */
        private $fetch_result_in_request = \null;
        public function __construct(\WC_Connect_Service_Settings_Store $service_settings_store, \WC_Connect_API_Client $api_client, \WC_Connect_Logger $logger)
        {
        }
        /**
         * Fetch stored payment methods from server and store in options.
         *
         * @return bool Were payment methods successfully retrieved?
         */
        public function fetch_payment_methods_from_connect_server()
        {
        }
        /**
         * Fetch stored payment methods from the server, at most once in a page request.
         *
         * A single label screen builds its account settings several times. Each page request
         * still fetches, so a card added or removed elsewhere shows up on the next page. A failed
         * fetch is remembered too, so a server that's down holds up the page only once.
         *
         * @return bool Were payment methods successfully retrieved?
         */
        public function fetch_payment_methods_once()
        {
        }
        protected function potentially_update_selected_payment_method_from_payment_methods($payment_methods)
        {
        }
        public function get_payment_methods()
        {
        }
        protected function update_payment_methods($payment_methods)
        {
        }
        /**
         * Validate that the response body is valid and contains the correct properties.
         *
         * @param object $response_body The response body object.
         * @return true|WP_Error Whether the response body is valid.
         */
        protected function validate_payment_methods_response($response_body)
        {
        }
        protected function get_payment_methods_from_response_body($response_body)
        {
        }
        /**
         * Get the URL to add a payment method from the response body.
         *
         * @param object $response_body The response body object.
         * @return string The URL to add a payment method.
         */
        protected function get_add_payment_method_url_from_response_body($response_body)
        {
        }
        /**
         * Get the URL to add a payment method.
         *
         * @return string The URL to add a payment method.
         */
        public function get_add_payment_method_url()
        {
        }
        /**
         * Update the URL to add a payment method.
         *
         * @param string $add_payment_method_url The URL to add a payment method.
         * @return void
         */
        protected function update_add_payment_method_url($add_payment_method_url)
        {
        }
    }
    /**
     * Integrates with WooCommerce PayPal Checkout Payment Gateway,
     * modifying that plugin's behavior to facilitate authenticating requests
     * not by linking an account but via the WCS server through which we proxy.
     */
    class WC_Connect_PayPal_EC
    {
        /**
         * @var WC_Connect_API_Client
         */
        private $api_client;
        /**
         * @var WC_Connect_Nux
         */
        private $nux;
        /**
         * Express Checkout API methods to proxy.
         */
        private $methods_to_proxy = array('SetExpressCheckout', 'GetExpressCheckoutDetails', 'DoExpressCheckoutPayment');
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Nux $nux)
        {
        }
        public function init()
        {
        }
        /**
         * Attach request proxying hook if it's an Express Checkout method
         */
        public function request_body($body)
        {
        }
        /**
         * Reroute Express Checkout requests from the PPEC extension via WCS server to pick up API credentials
         */
        public function proxy_request($preempt, $r, $url)
        {
        }
        /**
         * Limit supported payment gateway features to payments alone
         */
        public function ppec_supports($supported, $feature, $gateway)
        {
        }
        /**
         * Add a pointer clarifying the need to link an account before refunding payment
         */
        public function register_refund_pointer($pointers)
        {
        }
        /**
         * Trigger banner to appear based on order paid with PPEC
         */
        public function maybe_trigger_banner($order_id)
        {
        }
        /**
         * Show banner if it has been triggered and if this screen is an appropriate place for it
         */
        public function maybe_show_banner()
        {
        }
        /**
         * Show a NUX banner prompting the merchant to link a PayPal account
         */
        public function banner()
        {
        }
        /**
         * Initialize PPEC settings to their default values
         */
        public function initialize_settings()
        {
        }
        /**
         * Force setting values that will work when proxying requests
         */
        public function adjust_settings($settings)
        {
        }
        /**
         * Modify PPEC settings form to include a toggle (and other accommodations) for WCS request proxying
         */
        public function adjust_form_fields($form_fields)
        {
        }
        /**
         * Present the "API Subject" setting in a way that's simpler, more comprehensible, and more appropriate to the way it's being used
         */
        public function adjust_api_subject_form_field($form_fields)
        {
        }
        /**
         * Handle reroute_requests setting change
         */
        public function maybe_set_reroute_requests()
        {
        }
    }
    class WC_Connect_Privacy
    {
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $settings_store;
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        public function __construct(\WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_API_Client $api_client)
        {
        }
        /**
         * Gets the privacy message to display in the admin panel
         */
        public function add_privacy_message()
        {
        }
        /**
         * If WooCommerce order data erasure is enabled, display a warning on the erasure page
         */
        public function add_erasure_notice()
        {
        }
        /**
         * Filter for woocommerce_privacy_export_order_personal_data that adds WCS personal data to the exported orders
         *
         * @param array  $personal_data
         * @param object $order
         * @return array
         */
        public function label_data_exporter($personal_data, $order)
        {
        }
        /**
         * Hooks into woocommerce_privacy_before_remove_order_personal_data to remove WCS personal data from orders
         *
         * @param WC_Order $order WC Order.
         */
        public function label_data_eraser($order)
        {
        }
    }
    class WC_Connect_Service_Schemas_Store
    {
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        /**
         * @var WC_Connect_Logger
         */
        protected $logger;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Logger $logger)
        {
        }
        public function fetch_service_schemas_from_connect_server()
        {
        }
        public function get_service_schemas()
        {
        }
        /**
         * Whether service schemas are stored, without loading them when it can be avoided.
         *
         * Every successful fetch saves the fetch time, a small autoloaded option, after it
         * saves the schemas, which are not autoloaded. A fetch whose answer did not change
         * saves no schemas. So the fetch time answers this on a normal request, and without
         * it the schemas themselves are read. If the schemas row is missing or holds no
         * schemas while the fetch time is set, the first read of the schemas clears the
         * fetch time, and the next request fetches them again.
         *
         * @since 3.7.8
         *
         * @return bool
         */
        public function has_service_schemas()
        {
        }
        protected function update_service_schemas($service_schemas)
        {
        }
        public function get_last_fetch_timestamp()
        {
        }
        protected function update_last_fetch_timestamp()
        {
        }
        public function get_last_fetch_result_code()
        {
        }
        /**
         * @param int $result_status_code
         */
        protected function update_last_fetch_result_code($result_status_code)
        {
        }
        protected function maybe_update_heartbeat()
        {
        }
        protected function maybe_mark_as_legacy_site($service_schemas)
        {
        }
        /**
         * Returns all service ids of a specific type (e.g. shipping)
         *
         * @param string $type The type of services to return
         *
         * @return array An array of that type's service ids, or an empty array if no such type is known
         */
        public function get_all_service_ids_of_type($type)
        {
        }
        /**
         * Returns all shipping method ids
         *
         * @return array|bool An array of supported shipping method ids or false if schema does not support method_id
         */
        public function get_all_shipping_method_ids()
        {
        }
        /**
         * Returns a particular service's schema given its id
         *
         * @param string $service_id The service id for which to return the schema
         *
         * @return object|null The service schema or null if no such id was found
         */
        public function get_service_schema_by_id($service_id)
        {
        }
        /**
         * Returns a particular service's schema given its method_id
         *
         * @param $method_id
         *
         * @return object|null The service schema or null if no such id was found
         */
        public function get_service_schema_by_method_id($method_id)
        {
        }
        /**
         * Returns a service's schema given its shipping zone instance
         *
         * @param string $instance_id The shipping zone instance id for which to return the schema
         *
         * @return object|null The service schema or null if no such instance was found
         */
        public function get_service_schema_by_instance_id($instance_id)
        {
        }
        /**
         * Returns a service's schema given an id or shipping zone instance.
         *
         * @param string $id_or_instance_id String ID or numeric instance ID.
         * @return object|null Service schema on success, null on failure
         */
        public function get_service_schema_by_id_or_instance_id($id_or_instance_id)
        {
        }
        /**
         * Returns packages schema
         *
         * @return object|null Packages schema on success, null on failure
         */
        public function get_packages_schema()
        {
        }
        public function get_predefined_packages_schema()
        {
        }
        /**
         * Returns the WooCommerce Shipping and WooCommerce Tax migration enabled status
         *
         * @return bool
         */
        public function is_wcship_wctax_migration_enabled()
        {
        }
        /**
         * Returns the WooCommerce Shipping and WooCommerce Tax upgrade banners
         *
         * @return object|null The banners schema or null if no such id was found
         */
        public function get_wcship_wctax_upgrade_banner()
        {
        }
    }
    class WC_Connect_Service_Schemas_Validator
    {
        /**
         * Validates the overall passed services object (all service types and all services therein)
         *
         * @param object $services
         *
         * @return WP_Error|true
         */
        public function validate_service_schemas($service_schemas)
        {
        }
        /**
         * Validates a particular service schema, especially the parts of the service that WC relies
         * on like id, method_title, method_description, etc
         *
         * @param string  $service_type
         * @param integer $service_counter
         * @param object  $service
         *
         * @return WP_Error|true
         */
        protected function validate_service_schema($service_type, $service_counter, $service_schema)
        {
        }
        /**
         * Validates a particular service's service settings schema, especially the parts of the
         * service settings that WC relies on like type, required and properties
         *
         * @param string $service_id
         * @param object $service_settings
         *
         * @return WP_Error|true
         */
        protected function validate_service_schema_settings($service_id, $service_settings)
        {
        }
        /**
         * Validates a particular service's schema's required properties, especially the parts of the
         * properties that WC relies on and title
         *
         * @param string $service_id
         * @param object $service_settings_properties
         *
         * @return WP_Error|true
         */
        protected function validate_service_settings_required_properties($service_id, $service_settings_properties)
        {
        }
    }
    class WC_Connect_Service_Settings_Store
    {
        /**
         * @var WC_Connect_Service_Schemas_Store
         */
        protected $service_schemas_store;
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        /**
         * @var WC_Connect_Logger
         */
        protected $logger;
        public function __construct(\WC_Connect_Service_Schemas_Store $service_schemas_store, \WC_Connect_API_Client $api_client, \WC_Connect_Logger $logger)
        {
        }
        /**
         * Gets woocommerce store options that are useful for all connect services
         *
         * @return object|array
         */
        public function get_store_options()
        {
        }
        /**
         * Gets connect account settings (e.g. payment method)
         *
         * @return array
         */
        public function get_account_settings()
        {
        }
        /**
         * Updates connect account settings (e.g. payment method).
         *
         * The given array replaces the saved account settings. The paper size is saved apart from
         * them, and only when `paper_size` is given.
         *
         * @param array $settings The account settings to save.
         *
         * @return bool True when the account settings were saved. False when they did not change,
         *              when the write failed, or when $settings is not an array.
         */
        public function update_account_settings($settings)
        {
        }
        public function get_selected_payment_method_id()
        {
        }
        public function set_selected_payment_method_id($new_payment_method_id)
        {
        }
        public function can_user_manage_payment_methods()
        {
        }
        public function get_origin_address()
        {
        }
        public function get_preferred_paper_size()
        {
        }
        public function set_preferred_paper_size($size)
        {
        }
        /**
         * Attempts to recover faulty json string fields that might contain strings with unescaped quotes
         *
         * @param string $field_name
         * @param string $json
         *
         * @return string
         */
        public function try_recover_invalid_json_string($field_name, $json)
        {
        }
        /**
         * Attempts to recover faulty json string array fields that might contain strings with unescaped quotes
         *
         * @param string $field_name
         * @param string $json
         *
         * @return string
         */
        public function try_recover_invalid_json_array($field_name, $json)
        {
        }
        public function try_deserialize_labels_json($label_data)
        {
        }
        /**
         * Returns labels for the specific order ID
         *
         * @param $order_id
         *
         * @return array
         */
        public function get_label_order_meta_data($order_id)
        {
        }
        /**
         * Updates the existing label data
         *
         * @param int    $order_id       Order ID.
         * @param object $new_label_data Label data from the Connect server, with a label_id.
         *
         * @return array|object The updated label info, or $new_label_data unchanged when the order
         *                      does not have that label.
         */
        public function update_label_order_meta_data($order_id, $new_label_data)
        {
        }
        /**
         * Adds new labels to the order
         *
         * @param $order_id
         * @param array $new_labels - labels to be added
         */
        public function add_labels_to_order($order_id, $new_labels)
        {
        }
        public function update_origin_address($address)
        {
        }
        public function update_destination_address($order_id, $api_address)
        {
        }
        protected function sort_services($a, $b)
        {
        }
        /**
         * Returns the service type and id for each enabled WooCommerce Tax service
         *
         * Shipping services also include instance_id and shipping zone id
         *
         * Note that at this time, only shipping services exist, but this method will
         * return other services in the future
         *
         * @return array
         */
        public function get_enabled_services()
        {
        }
        public function get_enabled_services_by_ids($service_ids)
        {
        }
        /**
         * Checks if the shipping method ids have been migrated to the "wc_services_*" format and migrates them
         */
        public function migrate_legacy_services()
        {
        }
        /**
         * Given a service's id and optional instance, returns the settings for that
         * service or an empty array
         *
         * @param string  $service_id
         * @param integer $service_instance
         *
         * @return object|array
         */
        public function get_service_settings($service_id, $service_instance = \false)
        {
        }
        /**
         * Given id and possibly instance, validates the settings and, if they validate, saves them to options
         *
         * @return bool|WP_Error
         */
        public function validate_and_possibly_update_settings($settings, $id, $instance = \false)
        {
        }
        /**
         * Returns a global list of packages
         *
         * @return array
         */
        public function get_packages()
        {
        }
        /**
         * Extends the global list of packages with a list of new packages
         *
         * @param array new_packages - packages to extend
         */
        public function create_packages($new_packages)
        {
        }
        /**
         * Updates the global list of packages
         *
         * @param array packages
         */
        public function update_packages($packages)
        {
        }
        /**
         * Returns a global list of enabled predefined packages for all services
         *
         * @return array
         */
        public function get_predefined_packages()
        {
        }
        /**
         * Returns a list of enabled predefined packages for the specified service
         *
         * @param $service_id
         * @return array
         */
        public function get_predefined_packages_for_service($service_id)
        {
        }
        /**
         * Extends the global list of enabled predefined packages with a list of new packages
         *
         * @param array new_packages - packages to extend
         */
        public function create_predefined_packages($new_packages)
        {
        }
        /**
         * Updates the global list of enabled predefined packages for all services
         *
         * @param array packages
         */
        public function update_predefined_packages($packages)
        {
        }
        public function get_package_lookup()
        {
        }
        public function is_eligible_for_migration()
        {
        }
        private function translate_unit($value)
        {
        }
    }
    class WC_Connect_Settings_Pages
    {
        /**
         * @var WC_Connect_Service_Schemas_Store
         */
        protected $service_schemas_store;
        /**
         * @var WC_Connect_Continents
         */
        protected $continents;
        /**
         * @var string;
         */
        protected $id;
        /**
         * @var string;
         */
        protected $label;
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Service_Schemas_Store $service_schemas_store)
        {
        }
        /**
         * Get sections.
         *
         * @return array
         */
        public function get_sections($shipping_tabs)
        {
        }
        /**
         * Output the settings.
         */
        public function output_settings_screen()
        {
        }
        /**
         * Localizes the bootstrap, enqueues the script and styles for the settings page
         */
        public function output_shipping_settings_screen()
        {
        }
    }
    class WC_Connect_Shipping_Label
    {
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $settings_store;
        /**
         * @var WC_Connect_Service_Schemas_Store
         */
        protected $service_schemas_store;
        /**
         * @var WC_Connect_Account_Settings
         */
        protected $account_settings;
        /**
         * @var WC_Connect_Package_Settings
         */
        protected $package_settings;
        /**
         * @var WC_Connect_Continents
         */
        protected $continents;
        /**
         * @var array Supported countries by USPS, see: https://webpmt.usps.gov/pmt010.cfm
         */
        private $supported_countries = array('US', 'AS', 'PR', 'VI', 'GU', 'MP', 'UM', 'FM', 'MH');
        /**
         * @var array Supported currencies
         */
        private $supported_currencies = array('USD');
        private $show_metabox = \null;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Service_Schemas_Store $service_schemas_store, \WC_Connect_Payment_Methods_Store $payment_methods_store)
        {
        }
        public function get_item_data(\WC_Order $order, $item)
        {
        }
        protected function get_packaging_from_shipping_method($shipping_method)
        {
        }
        protected function get_packaging_metadata(\WC_Order $order)
        {
        }
        protected function get_name(\WC_Product $product)
        {
        }
        public function get_selected_packages(\WC_Order $order)
        {
        }
        public function get_all_items(\WC_Order $order)
        {
        }
        public function get_selected_rates(\WC_Order $order)
        {
        }
        protected function format_address_for_api($address)
        {
        }
        protected function get_origin_address()
        {
        }
        protected function get_destination_address(\WC_Order $order)
        {
        }
        protected function get_form_data(\WC_Order $order)
        {
        }
        /**
         * Check whether the given order is eligible for shipping label creation - the order has at least one product that is:
         * - Shippable.
         * - Non-refunded.
         *
         * @param WC_Order $order The order to check for shipping label creation eligibility.
         * @return bool Whether the given order is eligible for shipping label creation.
         */
        public function is_order_eligible_for_shipping_label_creation(\WC_Order $order)
        {
        }
        /**
         * Check whether the store is eligible for shipping label creation:
         * - Store currency is supported.
         * - Store country is supported.
         *
         * @return bool Whether the WC store is eligible for shipping label creation.
         */
        public function is_store_eligible_for_shipping_label_creation()
        {
        }
        /**
         * Check whether the given country code is supported for shipping labels.
         *
         * @param string $country_code Country code of the WC store.
         * @return bool Whether the given country code is supported for shipping labels.
         */
        private function is_supported_country($country_code)
        {
        }
        /**
         * Check whether the given currency code is supported for shipping labels.
         *
         * @param string $currency_code Currency code of the WC store.
         * @return bool Whether the given country code is supported for shipping labels.
         */
        private function is_supported_currency($currency_code)
        {
        }
        public function is_dhl_express_available()
        {
        }
        public function is_order_dhl_express_eligible()
        {
        }
        /**
         * Check if meta boxes should be displayed.
         *
         * @param WP_Post $post Post object.
         * @return boolean
         */
        public function should_show_meta_box($post)
        {
        }
        /**
         * Check if meta boxes should be displayed.
         *
         * @param WP_Post $post Post object.
         * @return bool
         */
        private function calculate_should_show_meta_box($post)
        {
        }
        /**
         * Check whether shipping label feature is enabled from WC Services setting.
         *
         * @return bool True if shipping label is enabled from the settings.
         */
        public function is_shipping_label_enabled()
        {
        }
        public function get_label_payload($post_order_or_id)
        {
        }
        /**
         * Filter items needing shipping callback.
         *
         * @since  3.0.0
         * @param  array $item Item to check for shipping.
         * @return bool
         */
        public function filter_items_needing_shipping($item)
        {
        }
        /**
         * Reduce items to sum their quantities.
         *
         * @param  int   $sum  Current sum.
         * @param  array $item Item to add to sum.
         * @return int
         */
        protected function reducer_items_quantity($sum, $item)
        {
        }
        public function meta_box($post, $args)
        {
        }
    }
    class WC_Connect_Shipping_Method extends \WC_Shipping_Method
    {
        /**
         * @var object A reference to a the fetched properties of the service
         */
        protected $service_schema = \null;
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $service_settings_store;
        /**
         * @var WC_Connect_Logger
         */
        protected $logger;
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        /**
         * Store validation errors in property for later retrieval.
         *
         * @var WP_Error
         */
        protected $package_validation_errors;
        /**
         * Cache of destinations which have already been validated.
         *
         * @var array
         */
        protected $validated_package_destinations = array();
        public function __construct($id_or_instance_id = \null)
        {
        }
        public function get_service_schema()
        {
        }
        public function set_service_schema($service_schema)
        {
        }
        public function get_service_settings_store()
        {
        }
        public function set_service_settings_store($service_settings_store)
        {
        }
        public function get_logger()
        {
        }
        public function set_logger(\WC_Connect_Logger $logger)
        {
        }
        public function get_api_client()
        {
        }
        public function set_api_client(\WC_Connect_API_Client $api_client)
        {
        }
        /**
         * Logging helper.
         *
         * Avoids calling methods on an undefined object if no logger was
         * injected during the init action in the constructor.
         *
         * @see WC_Connect_Logger::debug()
         * @param string|WP_Error $message
         * @param string          $context
         */
        protected function log($message, $context = '')
        {
        }
        protected function log_error($message, $context = '')
        {
        }
        /**
         * Restores any values persisted to the DB for this service instance
         * and sets up title for WC core to work properly
         */
        protected function init_form_settings()
        {
        }
        /**
         * Returns the settings for this service (e.g. for use in the form or for
         * sending to the rate request endpoint
         *
         * Used by WC_Connect_Loader to embed the form schema in the page for JS to consume
         *
         * @return object
         */
        public function get_service_settings()
        {
        }
        /**
         * Determine if a package's destination is valid enough for a rate quote.
         *
         * @param array $package Current Package.
         * @return bool
         */
        public function is_valid_package_destination($package)
        {
        }
        /**
         * Return WP_Error object which may have validation errors.
         *
         * @return WP_Error
         */
        public function get_package_validation_errors()
        {
        }
        private function lookup_product($package, $product_id)
        {
        }
        private function filter_preset_boxes($preset_id)
        {
        }
        private function check_and_handle_response_error($response_body, $service_settings)
        {
        }
        private function add_fallback_rate($service_settings)
        {
        }
        public function calculate_shipping($package = array())
        {
        }
        public function update_last_rate_request_timestamp()
        {
        }
        public function set_last_request_failed($timestamp = \null)
        {
        }
        public function admin_options()
        {
        }
        /**
         * @param string $method_id
         * @param int    $instance_id
         * @param string $service_ids
         *
         * @return string
         */
        public static function format_rate_id($method_id, $instance_id, $service_ids)
        {
        }
        public static function format_rate_title($rate_title)
        {
        }
        /**
         * Log debug by printing it as notice.
         *
         * @param string $message Debug message.
         * @param string $type    Notice type.
         */
        public function debug($message, $type = 'notice')
        {
        }
        /**
         * Is this method available?
         *
         * @param array $package Package.
         * @return bool
         */
        public function is_available($package)
        {
        }
        /**
         * Checks whether the shipping classes of all products in a package are
         * actually supported by the method. If a single product has an un-supported class,
         * the whole package will not be supported by the method.
         *
         * @param array $package The contents of a package.
         * @return bool
         */
        public function matches_package_shipping_classes($package)
        {
        }
    }
    class WC_Connect_TaxJar_Integration
    {
        /**
         * @var WC_Connect_API_Client
         */
        public $api_client;
        /**
         * @var WC_Connect_Logger
         */
        public $logger;
        /**
         * Shows customer-input errors at checkout. Optional: null when none is passed to the constructor.
         *
         * @var \Automattic\WCServices\StoreNotices\StoreNoticesNotifier|null
         */
        private $notifier;
        public $wc_connect_base_url;
        private $expected_options = array(
            // Users can set either billing or shipping address for tax rates but not shop
            'woocommerce_tax_based_on' => 'shipping',
            // Rate calculations assume tax not included
            'woocommerce_prices_include_tax' => 'no',
            // Use no special handling on shipping taxes, our API handles that
            'woocommerce_shipping_tax_class' => '',
            // Rates are calculated in the cart assuming tax not included
            'woocommerce_tax_display_shop' => 'excl',
            // TaxJar returns one total amount, not line item amounts
            'woocommerce_tax_display_cart' => 'excl',
        );
        /**
         * Cache time.
         *
         * @var int
         */
        private $cache_time;
        /**
         * Address Validation Cache time.
         *
         * @var int
         */
        private $address_cache_time;
        /**
         * Error cache time.
         *
         * @var int
         */
        private $error_cache_time;
        /**
         * How long a failed cart lookup is remembered, in seconds.
         *
         * @var int
         */
        private $failed_lookup_cache_time;
        /**
         * @var array
         */
        private $response_rate_ids;
        /**
         * @var array
         */
        private $response_line_items;
        /**
         * The TaxJar line id each cart item was sent as, keyed by cart item key. Set with
         * $response_rate_ids, so each cart and order line can find its own answer.
         *
         * @var array<string, string>
         */
        private $response_cart_item_keys = array();
        /**
         * How many totals of WC()->cart are running. Another cart totalled during one, like
         * each recurring cart WooCommerce Subscriptions totals, gives the main cart's answers
         * back once it is done.
         *
         * @var int
         */
        private $main_cart_total_depth = 0;
        /**
         * The cart item each order item was created from at checkout, keyed by
         * spl_object_id() of the order item. Only set in the request that creates the
         * items: an order item loaded from the database carries no cart item key.
         *
         * @var array<int, string>
         */
        private $order_item_cart_item_keys = array();
        /**
         * Rate ids TaxJar returned for an admin recalculation, keyed by order id, then by
         * order item id. Kept apart from $response_rate_ids, which other code reads as
         * "this request is the cart flow". Each entry is used once, see
         * take_admin_recalculation_rate_ids().
         *
         * @var array<int, array<int, array{rate_ids: int[], line: object|null}>>
         */
        private $admin_recalculation_rate_ids = array();
        /**
         * What the cart's lookup said about shipping, see get_shipping_answer().
         *
         * @var array{address: string[], rates: array}|null
         */
        private $response_shipping_answer = \null;
        /**
         * What an admin recalculation's lookup said about shipping, by order id and then
         * shipping item id. Kept apart for the same reason as $admin_recalculation_rate_ids.
         *
         * @var array<int, array<int, array{address: string[], rates: array}>>
         */
        private $admin_recalculation_shipping_answers = array();
        /**
         * Tax snapshots captured before an out-of-cart recalculation, keyed by order id,
         * so they can be restored after WC recalculates the order totals.
         *
         * @var array
         */
        private $pre_recalculation_tax_snapshots = array();
        /**
         * Orders WooCommerce is calculating the taxes of in calculate_taxes(), by order id
         * (0 for a new order not saved yet), for split_negative_fees_by_charged_taxes(). The
         * order object itself: its items hold the taxes just calculated, which the saved
         * order does not have yet.
         *
         * @var array<int, WC_Order>
         */
        private $orders_calculating_taxes = array();
        /**
         * The cart whose fees WooCommerce is totalling, for
         * split_cart_negative_fee_by_charged_taxes(). Its items and shipping are taxed by then.
         *
         * @var WC_Cart|null
         */
        private $cart_calculating_fees = \null;
        /**
         * The fees WooCommerce has taxed so far in the cart total, as WC_Cart_Totals holds
         * them, by spl_object_id(), for split_cart_negative_fee_by_charged_taxes().
         *
         * @var object[]
         */
        private $cart_fees_taxed = array();
        /**
         * The taxes split_cart_negative_fee_by_charged_taxes() last gave each discount fee in
         * the cart total, in cents, by the key of $cart_fees_taxed. False for a discount whose
         * taxes changed after a split: it is left alone for the rest of that total.
         *
         * @var array<int, array|false>
         */
        private $cart_fees_split = array();
        /**
         * The taxes split_negative_fees_by_charged_taxes() last gave each discount fee of an
         * order WooCommerce is calculating the taxes of, as the fee's get_taxes( 'edit' ) returns
         * them, by spl_object_id() of the fee, by order id (as $orders_calculating_taxes). False
         * for a discount whose taxes changed after a split: it is left alone for the rest of that
         * calculation.
         *
         * @var array<int, array<int, array|false>>
         */
        private $order_fees_split = array();
        /**
         * Taxes of orders whose tax is locked as they were before the admin saved their
         * items, keyed by order id. Taken on every such save (Recalculate, Update and any
         * other request that saves the items), because the save rebuilds the tax lines from
         * the items' tax and the rate table, with their rounding. Used once the items are
         * saved, see keep_charged_tax_after_saving_order_items().
         *
         * @var array
         */
        private $pre_save_tax_snapshots = array();
        /**
         * Edits of locked orders saved by the order screen's Update button whose note waits
         * for the address to be saved too, keyed by order id: 'snapshot' and 'now', as
         * keep_charged_order_tax() has them. See note_order_screen_tax_edit().
         *
         * @var array
         */
        private $order_screen_tax_edits = array();
        /**
         * Taxable amounts, tax class and tax status of order items as they were before an
         * in-request save changed them, keyed by item id. The REST API saves an edited item
         * before it recalculates the order, so this is the only place the old values are
         * visible.
         *
         * @var array
         */
        private $order_item_base_before_save = array();
        /**
         * Billing and shipping addresses of orders as they were before an in-request save
         * changed them, keyed by order id. Code that saves an order before recalculating it
         * would otherwise leave no trace of the old address.
         *
         * @var array
         */
        private $order_address_before_save = array();
        /**
         * The location WooCommerce taxed each order item for in this recalculation, keyed by
         * spl_object_id(), as it passed it to the item's after-calculate-taxes hook. Only kept
         * for orders being preserved, so the hook can run again on the tax set here.
         *
         * @var array<int, array>
         */
        private $order_item_tax_locations = array();
        /**
         * Line items, fees and shipping lines taken off an order in this request, keyed by
         * order id and item id, as they were saved. Code that removes an item and saves the
         * order before recalculating it leaves no saved copy to compare with otherwise.
         *
         * @var array<int, array<int, WC_Order_Item>>
         */
        private $order_items_removed_in_request = array();
        /**
         * Shipping method ids of shipping lines as they were before an in-request save
         * changed them, keyed by item id. Switching between local pickup and delivery moves
         * the address the order is taxed on without touching an address field.
         *
         * @var array<int, string>
         */
        private $order_shipping_method_before_save = array();
        /**
         * Order items being created, like $orders_created_in_request. WC_Order::add_product()
         * saves the item at once, so it is already saved when the order is recalculated.
         *
         * @var array{objects: array<int, bool>, ids: array<int, bool>}
         */
        private $order_items_created_in_request = array('objects' => array(), 'ids' => array());
        /**
         * Orders being created: spl_object_id() of each order object saved without an id,
         * then the id it was given. A new order had no earlier address its tax was based on.
         *
         * @var array{objects: array<int, bool>, ids: array<int, bool>}
         */
        private $orders_created_in_request = array('objects' => array(), 'ids' => array());
        /**
         * @var bool
         */
        private $is_itemized_tax_display;
        /**
         * Backend tax classes.
         *
         * @var array
         */
        private $backend_tax_classes;
        /**
         * Line items WooCommerce will not apply item tax to.
         *
         * Recorded while the TaxJar request is built and read back when the response is
         * turned into tax rate rows, so both halves share a single taxability decision
         * instead of each re-deriving one. Keyed by TaxJar line item id, values unused.
         *
         * @var array<string, bool>
         */
        private $non_taxable_line_items = array();
        /**
         * Highest rate a line item answered for each rate row, by what identifies the row,
         * since the current cart or order lookup began. See get_rate_to_store() and
         * reset_rate_row_memory().
         *
         * @var float[]
         */
        private $highest_rates_stored = array();
        /**
         * Last rate shipping answered for each rate row, by what identifies the row, since
         * the current cart or order lookup began. See get_rate_to_store() and
         * reset_rate_row_memory().
         *
         * @var float[]
         */
        private $shipping_rates_stored = array();
        /**
         * Ids of the rate rows TaxJar's answers were stored under in this request, as keys.
         * See drop_untaxed_shipping_taxes().
         *
         * @var array<int, true>
         */
        private $rate_ids_written_in_request = array();
        /**
         * Orders a TaxJar answer was applied to in this request, by order id. See
         * record_no_tax_charged().
         *
         * @var array<int, true>
         */
        private $orders_answered_in_request = array();
        /**
         * Orders TaxJar is to be asked about in this request, by order id, also when it is
         * not asked because the order has nothing to send. See override_order_item_taxes().
         *
         * @var array<int, true>
         */
        private $orders_looked_up_in_request = array();
        /**
         * Order items a cart's TaxJar answer was applied to in this request, by
         * spl_object_id(). Checkout taxes a new order's items before the order is saved,
         * so they have no order id yet. See order_was_answered().
         *
         * @var array<int, true>
         */
        private $order_items_answered_in_request = array();
        /**
         * Order meta set when TaxJar answered for an order and taxed none of it. Such an order
         * has no tax lines, and its next edit keeps it at no tax instead of asking TaxJar
         * again as for a new order. See record_no_tax_charged().
         */
        private const NO_TAX_CHARGED_META_KEY = '_wc_connect_taxjar_no_tax_charged';
        /**
         * The US taxes in TaxJar's answers, in the order their rows are saved: City at
         * priority 1, County at 2, Special at 3 and State at 4. See get_answered_rates().
         */
        private const US_RATE_ORDER = array('city_tax_rate', 'county_tax_rate', 'special_tax_rate', 'state_sales_tax_rate');
        /**
         * The tax class each order line item was sent to TaxJar in.
         *
         * Recorded while the TaxJar request for an order is built and read back when the
         * response is turned into tax rate rows, so the answer is written to the class it
         * is about. An order line keeps the class it was added in, which is not always its
         * product's class today. A cart line's class is its product's, so the cart records
         * none. Keyed by TaxJar line item id.
         *
         * @var array<string, string>
         */
        private $line_item_tax_classes = array();
        /**
         * The user who sent the current admin request, recorded on admin_init.
         *
         * Phone order plugins can log in as the customer before they total the cart, so the
         * admin AJAX opt-in checks this user instead of the current one. Null until recorded.
         *
         * @var int|null
         */
        private $admin_ajax_user_id = \null;
        /**
         * Lookups that failed in this request without an answer that is cached.
         *
         * A server error, a rate limit or a timeout is not cached, so a cart totalled
         * several times in one request would ask TaxJar again each time. Keyed by cache
         * key, values are what smartcalcs_request() returned. Kept for this request only,
         * so the next request asks again.
         *
         * @var array<string, mixed>
         */
        private $failed_lookups_in_request = array();
        /**
         * Whether the lookups running now are for a cart, so a shopper is waiting on them.
         *
         * @var bool
         */
        private $is_cart_lookup = \false;
        /**
         * How many lookups in this request got no answer from the tax service.
         *
         * Counted by calculate_tax(): a request that failed or timed out, an answer other
         * than 200, 400 or 404, a failure remembered from earlier, or a 200 that could not
         * be read. A 400 or 404 is an answer about the address, and is not counted. Callers
         * compare it before and after their lookup.
         *
         * @var int
         */
        private $unanswered_lookups = 0;
        /**
         * Whether the main cart's last lookup in this request got no answer.
         *
         * Reset before every total of the main cart. Read when an order is created from it.
         *
         * @var bool
         */
        private $main_cart_lookup_unanswered = \false;
        /**
         * Orders whose Recalculate lookup got no answer, by order id. 'looked_up' until
         * WooCommerce starts calculating their taxes, then 'calculating'.
         *
         * @var array<int, string>
         */
        private $unanswered_recalculations = array();
        /**
         * Orders noted in this request as having no tax because the lookup got no answer, by order id.
         *
         * The order also gets UNTAXED_ORDER_NOTED_META, which a later request reads.
         *
         * @var array<int, true>
         */
        private $untaxed_orders_noted = array();
        /**
         * The admin notice that lists those orders. Null when its class could not be loaded.
         *
         * @var \Automattic\WCServices\Tax\UntaxedOrdersNotice|null
         */
        private $untaxed_orders_notice = \null;
        /**
         * Words in rate row names, translated into the site's language, by site locale.
         *
         * Filled only by a request that had to switch to the site's language to build them.
         *
         * @var array<string, array{tax: string, nullified: string}>
         */
        private static $rate_name_words = array();
        /**
         * Tracks instance.
         *
         * @var WC_Connect_Tracks
         */
        protected $tracks;
        const PROXY_PATH = 'taxjar/v2';
        const OPTION_NAME = 'wc_connect_taxes_enabled';
        const SETUP_WIZARD_OPTION_NAME = 'woocommerce_setup_automated_taxes';
        /**
         * Returned by lookup_order_taxes() when it failed because the order's address
         * cannot be sent to TaxJar, as opposed to TaxJar failing to answer.
         */
        private const ORDER_TAX_LOOKUP_BAD_ADDRESS = 'bad_address';
        /**
         * Time limit in seconds for a cart lookup. A shopper is waiting on it, and each
         * checkout step can wait this long. Placing the order and order lookups keep the
         * API client's limit.
         *
         * @var int
         */
        private const CART_LOOKUP_TIMEOUT = 10;
        /**
         * Returned by lookup_order_taxes() when it failed because the store's own address
         * cannot be sent to TaxJar.
         */
        private const ORDER_TAX_LOOKUP_BAD_STORE_ADDRESS = 'bad_store_address';
        /**
         * Order item props an item's tax depends on: the amounts it is taxed on, and the
         * tax class and status that decide which rates apply.
         */
        private const ORDER_ITEM_TAX_BASE_PROPS = array('total', 'subtotal', 'tax_class', 'tax_status');
        /**
         * Hidden order item meta: the line was added from the order screen to an order whose
         * tax is locked, and no recalculation has noted it yet. See
         * remember_items_added_after_tax_charged().
         */
        private const ADDED_AFTER_TAX_CHARGED_META = '_wc_connect_added_after_tax_charged';
        /**
         * Hidden order meta: the order has the note that it got no tax because the tax service
         * did not answer, and has had no tax since. A checkout resumed or retried for the same
         * order, or a Recalculate in the same outage, adds no second note. Taken off when the
         * order gets tax (see forget_untaxed_order_noted()), so a later outage notes it again.
         *
         * Its value is the order's id. Code that copies an order's meta to another order, as
         * WooCommerce Subscriptions does to a subscription and its renewals, copies the mark
         * with it, and the copy must not count as noted.
         */
        private const UNTAXED_ORDER_NOTED_META = '_wc_connect_untaxed_order_noted';
        /**
         * Option that tells the rate rows saved before a 0% answer stopped changing a row
         * (WOOTAX-416) from the rows saved since, see get_old_rule_rows().
         *
         * `max_id` is the highest rate id when the first lookup ran with this rule, `done`
         * the ids of the older rows a lookup has rewritten since.
         */
        private const OLD_RULE_ROWS_OPTION = 'wc_connect_taxes_rows_saved_before_zero_rate_rule';
        /**
         * The rows saved before the WOOTAX-416 rule, see get_old_rule_rows(). Loaded on first use.
         *
         * @var array{max_id: int, done: array<int, true>}|null
         */
        private $old_rule_rows = \null;
        /**
         * Rows saved before the WOOTAX-416 rule that the current lookup answered at 0%, by id.
         *
         * @var array<int, true>
         */
        private $old_rows_answered_zero = array();
        /**
         * Rows saved before the WOOTAX-416 rule that the current lookup wrote above 0%, by id.
         *
         * @var array<int, true>
         */
        private $old_rows_rewritten = array();
        /**
         * Whether the line (or shipping) whose rates are being stored is taxed by the state, see
         * store_answered_rate(). Only such a line's 0% answers give rows saved before the
         * WOOTAX-416 rule the old rule.
         *
         * @var bool
         */
        private $old_rule_line_taxed_by_state = \false;
        /**
         * WooCommerce's after-calculate-taxes hook for each order item type.
         */
        private const ORDER_ITEM_TAX_HOOKS = array('line_item' => 'woocommerce_order_item_after_calculate_taxes', 'fee' => 'woocommerce_order_item_fee_after_calculate_taxes', 'shipping' => 'woocommerce_order_item_shipping_after_calculate_taxes');
        /**
         * WCS TaxJar integration constructor.
         *
         * @param WC_Connect_API_Client     $api_client          TaxJar API client.
         * @param WC_Connect_Logger         $logger              Logger.
         * @param string                    $wc_connect_base_url WC Connect base URL.
         * @param WC_Connect_Tracks         $tracks              Tracks.
         * @param \Automattic\WCServices\StoreNotices\StoreNoticesNotifier|null $notifier            Notifier.
         */
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Logger $logger, $wc_connect_base_url, \WC_Connect_Tracks $tracks, ?\Automattic\WCServices\StoreNotices\StoreNoticesNotifier $notifier = \null)
        {
        }
        /**
         * Generates an itemized tax rate name based on the provided tax rate and country.
         *
         * @param string $taxjar_rate_name The tax rate name from TaxJar, typically including '_tax_rate'.
         * @param string $to_country       The destination country for the tax calculation.
         * @param array  $jurisdictions    Tax jurisdictions.
         *
         * @return string The formatted tax rate name, in the site's language.
         */
        private static function generate_itemized_tax_rate_name(string $taxjar_rate_name, string $to_country, array $jurisdictions)
        {
        }
        /**
         * Name of the 0% row that keeps a merchant's state-wide rate from applying to a looked-up town.
         *
         * The name is stored with the row and copied to any order it taxes, so it has to say
         * why the merchant's own rate does not apply there. US rows carry the same county and
         * city prefix as the rows TaxJar's rates are stored in.
         *
         * @param string $to_country    The destination country.
         * @param array  $jurisdictions Tax jurisdictions.
         *
         * @return string
         */
        private static function generate_nullified_rate_name(string $to_country, array $jurisdictions)
        {
        }
        /**
         * The part of a 0% row's name that says it stands in for a merchant's state-wide rate.
         *
         * Every such row's name ends with it.
         *
         * @return string
         */
        private static function get_nullified_rate_label()
        {
        }
        /**
         * The translated words in the names of the rate rows a lookup writes, in the site's language.
         *
         * Later lookups find these rows again by name. Checkout runs in the site's language,
         * but the admin (Recalculate, saving an order) runs in the user's, so names built in
         * the request's language gave the same row a name in each. A lookup in one language
         * then never found the rows written in the other to remove them, and renamed every
         * row it reused.
         *
         * Switching the locale reloads every loaded text domain, so it happens only when the
         * request is not in the site's language, and once per request.
         *
         * @return array{tax: string, nullified: string}
         */
        private static function get_rate_name_words()
        {
        }
        public function init()
        {
        }
        /**
         * Are automated taxes enabled?
         *
         * @return bool
         */
        public function is_enabled()
        {
        }
        /**
         * Add our "automated taxes" setting to the core group.
         *
         * @param array $tax_settings WooCommerce Tax Settings
         *
         * @return array
         */
        public function add_tax_settings($tax_settings)
        {
        }
        /**
         * The note for a store based outside the United States.
         *
         * WooCommerce Tax is designed for US stores. The tax service still answers for the
         * other countries get_supported_countries() lists, but no longer officially supports
         * them, so their rates can be wrong. Automated taxes keep working there.
         *
         * @param string $country Two character country code of the store.
         *
         * @return string The note, or an empty string for a US store.
         */
        public function get_outside_us_note($country)
        {
        }
        /**
         * Get the text to show in the tooltip next to automated tax settings.
         */
        private function get_tax_tooltip()
        {
        }
        /**
         * Hack to force keepAlive: true on tax setting tooltip.
         */
        public function fix_tooltip_keepalive()
        {
        }
        /**
         * When automated taxes are enabled, overwrite core tax settings that might break the API integration
         * This is similar to the original plugin functionality where these options were reverted on page load
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/82bf7c58/includes/class-wc-taxjar-integration.php#L66-L91
         *
         * @param mixed $value - option value
         * @param array $option - option metadata
         * @return string new option value, based on the automated taxes state or $value
         */
        public function sanitize_tax_option($value, $option)
        {
        }
        /**
         * Overwrite WooCommerce core tax settings if they are different than expected
         *
         * Ported from TaxJar's plugin and modified to support $this->expected_options
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/82bf7c58/includes/class-wc-taxjar-integration.php#L66-L91
         */
        public function configure_tax_settings()
        {
        }
        /**
         * Countries where a store can turn on automated taxes: the USA, Canada, Australia,
         * the European Union and Great Britain. See: https://developers.taxjar.com/api/reference/#countries
         *
         * WooCommerce Tax is designed for US stores. TaxJar no longer officially supports the
         * other countries, so get_outside_us_note() warns those stores. The list stays, so
         * stores that use automated taxes today keep them.
         *
         * @return array Countries where automated taxes can be turned on.
         */
        public function get_supported_countries()
        {
        }
        /**
         * Check if a given country is supported by TaxJar.
         *
         * @param string $country Two character country code.
         *
         * @return bool Whether or not the country is supported by TaxJar.
         */
        public function is_supported_country($country)
        {
        }
        /**
         * Gets the store's location settings.
         *
         * Modified version of TaxJar's plugin.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/4b481f5/includes/class-wc-taxjar-integration.php#L910
         *
         * The `taxjar_store_settings` return value is guaranteed to be an array carrying
         * all five address keys, matching this method's documented contract. The filter is
         * public and unguarded, so a callback returning null / false / a string would
         * otherwise flow into callers that index it — and, since the address value object
         * declares `array $settings`, into an uncaught TypeError on every cart and checkout
         * render that resolves a base address. A non-array return is treated as "no
         * opinion" and the unfiltered settings are used; keys missing from an array return
         * are backfilled from the unfiltered settings, so callers can keep indexing the
         * result directly.
         *
         * @return array
         */
        public function get_store_settings()
        {
        }
        /**
         * @param $message
         */
        public function _log($message)
        {
        }
        /**
         * @param $message
         */
        public function _error($message)
        {
        }
        /**
         * Wrapper to avoid calling calculate_totals() for admin carts.
         *
         * @param $wc_cart_object
         */
        public function maybe_calculate_totals($wc_cart_object)
        {
        }
        /**
         * Record the user who sent the request, before a wp_ajax_ handler can switch it.
         *
         * Only for the admin AJAX opt-in. Customer-facing checks must use the current user.
         */
        public function record_admin_ajax_user()
        {
        }
        /**
         * Whether a cart totalled in an admin AJAX request is opted in to tax calculation.
         *
         * Checks the user who sent the request, recorded on admin_init, because a phone order
         * plugin can log in as the customer before it totals the cart.
         *
         * @param WC_Cart $wc_cart_object The cart being totalled.
         * @return bool
         */
        private function is_opted_in_admin_ajax_cart($wc_cart_object)
        {
        }
        /**
         * Calculate tax / totals using TaxJar at checkout
         *
         * Unchanged from the TaxJar plugin.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/4b481f5/includes/class-wc-taxjar-integration.php#L471
         *
         * @param WC_Cart $wc_cart_object
         * @return void
         */
        public function calculate_totals($wc_cart_object)
        {
        }
        /**
         * Total a cart again after its lookup, without looking it up again.
         *
         * The shipping packages are cleared, so shipping is priced again too.
         *
         * @param WC_Cart $wc_cart_object The cart.
         */
        private function calculate_cart_totals_again($wc_cart_object)
        {
        }
        /**
         * Drop the shipping answer after a failed lookup, and price shipping again without it.
         *
         * WooCommerce prices shipping before the lookup runs, so a cart totalled again in the
         * same request, such as after its contents changed, has just priced shipping from the
         * earlier answer. With no answer, the saved rates decide, as they do when the first
         * lookup fails.
         *
         * The cart is totalled again with no answer for its lines either, so only its shipping
         * changes. The answers held can be another cart's: Subscriptions totals each recurring
         * cart inside the main cart's total, after the main cart's lines were taxed, and the
         * recurring cart shares its item keys. The line answers are put back afterwards.
         *
         * Another cart totalled during the main cart's total gives the main cart's answer back,
         * as it does after a lookup that answered.
         *
         * @param WC_Cart $wc_cart_object The cart whose lookup failed.
         */
        private function forget_shipping_answer($wc_cart_object)
        {
        }
        /**
         * Drop the answers an earlier total got, before WooCommerce totals the main cart.
         *
         * The answers stay on this object for the rest of the request, and WooCommerce totals
         * the cart before calculate_totals() runs. The Store API batch route totals the cart
         * once per change, so without this a total for a new address or shipping method would
         * be taxed with the previous one's answer. Recurring carts Subscriptions totals inside
         * this total start with no answer too. When calculate_totals() totals the main cart
         * again with its new answers, they are kept.
         *
         * Hooked to woocommerce_before_calculate_totals by init().
         *
         * @param WC_Cart $wc_cart_object The cart being totalled.
         */
        private function forget_answers_before_main_cart_total($wc_cart_object)
        {
        }
        /**
         * Drop the answers held from the last cart lookup, for its lines and its shipping.
         */
        private function forget_answers()
        {
        }
        /**
         * Calculate tax / totals using TaxJar for backend orders.
         *
         * Runs before the admin saves an order's items, as Recalculate and Update do. For
         * an order whose tax is locked (see order_tax_is_locked()), TaxJar isn't asked: the
         * order's taxes are kept in $pre_save_tax_snapshots for
         * keep_charged_tax_after_saving_order_items(), and nothing else is done. That includes
         * a locked order with no tax at all: tax is never added to it in place (see
         * keep_charged_order_tax()).
         *
         * Based on the TaxJar plugin.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/96b5d57/includes/class-wc-taxjar-integration.php#L557
         *
         * @param int $order_id The order whose items are about to be saved.
         * @return void
         */
        public function calculate_backend_totals($order_id)
        {
        }
        /**
         * Get formatted address for tax calculation.
         *
         * Empty fields come back as `false` rather than `''`. That is the historic shape of
         * this array and `Address::to_legacy_options()` is the single place the choice is
         * made, so `get_backend_address()` cannot drift away from it.
         *
         * @param string|null $location_type Location type: 'base', 'shipping', or 'billing'.
         *                                   If null, uses default behavior from get_taxable_address().
         * @return array Address array with to_country, to_state, etc.
         */
        protected function get_address($location_type = \null)
        {
        }
        /**
         * Allow street address to be passed when finding rates
         *
         * Despite the name, no street ever reaches `WC_Tax::find_rates()` — it takes no
         * street argument, and the value this method used to unpack from the tuple was
         * never read. What the callback actually does is accept a location of *four or
         * more* elements where `WC_Tax::get_rates_from_location()` accepts exactly four,
         * so it supplies the rates core skips when this plugin's five-element taxable
         * address is in play. It is public and hooked on `woocommerce_matched_rates`,
         * which core fires from the price-display, shipping-tax and coupon paths.
         *
         * The lookup arguments now come from the same value object `create_or_update_tax_rate()`
         * writes with. Before, this method normalised the city but not the state, so it
         * could not see rows that method had just written: the rate rows existed and
         * these paths returned nothing for them.
         *
         * @param array  $matched_tax_rates Rates core matched; replaced wholesale.
         * @param string $tax_class         Tax class slug.
         * @return array
         */
        public function allow_street_address_for_matched_rates($matched_tax_rates, $tax_class = '')
        {
        }
        public function cleanup_tax_label($rate_name)
        {
        }
        /**
         * Aggregate tax totals by label.
         *
         * When items are taxed at different locations (e.g., services at store address,
         * products at customer address), this combines taxes with the same label into
         * a single line for cleaner display.
         *
         * Example: Two "County Tax" entries ($0.25 + $0.12) become one "County Tax" ($0.37).
         *
         * @param array   $tax_totals Array of tax total objects from WooCommerce.
         * @param WC_Cart $cart       The cart object.
         * @return array Aggregated tax totals.
         */
        public function aggregate_tax_totals($tax_totals, $cart)
        {
        }
        /**
         * Check if local pickup shipping method is selected.
         *
         * @return bool
         */
        protected function is_local_pickup()
        {
        }
        /**
         * Group line items by their tax location.
         *
         * @param array $line_items      Line items with 'tax_location' key.
         * @param bool  $is_local_pickup If true, all items grouped under 'base'.
         * @return array Items grouped by location type.
         */
        protected function group_items_by_location($line_items, $is_local_pickup = \false)
        {
        }
        /**
         * Calculate taxes for items grouped by location.
         *
         * @param array $items_by_location Items grouped by location type.
         * @param float $shipping_amount   Shipping amount.
         * @return array|false Merged taxes or false if any calculation fails.
         */
        protected function calculate_taxes_by_location($items_by_location, $shipping_amount)
        {
        }
        /**
         * Get taxable address.
         *
         * The address is built through {@see Address}, so country/state casing, the
         * comma-list postcode split and the city semicolon rules are applied once here
         * rather than re-derived by each consumer. The return value stays WooCommerce's
         * positional 5-tuple — `Address` is internal and never crosses the filter.
         *
         * When the filter turns a shopper with no address into WooCommerce's estimate at the
         * store, the store street is added after it runs. See
         * add_store_street_to_base_location_estimate().
         *
         * @param string|null $location_type Location type: 'base', 'shipping', or 'billing'.
         *                                   If null, uses woocommerce_tax_based_on option with
         *                                   local pickup override. Null is kept for backward
         *                                   compatibility - internal code always passes explicit type.
         * @return array
         */
        public function get_taxable_address($location_type = \null)
        {
        }
        /**
         * Add the store street to WooCommerce's tax estimate at the store.
         *
         * Since WooCommerce 11.4, a shopper who has not entered a postcode or city yet, at the
         * default customer location "Shop base address", is taxed at the store: a callback on
         * `woocommerce_customer_taxable_address` fills in the store postcode and city. It leaves
         * the street empty, so TaxJar would be asked about the store's postcode and city
         * rather than the store itself.
         *
         * When the filtered address is the store's country, state, postcode and city, with
         * no street, and the shopper entered none of the postcode, city and street, this adds
         * the store street. TaxJar then gets the address local pickup sends, so it answers
         * the store's exact rate. Any other address is returned as it is.
         *
         * @param \Automattic\WCServices\Tax\Address $shopper         The shopper's address, before the filter.
         * @param mixed   $taxable_address The filtered taxable address.
         * @return mixed The filtered address, with the store street at index 4 in that case.
         */
        private function add_store_street_to_base_location_estimate(\Automattic\WCServices\Tax\Address $shopper, $taxable_address)
        {
        }
        /**
         * Get address details of customer for backend orders
         *
         * Derived from the TaxJar plugin.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/4b481f5/includes/class-wc-taxjar-integration.php#L607
         *
         * Sanitization (and the `wp_unslash()` that used to be missing here) now lives in
         * `Address::from_post_request()`, and the empty-field representation comes from
         * `Address::to_legacy_options()` — the same one `get_address()` uses, so the cart and
         * admin-recalculate paths can no longer put different values on the wire for the
         * same empty input.
         *
         * Security: WooCommerce has already verified the nonce and capability by the time
         * `woocommerce_before_save_order_items` fires.
         *
         * This method used to `strtoupper()` postcode, city and street on top of that,
         * which `get_address()` did not — the same order recalculated from the admin and
         * from the cart put differently-cased values on the wire. The casing was kept only
         * because the city feeds the `wp_woocommerce_tax_rates` city column; now that the
         * rate-table seam upper-cases the city at both the write and the lookup, nothing
         * downstream depends on it and the two paths agree.
         *
         * @return array
         */
        protected function get_backend_address()
        {
        }
        /**
         * Fill in the street when an order-items request arrived without one.
         *
         * Core's Recalculate button and line-item delete both post country, state, postcode
         * and city, and the order-screen script (`client/new-order-taxjar.js`) adds `street`
         * to each. When that script did not run (not loaded, stopped by another script's
         * error, or another handler replaced the request data), the key is missing and
         * TaxJar would get no street.
         *
         * The order's saved street is used only when the posted address matches the saved
         * address on the side core read it from. Otherwise the merchant edited the address
         * without saving the order, and pairing the new ZIP with the old street would be
         * worse than sending no street. A street posted empty is the merchant's input and is
         * left alone.
         *
         * @param array|mixed   $address Backend address in the `to_*` shape from `get_backend_address()`.
         * @param WC_Order|bool $order   Order being recalculated.
         * @return array|mixed The address, with `to_street` filled when it was safe to.
         */
        private function fill_missing_backend_street($address, $order)
        {
        }
        /**
         * The order as WooCommerce taxes it after the order screen saves its items.
         *
         * Recalculate and a deletion post the items form, and WooCommerce saves it before it
         * taxes the order, so a shipping method changed in the form decides where the order
         * is taxed: WC_Abstract_Order::get_tax_location() and woocommerce_order_get_tax_location
         * read the saved methods. A deletion then deletes its lines before it taxes the
         * order. This runs before that save, so it returns a copy of the order with the
         * posted methods set on copies of their lines and the lines being deleted left out.
         * The order and its lines are not changed. With nothing to change, the order itself
         * is returned.
         *
         * As wc_save_order_items() does, only the shipping lines listed in shipping_method_id[]
         * are saved: each gets its posted shipping_method, or no method when none is posted.
         * Core unslashes each method again after parsing the form, so it is unslashed here too.
         * A method posted for a line that is not listed is not saved, so it is ignored here.
         *
         * @param WC_Order $order The order.
         * @return WC_Order
         */
        private function get_backend_order_to_tax($order)
        {
        }
        /**
         * Ids of the order lines being deleted from the order screen in this request.
         *
         * WC_AJAX::remove_order_item() saves the posted form, deletes these lines, then
         * taxes the order.
         *
         * @return int[]
         */
        private function get_backend_deleted_item_ids()
        {
        }
        /**
         * The address WooCommerce taxes an order at on the order screen when it is taxed at the store.
         *
         * WC_Abstract_Order::get_tax_location() takes the store address, then applies
         * woocommerce_order_get_tax_location. A Block checkout pickup order is moved there
         * to its pickup location (the _pickup_location_address on its shipping line).
         *
         * @param WC_Order $order The order as core taxes it; see get_backend_order_to_tax().
         * @return array Address in the `to_*` shape of get_backend_address().
         */
        private function get_backend_store_tax_address($order)
        {
        }
        /**
         * Read the TaxJar product tax code encoded in a tax class slug.
         *
         * Stores map a class to a TaxJar category by ending its name with the code, so
         * "Digital Goods 31000" slugs to `digital-goods-31000` and "SaaS 81162000A0000"
         * to `saas-81162000a0000`. The code is the last segment, whatever the class
         * name's word count. Both line item builders go through here so checkout and an
         * admin order recalculation price the same code.
         *
         * The segment counts as a code when it has the shape of one on TaxJar's list:
         * 5 digits (`31000`, and `99999` for exempt), 8 digits (`10105001`), or 7 or 8
         * digits, a letter and 4 digits (`81162000A0000`, `4914606A0001`). Any other
         * word or number, such as the `2` in "Rate 2", is not sent. TaxJar's codes are
         * case-sensitive and the slug is lower case, so the code is sent in upper case.
         *
         * @param string $tax_class Tax class slug ('' for Standard).
         *
         * @return string The code, or '' if the slug does not end in one.
         */
        private static function get_product_tax_code_from_tax_class($tax_class)
        {
        }
        /**
         * Get line items at checkout
         *
         * Based on the TaxJar plugin, with canonical line item IDs added.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/96b5d57/includes/class-wc-taxjar-integration.php#L645
         *
         * @param WC_Cart $wc_cart_object Cart object.
         *
         * @return array Line items keyed by cart item key. Each item's 'id' is the
         *               canonical TaxJar line item ID, not the cart item key.
         */
        protected function get_line_items($wc_cart_object)
        {
        }
        /**
         * Get line items for backend orders
         *
         * Based on the TaxJar plugin, with canonical line item IDs added.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/96b5d57/includes/class-wc-taxjar-integration.php#L695
         *
         * @param WC_Order $order Order object.
         *
         * @return array Line items keyed by order item ID. Each item's 'id' is the
         *               canonical TaxJar line item ID, not the order item ID.
         */
        protected function get_backend_line_items($order)
        {
        }
        protected function get_line_item($id, $line_items)
        {
        }
        /**
         * Replace each line item's product ID with a canonical TaxJar line item ID.
         *
         * The cart path used to key line items by WooCommerce's cart item key and the
         * order path by the numeric order item ID, so the same basket produced two
         * different request bodies — and therefore two different cache keys — depending
         * on which path built it. TaxJar treats `id` as an opaque echo field, so the two
         * paths can agree on one value derived purely from the tax-relevant inputs:
         * product, tax code, quantity, unit price, discount and tax location.
         *
         * Format is `<product_id>-<fingerprint>-<occurrence>`. The product ID stays the
         * first `-` segment because `get_itemized_tax_rates()` recovers the product from
         * it, and `override_cart_item_tax_rates()` / `override_order_item_taxes()` match
         * on the `<product_id>-` prefix. The occurrence counter keeps two otherwise
         * identical lines — an order can legitimately hold the same product twice at the
         * same price — distinct, so neither loses its rate.
         *
         * Rewriting the ids invalidates `$non_taxable_line_items`, which callers record
         * while ids are still context-specific but `get_itemized_tax_rates()` reads back
         * under the canonical id. So this method re-keys that map itself rather than
         * leaving each caller to repair it afterwards: the map is never observable in the
         * stale keying, and a future caller inherits the invariant instead of having to
         * remember it. Callers reset the map before building, so replacing it wholesale
         * here is safe — an entry whose line item did not survive into $line_items (the
         * order path skips zero-priced lines) is dropped, exactly as before. The same goes
         * for `$line_item_tax_classes`.
         *
         * @since 3.6.12
         *
         * @param array $line_items Line items whose 'id' is currently the bare product ID.
         *
         * @return array The same array with 'id' expanded to the canonical ID.
         */
        private function assign_canonical_line_item_ids(array $line_items): array
        {
        }
        /**
         * Normalize a string for cache-key purposes.
         *
         * Trims, collapses runs of whitespace and upper-cases, so that "beverly hills",
         * "Beverly  Hills" and "Beverly Hills " all hash the same. Used only to derive
         * cache keys and line item fingerprints — never to build the request sent to
         * TaxJar, which keeps the merchant's values verbatim.
         *
         * @since 3.6.12
         *
         * @param mixed $value Value to normalize.
         *
         * @return string
         */
        private function normalize_cache_string($value): string
        {
        }
        /**
         * Normalize a numeric value for cache-key purposes.
         *
         * Amounts reach the request body as `wc_format_decimal()` strings with varying
         * precision, so 5, "5" and "5.00" are the same money but three different bytes.
         * Collapses them to one representation. Non-numeric input is left to
         * normalize_cache_string() so a value that is not really a number cannot be
         * silently reinterpreted — notably ZIP codes, where "01234" must never become
         * "1234".
         *
         * @since 3.6.12
         *
         * @param mixed $value Value to normalize.
         *
         * @return string
         */
        private function normalize_cache_number($value): string
        {
        }
        /**
         * Build the cache signature for a TaxJar request body.
         *
         * Hashing the raw JSON makes the cache byte-sensitive: a differently-cased city,
         * a stray double space in a street address or "5" versus "5.00" for the same
         * price all miss a cache entry that would have answered correctly. This projects
         * the body onto a canonical form first — whitespace and case folded, amounts
         * given one representation, key order fixed, line items sorted — so equivalent
         * requests share one entry.
         *
         * Only the cache key is derived from this. The body sent to TaxJar is untouched.
         *
         * @since 3.6.12
         *
         * @param string $json Encoded TaxJar request body.
         *
         * @return string Canonical signature, or the input unchanged if it will not decode.
         */
        private function get_cache_signature($json): string
        {
        }
        /**
         * Recursively canonicalize a request body for cache-key derivation.
         *
         * Numeric normalization is applied by field name rather than by looking at the
         * value, because several address fields hold digit-only strings that must keep
         * their exact form (a leading-zero ZIP above all).
         *
         * @since 3.6.12
         *
         * @param mixed  $value Value to canonicalize.
         * @param string $key   Key the value was found under.
         *
         * @return mixed
         */
        private function canonicalize_cache_payload($value, $key = '')
        {
        }
        /**
         * Override tax rates for individual cart items.
         *
         * This filter intercepts WooCommerce's tax rate lookup and returns
         * the correct rates for each item based on its tax location (base vs shipping).
         * This enables mixed carts where some items are taxed at the store address
         * and others at the customer's shipping address.
         *
         * @param array  $item_tax_rates Tax rates found by WooCommerce's native lookup.
         * @param object $item           Cart item object with product, quantity, etc.
         * @param object $cart           The WC_Cart object.
         * @return array Tax rates to use for this item.
         */
        public function override_cart_item_tax_rates($item_tax_rates, $item, $cart)
        {
        }
        /**
         * Re-apply TaxJar-calculated taxes to order items after WooCommerce recalculates them.
         *
         * When the Store API creates an order from a cart, it calls $order->calculate_taxes()
         * which looks up tax rates using the customer's address. For mixed-location carts
         * (some items taxed at base, others at customer address), the customer-address lookup
         * can zero out taxes for base-taxed items. This hook restores the correct TaxJar rates.
         *
         * @param WC_Order_Item $item             The order item.
         * @param array         $calculate_tax_for Tax calculation arguments.
         */
        public function override_order_item_taxes($item, $calculate_tax_for)
        {
        }
        /**
         * Tax a shipping rate from what the cart's lookup said about shipping.
         *
         * Runs for every method offered, at its own price, on the pass after the lookup:
         * calculate_totals() clears the saved package rates so they are worked out again.
         *
         * @internal Hooked to woocommerce_calc_shipping_tax.
         *
         * @param mixed $taxes Taxes WooCommerce worked out from the rate table.
         * @param mixed $price Price of the shipping rate.
         * @return mixed
         */
        public function override_cart_shipping_taxes($taxes, $price)
        {
        }
        /**
         * Tax an order's shipping line from what a lookup said about shipping.
         *
         * @internal Hooked to woocommerce_order_item_shipping_after_calculate_taxes.
         *
         * @param WC_Order_Item_Shipping $item              The shipping line.
         * @param array                  $calculate_tax_for Address and tax class WooCommerce taxed it for.
         */
        public function override_order_shipping_taxes($item, $calculate_tax_for = array())
        {
        }
        /**
         * Whether a shipping answer is about the address WooCommerce is taxing.
         *
         * It can be taxing another one: a plugin shipping a cart's packages to several
         * addresses moves the customer for each of them.
         *
         * Case doesn't count, as in the rate table. For local pickup the cart is answered for
         * the store with its city upper-cased, while the order is taxed at the store's city as
         * entered in the settings.
         *
         * @param array   $answer  A shipping answer, see get_shipping_answer().
         * @param \Automattic\WCServices\Tax\Address $address The address being taxed.
         * @return bool
         */
        private function is_shipping_answer_for_address(array $answer, \Automattic\WCServices\Tax\Address $address)
        {
        }
        /**
         * Remember the cart item an order item was created from.
         *
         * @internal Hooked to woocommerce_checkout_create_order_line_item.
         *
         * @param WC_Order_Item_Product $item          The order item being created.
         * @param string                $cart_item_key The key of the cart item it was copied from.
         *
         * @since 3.7.3
         */
        public function remember_order_item_cart_item_key($item, $cart_item_key)
        {
        }
        /**
         * Find the TaxJar line an order item was sent as at checkout.
         *
         * Lines are matched on the product, the variation when there is one. When the cart
         * holds that product on more than one line, the order item is matched to the cart
         * line it was created from: the same product can be on two lines at different
         * prices, and TaxJar can answer them differently. That is the cart item key
         * WooCommerce passed when it created the item, or else the cart line with the same
         * quantity and amounts. Without either, a line TaxJar taxed is used.
         *
         * @param WC_Order_Item_Product $item Order item.
         * @return string|null The line id, or null when the product was not sent.
         */
        private function find_order_item_line_key($item)
        {
        }
        /**
         * Take the rate ids an admin recalculation looked up for an order item.
         *
         * Each entry is removed as it is read, so it applies to the recalculation it was
         * looked up for and not to a later one in the same request.
         *
         * @param WC_Order_Item $item The order item being taxed.
         * @return array{rate_ids: int[], line: object|null}|null Rate ids and TaxJar's answer
         *                                                       line, or null when the item
         *                                                       was not looked up.
         */
        private function take_admin_recalculation_rate_ids($item)
        {
        }
        /**
         * Tax an order item at the given rate rows, replacing what WooCommerce found.
         *
         * The percentages come from TaxJar's answer for the item when it is given. Rows are
         * shared by every product in a tax class, so they hold the highest rate a line
         * answered (see get_rate_to_store()): an item TaxJar answered as exempt would
         * otherwise pay the rate of a taxed item beside it.
         *
         * Only a taxable item pays item tax, as in WooCommerce. A "Shipping only" product is
         * sent to TaxJar as taxable because its rate rows carry the shipping tax, so it has
         * rate ids here, but they are not for the item itself.
         *
         * @param WC_Order_Item_Product $item          The order item.
         * @param array                 $rate_ids      Tax rate ids.
         * @param object|null           $response_line TaxJar's breakdown line for the item.
         */
        private function set_order_item_taxes_from_rate_ids($item, array $rate_ids, $response_line = \null)
        {
        }
        /**
         * Formerly set a line's tax to TaxJar's per-line answer through `woocommerce_calc_tax`.
         *
         * It matched a line by comparing one tax rate id per line with the rate WooCommerce
         * was using. Since 3.2.0 each line stores a list of rate ids, so it never matched and
         * returned `$taxes` unchanged. TaxJar's per-line answers are applied by
         * override_cart_item_tax_rates() and override_order_item_taxes() instead.
         *
         * The plugin no longer hooks it. It is kept so that code calling it directly does not
         * break, and will be removed in a later release.
         *
         * @deprecated 3.7.8 No longer hooked to `woocommerce_calc_tax`. Returns `$taxes` unchanged.
         *
         * @param array $taxes Taxes WooCommerce calculated, keyed by tax rate id.
         * @param float $price Price the taxes were calculated on.
         * @param array $rates Tax rates used.
         * @return array The `$taxes` passed in.
         */
        public function override_woocommerce_tax_rates($taxes, $price, $rates)
        {
        }
        /**
         * Set customer zip code and state to store if local shipping option set
         *
         * Derived from the TaxJar plugin.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/82bf7c587/includes/class-wc-taxjar-integration.php#L653
         *
         * This is a callback on `woocommerce_customer_taxable_address`, and that filter is
         * fired with two different tuple lengths depending on who fires it:
         *
         * - WooCommerce core (`WC_Customer::get_taxable_address()`) passes **four** elements —
         *   country, state, postcode, city. `WC_Tax::get_rates_from_location()` then gates on
         *   `count( $location ) === 4`, a strict comparison, so a five-element return makes
         *   core skip `WC_Tax::find_rates()` and hand back an empty rate set.
         * - This plugin (`get_taxable_address()`) passes **five**, the fifth being the street,
         *   which `get_address()` reads off index `[4]`.
         *
         * The callback therefore returns a tuple of exactly the length it was handed. It used
         * to key the length off whether the street was empty instead, which returned five
         * elements into core's four-element pipeline on any local-pickup checkout where the
         * store has a street address configured, and dropped the street slot from the
         * plugin's own pipeline whenever the street was empty.
         *
         * @param array $address Positional taxable-address tuple, four or five elements.
         * @return array The tuple with the base address substituted for local pickup,
         *               its length clamped to four or five elements to match the input.
         */
        public function append_base_address_to_customer_taxable_address($address)
        {
        }
        /**
         * This method is used to override the TaxJar result.
         *
         * The tax node is validated by calculate_tax() before this is called, so
         * in-plugin callers always pass an object. The type check below is a net for
         * third-party callers of this public method: overriding a rate is meaningless
         * without a tax object, and a property write on a non-object is the very fatal
         * this method exists to prevent. Malformed *inner* members (a missing/null
         * breakdown or shipping, a non-object line item) are tolerated further down.
         *
         * @param mixed $taxjar_resp_tax TaxJar response tax node. Expected to be an object.
         * @param array $body            Body of TaxJar request.
         *
         * @return mixed The tax object with its rates overridden, or the input returned
         *               unchanged when it is not an object.
         */
        public function maybe_override_taxjar_tax($taxjar_resp_tax, $body)
        {
        }
        /**
         * Validates a TaxJar nexus address against the shared address schema.
         *
         * Delegates to `Address::validate()`, and because `calculate_tax()` sends the
         * normalised address, the address is checked in the shape it is sent.
         *
         * Country is always required. State is required for the US only; see the inline
         * comment for the measurement behind that, and for why requiring it everywhere
         * would reject the plugin's own nexus for stores without a base state.
         *
         * Validation is deliberately confined to the fields the value object reads. Extra
         * keys supplied by a filter are neither validated nor rewritten; `calculate_tax()`
         * passes them straight through to the request body.
         *
         * @param  mixed $address Nexus address, as returned by `woocommerce_taxjar_nexus_address`.
         *
         * @return bool
         */
        private function is_nexus_address_valid($address): bool
        {
        }
        /**
         * Calculate sales tax using SmartCalcs
         *
         * Direct from the TaxJar plugin, without Nexus check.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/96b5d57/includes/class-wc-taxjar-integration.php#L247
         *
         * @return array|boolean
         */
        public function calculate_tax($options = array())
        {
        }
        // End calculate_tax().
        /**
         * Project the address out of a request body, for validation and the nexus gate.
         *
         * This must report what the body actually carries. Country and state are
         * upper-cased because they are compared against the literal `'US'` and against
         * each other, and this runs from the public `validate_taxjar_request()`, which
         * any caller can hand a hand-built body. Postcodes are returned verbatim:
         * normalising them here would make the value that is validated differ from the
         * value that is sent. Postcode normalisation belongs where the body is
         * assembled, in `calculate_tax()`.
         *
         * @param array $body Request body.
         *
         * @return array
         */
        private function get_address_parts($body)
        {
        }
        /**
         * Get itemized tax rates from TaxJar response.
         *
         * @param array  $taxes        The tax data array that will be modified and returned.
         * @param object $taxjar_taxes TaxJar response object.
         * @param array  $options      Cart data used for tax calculation.
         *
         * @return array
         */
        private function get_itemized_tax_rates($taxes, $taxjar_taxes, $options): array
        {
        }
        /**
         * Store a rate TaxJar answered in the address's rate row, unless the rate is 0%.
         *
         * The rows are what WooCommerce charges when a lookup fails, and every order the
         * table taxes without one. A 0% answer is often about one order rather than the
         * address: clothing under $110 in New York, say. Stored, it would lower the rate
         * for every later order to the address, so a failed lookup would charge them no
         * tax. So a 0% rate adds no row and leaves an existing row as it is, unless the row
         * was saved before this rule and not rewritten since: the first lookup that answers
         * such a row at 0% for a line (or shipping) the state taxes deletes it, once (see
         * get_old_rule_rows()). A line the state exempts leaves it as it is. A failed lookup then
         * charges the last rate above 0% stored for the address, or no tax when there
         * never was one. When a rate drops to 0% for everyone, as in a tax holiday, the row
         * keeps the old rate until a lookup answers above 0% again.
         *
         * A 0% rate gets no rate id, so the line is not taxed under it. A 0% row added
         * beside a state-wide rate (see shadow_unscoped_rates_above_components()) stays as
         * it is. A priority with no row is not reported, so that 0% row is still added where
         * a merchant's state-wide rate would add to the rates TaxJar answered.
         *
         * @param array  $location        Location in the `to_*` shape.
         * @param float  $rate            Rate to store, as a percentage.
         * @param string $tax_class       Tax class of the row.
         * @param int    $freight_taxable Whether shipping is taxed.
         * @param int    $priority        Priority of the row.
         * @param string $rate_name       Name of the row.
         *
         * @return array{rate_id: int|null, row_id: int|null} The id to tax the line under, null for a 0% rate,
         *                                                     and the id of the address's row at the priority,
         *                                                     written or kept, null when there is none.
         */
        private function store_answered_rate(array $location, $rate, $tax_class, $freight_taxable, $priority, $rate_name)
        {
        }
        /**
         * The rate rows saved before a 0% answer stopped changing a row (WOOTAX-416).
         *
         * Before that rule, every lookup wrote each rate it answered into the address's row,
         * 0% too. That healed a row holding a wrong rate with the next lookup. Since the rule,
         * a 0% answer leaves a row as it is, so a row a table already held with a wrong rate
         * would never heal: 3.7.7 saved a coat and a shirt answered in one cart in two orders
         * (Albany, NY) as a row named City Tax holding County's 4%, so the table charged 12%
         * for an 8% address, and Albany's 0% City answer never touches it. Nothing in the
         * table tells such a row from a real 4% City rate.
         *
         * So the rows saved before the rule get the old rule once (see apply_old_rule_once()):
         * the first lookup that answers for one deletes it for a 0% answer to a line (or
         * shipping) the state taxes, and rewrites it for an answer above 0%. A row it rewrote
         * follows the new rule from then on.
         *
         * The highest rate id is recorded when the first lookup runs with this rule. Until
         * then no lookup has changed a row under it, so every row up to that id was saved
         * before it. The ids of the older rows rewritten since are kept with it, as a rewritten
         * row keeps its id. Deleted rows need no record.
         *
         * @return array{max_id: int, done: array<int, true>}
         */
        private function get_old_rule_rows()
        {
        }
        /**
         * The stored record of the rows saved before the WOOTAX-416 rule, see get_old_rule_rows().
         *
         * A record that is not what this class writes takes no row for an old one, so the rule
         * deletes nothing: taking every row for an old one again could delete rows saved since.
         *
         * @param bool $fresh Read it from the database rather than the object cache, for the
         *                    rows another request has recorded since this one read it.
         * @return array{max_id: int, done: array<int, true>}|null Null when there is none yet.
         */
        private function read_old_rule_rows_option($fresh = \false)
        {
        }
        /**
         * Whether a lookup gives a row the old rule, see get_old_rule_rows().
         *
         * Only a row saved before the rule and not rewritten since. VAT rows are shared by
         * the whole country, so they are left to the new rule.
         *
         * @param int    $rate_id   Id of the row.
         * @param string $rate_name Name of the tax written to the row.
         * @return bool
         */
        private function gets_old_rule($rate_id, $rate_name)
        {
        }
        /**
         * Whether TaxJar taxes a line (or shipping) at the state level, see store_answered_rate().
         *
         * @param array $answered_rates Rates of the line, by TaxJar key, see get_answered_rates().
         * @return bool
         */
        private static function is_taxed_by_state(array $answered_rates)
        {
        }
        /**
         * Give the rows saved before the WOOTAX-416 rule the old rule, once, at the end of a lookup.
         *
         * An old row answered at 0% for a line the state taxes is deleted, unless another line
         * of the lookup answered it above 0%: as before the rule, a row keeps the highest rate a
         * line answered. An old row written above 0% is recorded as done, so a later 0% answer
         * leaves it as it is.
         * Orders keep the name and rate they were charged.
         *
         * The record is read again from the database just before it is saved, and the ids are
         * added to it, so a lookup running at the same time in another request does not lose
         * the ids it recorded.
         */
        private function apply_old_rule_once()
        {
        }
        /**
         * Move the address's rows for the answered taxes to the priorities the answer stores them at.
         *
         * Each tax is stored at the priority of its place in get_answered_rates(). Before that,
         * a tax went to the priority of its place in the answer, so a table saved by 3.7.7 or
         * earlier from an answer that listed the taxes in another order holds them at other
         * priorities: Albany as Special, City, County, State. The lookup writes each rate
         * above 0% into the row at its priority, which can be another tax's row, and leaves
         * a row as it is for a 0% rate (see store_answered_rate()). That row could then keep
         * the rate of a tax that also gets a row of its own, and the table would charge it
         * twice: 12% for Albany's 8%.
         *
         * So before the rates are stored, each answered tax's row moves to its priority, with
         * its rate. A tax with two rows keeps one, the one at its priority or else the highest
         * rate, and the other goes, as it charged the tax twice. Orders keep the name and rate
         * they were charged.
         *
         * Only the address's own rows are moved: limited to exactly its postcode and city, in
         * the tax class, with the name a lookup gives the tax. A row stays where it is when
         * another row would stay at the priority it would move to: a merchant's own row, a 0%
         * row beside a state-wide rate, or a row for a tax this answer does not list.
         *
         * @param array  $location      Location in the `to_*` shape, as written.
         * @param string $tax_class     Tax class of the rows.
         * @param array  $answered      The answered rates, by TaxJar key, from get_answered_rates().
         * @param string $to_country    Destination country.
         * @param array  $jurisdictions County and city names, as used in the rows' names.
         */
        private function seat_rows_by_tax(array $location, $tax_class, array $answered, $to_country, array $jurisdictions)
        {
        }
        /**
         * The rates in a line of TaxJar's answer, by TaxJar key, in the order they are stored.
         *
         * Each rate is stored in the row of its place in this list: the first at priority 1,
         * the second at 2, and so on. So a tax has to get the same place in every answer with
         * the same taxes, whatever order TaxJar lists them in. TaxJar usually lists US taxes as
         * City, County, Special and State, but not always: one answer for Albany, NY listed
         * Special, County, City and State. Taken in that order, it renamed the City row to
         * "Special Tax", so orders showed their city tax under that name, and two lines in one
         * cart could put the same tax in two rows and charge it twice from the table.
         *
         * The US taxes come first, in their usual order, so the rows saved before keep their
         * priorities. Any other rate follows, sorted by key. The combined rate and anything
         * that is not a rate are left out.
         *
         * @param object|array $line A breakdown line of the answer: an item or shipping.
         * @return array<string, mixed> Rates by TaxJar key, such as `city_tax_rate`.
         */
        private static function get_answered_rates($line)
        {
        }
        /**
         * What a lookup says about the tax on shipping, for the order it was asked about.
         *
         * WooCommerce always taxes shipping from the rate table, which cannot say this. Whether
         * shipping is taxed can depend on what is in the cart: TaxJar taxes shipping to Brooklyn
         * with a standard item, and not with only exempt clothing. The table holds one row per
         * town and tax class, kept from whichever order wrote it. And a merchant's row limited
         * to a ZIP list, a wildcard or a city can outrank the row for the town, so its rate and
         * Shipping setting would apply to an address TaxJar has answered for.
         *
         * The answer is the rates to tax shipping at, none when shipping is not taxed. Their
         * percentages are TaxJar's for shipping, not what the shared row holds. The rate table
         * is left as it is, so everything that reads it without a lookup still gets what it
         * did. A lookup that decides nothing about shipping gives null, and WooCommerce's result
         * from the table stands:
         *
         * - A merchant's own shipping tax class, whose rows the merchant chose.
         * - A taxable answer without a shipping breakdown, which has no rates to use.
         * - Florida's rule, see is_florida_shipping_tax_required(): TaxJar says not taxable, and
         *   the rows are what charges it.
         *
         * Shipping unticked keeps that rate off shipping, on a town's own row and on a merchant's
         * row the table would use instead of one of ours at its priority (see
         * get_priorities_unticked_for_shipping()). The other rates TaxJar answered for shipping
         * are still charged. A tick where TaxJar does not tax shipping can't be honored, since
         * it can't be told from the row a taxable order left behind. So a merchant can switch
         * shipping tax off for a rate, but not on.
         *
         * @param array       $taxes         The lookup's result, with the rows it wrote.
         * @param array       $location      Location in the `to_*` shape, as written.
         * @param object|null $shipping_line The answer's breakdown line for shipping.
         * @return array{address: string[], rates: array}|null
         */
        private function get_shipping_answer(array $taxes, array $location, $shipping_line = \null)
        {
        }
        /**
         * Priorities at which the rate table, for the address looked up, uses a row with
         * Shipping unticked.
         *
         * The table uses one row per priority. A merchant's row limited to a ZIP list, a
         * wildcard or a city outranks the town's own row at its priority, so on its own the
         * table charges no shipping tax at that priority when the merchant unticked it. No
         * lookup writes or changes those rows, so the untick is the merchant's choice. Shipping
         * then pays nothing at that priority, as the merchant's Shipping setting says, and
         * TaxJar's rates at the other priorities, as when one of the town's own rows is
         * unticked.
         *
         * A row at a priority the lookup did not write, such as a local tax the merchant adds
         * on top, takes no rate of ours, so it doesn't change what TaxJar's answer charges. A
         * state-wide row and the 0% rows a lookup adds never outrank the town's own row.
         *
         * @param array $location Location in the `to_*` shape, as written.
         * @return int[]
         */
        private function get_priorities_unticked_for_shipping(array $location)
        {
        }
        /**
         * Whether shipping is taxed in Florida although TaxJar says it is not.
         *
         * @see https://github.com/Automattic/woocommerce-services/issues/2531
         * @see https://floridarevenue.com/faq/Pages/FAQDetails.aspx?FAQID=1277&IsDlg=1
         *
         * According to the Florida Department of Revenue, sales tax must be charged on
         * shipping costs if the customer does not have an option to avoid paying the
         * merchant for shipping costs by either picking up the merchandise themselves
         * or arranging for a third party to pick up the merchandise and deliver it to
         * them.
         *
         * Normally TaxJar enables taxes on shipping by default for Florida to
         * Florida shipping, but because WooCommerce uses a single account, a nexus
         * cannot be added for Florida (or any state) which means the shipping tax
         * is not enabled. So, we will enable it here by default and give merchants
         * the option to disable it if needed via filter.
         *
         * @param array $location Location in the `to_*` shape, with `from_state`.
         * @return bool
         */
        private function is_florida_shipping_tax_required($location)
        {
        }
        /**
         * The rate to store in a rate row for a rate TaxJar answered.
         *
         * A row is shared by every line in its tax class at an address, but TaxJar answers per
         * line, by price. Clothing under $110 in Albany, NY has no state tax, for example, so a
         * subscription whose first payment is over $110 and whose renewal is under it gets two
         * answers for one row, in one request.
         *
         * A line is charged its own answer whatever the row holds (get_looked_up_rates()). The
         * row is read by the tax lines of the order and of the subscription, and by a later
         * failed lookup. So within one cart or order lookup it keeps the highest rate a line
         * answered, or a tax line would show 0% next to the tax it carries. The memory starts
         * over with each order lookup (reset_rate_row_memory()), so one order's answers do
         * not decide another order's rows in the same process.
         *
         * Only line items call this. Shipping writes its own answer to its Standard row, which
         * can be lower than a line's, and WooCommerce charges shipping that row's rate. So once
         * shipping has answered for a row in this request, this returns shipping's answer, or a
         * later lookup with no shipping breakdown would charge shipping a line's higher rate.
         * Not when shipping answered 0%, which is not stored (see store_answered_rate()): the
         * row then holds the lines' rate, and a line taxed above 0% always has a row to carry it.
         *
         * @param array  $location  Address the row is for.
         * @param string $tax_class Tax class of the row.
         * @param int    $priority  Priority of the row.
         * @param float  $rate      Rate TaxJar answered, as a percentage.
         *
         * @return float
         */
        private function get_rate_to_store(array $location, $tax_class, $priority, $rate)
        {
        }
        /**
         * Forget the rates remembered for the rate rows.
         *
         * Called when a lookup starts for an order. A checkout's carts share one memory, as
         * Subscriptions totals the recurring carts and the main cart in one request, but an
         * order recalculated by the REST API, WP-CLI or a scheduled job is its own lookup, and
         * one process can recalculate many orders.
         */
        private function reset_rate_row_memory()
        {
        }
        /**
         * What identifies a rate row for get_rate_to_store().
         *
         * @param array  $location  Address the row is for.
         * @param string $tax_class Tax class of the row.
         * @param int    $priority  Priority of the row.
         *
         * @return string
         */
        private static function get_rate_row_key(array $location, $tax_class, $priority)
        {
        }
        /**
         * Normalize a city value for safe round-trips through WooCommerce's tax rate tables.
         *
         * `WC_Tax::_update_tax_rate_cities()` treats `;` as a multi-city separator (it
         * `explode(';', ...)`s the input), but `WC_Tax::find_rates()` queries the city
         * column with a single `location_code = '<CITY>'` literal — so a checkout city
         * containing `;` (e.g. typo'd `Casse;Berry`) gets stored as two separate location
         * rows (`CASSE`, `BERRY`) yet looked up as the joined string `CASSE;BERRY`.
         * That asymmetry causes `find_rates()` to miss on every subsequent calculation,
         * which makes `create_or_update_tax_rate()` insert a fresh row each checkout —
         * unbounded growth of `wp_woocommerce_tax_rates`. See WOOTAX-19.
         *
         * Stripping `;` (and collapsing the resulting whitespace runs) before any path
         * touches the tax-rate tables or the TaxJar API restores the round-trip.
         *
         * @deprecated 3.6.12 Use {@see \Automattic\WCServices\Tax\Address::normalize_city()} instead.
         *
         * The canonical implementation now lives on the address value object, so the
         * normalisation policy has one home rather than one copy per consumer. This
         * method is retained as a delegate — it is `protected static`, so a subclass
         * outside this repository may be calling it, and removing it would break that
         * subclass on load.
         *
         * The `_deprecated_function()` notice can be raised as of this release because
         * the last in-repo caller has moved to the value object. Until then the notice
         * would have fired on every checkout.
         *
         * The non-string guard is preserved: this method has always returned its
         * argument untouched when handed a non-string, and callers may rely on that.
         *
         * @param string $city Raw city value, possibly user-entered.
         * @return string Normalized city, safe for `_update_tax_rate_cities` and `find_rates`.
         */
        protected static function normalize_city($city)
        {
        }
        /**
         * Add or update WooCommerce tax rate.
         *
         * @param  array     $location
         * @param  int|float $rate
         * @param  string    $tax_class
         * @param  int       $freight_taxable
         * @param  int       $rate_priority
         * @param  string    $tax_rate_name
         *
         * @return int
         */
        public function create_or_update_tax_rate($location, $rate, $tax_class = '', $freight_taxable = 1, $rate_priority = 1, $tax_rate_name = 'Tax')
        {
        }
        /**
         * The rate row create_or_update_tax_rate() writes a rate to for an address, if there is one.
         *
         * The row `WC_Tax::find_rates()` matched at the priority. `find_rates()` keeps one row
         * per priority, so a priority with no row leaves a gap in its list: a 0% rate is not
         * stored (see store_answered_rate()), and a merchant can number rows as they like.
         * Taking the row at the priority's position in the list would take another
         * priority's row.
         *
         * @param \Automattic\WCServices\Tax\Address $address       Address, as written.
         * @param string  $tax_class     Tax class.
         * @param int     $rate_priority Priority of the row being written.
         * @param string  $tax_rate_name Name of the row being written; 'VAT' for a country-wide row.
         *
         * @return array The row in the shape `WC_Tax::find_rates()` returns, keyed by its id. Empty when there is none.
         */
        private function find_rate_row_to_reuse(\Automattic\WCServices\Tax\Address $address, $tax_class, $rate_priority, $tax_rate_name)
        {
        }
        /**
         * Whether a tax rate row is restricted to any postcode or city.
         *
         * @param int $rate_id Tax rate ID.
         *
         * @return bool
         */
        private function tax_rate_has_locations($rate_id)
        {
        }
        /**
         * Rate rows in a tax class limited to exactly the postcode and city written for an address.
         *
         * These are the rows create_or_update_tax_rate() writes for the address, though a
         * merchant can add a row of the same shape. A row limited to more or other places
         * (a ZIP list, a wildcard, a city alone) is not one of them. An address with no
         * postcode and no city has none: a row limited to neither is a state-wide row.
         *
         * @param \Automattic\WCServices\Tax\Address $address   Address, as written.
         * @param string  $tax_class Tax class.
         *
         * @return array[] Rows, oldest first, with `tax_rate_id`, `tax_rate_name`, `tax_rate_priority`, `tax_rate` and `tax_rate_shipping`.
         */
        private function get_rates_scoped_to_address(\Automattic\WCServices\Tax\Address $address, $tax_class)
        {
        }
        /**
         * The row create_or_update_tax_rate() reuses for an address, in the shape `WC_Tax::find_rates()` returns.
         *
         * The row `WC_Tax::find_rates()` matched at the priority's position when it is
         * limited to exactly the address's postcode and city. Otherwise a row limited to
         * exactly them at the priority, if there is one: the one written beside a row that
         * covers more than the address.
         *
         * @param \Automattic\WCServices\Tax\Address $address    Address, as written.
         * @param string  $tax_class  Tax class.
         * @param int     $priority   Priority of the row being written.
         * @param int     $matched_id Id of the row `WC_Tax::find_rates()` matched.
         *
         * @return array Empty when there is no row to reuse.
         */
        private function get_rate_for_address(\Automattic\WCServices\Tax\Address $address, $tax_class, $priority, $matched_id)
        {
        }
        /**
         * Whether a rate row is limited to exactly the postcode and city written for an address.
         *
         * This is what ties a row to the address a lookup wrote it for.
         *
         * @param array   $locations Location codes the row is limited to, by type (`postcode`, `city`).
         * @param \Automattic\WCServices\Tax\Address $address   Address, as written.
         *
         * @return bool
         */
        private function is_rate_scoped_to_address(array $locations, \Automattic\WCServices\Tax\Address $address)
        {
        }
        /**
         * Remove the rows an earlier lookup wrote for an address above the ones just written.
         *
         * Components are written at priorities 1 to N by position. When TaxJar returns fewer
         * of them for an address than it did before (a special district ends, say), the rows
         * the earlier lookup wrote above N are not rewritten. They still match the address,
         * so everything that reads the rate table (REST and POS orders, shipping) would
         * charge them on top. Checkout and Recalculate apply only the rate ids TaxJar returned.
         *
         * A row goes only when it has the name a lookup gives a component for this address
         * and is limited to exactly its postcode and city, in the same tax class. Merchant
         * rows, the 0% rows added beside state-wide rates, other tax classes and other
         * towns are left alone. So is everything for an address with no postcode or city,
         * since its rows are limited to no place, as a merchant's state-wide rows are.
         *
         * The rows are deleted rather than set to 0%: a 0% row would add a $0 tax line to
         * every order taxed from the table. Orders keep the name and rate they were charged.
         *
         * @param array  $location      Location in the `to_*` shape, as written.
         * @param string $tax_class     Tax class the components were written in.
         * @param int[]  $priorities    Priorities the components were written at.
         * @param array  $jurisdictions County and city names, as used in the rows' names.
         */
        private function remove_stale_components($location, $tax_class, array $priorities, array $jurisdictions)
        {
        }
        /**
         * Priorities of the state-wide rows (no postcode or city) that apply to an address.
         *
         * WC_Tax::find_rates() cannot answer this once a 0% row stands beside such a row,
         * since the 0% row outranks it at that priority.
         *
         * @param \Automattic\WCServices\Tax\Address $address   Address, as written.
         * @param string  $tax_class Tax class.
         *
         * @return int[]
         */
        private function get_unscoped_rate_priorities(\Automattic\WCServices\Tax\Address $address, $tax_class)
        {
        }
        /**
         * Remove an address's 0% rows that no longer stand beside a state-wide rate.
         *
         * For each state-wide row above the components, shadow_unscoped_rates_above_components()
         * adds a 0% row for the address at that row's priority. When the merchant deletes
         * that row, or moves it to another priority, the 0% row is left behind: an order
         * taxed from the table gets a $0 tax line for it, and a second one once the moved
         * row is shadowed at its new priority. This removes the address's 0% rows at any
         * priority that no longer has a state-wide row. Run it before
         * shadow_unscoped_rates_above_components(), which then adds what is missing.
         *
         * A 0% row is never left at a priority the components use: the lookup that writes
         * a component there finds the 0% row in its place and reuses it.
         *
         * Doing this when a town is looked up again keeps it to the rows of that town. Every
         * order whose tax is looked up passes through here, and it needs nothing from the
         * merchant's edit of the state-wide row, which could also come from an import.
         *
         * Only 0% rows limited to exactly the address's postcode and city, in the same tax
         * class, whose name ends with the label they are given, are removed, so a merchant's
         * own 0% rows are never touched.
         *
         * @param array  $location  Location in the `to_*` shape, as written.
         * @param string $tax_class Tax class the components were written in.
         */
        private function remove_unneeded_nullified_rates($location, $tax_class)
        {
        }
        /**
         * Whether a rate row is one of the 0% rows added beside a state-wide rate.
         *
         * Such a row is 0% and its name ends with the label it is given. A merchant's own
         * 0% row has another name, and a row of ours the merchant set to a rate is theirs.
         *
         * @param string|float $rate Rate percentage.
         * @param string       $name Row name.
         *
         * @return bool
         */
        private static function is_nullified_rate($rate, $name)
        {
        }
        /**
         * Note that a component was written at a priority in a tax class.
         *
         * @param array  $written   Written priorities per tax class, updated in place.
         * @param string $tax_class Tax class.
         * @param int    $priority  Priority.
         * @param string $rate_name Row name; a VAT row marks the class as VAT.
         */
        private function record_written_priority(array &$written, $tax_class, $priority, $rate_name)
        {
        }
        /**
         * The address a rate row is written and looked up for.
         *
         * Non-scalars collapse to an empty string rather than reaching `(string)` and
         * becoming the literal "Array": create_or_update_tax_rate() is public and takes
         * the location it is handed. VAT rows are country-wide, so they carry no state.
         *
         * @param array $location Location in the `to_*` shape.
         * @param bool  $is_vat   Whether the row is a VAT row.
         *
         * @return \Automattic\WCServices\Tax\Address
         */
        private function get_rate_table_address($location, $is_vat)
        {
        }
        /**
         * Stop a state-wide rate from adding to the rates just written for an address.
         *
         * `WC_Tax::find_rates()` keeps one row per priority. The components TaxJar
         * returned sit at priorities 1 to N, so a merchant's state-wide row at a higher
         * priority still matches the address and is added on top of them. Checkout and
         * an admin Recalculate apply only the rate ids TaxJar returned, but everything
         * else that reads the rate table (REST and POS orders, shipping) would charge both.
         *
         * For each such priority this adds a 0% row limited to the address's postcode and
         * city. It outranks the state-wide row at that priority, so the table gives the
         * address what TaxJar returned, and every other address still gets the merchant's
         * row. The merchant's row is not changed.
         *
         * The row is not marked for shipping, and it still keeps the merchant's row off
         * shipping: `WC_Tax::find_shipping_rates()` picks one row per priority first and
         * only then drops the rows not marked for shipping. Marked for shipping, it would
         * put a $0 tax line on every order that ships to the address and taxes shipping from
         * the table: a REST or POS order, or checkout when TaxJar does not answer.
         *
         * Only rows with no postcode or city are covered; a merchant's own local rows are
         * left as they are. Nothing is added for VAT rows, which are country-wide, or for
         * an address with no postcode or city, since the new row could not outrank anything.
         * The next lookup for the address finds the 0% row at that priority instead of the
         * state-wide one, so nothing more is added.
         *
         * The rows are inserted directly rather than through create_or_update_tax_rate(),
         * which would update a row at that priority limited to exactly the address, such as
         * a merchant's own.
         *
         * @param array  $location      Location in the `to_*` shape, as written.
         * @param string $tax_class     Tax class the components were written in.
         * @param int[]  $priorities    Priorities the components were written at.
         * @param array  $jurisdictions County and city names, for the row name.
         */
        private function shadow_unscoped_rates_above_components($location, $tax_class, array $priorities, array $jurisdictions)
        {
        }
        /**
         * Validate TaxJar API request json value and add the error to log.
         *
         * @param $json
         *
         * @return bool
         */
        public function validate_taxjar_request($json)
        {
        }
        /**
         * Wrap SmartCalcs API requests in a transient-based caching layer.
         *
         * Based on the TaxJar plugin. The cache key is derived from a canonical
         * projection of the body rather than its raw bytes — see get_cache_signature().
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/4b481f5/includes/class-wc-taxjar-integration.php#L451
         *
         * @param $json
         * @param $from_state
         *
         * @return mixed|WP_Error
         */
        public function smartcalcs_cache_request($json, $from_state)
        {
        }
        /**
         * Whether a cart lookup failed moments ago and should not be sent again yet.
         *
         * Each checkout step is its own request, so without this every step waits for the
         * same failing server. Placing the order always asks: its total is what the shopper
         * pays, and the server may be back. Order lookups always ask too, because no shopper
         * is waiting on them.
         *
         * @param string $cache_key Cache key of the lookup.
         * @return bool
         */
        private function is_failed_lookup_remembered($cache_key)
        {
        }
        /**
         * Whether this request is placing an order.
         *
         * Classic checkout fires its action before it totals the cart. Block checkout totals
         * the cart before its action on WooCommerce 11.0 and after it from 11.1, so the
         * request is checked as well. The action still covers an order placed by a checkout
         * request dispatched from code, which has no route of its own.
         *
         * @return bool
         */
        private function is_placing_order()
        {
        }
        /**
         * Time limit for a cart lookup, in seconds.
         *
         * @return int
         */
        private function get_cart_lookup_timeout()
        {
        }
        /**
         * Send a lookup, with a short time limit when a shopper is waiting on a cart total.
         *
         * Placing the order keeps the long limit. A failure there charges $0 tax and cannot be
         * collected later, and the earlier steps skip a failed lookup, so it costs one wait.
         *
         * @param string $json Request body.
         * @return mixed What smartcalcs_request() returned.
         */
        private function send_lookup($json)
        {
        }
        /**
         * Make a TaxJar SmartCalcs API request through the WCS proxy.
         *
         * Modified from TaxJar's plugin.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/82bf7c58/includes/class-wc-taxjar-integration.php#L440
         *
         * @param $json
         *
         * @return array|WP_Error
         */
        public function smartcalcs_request($json)
        {
        }
        /**
         * Exports existing tax rates to a CSV and clears the table.
         *
         * Ported from TaxJar's plugin.
         * See: https://github.com/taxjar/taxjar-woocommerce-plugin/blob/42cd4cd0/taxjar-woocommerce.php#L75
         */
        public function backup_existing_tax_rates()
        {
        }
        /**
         * Checks if currently on the WooCommerce order page.
         *
         * @return boolean
         */
        public function on_order_page()
        {
        }
        /**
         * Admin New Order Assets
         */
        public function load_taxjar_admin_new_order_assets()
        {
        }
        /**
         * Check for incorrect California tax nexus in the TaxJar API response or cached response.
         *
         * @param $response_body
         * @param $cached
         *
         * @return void
         */
        private function check_for_incorrect_california_tax_nexus($response_body, $cached, $from_state): void
        {
        }
        /**
         * Whether an out-of-cart recalculation of this order should have its taxes preserved.
         *
         * Both halves of the preserve/restore pair consult this, because they hang off hooks
         * with different firing conditions: preserve_order_taxes_on_recalculation() runs from
         * calculate_taxes(), while restore_order_taxes_after_recalculation() runs from
         * calculate_totals() whether or not taxes were recalculated. A snapshot can therefore
         * reach the restore half without this having been evaluated on the way in.
         *
         * The gates are exclusionary: preservation runs for ANY out-of-cart recalculation of
         * an existing order — the REST/address-change path this fix targets, but also WP-CLI,
         * cron, and Action Scheduler runs. That breadth is intentional: once an order is
         * placed its tax is a record of what was charged, so we preserve it on every
         * programmatic recalculation, not only the REST path that prompted this fix.
         *
         * @since 3.7.1
         *
         * @param WC_Abstract_Order $order The order being recalculated. A refund comes here too.
         * @return bool
         */
        private function should_preserve_order_taxes($order)
        {
        }
        /**
         * Whether an order's tax is locked: it is a record of what was charged, and edits keep it.
         *
         * The tax is fixed at the earliest of payment, invoice and shipment. WooCommerce
         * records no invoice, so an order is locked once it has a payment date or a shipment
         * marked fulfilled, whichever comes first. WooCommerce sets the payment date when an
         * order first gets to processing or completed and never clears it, so an order moved
         * back to on hold stays locked, and a cancelled or failed order that was never paid
         * is not. Locking too early is safe; locking too late lets an edit change tax that is
         * already due.
         *
         * Only a WC_Order is locked here, never a refund: should_preserve_order_taxes()
         * leaves refunds alone before it matters. A checkout draft is not locked: nothing has
         * been charged on it, and the Store API recalculates it on every cart change.
         *
         * A subscription is not locked either. It is not a sale but what its renewals copy,
         * so its tax follows its edits and the next renewal charges the tax for what it now
         * holds. Its payment date is its last order's (WC_Subscription::get_date_paid()), so
         * without this every active subscription would be locked. The orders it makes, the
         * first one and each renewal, are sales, and are locked as any order is.
         *
         * @param mixed $order The order, a refund, or whatever a hook passed.
         * @return bool
         */
        private function order_tax_is_locked($order)
        {
        }
        /**
         * Whether any shipment of an order has been marked fulfilled.
         *
         * Reads WooCommerce's order fulfillments (10.2 and later), only when the store has
         * turned them on. A fulfillment keeps the date it was first marked fulfilled, even if
         * it is later moved back, so a shipment that was sent keeps the order locked. A draft
         * shipment has no such date and does not lock the order. A partial shipment locks
         * the whole order. Without the feature, or if the fulfillments can't be read, the
         * payment date decides alone.
         *
         * @param WC_Order $order The order.
         * @return bool
         */
        private function order_has_fulfilled_shipment(\WC_Order $order)
        {
        }
        /**
         * Whether a shipping line with no tax shows that the order's shipping is not taxed.
         *
         * A free line or one whose method is not taxable carries no tax on any order, so it
         * says nothing about whether the address taxes shipping.
         *
         * @param WC_Order_Item_Shipping $item A shipping line.
         * @return bool
         */
        private function shipping_line_could_carry_tax($item)
        {
        }
        /**
         * Preserve an order's recorded taxes when it is recalculated outside the cart.
         *
         * WC_Abstract_Order::calculate_taxes() recomputes item taxes against the order's
         * current address using WC_Tax::find_rates(). TaxJar stores its rates scoped to
         * the checkout address, so when a REST API or programmatic update changes the
         * address the lookup returns nothing and update_taxes() wipes every tax line to
         * zero. So the rate table is not consulted here: snapshot the existing taxes
         * (before WC recalculates) and, once the totals have been recalculated, either
         * restore them or re-apply the order's own rates. A negative fee takes off the tax
         * the other items get (see split_discounts_by_charged_taxes()).
         *
         * The rate is fixed when the order is placed; the amount follows the order. If no
         * item, fee or shipping amount changed, the recorded tax is restored exactly (so a
         * plain re-save moves nothing, and a hand-typed figure survives it). If some did,
         * the rates recorded on the order's tax lines are re-applied to the items that
         * changed, and the order gets a note with the old and new tax. See
         * restore_order_taxes_after_recalculation().
         *
         * Two cases ask TaxJar for fresh rates instead, once the totals are recalculated:
         * the address the order is taxed on changed (a stored rate belongs to the old
         * address), or the order has no tax yet and its items changed, as a new order's
         * have (there is no rate to re-use). See lookup_order_taxes().
         *
         * An order whose tax is locked (see order_tax_is_locked()) is different: the tax it
         * was charged stays exactly as it is, whatever the edit, TaxJar is not asked, and the
         * order gets a note that says what changed and what the merchant can do. An order
         * created in this request is not locked: it gets its first tax calculation.
         *
         * The cart/checkout, Store API and admin-AJAX flows have their own handling and are
         * left untouched, except an admin-AJAX recalculation of a locked order. An order with
         * no existing tax lines and nothing to look up is left to WC, unless it is locked:
         * then it stays at no tax. A VAT-exempt order keeps the zero tax WC gives it.
         *
         * Restoration happens on woocommerce_order_after_calculate_totals, the only post-
         * recalculation hook WC fires on this path. A caller that invokes
         * WC_Abstract_Order::calculate_taxes() directly (without a following
         * calculate_totals()) is therefore not restored, because WC exposes no hook after
         * calculate_taxes(); the REST API and programmatic order-update paths this targets
         * all go through calculate_totals(). The snapshot is stashed by order id (not in a
         * per-call closure) so a batch can recalculate many orders without stacking one-shot
         * callbacks, and so a snapshot whose restore never fires cannot leak onto the hook.
         *
         * @internal Hooked to woocommerce_order_before_calculate_taxes.
         *
         * @param array             $args  Args passed to calculate_taxes(). Unused.
         * @param WC_Abstract_Order $order The order being recalculated. A refund comes here too.
         *
         * @since 3.6.8
         */
        public function preserve_order_taxes_on_recalculation($args, $order)
        {
        }
        /**
         * Add to a snapshot of an order's taxes what this edit changed and what to do about it.
         *
         * What changed has to be read before WC recalculates: it saves the order (and its
         * items) while it recalculates, which clears the pending changes this relies on.
         *
         * @param WC_Order $order    The order about to be recalculated.
         * @param array    $snapshot What snapshot_order_taxes() gave for it.
         * @return array|null The snapshot with the flags restore_order_taxes_after_recalculation()
         *                    reads, or null when there is nothing to preserve.
         */
        private function complete_order_tax_snapshot($order, array $snapshot)
        {
        }
        /**
         * Put back the tax a locked order was charged once the admin has saved its items.
         *
         * WooCommerce's wc_save_order_items(), behind the order screen's Update and Save
         * buttons, saves the items with the tax the form shows for each, then rebuilds the
         * order's tax lines as the sum of the items' tax (update_taxes()). It recalculates no
         * tax, so preserve_order_taxes_on_recalculation() doesn't run. On a locked order the
         * items' tax need not add up to what was charged: a line removed after the sale took
         * its tax off the items but not off the order. Without this, the next Update would
         * quietly lower the tax to what the remaining items carry. The form also scales a
         * line's tax when its quantity is changed, which would change the tax as well.
         *
         * So the tax is put back from the snapshot calculate_backend_totals() took before the
         * items were saved, and an edit gets the same note as any edit of a locked order.
         *
         * Two buttons save the items and then recalculate in the same request: Recalculate,
         * and a line's delete icon while lines are being edited. Their recalculation takes
         * the snapshot over (see preserve_order_taxes_on_recalculation()), so one note covers
         * the saved fields and the deleted line together. The Update button saves the
         * address after the items; its note waits for that (see note_order_screen_tax_edit()).
         *
         * @internal Hooked to woocommerce_saved_order_items.
         *
         * @since 3.7.8
         *
         * @param mixed $order_id The order whose items were saved.
         */
        public function keep_charged_tax_after_saving_order_items($order_id)
        {
        }
        /**
         * Say next to the order screen's Recalculate button why it keeps the tax of a paid order.
         *
         * A locked order (see order_tax_is_locked()) keeps the tax it was charged when it is
         * edited or recalculated, and the only explanation is a private order note the
         * merchant may not see. WooCommerce shows Recalculate only while the order can be
         * edited, so the hint shows only then too: in practice, a paid order moved back to on
         * hold. It shows nothing for an order that isn't locked, such as a subscription.
         *
         * The order items box is printed on the order screen and again by the AJAX requests
         * that reload it, which both check the user can edit orders before printing it.
         *
         * @internal Hooked to woocommerce_order_item_add_action_buttons.
         *
         * @since 3.7.8
         *
         * @param mixed $order The order the box shows.
         */
        public function show_locked_order_tax_hint($order)
        {
        }
        /**
         * Write the note for an Update of a locked order on the order screen, once the
         * address has been saved too.
         *
         * The Update button saves the items first (see
         * keep_charged_tax_after_saving_order_items(), which keeps the tax and holds the note
         * back), then WooCommerce's order data box saves what the address pencil changed. It
         * recalculates nothing, so no other code of ours sees the new address. An address the
         * order is taxed at that changed gets the address note, which also lists the item
         * changes, as one edit over the REST API does. The tax is not looked up again.
         *
         * Only for an order that was locked before this Update: an order made Processing in
         * the same save has charged nothing yet.
         *
         * @internal Hooked to woocommerce_process_shop_order_meta, after WooCommerce's order data box.
         *
         * @since 3.7.8
         *
         * @param mixed $order_id The saved order.
         */
        public function note_order_screen_tax_edit($order_id)
        {
        }
        /**
         * Restore a preserved tax snapshot after WC has recalculated an order's totals.
         *
         * Looks up the snapshot captured in preserve_order_taxes_on_recalculation() for the
         * recalculated order and, if one is present, applies it and drops it from the
         * pending set. Keyed by order id so a batch that recalculates several orders
         * restores each from its own snapshot.
         *
         * - Nothing taxable changed: the recorded tax is restored exactly.
         * - Something changed: the order's recorded rates are re-applied to the changed
         *   items (see reapply_order_tax_rates()).
         * - Something changed but the order does not record its rates (orders from before
         *   WC 3.7): the recorded tax is restored and a note says it was not updated.
         * - The taxed address changed, or a new order has no tax yet: TaxJar is asked and
         *   its rates replace the order's tax. If that fails, the cases above apply as if
         *   no lookup was due, and a note says the tax could not be updated.
         * - The taxed address changed on an order with refunded tax: TaxJar is not asked,
         *   so the refunds keep matching the order's rates. The cases above apply, and a
         *   note says why the tax was not updated.
         * - The order's tax is locked (see order_tax_is_locked()): none of the above. The tax
         *   charged stays exactly as it was, and an edit gets a note that says what changed
         *   and what to do next (see keep_charged_order_tax()).
         *
         * Everything said about one recalculation goes in a single order note.
         *
         * @internal Hooked to woocommerce_order_after_calculate_totals.
         *
         * @param bool              $and_taxes Whether taxes were recalculated. Unused.
         * @param WC_Abstract_Order $order     The order whose totals were recalculated. A refund comes here too.
         */
        public function restore_order_taxes_after_recalculation($and_taxes, $order)
        {
        }
        /**
         * A note for a lookup of an order's tax that failed, when the order's address did
         * not change.
         *
         * @param mixed $lookup What lookup_order_taxes() returned.
         * @return string The note, or '' when the lookup did not fail.
         */
        private function get_failed_order_tax_lookup_note($lookup)
        {
        }
        /**
         * Forget what was remembered about an order's edit once its recalculation is done.
         *
         * The old amounts and address have been used; a later recalculation of the same
         * order in this request must compare against what is saved now.
         *
         * @param WC_Order $order The recalculated order.
         */
        private function forget_order_tax_edit($order)
        {
        }
        /**
         * Remember an order item's taxable amount, tax class and tax status before a save
         * changes them.
         *
         * The REST API saves an edited item before it recalculates the order, so by the
         * time preserve_order_taxes_on_recalculation() runs, the item no longer shows what
         * it was. Only the first save in a request is kept: that is what the order's
         * recorded tax was based on.
         *
         * @internal Hooked to woocommerce_before_order_item_object_save.
         *
         * @param WC_Order_Item $item The item about to be saved.
         *
         * @since 3.7.1
         */
        public function remember_order_item_base_before_save($item)
        {
        }
        /**
         * Put back a line's saved tax class when a REST request resets it to its product's
         * on an order whose tax is locked (see order_tax_is_locked()).
         *
         * WooCommerce's set_product() gives a line its product's current class, and the REST
         * API calls it whenever a request sends product_id, as the apps do on every update.
         * Without this, every app edit would rewrite the class of every line on a paid order.
         * A class the request sent, or that isn't the one set_product() gives, stays.
         *
         * @internal Hooked to woocommerce_rest_set_order_item.
         *
         * @param WC_Order_Item $item   The item about to be saved.
         * @param mixed         $posted The item's data in the request.
         *
         * @since 3.7.6
         */
        public function keep_saved_tax_class_on_locked_order($item, $posted = \null)
        {
        }
        /**
         * Remember the location WooCommerce taxed an order item for.
         *
         * @internal Hooked to woocommerce_order_item_after_calculate_taxes and its fee and
         *           shipping counterparts, at the earliest priority.
         *
         * @param WC_Order_Item $item              The item WooCommerce just taxed.
         * @param mixed         $calculate_tax_for The location it was taxed for.
         *
         * @since 3.7.1
         */
        public function remember_order_item_tax_location($item, $calculate_tax_for = \null)
        {
        }
        /**
         * Run an item's after-calculate-taxes hook again, on the tax set for it here.
         *
         * WooCommerce fires the hook once it has taxed an item, and other plugins adjust the
         * tax there (an exemption plugin zeroes it). The tax set here replaces WooCommerce's,
         * so the hook runs again with the same arguments, and those plugins adjust this tax
         * as they adjusted WooCommerce's. Nothing runs for an item WooCommerce did not tax in
         * this recalculation.
         *
         * @param WC_Order_Item $item An item whose tax was just set.
         */
        private function run_order_item_tax_hook($item)
        {
        }
        /**
         * Record the id an order item was given when it was first saved.
         *
         * @internal Hooked to woocommerce_after_order_item_object_save.
         *
         * @param WC_Order_Item $item The saved item.
         *
         * @since 3.7.1
         */
        public function remember_order_item_created($item)
        {
        }
        /**
         * Mark lines added from the order screen to an order whose tax is locked.
         *
         * The order screen's "Add item(s)" button saves the new lines and recalculates
         * nothing; the merchant presses Recalculate (or Update) later, in another request. By
         * then the lines were saved before that request, so find_order_tax_base_changes()
         * would take them for lines the tax was charged on, and the note would not say they
         * were added. The mark keeps them new until a recalculation has noted them (see
         * forget_items_added_after_tax_charged()). Lines added any other way are added and
         * recalculated in one request, which needs no mark.
         *
         * @internal Hooked to woocommerce_ajax_order_items_added.
         *
         * @since 3.7.8
         *
         * @param mixed $added_items The added items, keyed by item id.
         * @param mixed $order       The order they were added to.
         */
        public function remember_items_added_after_tax_charged($added_items, $order = \null)
        {
        }
        /**
         * Take the mark of remember_items_added_after_tax_charged() off an order's lines once
         * a recalculation has dealt with them.
         *
         * @param WC_Order $order The recalculated order.
         */
        private function forget_items_added_after_tax_charged($order)
        {
        }
        /**
         * Whether a line carries the mark of remember_items_added_after_tax_charged().
         *
         * @param WC_Order_Item $item An order item.
         * @return bool
         */
        private function is_marked_added_after_tax_charged(\WC_Order_Item $item)
        {
        }
        /**
         * Keep the mark of remember_items_added_after_tax_charged() off the order screen.
         *
         * The screen lists every meta key of a line that is not in this list, even one that
         * starts with an underscore, and lets the merchant edit or delete it. Without the
         * mark, the next recalculation would not say the line was added.
         *
         * @internal Hooked to woocommerce_hidden_order_itemmeta.
         *
         * @since 3.7.8
         *
         * @param mixed $hidden_keys Meta keys the order screen does not show.
         * @return mixed The keys, with the mark's.
         */
        public function hide_order_item_tax_meta($hidden_keys)
        {
        }
        /**
         * Remember a line item, fee or shipping line that is about to be deleted.
         *
         * WC deletes an item taken off an order when the order is saved, so code that saves
         * before recalculating (as the V4 REST orders route does) leaves no saved copy for
         * find_order_tax_base_changes() to compare with.
         *
         * @internal Hooked to woocommerce_before_delete_order_item.
         *
         * @param int $item_id The item about to be deleted.
         *
         * @since 3.7.4
         */
        public function remember_order_item_before_delete($item_id)
        {
        }
        /**
         * Remember the saved line items, fees and shipping lines an order is about to drop.
         *
         * WooCommerce's remove_order_items() deletes them with direct SQL (on save() since
         * WC 11.1), so woocommerce_before_delete_order_item never fires for them.
         *
         * @internal Hooked to woocommerce_remove_order_items.
         *
         * @param WC_Abstract_Order $order The order losing the items.
         * @param mixed             $type  The item type removed, or null for every type.
         *
         * @since 3.7.4
         */
        public function remember_order_items_before_remove($order, $type = \null)
        {
        }
        /**
         * Follow an order item whose type was changed in place.
         *
         * WooCommerce Subscriptions takes an item off a subscription by changing its type
         * (to line_item_removed), and its Undo changes it back. Leaving the taxed types
         * counts as a removal; coming back counts as a new item, which keeps its own tax.
         *
         * @internal Hooked to woocommerce_update_order_item. Core fires that hook from
         *           wc_update_order_item() with the changed columns, and from the item data
         *           store with an item object; only the first form can change the type.
         *
         * @param int   $item_id The updated item.
         * @param mixed $args    The changed columns.
         *
         * @since 3.7.4
         */
        public function remember_order_item_type_change($item_id, $args = \null)
        {
        }
        /**
         * Keep a removed item that could have carried tax, for its order's next recalculation.
         *
         * @param WC_Order_Item $item The removed item, as it was saved.
         */
        private function remember_order_item_removed(\WC_Order_Item $item)
        {
        }
        /**
         * Snapshot the current tax state of an order before recalculation.
         *
         * Captures the tax line items (with their full metadata), the per-item tax
         * arrays, and the order-level tax totals so they can be restored verbatim after
         * WC recalculates the order for a changed address.
         *
         * @since 3.6.8
         * @param WC_Order $order The order to snapshot.
         * @return array {
         *   @type array  $tax_lines    Keyed by item_id; each holds the full WC_Order_Item_Tax field set.
         *   @type array  $item_taxes   Keyed by item_id (prefix 'shipping_' for shipping items); each is a taxes array.
         *   @type string $cart_tax     Order cart tax total.
         *   @type string $shipping_tax Order shipping tax total.
         *   @type string $discount_tax Order discount tax total.
         *   @type string $total        Order total, for the note on a locked order.
         * }
         */
        private function snapshot_order_taxes($order)
        {
        }
        /**
         * Restore an order's taxes from a snapshot after WC recalculated it.
         *
         * Puts back the per-item taxes and tax line items (with their metadata) that
         * update_taxes() removed, and rebases the order total on the preserved tax
         * instead of whatever WC computed for the new address, while keeping any updated
         * non-tax amounts (such as a changed shipping total).
         *
         * @since 3.6.8
         * @param WC_Order $order    The order to restore into.
         * @param array    $snapshot Snapshot returned by snapshot_order_taxes().
         */
        private function restore_order_taxes($order, $snapshot)
        {
        }
        /**
         * Work out which of an order's taxable amounts changed since it was last saved.
         *
         * Covers the three ways an edit reaches a recalculation: an existing item whose
         * total, tax class or tax status changed (saved already, or still pending), an item
         * added (no id yet, or first saved in this request), and an item removed (still
         * saved, but no longer on the order; or deleted or retyped earlier in this request).
         *
         * @param WC_Order $order The order about to be recalculated.
         * @return array {
         *   @type int[] $known_ids        Items saved before this request, still on the order.
         *   @type int[] $changed_ids      Saved items whose taxable amount, tax class or tax status changed.
         *   @type array $reclassed        Changed items whose tax class or tax status changed, keyed by item
         *                                 id: the tax class they were taxed in.
         *   @type array $new_item_taxes   Taxes of new items that arrived already taxed, keyed by spl_object_id().
         *   @type array $removed_rate_ids Rate ids of removed items: 'classes' keyed by tax class, and 'shipping';
         *                                 'untaxed_shipping' is true when a removed shipping line carried no tax.
         *   @type array $removed_items    The removed items as they were saved, keyed by item id.
         *   @type bool  $has_changes      Whether anything taxable changed, including additions and removals.
         * }
         */
        private function find_order_tax_base_changes($order)
        {
        }
        /**
         * Whether an order item is a fee that takes money off the order.
         *
         * WooCommerce taxes such a fee by splitting it across every tax class on the order,
         * so it carries the rates of other classes too. Its rates cannot show which rates
         * its own class uses.
         *
         * @param WC_Order_Item $item A line item, fee or shipping item.
         * @return bool
         */
        private function is_negative_fee($item)
        {
        }
        /**
         * Whether an order item is a fee that took money off the order when it was saved.
         *
         * @param WC_Order_Item $item A line item, fee or shipping item.
         * @return bool
         */
        private function fee_was_negative($item)
        {
        }
        /**
         * The taxes of an order's taxable negative fees: they take off only the tax the order's
         * items are charged.
         *
         * Uses only the taxes on the order's items (or the ones given), never the rate table,
         * so no TaxJar request is made (see split_discounts_by_charged_taxes()).
         *
         * @param WC_Order $order         The order.
         * @param array    $taxes_by_item Optional: the taxes ('total', by rate id) each item gets,
         *                                by spl_object_id() of the item, where they are not yet set
         *                                on it. Default: the item's own.
         * @return array Tax by rate id, by spl_object_id() of each taxable negative fee. Empty
         *               for a fee that takes no tax off.
         */
        private function split_negative_fees_taxes($order, array $taxes_by_item = array())
        {
        }
        /**
         * Split discounts across items by what the items cost, each share taking off the tax
         * its item is charged.
         *
         * A discount is shared across the items by what they cost, as WooCommerce shares a
         * negative fee (WC_Order_Item_Fee::get_tax_class_costs(), WC_Cart_Totals::
         * get_fees_from_cart()): line items, shipping and fees that add to the order, taxed or
         * not. Each item's share then takes off the tax that item is charged, in proportion:
         * share / cost x the item's tax, per rate. For the whole discount, per rate:
         *
         *     discount x (the items' tax at that rate) / (the items' cost)
         *
         * So a share takes off no tax at a rate its item was not charged at (untaxed shipping,
         * an exempt line, a row added to the table after the sale, a row with Shipping
         * unticked), a line with several rates (state, county, city) has each taken off in
         * proportion, and an order charged no tax takes none off. The discounts together are
         * counted at no more than the items cost, so no item gives up more tax than it was
         * charged. WooCommerce lowers such a discount itself before it taxes it on the order
         * screen, the REST API and at checkout (calculate_totals(), get_fees_from_cart()); this
         * also holds where taxes are calculated without that.
         *
         * WooCommerce instead takes each tax class's share off at every rate the rate table
         * has for the class now, and puts the shipping in its tax class (WOOTAX-471).
         *
         * @param array $lines     The items that add to the order: [ cost, tax by rate id ].
         * @param array $discounts Discount amounts, below 0, by a key, in the order they apply.
         * @return array Tax by rate id, by the discount's key. Empty for one that takes no tax off.
         */
        private function split_discounts_by_charged_taxes(array $lines, array $discounts)
        {
        }
        /**
         * Remember the order WooCommerce is about to calculate the taxes of, so its negative
         * fees can be split by the tax its items are charged (see
         * split_negative_fees_by_charged_taxes()).
         *
         * Not a locked order: it keeps the tax it was charged. A checkout order counts: its
         * items are taxed from the cart's answer before its fees, so its discount fee comes
         * out as the cart's did (see split_cart_negative_fee_by_charged_taxes()). The block
         * checkout totals a new order before it has an id; it is kept under id 0.
         *
         * @internal Hooked to woocommerce_order_before_calculate_taxes.
         *
         * @param array             $args  Args passed to calculate_taxes(). Unused.
         * @param WC_Abstract_Order $order The order. A refund comes here too.
         */
        public function remember_order_calculating_taxes($args, $order)
        {
        }
        /**
         * Forget the order once its totals are calculated: from here on its taxes are this
         * plugin's to set (see restore_order_taxes_after_recalculation()).
         *
         * @internal Hooked to woocommerce_order_after_calculate_totals, first.
         *
         * @param bool              $and_taxes Unused.
         * @param WC_Abstract_Order $order     The order.
         */
        public function forget_order_calculating_taxes($and_taxes, $order)
        {
        }
        /**
         * Split the negative fees of the order WooCommerce is taxing by the tax its items are
         * charged, once a fee or the shipping has its tax.
         *
         * WooCommerce takes each tax class's share of a negative fee off at the rate table's
         * rates for the class, also rates the class's items or the shipping were never charged
         * at (see split_discounts_by_charged_taxes()). It taxes the line items first, then the
         * fees, then the shipping, so the fees are split again after each fee and each shipping
         * line: the last split has every item's tax from this calculation.
         *
         * The fee just taxed is always split. Another discount fee is split again only while
         * it still has the taxes this split last gave it in this calculation. Any change to
         * them after that split stands, and the fee is not split again for the rest of the
         * calculation: a callback after this one on the same hook, one before this one on the
         * next fee's or the shipping's hook, or any other code (see keeps_last_split()). So
         * this plugin's own callbacks must not change a discount fee's taxes between these
         * hooks. The next calculation splits every fee afresh.
         *
         * Any change counts, rounding too. WooCommerce taxes the fees before the shipping, so
         * the split made when a discount fee is taxed still uses the shipping's old taxes. A
         * later callback that only rounds that fee's taxes keeps this early split, and the
         * shipping's hook then leaves the fee alone: on a Recalculate that changes the
         * shipping's tax, for example one that first taxes it, the fee keeps the split from
         * the shipping's old tax. That is intended: a later callback has the final say.
         *
         * Not on an order this plugin re-taxes once the totals are calculated (a REST or
         * programmatic edit, see preserve_order_taxes_on_recalculation()): that splits the
         * fee the same way, from the order's recorded rates.
         *
         * @internal Hooked to woocommerce_order_item_after_calculate_taxes (a fee that adds
         *           to the order), woocommerce_order_item_fee_after_calculate_taxes (one that
         *           takes off) and woocommerce_order_item_shipping_after_calculate_taxes (after
         *           this plugin set the shipping's taxes).
         *
         * @param WC_Order_Item $item The fee or shipping line just taxed. Other items are ignored.
         */
        public function split_negative_fees_by_charged_taxes($item)
        {
        }
        /**
         * Whether a discount fee taxed earlier in this calculation still has the taxes the
         * split last gave it, so it can be split again.
         *
         * Anything may have changed them after the split: then the change stands. A fee left
         * alone once (false) stays alone for the rest of the calculation, even when its taxes
         * later match again. A fee the split has not given taxes yet in this calculation can
         * be split. Only checks: the caller marks a changed fee false.
         *
         * Any difference is a change, also one that only rounds the taxes: such a fee keeps
         * the split it was rounded from, even one made before the shipping or a later fee was
         * taxed. That is intended: a later callback has the final say.
         *
         * @param array      $written The taxes the split last gave each fee, false for a fee
         *                            left alone, by key.
         * @param int|string $key     The fee's key.
         * @param mixed      $taxes   The fee's taxes now, in the form they were written.
         * @return bool
         */
        private static function keeps_last_split(array $written, $key, $taxes)
        {
        }
        /**
         * The order WooCommerce is calculating the taxes of, when its negative fees are split here.
         *
         * The caller checks the item is one of that order's own: several new orders share id 0.
         *
         * @param int $order_id Order id, 0 for an order not saved yet.
         * @return WC_Order|null
         */
        private function get_order_calculating_taxes($order_id)
        {
        }
        /**
         * Remember the cart whose fees WooCommerce is about to total.
         *
         * @internal Hooked to woocommerce_cart_calculate_fees, first. WC_Cart_Totals fires it
         *           after taxing the cart's items and shipping, right before it taxes the fees.
         *
         * @param WC_Cart $cart The cart.
         */
        public function remember_cart_calculating_fees($cart)
        {
        }
        /**
         * A cart's discount fee takes off only the tax the cart's items are charged.
         *
         * WooCommerce splits a negative fee across tax classes and takes each class's share
         * off at every rate the table has for the class, and puts shipping in the class the
         * woocommerce_shipping_tax_class option names (WC_Cart_Totals::get_fees_from_cart()).
         * So it takes tax off untaxed shipping's share, and at rates nothing in the cart paid.
         * Here the fee is split as an order's is (see split_discounts_by_charged_taxes()): fee
         * tax per rate = fee x (the items' tax at that rate) / (the items' cost), counting
         * lines, shipping and fees that add to the cart. The classic checkout copies these
         * taxes to the order; the block checkout and Recalculate split the order's fee the
         * same way.
         *
         * Uses only the taxes WooCommerce gave the lines, shipping and fees in this total, never
         * the rate table, so no TaxJar request is made. WooCommerce taxes the fees one by one,
         * the ones that add first (WC_Cart_Fees::get_fees(); the woocommerce_sort_fees_callback
         * filter can change that). A fee taxed after a discount is not taxed yet when the
         * discount is: each time a fee is taxed, the discounts before it are split again, so
         * the last split counts every fee, as the order's split does. A fee that is not
         * taxable, and a VAT-exempt customer, keep WooCommerce's result, as on the order.
         *
         * The fee being taxed is always split. A discount before it is split again only while
         * it still has the taxes this split last gave it in this total. Any change to them
         * after that split stands, and the discount is not split again for the rest of the
         * total: a callback after this one on the same filter, one before this one when the
         * next fee is taxed, or any other code (see keeps_last_split()). So this plugin's own
         * callbacks must not change a discount fee's taxes between these filters. The next
         * cart total splits every fee afresh.
         *
         * Any change counts, rounding too: a later callback that only rounds a discount's
         * taxes keeps the split made when that discount was taxed, before the fees taxed after
         * it, and the filter leaves it alone when they are. That is intended: a later callback
         * has the final say. The order can then differ from the cart by a few cents: the block
         * checkout and Recalculate split the order's discount fees when the fees after them
         * already have their taxes, so a callback that rounds on the order's fee hook too keeps
         * a later split there than in the cart. The classic checkout copies the cart's taxes.
         *
         * @internal Hooked to woocommerce_cart_totals_get_fees_from_cart_taxes.
         *
         * @param mixed  $taxes The fee's taxes by rate id, in cents (WooCommerce's split, for a discount).
         * @param object $fee   The fee as WC_Cart_Totals holds it: total and taxes in cents, object.
         * @return mixed
         */
        public function split_cart_negative_fee_by_charged_taxes($taxes, $fee = \null)
        {
        }
        /**
         * The rate ids a saved order item was charged at.
         *
         * A line charged $0 under a rate while it had an amount (TaxJar's answer for an
         * exempt product) still carries that rate id, with no tax: it is left out. A line
         * with no amount (discounted to $0, or $0 shipping) was charged $0 at every rate,
         * which says nothing about them: all its rate ids are kept.
         *
         * @param WC_Order_Item $item       A saved line item, fee or shipping item.
         * @param array         $item_taxes The taxes the order recorded for it ('total' and 'subtotal' by rate id).
         * @return array Rate ids.
         */
        private function get_rate_ids_order_item_paid_under($item, array $item_taxes)
        {
        }
        /**
         * What a saved order item was taxed on, before this request changed it.
         *
         * @param WC_Order_Item $item A saved line item, fee or shipping item.
         * @return array What get_order_item_tax_base() gives for the item as it was saved.
         */
        private function get_order_item_saved_base($item)
        {
        }
        /**
         * Keep the details an order's tax line was saved with once its rate row is gone.
         *
         * WooCommerce's update_taxes() reads a tax line's code, name, percent and compound
         * flag back from the rate table whenever the order's items are saved. A lookup that
         * returns fewer rates for a town removes rows that placed orders were taxed at, and
         * for those the table gives "Tax" at 0%, with the amount kept. A later edit that
         * re-applies the rates recorded on the order would then charge 0%. Details other
         * than the table's are left alone.
         *
         * @internal Hooked to woocommerce_before_order_item_object_save.
         *
         * @param mixed $item Order item about to be saved.
         */
        public function keep_details_of_removed_tax_rate($item)
        {
        }
        /**
         * Which of a saved order item's tax inputs differ from what it was taxed on.
         *
         * Amounts are compared as numbers: a caller that re-sends "10.00" for a stored "10"
         * has not changed anything. A shipping line never shows a tax class or status
         * change: both come from the store's shipping settings, not from the item.
         *
         * @param WC_Order_Item $item A saved line item, fee or shipping item.
         * @return array The props that moved (see ORDER_ITEM_TAX_BASE_PROPS), with the value each was taxed with.
         */
        private function order_item_tax_base_moved($item)
        {
        }
        /**
         * Whether a line item's tax class is the one set_product() gives it.
         *
         * That's its product's class, or the parent's when a request sends only the parent's
         * product_id for a variation line: WooCommerce sets the parent's class, then puts the
         * variation back. Any other class was set on purpose, not reset.
         *
         * @param WC_Order_Item_Product $item A line item.
         * @return bool
         */
        private function order_item_has_tax_class_set_product_gives(\WC_Order_Item_Product $item)
        {
        }
        /**
         * Whether a line item was switched to another product or variation since it was saved.
         *
         * @param WC_Order_Item $item A saved line item, fee or shipping item.
         * @return bool False for a fee or shipping item.
         */
        private function order_item_product_switched($item)
        {
        }
        /**
         * The props an order item's tax is calculated from, the product it was for, and the
         * quantity and name an order note shows.
         *
         * @param array $data Item data (WC_Order_Item::get_data() shape).
         * @return array{total: float|null, subtotal: float|null, tax_class: string|null, tax_status: string|null, product_id: int|null, variation_id: int|null, quantity: float|null, name: string|null}
         */
        private static function get_order_item_tax_base($data)
        {
        }
        /**
         * Whether every tax line in a snapshot records the rate it was charged at.
         *
         * Orders from before WC 3.7 have no rate_percent, and WC reads the missing value
         * back as 0. A 0% line that carries tax therefore means "rate unknown", and
         * re-applying 0% to it would wipe real tax.
         *
         * @param array $snapshot Snapshot returned by snapshot_order_taxes().
         * @return bool
         */
        private function snapshot_records_tax_rates($snapshot)
        {
        }
        /**
         * Re-apply an order's recorded rates to the items whose amounts changed.
         *
         * Items that did not change keep the tax they had. A changed item is taxed at the
         * rates it was charged at (a rate it paid nothing under stays at $0); a new item or
         * fee, or one whose tax class or status changed, at the rates of an existing item in
         * the same tax class; a new shipping line at the rates of the existing shipping.
         * A taxable negative fee takes off only the tax the other items get (see
         * split_discounts_by_charged_taxes()), also when the edit left it as it was: its share
         * of each item follows what the items cost and are charged now, as on Recalculate.
         * If the edit removed the last item of that class (or all the shipping), the rates
         * the removed items were taxed at are used. With no such rate on the order, such an
         * item is left untaxed and the note says so, unless it is shipping on an order
         * whose shipping was not taxed either.
         * A new item that arrives with its tax already set keeps it.
         * Percentages, labels and codes come from the order's tax lines, never from the
         * rate table, which may have changed since the order was placed.
         *
         * Writes no note: the caller writes one note for the whole recalculation.
         *
         * @param WC_Order $order    The recalculated order.
         * @param array    $snapshot Snapshot taken before the recalculation.
         * @return array {
         *   @type float    $old_tax Tax before the order changed.
         *   @type float    $new_tax Tax after.
         *   @type bool     $moved   Whether the tax changed.
         *   @type string[] $untaxed Names of items left untaxed for want of a rate: new ones, and ones moved to another class or made taxable.
         * }
         */
        private function reapply_order_tax_rates($order, $snapshot)
        {
        }
        /**
         * The rate ids each tax class has on an order, for a line that has none of its own.
         *
         * They are the rates the order's saved lines and fees were taxed at, by the class
         * they were taxed in, and those of items the edit removed when it removed the last
         * one of a class. A negative fee is left out: it carries the rates of every class on
         * the order. So is one that was negative before this edit: its recorded taxes are
         * still split.
         *
         * @param WC_Order $order    The order.
         * @param array    $snapshot Snapshot with item_taxes and base_changes.
         * @return array Rate ids, keyed by tax class.
         */
        private function get_order_rate_ids_by_class($order, array $snapshot)
        {
        }
        /**
         * The rate ids shipping is taxed at on an order, for shipping that has none of its own.
         *
         * They are the rates the order's saved shipping was taxed at. When the edit removed all
         * the shipping, they are the rates the removed shipping was taxed at.
         *
         * @param WC_Order $order    The order.
         * @param array    $snapshot Snapshot with item_taxes and base_changes.
         * @return array {
         *   @type array $rate_ids Rate ids.
         *   @type bool  $untaxed  Whether saved or removed shipping with an amount carried no tax,
         *                         which shows the order's shipping is not taxed.
         * }
         */
        private function get_order_shipping_rate_ids($order, array $snapshot)
        {
        }
        /**
         * Find the lines that get an amount again and have no rates of their own, which
         * TaxJar is asked about.
         *
         * A line that was $0 after its discounts was charged no tax at any rate, so it has no
         * rates of its own. Given an amount, TaxJar is asked about the order, as for an order
         * with no tax yet. The rates of the other lines in its tax class are not its rates:
         * TaxJar can tax two lines of one class differently, by their amounts (New York taxes
         * clothing under $110 at the local rates only). If TaxJar does not answer, the line
         * takes those rates (see plan_reapplied_order_taxes()). A line that is still $0 is
         * not asked about.
         *
         * Shipping that was $0 takes the rates of the order's other shipping, and TaxJar is
         * asked when there are none and no other shipping shows that the order's shipping is
         * not taxed.
         *
         * Not on a locked order: it keeps the tax it was charged. Not on an order with
         * refunded tax either: its refunds are recorded against the rates it has.
         *
         * @param WC_Order $order    The order about to be recalculated.
         * @param array    $snapshot Snapshot with tax_lines, item_taxes, locked and base_changes.
         * @return string[] The lines' and shipping's names, keyed by item id.
         */
        private function find_unrated_lines($order, array $snapshot)
        {
        }
        /**
         * Work out the tax each item gets when an order's recorded rates are re-applied.
         *
         * See reapply_order_tax_rates() for the rules. Changes nothing: the order and its
         * items are left as they are, so the result can also show what the tax would be
         * without applying it.
         *
         * @param WC_Order $order    The recalculated order.
         * @param array    $snapshot Snapshot taken before the recalculation.
         * @return array {
         *   @type array    $items   One entry per item: 'item', the 'taxes' to set (an array, or false for
         *                           none), and 'run_hook', whether its after-calculate-taxes hook runs again.
         *   @type string[] $untaxed Names of items left untaxed for want of a rate.
         * }
         */
        private function plan_reapplied_order_taxes($order, $snapshot)
        {
        }
        /**
         * Rebuild an order's tax lines and totals from the taxes now set on its items.
         *
         * WC has already recomputed the non-tax amounts by the time this runs; they are
         * kept and only the tax is swapped.
         *
         * @param WC_Order $order    The recalculated order.
         * @param array    $recorded Tax line fields to set per rate id after update_taxes()
         *                           (any of rate_code, label, rate_percent, compound).
         */
        private function rebuild_order_tax_totals($order, array $recorded)
        {
        }
        /**
         * Add a note about the order's tax.
         *
         * A checkout draft is still being built from the cart; a note there would outlive
         * the checkout and describe changes the merchant never made.
         *
         * @param WC_Order $order The order.
         * @param string   $note  Note text.
         */
        private function add_order_tax_note($order, $note)
        {
        }
        /**
         * The note for an address change whose lookup failed on an order that had tax.
         *
         * Says why the lookup failed, then what was done instead (see get_kept_order_tax_note()).
         *
         * @param WC_Order     $order     The order.
         * @param string|false $lookup    Failed result of lookup_order_taxes().
         * @param array|null   $reapplied What reapply_order_tax_rates() returned, or null when the order's tax was kept.
         * @return string
         */
        private function get_failed_order_tax_update_note($order, $lookup, $reapplied)
        {
        }
        /**
         * A note for an address change the order's tax was not updated for.
         *
         * Says why, what was done instead, and what to check. The order's tax was kept, or,
         * when other changes were made in the same edit, the rates already saved on the order
         * were applied to them. Those rates came from the last time the order was taxed for
         * an address, which is not always when it was placed.
         *
         * @param WC_Order   $order     The order.
         * @param string     $reason    Why the tax was not updated, as one sentence.
         * @param string     $check     What to check, as one sentence.
         * @param array|null $reapplied What reapply_order_tax_rates() returned, or null when the order's tax was kept.
         * @return string
         */
        private function get_kept_order_tax_note($order, $reason, $check, $reapplied)
        {
        }
        /**
         * Keep the tax a locked order was charged, and write a note about the edit.
         *
         * The original sale stays as it was recorded: a change after it gets its own
         * document, a refund or a new order, which the merchant makes. So the tax lines and
         * every item's tax are put back exactly, whatever changed: amounts, quantities, lines
         * added, removed or switched to another product, a tax class or tax status, or the
         * address. An item added in the edit gets no tax. TaxJar is not asked.
         *
         * The items and the tax no longer match, so every edit that changes something gets
         * a note that says what changed, the tax that was charged, and what to do next. A
         * plain re-save writes no note. Recalculate on an order that was charged no tax (see
         * snapshot_charged_no_tax()) gets a note even when nothing changed: the merchant
         * pressed it to get tax, and the note says how to charge it instead (see
         * get_untaxed_locked_order_recalculate_note()).
         *
         * @param WC_Order $order      The recalculated order.
         * @param array    $snapshot   Snapshot taken before the recalculation.
         * @param bool     $defer_note Hold the note for note_order_screen_tax_edit(), which writes it.
         */
        private function keep_charged_order_tax($order, array $snapshot, $defer_note = \false)
        {
        }
        /**
         * Whether the order in a snapshot was charged no tax: its total tax, items and
         * shipping, rounds to $0.00. That is an order with no tax lines, and also one whose
         * tax lines are all $0.00, such as an exempt order with a 0% rate.
         *
         * @param array $snapshot Snapshot returned by snapshot_order_taxes().
         * @return bool
         */
        private function snapshot_charged_no_tax(array $snapshot)
        {
        }
        /**
         * The note for Recalculate on a locked order that was charged no tax (see
         * snapshot_charged_no_tax()), when the edit changed nothing else. The tax stays at
         * $0: tax is never added to a paid order in place. The note says how to charge it
         * with a new order.
         *
         * @param WC_Order $order The order.
         * @return string
         */
        private function get_untaxed_locked_order_recalculate_note($order)
        {
        }
        /**
         * Whether an edit of a locked order gets a note: it changed something the tax is
         * based on, or the address the order is taxed at. A plain re-save does not.
         *
         * @param array $snapshot Snapshot with base_changes, edit and address_before.
         * @return bool
         */
        private function locked_order_edit_needs_note(array $snapshot)
        {
        }
        /**
         * Note an order placed from a cart whose lookup got no answer, when it has no tax.
         *
         * The cart was taxed from the rate table instead. With no saved rate for the address,
         * the order is placed with no tax, and the merchant is told: a note on the order and
         * the admin notice. Orders made by WC_Checkout::create_order(), as classic checkout
         * and phone order plugins make them, and by the Store API's checkout.
         *
         * Hooked to woocommerce_checkout_order_created and
         * woocommerce_store_api_checkout_order_processed by init().
         *
         * @param WC_Order|mixed $order The order placed.
         */
        private function note_untaxed_checkout_order($order)
        {
        }
        /**
         * Mark a Recalculate whose lookup got no answer as reaching WooCommerce's tax calculation.
         *
         * WooCommerce totals the order once while it saves its items, before it calculates
         * the taxes, and once after. Only the second total shows the tax Recalculate gave.
         *
         * Hooked to woocommerce_order_before_calculate_taxes by init().
         *
         * @param array                   $args  Args passed to calculate_taxes(). Unused.
         * @param WC_Abstract_Order|mixed $order The order being recalculated.
         */
        private function start_unanswered_recalculation($args, $order)
        {
        }
        /**
         * Note an order Recalculate left with no tax because its lookup got no answer.
         *
         * See calculate_backend_totals().
         *
         * Hooked to woocommerce_order_after_calculate_totals by init().
         *
         * @param bool                    $and_taxes Whether taxes were recalculated. Unused: Recalculate passes false.
         * @param WC_Abstract_Order|mixed $order     The order whose totals were recalculated.
         */
        private function note_unanswered_recalculation($and_taxes, $order)
        {
        }
        /**
         * Whether an order has no tax although something on it could be taxed.
         *
         * After a lookup that got no answer, WooCommerce taxes the order from the store's
         * saved rates. This is how it ended when none applied. An order with nothing taxable
         * on it, or with only free lines, is not one, nor one whose only taxable lines are in
         * the Zero rate class or got a saved 0% rate (see item_got_no_saved_rate()). Nor is a
         * VAT exempt order: WooCommerce takes its tax off whatever the rates are.
         *
         * @param WC_Order $order The order.
         * @return bool
         */
        private function order_got_no_tax(\WC_Order $order)
        {
        }
        /**
         * Whether an order line could be taxed but no saved rate applied to it.
         *
         * Not a line in the built-in Zero rate class: the store charges it no tax whatever
         * the address. Nor a line a saved rate applied to, even at 0%: WooCommerce keeps
         * that rate on the line with no tax, and the store has a rate for the address.
         *
         * @param WC_Order_Item $item The order line.
         * @return bool
         */
        private function item_got_no_saved_rate(\WC_Order_Item $item)
        {
        }
        /**
         * The note for an order that got no tax because the tax service did not answer.
         *
         * @return string
         */
        private function get_untaxed_order_note()
        {
        }
        /**
         * Add the note to an order that got no tax because the tax service did not answer, and list it in the admin notice.
         *
         * Once per order, until the order gets tax (see untaxed_order_is_noted()). A checkout
         * draft gets neither (see add_order_tax_note() and record_untaxed_order()): the order
         * placed from it is noted.
         *
         * @param WC_Order $order The order.
         */
        private function note_untaxed_order(\WC_Order $order)
        {
        }
        /**
         * Whether the order already has the note that it got no tax because the tax service did not answer.
         *
         * In this request, or in an earlier one: WooCommerce resumes a pending or failed order
         * for the same cart at checkout, and the Store API retries one, so the same order
         * is placed again.
         *
         * @param WC_Order $order The order.
         * @return bool
         */
        private function untaxed_order_is_noted(\WC_Order $order)
        {
        }
        /**
         * Mark an order that got no tax because the tax service did not answer as noted, and list it in the admin notice.
         *
         * @param WC_Order $order The order.
         */
        private function record_untaxed_order(\WC_Order $order)
        {
        }
        /**
         * Take the mark of record_untaxed_order() off an order that now has tax, and the order off the admin notice.
         *
         * The note is then about the past, and a later outage that leaves the order with no
         * tax again notes it again.
         *
         * Hooked to woocommerce_before_order_object_save and, for a subscription,
         * woocommerce_before_subscription_object_save by init(), so the save that gives the
         * order its tax also takes the mark off.
         *
         * @param WC_Order|mixed $order The order about to be saved.
         */
        private function forget_untaxed_order_noted($order)
        {
        }
        /**
         * What an edit of a locked order changed, for its note.
         *
         * Read before WooCommerce recalculates the order: the recalculation saves the order
         * and its items, which clears what this compares against.
         *
         * @param WC_Order $order    The order about to be recalculated.
         * @param array    $snapshot Snapshot with base_changes and address_before.
         * @return array {
         *   @type string[]     $changes      One sentence per change to an item.
         *   @type float        $items_before Line items' total before the edit.
         *   @type float        $items_after  Line items' total after it.
         *   @type array|null   $charged_rate What summarize_order_tax_rate() gives for the tax charged.
         *   @type Address|null $address_new  The address the order is taxed at now, when it changed.
         *   @type string       $address_type 'shipping' or 'billing' when the order is taxed on that address both
         *                                    before and after the edit, '' otherwise (as for local pickup).
         * }
         */
        private function describe_order_tax_edit($order, array $snapshot)
        {
        }
        /**
         * The address part of describe_order_tax_edit(), for an order whose taxed address changed.
         *
         * @param WC_Order $order The order, with its new address.
         * @return array 'address_new' and 'address_type', see describe_order_tax_edit().
         */
        private function describe_order_tax_address($order)
        {
        }
        /**
         * Whether a line's tax was changed by hand on the order screen.
         *
         * The screen's Update and Recalculate buttons save the tax in each line's tax fields
         * before anything is recalculated. On a locked order the tax charged is put back, so a
         * typed figure is undone, and the note has to say so. Compared by rate, to the cent.
         *
         * @param array $charged The line's taxes as charged, as get_taxes() gives them.
         * @param array $now     The line's taxes as saved now.
         * @return bool
         */
        private function order_item_tax_typed(array $charged, array $now)
        {
        }
        /**
         * The note for an edit of a locked order.
         *
         * Says what changed, when and by whom, the old and new amounts, the tax charged and
         * that it stays, the tax the order would have now (not for an address change: a
         * locked order gets no lookup), that no money moved, and what to do next. Written in
         * words that work in every region: tax, refund, new order. It never says the order
         * was paid, because WooCommerce also gives a payment date to orders not paid yet,
         * such as cash on delivery.
         *
         * @param WC_Order   $order    The order, its tax put back.
         * @param array      $snapshot Snapshot taken before the recalculation, with 'edit'.
         * @param array|null $now      What estimate_order_tax_with_recorded_rates() gave, or null.
         * @return string
         */
        private function get_locked_order_tax_note($order, array $snapshot, $now)
        {
        }
        /**
         * The "Changed:" line of a locked order's note: when, and who or what made the change.
         *
         * Names the user who made it, and where it came from when that is known: the
         * WooCommerce mobile apps (by their user agent), the REST API, or WP-CLI. With no
         * user, only where it came from.
         *
         * @return string
         */
        private function get_order_edit_author_line()
        {
        }
        /**
         * Where the current request came from, for an order note: the apps, the REST API, WP-CLI, or ''.
         *
         * @return string
         */
        private function get_order_edit_source()
        {
        }
        /**
         * The tax an order would have now at the rates already on it, without changing it.
         *
         * Uses the same rules as an edit of an order that is not locked (see
         * reapply_order_tax_rates()), and WooCommerce's rounding, so it is what that edit
         * would charge. Without "round tax at subtotal", each line's tax is rounded per rate
         * before the taxes are added, as WC_Abstract_Order::update_taxes() does. With it,
         * the taxes are added unrounded and the order total rounds the sum once, so the
         * rates are not rounded one by one here either.
         *
         * @param WC_Order $order    The recalculated order.
         * @param array    $snapshot Snapshot taken before the recalculation.
         * @return array {
         *   @type float      $tax     The tax, rounded to the store's decimals.
         *   @type array|null $rate    What summarize_order_tax_rate() gives for it.
         *   @type string[]   $untaxed Names of items the order has no rate for. The tax leaves them out.
         * }
         */
        private function estimate_order_tax_with_recorded_rates($order, array $snapshot)
        {
        }
        /**
         * One combined rate and the amount it was charged on, when an order's tax has one.
         *
         * Only when every item that carries tax was taxed under the same rates, none of them
         * compound, and the tax matches the combined rate on those items' total. Otherwise
         * (items in different tax classes, a partly exempt item, a hand-typed figure) a note
         * shows the amount alone.
         *
         * @param array $entries   One per item: 'total', its taxable amount, and 'taxes', its taxes by rate id.
         * @param array $tax_lines The order's tax lines, as snapshot_order_taxes() records them.
         * @return array|null {
         *   @type float $percent The combined rate.
         *   @type float $base    The amount it was charged on.
         * }
         */
        private function summarize_order_tax_rate(array $entries, array $tax_lines)
        {
        }
        /**
         * A tax rate as an order note shows it, such as 6% or 8.875%.
         *
         * @param float $percent The rate.
         * @return string
         */
        private function format_tax_percent($percent)
        {
        }
        /**
         * A tax class's name, for an order note.
         *
         * @param string $slug The tax class slug; '' is the standard class.
         * @return string
         */
        private function get_tax_class_label($slug)
        {
        }
        /**
         * A tax status as an order note shows it.
         *
         * @param string $status 'taxable', 'shipping' or 'none'.
         * @return string
         */
        private function get_tax_status_label($status)
        {
        }
        /**
         * Remember an order's address before a save changes it, and which orders are new.
         *
         * Only the first save in a request is kept: that is the address the order's
         * recorded tax was calculated for.
         *
         * @internal Hooked to woocommerce_before_order_object_save.
         *
         * @param WC_Order $order The order about to be saved.
         *
         * @since 3.7.1
         */
        public function remember_order_before_save($order)
        {
        }
        /**
         * Record the id a new order was given when it was first saved.
         *
         * @internal Hooked to woocommerce_after_order_object_save.
         *
         * @param WC_Order $order The saved order.
         *
         * @since 3.7.1
         */
        public function remember_order_created($order)
        {
        }
        /**
         * The address an order was taxed on before this request changed it.
         *
         * Compares the address WC would tax the order on (see get_order_tax_address())
         * before and after, street included: two addresses in the same ZIP can have
         * different rates.
         *
         * @param WC_Order $order The order about to be recalculated.
         * @return \Automattic\WCServices\Tax\Address|null The old address, or null if it did not change.
         */
        private function find_order_tax_address_change($order)
        {
        }
        /**
         * Shipping method ids of the order's shipping lines as they were before this request.
         *
         * The REST API saves an edited shipping line before it recalculates the order, so
         * a method changed in this request is read from what was remembered before the save.
         * Lines removed in this request count; lines added in it do not.
         *
         * @param WC_Order $order The order about to be recalculated.
         * @return string[]
         */
        private function get_order_shipping_method_ids_before($order)
        {
        }
        /**
         * Apply WooCommerce's woocommerce_order_get_tax_location filter to an order's tax address.
         *
         * WC_Abstract_Order::get_tax_location() lets plugins move the location an order is
         * taxed at. The filter knows no street, so a moved location is sent without one.
         *
         * @param \Automattic\WCServices\Tax\Address  $address The address the order is taxed at, before the filter.
         * @param WC_Order $order   The order.
         * @return \Automattic\WCServices\Tax\Address
         */
        private function filter_order_tax_address(\Automattic\WCServices\Tax\Address $address, $order)
        {
        }
        /**
         * Whether TaxJar should be asked for this order's rates once it is recalculated.
         *
         * Asked when the address the order is taxed on changed, or when the order has no
         * tax yet and its items changed. A new order counts: its items are first saved in
         * the same request. Also when a line gets an amount again with no rates of its own,
         * or shipping does and the order has no shipping rates (see find_unrated_lines()).
         * Everything else re-uses the rates recorded on the order, with no request.
         *
         * @param array $snapshot Snapshot with base_changes and address_before.
         * @return bool
         */
        private function order_needs_tax_lookup(array $snapshot)
        {
        }
        /**
         * Find the taxable items an order's "no tax charged" record says nothing about.
         *
         * The record holds TaxJar's answer for the items the order had then. It does not
         * cover a line or shipping added since, a line whose tax class or tax status
         * changed, or one that was $0 then: TaxJar answers a $0 line as taxing nothing,
         * whatever its rate. A line whose amount changed otherwise stays covered. Fees are
         * left out: a fee is taxed as the order's products are, which TaxJar answered for.
         *
         * The order is looked up again for such an item. A locked order is not: it keeps
         * the no tax it was charged.
         *
         * @param WC_Order $order    The order about to be recalculated.
         * @param array    $snapshot Snapshot with locked, no_tax_charged and base_changes.
         * @return array The snapshot with not_covered_by_record: the items' names, keyed by
         *               spl_object_id().
         */
        private function find_what_no_tax_record_does_not_cover($order, array $snapshot)
        {
        }
        /**
         * Which address an order is taxed on: 'base', 'billing' or 'shipping'.
         *
         * Mirrors WC_Abstract_Order::get_tax_location(): the Tax "Calculate tax based on"
         * setting, and the store address when the order uses local pickup.
         *
         * @param WC_Order      $order      The order.
         * @param string[]|null $method_ids Shipping method ids to decide on instead of the order's current ones.
         * @return string
         */
        private function get_order_tax_location_type($order, ?array $method_ids = \null)
        {
        }
        /**
         * The address an order is taxed on, built from its billing and shipping fields.
         *
         * Mirrors WC_Abstract_Order::get_tax_location(): shipping falls back to billing when
         * the order has no shipping country, and the store address is used when the
         * location type is 'base' or the chosen address has no country.
         *
         * @param array  $billing       Billing fields (WC_Order::get_address() shape).
         * @param array  $shipping      Shipping fields (WC_Order::get_address() shape).
         * @param string $location_type 'base', 'billing' or 'shipping'.
         * @return \Automattic\WCServices\Tax\Address
         */
        private function get_order_tax_address(array $billing, array $shipping, $location_type)
        {
        }
        /**
         * Ask TaxJar for the rates of an order at its current address.
         *
         * Built like the admin Recalculate request (same line items), with the address taken
         * from the order instead of the form. Items whose tax location is filtered to a
         * different address are asked for separately, as at checkout. Answers are cached
         * for an hour (see smartcalcs_cache_request()).
         *
         * @param WC_Order $order The recalculated order.
         * @return array|string|false|null Lookup result; ORDER_TAX_LOOKUP_BAD_ADDRESS when the
         *                                 order address has a US state WooCommerce does not
         *                                 list, or failed as one TaxJar cannot be asked
         *                                 about; ORDER_TAX_LOOKUP_BAD_STORE_ADDRESS when it
         *                                 failed on the store address; false when any other
         *                                 request failed; null when the order has nothing
         *                                 to ask about.
         */
        private function lookup_order_taxes($order)
        {
        }
        /**
         * The address with a state name replaced by the state's code.
         *
         * The REST API accepts "ISO code or name" for the state and saves it as sent, so an
         * order can carry "Michigan" where checkout would send "MI". Matched case-insensitively
         * against WooCommerce's state names, as the Store API's ValidationUtils::format_state()
         * does. Only the address sent to TaxJar changes; the order keeps what it was given.
         *
         * @param \Automattic\WCServices\Tax\Address $address The address the order is taxed at.
         * @return \Automattic\WCServices\Tax\Address
         */
        private function with_state_code(\Automattic\WCServices\Tax\Address $address)
        {
        }
        /**
         * Whether a US address has no state, or one WooCommerce does not list.
         *
         * Such an address would lose its tax without a request: calculate_tax() compares the
         * order's state with the store's and answers "no tax" for any mismatch.
         *
         * @param \Automattic\WCServices\Tax\Address $address The address the order is taxed at, after with_state_code().
         * @return bool
         */
        private function has_unknown_us_state(\Automattic\WCServices\Tax\Address $address)
        {
        }
        /**
         * Whether an order's tax address has what TaxJar needs to be asked about it.
         *
         * Mirrors the destination checks that calculate_tax() and validate_taxjar_request()
         * make before sending anything: a country, a postcode outside the VAT countries, a
         * state in the US and Canada, and a well-formed US ZIP code when it is 5 or 10
         * characters long. Kept no stricter than those, so an address that was sent is
         * never blamed for a request that failed.
         *
         * @param \Automattic\WCServices\Tax\Address $address The address the order is taxed at.
         * @return bool
         */
        private function is_sendable_order_tax_address(\Automattic\WCServices\Tax\Address $address)
        {
        }
        /**
         * Whether the store address has what TaxJar needs to be asked from it.
         *
         * Mirrors the origin checks that calculate_tax() and validate_taxjar_request() make
         * before sending anything: a country, and a valid ZIP code for a US store. Reads the
         * store settings, not a nexus address a filter may send in their place.
         *
         * @return bool
         */
        private function is_sendable_store_tax_address()
        {
        }
        /**
         * Tax an order at the rates TaxJar just returned for it.
         *
         * Every line is re-taxed: the old rates belonged to the old address, or there were
         * none. A fee is taxed at the rates of a product in its tax class, or keeps the tax
         * WC gave it when no product in that class has rates from the lookup. A taxable
         * negative fee (a discount) takes off only the tax the other items now get (see
         * split_negative_fees_taxes()), whatever its tax class. The address and the change
         * are recorded in a note when the address changed or the tax moved.
         *
         * An answer without rates means the store has no nexus at the address. The tax WC
         * calculated from the rate table is kept then, as checkout and the admin Recalculate
         * keep it, so a rate the merchant added for that state is still charged.
         *
         * Writes no note: the caller writes one note for the whole recalculation.
         *
         * @param WC_Order $order    The recalculated order.
         * @param array    $lookup   Result of lookup_order_taxes().
         * @param array    $snapshot Snapshot taken before the recalculation.
         * @return string[] Sentences for the order note.
         */
        private function apply_looked_up_order_taxes($order, array $lookup, array $snapshot)
        {
        }
        /**
         * An order's tax address on one line, for an order note.
         *
         * @param \Automattic\WCServices\Tax\Address $address The address the order is taxed at.
         * @return string
         */
        private function format_order_tax_address(\Automattic\WCServices\Tax\Address $address)
        {
        }
        /**
         * Rates for WC_Tax::calc_tax() from rate ids TaxJar's answer was stored under.
         *
         * The percentage comes from the answer when it is given: it is what TaxJar charged
         * this line, while the shared row may since hold another line's rate.
         *
         * A rate the answer did not tax the line under is left out, so the line gets no tax
         * under it and no tax line says it applied. That is a rate TaxJar answered at 0% for
         * the line, or every rate when TaxJar taxed none of the line's amount. TaxJar answers
         * an item that is not taxed and an item at a 0% rate in the same way, so neither gets
         * a tax line. See answer_taxes_line().
         *
         * @param array       $rate_ids      Rate ids, keyed by the position of the answer's rate they
         *                                   were stored for. A 0% rate can have none, see store_answered_rate().
         * @param object|null $response_line The answer's breakdown line for this item.
         * @return array
         */
        private function get_looked_up_rates(array $rate_ids, $response_line = \null)
        {
        }
        /**
         * Whether TaxJar's answer taxes any of a line.
         *
         * Not when every rate is 0% (an item that is not taxed), and not when TaxJar taxed
         * none of the line's amount: a $0 line, such as the sign-up of a free trial, comes
         * back at the full rate with nothing taxable.
         *
         * @param object $response_line The answer's breakdown line for an item.
         * @return bool
         */
        private static function answer_taxes_line($response_line)
        {
        }
        /**
         * Leave out the $0 shipping taxes under rates TaxJar answered in this request.
         *
         * WooCommerce taxes shipping from the rate rows, and TaxJar's answer writes a row for
         * every rate it names, at 0% too. A $0 entry becomes a tax line saying the rate
         * applied. A rate a merchant entered keeps its entry.
         *
         * @internal Hooked to woocommerce_calc_shipping_tax.
         *
         * @param array $taxes Shipping taxes by rate id.
         * @return array
         *
         * @since 3.7.8
         */
        public function drop_untaxed_shipping_taxes($taxes)
        {
        }
        /**
         * Leave out the $0 taxes of an order's shipping line under rates TaxJar answered for
         * the order in this request. See drop_untaxed_shipping_taxes().
         *
         * @internal Hooked to woocommerce_order_item_shipping_after_calculate_taxes.
         *
         * @param WC_Order_Item_Shipping $item The shipping line.
         *
         * @since 3.7.8
         */
        public function drop_untaxed_order_shipping_taxes($item)
        {
        }
        /**
         * Leave out the $0 fee taxes under rates TaxJar answered in this request.
         *
         * WooCommerce taxes a fee from the rate rows, as it does shipping. See
         * drop_untaxed_shipping_taxes().
         *
         * @internal Hooked to woocommerce_cart_totals_get_fees_from_cart_taxes.
         *
         * @param array $taxes Fee taxes by rate id.
         * @return array
         *
         * @since 3.7.8
         */
        public function drop_untaxed_fee_taxes($taxes)
        {
        }
        /**
         * Leave out the $0 taxes of an order's fee under rates TaxJar answered for the order
         * in this request. See drop_untaxed_shipping_taxes().
         *
         * @internal Hooked to woocommerce_order_item_after_calculate_taxes and
         *           woocommerce_order_item_fee_after_calculate_taxes.
         *
         * @param WC_Order_Item $item The item; only a fee is changed.
         *
         * @since 3.7.8
         */
        public function drop_untaxed_order_fee_taxes($item)
        {
        }
        /**
         * Leave out the $0 taxes of an order's shipping line or fee under rates TaxJar
         * answered for the order in this request.
         *
         * @param WC_Order_Item_Shipping|WC_Order_Item_Fee $item The shipping line or fee.
         */
        private function drop_untaxed_order_item_taxes($item)
        {
        }
        /**
         * Record on an order that TaxJar answered for it and taxed none of it.
         *
         * Such an order has no tax lines, so its next edit would ask TaxJar again as for a
         * new order. With this record the edit keeps it at no tax, as its 0% tax lines did
         * before items that are not taxed stopped getting them. The record goes once the
         * order has tax.
         *
         * @internal Hooked to woocommerce_order_after_calculate_totals, after
         *           restore_order_taxes_after_recalculation().
         *
         * @param bool              $and_taxes Whether taxes were recalculated. Unused.
         * @param WC_Abstract_Order $order     The order whose totals were recalculated. A refund comes here too.
         *
         * @since 3.7.8
         */
        public function record_no_tax_charged($and_taxes, $order)
        {
        }
        /**
         * Whether a TaxJar answer was applied to an order, or to one of its items, in this
         * request.
         *
         * @param WC_Order $order The order.
         * @return bool
         */
        private function order_was_answered(\WC_Order $order)
        {
        }
        /**
         * Record on an order or subscription created at checkout whether TaxJar taxed none of
         * it. See record_no_tax_charged().
         *
         * @internal Hooked to woocommerce_checkout_create_order and
         *           woocommerce_checkout_create_subscription, before the save.
         *
         * @param WC_Order $order The order or subscription being created.
         *
         * @since 3.7.8
         */
        public function record_no_tax_charged_at_checkout($order)
        {
        }
        /**
         * Set or remove the "no tax charged" record on an order. Saved with the order.
         *
         * @param WC_Order $order    The order.
         * @param bool     $answered Whether a TaxJar answer was applied to it.
         */
        private function update_no_tax_charged(\WC_Order $order, $answered)
        {
        }
        /**
         * Whether TaxJar answered for an order and taxed none of it. See record_no_tax_charged().
         *
         * @param WC_Order $order The order.
         * @return bool
         */
        private function order_records_no_tax_charged(\WC_Order $order)
        {
        }
    }
    class WC_Connect_Tracks
    {
        static $product_name = 'woocommerceconnect';
        /**
         * @var WC_Connect_Logger
         */
        protected $logger;
        /**
         * Plugin file path.
         *
         * @var string
         */
        public $plugin_file;
        public function __construct(\WC_Connect_Logger $logger, $plugin_file)
        {
        }
        public function init()
        {
        }
        public function opted_in($source = \null)
        {
        }
        public function opted_out()
        {
        }
        public function shipping_zone_method_added($instance_id, $service_id)
        {
        }
        public function shipping_zone_method_deleted($instance_id, $service_id)
        {
        }
        public function shipping_zone_method_status_toggled($instance_id, $service_id, $zone_id, $enabled)
        {
        }
        public function saved_service_settings($service_id)
        {
        }
        public function record_user_event($event_type, $data = array())
        {
        }
        protected function debug($message)
        {
        }
    }
    /**
     * WC_Connect_Compatibility class.
     */
    class WC_Connect_Utils
    {
        /**
         * For a given product ID, it tries to find its name inside an order's line items.
         * This is useful when an order has a product which was later deleted from the
         * store.
         *
         * @param int      $product_id Product ID or variation ID.
         * @param WC_Order $order      WC Order.
         *
         * @return string The product (or variation) name, ready to print
         */
        public static function get_product_name_from_order($product_id, $order)
        {
        }
        /**
         * For a given product ID, it tries to find its price inside an order's line items.
         *
         * @param int      $product_id Product ID or variation ID.
         * @param WC_Order $order WC Order.
         *
         * @return float The product (or variation) price, or NULL if it wasn't found
         */
        public static function get_product_price_from_order($product_id, $order)
        {
        }
        /**
         * Retrieve the corresponding Product for the given Order Item.
         *
         * @param WC_Order                                  $order WC Order.
         * @param WC_Order_Item|WC_Order_Item_Product|array $item  Order Item.
         *
         * @return WC_Product|null|false
         */
        public static function get_item_product(\WC_Order $order, $item)
        {
        }
        /**
         * Check if order contains given product.
         *
         * @param int      $product_id WC Product ID.
         * @param WC_Order $order      WC Order.
         *
         * @return WC_Order_Item_Product|false
         */
        public static function get_line_item_from_order($product_id, $order)
        {
        }
    }
    /**
     * Enum for WCS&T to WCShipping migration states.
     */
    class WC_Connect_WCST_To_WCShipping_Migration_State_Enum
    {
        // These are used for WCS&T to WCShipping migration.
        public const NOT_STARTED = 1;
        public const STARTED = 2;
        public const ERROR_STARTED = 3;
        public const INSTALLING = 4;
        public const ERROR_INSTALLING = 5;
        public const ACTIVATING = 6;
        public const ERROR_ACTIVATING = 7;
        public const DB_MIGRATION = 8;
        public const ERROR_DB_MIGRATION = 9;
        public const DEACTIVATING = 10;
        public const ERROR_DEACTIVATING = 11;
        public const COMPLETED = 12;
        public static function is_valid_value($state)
        {
        }
    }
    abstract class WC_REST_Connect_Base_Controller extends \WP_REST_Controller
    {
        /**
         * Endpoint namespace.
         *
         * @var string
         */
        protected $namespace = 'wc/v1';
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $settings_store;
        /**
         * @var WC_Connect_Logger
         */
        protected $logger;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Logger $logger)
        {
        }
        public function register_routes()
        {
        }
        /**
         * Consolidate cache prevention mechanisms.
         */
        public function prevent_route_caching()
        {
        }
        /**
         * Send a no-cache header for WCS REST API responses. Prompted by cache issues
         * on the Pantheon hosting platform.
         *
         * See: https://pantheon.io/docs/cache-control/
         *
         * @param WP_REST_Response $response
         * @param WP_REST_Server   $server
         *
         * @return WP_REST_Response passthrough $response parameter
         */
        public function send_nocache_header($response, $server)
        {
        }
        public function get_internal($request)
        {
        }
        public function post_internal($request)
        {
        }
        public function put_internal($request)
        {
        }
        public function delete_internal($request)
        {
        }
        /**
         * Validate the requester's permissions
         */
        public function check_permission($request)
        {
        }
        /**
         * Validate the requester's permissions for a route that acts on the whole store: the label
         * check, then manage_woocommerce. A WP_Error from the label check is returned as is, so
         * WordPress still denies the request with it.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        protected function check_store_permission($request)
        {
        }
        /**
         * Get the order a label route acts on, before anything is written or sent upstream.
         *
         * Anything that is not an order, such as a page, a product or a refund, is not found.
         *
         * @param int|string $order_id Order ID from the route.
         *
         * @return WC_Order|WP_Error
         */
        protected function get_order_for_label_request($order_id)
        {
        }
        /**
         * Whether a shipping label is one of the order's own labels.
         *
         * @param WC_Order   $order    Order from get_order_for_label_request().
         * @param int|string $label_id Label ID from the route.
         *
         * @return bool
         */
        protected function is_label_on_order(\WC_Order $order, $label_id)
        {
        }
    }
    class WC_REST_Connect_Account_Settings_Controller extends \WC_REST_Connect_Base_Controller
    {
        /**
         * The settings this route saves. Anything else in the body is ignored.
         */
        private const SETTINGS_KEYS = array('selected_payment_method_id', 'enabled', 'email_receipts', 'use_last_service', 'use_last_package', 'paper_size');
        protected $rest_base = 'connect/account/settings';
        /*
         * @var WC_Connect_Payment_Methods_Store
         */
        protected $payment_methods_store;
        /**
         * @var WC_Connect_Account_Settings
         */
        protected $account_settings;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Logger $logger, \WC_Connect_Payment_Methods_Store $payment_methods_store)
        {
        }
        public function get()
        {
        }
        public function post($request)
        {
        }
        /**
         * The label modal reads these settings, so reading keeps the label check. Changing them
         * affects the whole store and also needs manage_woocommerce.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    /**
     * Normalizes a shipping label address through the Connect server.
     */
    class WC_REST_Connect_Address_Normalization_Controller extends \WC_REST_Connect_Base_Controller
    {
        /**
         * Endpoint path.
         *
         * @var string
         */
        protected $rest_base = 'connect/normalize-address';
        /**
         * Normalize the address in the request body.
         *
         * @param WP_REST_Request $request The request.
         * @return array|WP_Error
         */
        public function post($request)
        {
        }
        /**
         * Validate the requester's permissions.
         *
         * Both the origin and the destination address are only normalized from the
         * shipping label form in wp-admin, so every request needs the labels capability.
         *
         * This is deliberately kept even though it currently matches the base class:
         * the requirement belongs to this route, not to whatever default the base
         * controller happens to carry, and third-party subclasses override it here.
         *
         * @param WP_REST_Request $request The request.
         * @return bool
         */
        public function check_permission($request)
        {
        }
    }
    class WC_REST_Connect_Assets_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/assets';
        public function get()
        {
        }
    }
    class WC_REST_Connect_Migration_Flag_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/migration-flag';
        /**
         * Tracks instance.
         *
         * @var WC_Connect_Tracks
         */
        protected $tracks;
        public function __construct($api_client, $settings_store, $logger, $tracks)
        {
        }
        /**
         * Set tracks instance.
         *
         * @param WC_Connect_Tracks $tracks Tracks instance.
         */
        public function set_tracks($tracks)
        {
        }
        public function post($request)
        {
        }
        /**
         * The migration state applies to the whole store, so the label capability alone is not enough.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    class WC_REST_Connect_Packages_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/packages';
        /**
         * @var WC_Connect_Package_Settings
         */
        protected $package_settings;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Logger $logger, \WC_Connect_Service_Schemas_Store $service_schemas_store)
        {
        }
        public function get()
        {
        }
        /**
         * Update the existing custom and predefined packages.
         *
         * @param  WP_REST_Request $request The request body contains the custom/predefined packages to replace.
         * @return WP_REST_Response
         */
        public function put($request)
        {
        }
        /**
         * Create custom and/or predefined packages.
         *
         * @param  WP_REST_Request $request The request body contains the custom/predefined packages to create.
         * @return WP_Error|WP_REST_Response
         */
        public function post($request)
        {
        }
    }
    class WC_REST_Connect_Self_Help_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/self-help';
        public function post($request)
        {
        }
        /**
         * Debug and logging settings apply to the whole store, so the label capability alone is not enough.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    class WC_REST_Connect_Service_Data_Refresh_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/service-data-refresh';
        /**
         * @var WC_Connect_Service_Schemas_Store
         */
        protected $services_schemas_store;
        public function set_service_schemas_store($services_schemas_store)
        {
        }
        public function post()
        {
        }
    }
    class WC_REST_Connect_Services_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/services/(?P<id>[a-z_]+)\/(?P<instance>[\d]+)';
        /**
         * @var WC_Connect_Service_Schemas_Store
         */
        protected $service_schemas_store;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Logger $logger, \WC_Connect_Service_Schemas_Store $schemas_store)
        {
        }
        public function get($request)
        {
        }
        /**
         * Attempts to update the settings on a particular service and instance
         */
        public function post($request)
        {
        }
        /**
         * Live rate method settings apply to the whole store, so the label capability alone is not enough.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Carrier_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/shipping/carrier';
        public function post($request)
        {
        }
        /**
         * Carrier accounts belong to the whole store, so the label capability alone is not enough.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Carrier_Delete_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/shipping/carrier/(?P<carrier_id>.+)';
        public function delete($request)
        {
        }
        /**
         * Carrier accounts belong to the whole store, so the label capability alone is not enough.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    /**
     * Retrieve a list of carrier WooCommerce Tax supports, along with the
     * fields needed for each carrier in order to do carrier account registration.
     */
    class WC_REST_Connect_Shipping_Carrier_Types_Controller extends \WC_REST_Connect_Base_Controller
    {
        /**
         * Carrier-types end point
         *
         * @var string
         */
        protected $rest_base = 'connect/shipping/carrier-types';
        /**
         * GET request
         *
         * @return WP_REST_Response|WP_Error
         */
        public function get()
        {
        }
    }
    class WC_REST_Connect_Shipping_Carriers_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/shipping/carriers';
        /**
         * Get the store's carrier accounts from the Connect server.
         *
         * @return WP_REST_Response|WP_Error The carriers list (empty when the server sent no list), or the error it returned.
         */
        public function get()
        {
        }
        /**
         * Carrier accounts belong to the whole store, so the label capability alone is not enough.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Label_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/label/(?P<order_id>\d+)';
        /*
         * @var WC_Connect_Shipping_Label
         */
        protected $shipping_label;
        /*
         * @var WC_Connect_Payment_Methods_Store
         */
        protected $payment_methods_store;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Logger $logger, \WC_Connect_Shipping_Label $shipping_label, \WC_Connect_Payment_Methods_Store $payment_methods_store)
        {
        }
        public function register_routes()
        {
        }
        public function get($request)
        {
        }
        public function post($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Label_Eligibility_Controller extends \WC_REST_Connect_Base_Controller
    {
        /**
         * Endpoint namespace.
         *
         * @var string
         */
        protected $namespace = 'wc/v1';
        /**
         * Route base.
         *
         * @var string
         */
        protected $rest_base = 'connect/label';
        /**
         * @var WC_Connect_Shipping_Label
         */
        protected $shipping_label;
        /**
         * @var WC_Connect_Payment_Methods_Store
         */
        protected $payment_methods_store;
        protected $has_only_tax_functionality;
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_Service_Settings_Store $settings_store, \WC_Connect_Logger $logger, \WC_Connect_Shipping_Label $shipping_label, \WC_Connect_Payment_Methods_Store $payment_methods_store, $has_only_tax_functionality)
        {
        }
        /**
         * Register the routes for the shipping label eligibility.
         */
        public function register_routes()
        {
        }
        /**
         * Available params for $request:
         * - `can_create_payment_method: Boolean`: optional with default value `true`. If `false`, at least one existing payment method is
         *   required for label creation.
         * - `can_create_package: Boolean`: optional with default value `true`. If `false`, at least one pre-existing
         *   package (custom or predefined) is required for label creation.
         * - `can_create_customs_form: Boolean`: optional with default value `true`. If `false`, the order is eligible for
         *   label creation if a customs form is not required for the origin and destination address in the US.
         *
         * @param WP_REST_Request $request API request with optional parameters as above.
         * @return WP_REST_Response
         */
        public function get_creation_eligibility($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Label_Preview_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/label/preview';
        public function get($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Label_Print_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/label/print';
        public function get($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Label_Refund_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/label/(?P<order_id>\d+)/(?P<label_id>\d+)/refund';
        public function post($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Label_Status_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/label/(?P<order_id>\d+)/(?P<label_ids>(\d+)(,\d+)*)';
        public function get($request)
        {
        }
    }
    class WC_REST_Connect_Shipping_Rates_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/label/(?P<order_id>\d+)/rates';
        /**
         * Prefix to add in package name for making requests with multiple rates.
         */
        public $SPECIAL_RATE_PREFIX = '_wcs_rate_type_';
        /**
         * Array of extra options to collect rates for.
         */
        protected $extra_rates = array('signature_required' => array('signature' => 'yes'), 'adult_signature_required' => array('signature' => 'adult'));
        private function has_customs_data($package)
        {
        }
        /**
         * Whether an address from the request is an array with a street, so saving it cannot blank
         * the stored origin or the order's shipping street.
         *
         * @param mixed $address Address from the request.
         *
         * @return bool
         */
        private function has_street_address($address)
        {
        }
        /**
         * Whether an ID is a product on one of the order's line items, as product or variation.
         *
         * @param WC_Order $order      Order the rates are for.
         * @param string   $product_id Product ID from the request.
         *
         * @return bool
         */
        private function is_product_on_order(\WC_Order $order, $product_id)
        {
        }
        /**
         *
         * @param WP_REST_Request $request - See WC_Connect_API_Client::get_label_rates()
         * @return array|WP_Error
         */
        public function post($request)
        {
        }
        /**
         * Get standard rates along with rates for special options
         * that are defined in $this->extra_rates
         *
         * @param stdClass $payload Request payload.
         * @return WPError|stdClass
         */
        public function get_all_rates($payload)
        {
        }
        /**
         * Merge default rates together with extra rates.
         *
         * get_all_rates requests extra rate options as separate
         * packages. This function groups these separate packages
         * under the original the package name for easier parsing
         * on the frontend.
         *
         * @param stdClass $rates                  Rate response for server.
         * @param array    $original_package_names Package names.
         *
         * @return array Rates
         */
        public function merge_all_rates($rates, $original_package_names)
        {
        }
        /**
         * Make rate request.
         *
         * @param stdClass $payload Request payload.
         * @return WPError|stdClass
         */
        public function request_rates($payload)
        {
        }
    }
    class WC_REST_Connect_Subscription_Activate_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/subscription/(?P<subscription_key>.+)/activate';
        /**
         * Activate a WooCommerce.com subscription on this store.
         *
         * @param WP_REST_Request $request The request.
         * @return WP_REST_Response|WP_Error Success only when WooCommerce.com answers 200.
         */
        public function post($request)
        {
        }
        /**
         * Subscriptions belong to the whole store, so the label capability alone is not enough.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    class WC_REST_Connect_Subscriptions_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/subscriptions';
        public function post()
        {
        }
        /**
         * Subscriptions belong to the whole store, so the label capability alone is not enough.
         *
         * @param WP_REST_Request $request The request.
         * @return bool|WP_Error
         */
        public function check_permission($request)
        {
        }
    }
    class WC_REST_Connect_Tos_Controller extends \WC_REST_Connect_Base_Controller
    {
        protected $rest_base = 'connect/tos';
        public function get()
        {
        }
        public function post($request)
        {
        }
        /**
         * Validate the requester's permissions: the capabilities below, and only a user who
         * may accept the Terms of Service (the connection owner, or anyone in offline mode).
         *
         * @param WP_REST_Request $request Request being authorized.
         * @return bool
         */
        public function check_permission($request)
        {
        }
    }
    /**
     * REST controller using WCS&T's settings store instead of WCShipping's.
     */
    class WC_REST_Connect_WCShipping_Compatibility_Packages_Controller extends \WC_REST_Connect_Packages_Controller
    {
        protected $rest_base = 'connect/wcservices/packages';
    }
    /**
     * REST API Data controller class.
     *
     * @package WooCommerce/API
     * @extends WC_REST_Controller
     */
    class WC_REST_Dev_Data_Controller extends \WC_REST_Controller
    {
        /**
         * Endpoint namespace.
         *
         * @var string
         */
        protected $namespace = 'wc/v3';
        /**
         * Route base.
         *
         * @var string
         */
        protected $rest_base = 'data';
        /**
         * Register routes.
         *
         * @since 3.1.0
         */
        public function register_routes()
        {
        }
        /**
         * Check whether a given request has permission to read site data.
         *
         * @param  WP_REST_Request $request Full details about the request.
         * @return WP_Error|boolean
         */
        public function get_items_permissions_check($request)
        {
        }
        /**
         * Check whether a given request has permission to read site settings.
         *
         * @param  WP_REST_Request $request Full details about the request.
         * @return WP_Error|boolean
         */
        public function get_item_permissions_check($request)
        {
        }
        /**
         * Return the list of data resources.
         *
         * @since  3.1.0
         * @param  WP_REST_Request $request
         * @return WP_Error|WP_REST_Response
         */
        public function get_items($request)
        {
        }
        /**
         * Prepare a data resource object for serialization.
         *
         * @param stdClass        $report Report data.
         * @param WP_REST_Request $request Request object.
         * @return WP_REST_Response $response Response data.
         */
        public function prepare_item_for_response($resource, $request)
        {
        }
        /**
         * Prepare links for the request.
         *
         * @param object $item Data object.
         * @return array Links for the given country.
         */
        protected function prepare_links($item)
        {
        }
        /**
         * Get the data index schema, conforming to JSON Schema.
         *
         * @since  3.1.0
         * @return array
         */
        public function get_item_schema()
        {
        }
    }
    /**
     * REST API Data controller class.
     *
     * @package WooCommerce/API
     * @extends WC_REST_Controller
     */
    class WC_REST_Dev_Data_Continents_Controller extends \WC_REST_Dev_Data_Controller
    {
        /**
         * Endpoint namespace.
         *
         * @var string
         */
        protected $namespace = 'wc/v3';
        /**
         * @var WC_Connect_Continents
         */
        protected $continents;
        /**
         * Route base.
         *
         * @var string
         */
        protected $rest_base = 'data/continents';
        public function __construct()
        {
        }
        /**
         * Register routes.
         *
         * @since 3.1.0
         */
        public function register_routes()
        {
        }
        /**
         * Return the list of states for all continents.
         *
         * @since  3.1.0
         * @param  WP_REST_Request $request
         * @return WP_Error|WP_REST_Response
         */
        public function get_items($request)
        {
        }
        /**
         * Return the list of locations for a given continent.
         *
         * @since  3.1.0
         * @param  WP_REST_Request $request
         * @return WP_Error|WP_REST_Response
         */
        public function get_item($request)
        {
        }
        /**
         * Prepare the data object for response.
         *
         * @since  3.1.0
         * @param object          $item Data object.
         * @param WP_REST_Request $request Request object.
         * @return WP_REST_Response $response Response data.
         */
        public function prepare_item_for_response($item, $request)
        {
        }
        /**
         * Prepare links for the request.
         *
         * @param object $item Data object.
         * @return array Links for the given continent.
         */
        protected function prepare_links($item)
        {
        }
        /**
         * Get the location schema, conforming to JSON Schema.
         *
         * @since  3.1.0
         * @return array
         */
        public function get_item_schema()
        {
        }
    }
}
namespace Automattic\WCServices\Integrations {
    /**
     * WooCommerceBlocks Integration class.
     */
    class WooCommerceBlocksIntegration implements \Automattic\WooCommerce\Blocks\Integrations\IntegrationInterface
    {
        /**
         * Filesystem path of the directory holding the built assets, with a trailing slash.
         *
         * @var string
         */
        private string $dist_dir;
        /**
         * Constructor.
         *
         * @param string $dist_dir Optional. Filesystem path of the directory holding the built
         *                         assets, with a trailing slash. Defaults to the plugin's dist
         *                         directory; tests pass a temp directory.
         */
        public function __construct(string $dist_dir = '')
        {
        }
        /**
         * The name of the integration.
         *
         * @return string
         */
        public function get_name(): string
        {
        }
        /**
         * When called invokes any initialization/setup for the integratidon.
         */
        public function initialize()
        {
        }
        /**
         * Returns an array of script handles to enqueue in the frontend context.
         *
         * @return string[]
         */
        public function get_script_handles(): array
        {
        }
        /**
         * Returns an array of script handles to enqueue in the editor context.
         *
         * @return string[]
         */
        public function get_editor_script_handles(): array
        {
        }
        /**
         * An array of key, value pairs of data made available to the block on the client side.
         *
         * @return array
         */
        public function get_script_data(): array
        {
        }
        /**
         * Registers the scripts and styles for the integration.
         */
        public function register_scripts()
        {
        }
        /**
         * Get the filesystem path of a script's asset file.
         *
         * @param string $handle Script handle.
         *
         * @return string
         */
        private function get_script_asset_path(string $handle): string
        {
        }
        /**
         * Register a script for the integration.
         *
         * @param string $handle Script handle.
         */
        protected function register_script(string $handle)
        {
        }
    }
}
namespace Automattic\WCServices\StoreApi {
    /**
     * Interface StoreApiExtensionInterface
     */
    abstract class AbstractStoreApiExtension
    {
        /**
         * Stores the Store API Extend Schema instance.
         *
         * @var \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema
         */
        protected static \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema $extend_schema;
        /**
         * Stores the possible endpoints to extend.
         *
         * @var array
         */
        protected static array $endpoints = array('cart-item' => \Automattic\WooCommerce\StoreApi\Schemas\V1\CartItemSchema::IDENTIFIER, 'cart' => \Automattic\WooCommerce\StoreApi\Schemas\V1\CartSchema::IDENTIFIER, 'checkout' => \Automattic\WooCommerce\StoreApi\Schemas\V1\CheckoutSchema::IDENTIFIER, 'product' => \Automattic\WooCommerce\StoreApi\Schemas\V1\ProductSchema::IDENTIFIER);
        /**
         * Stores the possible schema types.
         *
         * @var array
         */
        protected static array $schema_types = array('array_a' => 'ARRAY_A', 'array_n' => 'ARRAY_N');
        /**
         * AbstractStoreApiExtension constructor.
         *
         * @param \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema $extend_schema The ExtendSchema instance.
         */
        public function __construct(\Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema $extend_schema)
        {
        }
        /**
         * Get the namespace for the extension.
         */
        public function get_namespace(): string
        {
        }
        /**
         * Get the endpoint to extend.
         *
         * Should return one of the keys from the $endpoints array.
         *
         * @return string
         */
        abstract public function get_endpoint(): string;
        /**
         * The data callback method.
         *
         * This is where you can define the data this endpoint should return.
         *
         * @return array
         */
        abstract public function data_callback(): array;
        /**
         * The schema callback method.
         *
         * This is where you can define the schema for the endpoint.
         *
         * @return array
         */
        abstract public function schema_callback(): array;
        /**
         * The update callback method.
         *
         * This is where you can listen for updates to the endpoint and handle accordingly.
         *
         * @param array $data Data to update.
         *
         * @return void
         */
        abstract public function update_callback(array $data): void;
        /**
         * Get the schema type to extend the endpoint with.
         *
         * Should return one of the keys from the $schema_types array.
         *
         * @return string
         */
        abstract public function get_schema_type(): string;
    }
}
namespace Automattic\WCServices\StoreApi\Extensions {
    /**
     * Class StoreNoticesExtension
     */
    class StoreNoticesExtension extends \Automattic\WCServices\StoreApi\AbstractStoreApiExtension
    {
        /**
         * Get the endpoint to extend.
         *
         * Should return one of the keys from the $endpoints array.
         *
         * @return string
         */
        public function get_endpoint(): string
        {
        }
        /**
         * The data callback method.
         *
         * This is where you can define the data this endpoint should return.
         *
         * @return array
         */
        public function data_callback(): array
        {
        }
        /**
         * The schema callback method.
         *
         * This is where you can define the schema for the endpoint.
         *
         * @return array
         */
        public function schema_callback(): array
        {
        }
        /**
         * Get the schema type to extend the endpoint with.
         *
         * Should return one of the keys from the $schema_types array.
         *
         * @return string
         */
        public function get_schema_type(): string
        {
        }
        /**
         * The update callback method.
         *
         * This is where you can listen for updates to the endpoint and handle accordingly.
         *
         * @param array $data Data to update.
         *
         * @return void
         */
        public function update_callback(array $data): void
        {
        }
    }
}
namespace Automattic\WCServices\StoreApi {
    /**
     * StoreApiExtendSchema class.
     */
    class StoreApiExtendSchema
    {
        /**
         * Stores Store API ExtendSchema instance.
         *
         * Null when the instance has not been resolved, or when resolution failed.
         *
         * @var \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema|null
         */
        private static ?\Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema $instance = null;
        /**
         * Whether resolving the ExtendSchema instance has been attempted.
         *
         * Guards against re-running container resolution (and re-logging) more than
         * once within a single request when resolution fails. Note this cannot span
         * requests: PHP statics reset on every page load, so a broken install still
         * logs once per request.
         *
         * @var bool
         */
        private static bool $attempted = false;
        /**
         * Plugin Identifier
         *
         * @var string
         */
        const IDENTIFIER = 'woocommerce-services';
        /**
         * ExtendSchemaService constructor.
         *
         * Protected rather than private so tests can subclass and override
         * resolve_extend_schema() to exercise the resolution-failure path.
         */
        protected function __construct()
        {
        }
        /**
         * Resolve the ExtendSchema instance from the Store API container.
         *
         * Extracted as a seam so a broken container can be simulated in tests (subclass
         * and override to throw) without needing a genuinely partial WooCommerce install.
         *
         * @return \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema
         */
        protected static function resolve_extend_schema(): \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema
        {
        }
        /**
         * Returns the ExtendSchema instance, or null when it cannot be resolved.
         *
         * Callers MUST check for null before use: on a partial or broken WooCommerce
         * install the container can fail to resolve ExtendSchema even when the
         * top-level StoreApi class exists.
         */
        public static function instance(): ?\Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema
        {
        }
    }
    /**
     * Store API Extension Controller.
     */
    class StoreApiExtensionController
    {
        /**
         * Stores the Store API Extend Schema instance.
         *
         * @var \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema
         */
        private static \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema $extend_schema;
        /**
         * Stores the registered extensions.
         *
         * @var array
         */
        private array $registered_extensions = array();
        /**
         * StoreApiExntensionController constructor.
         *
         * @param \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema $extend_schema The StoreApiExtendSchema instance.
         */
        public function __construct(\Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema $extend_schema)
        {
        }
        /**
         * Registers an extension.
         *
         * @param AbstractStoreApiExtension $extension The extension to register.
         */
        public function register_extension(\Automattic\WCServices\StoreApi\AbstractStoreApiExtension $extension)
        {
        }
        /**
         * Returns the registered extensions.
         *
         * @return array
         */
        public function get_registered_extensions(): array
        {
        }
        /**
         * Registers the data into each endpoint.
         */
        public function extend_store()
        {
        }
        /**
         * Registers the endpoint data for an extension.
         *
         * @param AbstractStoreApiExtension $extension The extension to register.
         */
        public function register_endpoint_data(\Automattic\WCServices\StoreApi\AbstractStoreApiExtension $extension)
        {
        }
        /**
         * Registers the update callback for an extension.
         *
         * @param AbstractStoreApiExtension $extension The extension to register.
         */
        public function register_update_callback(\Automattic\WCServices\StoreApi\AbstractStoreApiExtension $extension)
        {
        }
    }
}
namespace Automattic\WCServices\StoreNotices {
    /**
     * Class StoreNotice
     */
    class StoreNotice
    {
        /**
         * The notice message.
         *
         * @var string
         */
        private string $message;
        /**
         * The notice type.
         *
         * @var string
         */
        private string $type;
        /**
         * The notice data.
         *
         * @var array|null
         */
        private ?array $data;
        /**
         * StoreNotice constructor.
         *
         * @param string     $message The notice message.
         * @param string     $type    The notice type.
         * @param array|null $data    The notice data.
         */
        public function __construct(string $message, string $type, array $data = null)
        {
        }
        /**
         * Get the notice message.
         *
         * @return string
         */
        public function get_message(): string
        {
        }
        /**
         * Set the notice message.
         *
         * @param string $message The notice message.
         */
        public function set_message(string $message)
        {
        }
        /**
         * Get the notice type.
         *
         * @return string
         */
        public function get_type(): string
        {
        }
        /**
         * Set the notice type.
         *
         * @param string $type The notice type.
         */
        public function set_type(string $type)
        {
        }
        /**
         * Get the notice data.
         *
         * @return array|null
         */
        public function get_data(): ?array
        {
        }
        /**
         * Set the notice data.
         *
         * @param array|null $data The notice data.
         */
        public function set_data(?array $data)
        {
        }
        /**
         * To array.
         *
         * @return array
         */
        public function to_array(): array
        {
        }
    }
    /**
     * Class StoreNoticeTypes
     */
    class StoreNoticeTypes
    {
        /**
         * The notice type for a success.
         */
        const SUCCESS = 'success';
        /**
         * The notice type for an error.
         */
        const ERROR = 'error';
        /**
         * The notice type for an info notice.
         */
        const INFO = 'info';
        /**
         * The notice type for a warning.
         */
        const WARNING = 'warning';
    }
    /**
     * Class StoreNoticesController
     */
    class StoreNoticesController
    {
        /**
         * Selector of the classic checkout notices container, replaced by the update_order_review fragment.
         *
         * @var string
         */
        const CLASSIC_CHECKOUT_NOTICES_SELECTOR = 'div.wcservices-checkout-notices';
        /**
         * Notifier instance.
         *
         * @var StoreNoticesNotifier
         */
        private \Automattic\WCServices\StoreNotices\StoreNoticesNotifier $notifier;
        /**
         * StoreNoticesController constructor.
         *
         * @param StoreNoticesNotifier $notifier The WC_Connect_Logger instance.
         */
        public function __construct(\Automattic\WCServices\StoreNotices\StoreNoticesNotifier $notifier)
        {
        }
        /**
         * Maybe display address validation notices.
         */
        public function maybe_display_notices()
        {
        }
        /**
         * Print the classic checkout container that the update_order_review fragment fills with the notices.
         */
        public function print_classic_checkout_notices_container()
        {
        }
        /**
         * Send the notices to the classic checkout as an update_order_review fragment.
         *
         * The container is replaced even when there are no notices, so a corrected address clears the message.
         *
         * @param array $fragments Checkout fragments.
         *
         * @return array
         */
        public function add_update_order_review_fragment($fragments)
        {
        }
        /**
         * Render the notices with the WooCommerce notice templates.
         *
         * @return string
         */
        private function get_notices_html(): string
        {
        }
        /**
         * Check if the page contains the classic cart.
         *
         * @return bool
         */
        private static function is_classic_cart(): bool
        {
        }
        /**
         * Check if the page contains the classic checkout.
         *
         * @return bool
         */
        private static function is_classic_checkout(): bool
        {
        }
        /**
         * If there are error notices, we need to block the block checkout to prevent proceeding with checkout.
         *
         * @param \WP_Error $cart_errors List of errors in the cart.
         * @param \WC_Cart  $cart Cart object.
         * @return \WP_Error
         */
        public function add_store_api_cart_errors($cart_errors, $cart)
        {
        }
    }
    /**
     * Notifier class.
     */
    class StoreNoticesNotifier
    {
        /**
         * WC Session variable key
         *
         * @var string
         */
        const WC_SESSION_KEY = 'wcservices_store_notices';
        /**
         * Valid notice types.
         *
         * @var array
         */
        private static array $valid_notice_types = array(\Automattic\WCServices\StoreNotices\StoreNoticeTypes::ERROR, \Automattic\WCServices\StoreNotices\StoreNoticeTypes::SUCCESS, \Automattic\WCServices\StoreNotices\StoreNoticeTypes::INFO);
        /**
         * Is debug enabled.
         *
         * @var bool
         */
        private bool $is_debug_enabled;
        /**
         * Constructor.
         *
         * @param bool $is_debug_enabled Is debug enabled.
         */
        public function __construct(bool $is_debug_enabled)
        {
        }
        /**
         * Add a debug notice.
         * Debug notices are only displayed if debug is enabled and the user has the manage_options capability.
         *
         * @param string $message Message to display.
         * @param string $type    Type of notice - either error, success or notice.
         * @param array  $data    Additional data to pass.
         * @param string $group   Optional. Group to categorize notices.
         */
        public function debug(string $message, string $type = 'notice', array $data = array(), string $group = ''): void
        {
        }
        /**
         * Check if debug is enabled.
         *
         * @return bool
         */
        public function is_debug_enabled(): bool
        {
        }
        /**
         * Sanitize notice type.
         *
         * If an invalid notice type is passed, it will default to 'notice'.
         *
         * @param string $type Type of notice - either error, success or notice.
         *
         * @return mixed|string
         */
        public function sanitize_type(string $type)
        {
        }
        /**
         * Add notice if not already added.
         *
         * If an invalid notice type is passed, it will default to 'notice'.
         *
         * @param string $message Message to display.
         * @param string $type    Type of notice - either error, success or notice.
         * @param array  $data    Additional data to pass.
         * @param string $group   Optional. Group to categorize notices.
         *
         * @return void
         */
        public function maybe_add_notice(string $message, string $type = 'notice', array $data = array(), string $group = ''): void
        {
        }
        /**
         * Check if a notice has already been added.
         *
         * @param string $message The text to display in the notice.
         * @param string $type    Optional. The name of the notice type - either error, success or notice.
         * @param array  $data    Optional. Additional data to pass.
         * @param string $group   Optional. Group to categorize notices.
         *
         * @return bool
         */
        public function has_notice(string $message, string $type = 'notice', array $data = array(), string $group = ''): bool
        {
        }
        /**
         * Format a notice.
         *
         * @param string $message Message to display.
         * @param array  $data    Additional data to pass.
         * @param string $group   Group to categorize notices.
         *
         * @return array
         */
        private function format_notice(string $message, array $data, string $group): array
        {
        }
        /**
         * Add a notice.
         *
         * @param string $message Message to display.
         * @param string $type    Type of notice - either error, success or notice.
         * @param array  $data    Additional data to pass.
         * @param string $group   Optional. Group to categorize notices.
         */
        private function add_notice(string $message, string $type, array $data = array(), string $group = ''): void
        {
        }
        /**
         * Check if WC Session exists.
         *
         * @return bool
         */
        public static function wc_session_exists(): bool
        {
        }
        /**
         * Add an info notice.
         *
         * @param string $message Message to display.
         * @param array  $data    Additional data to pass.
         * @param string $group   Optional. Group to categorize notices.
         */
        public function info(string $message, array $data = array(), string $group = '')
        {
        }
        /**
         * Add an error notice.
         *
         * @param string $message Message to display.
         * @param array  $data    Additional data to pass.
         * @param string $group   Optional. Group to categorize notices.
         */
        public function error(string $message, array $data = array(), string $group = '')
        {
        }
        /**
         * Add a success notice.
         *
         * @param string $message Message to display.
         * @param array  $data    Additional data to pass.
         * @param string $group   Optional. Group to categorize notices.
         */
        public function success(string $message, array $data = array(), string $group = '')
        {
        }
        /**
         * Print all notices.
         */
        public function print_notices(): void
        {
        }
        /**
         * Get all notices.
         *
         * @return array
         */
        public static function get_notices(): array
        {
        }
        /**
         * Clear all notices.
         *
         * @param string $group Optional. Group of notices to clear.
         */
        public static function clear_notices(string $group = ''): void
        {
        }
        /**
         * Maybe get formatted message.
         *
         * @param string $message Message to display.
         * @param string $data    Additional data to pass.
         *
         * @return string
         */
        public function maybe_get_formatted_message(string $message, string $data = ''): string
        {
        }
    }
}
namespace Automattic\WCServices\Tax {
    /**
     * Address value object for the TaxJar integration. Immutable.
     */
    final class Address
    {
        /**
         * Two-letter ISO country code, uppercase. Empty string if unknown.
         *
         * @var string
         */
        private $country = '';
        /**
         * State / province code, uppercase. Empty string if unknown.
         *
         * @var string
         */
        private $state = '';
        /**
         * Postal / ZIP code. May be empty for VAT countries.
         *
         * @var string
         */
        private $postcode = '';
        /**
         * City name with semicolons stripped and whitespace collapsed.
         *
         * @var string
         */
        private $city = '';
        /**
         * Street address.
         *
         * @var string
         */
        private $street = '';
        /**
         * Optional identifier (only used by nexus addresses).
         *
         * @var string|null
         */
        private $id = null;
        /**
         * Separator joining the components of `jurisdiction_key()`.
         *
         * @var string
         */
        private const KEY_SEPARATOR = '|';
        /**
         * Validation schema used by `validate()`. Mirrors the rules previously inlined
         * in `WC_Connect_TaxJar_Integration::is_nexus_address_valid()`.
         *
         * @var array
         */
        private const VALIDATION_SCHEMA = array('id' => array('type' => 'string', 'max_length' => 255), 'country' => array('type' => 'string', 'pattern' => '/^[A-Z]{2}$/', 'max_length' => 2), 'postcode' => array('type' => 'string', 'max_length' => 20), 'state' => array('type' => 'string', 'pattern' => '/^[A-Z0-9\-]{1,100}$/', 'max_length' => 100), 'city' => array('type' => 'string', 'max_length' => 100), 'street' => array('type' => 'string', 'max_length' => 255));
        /**
         * Private constructor — use the named static factories below.
         *
         * @param string      $country  Country code, uppercased on construction.
         * @param string      $state    State / province code, uppercased on construction.
         * @param string      $postcode Postal code; only the first comma-separated segment is kept.
         * @param string      $city     City name; semicolons stripped and whitespace collapsed.
         * @param string      $street   Street address line, trimmed.
         * @param string|null $id       Optional nexus-address identifier.
         */
        private function __construct(string $country = '', string $state = '', string $postcode = '', string $city = '', string $street = '', ?string $id = null)
        {
        }
        /* ──── Named constructors ──── */
        /**
         * Empty address. Useful for early-return paths (e.g. when `WC()->customer` is null).
         *
         * @return self
         */
        public static function empty(): self
        {
        }
        /**
         * Build from WC's positional 5-tuple `[country, state, postcode, city, street]`.
         *
         * Matches the contract of the `woocommerce_customer_taxable_address` filter.
         *
         * @param array $tuple Indexed 5-element array. Missing positions become empty strings.
         * @return self
         */
        public static function from_taxable_tuple(array $tuple): self
        {
        }
        /**
         * Build from an associative `to_*` (or `from_*`) shape — e.g. `calculate_tax()` options.
         *
         * @param array  $options Source array. Missing keys default to empty.
         * @param string $prefix  Either 'to_' (default) or 'from_'.
         * @return self
         */
        public static function from_options(array $options, string $prefix = 'to_'): self
        {
        }
        /**
         * Build from the unprefixed nexus shape (`country, zip, state, city, street`).
         *
         * Note: `zip` (not `postcode`) — matches both the TaxJar nexus_addresses[] payload
         * and the `woocommerce_taxjar_nexus_address` filter contract.
         *
         * @param array $nexus Nexus address array, optionally carrying an `id`.
         * @return self
         */
        public static function from_nexus(array $nexus): self
        {
        }
        /**
         * Build from the store-settings shape `{street, city, state, country, postcode}`.
         *
         * Matches the array returned by `WC_Connect_TaxJar_Integration::get_store_settings()`.
         *
         * @param array $settings Store settings array.
         * @return self
         */
        public static function from_store_settings(array $settings): self
        {
        }
        /**
         * Build from a WooCommerce customer's billing address.
         *
         * @param \WC_Customer $customer Live customer object — typically `WC()->customer`.
         * @return self
         */
        public static function from_customer_billing(\WC_Customer $customer): self
        {
        }
        /**
         * Build from a WooCommerce customer's shipping address.
         *
         * @param \WC_Customer $customer Live customer object — typically `WC()->customer`.
         * @return self
         */
        public static function from_customer_shipping(\WC_Customer $customer): self
        {
        }
        /**
         * Build from an order's saved billing or shipping address.
         *
         * @param \WC_Order $order Order to read.
         * @param string   $type  'billing' or 'shipping'. Anything else reads billing.
         * @return self
         */
        public static function from_order(\WC_Order $order, string $type): self
        {
        }
        /**
         * Build from an admin-order `$_POST` payload.
         *
         * Unslashes the superglobal once, then applies `wc_clean()` to each field. Caller
         * must have already verified the nonce / capability — this method does not check
         * authorization.
         *
         * The unslashing is load-bearing, not ceremony. WordPress slashes every superglobal
         * on load and `wc_clean()` sanitizes without unslashing, so an apostrophe in an admin
         * order address would otherwise reach TaxJar — and the `wp_woocommerce_tax_rates`
         * city column — as the literal `O\'Brien`, which can never match the unslashed value
         * the cart path writes for the same address.
         *
         * It happens exactly once, and only on the superglobal. `wp_unslash()` is
         * `stripslashes_deep()`, which is not idempotent: a second pass over an already
         * unslashed value eats real backslashes (`A\B` becomes `AB`). The `$post` override
         * is a test seam that is never slashed, so it must not be unslashed either.
         *
         * @param array|null $post Override source for testing. Defaults to `$_POST`.
         * @return self
         */
        public static function from_post_request(?array $post = null): self
        {
        }
        /**
         * Build from a TaxJar response's `jurisdictions` object.
         *
         * Partial: only `country`, `state`, `city` are present in the response —
         * postcode and street default to empty.
         *
         * @param object|array|null $jurisdictions A `$response_body->tax->jurisdictions` snippet.
         * @return self
         */
        public static function from_jurisdictions($jurisdictions): self
        {
        }
        /* ──── Field accessors — normalised on construction, cheap reads ──── */
        /**
         * Two-letter ISO country code, uppercase. Empty if unknown.
         *
         * @return string
         */
        public function country(): string
        {
        }
        /**
         * State / province code, uppercase. Empty if unknown.
         *
         * @return string
         */
        public function state(): string
        {
        }
        /**
         * State in the exact form WooCommerce core stores it in `tax_rate_state`.
         *
         * This is not a normalisation policy of ours — it is a mirror of core's.
         * `WC_Tax::prepare_tax_rate()` singles this one column out and runs it through
         * `sanitize_key()` before `format_tax_rate_state()` uppercases it, so the value
         * that reaches the column has been lower-cased and stripped of everything
         * outside `[a-z0-9_-]`. `WC_Tax::get_matched_tax_rates()` then compares against
         * it with a plain `tax_rate_state IN ( %s, '' )` and no normalisation of its own.
         *
         * A lookup that asks for anything else therefore cannot find the row it just
         * wrote, and `create_or_update_tax_rate()` responds by inserting another one —
         * once per calculation, forever. Stripping spaces (which is all this method used
         * to do) covers `'N Y'` and nothing else: `'N.Y.'`, and any state carrying
         * non-ASCII, still diverge.
         *
         * One boundary to that story: a state `sanitize_key()` empties *outright* (`'ЛЕН'`,
         * `'东京'`) was never the duplicating shape, because the blank it stores satisfies
         * the `''` arm of that `IN` clause whatever the lookup asked for. The rows that
         * could not be found again are the ones that collapse *partially*, to a shorter
         * non-empty code — `'ÎF'` stored as `'F'`.
         *
         * Because core applies the same function on the way in, mirroring it here cannot
         * lose information the stored value still has.
         *
         * @return string
         */
        public function state_compact(): string
        {
        }
        /**
         * Postal / ZIP code (first segment of any comma-list).
         *
         * Preserved as entered apart from that split and a trim — in particular the
         * `+4` suffix of a US ZIP is **not** stripped. See `jurisdiction_key()`.
         *
         * @return string
         */
        public function postcode(): string
        {
        }
        /**
         * City name with semicolons stripped and whitespace collapsed.
         *
         * @return string
         */
        public function city(): string
        {
        }
        /**
         * Street address line.
         *
         * @return string
         */
        public function street(): string
        {
        }
        /**
         * Optional identifier — only set for nexus addresses that carry one.
         *
         * @return string|null
         */
        public function id(): ?string
        {
        }
        /**
         * True if all five core fields are empty. Mirrors the early-return path
         * `get_taxable_address()` takes when `WC()->customer` is null.
         *
         * @return bool
         */
        public function is_empty(): bool
        {
        }
        /* ──── Jurisdiction identity ──── */
        /**
         * Stable key for the tax jurisdiction this address resolves to at TaxJar.
         *
         * Two addresses sharing a key are answered by TaxJar with the same
         * `jurisdictions` object, so a jurisdiction resolved for one may be reused for
         * the other. This is the single place the key is derived: it must be used for
         * both the write and the read side of any jurisdiction cache, because deriving
         * it differently at each end is precisely what made an earlier attempt at
         * jurisdiction-keyed rate rows (PR #2906) miss on every lookup.
         *
         * **The field set is measured, not assumed.** It was established against the
         * live TaxJar API in July 2026, over roughly 35 calls across three ZIP codes;
         * an earlier `country + state + postcode` hypothesis was falsified by that run:
         *
         * - **City is load-bearing.** ZIP 81323 CO with city `Dolores` resolves to
         *   `US|CO|MONTEZUMA|DOLORES`; with the city absent or misspelled it resolves to
         *   `US|CO|DOLORES|RICO` — a different, real county. Excluding the city would
         *   collapse two distinct jurisdictions onto one key.
         * - **The postcode must be keyed exactly as entered, `+4` included.**
         *   `81323-2100` resolves to the county-only `US|CO|MONTEZUMA|` even when an
         *   in-town city and street are supplied. Truncating to five digits would merge
         *   genuinely different jurisdictions.
         * - **Street is excluded.** Across every pairing tried it never moved
         *   `jurisdictions` — not even as a tiebreaker when the city was absent.
         *   Including it would fragment the key for no accuracy gain.
         * - **Store nexus is excluded.** Nexus was measured to leave `jurisdictions`
         *   unchanged, so a jurisdiction resolved under one store address stays valid
         *   after the store moves.
         *
         * Note the scope of that last point: nexus does not change the *jurisdiction*,
         * but it does change the *rate breakdown* within it. A jurisdiction is therefore
         * a sufficient identity for a stored rate row **only while the store nexus is
         * fixed** — a store-address change invalidates stored rates even though every
         * jurisdiction key stays the same.
         *
         * Components are upper-cased so that differences of letter case, which TaxJar
         * ignores, do not fragment the key. The separator is stripped from each
         * component first so a value containing it cannot forge a different key.
         *
         * The case folding is `wc_strtoupper()`, not `strtoupper()`, and the difference
         * is load-bearing. `strtoupper()` is byte-wise ASCII: it leaves every non-ASCII
         * byte alone, so `Zürich` folds to `ZüRICH` while `ZÜRICH` folds to itself —
         * two keys for one jurisdiction, which is precisely the fragmentation this
         * method exists to prevent. `normalize_city()` preserves multibyte input, so a
         * non-ASCII city reaches here intact from any international checkout.
         *
         * Note this deliberately diverges from the city sent to `to_find_rates_args()`,
         * which must stay on `strtoupper()`. That value's contract is byte-parity with
         * WooCommerce core, which upper-cases with plain `strtoupper()` on both the write
         * (`WC_Tax::format_tax_rate_city()`) and the read (the `location_code`
         * comparison inside `WC_Tax::find_rates()`). Folding wider than core there would
         * store `ZÜRICH` while core searched for `ZüRICH` — manufacturing the unbounded
         * rate-row growth that normalisation exists to close. Same operation, opposite
         * correct answers, because this key is ours and that one is core's.
         *
         * `wc_strtoupper()` falls back to `strtoupper()` when ext-mbstring is absent, so
         * this is no worse than the previous behavior on a minimal PHP build.
         *
         * @return string Key of the form `COUNTRY|STATE|POSTCODE|CITY`.
         */
        public function jurisdiction_key(): string
        {
        }
        /* ──── Validation ──── */
        /**
         * Validate fields against the address schema.
         *
         * Returns a `WP_Error`. Use `->has_errors()` to branch:
         *
         *   $errors = $address->validate( array( 'country', 'state' ) );
         *   if ( $errors->has_errors() ) { ... }
         *
         * @param string[] $required Field names that must be non-empty for the address
         *                           to be considered valid. Defaults to country + state
         *                           (the historic nexus-validity contract).
         * @return \WP_Error
         */
        public function validate(array $required = array('country', 'state')): \WP_Error
        {
        }
        /* ──── Output methods — one per consumer shape ──── */
        /**
         * WC core's positional 5-tuple. Feed this into the
         * `woocommerce_customer_taxable_address` filter to preserve the existing
         * external-plugin contract.
         *
         * @return array{0: string, 1: string, 2: string, 3: string, 4: string}
         */
        public function to_taxable_tuple(): array
        {
        }
        /**
         * Prefixed shape used inside the TaxJar API request body — `to_country`,
         * `to_state`, `to_zip`, `to_city`, `to_street` (or `from_*`).
         *
         * Note: the wire-level field is `zip`, not `postcode`.
         *
         * @param string $prefix Either 'to_' (default) or 'from_'.
         * @return array<string, string>
         */
        public function to_taxjar_body(string $prefix = 'to_'): array
        {
        }
        /**
         * Unprefixed nexus-address shape used by TaxJar's `nexus_addresses[]` payload
         * and the `woocommerce_taxjar_nexus_address` filter.
         *
         * @return array{country: string, zip: string, state: string, city: string, street: string}
         */
        public function to_nexus_array(): array
        {
        }
        /**
         * Args for `WC_Tax::find_rates()` — the read end of the tax-rate-table round trip.
         *
         * Every field is in the form WC core stores it, so this and
         * `to_rate_table_locations()` cannot disagree: a row written from one address is
         * found by a lookup built from the same address.
         *
         * @param string $tax_class Tax class slug to look up.
         * @return array{country: string, state: string, postcode: string, city: string, tax_class: string}
         */
        public function to_find_rates_args(string $tax_class = ''): array
        {
        }
        /**
         * Location codes for the write end: the `postcode` and `city` rows that
         * `WC_Tax::_update_tax_rate_postcodes()` / `_update_tax_rate_cities()` persist
         * alongside a rate.
         *
         * Paired with `to_find_rates_args()` on purpose. Deriving the two independently is
         * what let `create_or_update_tax_rate()` look up a value it had never written and
         * insert a fresh row for the same address on every calculation.
         *
         * @return array{postcode: string, city: string}
         */
        public function to_rate_table_locations(): array
        {
        }
        /**
         * Postcode in the form WC core matches rate rows against.
         *
         * `WC_Tax::find_rates()` normalizes its argument with
         * `wc_normalize_postcode( wc_clean( … ) )`, while
         * `_update_tax_rate_postcodes()` stores what it is handed verbatim. Applying the
         * same normalisation to both ends is what closes that gap; it is idempotent, so
         * passing an already-normalised value into `find_rates()` changes nothing.
         *
         * @return string
         */
        private function postcode_as_stored(): string
        {
        }
        /**
         * City in the form WC core stores in the `city` location row.
         *
         * Core upper-cases and trims on both ends (`format_tax_rate_city()` on the write,
         * `strtoupper()` inside the lookup SQL) but sanitizes on neither. The plugin used
         * to apply `wc_clean()` on the write only, so a city carrying anything
         * `sanitize_text_field()` strips was stored in one form and searched for in
         * another — a fresh rate row per calculation.
         *
         * @return string
         */
        private function city_as_stored(): string
        {
        }
        /**
         * Back-compat shape used by `get_address()` and `get_backend_address()` return
         * values: `to_country`, `to_state`, `to_zip`, `to_city`, `to_street` — but with
         * empty-string fields converted to `false`, the value the legacy
         * "isset && !empty" extraction produced for a missing field. Deliberately
         * narrower than `! empty()`: a literal `'0'` is preserved, where the legacy
         * check collapsed it to `false`.
         *
         * @param string $prefix Either 'to_' (default) or 'from_'.
         * @return array<string, string|false>
         */
        public function to_legacy_options(string $prefix = 'to_'): array
        {
        }
        /* ──── Normalisation helpers ──── */
        /**
         * Strip semicolons and collapse whitespace runs in a city value.
         *
         * `WC_Tax::_update_tax_rate_cities()` treats `;` as a multi-city separator
         * (it `explode(';', ...)`s the input), but `WC_Tax::find_rates()` queries the
         * city column with a single `location_code = '<CITY>'` literal — so a checkout
         * city containing `;` (e.g. typo'd `Casse;Berry`) gets stored as two separate
         * location rows (`CASSE`, `BERRY`) yet looked up as the joined string
         * `CASSE;BERRY`. That asymmetry makes `find_rates()` miss on every subsequent
         * calculation, which makes `create_or_update_tax_rate()` insert a fresh row each
         * checkout — unbounded growth of `wp_woocommerce_tax_rates`.
         *
         * This is the canonical implementation. `WC_Connect_TaxJar_Integration::normalize_city()`
         * is a deprecated delegate to it.
         *
         * @param string $city Raw city value, possibly user-entered.
         * @return string Normalized city, safe for `_update_tax_rate_cities` and `find_rates`.
         */
        public static function normalize_city(string $city): string
        {
        }
        /**
         * Uppercase + trim. Returns empty string for empty input.
         *
         * @param string $value Raw value.
         * @return string
         */
        private static function upper(string $value): string
        {
        }
        /**
         * Take only the first segment of a comma-list postcode and trim it.
         *
         * Some carts (notably WC's `,`-joined zone matching) deliver postcodes as
         * `"33033,33034"`; TaxJar wants a single value. A `+4` suffix is hyphenated,
         * not comma-separated, so it survives this split intact — which
         * `jurisdiction_key()` depends on.
         *
         * @param string $postcode Raw postcode value.
         * @return string
         */
        private static function first_postcode_segment(string $postcode): string
        {
        }
    }
    /**
     * Admin notice for the store address check.
     */
    final class StoreAddressNotice
    {
        /**
         * Admin-post action that applies the suggested state and ZIP.
         */
        const APPLY_ACTION = 'wc_connect_apply_store_address';
        /**
         * Admin-post action that dismisses the notice for the current address.
         */
        const DISMISS_ACTION = 'wc_connect_dismiss_store_address';
        /**
         * Verifier holding the stored result.
         *
         * @var StoreAddressVerifier
         */
        private $verifier;
        /**
         * Constructor.
         *
         * @param StoreAddressVerifier $verifier Verifier.
         */
        public function __construct(\Automattic\WCServices\Tax\StoreAddressVerifier $verifier)
        {
        }
        /**
         * Register hooks.
         */
        public function init()
        {
        }
        /**
         * Print the notice, if one is due on this screen.
         */
        public function render()
        {
        }
        /**
         * Print the notice for a suggested state and ZIP.
         *
         * A different state is an error: orders from the store's real state are then taxed as
         * out-of-state, which usually means no tax at all.
         *
         * @param array $result Stored result.
         */
        private function render_suggestion(array $result)
        {
        }
        /**
         * Apply the suggested state and ZIP, then return to the page the merchant came from.
         */
        public function handle_apply()
        {
        }
        /**
         * Dismiss the notice, then return to the page the merchant came from.
         */
        public function handle_dismiss()
        {
        }
        /**
         * Write the suggested state and ZIP to the store settings.
         *
         * Only those two change: they are what tax depends on, and the rest of the store address
         * stays as the merchant wrote it. The nonce is checked by the caller. This checks everything else, and does nothing
         * unless all of it holds: the user may manage the store, the suggestion is for the
         * address that is saved now, and the saved settings are what tax is calculated from.
         *
         * @return bool True when the address was updated.
         */
        public function apply_suggestion()
        {
        }
        /**
         * Is the saved store address the one tax is calculated from?
         *
         * A `taxjar_store_settings` filter can replace it. Then writing the suggestion to the
         * settings would change nothing, so the notice doesn't offer it.
         *
         * @return bool
         */
        private function can_apply()
        {
        }
        /**
         * Does the result suggest a different state from the store's?
         *
         * @param array $result Stored result.
         * @return bool
         */
        private function is_state_change(array $result)
        {
        }
        /**
         * Can the result mean orders from the store's own state get no tax from TaxJar?
         *
         * A wrong state makes them out-of-state orders, and a missing or invalid ZIP stops the
         * request. Either way they are charged only rates saved by earlier lookups, or none.
         *
         * @param array $result Stored result.
         * @return bool
         */
        private function can_stop_in_state_tax(array $result)
        {
        }
        /**
         * Is the current admin screen the WordPress Dashboard?
         *
         * @return bool
         */
        private function is_dashboard()
        {
        }
        /**
         * Is the current admin screen a WooCommerce one?
         *
         * @return bool
         */
        private function is_woocommerce_screen()
        {
        }
        /**
         * Nonced admin-post URL for an action.
         *
         * @param string $action Action name.
         * @return string
         */
        private function action_url($action)
        {
        }
        /**
         * Print a notice.
         *
         * @param string $type        notice-{type}: error or warning.
         * @param string $message     Escaped message HTML.
         * @param string $actions     Escaped HTML shown under the message.
         * @param bool   $dismissible Whether to show a dismiss link.
         */
        private function print_notice($type, $message, $actions, $dismissible)
        {
        }
        /**
         * Return to the referring admin page, or the General settings.
         */
        private function redirect_back()
        {
        }
    }
    /**
     * Store address verification against TaxJar.
     */
    final class StoreAddressVerifier
    {
        /**
         * Option holding the latest result. Site-scoped, like the rest of the plugin's settings.
         */
        const OPTION_NAME = 'wc_connect_store_address_verification';
        /**
         * WP-Cron hook for the background check.
         */
        const CRON_HOOK = 'wc_connect_verify_store_address';
        /**
         * Proxy path of TaxJar's address validation endpoint.
         */
        const VALIDATE_PATH = 'taxjar/v2/addresses/validate';
        /**
         * Time limit, in seconds, for the check made while the merchant waits on the settings screen.
         */
        const SAVE_TIMEOUT = 5;
        /**
         * How long to wait before retrying after a failed request.
         */
        const RETRY_AFTER = HOUR_IN_SECONDS;
        const STATUS_VERIFIED = 'verified';
        const STATUS_SUGGESTION = 'suggestion';
        const STATUS_AMBIGUOUS = 'ambiguous';
        const STATUS_NOT_FOUND = 'not_found';
        const STATUS_ZIP_MISSING = 'zip_missing';
        const STATUS_ZIP_INVALID = 'zip_invalid';
        const STATUS_SKIPPED = 'skipped';
        const STATUS_ERROR = 'error';
        /**
         * Client used to reach TaxJar through the Connect server.
         *
         * @var \WC_Connect_API_Client
         */
        private $api_client;
        /**
         * Supplies the store address exactly as the tax calculation sends it, and the log.
         *
         * @var \WC_Connect_TaxJar_Integration
         */
        private $taxjar;
        /**
         * Constructor.
         *
         * @param \WC_Connect_API_Client         $api_client API client.
         * @param \WC_Connect_TaxJar_Integration $taxjar     TaxJar integration.
         */
        public function __construct(\WC_Connect_API_Client $api_client, \WC_Connect_TaxJar_Integration $taxjar)
        {
        }
        /**
         * Register hooks.
         */
        public function init()
        {
        }
        /**
         * The store address TaxJar receives, normalised.
         *
         * Read through the integration so a `taxjar_store_settings` filter is honoured: that
         * filtered address is the one tax is calculated from.
         *
         * @return Address
         */
        public function get_store_address()
        {
        }
        /**
         * Fingerprint of an address. A new fingerprint means a new check is due.
         *
         * @param Address $address Address.
         * @return string
         */
        public static function hash_address(\Automattic\WCServices\Tax\Address $address)
        {
        }
        /**
         * The stored result, or null when there is none or it is malformed.
         *
         * @return array|null
         */
        public function get_result()
        {
        }
        /**
         * The stored result, only if it was made for the current store address.
         *
         * @return array|null
         */
        public function get_current_result()
        {
        }
        /**
         * Is a check due for the current store address?
         *
         * @return bool
         */
        public function is_check_due()
        {
        }
        /**
         * Schedule a background check when one is due.
         *
         * Runs on admin_init for store managers only, so front-end traffic never pays for it.
         */
        public function maybe_schedule_check()
        {
        }
        /**
         * Store the current address as verified without asking TaxJar.
         *
         * Used after the merchant applies TaxJar's own suggestion, which needs no second check.
         */
        public function mark_verified()
        {
        }
        /**
         * Does checking this address need a call to TaxJar?
         *
         * @param Address $address Address.
         * @return bool False for a non-US store or a US store without a valid ZIP: both are answered locally.
         */
        private function needs_request(\Automattic\WCServices\Tax\Address $address)
        {
        }
        /**
         * Check straight after the General settings are saved, with a short time limit.
         *
         * The merchant is waiting on the page, so a slow answer is left to the background
         * check instead: a failed request is stored as an error, which is retried later.
         */
        public function verify_after_settings_save()
        {
        }
        /**
         * Run the background check, unless it is no longer needed.
         *
         * An event can still be pending after the settings screen or the Apply button has
         * already stored a result for the current address. Checking again would send the
         * same address to TaxJar a second time.
         */
        public function run_scheduled_check()
        {
        }
        /**
         * Check the current store address and store the result.
         *
         * @param int $timeout Optional time limit in seconds for the request. 0 keeps the client's default.
         * @return array The stored result.
         */
        public function verify($timeout = 0)
        {
        }
        /**
         * Mark the current result as dismissed, so its notice stays hidden until the address changes.
         */
        public function dismiss()
        {
        }
        /**
         * Turn a TaxJar response into a result status and, when useful, a suggested address.
         *
         * Only the state and the 5-digit ZIP decide the outcome: they are what TaxJar uses to
         * place the store. A different street, city spelling or ZIP+4 does not change the tax,
         * so it does not earn a notice.
         *
         * @param Address         $address  Address that was checked.
         * @param array|\WP_Error $response Response from WC_Connect_API_Client::proxy_request().
         * @return array{status: string, suggestion: array|null}
         */
        public static function classify_response(\Automattic\WCServices\Tax\Address $address, $response)
        {
        }
        /**
         * Does a TaxJar candidate place the store in the same state and 5-digit ZIP?
         *
         * @param Address $address   Address that was checked.
         * @param array   $candidate One entry of the response's `addresses`.
         * @return bool
         */
        private static function places_same(\Automattic\WCServices\Tax\Address $address, array $candidate)
        {
        }
        /**
         * A candidate's ZIP, as returned.
         *
         * @param array $candidate One entry of the response's `addresses`.
         * @return string
         */
        private static function candidate_zip(array $candidate)
        {
        }
        /**
         * A candidate's state code, uppercased.
         *
         * @param array $candidate One entry of the response's `addresses`.
         * @return string
         */
        private static function candidate_state(array $candidate)
        {
        }
        /**
         * The first five digits of a US ZIP code.
         *
         * @param string $zip ZIP or ZIP+4.
         * @return string
         */
        private static function zip5($zip)
        {
        }
        /**
         * Send the address to TaxJar.
         *
         * @param Address $address Address to check.
         * @param int     $timeout Time limit in seconds; 0 keeps the client's default.
         * @return array|\WP_Error
         */
        private function request_validation(\Automattic\WCServices\Tax\Address $address, $timeout)
        {
        }
        /**
         * Short description of a failed response for the log.
         *
         * @param array|\WP_Error $response Response.
         * @return string
         */
        private static function describe_response($response)
        {
        }
        /**
         * Store a result.
         *
         * @param array $result Result.
         * @return array The same result.
         */
        private function save_result(array $result)
        {
        }
    }
    /**
     * Admin notice for orders that got no tax because the tax service did not answer.
     */
    final class UntaxedOrdersNotice
    {
        /**
         * Option that holds the orders, site-scoped.
         */
        const OPTION_NAME = 'wc_connect_taxes_untaxed_orders';
        /**
         * Admin-post action that dismisses the notice.
         */
        const DISMISS_ACTION = 'wc_connect_dismiss_untaxed_orders';
        /**
         * How many order ids are kept. The count goes on past it.
         */
        const KEPT_ORDERS = 20;
        /**
         * How many orders the notice links to.
         */
        const LINKED_ORDERS = 5;
        /**
         * Register hooks.
         */
        public function init()
        {
        }
        /**
         * Add an order to the notice.
         *
         * @param \WC_Order $order The order that got no tax.
         */
        public function record($order)
        {
        }
        /**
         * Take an order off the notice, as it now has tax.
         *
         * The option is written only when the order is listed. An order past the kept list
         * cannot be told apart, so the count stays.
         *
         * @param int $order_id The order's id.
         */
        public function forget($order_id)
        {
        }
        /**
         * The orders the notice is about, as stored.
         *
         * @return array{count: int, order_ids: int[]} Order ids oldest first, at most KEPT_ORDERS of them.
         */
        public function get_stored()
        {
        }
        /**
         * Print the notice, if there is one and this is a screen it is shown on.
         */
        public function render()
        {
        }
        /**
         * Dismiss the notice, then return to the page the store manager came from.
         */
        public function handle_dismiss()
        {
        }
        /**
         * Is the current admin screen the WordPress Dashboard?
         *
         * @return bool
         */
        private function is_dashboard()
        {
        }
        /**
         * Is the current admin screen a WooCommerce one?
         *
         * @return bool
         */
        private function is_woocommerce_screen()
        {
        }
    }
}
namespace Automattic\WCServices {
    /**
     * Automattic\WCServices utils class.
     */
    class Utils
    {
        /**
         * Get WooCommerce Services plugin version.
         *
         * @return string
         */
        public static function get_wcservices_version()
        {
        }
        /**
         * Get the base URL for enqueuing assets.
         *
         * @return string
         */
        public static function get_enqueue_base_url(): string
        {
        }
        /**
         * Get the plugin directory path.
         * This is a helper function to get the plugin directory path for either the main plugin or the WooCommerce plugin.
         *
         * @param bool $for_woocommerce Whether to get the path for the WooCommerce plugin.
         * @return string The plugin directory path.
         */
        public static function get_plugin_path($for_woocommerce = false)
        {
        }
        /**
         * Get the file modified time as a cache buster if we're in dev mode.
         *
         * @param string $file Local path to the file.
         *
         * @return string The cache buster value to use for the given file.
         */
        public static function get_file_version(string $file): string
        {
        }
        /**
         * Get sanitized request data.
         *
         * @param string $key     The key to get the data for.
         * @param string $default The default value to return if the key is not set.
         * @return string The sanitized data as a string.
         */
        public static function get_sanitized_request_data(string $key, string $default = ''): string
        {
        }
    }
}
namespace {
    class WC_Connect_Loader
    {
        /**
         * Nonce action prefix guarding the "dismiss this notice" links on server-supplied notices.
         *
         * The notice id is appended, so a nonce only dismisses the notice it was issued for.
         *
         * @var string
         */
        const DISMISS_SERVER_NOTICE_NONCE_ACTION = 'wc_connect_dismiss_server_notice';
        /**
         * Query argument carrying the server-notice dismissal nonce.
         *
         * A dedicated name (rather than `_wpnonce`) so the dismiss link cannot overwrite a
         * nonce the surrounding admin screen already put on the current URL.
         *
         * @var string
         */
        const DISMISS_SERVER_NOTICE_NONCE_NAME = '_wc_connect_notice_nonce';
        /**
         * Most bytes of a request body log_rest_api_errors() writes to the log.
         *
         * @var int
         */
        private const REST_ERROR_LOG_BODY_LIMIT = 1024;
        /**
         * @var WC_Connect_Logger
         */
        protected $logger;
        /**
         * @var WC_Connect_Logger
         */
        protected $shipping_logger;
        /**
         * @var WC_Connect_API_Client
         */
        protected $api_client;
        /**
         * @var WC_Connect_Service_Schemas_Store
         */
        protected $service_schemas_store;
        /**
         * @var WC_Connect_Service_Settings_Store
         */
        protected $service_settings_store;
        /**
         * @var WC_Connect_Payment_Methods_Store
         */
        protected $payment_methods_store;
        /**
         * @var WC_REST_Connect_Account_Settings_Controller
         */
        protected $rest_account_settings_controller;
        /**
         * @var WC_REST_Connect_Packages_Controller
         */
        protected $rest_packages_controller;
        /**
         * @var WC_REST_Connect_Services_Controller
         */
        protected $rest_services_controller;
        /**
         * @var WC_REST_Connect_Self_Help_Controller
         */
        protected $rest_self_help_controller;
        /**
         * @var WC_REST_Connect_Shipping_Label_Controller
         */
        protected $rest_shipping_label_controller;
        /**
         * @var WC_REST_Connect_Shipping_Label_Status_Controller
         */
        protected $rest_shipping_label_status_controller;
        /**
         * @var WC_REST_Connect_Shipping_Label_Refund_Controller
         */
        protected $rest_shipping_label_refund_controller;
        /**
         * @var WC_REST_Connect_Shipping_Label_Preview_Controller
         */
        protected $rest_shipping_label_preview_controller;
        /**
         * @var WC_REST_Connect_Shipping_Label_Print_Controller
         */
        protected $rest_shipping_label_print_controller;
        /**
         * @var WC_REST_Connect_Shipping_Rates_Controller
         */
        protected $rest_shipping_rates_controller;
        /**
         * @var WC_REST_Connect_Address_Normalization_Controller
         */
        protected $rest_address_normalization_controller;
        /**
         *
         * WC_REST_Connect_Shipping_Carrier_Types_Controller
         *
         * @var WC_REST_Connect_Shipping_Carrier_Types_Controller
         */
        protected $rest_carrier_types_controller;
        /**
         * WC_REST_Connect_Assets_Controller
         *
         * @var WC_REST_Connect_Assets_Controller
         */
        protected $rest_assets_controller;
        /**
         * WC_REST_Connect_Shipping_Carrier_Controller
         *
         * @var WC_REST_Connect_Shipping_Carrier_Controller
         */
        protected $rest_carrier_controller;
        /**
         * @var \Automattic\WCServices\StoreNotices\StoreNoticesNotifier
         */
        protected $store_notices_notifier;
        /**
         * WC_REST_Connect_Shipping_Carriers_Controller
         *
         * @var WC_REST_Connect_Shipping_Carriers_Controller
         */
        protected $rest_carriers_controller;
        /**
         * WC_REST_Connect_Subscriptions_Controller
         *
         * @var WC_REST_Connect_Subscriptions_Controller
         */
        protected $rest_subscriptions_controller;
        /**
         * WC_REST_Connect_Subscription_Activate_Controller
         *
         * @var WC_REST_Connect_Subscription_Activate_Controller
         */
        protected $rest_subscription_activate_controller;
        /**
         * WC_REST_Connect_Shipping_Carrier_Delete_Controller
         *
         * @var WC_REST_Connect_Shipping_Carrier_Delete_Controller
         */
        protected $rest_carrier_delete_controller;
        /**
         * WC_REST_Connect_Migration_Flag_Controller
         *
         * @var WC_REST_Connect_Migration_Flag_Controller
         */
        protected $rest_migration_flag_controller;
        /**
         * @var WC_Connect_Service_Schemas_Validator
         */
        protected $service_schemas_validator;
        /**
         * @var WC_Connect_Settings_Pages
         */
        protected $settings_pages;
        /**
         * @var WC_Connect_Help_View
         */
        protected $help_view;
        /**
         * @var WC_Connect_Shipping_Label
         */
        protected $shipping_label;
        /**
         * @var WC_Connect_Nux
         */
        protected $nux;
        /**
         * @var WC_Connect_TaxJar_Integration
         */
        protected $taxjar;
        /**
         * @var WC_Connect_PayPal_EC
         */
        protected $paypal_ec;
        /**
         * @var WC_Connect_Tracks
         */
        protected $tracks;
        /**
         * @var WC_Connect_Label_Reports
         */
        protected $label_reports;
        /**
         * @var WC_REST_Connect_Tos_Controller
         */
        protected $rest_tos_controller;
        protected $services = array();
        protected $service_object_cache = array();
        protected $wc_connect_base_url;
        protected static $wcs_version;
        public const MIGRATION_DISMISSAL_COOKIE_KEY = 'wcst-wcshipping-migration-dismissed';
        private const SIFT_FETCH_IN_PROGRESS_TRANSIENT_KEY = 'wc_connect_sift_fetch_in_progress';
        public static function plugin_deactivation()
        {
        }
        public static function plugin_uninstall()
        {
        }
        /**
         * Deletes WC Admin notices.
         */
        public static function delete_notices()
        {
        }
        /**
         * Checks if WC Admin is active and includes needed classes.
         *
         * @return bool true|false.
         */
        public static function can_add_wc_admin_notice()
        {
        }
        /**
         * Get WCS plugin version
         *
         * @return string
         */
        public static function get_wcs_version()
        {
        }
        /**
         * Get base url.
         *
         * @return string
         */
        private static function get_wc_connect_base_url()
        {
        }
        /**
         * Get WCS admin script url.
         *
         * @return string
         */
        public static function get_wcs_admin_script_url()
        {
        }
        /**
         * Get WCS admin css url.
         *
         * @return string
         */
        public static function get_wcs_admin_style_url()
        {
        }
        public function __construct()
        {
        }
        public function get_logger()
        {
        }
        public function set_logger(\WC_Connect_Logger $logger)
        {
        }
        public function get_shipping_logger()
        {
        }
        public function set_shipping_logger(\WC_Connect_Logger $logger)
        {
        }
        public function get_api_client()
        {
        }
        public function set_api_client(\WC_Connect_API_Client $api_client)
        {
        }
        public function get_service_schemas_store()
        {
        }
        public function set_service_schemas_store(\WC_Connect_Service_Schemas_Store $schemas_store)
        {
        }
        public function get_service_settings_store()
        {
        }
        public function set_service_settings_store(\WC_Connect_Service_Settings_Store $settings_store)
        {
        }
        public function get_payment_methods_store()
        {
        }
        public function set_payment_methods_store(\WC_Connect_Payment_Methods_Store $payment_methods_store)
        {
        }
        public function get_tracks()
        {
        }
        public function set_tracks(\WC_Connect_Tracks $tracks)
        {
        }
        public function get_rest_account_settings_controller()
        {
        }
        public function set_rest_tos_controller(\WC_REST_Connect_Tos_Controller $rest_tos_controller)
        {
        }
        public function set_rest_assets_controller(\WC_REST_Connect_Assets_Controller $rest_assets_controller)
        {
        }
        public function set_rest_carriers_controller(\WC_REST_Connect_Shipping_Carriers_Controller $rest_carriers_controller)
        {
        }
        public function set_rest_subscriptions_controller(\WC_REST_Connect_Subscriptions_Controller $rest_subscriptions_controller)
        {
        }
        public function set_rest_subscription_activate_controller(\WC_REST_Connect_Subscription_Activate_Controller $rest_subscription_activate_controller)
        {
        }
        public function set_rest_carrier_controller(\WC_REST_Connect_Shipping_Carrier_Controller $rest_carrier_controller)
        {
        }
        public function set_rest_carrier_delete_controller(\WC_REST_Connect_Shipping_Carrier_Delete_Controller $rest_carrier_delete_controller)
        {
        }
        public function set_rest_packages_controller(\WC_REST_Connect_Packages_Controller $rest_packages_controller)
        {
        }
        public function set_rest_account_settings_controller(\WC_REST_Connect_Account_Settings_Controller $rest_account_settings_controller)
        {
        }
        public function get_rest_services_controller()
        {
        }
        public function set_rest_services_controller(\WC_REST_Connect_Services_Controller $rest_services_controller)
        {
        }
        public function get_rest_self_help_controller()
        {
        }
        public function set_rest_self_help_controller(\WC_REST_Connect_Self_Help_Controller $rest_self_help_controller)
        {
        }
        public function get_rest_shipping_label_controller()
        {
        }
        public function set_rest_shipping_label_controller(\WC_REST_Connect_Shipping_Label_Controller $rest_shipping_label_controller)
        {
        }
        public function get_rest_shipping_label_status_controller()
        {
        }
        public function set_rest_shipping_label_status_controller(\WC_REST_Connect_Shipping_Label_Status_Controller $rest_shipping_label_status_controller)
        {
        }
        public function get_rest_shipping_label_refund_controller()
        {
        }
        public function set_rest_shipping_label_refund_controller(\WC_REST_Connect_Shipping_Label_Refund_Controller $rest_shipping_label_refund_controller)
        {
        }
        public function get_rest_shipping_label_preview_controller()
        {
        }
        public function set_rest_shipping_label_preview_controller(\WC_REST_Connect_Shipping_Label_Preview_Controller $rest_shipping_label_preview_controller)
        {
        }
        public function get_rest_shipping_label_print_controller()
        {
        }
        public function set_rest_shipping_label_print_controller(\WC_REST_Connect_Shipping_Label_Print_Controller $rest_shipping_label_print_controller)
        {
        }
        public function set_rest_shipping_rates_controller(\WC_REST_Connect_Shipping_Rates_Controller $rest_shipping_rates_controller)
        {
        }
        public function set_rest_address_normalization_controller(\WC_REST_Connect_Address_Normalization_Controller $rest_address_normalization_controller)
        {
        }
        public function set_carrier_types_controller(\WC_REST_Connect_Shipping_Carrier_Types_Controller $rest_carrier_types_controller)
        {
        }
        public function set_rest_migration_flag_controller(\WC_REST_Connect_Migration_Flag_Controller $rest_migration_flag_controller)
        {
        }
        public function get_carrier_types_controller()
        {
        }
        public function get_service_schemas_validator()
        {
        }
        public function set_service_schemas_validator(\WC_Connect_Service_Schemas_Validator $validator)
        {
        }
        public function get_settings_pages()
        {
        }
        public function set_settings_pages(\WC_Connect_Settings_Pages $settings_pages)
        {
        }
        public function get_help_view()
        {
        }
        public function set_help_view(\WC_Connect_Help_View $help_view)
        {
        }
        public function set_shipping_label(\WC_Connect_Shipping_Label $shipping_label)
        {
        }
        public function set_nux(\WC_Connect_Nux $nux)
        {
        }
        public function set_taxjar(\WC_Connect_TaxJar_Integration $taxjar)
        {
        }
        public function set_paypal_ec(\WC_Connect_PayPal_EC $paypal_ec)
        {
        }
        public function set_label_reports(\WC_Connect_Label_Reports $label_reports)
        {
        }
        /**
         * @return \Automattic\WCServices\StoreNotices\StoreNoticesNotifier
         */
        public function get_store_notices_notifier()
        {
        }
        /**
         * @param \Automattic\WCServices\StoreNotices\StoreNoticesNotifier $store_notices_notifier
         */
        public function set_store_notices_notifier(\Automattic\WCServices\StoreNotices\StoreNoticesNotifier $store_notices_notifier)
        {
        }
        /**
         * Load our textdomain
         *
         * @codeCoverageIgnore
         */
        public function load_textdomain()
        {
        }
        public function ensure_jetpack_connection()
        {
        }
        public function on_plugins_loaded()
        {
        }
        /**
         * Register the WooCommerceBlocks integration.
         */
        public function register_blocks_integration()
        {
        }
        /**
         * Perform plugin bootstrapping that needs to happen before WC init.
         *
         * This allows the modification of extensions, integrations, etc.
         */
        public function pre_wc_init()
        {
        }
        /**
         * Whether the WooCommerce setup opt-in may be stored as an accepted ToS on this request.
         *
         * Any shop manager can set the opt-in, and WooCommerce sets it when Jetpack registers the
         * site, so only a user who can manage WooCommerce and may accept the terms (the connection
         * owner, or any such user in offline mode) turns it into an accepted ToS. Every other
         * request leaves it for that user.
         *
         * This runs on before_woocommerce_init, during init. A user logged in with a cookie, and
         * WP-CLI's --user, are set by then. A REST request authenticated with an application
         * password or a WooCommerce API key, and an XML-RPC request, still run as user 0 here,
         * so they leave the opt-in.
         *
         * @since 3.7.8
         *
         * @return bool
         */
        private function can_accept_tos_from_setup_opt_in()
        {
        }
        /**
         * Let the REST settings API save the automated taxes choice while the setup opt-in waits
         * for a user who may accept the terms.
         *
         * WooCommerce's tax task treats a waiting opt-in as accepted terms, so it offers "Yes
         * please" and saves wc_connect_taxes_enabled through the REST settings API. The automated
         * taxes setting is normally registered only once the terms are accepted, so without this
         * the save is dropped and automated taxes stay off after the owner accepts. Only REST
         * requests get the field: the settings page is unchanged, and nothing is sent to the tax
         * service until the terms are accepted. Like the integration's own field, it is added
         * only for a store in a country get_supported_countries() lists.
         *
         * @internal
         *
         * @since 3.7.8
         *
         * @param mixed $tax_settings Settings of the WooCommerce tax section.
         * @return mixed The settings, with the automated taxes field added on a REST request.
         */
        public function add_automated_taxes_setting_while_opt_in_waits($tax_settings)
        {
        }
        public function get_service_schema_defaults($schema)
        {
        }
        public function save_defaults_to_shipping_method($instance_id, $service_id, $zone_id)
        {
        }
        protected function add_method_to_shipping_zone($zone_id, $method_id)
        {
        }
        /**
         * Bootstrap our plugin and hook into WP/WC core.
         *
         * @codeCoverageIgnore
         */
        public function after_wc_init()
        {
        }
        /**
         * Load all plugin dependencies.
         */
        public function load_dependencies()
        {
        }
        /**
         * Load admin-only plugin dependencies.
         */
        public function load_admin_dependencies()
        {
        }
        /**
         * Hook plugin classes into WP/WC core.
         */
        public function attach_hooks()
        {
        }
        /**
         * Init WC Store Notices.
         */
        public function init_store_notices()
        {
        }
        /**
         * Extend the Store API when it is available.
         *
         * Registered on `woocommerce_blocks_loaded` - the same hook the block
         * integration uses - because the Store API only exists once Blocks load and
         * our extension only surfaces notices in the block cart/checkout. On a
         * WooCommerce too old to ship Blocks the hook never fires, so nothing runs.
         *
         * The `class_exists()` guard covers the in-between case: WooCommerce versions
         * that ship Blocks (firing this hook) but predate the top-level
         * `Automattic\WooCommerce\StoreApi\StoreApi` class this plugin depends on.
         * Without the guard those versions would still fatal with `Class not found`.
         */
        public function extend_store_api()
        {
        }
        /**
         * Whether the WooCommerce Store API is available on this installation.
         *
         * @return bool
         */
        protected function is_store_api_available()
        {
        }
        /**
         * Log, at most once per day, that the Store API is unavailable.
         *
         * `extend_store_api()` runs on `woocommerce_blocks_loaded`, which fires on
         * nearly every request. On installs missing the StoreApi class the notice
         * would otherwise be written on every page load, so it is throttled to once
         * per day via a transient.
         */
        protected function log_store_api_unavailable()
        {
        }
        /**
         * Register the plugin's Store API extensions.
         */
        protected function register_store_api_extensions()
        {
        }
        /**
         * Resolve the plugin's ExtendSchema wrapper.
         *
         * Extracted as a seam so tests can substitute an unavailable schema
         * (returning null) without exercising the WooCommerce container.
         *
         * @return \Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema|null
         */
        protected function get_store_api_extend_schema(): ?\Automattic\WooCommerce\StoreApi\Schemas\ExtendSchema
        {
        }
        /**
         * Register shipping labels-related hooks.
         *
         * @return void
         */
        public function init_shipping_labels()
        {
        }
        /**
         * Register live rates-related hooks.
         *
         * @return void
         */
        public function init_live_rates()
        {
        }
        /**
         * Queue up a service schema refresh (on shutdown) if there isn't one already.
         */
        public function queue_service_schema_refresh()
        {
        }
        public function tos_rest_init()
        {
        }
        /**
         * Hook the REST API
         * Note that we cannot load our controller until this time, because prior to
         * rest_api_init firing, WP_REST_Controller is not yet defined
         */
        public function rest_api_init()
        {
        }
        /**
         * If the required v3 REST API endpoints haven't been loaded at this point, load the local copies of said endpoints.
         * Delete this when the "v3" REST API is included in all the WC versions we support.
         */
        public function wc_api_dev_init()
        {
        }
        /**
         * Whether WooCommerce core supplies the /wc/v3/data/continents controller.
         *
         * Answered with class_exists(), which resolves through WooCommerce's autoloader — its
         * wc_rest_ branch searches includes/rest-api/Controllers/Version{1,2,3}/ — so the answer
         * does not depend on what the current request has loaded so far. Core has shipped this
         * controller since WC 3.5.
         *
         * Kept as its own method so the fallback branch of wc_api_dev_init() is reachable from a
         * test: on any supported WooCommerce the class does exist, and class_exists() cannot be
         * made to answer otherwise within a process.
         *
         * @return bool
         */
        protected function core_provides_continents_controller()
        {
        }
        /**
         * Log any WP_Errors encountered before our REST API callbacks
         *
         * Note: intended to be hooked into 'rest_request_before_callbacks'
         *
         * WordPress applies that filter before the route's permission check, and skips the
         * check when the request already failed (invalid JSON, missing or invalid params).
         * So only requests the route itself allows are logged. The error line is always
         * written; the request body only when debug logging is on, shortened and escaped.
         * The admin error notice is not touched.
         *
         * @param WP_REST_Response|WP_HTTP_Response|WP_Error|mixed $response Result to send to the client. Usually a WP_REST_Response.
         * @param array                                            $handler  Route handler used for the request.
         * @param WP_REST_Request                                  $request  Request used to generate the response.
         *
         * @return mixed - pass through value of $response.
         */
        public function log_rest_api_errors($response, $handler, $request)
        {
        }
        /**
         * Whether the route's own permission check allows a request.
         *
         * WordPress skips its own check for a request that failed validation. It still
         * calls the callback afterwards to build the Allow header, which does not decide
         * access. A missing or non-callable check counts as denied.
         *
         * @param array|mixed     $handler Route handler used for the request.
         * @param WP_REST_Request $request Request used to generate the response.
         *
         * @return bool
         */
        private function rest_route_allows_request($handler, $request)
        {
        }
        /**
         * JSON-encode request text for the log.
         *
         * ASCII line breaks and control characters are escaped, so the text cannot add lines
         * of its own to the log. Invalid UTF-8 is replaced rather than dropping the text.
         *
         * @param string $text Text taken from the request.
         *
         * @return string The quoted, escaped text.
         */
        private function encode_for_log($text)
        {
        }
        /**
         * Describe a request body for the log: its length and an encoded excerpt.
         *
         * @param string $body Raw request body.
         *
         * @return string
         */
        private function format_rest_body_for_log($body)
        {
        }
        /**
         * Added to the wc_connect_shipping_service_settings filter, returns service settings
         *
         * @param $settings
         * @param $method_id
         * @param $instance_id
         *
         * @return array
         */
        public function shipping_service_settings($settings, $method_id, $instance_id)
        {
        }
        /**
         * Load shipping method settings.
         *
         * This function is added to the wc_connect_service_admin_options action by this class
         * (see attach_hooks) and then that action is fired by WC_Connect_Shipping_Method::admin_options
         * to get the service instance form layout and settings bundled inside wcConnectData
         * as the form container is emitted into the body's HTML
         */
        public function localize_and_enqueue_service_script($method_id, $instance_id = \false)
        {
        }
        /**
         * Filter function for adding the report tabs
         *
         * @param array $reports - report tabs meta.
         * @return array report tabs with WCS tabs added.
         */
        public function reports_tabs($reports)
        {
        }
        /**
         * Send completed order details to Connect Server to check live rates usage.
         * Attached to the woocommerce_order_details_after_order_table hook
         *
         * @param int   $order_id int for completed order ID.
         * @param array $data Post data for order.
         * @param array $order WC_Order object containing completed order details.
         */
        public function track_completed_order($order_id, $data, $order)
        {
        }
        /**
         * Add tracking info (if available) to completed emails using the woocommerce_email_after_order_table hook
         *
         * @param bool|\WC_Order|\WC_Order_Refund $order
         * @param $sent_to_admin
         * @param $plain_text
         */
        public function add_tracking_info_to_emails($order, $sent_to_admin, $plain_text)
        {
        }
        /**
         * Hook fetching the available services from the connect server
         */
        public function schedule_service_schemas_fetch()
        {
        }
        /**
         * Inject API Client and Logger into WC Connect shipping method instances.
         *
         * @param WC_Connect_Shipping_Method $method
         * @param int|string                 $id_or_instance_id
         */
        public function init_service(\WC_Connect_Shipping_Method $method, $id_or_instance_id)
        {
        }
        /**
         * Returns a reference to a service (e.g. WC_Connect_Shipping_Method) of
         * a particular id so we can avoid instantiating them multiple times
         *
         * @param string $class_name Class name of service to create (e.g. WC_Connect_Shipping_Method)
         * @param string $service_id Service id of service to create (e.g. usps)
         * @return mixed
         */
        protected function get_service_object_by_id($class_name, $service_id)
        {
        }
        /**
         * Filters in shipping methods for things like WC_Shipping::get_shipping_method_class_names
         *
         * @param $shipping_methods
         * @return mixed
         */
        public function woocommerce_shipping_methods($shipping_methods)
        {
        }
        /**
         * Registers shipping methods for use in things like the Add Shipping Method dialog
         * on the Shipping Zones view
         */
        public function woocommerce_load_shipping_methods()
        {
        }
        public function woocommerce_payment_gateways($payment_gateways)
        {
        }
        private function get_i18n_json()
        {
        }
        /**
         * Return true if we are on the order list page wp-admin/edit.php?post_type=shop_order.
         *
         * @return boolean
         */
        public function should_render_upgrade_banner()
        {
        }
        public function maybe_render_upgrade_banner()
        {
        }
        /**
         * Registers the React UI bundle
         */
        public function admin_enqueue_scripts()
        {
        }
        public function get_active_shipping_services()
        {
        }
        public function get_active_services()
        {
        }
        public function is_wc_connect_shipping_service($service_id)
        {
        }
        public function shipping_zone_method_added($instance_id, $service_id, $zone_id)
        {
        }
        public function shipping_zone_method_deleted($instance_id, $service_id, $zone_id)
        {
        }
        public function shipping_zone_method_status_toggled($instance_id, $service_id, $zone_id, $enabled)
        {
        }
        public function should_show_shipping_debug_meta_box($post)
        {
        }
        public function add_meta_boxes($screen_id, $post)
        {
        }
        public function shipping_rate_packaging_debug_log_meta_box($post)
        {
        }
        public function hide_wc_connect_package_meta_data($hidden_keys)
        {
        }
        public function hide_wc_connect_order_meta_data($protected, $meta_key, $meta_type)
        {
        }
        public function add_shipping_phone_to_checkout($fields)
        {
        }
        public function add_shipping_phone_to_order_fields($fields)
        {
        }
        public function get_shipping_or_billing_phone_from_order($fields, $address_type, \WC_Order $order)
        {
        }
        public function add_plugin_action_links($links)
        {
        }
        /**
         * Performs a direct database check to see if any order has shipping labels.
         * Static method to be callable from early hooks like 'all_plugins'.
         *
         * @return bool True if any labels exist, false otherwise.
         */
        private static function _has_any_labels_db_check()
        {
        }
        /**
         * Determines if the store is configured for tax-only functionality.
         *
         * This method checks two conditions:
         * 1. If Jetpack is connected and the 'only_tax' option is set to '1', it returns true.
         * 2. If Jetpack is not connected and there are no legacy shipping labels in the database, it returns true.
         *
         * @return bool True if the store is configured for tax-only functionality, false otherwise.
         */
        public static function has_only_tax_functionality()
        {
        }
        /**
         * Checks whether shipping-related functionality and views should be loaded.
         *
         * Shipping features should only be loaded when the WooCommerce Shipping plugin
         * is not active and the site is not restricted to tax-only functionality.
         *
         * @return bool True if shipping features should be loaded, false otherwise.
         */
        public static function should_load_shipping_features(): bool
        {
        }
        public function maybe_rename_plugin($plugins)
        {
        }
        private function get_plugin_name_for_legacy_sites()
        {
        }
        private function get_plugin_description_for_legacy_sites()
        {
        }
        private function get_plugin_name_for_new_sites()
        {
        }
        private function get_plugin_description_for_new_sites()
        {
        }
        /**
         * Adds the Sift JS page tracker if needed.
         *
         * @return void
         */
        public function add_sift_js_tracker()
        {
        }
        /**
         * Schedule a background fetch for Sift configuration.
         *
         * @return void
         */
        private function schedule_background_sift_fetch()
        {
        }
        /**
         * Fetch Sift configuration in the background.
         *
         * @return void
         */
        public function background_fetch_sift_config()
        {
        }
        public function enqueue_wc_connect_script($root_view, $extra_args = array())
        {
        }
        public function render_schema_notices()
        {
        }
        /**
         * Check if WooCommerce Shipping has been activated.
         *
         * @return bool
         */
        public static function is_wc_shipping_activated()
        {
        }
        /**
         * Returns if both Woo Shipping and Woo Tax are active.
         *
         * @return bool
         */
        public function are_woo_shipping_and_woo_tax_active()
        {
        }
        /**
         * Echoes an admin notice informing of Woo Shipping and Woo Tax being active.
         *
         * To be used in the `admin_notices` hook.
         *
         * @return void
         */
        public function display_woo_shipping_and_woo_tax_are_active_notice()
        {
        }
        /**
         * Returns the notice for migrating from WCST to WC Shipping.
         *
         * @return bool
         */
        public function display_wcst_to_wcshipping_migration_notice()
        {
        }
        public function register_wcshipping_migration_modal()
        {
        }
    }
}
namespace {
    \define('WOOCOMMERCE_CONNECT_SERVER_URL', 'https://api.woocommerce.com/');
    \define('WOOCOMMERCE_CONNECT_MINIMUM_WOOCOMMERCE_VERSION', '2.6');
    \define('WOOCOMMERCE_CONNECT_MAX_JSON_DECODE_DEPTH', 32);
    \define('WCSERVICES_PLUGIN_FILE', __FILE__);
    \define('WCSERVICES_PLUGIN_DIR', __DIR__);
    \define('WCSERVICES_PLUGIN_DIST_DIR', \WCSERVICES_PLUGIN_DIR . '/dist/');
    \define('WCSERVICES_PLUGIN_URL', \plugin_dir_url(\WCSERVICES_PLUGIN_FILE));
    \define('WCSERVICES_PLUGIN_DIST_URL', \plugin_dir_url(\WCSERVICES_PLUGIN_FILE) . 'dist/');
    \define('WCSERVICES_ASSETS_URL', \WCSERVICES_PLUGIN_URL . 'assets/');
    \define('WCSERVICES_STYLESHEETS_URL', \WCSERVICES_ASSETS_URL . 'stylesheets/');
    \define('WCSERVICES_ASSETS_DIR', \WCSERVICES_PLUGIN_DIR . '/assets/');
    \define('WCSERVICES_STYLESHEETS_DIR', \WCSERVICES_ASSETS_DIR . 'stylesheets/');
}