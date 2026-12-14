<?php
/**
 * Generated stub declarations for woocommerce-shipping-canada-post 3.3.8.
 * @see https://github.com/woocommerce/php-stubs
 */

namespace WooCommerce\CanadaPost {
    /**
     * Logger class.
     */
    class Logger
    {
        /**
         * WC Log context.
         *
         * @var string
         */
        const CONTEXT = 'woocommerce-shipping-canada-post';
        /**
         * WC Logger
         *
         * @var \WC_Logger
         */
        private \WC_Logger $logger;
        /**
         * Is debug enabled.
         *
         * @var bool
         */
        private bool $is_debug_enabled;
        /**
         * Constructor.
         *
         * @param boolean $is_debug_enabled Flag whether debug enabled or not.
         */
        public function __construct(bool $is_debug_enabled)
        {
        }
        /**
         * Check if debug is enabled.
         *
         * @return bool
         */
        private function is_debug_enabled(): bool
        {
        }
        /**
         * Add a debug log entry.
         * Only logs if debug is enabled.
         *
         * @param string $message Message to display.
         * @param array  $data    Additional contextual data to pass.
         *
         * @return void
         */
        public function debug(string $message, array $data = array())
        {
        }
    }
}
namespace {
    /**
     * Loads Canada Post ability definitions.
     */
    class WC_Shipping_Canada_Post_Abilities
    {
        /**
         * Whether ability registration hooks have been initialized.
         *
         * @var bool
         */
        private static $initialized = \false;
        /**
         * Initialize ability registration hooks.
         *
         * @return void
         */
        public static function init()
        {
        }
        /**
         * Add Canada Post ability definitions to WooCommerce's loader.
         *
         * @param array $classes Ability definition class names.
         * @return array
         */
        public static function add_ability_definition_classes(array $classes)
        {
        }
        /**
         * Load ability definition classes after Woo's AbilityDefinition interface exists.
         *
         * @return void
         */
        private static function load_ability_definition_classes()
        {
        }
    }
    /**
     * Shared helper methods for Canada Post ability execution.
     */
    class WC_Shipping_Canada_Post_Ability_Helper
    {
        /**
         * Check whether the current user can read Canada Post shipping configuration.
         *
         * @return bool
         */
        public static function can_read()
        {
        }
        /**
         * Get non-secret environment status for Canada Post shipping.
         *
         * @return array
         */
        public static function get_environment()
        {
        }
        /**
         * Get Canada Post shipping method contexts, optionally filtered by instance ID.
         *
         * @param int $instance_id Shipping method instance ID. Zero means all instances.
         * @return array
         */
        public static function get_method_contexts($instance_id = 0)
        {
        }
        /**
         * Format common shipping method context data.
         *
         * @param array $context Method context.
         * @return array
         */
        public static function get_context_summary(array $context)
        {
        }
        /**
         * Get an optional instance ID from ability input.
         *
         * @param array $input Ability input.
         * @return int
         */
        public static function get_input_instance_id(array $input)
        {
        }
    }
    /**
     * Projects Canada Post shipping method configuration into ability responses.
     */
    class WC_Shipping_Canada_Post_Ability_Projection
    {
        /**
         * Non-secret configuration snapshot from the shipping method.
         *
         * @var array
         */
        private $snapshot;
        /**
         * Constructor.
         *
         * @param WC_Shipping_Canada_Post $method Canada Post shipping method.
         */
        public function __construct(\WC_Shipping_Canada_Post $method)
        {
        }
        /**
         * Get non-secret Canada Post settings for ability output.
         *
         * @return array
         */
        public function get_safe_settings()
        {
        }
        /**
         * Get Canada Post service configuration for ability output.
         *
         * @return array
         */
        public function get_service_configuration()
        {
        }
        /**
         * Get Canada Post package, flat-rate box, and lettermail catalogs for ability output.
         *
         * @return array
         */
        public function get_package_options()
        {
        }
        /**
         * Get configured custom boxes for ability output.
         *
         * @param array $configured_boxes Configured custom boxes.
         * @return array
         */
        private function get_custom_boxes(array $configured_boxes)
        {
        }
        /**
         * Get flat-rate box catalog for ability output.
         *
         * @param array $flat_rate_boxes         Flat-rate box catalog.
         * @param array $flat_rate_boxes_enabled Enabled-state map.
         * @return array
         */
        private function get_flat_rate_boxes(array $flat_rate_boxes, array $flat_rate_boxes_enabled)
        {
        }
        /**
         * Get lettermail catalogs for ability output.
         *
         * @param array $catalogs Lettermail catalogs keyed by scope.
         * @return array
         */
        private function get_lettermail_catalogs(array $catalogs)
        {
        }
        /**
         * Normalize an option value to a string list.
         *
         * @param mixed $value Option value.
         * @return array
         */
        private static function get_string_list($value)
        {
        }
        /**
         * Get an array value from an array.
         *
         * @param array  $values Values.
         * @param string $key Value key.
         * @return array
         */
        private static function get_array_value(array $values, $key)
        {
        }
        /**
         * Get a float value from an array.
         *
         * @param array  $values Values.
         * @param string $key Value key.
         * @return float
         */
        private static function get_float_value(array $values, $key)
        {
        }
        /**
         * Classify a Canada Post service code by destination region.
         *
         * @param string $code Service code.
         * @return string
         */
        private static function get_service_region($code)
        {
        }
    }
    /**
     * Canada Post safe settings ability definition.
     */
    class WC_Shipping_Canada_Post_Get_Settings_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
    {
        /**
         * Ability ID.
         */
        const NAME = 'woocommerce-shipping-canada-post/get-settings';
        /**
         * Ability category.
         */
        const CATEGORY = 'woocommerce';
        /**
         * Get the ability name.
         *
         * @return string
         */
        public static function get_name(): string
        {
        }
        /**
         * Get the ability registration arguments.
         *
         * @return array
         */
        public static function get_registration_args(): array
        {
        }
        /**
         * Check whether the current user can read Canada Post settings.
         *
         * @param array $input Ability input.
         * @return bool
         */
        public static function can_read($input = array())
        {
        }
        /**
         * Execute the ability.
         *
         * @param array $input Ability input.
         * @return array
         */
        public static function execute($input = array())
        {
        }
        /**
         * Get the input schema.
         *
         * @return array
         */
        private static function get_input_schema()
        {
        }
        /**
         * Get the output schema.
         *
         * @return array
         */
        private static function get_output_schema()
        {
        }
        /**
         * Get the settings instance output schema.
         *
         * @return array
         */
        private static function get_instance_schema()
        {
        }
        /**
         * Get metadata for a read-only, externally visible ability.
         *
         * @return array
         */
        private static function get_meta()
        {
        }
    }
    /**
     * Plugin initiation class.
     */
    class WC_Shipping_Canada_Post_Init
    {
        /**
         * Plugin's version.
         *
         * @since 2.5.0
         *
         * @var string
         */
        public $version = \WC_CANADA_POST_VERSION;
        /**
         * Class instance.
         *
         * @var object
         */
        private static $instance;
        /**
         * User option holding the hash and expiry of the user's pending
         * registration state. Stored per site, like the credentials.
         *
         * @var string
         */
        const REGISTRATION_STATE_META_KEY = '_wc_canada_post_registration_state';
        /**
         * User option holding the token and credentials of an account waiting
         * for the user to confirm it, for a return URL without the state.
         *
         * @var string
         */
        const REGISTRATION_PENDING_META_KEY = '_wc_canada_post_registration_pending';
        /**
         * Get the class instance.
         *
         * @return WC_Shipping_Canada_Post_Init
         */
        public static function get_instance()
        {
        }
        /**
         * Initialize the plugin's public actions
         */
        public function __construct()
        {
        }
        /**
         * Initialize WordPress Abilities API integration.
         *
         * @return void
         */
        public function init_abilities()
        {
        }
        /**
         * Environment check.
         *
         * @return void
         */
        public function environment_check()
        {
        }
        /**
         * Connects to Canada Post
         *
         * @version 2.5.3
         */
        public function connect_canada_post()
        {
        }
        /**
         * Start a registration: store a new single-use state for the current user
         * and return the registration URL that carries it.
         *
         * Each user has one pending state, so a second Register click replaces
         * the first.
         *
         * @version 3.3.7
         */
        public function wc_canada_post_create_registration_nonce()
        {
        }
        /**
         * Build the WooCommerce.com registration URL.
         *
         * @param string $state Registration state to add to the return URL, if any.
         *
         * @return string
         */
        private function get_registration_url($state = '')
        {
        }
        /**
         * Hash a registration state for storage.
         *
         * @param string $state Raw registration state.
         *
         * @return string
         */
        private function hash_registration_state($state)
        {
        }
        /**
         * Check whether a stored registration state is usable.
         *
         * @param mixed $stored Value of the registration state user option.
         *
         * @return bool
         */
        private function is_valid_registration_state($stored)
        {
        }
        /**
         * Get the user's pending registration state without using it up. An
         * expired state is removed, with any account waiting for confirmation.
         *
         * @param int $user_id User ID.
         *
         * @return array|null The state, or null when there is none or it has expired.
         */
        private function get_registration_state($user_id)
        {
        }
        /**
         * Use up a registration state read by get_registration_state(): remove it
         * and any account waiting for confirmation.
         *
         * Call it only once the request has proved it belongs to the state, so a
         * forged request cannot end the user's registration.
         *
         * @param int   $user_id User ID.
         * @param array $state   The state as read.
         *
         * @return bool False when another request removed or replaced the state
         *              after it was read.
         */
        private function use_registration_state($user_id, $state)
        {
        }
        /**
         * Read the return URL's arguments.
         *
         * The return URL already has a query string, so a registration service
         * that appends `?token-id=...` instead of `&token-id=...` leaves the other
         * arguments inside `cp_state`. The state has no `?`, so anything after one
         * is read as more arguments.
         *
         * @return array{cp_state: string, token-id: string, registration-status: string}
         */
        private function get_return_args()
        {
        }
        /**
         * When returning from CP, store the merchant credentials and redirect to
         * settings.
         *
         * The return URL must carry the state stored when the current user started
         * the registration. On plain permalinks, when it comes back without one,
         * the user checks the account details and confirms on a form before
         * anything is stored, and the state is only used up when they confirm.
         */
        public function wc_canada_post_api_canada_post_return()
        {
        }
        /**
         * Ask the user to confirm connecting the account, for a return URL that
         * came back without the registration state. Shows the account's customer
         * number and username so the user can tell whether it is theirs.
         *
         * @param string $token_id Registration token from the return URL.
         * @param array  $details  Merchant credentials fetched for the token.
         *
         * @return void
         */
        private function render_registration_confirmation($token_id, $details)
        {
        }
        /**
         * Handle the confirmation form: use up the registration state and store
         * the credentials shown on the form.
         *
         * @return void
         */
        public function confirm_registration()
        {
        }
        /**
         * Fetch the merchant credentials for a registration token. Stops with an
         * error page when they cannot be read.
         *
         * @param string $token_id Registration token.
         *
         * @return array Credentials keyed by field name.
         */
        private function fetch_registration_details($token_id)
        {
        }
        /**
         * Store merchant credentials.
         *
         * @param array $details Credentials from get_registration_details().
         *
         * @return void
         */
        private function store_registration_details($details)
        {
        }
        /**
         * Read the merchant credentials from a registration response.
         *
         * The customer number, merchant username and merchant password must be
         * strings or integers that are not empty or only whitespace. The contract
         * number is optional, since merchants without a contract have none. The
         * merchant username and password are returned unchanged, without
         * sanitize_text_field(), so escape the username before printing it.
         *
         * @param array|WP_Error $response Response from wp_remote_get().
         * @return array Credentials keyed by field name, or an empty array when the response is not usable.
         */
        private function get_registration_details($response)
        {
        }
        /**
         * Log why the merchant credentials could not be read. Never pass the
         * response body, which holds the merchant password.
         *
         * @param string $reason Reason the registration response was rejected.
         */
        private function log_registration_error($reason)
        {
        }
        /**
         * Load plugin files function.
         *
         * @return void
         */
        public function includes()
        {
        }
        /**
         * Add Canada Post shipping method to WC
         *
         * @param mixed $methods All registered shipping methods.
         *
         * @return array
         */
        public function add_method($methods)
        {
        }
        /**
         * Localisation.
         */
        public function load_textdomain()
        {
        }
        /**
         * Declare High-Performance Order Storage (HPOS) compatibility
         *
         * @see https://github.com/woocommerce/woocommerce/wiki/High-Performance-Order-Storage-Upgrade-Recipe-Book#declaring-extension-incompatibility
         *
         * @return void
         */
        public function declare_hpos_compatibility()
        {
        }
        /**
         * Plugin page links.
         *
         * @param array $links Registered plugin links.
         *
         * @return array
         */
        public function plugin_links($links)
        {
        }
        /**
         * WooCommerce not installed notice
         */
        public function wc_deactivated()
        {
        }
        /**
         * Update/migration script.
         *
         * @since 2.5.0
         * @version 2.5.0
         * @return void
         */
        public function install()
        {
        }
        /**
         * Show the user a notice for plugin updates
         *
         * @since 2.5.0
         */
        public function upgrade_notice()
        {
        }
        /**
         * Turn of the dismisable upgrade notice.
         *
         * @since 2.5.0
         */
        public function dismiss_upgrade_notice()
        {
        }
        /**
         * Helper method to check whether given zone_id has Canada Post method instance.
         *
         * @since 2.5.0
         *
         * @param int $zone_id Zone ID.
         *
         * @return bool True if given zone_id has canada_post method instance
         */
        public function is_zone_has_canada_post($zone_id)
        {
        }
    }
    /**
     * Canada Post package options ability definition.
     */
    class WC_Shipping_Canada_Post_List_Package_Options_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
    {
        /**
         * Ability ID.
         */
        const NAME = 'woocommerce-shipping-canada-post/list-package-options';
        /**
         * Ability category.
         */
        const CATEGORY = 'woocommerce';
        /**
         * Get the ability name.
         *
         * @return string
         */
        public static function get_name(): string
        {
        }
        /**
         * Get the ability registration arguments.
         *
         * @return array
         */
        public static function get_registration_args(): array
        {
        }
        /**
         * Check whether the current user can read Canada Post package settings.
         *
         * @param array $input Ability input.
         * @return bool
         */
        public static function can_read($input = array())
        {
        }
        /**
         * Execute the ability.
         *
         * @param array $input Ability input.
         * @return array
         */
        public static function execute($input = array())
        {
        }
        /**
         * Get the input schema.
         *
         * @return array
         */
        private static function get_input_schema()
        {
        }
        /**
         * Get the output schema.
         *
         * @return array
         */
        private static function get_output_schema()
        {
        }
        /**
         * Get the package options schema.
         *
         * @return array
         */
        private static function get_package_options_schema()
        {
        }
        /**
         * Get the dimensions schema.
         *
         * @return array
         */
        private static function get_dimensions_schema()
        {
        }
        /**
         * Get the custom box schema.
         *
         * @return array
         */
        private static function get_custom_box_schema()
        {
        }
        /**
         * Get the flat-rate box schema.
         *
         * @return array
         */
        private static function get_flat_rate_box_schema()
        {
        }
        /**
         * Get the lettermail catalog schema.
         *
         * @return array
         */
        private static function get_lettermail_catalog_schema()
        {
        }
        /**
         * Get metadata for a read-only, externally visible ability.
         *
         * @return array
         */
        private static function get_meta()
        {
        }
    }
    /**
     * Canada Post services ability definition.
     */
    class WC_Shipping_Canada_Post_List_Services_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
    {
        /**
         * Ability ID.
         */
        const NAME = 'woocommerce-shipping-canada-post/list-services';
        /**
         * Ability category.
         */
        const CATEGORY = 'woocommerce';
        /**
         * Get the ability name.
         *
         * @return string
         */
        public static function get_name(): string
        {
        }
        /**
         * Get the ability registration arguments.
         *
         * @return array
         */
        public static function get_registration_args(): array
        {
        }
        /**
         * Check whether the current user can read Canada Post service settings.
         *
         * @param array $input Ability input.
         * @return bool
         */
        public static function can_read($input = array())
        {
        }
        /**
         * Execute the ability.
         *
         * @param array $input Ability input.
         * @return array
         */
        public static function execute($input = array())
        {
        }
        /**
         * Get the input schema.
         *
         * @return array
         */
        private static function get_input_schema()
        {
        }
        /**
         * Get the output schema.
         *
         * @return array
         */
        private static function get_output_schema()
        {
        }
        /**
         * Get the service output schema.
         *
         * @return array
         */
        private static function get_service_schema()
        {
        }
        /**
         * Get metadata for a read-only, externally visible ability.
         *
         * @return array
         */
        private static function get_meta()
        {
        }
    }
    /**
     * Privacy class.
     */
    class WC_Shipping_Canada_Post_Privacy extends \WC_Abstract_Privacy
    {
        /**
         * Class constructor.
         */
        public function __construct()
        {
        }
        /**
         * Gets the message of the privacy to display.
         */
        public function get_privacy_message()
        {
        }
    }
    /**
     * WC_Shipping_Canada_Post class.
     */
    class WC_Shipping_Canada_Post extends \WC_Shipping_Method
    {
        /**
         * Heaviest parcel Canada Post accepts, in kg.
         *
         * @var int
         */
        private const MAX_PARCEL_WEIGHT_KG = 30;
        /**
         * Largest rate response body read from the API, in bytes. A price-quotes
         * document is a few kilobytes; a larger body is cut off, fails the
         * price-quotes check, and is neither priced nor cached.
         *
         * @var int
         */
        private const RATE_RESPONSE_SIZE_LIMIT = \MB_IN_BYTES;
        /**
         * Prefix of the transients that limit how often a failed rate request is
         * logged. It must not start with `cp_quote_`, the prefix of cached quotes.
         *
         * @var string
         */
        private const RATE_FAILURE_LOG_TRANSIENT_PREFIX = 'cp_rate_failure_';
        /**
         * Prefix of the transients that remember a rate request Canada Post rejected.
         * It must not start with `cp_quote_`, the prefix of cached quotes.
         *
         * @var string
         */
        private const REJECTED_REQUEST_TRANSIENT_PREFIX = 'cp_rejected_';
        /**
         * Default maximum number of units in a cart that Canada Post calculates rates for.
         *
         * @since 3.3.8
         *
         * @var int
         */
        const DEFAULT_MAX_CART_UNITS = 100000;
        /**
         * Default maximum number of parcels one calculation sends for quoting.
         *
         * @since 3.3.8
         *
         * @var int
         */
        const DEFAULT_MAX_PACKAGES = 500;
        /**
         * Maximum number of parcels the current calculation sends for quoting.
         *
         * @var int
         */
        private $max_packages = self::DEFAULT_MAX_PACKAGES;
        /**
         * Canada post API endpoints.
         *
         * @var array
         */
        private $endpoints = array('development' => 'https://ct.soa-gw.canadapost.ca/rs/ship/price', 'production' => 'https://soa-gw.canadapost.ca/rs/ship/price');
        /**
         * Platform ID.
         *
         * @var string
         */
        private $platform_id = '0008218084';
        /**
         * List of found rates.
         *
         * @var array
         */
        private $found_rates;
        /**
         * List of Canada post services.
         *
         * @var array
         */
        private $services = array();
        /**
         * Liability additional coverage costs from https://www.canadapost-postescanada.ca/cpc/doc/en/support/LM-e.pdf.
         *
         * @var string|float
         */
        private $ca_additional_liability_coverage = '2.75';
        /**
         * Liability registered mail costs from https://www.canadapost-postescanada.ca/cpc/doc/en/support/LM-e.pdf.
         *
         * @var string|float
         */
        private $ca_registered = '10.50';
        /**
         * Liability international registered mail costs from https://www.canadapost-postescanada.ca/cpc/doc/en/support/prices/consumer-prices.pdf.
         *
         * @var string|float
         */
        private $int_registered = '21.00';
        /**
         * Lettermail boxes.
         *
         * @var array
         */
        private $lettermail_boxes;
        /**
         * Postcode origin.
         *
         * @var string
         */
        protected $origin;
        /**
         * Packing method.
         *
         * @var string
         */
        protected $packing_method;
        /**
         * List of boxes.
         *
         * @var array
         */
        public $boxes;
        /**
         * List of services.
         *
         * @var string
         */
        protected $custom_services;
        /**
         * Flag for using flat rates or not.
         *
         * @var bool
         */
        protected bool $enable_flat_rates;
        /**
         * Type of rate that will be offered.
         *
         * @var string
         */
        protected $offer_rates;
        /**
         * Quotation type whether to "commercial" or "counter".
         *
         * @var string
         */
        protected $quote_type;
        /**
         * Rate cost that will be used.
         *
         * @var string
         */
        protected $use_cost;
        /**
         * Lettermail rates.
         *
         * @var string
         */
        protected $lettermail;
        /**
         * Flag to use debug mode or not.
         *
         * @var bool
         */
        public $debug;
        /**
         * Logger instance.
         *
         * @var \WooCommerce\CanadaPost\Logger
         */
        public $logger;
        /**
         * Canada post options.
         *
         * @var array
         */
        public $options;
        /**
         * Flag for showing delivery time in front-end.
         *
         * @var bool
         */
        protected $show_delivery_time;
        /**
         * Delivery time delay value.
         *
         * @var int
         */
        protected $delivery_time_delay;
        /**
         * Customer number.
         *
         * @var string
         */
        protected $customer_number;
        /**
         * Username.
         *
         * @var string
         */
        protected $username;
        /**
         * Password.
         *
         * @var string
         */
        protected $password;
        /**
         * Contract ID.
         *
         * @var string
         */
        protected $contract_id;
        /**
         * Endpoint.
         *
         * @var string
         */
        public $endpoint;
        /**
         * Maximum weight.
         *
         * @var float
         */
        protected $max_weight;
        /**
         * Domestic Canadian Flat Rate Boxes.
         *
         * @see https://www.canadapost-postescanada.ca/cpc/en/personal/stamps-and-packaging/flat-rate-box.page
         *
         * @var array
         */
        private $ca_flat_rate_boxes = array('extra-small' => array('name' => 'Extra Small Flat Rate Box', 'length' => '24.1', 'width' => '16.5', 'height' => '8.9', 'max_weight' => '5', 'cost' => '18.99'), 'small' => array('name' => 'Small Flat Rate Box', 'length' => '35', 'width' => '26', 'height' => '5', 'max_weight' => '5', 'cost' => '21.99'), 'medium' => array('name' => 'Medium Flat Rate Box', 'length' => '39', 'width' => '26', 'height' => '12', 'max_weight' => '5', 'cost' => '24.99'), 'large' => array('name' => 'Large Flat Rate Box', 'length' => '40', 'width' => '30', 'height' => '19', 'max_weight' => '5', 'cost' => '32.99'));
        /**
         * Domestic Canadian rates from https://www.canadapost-postescanada.ca/cpc/en/personal/stamp-prices.page
         *
         * @var array
         */
        private $ca_lettermail_boxes = array('standard' => array('name' => 'Standard Lettermail', 'length' => '24.5', 'width' => '15.6', 'height' => '0.5', 'weight' => '0.05', 'costs' => array('0.03' => '1.44', '0.05' => '1.75')), 'non-standard' => array('name' => 'Non-standard Lettermail', 'length' => '38', 'width' => '27', 'height' => '2', 'weight' => '0.5', 'costs' => array('0.1' => '2.61', '0.2' => '4.29', '0.3' => '5.98', '0.4' => '6.85', '0.5' => '7.36')));
        /**
         * Shipping to US rates from https://www.canadapost-postescanada.ca/cpc/en/personal/stamp-prices.page
         *
         * @var array
         */
        private $us_lettermail_boxes = array('standard' => array('name' => 'Standard USA Letter-post', 'length' => '24.5', 'width' => '15.6', 'height' => '0.5', 'weight' => '0.05', 'costs' => array('0.03' => '1.75', '0.05' => '2.61')), 'non-standard' => array('name' => 'Non-standard USA Letter-post', 'length' => '38', 'width' => '27', 'height' => '2', 'weight' => '0.5', 'costs' => array('0.1' => '4.29', '0.2' => '7.49', '0.5' => '14.99')));
        /**
         * Shipping international other than US.
         *
         * @var array
         */
        private $int_lettermail_boxes = array('standard' => array('name' => 'Standard International Letter-post', 'length' => '24.5', 'width' => '15.6', 'height' => '0.5', 'weight' => '0.05', 'costs' => array('0.03' => '3.65', '0.05' => '5.21')), 'non-standard' => array('name' => 'Non-standard International Letter-post', 'length' => '38', 'width' => '27', 'height' => '2', 'weight' => '0.5', 'costs' => array('0.1' => '8.6', '0.2' => '14.99', '0.5' => '29.96')));
        /**
         * Sets the box packer library to use.
         *
         * @var string
         */
        public string $box_packer_library;
        /**
         * Array of enabled Canada Post flat rate box sizes.
         *
         * @var array
         */
        public array $flat_rate_boxes_enabled;
        /**
         * Class constructor.
         *
         * @param int $instance_id Instance ID.
         *
         * @return void
         */
        public function __construct($instance_id = 0)
        {
        }
        /**
         * Check if the package can use Canada post.
         *
         * @param array $package Cart package.
         *
         * @return bool
         */
        public function is_available($package)
        {
        }
        /**
         * Initialize settings
         *
         * @version 2.5.0
         * @since 2.5.0
         * @return void
         */
        private function set_settings()
        {
        }
        /**
         * Initiation function.
         *
         * @return void
         */
        private function init()
        {
        }
        /**
         * Process settings on save
         *
         * @since 2.5.0
         * @version 2.5.0
         * @return void
         */
        public function process_admin_options()
        {
        }
        /**
         * Output a message or error.
         *
         * @param string $message Debug message.
         * @param array  $data Additional data for debugging.
         */
        public function debug($message, $data = array())
        {
        }
        /**
         * Disconnect the Canada Post account.
         *
         * Needs manage_options, the same as connecting an account.
         *
         * @return void
         */
        public function revoke_registration()
        {
        }
        /**
         * Show whether a Canada Post account is connected, above the settings.
         *
         * @return void
         */
        public function admin_options()
        {
        }
        /**
         * Generate services table HTML.
         *
         * @return string
         */
        public function generate_services_html()
        {
        }
        /**
         * Generate Flat Rate Box sizes HTML.
         *
         * @return string
         */
        public function generate_flat_rate_box_sizes_html()
        {
        }
        /**
         * Generate Box sizes HTML.
         *
         * @return string
         */
        public function generate_box_sizes_html()
        {
        }
        /**
         * Validating Box sizes value.
         *
         * @param mixed $key Field name or key.
         *
         * @return array
         */
        public function validate_box_sizes_field($key)
        {
        }
        /**
         * Validating Flat Rate Box sizes value.
         *
         * @param mixed $key Field name or key.
         *
         * @return array
         */
        public function validate_flat_rate_box_sizes_field($key)
        {
        }
        /**
         * Validating services field value function.
         *
         * @param mixed $key Field name or key.
         *
         * @return array
         */
        public function validate_services_field($key)
        {
        }
        /**
         * Clear transient.
         *
         * @return void
         */
        public function clear_transients()
        {
        }
        /**
         * Initialize form fields.
         *
         * @return void
         */
        public function init_form_fields()
        {
        }
        /**
         * Convert XML string to an array.
         *
         * @param string $xml_string XML string to convert.
         * @return array Converted array.
         */
        private function convert_xml_string_to_array($xml_string)
        {
        }
        /**
         * Parse a rate response body as a price-quotes document.
         *
         * @param string $response Response body.
         * @return SimpleXMLElement|null The price-quotes element, or null when the body is not a price-quotes document with at least one quote.
         */
        private function parse_price_quotes($response)
        {
        }
        /**
         * Get the first error from a Canada Post messages document, such as the
         * reply to a request with bad credentials.
         *
         * @param string $response Response body.
         * @return array The error 'code' and 'description', both empty when the body is not a messages document.
         */
        private function get_response_error($response)
        {
        }
        /**
         * Log a rate request that gave no usable quotes, or a cart refused by a work
         * limit, at most once an hour per reason, so the merchant can see why rates
         * are missing without Debug Mode.
         * Never pass the response body or the request headers.
         *
         * @param string $reason  Throttle key, such as the HTTP status.
         * @param string $message What went wrong.
         */
        private function log_rate_failure($reason, $message)
        {
        }
        /**
         * Read an amount from a price-quotes element.
         *
         * @param SimpleXMLElement $node Element holding the amount.
         * @return float|null The amount, or null when it is not a finite number.
         */
        private function get_quote_amount($node)
        {
        }
        /**
         * Get the cost of a price quote: the 'due' cost, or the 'base' cost plus
         * adjustments, depending on the Rate Cost setting.
         *
         * @param SimpleXMLElement $quote A price-quote element.
         * @return float|null The cost, or null when an amount is missing, not a number, or the cost is negative.
         */
        private function get_quote_cost($quote)
        {
        }
        /**
         * Calculate shipping rate function.
         *
         * @param array $package Cart package.
         * @return void
         */
        public function calculate_shipping($package = array())
        {
        }
        /**
         * Get the price quotes for one rate request, from the cache or from Canada Post.
         *
         * @since 3.3.8
         *
         * @param string $transient Name of the transient that caches the quotes for this request.
         * @param string $request   Request XML.
         * @param array  $headers   Request headers.
         *
         * @return SimpleXMLElement|null|false The price-quotes document, null when the reply has
         *                                     no usable quotes or Canada Post rejected the same
         *                                     request a short time ago, or false when the request failed.
         */
        private function fetch_price_quotes($transient, $request, $headers)
        {
        }
        /**
         * Count the units to ship in a package.
         *
         * Each cart line counts its quantity rounded up, as the per-item parcels do.
         *
         * @since 3.3.8
         *
         * @param array $package Package to ship.
         *
         * @return float Number of units. A float, so a very large quantity cannot overflow.
         */
        public function get_package_units($package)
        {
        }
        /**
         * Get the maximum number of units one Canada Post quote calculates rates for.
         *
         * @since 3.3.8
         *
         * @param array $package Package to ship.
         *
         * @return int
         */
        public function get_max_cart_units($package)
        {
        }
        /**
         * Get the maximum number of parcels one Canada Post calculation sends for quoting.
         *
         * @since 3.3.8
         *
         * @param array $package Package to ship.
         *
         * @return int
         */
        public function get_max_packages($package)
        {
        }
        /**
         * Turn a filtered work limit into a positive integer.
         *
         * A callback that forgets to return a value must not set the limit to 0 and
         * refuse every cart, so anything that is not a positive number keeps the default.
         *
         * @param mixed $limit         Filtered limit.
         * @param int   $default_limit Limit to use when the filtered value is not valid.
         *
         * @return int
         */
        private function sanitize_work_limit($limit, $default_limit)
        {
        }
        /**
         * Check a parcel count against the parcel limit of the current calculation.
         *
         * @param int|float $package_count Number of parcels. A float, so a very large count cannot overflow.
         *
         * @return bool True when the count is over the limit.
         */
        private function exceeds_max_packages($package_count)
        {
        }
        /**
         * Calculate lettermail rates.
         *
         * @param array $package    Cart package.
         * @param bool  $registered Registered service or not.
         *
         * @return array|false
         */
        public function calculate_lettermail_rate($package, $registered = \false)
        {
        }
        /**
         * Calculate flat rate.
         *
         * @param array $package Cart package.
         *
         * @return array|false
         */
        public function calculate_flat_rate($package)
        {
        }
        /**
         * Prepare the shipping rate.
         *
         * @param mixed $rate_code Rate code.
         * @param mixed $rate_id Rate ID.
         * @param mixed $rate_name Rate name.
         * @param mixed $rate_cost Rate cost.
         *
         * @return void
         */
        private function prepare_rate($rate_code, $rate_id, $rate_name, $rate_cost)
        {
        }
        /**
         * Sorting the rates.
         *
         * @param mixed $a First rate to be sorted.
         * @param mixed $b Second rate to be sorted.
         *
         * @return int
         */
        public function sort_rates($a, $b)
        {
        }
        /**
         * Get request header for calling API.
         *
         * @return array
         */
        private function get_request_header()
        {
        }
        /**
         * Generate request from cart package.
         *
         * @param mixed $package Cart package.
         *
         * @return string XML request.
         */
        private function get_request($package)
        {
        }
        /**
         * Since Apple/Google Pay are using asterisk (*) to replace some of the postal code for security reason,
         * we will need to replace the missing/replaced character.
         * And Canada postal code is using an alphabet-numeric-alphabet-numeric-alphabet-numeric (A1A1A1) format
         * in order to be validated.
         * e.g. we need to change M4C *** into M4C 1A1 in order to be valid.
         * This method will try to replace the missing/replaced character in canada post code into something valid.
         *
         * @param string $postcode Canada postal code.
         */
        public function ca_postal_code_replacement($postcode)
        {
        }
        /**
         * Get request based on the packing method.
         *
         * @param array $package Cart package.
         *
         * @return string[]
         */
        private function get_package_requests($package)
        {
        }
        /**
         * Generate XML per package item.
         *
         * @param array $package Cart package.
         *
         * @return string[]
         */
        private function per_item_shipping($package)
        {
        }
        /**
         * Generate XML for "weight only" packing method.
         *
         * @param array $package Cart package.
         *
         * @return string[]
         */
        private function weight_only_shipping($package)
        {
        }
        /**
         * Get the most one parcel may weigh with the "weight only" packing method, in kg.
         *
         * Uses the Maximum weight setting, capped at the Canada Post parcel maximum.
         * A setting that rounds to 0 g or less means the Canada Post maximum.
         *
         * @return float
         */
        private function get_weight_only_parcel_limit(): float
        {
        }
        /**
         * Get a weight and a parcel limit in the whole grams that the weight split uses.
         *
         * @param float $weight Total weight, in kg.
         * @param float $limit  Most one parcel may weigh, in kg.
         *
         * @return int[] The weight and the limit, in grams. The limit is at least 1 g.
         */
        private function get_weight_split_grams(float $weight, float $limit): array
        {
        }
        /**
         * Count the parcels that split_weight_into_parcels() makes, without building them.
         *
         * @param float $weight Total weight, in kg.
         * @param float $limit  Most one parcel may weigh, in kg.
         *
         * @return int|float Number of parcels. A float when the weight is too large for an int.
         */
        private function count_weight_parcels(float $weight, float $limit)
        {
        }
        /**
         * Split a weight into parcels of at most the given limit.
         *
         * Full parcels of the limit come first, then one parcel for the rest. The split is done
         * in whole grams, so the parcels add up to the weight (rounded to the gram).
         *
         * @param float $weight Total weight, in kg.
         * @param float $limit  Most one parcel may weigh, in kg. Must be at least 0.001.
         *
         * @return float[] Parcel weights, in kg.
         */
        private function split_weight_into_parcels(float $weight, float $limit): array
        {
        }
        /**
         * Generate XML when using Box packing method.
         *
         * @param array $package Cart package.
         *
         * @return string[]
         */
        private function box_shipping($package)
        {
        }
        /**
         * Extract the packed box dimensions and weights if available and return in an array.
         *
         * @param array $package_requests The package requests.
         *
         * @return array|false
         */
        private function maybe_get_packed_box_details($package_requests)
        {
        }
        /**
         * Get the meta data label of a parcel, for example "Package 3".
         *
         * @param int|string $index Parcel number, starting at 1.
         *
         * @return string
         */
        private function get_package_number_label($index)
        {
        }
        /**
         * If the box packer library option is not yet set and there are existing
         * Canada Post shipping method instances, we can assume that this is not a
         * new/fresh installation of the Canada Post plugin,
         * so we should default to 'original'
         *
         * If the box packer library option is not set and there are no
         * Canada Post shipping method instances, then this is likely a new
         * installation of the Canada Post plugin,
         * so we should default to 'dvdoug'
         *
         * @return string
         */
        public function get_default_box_packer_library(): string
        {
        }
        /**
         * Helper method to get the number of Canada Post method instances.
         *
         * @return int The number of Canada Post method instances
         */
        public function instance_count(): int
        {
        }
        /**
         * Helper method to check if there are existing Canada Post method instances.
         *
         * @return bool
         */
        public function instances_exist(): bool
        {
        }
        /**
         * Check if flat rate services are enabled.
         *
         * @return bool
         */
        public function is_flat_rate_enabled(): bool
        {
        }
        /**
         * Check if flat rate services are available for the given package.
         * Flat rates are only available for packages destined for Canada.
         *
         * @param array $package The package to check.
         * @return bool
         */
        public function is_flat_rate_available_for_package(array $package): bool
        {
        }
        /**
         * Get a non-secret snapshot of initialized method configuration.
         *
         * Raw carrier credentials, account identifiers, customer numbers, and
         * contract numbers must never be returned from this method.
         *
         * @return array
         */
        public function get_configuration_snapshot()
        {
        }
        /**
         * Check that a product measurement (a dimension or weight) reads as a positive number.
         *
         * Product getters can return non-numeric values: the product form saves
         * values like "12-" or "-" as typed, and meta written directly or changed
         * by a `woocommerce_product_get_*` filter bypasses the setters entirely.
         * Passed on as strings, such values make wc_get_dimension(), round() and
         * the box packer throw a TypeError on PHP 8.
         *
         * The value is read the way wc_get_weight() reads it, with a float cast,
         * so "12-" still counts as 12 like it always has, while "-", "." and
         * other values that cast to 0 or less count as missing. Callers must use
         * the cast value, not the raw one.
         *
         * @param mixed $value Measurement as returned by the product getter.
         *
         * @return bool
         */
        private function is_valid_measurement($value): bool
        {
        }
        /**
         * Get a product's length, height and width as floats, in the store's dimension unit.
         *
         * @param WC_Product $product Product.
         *
         * @return float[]|null Length, height and width, or null if any of them is missing or invalid.
         */
        private function get_product_dimensions($product): ?array
        {
        }
        /**
         * Get the first shippable product in a package that is missing a dimension or its weight.
         *
         * @param array $package Cart package.
         *
         * @return int Product ID, or 0 if every shippable product has its dimensions and weight.
         */
        private function get_incomplete_product_id(array $package): int
        {
        }
        /**
         * How long a Canada Post rate quote is cached, in seconds.
         *
         * @return int Seconds; 0 means quotes are not cached.
         */
        private function get_quote_cache_expiration(): int
        {
        }
        /**
         * How long a rate request that Canada Post rejected is not sent again, in seconds.
         *
         * @return int Seconds; 0 means a rejected request is sent again every time.
         */
        private function get_rejected_request_expiration(): int
        {
        }
        /**
         * Format box measurements to given precision.
         *
         * @param  int|float|string $value    Measurement.
         * @param  int              $decimals Precision.
         *
         * @return void
         */
        public function output_formatted_box_measurements($value, $decimals = 2)
        {
        }
    }
}
namespace {
    /**
     * Plugin activation check
     */
    function wc_canada_post_activation_check()
    {
    }
    \define('WC_CANADA_POST_VERSION', '3.3.8');
    /**
     * Initialize plugin.
     */
    function wc_shipping_canada_post_init()
    {
    }
}