<?php
/**
 * Generated stub declarations for woocommerce-shipping-purolator 4.0.0.
 * @see https://github.com/woocommerce/php-stubs
 */

/**
 * Structured activity log for the Purolator hub Logs tab.
 */
class WC_Shipping_Purolator_Activity_Logs
{
    const OPTION_KEY = 'wc_purolator_activity_log';
    const MAX_ENTRIES = 2000;
    const USER_META_PP = 'wc_purolator_logs_per_page';
    /**
     * @return void
     */
    public static function init()
    {
    }
    /**
     * Append an activity row.
     *
     * @param string               $event   Event slug.
     * @param string               $outcome success|error|warning|info.
     * @param string               $message Summary.
     * @param array<string,mixed>  $args    Optional process, tag, detail, order_id.
     * @return void
     */
    public static function log($event, $outcome, $message, $args = array())
    {
    }
    /**
     * @param string $event Event slug.
     * @return string
     */
    private static function tag_for_event($event)
    {
    }
    /**
     * @return array<int,array<string,mixed>>
     */
    public static function get_entries()
    {
    }
    /**
     * @return array<string,string>
     */
    public static function event_types()
    {
    }
    /**
     * @return array<string,string>
     */
    public static function outcome_options()
    {
    }
    /**
     * @return array<string,array{label:string,tone:string}>
     */
    public static function tags()
    {
    }
    /**
     * @return array<string,mixed>
     */
    public static function filters_from_request()
    {
    }
    /**
     * @return int
     */
    public static function per_page_from_request()
    {
    }
    /**
     * @param array $entry Entry.
     * @param array $filters Filters.
     * @return bool
     */
    public static function entry_matches($entry, $filters)
    {
    }
    /**
     * @return string
     */
    public static function logs_url($args = array())
    {
    }
    /**
     * @return void
     */
    public static function handle_export()
    {
    }
    /**
     * @return void
     */
    public static function handle_clear()
    {
    }
    /**
     * Render the Logs panel (MYOB Activity log structure).
     *
     * @return void
     */
    public static function render()
    {
    }
    /**
     * Plain-English headline for Dashboard realtime strip.
     *
     * @param array<string,mixed> $entry Log entry.
     * @return string
     */
    public static function format_realtime_plain_text(array $entry)
    {
    }
    /**
     * @param string $text Text.
     * @return string
     */
    private static function truncate_realtime_text($text)
    {
    }
    /**
     * Natural-language summary for recent Purolator activity.
     *
     * @param array<int,array<string,mixed>> $window Entries in the active window.
     * @param bool                           $use_recent Whether window is shorter than a day.
     * @param bool                           $in_mins    Whether window is “last few minutes”.
     * @return string
     */
    public static function build_realtime_summary(array $window, $use_recent = \false, $in_mins = \false)
    {
    }
    /**
     * Items + summary for Dashboard realtime strip / AJAX poll.
     *
     * @param int $limit Max rotating items.
     * @return array{items:array<int,array<string,mixed>>,summary:string,total:int}
     */
    public static function get_realtime_items($limit = 12)
    {
    }
    /**
     * AJAX poll for Dashboard realtime strip.
     *
     * @return void
     */
    public static function ajax_realtime_activity()
    {
    }
    /**
     * Dashboard “Real time activity” strip (under page header / above charts).
     *
     * @param string|null $summary Optional summary override.
     * @return void
     */
    public static function render_realtime_line($summary = \null)
    {
    }
}
/**
 * Shipping → Purolator hub (also mirrored from WooCommerce LH via redirect).
 */
class WC_Shipping_Purolator_Admin_Hub
{
    const PAGE_SLUG = 'wc-purolator';
    /**
     * Option keys mirrored to both global and selected instance settings.
     *
     * @return array<int,string>
     */
    public static function global_mirror_keys()
    {
    }
    /**
     * Overlay account/origin keys from the pre-hub global option when the
     * selected zone instance has not stored them yet (typical 3.3.x store).
     *
     * @param array $settings Instance settings.
     * @return array
     */
    public static function overlay_global_mirror_settings($settings)
    {
    }
    /**
     * Canonical hub URL under Shipping settings.
     *
     * @param array $args Extra query args (puro_tab, puro_instance_id, filters…).
     * @return string
     */
    public static function get_hub_url($args = array())
    {
    }
    /**
     * @return void
     */
    public static function init()
    {
    }
    /**
     * LH WooCommerce → Purolator (redirects to Shipping → Purolator).
     *
     * @return void
     */
    public static function register_menu()
    {
    }
    /**
     * Redirect legacy hub / shipments / RA slugs to Shipping → Purolator.
     *
     * @return void
     */
    public static function maybe_redirect_legacy_pages()
    {
    }
    /**
     * @param string $hook_suffix Hook.
     * @return void
     */
    public static function enqueue_assets($hook_suffix)
    {
    }
    /**
     * Save multi-origin warehouse list from Connection tab.
     *
     * @return void
     */
    public static function maybe_handle_origins_save()
    {
    }
    /**
     * AJAX: live Validate + GetFullEstimate probe.
     *
     * @return void
     */
    public static function ajax_test_connection()
    {
    }
    /**
     * Download catalog readiness CSV.
     *
     * @return void
     */
    public static function ajax_catalog_csv()
    {
    }
    /**
     * Discover Purolator shipping method instances.
     *
     * @return array<int,array{instance_id:int,title:string,zone:string}>
     */
    public static function get_purolator_instances()
    {
    }
    /**
     * Field buckets for Settings sub-nav (same option keys as shipping method).
     *
     * @return array<string,array<int,string>>
     */
    public static function settings_buckets()
    {
    }
    /**
     * Preset templates for delivery date display next to checkout rates.
     * Values are sprintf templates; %s is replaced with the formatted date.
     *
     * @return array<string,string>
     */
    public static function delivery_date_display_options()
    {
    }
    /**
     * Preset PHP date formats for delivery date display.
     *
     * @return array<string,string>
     */
    public static function delivery_date_format_options()
    {
    }
    /**
     * Field labels for hub settings forms (simple fields only).
     *
     * @return array<string,array{label:string,type:string,desc?:string,options?:array,maxlength?:int,id?:string}>
     */
    public static function field_meta()
    {
    }
    /**
     * Persist one settings bucket from the current request ($_POST).
     *
     * Shared by full-page Save and AJAX autosave.
     *
     * @param int    $instance_id Instance ID.
     * @param string $bucket      Bucket key.
     * @return array{ok:bool,instance_id:int,bucket:string,changed:array<int,string>,diffs:array<int,array>,summary:string,message:string}
     */
    public static function save_settings_bucket_from_request($instance_id, $bucket)
    {
    }
    /**
     * AJAX autosave for hub settings buckets (MYOB-style).
     *
     * @return void
     */
    public static function ajax_autosave_settings()
    {
    }
    /**
     * @return void
     */
    public static function maybe_handle_settings_save()
    {
    }
    /**
     * Whether a settings change should be written to the activity log.
     *
     * Checkbox and secret fields that display the same value (Off → Off, •••• → ••••)
     * are saved but not logged.
     *
     * @param string              $key   Setting key.
     * @param mixed               $old   Previous value.
     * @param mixed               $new   New value.
     * @param array<string,array> $meta  Field meta map.
     * @return bool
     */
    public static function setting_change_is_loggable($key, $old, $new, $meta)
    {
    }
    /**
     * API key fields that must not be written to logs or CSV exports.
     *
     * @param string $key Setting key.
     * @return bool
     */
    public static function is_secret_setting_key($key)
    {
    }
    /**
     * Build one old→new settings diff for activity logs.
     *
     * @param string               $key   Setting key.
     * @param mixed                $old   Previous value.
     * @param mixed                $new   New value.
     * @param array<string,array>  $meta  Field meta map.
     * @return array{key:string,label:string,old:string,new:string}
     */
    public static function build_setting_diff_entry($key, $old, $new, $meta)
    {
    }
    /**
     * Human-readable value for settings activity logs (passwords masked).
     *
     * @param string              $key   Setting key.
     * @param mixed               $value Raw value.
     * @param array<string,array> $meta  Field meta map.
     * @return string
     */
    public static function format_setting_log_value($key, $value, $meta)
    {
    }
    /**
     * Compact services matrix for logs.
     *
     * @param mixed $value Services setting.
     * @return string
     */
    private static function summarize_services_log_value($value)
    {
    }
    /**
     * @param int    $instance_id Instance.
     * @param string $bucket Bucket key.
     * @return void
     */
    public static function render_settings_bucket($instance_id, $bucket)
    {
    }
    /**
     * Multi-warehouse origins list (labels use selected origin; rates use primary/instance origin).
     *
     * @param int $instance_id Instance.
     * @return void
     */
    public static function render_origins_manager($instance_id)
    {
    }
    /**
     * Boxes + services matrices from the shipping method (same option keys).
     *
     * @param int $instance_id Instance.
     * @return void
     */
    public static function render_packing_complex_fields($instance_id)
    {
    }
    /**
     * Balanced two-column field tables.
     *
     * @param array $fields Field meta keyed by option key.
     * @param array $settings Current values.
     * @param int   $instance_id Instance (for complex field renderers).
     * @return void
     */
    public static function render_two_col_fields($fields, $settings, $instance_id = 0)
    {
    }
    /**
     * @param string $key Field key.
     * @param array  $field Meta.
     * @param array  $settings Values.
     * @return void
     */
    /**
     * WooCommerce help tip HTML when tip copy is set.
     *
     * @param array $field Field meta.
     * @return void
     */
    private static function render_field_tip($field)
    {
    }
    private static function render_field_row($key, $field, $settings)
    {
    }
    /**
     * Dashboard / health data from first (or selected) instance.
     *
     * @param int $instance_id Instance.
     * @return array
     */
    public static function get_status_data($instance_id)
    {
    }
    /**
     * @return void
     */
    public static function render_page()
    {
    }
    /**
     * Render hub inside Shipping → section=purolator (closes WC mainform to avoid nested forms).
     *
     * @return void
     */
    public static function render_embedded_in_shipping_section()
    {
    }
    /**
     * Bulk open/create labels from Shipments report checkboxes.
     *
     * @return void
     */
    public static function maybe_handle_shipments_bulk()
    {
    }
    /**
     * Schedule pickup from hub Pickups tab.
     *
     * @return void
     */
    public static function maybe_handle_pickup_schedule()
    {
    }
    /**
     * Pickups settings + schedule form.
     *
     * @param int $instance_id Instance.
     * @return void
     */
    public static function render_pickups_panel($instance_id)
    {
    }
    /**
     * Render shipments panel content (reuse report list table).
     *
     * @return void
     */
    /**
     * Renewal Queue hub tab.
     *
     * @return void
     */
    public static function render_renewal_queue_panel()
    {
    }
    /**
     * Batch fulfillment hub tab.
     *
     * @return void
     */
    public static function render_batch_fulfillment_panel()
    {
    }
    /**
     * Document archive hub tab.
     *
     * @return void
     */
    public static function render_document_archive_panel()
    {
    }
    public static function render_shipments_panel()
    {
    }
}
/**
 * Class WC_Shipping_Purolator_Ajax
 */
class WC_Shipping_Purolator_Ajax
{
    /**
     * Constructor
     *
     * @since 2.4.0
     * @version 2.4.0
     */
    public function __construct()
    {
    }
    /**
     * Validate nonce for frontend/public AJAX requests.
     *
     * @since 3.3.3
     * @return bool
     */
    private function validate_public_ajax_nonce()
    {
    }
    /**
     * Clear Purolator shipping cache to force recalculation
     *
     * @since 2.4.0
     * @param bool $clear_global_transients Whether to clear global Purolator transients.
     * @return void
     */
    private function clear_purolator_shipping_cache($clear_global_transients = \false)
    {
    }
    /**
     * AJAX handler to refresh Purolator shipping rates
     *
     * @since 2.4.0
     * @return void
     */
    public function refresh_shipping_rates()
    {
    }
    /**
     * Handle add to cart event - clear cache to trigger Purolator recalculation
     *
     * @since 2.4.0
     * @param string $cart_item_key Cart item key.
     * @param int    $product_id Product ID.
     * @param int    $quantity Quantity.
     * @param int    $variation_id Variation ID.
     * @param array  $variation Variation data.
     * @param array  $cart_item_data Cart item data.
     * @return void
     */
    public function on_add_to_cart($cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data)
    {
    }
    /**
     * Handle cart changes (item removed, quantity updated, item restored)
     *
     * @since 2.4.0
     * @return void
     */
    public function on_cart_changed()
    {
    }
    /**
     * Get and print the Purolator label
     *
     * @access public
     * @return void
     */
    public function get_label()
    {
    }
    /**
     * Open the stored commercial invoice.
     */
    public function get_commercial_invoice()
    {
    }
    /**
     * Admin: create return label for an order.
     *
     * @return void
     */
    public function create_return_label()
    {
    }
    /**
     * Admin: schedule Purolator pickup for an order / account.
     *
     * @return void
     */
    public function schedule_pickup()
    {
    }
    /**
     * Create or fetch a Purolator label for an order.
     *
     * @param int  $order_id Order ID.
     * @param bool $force    When true (admin bulk / manual), allow create even if Auto Create Label is off.
     * @return array{errors:array,label_url:string,notices?:array,commercial_invoice_url?:string}
     */
    public function process_label($order_id, $force = \false)
    {
    }
    public function process_documents()
    {
    }
    /**
     * Get the tracking
     *
     * @access public
     * @return void
     */
    public function render_get_tracking()
    {
    }
    /**
     * Void the shipment
     *
     * @access public
     * @return void
     */
    public function render_void_shipment()
    {
    }
    /**
     * Handle Adding product via AJAX on Single product page
     *
     * @access public
     * @since 3.3.1
     */
    public function handle_single_product_ajax_add_to_cart()
    {
    }
}
/**
 * Preflight + batch label creation from admin hub.
 */
class WC_Shipping_Purolator_Batch_Fulfillment
{
    /**
     * @return void
     */
    public static function init()
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return array{state:string,reason:string}
     */
    public static function preflight_order($order)
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return bool
     */
    public static function order_already_has_label($order)
    {
    }
    /**
     * @param int $limit Max rows.
     * @return array<int,array<string,mixed>>
     */
    public static function get_processing_rows($limit = 50)
    {
    }
    /**
     * @return void
     */
    public static function handle_batch_create()
    {
    }
    /**
     * @return void
     */
    public static function render_batch_panel()
    {
    }
}
/**
 * WC_Shipping_Purolator class deprecated.
 *
 * This class serves only WC < 2.6 and will be removed by WC 3.1
 *
 */
class WC_Shipping_Purolator extends \WC_Shipping_Method
{
    // Estimating WSDL and URL's
    public $soap_dev_location = 'https://devwebservices.purolator.com/PWS/V1/Estimating/EstimatingService.asmx';
    public $soap_prod_location = 'https://webservices.purolator.com/PWS/V1/Estimating/EstimatingService.asmx';
    public $wsdl_dev_path = 'wsdl/ws_estimate/Development/EstimatingService.wsdl';
    public $wsdl_prod_path = 'wsdl/ws_estimate/Production/EstimatingService.wsdl';
    // Availability WSDL and URL's
    public $soap_availability_dev_location = 'https://devwebservices.purolator.com/PWS/V1/ServiceAvailability/ServiceAvailabilityService.asmx';
    public $soap_availability_prod_location = 'https://webservices.purolator.com/PWS/V1/ServiceAvailability/ServiceAvailabilityService.asmx';
    public $wsdl_availability_dev_path = 'wsdl/ws_availability/Development/ServiceAvailabilityService.wsdl';
    public $wsdl_availability_prod_path = 'wsdl/ws_availability/Production/ServiceAvailabilityService.wsdl';
    // Shipment WSDL and URL's
    public $soap_shipment_dev_location = 'https://devwebservices.purolator.com/PWS/V1/Shipping/ShippingService.asmx';
    public $soap_shipment_prod_location = 'https://webservices.purolator.com/PWS/V1/Shipping/ShippingService.asmx';
    public $wsdl_shipment_dev_path = 'wsdl/ws_shipment/Development/ShippingService.wsdl';
    public $wsdl_shipment_prod_path = 'wsdl/ws_shipment/Production/ShippingService.wsdl';
    // Shipment WSDL and URL's
    public $soap_getdocuments_dev_location = 'https://devwebservices.purolator.com/PWS/V1/ShippingDocuments/ShippingDocumentsService.asmx';
    public $soap_getdocuments_prod_location = 'https://webservices.purolator.com/PWS/V1/ShippingDocuments/ShippingDocumentsService.asmx';
    public $wsdl_getdocuments_dev_path = 'wsdl/ws_getdocuments/Development/ShippingDocumentsService.wsdl';
    public $wsdl_getdocuments_prod_path = 'wsdl/ws_getdocuments/Production/ShippingDocumentsService.wsdl';
    // Tracking WSDL and URL's
    public $soap_tracking_dev_location = 'https://devwebservices.purolator.com/PWS/V1/Tracking/TrackingService.asmx';
    public $soap_tracking_prod_location = 'https://webservices.purolator.com/PWS/V1/Tracking/TrackingService.asmx';
    public $wsdl_tracking_dev_path = 'wsdl/ws_tracking/Development/TrackingService.wsdl';
    public $wsdl_tracking_prod_path = 'wsdl/ws_tracking/Production/TrackingService.wsdl';
    // Purolator URL
    public $uri = 'http://purolator.com/pws/datatypes/v1';
    public $class_path;
    private $key = '';
    private $pass = '';
    private $request;
    private $soap_extension = \false;
    private $boxes;
    private $total_weight = 0;
    private $total_count = 0;
    private $pieces_information;
    public $contact_name;
    public $company_name;
    public $department;
    public $origin_street_number;
    public $origin_street_name;
    public $origin_city;
    public $origin_province;
    public $origin_postalcode;
    public $origin_country;
    public $country_code;
    public $area_code;
    public $phone_number;
    public $fee_to_ship;
    public $production_key;
    public $pay_shipping_amount;
    public $production_pass;
    public $development_key;
    public $development_pass;
    public $billing_account;
    public $use_account_rates;
    public $shipping_methods;
    public $multiple_rates;
    public $debug;
    public $soap_method;
    public $test_mode;
    public $show_date;
    public $declare_value;
    public $need_signature;
    public $handling_time;
    public $delivery_date_sprint;
    public $delivery_date_format;
    public $packing_method;
    public $printer_type;
    public $auto_create_label;
    public $max_weight;
    public $soap_location;
    public $wsdl_path;
    public $soap_availability_location;
    public $wsdl_availability_path;
    public $soap_shipment_location;
    public $wsdl_shipment_path;
    public $soap_getdocuments_location;
    public $wsdl_getdocuments_path;
    public $soap_tracking_location;
    public $wsdl_tracking_path;
    public $shipping_type;
    public $countries;
    public $street_number;
    public $street_name;
    public function __construct()
    {
    }
    public function admin_scripts()
    {
    }
    /**
     * Display a notice if we don't have a origin city or province selected.
     *
     * @return void
     */
    public function check_notices()
    {
    }
    private function add_notice($message, $notice_type = 'notice')
    {
    }
    public function add_order_actions($actions, $the_order)
    {
    }
    public function email_order_meta_keys($show_fields, $sent_to_admin)
    {
    }
    public function order_status_onhold($order_id)
    {
    }
    public function admin_order_totals_after_shipping($order_id)
    {
    }
    public function product_data_panels()
    {
    }
    public function product_data_tabs($tabs)
    {
    }
    /**
     * Initialise Gateway Settings Form Fields
     */
    function init_form_fields()
    {
    }
    function create_soap_client($wsdl, $location, $ref = 'Shipping', $version = '1.3')
    {
    }
    /**
     * Get shipping quotes based on change of shipping address.
     *
     * @param array $package Package data.
     * @return void
     */
    function calculate_shipping($package = array())
    {
    }
    private function insert_ns($request)
    {
    }
    /**
     * Validate address using Purolator address verification.
     *
     * @access public
     * @param array $address Address data.
     * @return array
     */
    public function validate_address($address)
    {
    }
    /**
     * Send request and retrieve the result.
     */
    function get_shipping_request($package)
    {
    }
    function make_the_call($client, $request, $i = 1)
    {
    }
    /**
     * Send request and retrieve the result.
     */
    function create_shipment($order)
    {
    }
    public function get_documents($shipment_pin)
    {
    }
    public function get_tracking($tracking_number)
    {
    }
    function add_this_estimate($estimate)
    {
    }
    function addDays($timestamp, $days, $skipdays = \null, $skipdates = \null)
    {
    }
    /**
     * Shipping method available condition:
     * 1. Set to yes
     * 2. Origin country is CA
     * 3. Destination country is in the list
     *
     * @param array $package Shipping package data.
     * @return bool
     */
    function is_available($package)
    {
    }
    function admin_options()
    {
    }
    /**
     * get_request function.
     *
     * @access private
     * @return void
     */
    private function set_package_requests($package, $request)
    {
    }
    /**
     * per_item_shipping function.
     *
     * @access private
     * @param mixed $package
     * @return void
     */
    private function per_item_shipping($package, $request)
    {
    }
    /**
     * box_shipping function.
     *
     * @access private
     * @param mixed $package
     * @return void
     */
    private function box_shipping($package, $request)
    {
    }
    /**
     * weight_only_shipping function.
     *
     * @access privatemail
     * @param mixed $package
     * @return void
     */
    private function weight_only_shipping($package, $request)
    {
    }
    /**
     * Generate Multiselect HTML.
     *
     * @access public
     * @param mixed $key
     * @param mixed $data
     * @since 1.0.0
     * @return string
     */
    function generate_multiselect_html($key, $data)
    {
    }
    /**
     * generate_box_packing_html function.
     *
     * @access public
     * @return void
     */
    public function generate_box_packing_html()
    {
    }
    /**
     * validate_box_packing_field function.
     *
     * @access public
     * @param mixed $key
     * @return void
     */
    public function validate_box_packing_field($key)
    {
    }
    public function object_to_xml($obj, $uri, $request = 'GetFullEstimateRequest', $version = '1.3')
    {
    }
    public function generate_xml_from_array($obj, $node_name = '')
    {
    }
    public function object_to_array($d)
    {
    }
    /**
     * Get order property with compatibility check on order getter introduced
     * in WC 3.0.
     *
     * @since 2.4.0
     *
     * @param WC_Order $order Order object.
     * @param string   $prop  Property name.
     *
     * @return mixed Property value
     */
    public static function get_order_prop($order, $prop)
    {
    }
    public function process_label($order_id)
    {
    }
    /**
     * Get and print the Purolator label
     *
     * @access public
     * @return void
     */
    public function get_label()
    {
    }
    public function process_documents()
    {
    }
    public function void_shipment($tracking_number)
    {
    }
}
/**
 * Shared diagnostics helpers (additive — does not change rate math).
 */
class WC_Shipping_Purolator_Diagnostics
{
    const LAST_FAILURE_OPTION = 'wc_purolator_last_rate_failure';
    const ORIGINS_OPTION = 'wc_purolator_ship_origins';
    /**
     * Map Purolator / local failure codes to plain-English tips.
     *
     * @param string $code Error or local code.
     * @param string $description API description.
     * @return string
     */
    public static function tip_for_code($code, $description = '')
    {
    }
    /**
     * Persist last rate failure for Health / diagnostics copy.
     *
     * @param array<string,mixed> $payload Failure payload.
     * @return void
     */
    public static function store_last_failure($payload)
    {
    }
    /**
     * @return array<string,mixed>
     */
    public static function get_last_failure()
    {
    }
    /**
     * Drop the stored failure so a later successful connection test does not keep the old tip.
     *
     * @return void
     */
    public static function clear_last_failure()
    {
    }
    /**
     * Build detail JSON for activity logs.
     *
     * @param array<string,mixed> $extra Extra fields.
     * @return string
     */
    public static function failure_detail_json($extra = array())
    {
    }
    /**
     * Catalog readiness summary for Health.
     *
     * @param int $limit Max products to scan.
     * @return array{total:int,missing_weight:int,missing_dimensions:int,gaps:array<int,array>}
     */
    public static function catalog_readiness($limit = 200)
    {
    }
    /**
     * Ship-from origins list.
     *
     * @return array<int,array<string,string>>
     */
    public static function get_origins()
    {
    }
    /**
     * @param array<int,array<string,string>> $origins Origins.
     * @return void
     */
    public static function save_origins($origins)
    {
    }
    /**
     * @param string $origin_id Origin id.
     * @return array<string,string>|null
     */
    public static function get_origin($origin_id)
    {
    }
    /**
     * Oversized courier guard (approx Purolator parcel limits).
     *
     * @param float $weight_lb Weight lb.
     * @param float $l Length in.
     * @param float $w Width in.
     * @param float $h Height in.
     * @return array{ok:bool,tip:string}
     */
    public static function check_courier_limits($weight_lb, $l = 0, $w = 0, $h = 0)
    {
    }
    /**
     * Diagnostics blob for “copy diagnostics”.
     *
     * @param int $instance_id Instance.
     * @return array<string,mixed>
     */
    public static function build_diagnostics_blob($instance_id)
    {
    }
}
/**
 * Download, store, reprint, and purge archived label PDFs.
 */
class WC_Shipping_Purolator_Document_Archive
{
    const META_ARCHIVE = '_puro_label_archive';
    const CRON_PURGE = 'puro_purge_label_archive';
    /**
     * @return void
     */
    public static function init()
    {
    }
    /**
     * @return void
     */
    public static function maybe_schedule_purge()
    {
    }
    /**
     * Base directory under uploads.
     *
     * @return string
     */
    public static function get_archive_base_dir()
    {
    }
    /**
     * @param int $order_id Order ID.
     * @return string
     */
    public static function get_order_archive_dir($order_id)
    {
    }
    /**
     * @param int $instance_id Instance ID.
     * @return bool
     */
    public static function is_enabled_for_instance($instance_id)
    {
    }
    /**
     * @param int $instance_id Instance ID.
     * @return int
     */
    public static function get_retention_days($instance_id)
    {
    }
    /**
     * Persist label/invoice URLs after successful GetDocuments.
     *
     * @param int                 $order_id   Order ID.
     * @param int                 $instance_id Instance.
     * @param array<string,mixed> $documents  Document URLs from get_shipment_documents.
     * @return void
     */
    public static function maybe_archive_from_documents($order_id, $instance_id, $documents)
    {
    }
    /**
     * @param string $url  Remote URL.
     * @param string $dir  Directory.
     * @param string $type Document type slug.
     * @return string Local path or empty.
     */
    private static function download_to_dir($url, $dir, $type)
    {
    }
    /**
     * Prefer local archive when reprinting.
     *
     * @param int    $order_id Order ID.
     * @param string $prefer   label|invoice.
     * @return string|false Local path or false.
     */
    public static function get_local_path_for_reprint($order_id, $prefer = 'label')
    {
    }
    /**
     * Stream a local PDF to the browser.
     *
     * @param string $path File path.
     * @return void
     */
    public static function stream_local_pdf($path)
    {
    }
    /**
     * @return void
     */
    public static function purge_expired_files()
    {
    }
    /**
     * Archive browser for hub tab.
     *
     * @return void
     */
    public static function render_document_archive_panel()
    {
    }
}
class WC_Purolator_Order
{
    public function __construct()
    {
    }
    /**
     * @param array<string,string> $actions Bulk actions.
     * @return array<string,string>
     */
    public function register_bulk_actions($actions)
    {
    }
    /**
     * @param string        $redirect Redirect URL.
     * @param string        $action   Action key.
     * @param array<int>    $ids      Order IDs.
     * @return string
     */
    public function handle_bulk_actions($redirect, $action, $ids)
    {
    }
    /**
     * @return void
     */
    public function bulk_action_admin_notice()
    {
    }
    /**
     * Dedicated Purolator section on the order edit screen (full-width meta box).
     *
     * @return void
     */
    public function add_order_meta_box()
    {
    }
    /**
     * @param WP_Post|WC_Order $post_or_order Post or order.
     * @return void
     */
    public function render_order_meta_box($post_or_order)
    {
    }
    public function admin_scripts()
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return void
     */
    private function render_shipment_strip($order)
    {
    }
    /**
     * Optional ship-from origin for label CreateShipment.
     *
     * @param WC_Order $order Order.
     * @return void
     */
    private function render_ship_from_block($order)
    {
    }
    public function add_order_actions($actions, $the_order)
    {
    }
    /**
     * Compact signature decision (left column of Purolator section).
     *
     * @param WC_Order $order Order.
     * @return void
     */
    private function render_signature_decision_block($order)
    {
    }
    /**
     * Signature override controls (right column of Purolator section).
     *
     * @param WC_Order $order Order.
     * @return void
     */
    private function render_signature_override_block($order)
    {
    }
    public function purolator_override_toggle_js()
    {
    }
    public function save_signature_override($order_id)
    {
    }
    /**
     * @param mixed $value Raw meta.
     * @return string
     */
    private function format_signature_label($value)
    {
    }
    /**
     * @param mixed $value Raw yes/no-ish meta.
     * @return string
     */
    private function format_yes_no($value)
    {
    }
    /**
     * Explain why a commercial invoice was not created.
     *
     * The live product check is only for an order that has no shipment yet.
     * An existing label must not be described as blocked because product data changed later.
     *
     * @param int  $order_id Order ID.
     * @param bool $check_products Whether to inspect current product customs data.
     */
    private function render_customs_notice($order_id, $check_products = \false)
    {
    }
    /**
     * Admin URL for the commercial invoice, or an empty string.
     *
     * @param int   $order_id Order ID.
     * @param mixed $puro     Stored Purolator meta.
     * @return string
     */
    private function commercial_invoice_action_url($order_id, $puro)
    {
    }
    /**
     * Detect Purolator by shipping method_id (not display title).
     *
     * @param WC_Order|false $order Order object.
     * @return bool
     */
    private function order_has_purolator_method($order)
    {
    }
}
/**
 * Pickup scheduling helpers. Uses bundled Pickup WSDL + method credentials.
 */
class WC_Shipping_Purolator_Pickup
{
    const OPTION_LAST = 'wc_purolator_last_pickup';
    /**
     * @param WC_Shipping_Purolator $puro Method instance.
     * @param array                 $args Pickup args.
     * @return array{ok:bool,confirmation:string,errors:array<int,string>,raw:mixed}
     */
    public static function schedule($puro, $args = array())
    {
    }
    /**
     * @return array<string,mixed>
     */
    public static function get_last()
    {
    }
}
class WC_Shipping_Purolator_Privacy extends \WC_Abstract_Privacy
{
    /**
     * Constructor
     */
    public function __construct()
    {
    }
    /**
     * Returns a list of orders.
     *
     * @param string $email_address
     * @param int    $page
     *
     * @return array WP_Post
     */
    protected function get_puro_orders($email_address, $page)
    {
    }
    /**
     * Gets the message of the privacy to display.
     */
    public function get_privacy_message()
    {
    }
    /**
     * Handle exporting data for Orders.
     *
     * @param string $email_address E-mail address to export.
     * @param int    $page          Pagination of data.
     *
     * @return array
     */
    public function order_data_exporter($email_address, $page = 1)
    {
    }
    /**
     * Finds and erases order data by email address.
     *
     * @since 3.4.0
     * @param string $email_address The user email address.
     * @param int    $page  Page.
     * @return array An array of personal data in name value pairs
     */
    public function order_data_eraser($email_address, $page)
    {
    }
    /**
     * Handle eraser of data tied to Orders maybe_handle_order
     *
     * @param WC_Order $order
     * @return array
     */
    protected function maybe_handle_order($order)
    {
    }
}
/**
 * Adjust package weight and handling time from add-on selections.
 */
class WC_Shipping_Purolator_Product_Addons
{
    const CART_PREP_META = '_puro_prep_days_delta';
    /**
     * @return void
     */
    public static function init()
    {
    }
    /**
     * @return bool
     */
    public static function addons_available()
    {
    }
    /**
     * @param float      $weight    Current weight.
     * @param WC_Product $product   Product.
     * @param array      $values    Cart line values.
     * @param string     $line_key  Line key.
     * @return float
     */
    public static function filter_package_line_weight($weight, $product, $values, $line_key)
    {
    }
    /**
     * @param array $values Cart/order line values.
     * @return float
     */
    public static function get_addon_weight_delta($values)
    {
    }
    /**
     * @return array<string,array{weight_lb?:float,prep_days?:int}>
     */
    public static function get_weight_map()
    {
    }
    /**
     * @return int
     */
    private static function first_purolator_instance_id()
    {
    }
    /**
     * @param int   $days         Base handling days.
     * @param array $package      Package being rated.
     * @return int
     */
    public static function filter_handling_time_days($days, $package)
    {
    }
    /**
     * @param array $values Line values.
     * @return int
     */
    public static function get_addon_prep_days_delta($values)
    {
    }
    /**
     * @param array $cart_item_data Cart item data.
     * @param int   $product_id     Product ID.
     * @param int   $variation_id   Variation ID.
     * @return array
     */
    public static function add_cart_item_prep_meta($cart_item_data, $product_id, $variation_id)
    {
    }
    /**
     * @return array<int,array<string,mixed>>
     */
    private static function parse_posted_addons()
    {
    }
}
/**
 * Rate Assurance admin page.
 */
class WC_Shipping_Purolator_Rate_Assurance
{
    const PAGE_SLUG = 'wc-purolator-rate-assurance';
    /**
     * Register admin hooks.
     *
     * @return void
     */
    public static function init()
    {
    }
    /**
     * Register a hidden admin page (not under WooCommerce LH menu).
     *
     * @return void
     */
    public static function register_menu()
    {
    }
    /**
     * @param string $hook_suffix Current admin page.
     * @return void
     */
    public static function enqueue_assets($hook_suffix)
    {
    }
    /**
     * Discover Purolator shipping method instances.
     *
     * @return array<int, array{instance_id:int,title:string,zone:string}>
     */
    public static function get_purolator_instances()
    {
    }
    /**
     * Read and sanitize form input.
     *
     * @return array
     */
    public static function get_request_input()
    {
    }
    /**
     * Build a WC package from form input.
     *
     * @param array $input Sanitized input.
     * @return array{package:?array,errors:array}
     */
    public static function build_package_from_input($input)
    {
    }
    /**
     * Render the admin page.
     *
     * @return void
     */
    public static function render_page()
    {
    }
    /**
     * Stream a redacted Rate Assurance diagnostics JSON download.
     *
     * @param array $input  Form input.
     * @param array $result Quote result.
     * @return void
     */
    public static function download_redacted_diagnostics($input, $result)
    {
    }
    /**
     * Strip secrets from a Rate Assurance result for export.
     *
     * @param array $result Result array.
     * @return array
     */
    public static function redact_assurance_result($result)
    {
    }
}
/**
 * Admin list table for the Purolator shipment report.
 */
class WC_Shipping_Purolator_Report_List_Table extends \WP_List_Table
{
    /**
     * @var array<string, string>
     */
    protected $filters = array();
    /**
     * Constructor.
     *
     * @param array<string, string> $filters Sanitized request filters.
     */
    public function __construct($filters = array())
    {
    }
    /**
     * {@inheritdoc}
     */
    public function no_items()
    {
    }
    /**
     * {@inheritdoc}
     */
    public function get_columns()
    {
    }
    /**
     * @return array<string,string>
     */
    protected function get_bulk_actions()
    {
    }
    /**
     * @param array<string,mixed> $item Row.
     * @return string
     */
    protected function column_cb($item)
    {
    }
    /**
     * {@inheritdoc}
     */
    protected function get_sortable_columns()
    {
    }
    /**
     * {@inheritdoc}
     */
    protected function extra_tablenav($which)
    {
    }
    /**
     * {@inheritdoc}
     */
    protected function column_default($item, $column_name)
    {
    }
    /**
     * @param array<string, mixed> $item Row.
     * @return string
     */
    protected function column_order_number($item)
    {
    }
    /**
     * {@inheritdoc}
     */
    public function prepare_items()
    {
    }
}
/**
 * Dedicated WooCommerce admin report for Purolator shipments.
 *
 * Uses locally stored order meta only. Live tracking status is not queried
 * from Purolator so the report stays fast on large order histories.
 */
class WC_Shipping_Purolator_Report
{
    const PAGE_SLUG = 'wc-purolator-shipments';
    const EXPORT_MAX = 2000;
    const QUERY_BATCH = 100;
    /**
     * Register admin hooks.
     *
     * @return void
     */
    public static function init()
    {
    }
    /**
     * Hidden admin page (not under WooCommerce LH menu).
     * Hub Shipments tab is the UI; Admin_Hub redirects this slug there.
     *
     * @return void
     */
    public static function register_menu()
    {
    }
    /**
     * @return void
     */
    public static function add_screen_options()
    {
    }
    /**
     * @param mixed  $status Unused.
     * @param string $option Option name.
     * @param mixed  $value  Submitted value.
     * @return mixed
     */
    public static function save_screen_option($status, $option, $value)
    {
    }
    /**
     * @param string $hook_suffix Current admin page.
     * @return void
     */
    public static function enqueue_assets($hook_suffix)
    {
    }
    /**
     * @return array<string, string>
     */
    public static function get_filters_from_request()
    {
    }
    /**
     * Query shipment rows from local order data only.
     *
     * Pagination is applied at the order query so large stores are not loaded into memory.
     *
     * @param array<string, string> $filters  Filters.
     * @param int                   $per_page Page size.
     * @param int                   $paged    Page number.
     * @return array{rows: array<int, array<string, mixed>>, total: int, total_pages: int}
     */
    public static function query_rows($filters, $per_page = 20, $paged = 1)
    {
    }
    /**
     * Collect matching shipment rows for CSV export, capped for performance.
     *
     * @param array<string, string> $filters Filters.
     * @param int                   $limit   Maximum rows.
     * @return array<int, array<string, mixed>>
     */
    public static function collect_rows($filters, $limit = self::EXPORT_MAX)
    {
    }
    /**
     * Render the report screen.
     *
     * @return void
     */
    public static function render_page()
    {
    }
    /**
     * Export the current filtered result set.
     *
     * @return void
     */
    public static function maybe_export_csv()
    {
    }
    /**
     * @param array<string, string> $filters Filters.
     * @return string
     */
    public static function get_export_url($filters)
    {
    }
    /**
     * @param int $timestamp Unix timestamp.
     * @return string
     */
    public static function format_datetime($timestamp)
    {
    }
    /**
     * @param string $status Status key.
     * @return string
     */
    public static function format_status_label($status)
    {
    }
    /**
     * @param string $status Status key.
     * @return string
     */
    public static function format_status_html($status)
    {
    }
    /**
     * Billing accounts configured on Purolator shipping zone instances.
     *
     * @return void
     */
    public static function render_account_notice()
    {
    }
    /**
     * @return array<int, array{zone: string, account: string}>
     */
    protected static function get_configured_billing_accounts()
    {
    }
    /**
     * @param array<int, WC_Order>  $orders  Orders.
     * @param array<string, string> $filters Filters.
     * @return array<int, array<string, mixed>>
     */
    protected static function rows_from_orders($orders, $filters)
    {
    }
    /**
     * @param array<string, string> $filters  Filters.
     * @param int                   $per_page Page size.
     * @param int                   $paged    Page number.
     * @return array{orders: array<int, WC_Order>, total: int, total_pages: int}
     */
    protected static function query_orders_page($filters, $per_page, $paged)
    {
    }
    /**
     * @param array<string, string> $filters Filters.
     * @return array<string, string>
     */
    protected static function get_order_sort_args($filters)
    {
    }
    /**
     * Targeted lookup when searching by order number or tracking PIN.
     *
     * @param string $search Search term.
     * @return array<int, WC_Order>|null Null when no search is active.
     */
    protected static function query_orders_for_search($search)
    {
    }
    /**
     * @param array<int, WC_Order> $orders Orders.
     * @return array<int, WC_Order>
     */
    protected static function unique_orders($orders)
    {
    }
    /**
     * WooCommerce order date_created query value for the report date range.
     *
     * @param array<string, string> $filters Filters.
     * @return string|null Y-m-d...Y-m-d or null when no date filter.
     */
    protected static function get_order_date_created_query_value($filters)
    {
    }
    /**
     * Legacy helper — kept for callers/tests; date filtering no longer uses this meta key.
     *
     * @param array<string, string> $filters Filters.
     * @return null
     */
    protected static function get_shipment_date_meta_query($filters)
    {
    }
    /**
     * @param array<string, mixed>  $row     Row.
     * @param array<string, string> $filters Filters.
     * @return bool
     */
    protected static function row_matches_filters($row, $filters)
    {
    }
    /**
     * @param array<int, array<string, mixed>> $rows    Rows.
     * @param string                           $orderby Column.
     * @param string                           $order   ASC/DESC.
     * @return void
     */
    protected static function sort_rows(&$rows, $orderby, $order)
    {
    }
    /**
     * @param array<string, string> $filters Filters.
     * @return array{start: int, end: int}|null
     */
    protected static function get_date_range_timestamps($filters)
    {
    }
    /**
     * @param string $date Date string.
     * @return bool
     */
    protected static function is_valid_date($date)
    {
    }
    /**
     * Prevent CSV formula injection.
     *
     * @param mixed $value Cell value.
     * @return string
     */
    protected static function csv_cell($value)
    {
    }
    /**
     * Daily Purolator order volume + shipping cost for Dashboard charts.
     *
     * Uses WooCommerce orders that chose a Purolator shipping method (order
     * created date + shipping_total). This tracks live checkout activity —
     * not only labeled shipments — so today’s orders appear immediately.
     *
     * @param int $days Number of days ending today (inclusive). Max 90.
     * @return array{days:int,labels:array<int,string>,labels_short:array<int,string>,volume:array<int,int>,cost:array<int,float>,currency:string,currency_symbol:string,total_volume:int,total_cost:float}
     */
    public static function get_dashboard_daily_series($days = 14)
    {
    }
    /**
     * Whether an order uses a Purolator shipping method line.
     *
     * @param WC_Order $order Order.
     * @return bool
     */
    protected static function order_has_purolator_shipping($order)
    {
    }
}
/**
 * Local Purolator shipment records used by the admin report.
 *
 * Reads existing order meta for historical shipments and stores an additive
 * history so voided PINs remain reportable without changing live label/track/void UI.
 */
class WC_Shipping_Purolator_Shipment_Store
{
    const META_SHIPMENTS = '_purolator_shipments';
    const META_HAS_SHIPMENT = '_purolator_has_shipment';
    const META_PINS = '_purolator_pins';
    const STATUS_CREATED = 'created';
    const STATUS_VOIDED = 'voided';
    /**
     * Record a created shipment. Safe to call repeatedly for the same PIN.
     *
     * @param WC_Order|int $order Order object or ID.
     * @param string       $pin   Purolator PIN / tracking number.
     * @return void
     */
    public static function record_created($order, $pin)
    {
    }
    /**
     * Mark a shipment as voided while keeping it available for reporting.
     *
     * @param WC_Order|int $order Order object or ID.
     * @param string       $pin   Purolator PIN / tracking number.
     * @return void
     */
    public static function record_voided($order, $pin)
    {
    }
    /**
     * Stored history records for an order.
     *
     * @param WC_Order|int $order Order object or ID.
     * @return array<int, array<string, mixed>>
     */
    public static function get_records($order)
    {
    }
    /**
     * Build report rows from stored history plus legacy live meta.
     *
     * @param WC_Order $order Order object.
     * @return array<int, array<string, mixed>>
     */
    public static function get_report_rows($order)
    {
    }
    /**
     * Whether the order currently has reportable Purolator shipment data.
     *
     * @param WC_Order $order Order object.
     * @return bool
     */
    public static function order_has_shipment_data($order)
    {
    }
    /**
     * Active tracking number stored by the existing label flow.
     *
     * @param WC_Order $order Order object.
     * @return string
     */
    public static function get_live_tracking_number($order)
    {
    }
    /**
     * Unix timestamp for the current live shipment.
     *
     * @param WC_Order $order Order object.
     * @return int
     */
    public static function get_live_shipment_timestamp($order)
    {
    }
    /**
     * Customer display name.
     *
     * @param WC_Order $order Order object.
     * @return string
     */
    public static function get_customer_name($order)
    {
    }
    /**
     * Compact shipping destination.
     *
     * @param WC_Order $order Order object.
     * @return string
     */
    public static function get_destination($order)
    {
    }
    /**
     * @param WC_Order|int $order Order object or ID.
     * @return WC_Order|null
     */
    private static function resolve_order($order)
    {
    }
    /**
     * @param string $pin Raw PIN.
     * @return string
     */
    private static function normalize_pin($pin)
    {
    }
    /**
     * @param WC_Order $order  Order object.
     * @param string   $pin    PIN.
     * @param string   $status Status.
     * @return array<string, mixed>
     */
    private static function build_record($order, $pin, $status)
    {
    }
    /**
     * @param WC_Order             $order  Order object.
     * @param array<string, mixed> $record Stored or synthesized record.
     * @return array<string, mixed>
     */
    private static function normalize_report_row($order, $record)
    {
    }
    /**
     * @param WC_Order                       $order   Order object.
     * @param array<int, array<string, mixed>> $records Records.
     * @return void
     */
    private static function persist($order, $records)
    {
    }
    /**
     * Keep a searchable PIN index without changing live tracking meta.
     *
     * @param WC_Order                       $order   Order object.
     * @param array<int, array<string, mixed>> $records Records.
     * @return void
     */
    private static function persist_search_index($order, $records)
    {
    }
}
/**
 * Subscription fulfillment, agreed renewal shipping, and staff release queue.
 */
class WC_Shipping_Purolator_Subscriptions
{
    const META_AGREED_TOTAL = '_puro_agreed_shipping_total';
    const META_AGREED_SERVICE = '_puro_agreed_service_id';
    const META_SHIPPING_HOLD = '_puro_shipping_hold';
    const CRON_PREVIEW = 'puro_subscription_renewal_preview';
    const AS_PREVIEW_HOOK = 'puro_subscription_send_renewal_preview';
    /**
     * @return void
     */
    public static function init()
    {
    }
    /**
     * @return bool
     */
    public static function wcs_available()
    {
    }
    /**
     * @param int $instance_id Instance ID.
     * @return bool
     */
    public static function is_fulfillment_enabled($instance_id)
    {
    }
    /**
     * @param int $instance_id Instance ID.
     * @return array<string,mixed>
     */
    public static function get_instance_settings($instance_id)
    {
    }
    /**
     * Whether on-hold auto-label should be skipped for this order.
     *
     * @param int $order_id Order ID.
     * @return bool
     */
    public static function should_skip_onhold_autolabel($order_id)
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return bool
     */
    public static function order_is_renewal($order)
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return bool
     */
    public static function order_has_shipping_hold($order)
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return array<string,mixed>
     */
    public static function get_order_hold($order)
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return int
     */
    public static function get_purolator_instance_from_order($order)
    {
    }
    /**
     * @param WC_Subscription $subscription Subscription.
     * @return void
     */
    public static function maybe_capture_agreed_shipping($subscription)
    {
    }
    /**
     * @param int       $order_id Order ID.
     * @param array     $posted   Posted data.
     * @param WC_Order  $order    Order.
     * @return void
     */
    public static function maybe_capture_agreed_from_checkout($order_id, $posted, $order)
    {
    }
    /**
     * @param WC_Subscription   $subscription Subscription.
     * @param WC_Order|null     $parent       Parent order when already loaded.
     * @return void
     */
    public static function capture_agreed_shipping_from_parent_order($subscription, $parent = \null)
    {
    }
    /**
     * @param WC_Order        $renewal_order Renewal order.
     * @param WC_Subscription $subscription  Subscription.
     * @return void
     */
    public static function on_renewal_order_created($renewal_order, $subscription)
    {
    }
    /**
     * @param WC_Order $order  Order.
     * @param float    $amount Amount.
     * @return void
     */
    private static function apply_agreed_shipping_to_order($order, $amount)
    {
    }
    /**
     * @param WC_Order $order       Order.
     * @param int      $instance_id Instance.
     * @return float
     */
    private static function estimate_live_shipping_total($order, $instance_id)
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return array<string,mixed>
     */
    private static function build_package_from_order($order)
    {
    }
    /**
     * @param WC_Subscription $subscription Subscription.
     * @param string          $address_type Address type.
     * @return void
     */
    public static function on_subscription_address_updated($subscription, $address_type)
    {
    }
    /**
     * @param WC_Subscription $subscription Subscription.
     * @param WC_Order        $renewal_order Renewal order.
     * @return void
     */
    public static function on_renewal_payment_complete($subscription, $renewal_order)
    {
    }
    /**
     * @param WC_Subscription $subscription Subscription.
     * @param string          $new_status New status.
     * @param string          $old_status Old status.
     * @return void
     */
    public static function schedule_preview_for_subscription($subscription, $new_status, $old_status)
    {
    }
    /**
     * @param WC_Subscription $subscription Subscription.
     * @return void
     */
    public static function schedule_next_preview($subscription)
    {
    }
    /**
     * @return void
     */
    public static function cron_renewal_previews()
    {
    }
    /**
     * @param WC_Subscription $subscription Subscription.
     * @return void
     */
    private static function maybe_send_preview_if_due($subscription)
    {
    }
    /**
     * @param int $subscription_id Subscription ID.
     * @return void
     */
    public static function send_renewal_preview($subscription_id)
    {
    }
    /**
     * Admin POST/AJAX for renewal queue actions.
     *
     * @return void
     */
    public static function register_admin_handlers()
    {
    }
    /**
     * @return void
     */
    public static function handle_renewal_queue_action()
    {
    }
    /**
     * Renewal queue rows for hub.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function get_renewal_queue_rows()
    {
    }
    /**
     * @param WC_Order $order Order.
     * @return bool
     */
    public static function order_has_label($order)
    {
    }
    /**
     * Render Renewal Queue panel.
     *
     * @return void
     */
    public static function render_renewal_queue_panel()
    {
    }
}
/**
 * Class WC_Shipping_Purolator_System_Status
 */
class WC_Shipping_Purolator_System_Status
{
    /**
     * Secret option keys — never print raw values in the status report.
     *
     * @var array<int,string>
     */
    const SECRET_KEYS = array('development_key', 'development_pass', 'production_key', 'production_pass');
    /**
     * @var bool
     */
    private static $registered = \false;
    /**
     * Hook into WooCommerce System Status.
     *
     * @return void
     */
    public static function init()
    {
    }
    /**
     * Render the Purolator table on the System Status page (and in “Copy for support”).
     *
     * @return void
     */
    public static function render_system_status_section()
    {
    }
    /**
     * Build labelled sections for the report.
     *
     * @return array<string,array<string,mixed>>
     */
    public static function build_sections()
    {
    }
    /**
     * Format a stored setting for status output (pre-display tokens: yes/no/text).
     *
     * @param string               $key   Setting key.
     * @param mixed                $value Raw value.
     * @param array<string,mixed>  $field Field meta.
     * @return mixed
     */
    private static function format_setting_value($key, $value, $field)
    {
    }
    /**
     * Turn yes/no tokens into Woo status marks; pass other values through escaped.
     *
     * @param mixed $value Value.
     * @return string HTML-safe markup.
     */
    private static function format_display_value($value)
    {
    }
    /**
     * Ensure admin hub helpers are available on the status screen.
     *
     * @return void
     */
    private static function ensure_hub_loaded()
    {
    }
}
/**
 * Check for WC_Purolator
 */
class WC_Purolator
{
    /**
     * Request-scoped flag to avoid repetitive cart logs.
     *
     * @var bool
     */
    private $did_log_loaded_methods = \false;
    /**
     * Lightweight logger for shipping bootstrap diagnostics.
     *
     * @param string $message Log message.
     * @param array  $context Context payload.
     */
    private function log_debug($message, $context = array())
    {
    }
    /**
     * Constructor
     */
    public function __construct()
    {
    }
    public function purolator_enqueue_scripts()
    {
    }
    /**
     * Marketplace modules (subscriptions, batch, archive, add-ons) — soft-deps.
     *
     * @return void
     */
    public function init_marketplace_modules()
    {
    }
    /**
     * Absolute path for the Purolator error XML log (outside the plugin web root).
     *
     * @return string
     */
    public static function get_error_log_file_path()
    {
    }
    /**
     * Callback for download XML file.
     */
    public function download_xml_file()
    {
    }
    /**
     * Localisation
     */
    public function load_plugin_textdomain()
    {
    }
    /**
     * Plugin page links
     *
     * @param int $links Link for plugin action.
     */
    public function plugin_action_links($links)
    {
    }
    /**
     * Load gateway class
     */
    public function init()
    {
    }
    /**
     * Load load_order_functions.
     */
    public function load_order_functions()
    {
    }
    /**
     * Loads all ajax processes.
     *
     * @since 2.4.0
     * @version 2.4.0
     */
    public function load_ajax_processes()
    {
    }
    /**
     * Add method to WC
     *
     * @param string $methods WC_Shipping_Purolator.
     */
    public function add_method($methods)
    {
    }
    /**
     * Remove invalid shipping method instances before WooCommerce uses supports().
     *
     * @param array $package Shipping package.
     * @return void
     */
    public function sanitize_loaded_shipping_methods($package = array())
    {
    }
    /**
     * Sanitize package rates to prevent null shipping method lookups in WooCommerce core.
     *
     * Some malformed or stale cached rates can carry method_id values that do not map
     * to loaded shipping method objects, which leads to:
     * "Call to a member function supports() on null".
     *
     * @param array $rates   Package rates.
     * @param array $package Shipping package.
     * @return array
     */
    public function sanitize_package_rates($rates, $package)
    {
    }
    /**
     * Sanitize stale session-cached Purolator rates from older plugin versions.
     *
     * This prevents Store API / checkout-block requests from loading cached rates
     * with malformed method IDs (e.g. "purolator:Service"), which can later trigger
     * null shipping method lookups in WooCommerce core.
     *
     * @return void
     */
    public function sanitize_session_cached_rates()
    {
    }
    /**
     * Log available shipping methods during cart/checkout rate calculation.
     *
     * @param array  $package         Shipping package.
     * @param object $shipping_method Current shipping method being evaluated.
     * @return void
     */
    public function log_cart_shipping_methods($package, $shipping_method)
    {
    }
    /**
     * Checks the plugin version
     *
     * @access public
     * @since 2.4.0
     * @version 2.4.0
     * @return void
     */
    public function maybe_install()
    {
    }
    /**
     * Update/migration script
     *
     * @since 2.4.0
     * @version 2.4.0
     * @access public
     */
    public function install()
    {
    }
    /**
     * XML file generation callback.
     */
    public function error_log_xml()
    {
    }
    /**
     * Show the user a notice for plugin updates
     *
     * @since 2.4.0
     */
    public function upgrade_notice()
    {
    }
    /**
     * Turn of the dismisable upgrade notice.
     *
     * @since 2.4.0
     */
    public function dismiss_upgrade_notice()
    {
    }
    /**
     * Helper method to check whether given zone_id has purolator method instance.
     *
     * @since 2.4.0
     *
     * @param int $zone_id Zone ID.
     *
     * @return bool True if given zone_id has purolator method instance
     */
    public function is_zone_has_purolator($zone_id)
    {
    }
    /**
     * Action hook for executing code before the order table in a WooCommerce email.
     *
     * @param WC_Order $order The order object.
     * @param bool     $sent_to_admin Whether the email is sent to the admin or not.
     * @param bool     $plain_text Whether the email is plain text or not.
     * @param WC_Email $email The WooCommerce email instance.
     */
    public function action_woocommerce_email_before_order_table($order, $sent_to_admin, $plain_text, $email)
    {
    }
    /**
     * Shortcode [purolator_tracking order_id="123"] or [purolator_tracking] on view-order.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function shortcode_purolator_tracking($atts)
    {
    }
    /**
     * Normalize TrackPackagesByPin response into timeline rows.
     *
     * @param mixed $raw Tracking response.
     * @return array<int,array{time:string,description:string,location:string}>
     */
    public static function normalize_tracking_events($raw)
    {
    }
}
/**
 * WordPress reads update_core->version_checked without checking that the property exists.
 * An incomplete core-update transient then raises a notice during admin requests.
 * Give the property an empty value so core rebuilds the transient instead of noticing.
 *
 * @param mixed $current Stored update_core transient.
 * @return mixed
 */
function wc_purolator_normalize_update_core_transient($current)
{
}
\define('WC_SHIPPING_PUROLATOR_VERSION', '3.3.6');