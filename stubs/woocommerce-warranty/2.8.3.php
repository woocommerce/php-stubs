<?php
/**
 * Generated stub declarations for woocommerce-warranty 2.8.3.
 * @see https://github.com/woocommerce/php-stubs
 */

namespace {
    /**
     * Class for activity report display.
     */
    class Warranty_Active_Reports_List_Table extends \WP_List_Table
    {
        /**
         * List of valid orders.
         *
         * @var array
         */
        public $valid_orders = array();
        /**
         * Get table columns.
         *
         * @return array
         */
        public function get_columns()
        {
        }
        /**
         * Get sortable columns.
         *
         * @return array
         */
        protected function get_sortable_columns()
        {
        }
        /**
         * Prepare Table items.
         */
        public function prepare_items()
        {
        }
        /**
         * Value of order id column.
         *
         * @param WP_Post $item Warranty request data.
         *
         * @return string
         */
        public function column_order_id($item)
        {
        }
        /**
         * Value of status column.
         *
         * @param WP_Post $item Warranty request data.
         *
         * @return string
         */
        public function column_status($item)
        {
        }
        /**
         * Value of customer column.
         *
         * @param WP_Post $item Warranty request data.
         *
         * @return string
         */
        public function column_customer($item)
        {
        }
        /**
         * Value of product column.
         *
         * @param WP_Post $item Warranty request data.
         *
         * @return string
         */
        public function column_product($item)
        {
        }
        /**
         * Value of validity column.
         *
         * @param WP_Post $item Warranty request data.
         *
         * @return string
         */
        public function column_validity($item)
        {
        }
        /**
         * Value of date column.
         *
         * @param WP_Post $item Warranty request data.
         *
         * @return string
         */
        public function column_date($item)
        {
        }
        /**
         * Display no items text.
         */
        public function no_items()
        {
        }
    }
}
namespace WooCommerce\Warranty {
    /**
     * Trait Warranty_Util
     *
     * A collection of helpful methods that can be used in
     * multiple classes to help keep things DRY
     *
     * @package WooCommerce\Warranty
     */
    trait Warranty_Util
    {
        /**
         * Builds a warranty array based on the passed loop args,
         * loop warranty type and loop index.
         *
         * @param array      $loop_args the loop arguments.
         * @param array      $loop_warranty_type the loop warranty_type.
         * @param int|string $index the loop index.
         *
         * @return array
         */
        public static function build_warranty_array_inside_loop(array $loop_args, array $loop_warranty_type, $index)
        {
        }
        /**
         * Builds a warranty array based on passed args
         * and warranty type.
         *
         * @param array  $args Warranty data.
         * @param string $warranty_type Warranty type.
         *
         * @return array
         */
        public static function build_warranty_array(array $args, $warranty_type)
        {
        }
        /**
         * Loops through the passed data, validates it, sanitizes it
         * and returns the final warranty addons array. This is only
         * used for the addon_warranty warranty type.
         *
         * @param array $args Addon Warranty data.
         *
         * @return array
         */
        public static function build_warranty_addons_array(array $args)
        {
        }
        /**
         * Get POST data field.
         *
         * @param string $key Field key.
         * @param mixed  $_default Default value of the field.
         *
         * @return mixed
         */
        public static function post_get_field($key, $_default)
        {
        }
        /**
         * Get POST data field only for data with string value only.
         *
         * @param string $key Field key.
         * @param mixed  $_default Default value of the field.
         *
         * @return mixed
         */
        public static function post_get_string($key, $_default = '')
        {
        }
        /**
         * Check if post field value is equal with second parameter value.
         *
         * @param string $key Field key.
         * @param mixed  $value Value of the field.
         *
         * @return boolean
         */
        public static function post_field_equals($key, $value)
        {
        }
        /**
         * Check if post field is empty.
         *
         * @param string $key Field key.
         *
         * @return boolean
         */
        public static function post_is_empty($key)
        {
        }
    }
}
namespace {
    /**
     * Warranty_Admin class
     */
    class Warranty_Admin
    {
        use \WooCommerce\Warranty\Warranty_Util;
        /**
         * Number of columns
         *
         * @var int
         */
        public static $shop_order_columns = 1;
        /**
         * Flag to track if reason has been injected in inline edit row.
         *
         * @var bool
         */
        private $row_reason_injected = \false;
        /**
         * Register the hooks
         */
        public function __construct()
        {
        }
        /**
         * Init
         *
         * @return void
         */
        public function init()
        {
        }
        /**
         * Register the menu items
         */
        public function admin_menu()
        {
        }
        /**
         * Display notices in the admin panel
         *
         * Its only notice, "Shipping label attached", followed the redirect of the retired
         * attach_shipping_label() upload, so nothing is shown any more. The method stays hooked so code
         * that calls or unhooks it keeps working.
         *
         * @since 2.8.3 Shows no notice.
         */
        public function add_notices()
        {
        }
        /**
         * Get the localized script text.
         *
         * @return array
         */
        public function localized_script_text()
        {
        }
        /**
         * Load scripts and styles selectively, depending on the current screen and page
         */
        public function admin_scripts()
        {
        }
        /**
         * Render JS on the footer that controls variable fields for variable products
         */
        public function variable_script()
        {
        }
        /**
         * Adds a 'Warranty' tab to a product's data tabs
         */
        public function panel_data_tab()
        {
        }
        /**
         * Outputs the form for the Warranty data tab
         */
        public function panel_add_custom_box()
        {
        }
        /**
         * Undocumented function
         *
         * @param int     $loop           Position in the loop.
         * @param array   $variation_data Variation data.
         * @param WP_Post $variation      Post data.
         * @return void
         */
        public function variables_panel($loop, $variation_data, $variation)
        {
        }
        /**
         * Save product warranty data
         *
         * No need to check for a valid nonce because WooCommerce
         * does this for us with the woocommerce_meta_nonce.
         *
         * @param int $product_id WC_Product ID.
         * @return void
         */
        public function save_product_warranty($product_id)
        {
        }
        /**
         * Save product variation warranty data
         *
         * No need to check for a valid nonce because WooCommerce
         * does this for us with the woocommerce_meta_nonce.
         *
         * @param int        $variation_id WC_Product_Variation ID.
         * @param int|string $x the loop index.
         * @return void
         */
        public function save_variation_warranty($variation_id, $x)
        {
        }
        /**
         * Add generate_rma action to woocommerce_order_actions.
         *
         * @param array $actions Woocommerce order actions.
         * @return array $actions
         */
        public function add_order_action($actions)
        {
        }
        /**
         * Redirect to Warranty Request Admin Form
         *
         * @param WC_Order $order WC_Order object.
         * @return void
         */
        public function redirect_order_to_rma_form($order)
        {
        }
        /**
         * Routes the request to the correct page/file
         */
        public function admin_controller()
        {
        }
        /**
         * Get product vendor order by using billing email information.
         *
         * @param string $email Email value.
         */
        public function get_pv_order_by_billing_email($email)
        {
        }
        /**
         * Get product vendor order by using customer id information.
         *
         * @param string $customer_id Customer ID value.
         */
        public function get_pv_order_by_customer_id($customer_id)
        {
        }
        /**
         * Get product vendor order by using order id information.
         *
         * @param string $order_id Order ID value.
         */
        public function get_pv_order_by_order_id($order_id)
        {
        }
        /**
         * Get product vendor order by using order number information.
         *
         * @param string $order_number Order number value.
         */
        public function get_pv_order_by_order_number($order_number)
        {
        }
        /**
         * Get orders data based on search key and search keyword.
         *
         * @param string $key  Search key.
         * @param string $term Search keyword.
         *
         * @return array
         */
        public function get_orders($key, $term)
        {
        }
        /**
         * Check if you visiting Warranty updater route.
         *
         * @return boolean
         */
        public function is_updater_view()
        {
        }
        /**
         * Render Warranty Updater Page.
         *
         * @return void
         */
        public function updater_page()
        {
        }
        /**
         * Create a warranty request from POST
         *
         * @return void Redirect and exit on success, early return on failure.
         */
        public function create_warranty()
        {
        }
        /**
         * Refuse the retired admin-post shipping label upload.
         *
         * Labels are uploaded through the warranty_shipping_label_file_upload AJAX action. The admin-post
         * action stays registered so a request to it gets a 403 and a deprecation notice.
         *
         * @deprecated 2.8.3 Use the warranty_shipping_label_file_upload AJAX action.
         *
         * @return void
         */
        public function attach_shipping_label()
        {
        }
        /**
         * Return inventory.
         *
         * @return void
         */
        public function return_inventory()
        {
        }
        /**
         * Report a refund refusal and stop.
         *
         * @since 2.8.0
         *
         * @param string $message    Reason the refund was refused.
         * @param bool   $add_notice Whether the caller asked for a WooCommerce notice.
         *
         * @return void
         */
        private static function refund_failed($message, $add_notice)
        {
        }
        /**
         * Refund item process.
         */
        public function refund_item()
        {
        }
        /**
         * Available fields when importing using CSV.
         *
         * @param array $fields Import fields.
         *
         * @return array
         */
        public function csv_import_fields($fields)
        {
        }
        /**
         * Get the available actions for the warranty based on its status
         *
         * @param int  $id Warranty Request ID.
         * @param bool $html Pass TRUE to return in an HTML snippet. Defaults to false.
         *
         * @return array|string|false
         */
        public static function get_warranty_actions($id, $html = \false)
        {
        }
        /**
         * Handle delete requests and immediately redirects to the Warranties page
         */
        public function warranty_delete()
        {
        }
        /**
         * Renders a print-friendly version of the warranty request
         */
        public function warranty_print()
        {
        }
        /**
         * Get tracking html.
         *
         * @param array $warranty Warranty Request.
         * @return string
         */
        private static function get_tracking_html($warranty)
        {
        }
        /**
         * If $post['bulk_edit'] is not empty, attempt to bulk edit the
         * checked/selected products.
         *
         * @param array $post The submitted $_POST data.
         *
         * @return bool FALSE if $post['bulk_edit'] is empty. TRUE otherwise.
         */
        public function maybe_bulk_edit_products(array $post)
        {
        }
        /**
         * Process bulk edit request
         */
        public function bulk_edit()
        {
        }
        /**
         * Update Warranty settings.
         */
        public function update_settings()
        {
        }
        /**
         * Counting column on shop order list page.
         *
         * @param array $columns Available columns.
         */
        public function count_shop_order_columns($columns)
        {
        }
        /**
         * Display the RMA button if the order has any outstanding warranty requests
         *
         * @param WC_Order $order WC_Order.
         */
        public function order_inline_edit_actions($order)
        {
        }
        /**
         * Get link for the warranty post in admin.
         *
         * @param int $order_id Order ID.
         *
         * @return string
         */
        public function get_warranty_admin_inline_link($order_id)
        {
        }
        /**
         * Generate HTML for inline edit on order list.
         *
         * @param int $order_id Order ID.
         */
        public function order_inline_edit_row($order_id)
        {
        }
        /**
         * Add warranty data to manually added line items
         *
         * @param int                 $item_id Order item ID.
         * @param WC_Order_Item|false $item WC_Order_Item object.
         */
        public function add_line_item_warranty_meta($item_id, $item)
        {
        }
        /**
         * Quantity of an order line that gets an add-on warranty in the admin, so the add-on is charged
         * for each unit, as the cart does.
         *
         * The posted quantity is used when there is one, because the posted line total it is added to
         * is based on it. Otherwise the stored quantity, and 1 when neither is a positive number.
         *
         * The quantity is read through wc_stock_amount(), as WooCommerce saves it, so the add-on is
         * charged for the quantity the line is saved with: a posted "1.5" is saved as 1 by default.
         *
         * @param int   $item_id Order item ID.
         * @param array $items   Posted order items, when the line is being saved from the order screen.
         *
         * @return float
         */
        private function get_warranty_line_quantity($item_id, $items = array())
        {
        }
        /**
         * Cost of an add-on warranty as the admin order item dropdown shows it: "Free" for a cost of 0
         * or less, which is never charged, otherwise the cost in the order's currency, as the product
         * page dropdown shows it.
         *
         * Saving the order adds this cost to the line and the order total, so the merchant sees it
         * before choosing.
         *
         * @param array  $addon    Add-on warranty row.
         * @param string $currency Order currency, or '' for the store currency.
         *
         * @return string Plain text, not escaped.
         */
        private function get_addon_cost_label($addon, $currency)
        {
        }
        /**
         * Allow admins to set the correct warranty addon for a line item. This is mostly used by
         * newly added line items from the edit order screen.
         *
         * @param int        $item_id wC_Order_Item ID.
         * @param array      $item wC_Order_Item.
         * @param WC_Product $product WC_Product.
         */
        public function maybe_render_addon_options($item_id, $item, $product)
        {
        }
        /**
         * Add hidden order item meta.
         *
         * @param array $hidden_meta Hidden item meta.
         * @return array $hidden_meta
         */
        public function hidden_order_item_meta($hidden_meta)
        {
        }
        /**
         * When a product with an add-on warranty gets added to an order,
         * we display the available add-ons in a select box. This method stores
         * the selected add-on when the order is saved.
         *
         * @param int           $post_id Post ID.
         * @param WP_Post|array $post WP_Post.
         */
        public function save_line_item_warranty_indices($post_id, $post)
        {
        }
        /**
         * Add addon price to line item, then recalculate the order total once, because
         * wc_save_order_items() totals the order before it fires woocommerce_saved_order_items.
         *
         * @param int   $order_id WC_Order ID.
         * @param array $items Order items to save.
         * @return void
         */
        public function add_addon_price_to_line_item($order_id, $items)
        {
        }
        /**
         * Redirect and exit
         *
         * @return void
         */
        public function redirect_and_exit()
        {
        }
        /**
         * Get valid WooCommerce Products.
         *
         * @param int[] $possible_product_ids List of WC_Product IDs.
         *
         * @return WC_Product[]
         */
        public function get_valid_product_objects_from_array(array $possible_product_ids)
        {
        }
    }
    /**
     * Class for AJAX operation
     */
    class Warranty_Ajax
    {
        use \WooCommerce\Warranty\Warranty_Util;
        /**
         * Characters a term needs before Follow-Up Emails guests are searched, as in the customer picker.
         */
        private const GUEST_SEARCH_MIN_LENGTH = 3;
        /**
         * Most Follow-Up Emails guests one search returns.
         */
        private const GUEST_SEARCH_LIMIT = 20;
        /**
         * Hook in the AJAX events
         */
        public static function init()
        {
        }
        /**
         * AJAX handler for searching for users
         *
         * This method looks for partial user_email and/or user ID matches,
         * formatted as an array of unique customer keys with values being formed as:
         *
         *     first_name last_name <user_email>
         *
         * The resulting array is then JSON-encoded before it is sent back
         */
        public static function user_search()
        {
        }
        /**
         * Get product vendor users.
         *
         * @param String $term Search keyword.
         *
         * @return Array of User.
         */
        public static function get_product_vendor_users($term)
        {
        }
        /**
         * Get All roles that has `manage_woocommerce` capability.
         *
         * @return array
         */
        public static function get_manage_wc_roles()
        {
        }
        /**
         * AJAX handler for searching for existing email addresses
         *
         * This method looks for partial user_email and/or display_name matches,
         * as well as fuzzy first_name and last_name matches. The results are
         * formatted as an array of unique customer keys with values being formed as:
         *
         * first_name last_name <user_email>
         *
         * The resulting array is then JSON-encoded before it is sent back
         */
        public static function search_for_email()
        {
        }
        /**
         * Update a fragment of a warranty request
         */
        public static function update_request_fragment()
        {
        }
        /**
         * Update a request's status and return the available actions
         * based on the new status
         */
        public static function update_request_status()
        {
        }
        /**
         * Handle delete requests
         */
        public static function delete_request()
        {
        }
        /**
         * Add a comment to a request
         */
        public static function add_note()
        {
        }
        /**
         * Delete a request note
         */
        public static function delete_note()
        {
        }
        /**
         * Update an RMA request from the shop order screen via AJAX
         */
        public static function update_inline()
        {
        }
        /**
         * Return the stock if stock management is enabled
         */
        public static function return_inventory()
        {
        }
        /**
         * Process refund requests
         */
        public static function refund_item()
        {
        }
        /**
         * Send coupon as a refund
         */
        public static function send_coupon()
        {
        }
        /**
         * Update a product's warranty details and return the new warranty string/description
         */
        public static function product_warranty_update()
        {
        }
        /**
         * Updating default category settings.
         */
        public static function update_category_defaults()
        {
        }
        /**
         * Move RMA products into the new wc_warranty_products table
         */
        public static function migrate_products()
        {
        }
        /**
         * Process shipping label file upload.
         */
        public static function shipping_label_file_upload()
        {
        }
    }
    /**
     * Warranty_Cart class
     */
    class Warranty_Cart
    {
        /**
         * Class constructor.
         */
        public function __construct()
        {
        }
        /**
         * Show a product's warranty information
         */
        public function show_product_warranty()
        {
        }
        /**
         * Adds a warranty_index to a cart item. Used in tracking the selected warranty options
         *
         * @see WC_Warranty_Frontend::add_cart_item()
         * @param array $item_data Cart item data.
         *
         * @return array $item_data
         */
        public function add_cart_item_data($item_data)
        {
        }
        /**
         * Add custom data to a cart item based on the selected warranty type
         *
         * @see WC_Warranty_Frontend::add_cart_item_data()
         * @param array $item_data Cart item data.
         *
         * @return array $item_data
         */
        public function add_cart_item($item_data)
        {
        }
        /**
         * Make sure an add-to-cart request is valid.
         *
         * @since 2.8.3 Accepts the variations and cart item data WooCommerce passes.
         *
         * @param bool  $valid          Flag for cart validation.
         * @param int   $product_id     Product ID.
         * @param int   $quantity       Product quantity.
         * @param int   $variation_id   Product variation ID.
         * @param array $variations     Variation attributes. Unused.
         * @param mixed $cart_item_data Cart item data, when WooCommerce builds the item itself (order again).
         *
         * @return bool $valid
         */
        public function add_cart_validation($valid, $product_id = 0, $quantity = 0, $variation_id = 0, $variations = array(), $cart_item_data = \null)
        {
        }
        /**
         * Check required add-ons.
         *
         * @param int $product_id Product ID.
         * @return bool
         */
        public function check_required_warranty($product_id)
        {
        }
        /**
         * Add to cart text.
         *
         * @since 1.0.0
         * @version 2.9.0
         * @param string      $text Add to cart text.
         * @param null|object $product Either product object or null.
         *
         * @return string
         */
        public function add_to_cart_text($text, $product = \null)
        {
        }
        /**
         * Removes ajax-add-to-cart functionality in WC 2.5 when a product has required add-ons.
         *
         * @param  bool       $supports If support a feature.
         * @param  string     $feature  Feature to support.
         * @param  WC_Product $product  Product data.
         * @return bool
         */
        public function ajax_add_to_cart_supports($supports, $feature, $product)
        {
        }
        /**
         * Include product add-ons to add to cart URL.
         *
         * @since 1.0.0
         * @version 2.9.0
         * @param string $url Add to cart URL.
         * @param object $product WC_Product.
         * @return string
         */
        public function add_to_cart_url($url, $product = \null)
        {
        }
        /**
         * Don't let products with required addons be added to cart when viewing grouped products.
         *
         * @param  bool       $purchasable If product is purchasable.
         * @param  WC_Product $product     Product data.
         * @return bool
         */
        public function prevent_purchase_at_grouped_level($purchasable, $product)
        {
        }
        /**
         * Returns warranty data about a cart item
         *
         * @param array $other_data Other cart item data.
         * @param array $cart_item Cart item information.
         *
         * @return array $other_data
         */
        public function get_item_data($other_data, $cart_item)
        {
        }
        /**
         * Get warranty index and add it to the cart item
         *
         * @param array $cart_item Cart item.
         * @param array $values Warranty data.
         * @return array $cart_item
         */
        public function get_cart_item_from_session($cart_item, $values)
        {
        }
        /**
         * Add warranty index to the cart items from POST
         *
         * @param string $cart_key Cart key.
         * @return void
         */
        public function add_warranty_index($cart_key)
        {
        }
    }
    /**
     * Comment filters for warranty requests.
     *
     * Notes on a request are comments that this plugin adds with wp_new_comment(), which does not
     * check whether comments are open. Loaded on every request type, so the filters also apply to
     * XML-RPC, REST, cron and WP-CLI.
     *
     * @since 2.8.3
     */
    class Warranty_Comments
    {
        /**
         * Email address whose warranty notes a privacy export or erasure is reading; '' when none runs.
         *
         * @var string
         */
        private static $privacy_email_for_notes = '';
        /**
         * Hook the filters.
         *
         * @since 2.8.3
         *
         * @return void
         */
        public static function init()
        {
        }
        /**
         * Close comments, trackbacks and pingbacks on warranty requests.
         *
         * The comment form handler, XML-RPC and the trackback endpoint check this before they add a
         * comment. Requests are not public, and comments added that way never show in the plugin's
         * screens.
         *
         * @since 2.8.3
         *
         * @internal
         *
         * @param bool  $open    Whether comments or pings are open.
         * @param mixed $post_id Post ID.
         *
         * @return bool
         */
        public static function close_on_requests($open, $post_id)
        {
        }
        /**
         * Leave warranty notes out of comment queries that do not ask for them.
         *
         * Notes are written by store staff in wp-admin, on the request's notes panel. Without this, any user
         * who can moderate comments reads them through XML-RPC wp.getComments and the Comments screen.
         * They are left out for every user, as WooCommerce does for order notes, so comment totals are the
         * same for everyone and match the listed rows. A query that names the note type, as the plugin's
         * own note list does, is left as it is.
         *
         * @since 2.8.3
         *
         * @internal
         *
         * @param WP_Comment_Query $query Comment query, before it runs.
         *
         * @return void
         */
        public static function exclude_notes($query)
        {
        }
        /**
         * Exclude the note type from a REST comment list or Comments screen query that names it.
         *
         * Both let the user choose the comment type, and both hide note rows the user cannot read but
         * report the total of the unfiltered query, so a search over notes still showed whether a note
         * matched. The requested type is kept and the note type is also excluded, so a request for
         * notes matches no comment. Removing the type instead would list every other comment type.
         *
         * @since 2.8.3
         *
         * @internal
         *
         * @param array $args Comment query args.
         *
         * @return array
         */
        public static function exclude_requested_note_type($args)
        {
        }
        /**
         * Export the warranty notes an email address wrote.
         *
         * WordPress's comment exporter no longer finds notes, because they are left out of its query.
         * This runs that exporter with its query limited to notes.
         *
         * @since 2.8.3
         *
         * @internal
         *
         * @param string $email_address Note author email address.
         * @param int    $page          Page number.
         *
         * @return array
         */
        public static function export_notes($email_address, $page = 1)
        {
        }
        /**
         * Anonymize the warranty notes an email address wrote, as WordPress's comment eraser does.
         *
         * @since 2.8.3
         *
         * @internal
         *
         * @param string $email_address Note author email address.
         * @param int    $page          Page number.
         *
         * @return array
         */
        public static function erase_notes($email_address, $page = 1)
        {
        }
        /**
         * Run a WordPress comment privacy callback with its comment query limited to notes.
         *
         * The callback's own query is the one for this author's email address. Another comment query
         * that runs meanwhile, for example one a plugin starts from a hook of that query, is not it.
         *
         * @param callable $callback      WordPress's exporter or eraser.
         * @param string   $email_address Note author email address.
         * @param int      $page          Page number.
         *
         * @return array
         */
        private static function run_privacy_callback_on_notes($callback, $email_address, $page)
        {
        }
        /**
         * Reset WooCommerce's cached comment counts when a warranty note is added or changes status.
         *
         * WC_Comments caches the site's comment counts and adjusts them on every added comment and
         * status change outside its own list of excluded types, which does not include warranty notes.
         * The counts are computed from comment queries that leave notes out, so adjusting them for a
         * note would make them differ from the listed rows. Runs after WooCommerce's own callbacks.
         *
         * @since 2.8.3
         *
         * @internal
         *
         * @param mixed ...$args Hook arguments; the comment comes last.
         *
         * @return void
         */
        public static function reset_wc_comment_counts(...$args)
        {
        }
        /**
         * Let comment moderators moderate plain comments on a request.
         *
         * Core maps edit_comment to edit_post on the comment's post, which is do_not_allow for requests,
         * so comments posted on a request before comments were closed could not be approved, marked as
         * spam or deleted. A plain comment needs what edit_post needed before requests had their own
         * capabilities: the edit_post rules of map_meta_cap() for a post with the same author and
         * status. Warranty notes are left as they are: they are added and deleted only on the
         * request's notes panel.
         *
         * @since 2.8.3
         *
         * @internal
         *
         * @param string[] $caps    Primitive capabilities the user needs.
         * @param string   $cap     Capability being checked.
         * @param int      $user_id User ID.
         * @param array    $args    Extra arguments; the comment ID comes first.
         *
         * @return string[]
         */
        public static function map_comment_moderation($caps, $cap, $user_id, $args)
        {
        }
        /**
         * Refuse REST requests for a single warranty note to users who cannot manage its request.
         *
         * The REST comments controller lets any user who can moderate comments update or delete a
         * comment of any type other than core's own notes, and returns the comment in the response.
         * This runs before the route's permission check, also for batch sub-requests, embeds and
         * rest_do_request(). Only a request that already failed is left as it is: core replaces any
         * other incoming value with the route callback's result. The comment is the one the controller
         * acts on, $request['id'], which a JSON body, form body or query string overrides over the URL.
         *
         * @since 2.8.3
         *
         * @internal
         *
         * @param mixed           $response Result so far; a WP_Error stops the request.
         * @param array           $handler  Route handler.
         * @param WP_REST_Request $request  Request.
         *
         * @return mixed
         */
        public static function refuse_rest_note_access($response, $handler, $request)
        {
        }
    }
    /**
     * Warranty_Cart class
     */
    class Warranty_Completed_Reports_List_Table extends \WP_List_Table
    {
        /**
         * List of valid orders.
         *
         * @var array
         */
        public $valid_orders = array();
        /**
         * Get list of columns.
         *
         * @return array
         */
        public function get_columns()
        {
        }
        /**
         * Get sortable columns.
         *
         * @return array
         */
        protected function get_sortable_columns()
        {
        }
        /**
         * Preparing the row items.
         */
        public function prepare_items()
        {
        }
        /**
         * Display Order ID column.
         *
         * @param object $item Column item object.
         *
         * @return string
         */
        public function column_order_id($item)
        {
        }
        /**
         * Display status column.
         *
         * @param object $item Column item object.
         *
         * @return string
         */
        public function column_status($item)
        {
        }
        /**
         * Display customer column.
         *
         * @param object $item Column item object.
         *
         * @return string
         */
        public function column_customer($item)
        {
        }
        /**
         * Display product column.
         *
         * @param object $item Column item object.
         *
         * @return string
         */
        public function column_product($item)
        {
        }
        /**
         * Display validity column.
         *
         * @param object $item Column item object.
         *
         * @return void
         */
        public function column_validity($item)
        {
        }
        /**
         * Display date column.
         *
         * @param object $item Column item object.
         *
         * @return string
         */
        public function column_date($item)
        {
        }
        /**
         * Text when no items.
         */
        public function no_items()
        {
        }
    }
    /**
     * Warranty_Coupons class
     */
    class Warranty_Coupons
    {
        /**
         * Class initiation.
         */
        public static function init()
        {
        }
        /**
         * Send the coupon based on warranty ID.
         *
         * Authorizes the caller, bounds the amount to the balance still available, and sends the
         * existing code again rather than minting a second coupon once that balance is spent.
         */
        public static function send_coupon()
        {
        }
        /**
         * Answer the caller and stop, in whichever shape the caller expects.
         *
         * The AJAX shape is unchanged: assets/js/list.js and assets/js/orders.js both test
         * `'OK' === resp.status`.
         *
         * @since 2.8.0
         *
         * @param string $message Message for the caller.
         * @param bool   $is_ajax Whether the caller wants JSON.
         * @param bool   $success Whether the action succeeded.
         *
         * @return void
         */
        private static function respond($message, $is_ajax, $success)
        {
        }
        /**
         * Every coupon a request has issued, described for the coupon modal.
         *
         * The codes are masked for the current user, see display_coupon_code(). A request with no
         * logged-in user (user 0: cron, WP-CLI, REST without authentication) always gets `********`.
         * Use warranty_get_request_coupons() for the stored codes.
         *
         * @internal For the coupon modal templates only. The shape can change without notice.
         *
         * @since 2.8.3
         *
         * @param int $request_id Warranty request ID.
         *
         * @return array[] List of `array( 'code', 'amount', 'date', 'status', 'edit_url' )`, oldest first.
         *                 `amount` is empty when neither the record nor the coupon has one.
         *                 `status` is one of usable, used, expired, deleted, unrestricted or unpublished;
         *                 `edit_url` is empty for a deleted coupon. `code` is masked for a user who
         *                 cannot edit coupons, see display_coupon_code().
         */
        public static function get_request_coupon_rows($request_id)
        {
        }
        /**
         * The issue date of a recorded coupon, as the coupon modal shows it.
         *
         * The date is stored in site time (current_time( 'mysql' )), so it is read in the site's
         * timezone. Read as UTC, it would show shifted by the site's UTC offset.
         *
         * @since 2.8.3
         *
         * @param mixed $date Issue date, as recorded.
         *
         * @return string Plain text, not escaped. Empty when no usable date was recorded.
         */
        public static function format_coupon_date($date)
        {
        }
        /**
         * A coupon code as the current user may see it: in full for a user who can edit coupons,
         * masked for everyone else.
         *
         * Vendors hold manage_warranties, so they see the coupon modal and can send coupons again,
         * but they cannot open coupons. The only restriction on an issued coupon is the customer's
         * email, which they can also see, so a readable code would let them spend the credit.
         *
         * @since 2.8.3
         *
         * @param string $code Coupon code.
         *
         * @return string Plain text, not escaped.
         */
        private static function display_coupon_code($code)
        {
        }
        /**
         * Describe one recorded coupon for the coupon modal.
         *
         * @since 2.8.3
         *
         * @param array          $entry     Recorded coupon, from warranty_get_request_coupons().
         * @param WC_Coupon|null $coupon    The coupon, or null when it no longer exists.
         * @param int            $coupon_id The coupon's ID, or 0 when it no longer exists.
         *
         * @return array
         */
        private static function describe_coupon(array $entry, $coupon, $coupon_id)
        {
        }
        /**
         * Check every coupon a request has issued, loading each one once.
         *
         * @since 2.8.3
         *
         * @param int $warranty_id Warranty request ID.
         *
         * @return array {
         *     @type string[] $usable   Current codes of the coupons that can be sent again.
         *     @type array[]  $failures `array( 'code' => string, 'error' => WP_Error )` per coupon that cannot.
         *     @type int      $total    Number of coupons the request has issued.
         * }
         */
        private static function check_request_coupons($warranty_id)
        {
        }
        /**
         * Sort loaded coupons into the codes that can be sent again and the ones that cannot.
         *
         * @since 2.8.3
         *
         * @param array[] $loaded `array( 'entry' => array, 'coupon' => WC_Coupon|null )` per recorded coupon.
         *
         * @return array Same shape as check_request_coupons().
         */
        private static function summarize_coupons(array $loaded)
        {
        }
        /**
         * Find a recorded coupon: by its ID while that coupon exists and is not in the trash, or by its
         * code, in any status but the trash, when no ID was recorded.
         *
         * The ID still finds a coupon whose code was changed. A recorded coupon that is trashed or gone
         * counts as deleted: looking it up by code could only find a different coupon, such as one the
         * merchant later created with the same code. For the same reason, a row marked `not_found`
         * (its coupon was already gone when it was recorded) is never looked up by code.
         *
         * A draft, pending or private coupon still exists, so its ID is returned: check_coupon() then
         * refuses to send it again, and the modal keeps its edit link.
         *
         * @since 2.8.3
         *
         * @param array $entry Recorded coupon, from warranty_get_request_coupons().
         *
         * @return int Coupon ID, or 0 when the coupon no longer exists or is in the trash.
         */
        private static function resolve_coupon_id(array $entry)
        {
        }
        /**
         * Whether an issued coupon is still worth sending again.
         *
         * A resend sends the current code of every recorded coupon that passes this check, and does
         * nothing else to the coupon. A coupon that has been deleted, spent, expired, unpublished, or
         * stripped of its email restriction would reach the customer as a code WooCommerce refuses at
         * checkout -- or worse, as one anybody could use.
         *
         * This deliberately makes no changes to the coupon. An earlier version re-applied the
         * configured expiry window on every resend, which revived coupons that had legitimately
         * expired and overwrote an expiry a merchant had set by hand.
         *
         * @since 2.8.0
         *
         * @param WC_Coupon|null $coupon The coupon, or null when it no longer exists.
         *
         * @return true|WP_Error True when the coupon is usable, WP_Error when it is not.
         */
        private static function check_coupon($coupon)
        {
        }
        /**
         * The error for a resend that found no usable coupon.
         *
         * A request with one coupon keeps that coupon's own message. With several, only the coupons
         * the merchant can fix are named, each with the fix; used and deleted ones show in the modal.
         *
         * @since 2.8.3
         *
         * @param array[] $failures Failures from check_request_coupons().
         * @param int     $total    Number of coupons the request has issued.
         *
         * @return string
         */
        private static function resend_error_message(array $failures, $total)
        {
        }
        /**
         * Expiry date to set on a generated coupon.
         *
         * WooCommerce stores a Y-m-d expiry at midnight site time and treats the coupon as expired
         * once the current time passes it, so a setting of N days leaves the coupon usable on N
         * calendar days counting the day it is issued.
         *
         * @since 2.8.0
         *
         * @param int $warranty_id Warranty request ID.
         *
         * @return string Date as Y-m-d, or '' for no expiry.
         */
        private static function get_expiry_date($warranty_id)
        {
        }
        /**
         * Generate a random 8-character unique string that's to used as a coupon code
         *
         * @return string
         */
        public static function generate_coupon_code()
        {
        }
    }
    /**
     * Download handler for customer evidence and return labels.
     *
     * The files live in warranty_uploads/, which the web server is told not to serve. Every link to
     * them points here instead, so each download is checked against the warranty request it belongs to.
     *
     * @since 2.8.3
     */
    class Warranty_Download
    {
        /**
         * Hook the handler and the attachment URL filter.
         *
         * @since 2.8.3
         *
         * @return void
         */
        public static function init()
        {
        }
        /**
         * The file reference in the current request.
         *
         * @return array
         */
        private static function requested_ref()
        {
        }
        /**
         * Send the requested file, or refuse without saying whether it exists.
         *
         * Hooked to admin_post_warranty_download.
         *
         * @internal
         *
         * @return void
         */
        public static function serve()
        {
        }
        /**
         * Send a logged-out visitor to the login page, then back to the file.
         *
         * Hooked to admin_post_nopriv_warranty_download.
         *
         * @internal
         *
         * @return void
         */
        public static function redirect_to_login()
        {
        }
        /**
         * Point a warranty upload's attachment URL at the download handler.
         *
         * Covers the return label wherever its URL is asked for: the plugin's views, theme overrides of
         * its templates, and third-party code. Hooked to wp_get_attachment_url.
         *
         * @internal
         *
         * @param mixed $url           Attachment URL.
         * @param mixed $attachment_id Attachment ID.
         *
         * @return mixed
         */
        public static function filter_attachment_url($url, $attachment_id)
        {
        }
    }
    /**
     * Warranty_Frontend class
     */
    class Warranty_Frontend
    {
        /**
         * Setup the class
         */
        public function __construct()
        {
        }
        /**
         * Register the frontend hooks
         */
        public function register_hooks()
        {
        }
        /**
         * Display notice for the error.
         */
        public function display_notices()
        {
        }
        /**
         * Add woocommerce CSS classes to the <body> element of the Warranty pages
         *
         * @param array $classes Body classes.
         *
         * @return array
         */
        public function output_body_class($classes)
        {
        }
        /**
         * Register JS and CSS files
         */
        public function frontend_styles()
        {
        }
        /**
         * Display the 'Request Warranty' button on the order view page if
         * an order contains a product with a valid warranty
         *
         * @param WC_Order $order Order object.
         */
        public function show_request_button($order)
        {
        }
        /**
         * Display the 'Request Warranty' button on the My Account page
         *
         * @param array    $actions Warranty request actions.
         * @param WC_Order $order   WooCommerce order object.
         *
         * @return array $actions
         */
        public function my_orders_request_button($actions, $order)
        {
        }
        /**
         * Whether WooCommerce is printing an order's details table, whose Actions row lists the account order actions.
         *
         * WooCommerce prints it from woocommerce_view_order (View order, and the [woocommerce_order_tracking] page)
         * and woocommerce_thankyou (order received). The endpoints cover themes that print the table directly.
         *
         * @return bool
         */
        private function is_rendering_order_details()
        {
        }
        /**
         * Add warranty data to all variations
         *
         * @param array                $data      Variation data.
         * @param WC_Product           $product   WC_Product.
         * @param WC_Product_Variation $variation WC_Product_Variation.
         *
         * @return array
         */
        public function add_variation_data($data, $product, $variation)
        {
        }
        /**
         * Capture and process frontend form submissions.
         *
         * Consider splitting into methods.
         */
        public function process_form_submission()
        {
        }
        /**
         * Handle a public return-form submission whose nonce has been verified, then redirect and stop.
         *
         * The order of the steps is what keeps a rejected submission free of side effects: nothing is
         * written before every check passes, and the claim key is spent only once the request is kept.
         *
         * @since 2.8.1
         *
         * @param array $post_data Sanitized POST data.
         *
         * @return void
         */
        private function process_return_submission($post_data)
        {
        }
        /**
         * Send a rejected return-form submission back to the form and stop.
         *
         * @since 2.8.1
         *
         * @param string $back_url     Return-form page URL.
         * @param mixed  $warranty_key Submitted claim key. It is carried back so a customer with a valid
         *                             link lands on their order's form again.
         * @param string $message      Error to show; defaults to the shared return-form message.
         *
         * @return void
         */
        private function return_form_error_redirect($back_url, $warranty_key, $message = '')
        {
        }
        /**
         * Adds to Recent Comments widget query to filter out warranty notes.
         *
         * @since 1.8.13
         *
         * @param array $comment_query_args An array of arguments used to retrieve the recent comments.
         *
         * @return array Modified array of arguments.
         */
        public function hide_warranty_comments($comment_query_args)
        {
        }
        /**
         * Manipulate the comment feed to exclude the warranty_request notes.
         *
         * @param string $cwhere Where clause in comment sql.
         *
         * @return string
         */
        public function manipulate_feed_comment_query($cwhere)
        {
        }
    }
    /**
     * Warranty_Install class
     */
    class Warranty_Install
    {
        /**
         * Option that marks a data updater run in progress.
         *
         * @since 2.8.3
         * @var string
         */
        const UPDATER_LOCK_OPTION = 'warranty_updater_lock';
        /**
         * Seconds after which a lock left by a run that never finished is replaced.
         *
         * @since 2.8.3
         * @var int
         */
        const UPDATER_LOCK_TTL = 3600;
        /**
         * Value this request wrote to the lock row, or null when it does not hold the lock.
         *
         * @var string|null
         */
        private $updater_lock_value = \null;
        /**
         * Class constructor
         */
        public function __construct()
        {
        }
        /**
         * Include manage_warranties in the vendor roles Product Vendors creates.
         *
         * Product Vendors deletes and recreates its Vendor Admin and Vendor Manager roles with these
         * capabilities after it is activated. install() can only grant the capability to roles that
         * already exist, so without this vendors lose it when Product Vendors is reactivated, and never
         * get it when Product Vendors is installed after this plugin.
         *
         * @since 2.8.1
         *
         * @param mixed $caps Capabilities of the role being created.
         * @return mixed
         */
        public function add_vendor_role_caps($caps)
        {
        }
        /**
         * Register admin notices
         */
        public function add_notices()
        {
        }
        /**
         * Display a notice requiring a data update
         */
        public function install_notice()
        {
        }
        /**
         * Display a notice after the FUE data has been updated
         */
        public function updated_notice()
        {
        }
        /**
         * Handles the "Run the updater" form POST from the update notice.
         *
         * Runs only for an authorized request (see can_run_updates()) and only when no other run
         * holds the lock. Each pending migration redirects and exits itself when it finishes; the
         * redirect below is reached only when none was pending.
         *
         * @since 2.8.3 Hooked on admin_post_warranty_run_updates instead of admin_init, and no longer reads ?warranty_update=.
         */
        public function actions()
        {
        }
        /**
         * Drop this request's cached copies of the options the data updater reads.
         *
         * Both warranty_db_version and warranty_needs_update are autoloaded, so get_option() returns the
         * values loaded when the request started. A run that finished while this request waited for
         * the lock has changed them since. After this, the next get_option() reads the database.
         *
         * @return void
         */
        private function refresh_updater_options()
        {
        }
        /**
         * Nonce action for the data updater form, bound to the database version it was rendered for.
         *
         * A form rendered before another run moved the version on no longer verifies.
         *
         * @since 2.8.3
         *
         * @return string
         */
        public function get_run_updates_nonce_action()
        {
        }
        /**
         * Whether the current request may run the data updater.
         *
         * Requires a POST from a user with manage_woocommerce, a valid nonce for the current
         * database version, and a pending update.
         *
         * @since 2.8.3
         *
         * @return bool
         */
        public function can_run_updates()
        {
        }
        /**
         * Take the data updater lock so two runs never overlap.
         *
         * Core's add_option() reads the option before an upsert, so two requests can both succeed. This
         * uses INSERT IGNORE instead, which only one request can win. A lock older than
         * UPDATER_LOCK_TTL was left by a run that was killed; it is taken over only if it still
         * holds the value read, so two requests cannot both take it over.
         *
         * @since 2.8.3
         *
         * @return bool True when this request now holds the lock.
         */
        public function acquire_updater_lock()
        {
        }
        /**
         * Release the data updater lock, if this request holds it.
         *
         * Only the row still holding the value this request wrote is deleted, so a run that
         * outlived UPDATER_LOCK_TTL cannot release the lock another run took over.
         *
         * Public only so it can be hooked on shutdown.
         *
         * @internal
         * @since 2.8.3
         *
         * @return void
         */
        public function release_updater_lock()
        {
        }
        /**
         * Checks for changes in the version and prompt to update if necessary
         */
        public function check_version()
        {
        }
        /**
         * Register warranty_request post type and shop_warranty_status taxonomy
         */
        public function register_post_type()
        {
        }
        /**
         * Fired on plugin activation. Create the Warranty Request page if it doesn't exist
         */
        public function install()
        {
        }
        /**
         * Run data updates from older versions of WC_Warranty
         */
        public function run_updates()
        {
        }
        /**
         * Create Warranty Request page.
         *
         * @return void
         */
        public function create_warranty_request_page()
        {
        }
        /**
         * Create options.
         *
         * @return void
         */
        public function create_options()
        {
        }
        /**
         * Create tables
         *
         * @return void
         */
        public function create_tables()
        {
        }
        /**
         * Install statuses
         *
         * @return void
         */
        private function install_statuses()
        {
        }
        /**
         * Update Warranty status order.
         *
         * @return void
         */
        private function update_warranty_status_order()
        {
        }
        /**
         * Migrate warranty form
         *
         * @return void
         */
        private function migrate_warranty_form()
        {
        }
    }
    /**
     * Warranty_Item class
     */
    class Warranty_Item
    {
        /**
         * Item ID.
         *
         * @var string
         */
        public $item_id;
        /**
         * Type of warranty.
         *
         * @var string
         */
        public $type;
        /**
         * Label of warranty item.
         *
         * @var string
         */
        public $label;
        /**
         * Warranty item addons.
         *
         * @var array
         */
        public $addons;
        /**
         * Selected addons.
         *
         * @var string
         */
        public $addon_selected;
        /**
         * Default addons from settings.
         *
         * @var string
         */
        public $addon_default;
        /**
         * Duration length.
         *
         * @var string
         */
        public $length;
        /**
         * Duration value.
         *
         * @var int
         */
        public $duration_value;
        /**
         * Duration type.
         *
         * @var string
         */
        public $duration_type;
        /**
         * No warranty option.
         *
         * @var string
         */
        public $no_warranty_option;
        /**
         * Order ID.
         *
         * @var int
         */
        public $order_id;
        /**
         * Initialize the object
         *
         * @param int $item_id The WooCommerce Item ID.
         */
        public function __construct($item_id)
        {
        }
        /**
         * Get order ID from the item id.
         */
        public function get_order_id()
        {
        }
        /**
         * Get the available number of RMAs for the current order item.
         *
         * The available number is determined by the quantity of order item minus
         * the number of warranty requests made against the same order item.
         *
         * @return int
         */
        public function get_quantity_remaining()
        {
        }
        /**
         * Check if the item can send a warranty request
         *
         * This will return true for the following scenarios:
         *  - Type is 'included' and duration is 'lifetime' and remaining quantity > 0
         *  - Type is 'included' or 'addon' and expiry is in a future date and remainig quantity > 0
         *
         * @return bool
         */
        public function has_warranty()
        {
        }
        /**
         * Get the warranty's expiration date.
         *
         * @param string $duration_value Duration value.
         * @param string $duration_type Duration type.
         *
         * @return bool|int
         */
        public function get_expiry($duration_value = '', $duration_type = '')
        {
        }
        /**
         * Is the warranty expired?
         *
         * @return bool
         */
        public function is_expired()
        {
        }
    }
    /**
     * Class for warranty list table display.
     */
    class Warranty_List_Table extends \WP_List_Table
    {
        /**
         * `warranty_form` option value.
         *
         * @var array
         */
        private $form;
        /**
         * Form inputs.
         *
         * @var array
         */
        private $inputs;
        /**
         * Row reason injected.
         *
         * @var boolean
         */
        private $row_reason_injected = \false;
        /**
         * Number of columns.
         *
         * @var int
         */
        private $num_columns = 0;
        /**
         * Registered warranty statuses.
         *
         * @var array
         */
        private $statuses = \null;
        /**
         * Class constructor
         *
         * @param array $args Class args.
         */
        public function __construct($args = array())
        {
        }
        /**
         * Method to add SQL query when orderby value is `shop_warranty_status`.
         *
         * @param array    $clauses Existing SQL clauses.
         * @param WP_Query $wp_query WP_Query object.
         *
         * @return array
         */
        public function status_orderby_clauses($clauses, $wp_query)
        {
        }
        /**
         * Get all statuses.
         *
         * @return array
         */
        private function get_statuses()
        {
        }
        /**
         * Return array with column definition.
         *
         * @return array
         */
        public function get_columns()
        {
        }
        /**
         * Get sortable columns.
         *
         * @return array
         */
        public function get_sortable_columns()
        {
        }
        /**
         * Add a new field on table navigation form.
         *
         * @param string $which Which side of table navigation.
         */
        public function extra_tablenav($which)
        {
        }
        /**
         * Preparing column items.
         */
        public function prepare_items()
        {
        }
        /**
         * Modifying default column value.
         *
         * @param array  $item Column item.
         * @param string $column_name Column name.
         *
         * @return mixed
         */
        public function column_default($item, $column_name)
        {
        }
        /**
         * Value of column status.
         *
         * @param array $item Column item.
         */
        public function column_status($item)
        {
        }
        /**
         * Value of column email.
         *
         * @param array $item Column item.
         */
        public function column_email($item)
        {
        }
        /**
         * Value of column products.
         *
         * @param array $item Column item.
         */
        public function column_products($item)
        {
        }
        /**
         * Formats a product display line.
         *
         * @param string $name The product name.
         * @param int    $quantity The quantity of the product.
         *
         * @return string
         */
        private function get_formatted_product_line(string $name, int $quantity = 1): string
        {
        }
        /**
         * Value of column RMA.
         *
         * @param array $item Column item.
         */
        public function column_rma($item)
        {
        }
        /**
         * Value of column date.
         *
         * @param array $item Column item.
         */
        public function column_date($item)
        {
        }
        /**
         * Text when no items.
         */
        public function no_items()
        {
        }
        /**
         * Display table.
         */
        public function display()
        {
        }
    }
    /**
     * Warranty_Order class
     */
    class Warranty_Order
    {
        /**
         * Class constructor
         */
        public function __construct()
        {
        }
        /**
         * Actions for order item meta.
         *
         * @since 1.8.6
         * @return void
         */
        public function init_order_meta()
        {
        }
        /**
         * Listens to order status changes and sets the completed date if the current
         * order status matches the start status of the warranty period
         *
         * @param int      $order_id Order ID.
         * @param string   $old_status Old status from the order.
         * @param string   $new_status New status from the order.
         * @param WC_Order $order Actual order.
         */
        public function order_status_changed($order_id, $old_status, $new_status, $order)
        {
        }
        /**
         * Handler for the order status change.
         *
         * @param int      $order_id Order ID.
         * @param string   $new_status New status from the order.
         * @param callable $handler Order handler to save the completed date.
         */
        private function handle_status_change($order_id, $new_status, $handler)
        {
        }
        /**
         * Include add-ons line item meta.
         *
         * @param  WC_Order_Item_Product $item          Order item data.
         * @param  string                $cart_item_key Cart item key.
         * @param  array                 $values        Order item values.
         */
        public function order_item_meta($item, $cart_item_key, $values)
        {
        }
        /**
         * Check if an order contain items that have valid warranties
         *
         * @param WC_Order $order Order object.
         *
         * @return bool
         */
        public static function order_has_warranty($order)
        {
        }
        /**
         * Display an order item's warranty data
         *
         * @param int   $item_id Order item ID.
         * @param array $item Order item.
         */
        public function render_order_item_warranty($item_id, $item)
        {
        }
        /**
         * Display custom form key.
         *
         * @param WC_Order $order         Order object.
         * @param bool     $sent_to_admin Whether the email is being sent to admin or not.
         * @param bool     $plain_text    Whether email is in plain text or not.
         * @param WC_Email $email         Email object.
         */
        public function display_custom_form_key($order, $sent_to_admin, $plain_text = \null, $email = \null)
        {
        }
        /**
         * Handle a custom 'customvar' query var to get orders with the 'customvar' meta for HPOS.
         *
         * @param array $query_vars - Query vars from WC_Order_Query.
         *
         * @return array modified $query_vars
         */
        public function add_warranty_key_query_vars_for_hpos($query_vars)
        {
        }
        /**
         * Handle a custom 'customvar' query var to get orders with the 'customvar' meta for `shop_order` custom post type.
         *
         * @param array $query      Main query of WC_Order_Query.
         * @param array $query_vars Query vars from WC_Order_Query.
         *
         * @return array modified $query.
         */
        public function add_warranty_key_query_vars_for_cpt($query, $query_vars)
        {
        }
    }
    /**
     * Warranty_Privacy class
     */
    class Warranty_Privacy extends \WC_Abstract_Privacy
    {
        /**
         * Number of requests the exporter and the eraser handle per call.
         *
         * @var int
         */
        private const BATCH_SIZE = 10;
        /**
         * Shipping provider names keyed by their sanitize_title() key. Built on first use.
         *
         * @var array<string, string>|null
         */
        private $provider_names = \null;
        /**
         * Constructor
         */
        public function __construct()
        {
        }
        /**
         * Returns a list of warranties.
         *
         * @param string $email_address User email address.
         * @param int    $page Page number, from 1. Each page holds up to BATCH_SIZE requests, oldest first.
         *
         * @return array WP_Post
         */
        protected function get_warranties($email_address, $page)
        {
        }
        /**
         * Returns the name of a stored shipping provider key, as the customer saw it in the form.
         *
         * The request stores the sanitize_title() key of the provider, for example "usps". A key
         * that is no longer in the provider list is returned as it is.
         *
         * @since 2.8.3
         *
         * @param string $key Stored provider key.
         *
         * @return string
         */
        private function get_provider_name($key)
        {
        }
        /**
         * Gets the message of the privacy to display.
         */
        public function get_privacy_message()
        {
        }
        /**
         * Handle exporting data for warranties.
         *
         * @param string $email_address E-mail address to export.
         * @param int    $page          Pagination of data.
         *
         * @return array
         */
        public function warranty_data_exporter($email_address, $page = 1)
        {
        }
        /**
         * Finds and erases warranty data by email address.
         *
         * @param string $email_address The user email address.
         * @param int    $page  Page number from WordPress. Not used: the eraser always works on page 1.
         * @return array An array of personal data in name value pairs
         */
        public function warranty_data_eraser($email_address, $page)
        {
        }
        /**
         * Handle eraser of data tied to warranties
         *
         * @param WP_Post $warranty Warranty post type object.
         *
         * @return array
         */
        protected function maybe_handle_warranty($warranty)
        {
        }
    }
    /**
     * Warranty_Query class
     */
    class Warranty_Query
    {
        /**
         * Class constructor.
         */
        public function __construct()
        {
        }
        /**
         * Adds a JOIN clause to the wc_warranty_products table when searching for warranty requests
         *
         * @param string   $join SQL JOIN query.
         * @param WP_Query $query SQL query.
         *
         * @return string
         */
        public function posts_join($join, $query)
        {
        }
        /**
         * Adds a WHERE clause when searching for warranty requests
         *
         * @param string   $where SQL WHERE query.
         * @param WP_Query $query SQL query.
         *
         * @return string
         */
        public function posts_where($where, $query)
        {
        }
    }
    /**
     * Plugin settings class.
     */
    class Warranty_Settings
    {
        /**
         * Class constructor.
         */
        public function __construct()
        {
        }
        /**
         * Get list of settings fields
         *
         * @return array
         */
        public static function get_settings_fields()
        {
        }
        /**
         * Updating warranty emails type field.
         *
         * @param array $value Field value.
         */
        public function update_warranty_emails($value)
        {
        }
        /**
         * Update warranty permission type field.
         *
         * @param array $value Field value.
         */
        public function update_permissions($value)
        {
        }
        /**
         * Update warranty multi status type field.
         *
         * @param array $value Field value.
         */
        public function update_multi_status($value)
        {
        }
        /**
         * Update warranty form builder type field.
         *
         * @param array $value Field value.
         */
        public function update_form_builder($value)
        {
        }
        /**
         * Update warranty category type field.
         *
         * @param array $value Field value.
         */
        public function update_category_warranties($value)
        {
        }
        /**
         * Update warranty default addons type field.
         *
         * @param array $value Field value.
         */
        public function update_default_addons($value)
        {
        }
        /**
         * Sanitize the value of warranty emails type field.
         *
         * @param mixed $value Field value.
         * @param array $option Field option.
         *
         * @return mixed
         */
        public function warranty_emails_posted_value($value, $option)
        {
        }
        /**
         * Sanitize the value of warranty permission type field.
         *
         * @param mixed $value Field value.
         * @param array $option Field option.
         *
         * @return mixed
         */
        public function permissions_posted_value($value, $option)
        {
        }
        /**
         * Sanitize the value of warranty multi status type field.
         *
         * @param mixed $value Field value.
         * @param array $option Field option.
         *
         * @return mixed
         */
        public function multi_status_posted_value($value, $option)
        {
        }
        /**
         * Sanitize the value of warranty form builder type field.
         *
         * @param mixed $value Field value.
         * @param array $option Field option.
         *
         * @return mixed
         */
        public function form_builder_posted_value($value, $option)
        {
        }
        /**
         * Sanitize the value of warranty default addons type field.
         *
         * @param mixed $value Field value.
         * @param array $option Field option.
         *
         * @return mixed
         */
        public function default_addons_posted_value($value, $option)
        {
        }
        /**
         * Create Warranty emails table.
         *
         * @param mixed $value Field value.
         */
        public function warranty_emails_table($value)
        {
        }
        /**
         * Display warranty multi status type field.
         *
         * @param array $value Field value.
         */
        public function warranty_multi_status_field($value)
        {
        }
        /**
         * Display warranty form builder type field.
         *
         * @param array $value Field value.
         */
        public function form_builder($value)
        {
        }
        /**
         * Display warranty permission table field.
         *
         * @param array $value Field value.
         */
        public function permissions_table($value)
        {
        }
        /**
         * Display warranty addons table.
         *
         * @param array $value Field value.
         */
        public function warranty_addons_table($value)
        {
        }
        /**
         * Display warranty categories table.
         *
         * @param array $value Field value.
         */
        public function warranty_categories_table($value)
        {
        }
        /**
         * Display warranty logo field.
         *
         * @param array $value Field value.
         */
        public function warranty_logo_field($value)
        {
        }
        /**
         * Get warranty emails from POST.
         */
        public static function get_warranty_emails_from_post()
        {
        }
        /**
         * Get warranty permission from POST.
         */
        public static function get_warranty_permissions_from_post()
        {
        }
        /**
         * Get multi status from POST
         *
         * @param string $option_id Option ID.
         */
        public static function get_multi_status_from_post($option_id)
        {
        }
        /**
         * Get form builder data from post
         *
         * @return array
         */
        public static function get_form_builder_from_post()
        {
        }
        /**
         * Get category warranties from post
         *
         * @return array
         */
        public static function get_category_warranties_from_post()
        {
        }
        /**
         * Get Posted data for the default addons and format them into an array of addons
         *
         * @return array
         */
        public static function get_default_addons_from_post()
        {
        }
    }
    /**
     * Plugin shortcodes class.
     */
    class Warranty_Shortcodes
    {
        /**
         * Class constructor.
         */
        public function __construct()
        {
        }
        /**
         * Returns the content for the shortcode [warranty_request]
         *
         * @return string The HTML content
         */
        public function render_warranty_request_shortcode()
        {
        }
        /**
         * Generates and returns the form for generic return requests
         *
         * @return string
         */
        public function render_return_form_shortcode()
        {
        }
    }
    /**
     * WooCommerce Compatibility Utility Class
     *
     * The unfortunate purpose of this class is to provide a single point of
     * compatibility functions for dealing with supporting multiple versions
     * of WooCommerce.
     *
     * The recommended procedure is to rename this file/class, replacing "my plugin"
     * with the particular plugin name, so as to avoid clashes between plugins.
     * Over time we expect to remove methods from this class, using the current
     * ones directly, as support for older versions of WooCommerce is dropped.
     *
     * Current Compatibility: 2.5 - 3.0
     *
     * @version 2.0
     */
    class WC_Warranty_Compatibility
    {
        /**
         * Get order property with compatibility check on order getter introduced
         * in WC 3.0.
         *
         * @since 1.8.6
         *
         * @param WC_Order $order Order object.
         * @param string   $prop  Property name.
         *
         * @return mixed Property value
         */
        public static function get_order_prop($order, $prop)
        {
        }
        /**
         * Get Order admin edit URL.
         *
         * @param Int $order_id ID of the order object.
         *
         * @return String
         */
        public static function get_order_admin_edit_url($order_id)
        {
        }
    }
    /**
     * Plugin initiation class.
     */
    class WooCommerce_Warranty
    {
        /**
         * Plugin file.
         *
         * @var string
         */
        public static $plugin_file = \WOOCOMMERCE_WARRANTY_FILE;
        /**
         * Plugin base folder path.
         *
         * @var string
         */
        public static $base_path = \WOOCOMMERCE_WARRANTY_ABSPATH;
        /**
         * Plugin includes/ folder path.
         *
         * @var string
         */
        public static $includes_path = \WOOCOMMERCE_WARRANTY_INCLUDES_PATH;
        /**
         * Warranty_Admin object.
         *
         * @var Warranty_Admin
         */
        public static $admin;
        /**
         * Database version.
         *
         * @var string
         */
        public static $db_version = '20240707';
        /**
         * Class constructor.
         * Setup the WC_Warranty extension.
         */
        public function __construct()
        {
        }
        /**
         * Initialization logic.
         */
        public function init()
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
         * Load Localisation files.
         *
         * @return void
         */
        public function load_plugin_textdomain()
        {
        }
        /**
         * Enqueue script and style in the frontend.
         */
        public function enqueue_scripts()
        {
        }
        /**
         * Create a directory, and it's index.html file if they don't exist.
         *
         * @param string $directory Directory path.
         *
         * @return void
         */
        private static function maybe_create_directory_and_index_file($directory)
        {
        }
        /**
         * Create the directory for warranty uploads if it does not yet exist.
         */
        public static function maybe_create_warranty_uploads_directories()
        {
        }
        /**
         * Get an array of valid warranty uploads subdirectories.
         *
         * @return array
         */
        public static function get_valid_warranty_uploads_subdirectories()
        {
        }
        /**
         * Checks that the passed subdirectory is a valid warranty_uploads directory. Otherwise, it
         * returns the default subdirectory 'labels'
         *
         * @param string $subdir The subdirectory to validate.
         *
         * @return string
         */
        private static function validate_warranty_uploads_subdirectory($subdir)
        {
        }
        /**
         * Get warranty uploads directory.
         *
         * @param string $subdir The subdirectory to retrieve.
         *
         * @return string
         */
        public static function get_warranty_uploads_directory($subdir = '')
        {
        }
        /**
         * Move an uploaded file into a warranty uploads subdirectory.
         *
         * @param array  $file   A single uploaded file, in the $_FILES entry format.
         * @param string $subdir The warranty uploads subdirectory to store the file in.
         *
         * @return array The wp_handle_upload() result: `file`, `url` and `type` on success, `error` on failure.
         *
         * @since 2.8.0
         */
        public static function handle_warranty_upload($file, $subdir)
        {
        }
        /**
         * Get plugin URL.
         *
         * @return string
         */
        public static function get_plugin_url(): string
        {
        }
        /**
         * Get warranty uploads url.
         *
         * @param string $subdir The subdirectory to retrieve.
         *
         * @return string
         */
        public static function get_warranty_uploads_url($subdir = '')
        {
        }
        /**
         * Get warranty form builder tips.
         *
         * @return array
         */
        public static function get_tips(): array
        {
        }
        /**
         * Inserts an attachment for a file uploaded to the
         * warranty_uploads directory.
         *
         * @since 2.8.3 Added $parent_id.
         *
         * @param string $filename  the file path to the uploaded file.
         * @param string $subdir    The subdirectory to retrieve.
         * @param int    $parent_id Warranty request the file belongs to, recorded as the attachment's parent.
         *
         * @return int
         */
        public static function insert_attachment_for_warranty_upload($filename, $subdir = '', $parent_id = 0)
        {
        }
        /**
         * Updates an attachment guid for a file uploaded to the
         * warranty_uploads directory.
         *
         * @param int    $attachment_id Attachment ID.
         * @param string $filename the file path to the uploaded file.
         * @param string $subdir The subdirectory to retrieve.
         *
         * @return void
         */
        public static function update_attachment_guid_for_warranty_upload($attachment_id, $filename, $subdir = '')
        {
        }
        /**
         * Take the filename and subdirectory and build an args array
         * to pass to functions like wp_insert_attachment and wp_update_post.
         *
         * @param string $filename Filename.
         * @param string $subdir Sub directory of the filename.
         *
         * @return array
         */
        public static function build_attachment_args($filename, $subdir = '')
        {
        }
        /**
         * Return an anchor tag linked to the uploaded warranty file.
         *
         * Given the request and form field the file belongs to, the link points at the download handler,
         * which checks access. Without them, or for a file outside warranty_uploads/, it is the direct URL.
         *
         * @since 2.8.3 Added $request_id and $field_key.
         *
         * @param string     $filename   Filename.
         * @param string     $subdir     The subdirectory to retrieve.
         * @param int        $request_id Warranty request the file belongs to.
         * @param string|int $field_key  Form field the file was uploaded through.
         *
         * @return string
         */
        public static function get_uploaded_file_anchor_tag($filename, $subdir = '', $request_id = 0, $field_key = '')
        {
        }
        /**
         * Returns the default warranty statuses.
         *
         * @return array
         */
        public static function get_default_statuses()
        {
        }
        /**
         * Get shipping providers.
         *
         * @return array
         */
        public static function get_providers()
        {
        }
        /**
         * Include core files.
         */
        public function include_files()
        {
        }
        /**
         * Helper method to properly format a warranty string (e.g. 5 months)
         *
         * @param int    $duration Warranty duration.
         * @param string $unit Duration unit.
         *
         * @return string Formatted warranty string
         */
        public function get_warranty_string($duration, $unit = 'days')
        {
        }
        /**
         * Clear warranty informations from all products.
         */
        public static function clear_all_product_warranties()
        {
        }
        /**
         * Render warranty form.
         *
         * @param string $extra_key Extra key for the field ID in HTML.
         */
        public static function render_warranty_form($extra_key = '')
        {
        }
        /**
         * Render warranty form field.
         *
         * @param string $type Type of field.
         * @param string $key Field key or ID.
         * @param array  $field Field data.
         * @param string $extra_key Extra key for the field ID in HTML.
         */
        public static function render_warranty_form_field($type, $key, $field, $extra_key = '')
        {
        }
        /**
         * Render old warranty form.
         */
        public static function render_old_warranty_form()
        {
        }
        /**
         * Process and save data from fields generated by the form builder
         *
         * @param int $request_id Warranty request ID.
         *
         * @return bool|WP_Error True once the fields are saved. On a WP_Error nothing is saved, and the
         *                       files this call uploaded are removed again (since 2.8.3).
         */
        public static function process_warranty_form($request_id)
        {
        }
        /**
         * Returns a randomized filename.
         *
         * @param string $filename Filename.
         *
         * @return string
         */
        public static function get_randomized_filename($filename)
        {
        }
        /**
         * Make sure we restrict to a specific subset of MIME types, before doing the validation check.
         *
         * @param array $mimes list of supported mimes, by default.
         *
         * @return array restricted list of mimes.
         */
        public static function restrict_allowed_mime_types($mimes)
        {
        }
        /**
         * Get the datetime format to use throughout our views
         *
         * @return string
         */
        public static function get_datetime_format()
        {
        }
    }
}
namespace WooCommerce\Warranty {
    /**
     * Class Update_20221123
     *
     * Purpose of this update:
     * 1. Move all existing warranty request customer uploads and shipping label uploads to the new warranty_uploads folder.
     * 2. Randomize existing warranty request customer uploads' and shipping label uploads' filenames.
     *
     * @package WooCommerce\Warranty
     */
    class Update_20221123
    {
        /**
         * Database version.
         *
         * @var string
         */
        private static string $db_version = '20221123';
        /**
         * List of warranty requests.
         *
         * @var array
         */
        private array $warranty_request_ids = array();
        /**
         * List of shipping labels.
         *
         * @var array
         */
        private array $shipping_label_ids = array();
        /**
         * List of upload fields name.
         *
         * @var array
         */
        private array $customer_upload_field_meta_keys = array();
        /**
         * Initialize update.
         */
        public function __construct()
        {
        }
        /**
         * Set warranty request ids.
         *
         * @return void
         */
        private function set_warranty_request_ids()
        {
        }
        /**
         * A shipping label upload creates a WP attachment and the attachment ID is
         * stored in a post meta field '_warranty_shipping_label' on the
         * warranty_request post type.
         *
         * So, we can just loop through the warranty request IDs and grab those
         * attachment IDs. We'll use those to easily find, move each file and
         * update its path.
         *
         * @return void
         */
        private function set_warranty_shipping_label_ids()
        {
        }
        /**
         * Administrators have the option to add file upload fields to the warranty
         * request form through which customers submit warranty requests.
         *
         * Because the warranty request form is flexible (using a form builder UI),
         * the fields added to the form are saved in the 'warranty_form' WP option.
         * Each field input is saved with the following structure:
         * {"key":1828197948,"type":"file"}
         *
         * When a file is uploaded from the warranty request form, the path is saved to
         * the warranty_request post type meta using the field input key prefixed with
         * '_field_'. So for the example field input above, the post meta key
         * would be '_field_1828197948'.
         *
         * So, we'll save any field inputs of type 'file' so we can search each
         * warranty_request's post meta for those files and move them to the
         * new uploads directory.
         *
         * @return void
         */
        private function set_customer_upload_field_meta_keys()
        {
        }
        /**
         * Run all the necessary updates.
         *
         * @return void
         */
        private function run_updates()
        {
        }
        /**
         * Find all existing shipping labels that aren't in the
         * warranty_uploads/labels directory and move them and
         * update their corresponding WP attachment.
         *
         * Each file is copied and its record updated. The original is deleted only after the record
         * is saved, and before the attachment metadata is generated again. When the record cannot be
         * saved, the copy is removed and the original kept, so a record never points at a file that is
         * gone, and a re-run tries the file again.
         *
         * @return void
         */
        private function maybe_move_and_rename_shipping_labels()
        {
        }
        /**
         * Find all existing customer uploads that aren't in the
         * warranty_uploads/customer directory and move them
         * and update the corresponding post meta field.
         *
         * Each file is copied and its record updated. The original is deleted only after the record
         * is saved. When the record cannot be saved, the copy is removed and the original kept, so a
         * record never points at a file that is gone, and a re-run tries the file again.
         *
         * @return void
         */
        private function maybe_move_and_rename_customer_uploads()
        {
        }
        /**
         * Delete an original upload after its copy is recorded, and log when it cannot be.
         *
         * The record already points at the copy, so a re-run will not retry; the log tells the
         * merchant which file is still at its old public path.
         *
         * @param \WP_Filesystem_Direct $filesystem Filesystem.
         * @param string               $file       Path of the original upload.
         * @return void
         */
        private function delete_original($filesystem, $file)
        {
        }
        /**
         * Whether a stored path is the given path. A defensive guard only.
         *
         * Both update_attached_file() and update_post_meta() also return false when the stored value
         * does not change. That cannot happen here today: $destination is always a new
         * wp_unique_filename() name, and records already in warranty_uploads are skipped earlier. The
         * re-read keeps a write that left the record at the copy's path from being treated as failed.
         *
         * @param mixed  $stored Path read back from the record.
         * @param string $path   Expected path.
         * @return bool
         */
        private static function is_same_path($stored, $path)
        {
        }
        /**
         * Remove a copy whose new path could not be saved, and log it. The original stays.
         *
         * @param \WP_Filesystem_Direct $filesystem Filesystem.
         * @param string               $file       Path of the original upload, which the record still holds.
         * @param string               $copy       Path of the copy in warranty_uploads.
         * @return void
         */
        private function discard_copy($filesystem, $file, $copy)
        {
        }
        /**
         * Set various flags so the plugin doesn't try to
         * run updates after this is done. Redirects go here
         * as well.
         *
         * @return void
         */
        private function complete_updates()
        {
        }
    }
    /**
     * Class Update_20240219
     *
     * Purpose of this update:
     * 1. Add order_id and rma code to post_title and post_parent.
     *
     * @package WooCommerce\Warranty
     */
    class Update_20240219
    {
        /**
         * Database version.
         *
         * @var string
         */
        private static $db_version = '20240219';
        /**
         * List of warranty requests.
         *
         * @var array
         */
        private $warranty_request_ids = array();
        /**
         * Initialize update.
         */
        public function __construct()
        {
        }
        /**
         * Set warranty request ids.
         *
         * @return void
         */
        private function set_warranty_request_ids()
        {
        }
        /**
         * Run all the necessary updates.
         *
         * @return void
         */
        private function run_updates()
        {
        }
        /**
         * Add order_id and rma code to post_title and post_parent.
         *
         * @return void
         */
        private function maybe_set_post_parent()
        {
        }
        /**
         * Set various flags so the plugin doesn't try to
         * run updates after this is done. Redirects go here
         * as well.
         *
         * @return void
         */
        private function complete_updates()
        {
        }
    }
    /**
     * Class Update_20240707
     *
     * Purpose of this update:
     * 1. Add order_id and rma code to post_title and post_parent.
     *
     * @package WooCommerce\Warranty
     */
    class Update_20240707
    {
        /**
         * Database version.
         *
         * @var string
         */
        private static $db_version = '20240707';
        /**
         * Initialize update.
         */
        public function __construct()
        {
        }
        /**
         * Run all the necessary updates.
         *
         * @return void
         */
        private function run_updates()
        {
        }
        /**
         * Update mata data values, replace empty array with empty string.
         *
         * @return void
         */
        private function update_meta_data_values()
        {
        }
        /**
         * Set various flags so the plugin doesn't try to
         * run updates after this is done. Redirects go here
         * as well.
         *
         * @return void
         */
        private function complete_updates()
        {
        }
    }
}
namespace {
    /**
     * Get variation string.
     *
     * @param WC_Order                    $order WC_Order.
     * @param WC_Order_Item_Product|array $item WC_Order_Item_Product.
     * @return string
     */
    function warranty_get_variation_string($order, $item)
    {
    }
    /**
     * Render Return Shipping Tracking Code Form.
     *
     * @param array $request Data from "Return Shipping Tracking Code Form".
     *
     * @return string
     */
    function warranty_return_shipping_tracking_code_form($request)
    {
    }
    /**
     * Render Request Shipping Tracking Code Form.
     *
     * @param array $request Data from "Request Shipping Tracking Code Form".
     *
     * @return string
     */
    function warranty_request_shipping_tracking_code_form($request)
    {
    }
    /**
     * Check whether a value is, or contains at any depth, an object.
     *
     * Warranty data is a small, shallow structure of arrays and scalars, so the walk
     * is bounded by both depth and node count. Depth alone is not enough: a decoded
     * array can reference one sub-array from many slots, which a walk by value sees
     * as exponentially many paths.
     *
     * @since 2.7.12
     *
     * @param mixed $value Value to inspect.
     * @return bool True when an object is found, or the value exceeds either bound.
     */
    function warranty_contains_object($value)
    {
    }
    /**
     * Log a stored warranty value that warranty_maybe_unserialize() refused.
     *
     * The helper returns false for a rejected payload, a row that no longer decodes
     * and a legitimately stored false alike, so the caller cannot tell them apart.
     * The log line records why the value was refused, and its type and size, so a
     * merchant whose warranty data stops showing has something to act on. The value
     * itself is never written to the log: it can hold attacker-supplied bytes.
     *
     * @since 2.7.12
     *
     * @param string $reason Why the value was refused.
     * @param mixed  $value  The refused value.
     * @return void
     */
    function warranty_log_rejected_value($reason, $value)
    {
    }
    /**
     * Unserialize a stored warranty value.
     *
     * Warranty data is only ever an array or a scalar, so decoding is limited to
     * those types and anything else is discarded. Use it on a stored warranty value
     * before treating it as an array: the meta accessor may have decoded the row
     * once already, leaving either a still-serialized string or a live object.
     *
     * @since 2.7.12
     *
     * @param mixed $value Stored meta value.
     * @return mixed The decoded value, or false when it does not decode to warranty data.
     */
    function warranty_maybe_unserialize($value)
    {
    }
    /**
     * Return warranty from order item.
     *
     * @param array $item Item data.
     * @return array
     */
    function warranty_get_order_item_warranty($item)
    {
    }
    /**
     * Get warranty duration.
     *
     * @param array    $warranty Warranty.
     * @param WC_Order $order WC_Order.
     * @return string
     */
    function warranty_get_warranty_duration_string($warranty, $order)
    {
    }
    /**
     * Get a product's warranty details
     *
     * @param int  $product_id Product or variation ID.
     * @param bool $maybe_use_parent false to force loading variation's warranty.
     *
     * @return array
     */
    function warranty_get_product_warranty($product_id, $maybe_use_parent = \true)
    {
    }
    /**
     * Get the default warranty of the given product.
     *
     * Falls back from the product's category warranties to the store-wide default warranty.
     *
     * @param int $product_id WC_Product ID.
     * @return array
     */
    function warranty_get_product_default_warranty($product_id)
    {
    }
    /**
     * Get the formatted warranty string of the given product
     *
     * @param int   $product_id WC_Product ID.
     * @param array $warranty Warranty data.
     * @return string
     */
    function warranty_get_warranty_string($product_id = 0, $warranty = \null)
    {
    }
    /**
     * Switch the duration from plural to singular form depending on the passed $value
     *
     * @param string $duration (e.g. weeks, months).
     * @param int    $value Number of $duration.
     *
     * @return string
     */
    function warranty_trim_duration($duration, $value)
    {
    }
    /**
     * Get the singular or plural form of the given duration.
     *
     * @param string $duration (e.g. weeks, months).
     * @param int    $value Number of $duration.
     * @return string
     */
    function warranty_duration_i18n($duration, $value = 0)
    {
    }
    /**
     * Get the default warranty settings
     *
     * @return array
     */
    function warranty_get_default_warranty()
    {
    }
    /**
     * Get the line total order item meta
     *
     * @param int $warranty_id Warranty ID.
     *
     * @return float
     */
    function warranty_get_item_amount($warranty_id)
    {
    }
    /**
     * Get the total amount of the request item.
     *
     * @param int $warranty_id Warranty ID.
     *
     * @return float
     *
     * @throws Exception If the item is not a product or the request quantity is zero.
     */
    function warranty_get_request_item_amount($warranty_id)
    {
    }
    /**
     * Round an amount down to the store's currency precision.
     *
     * Down rather than to nearest, because every caller is bounding a payout: a hundredth above a
     * balance is worse than a hundredth below it. The multiplication is rounded first so a value a
     * float cannot hold exactly -- 3.61 is stored as 3.6099999999999999 -- does not floor to the
     * cent below.
     *
     * The parameter is untyped because it reaches here from public request handlers.
     *
     * @since 2.8.0
     *
     * @param mixed $amount Amount to round.
     *
     * @return float
     */
    function warranty_floor_to_currency($amount)
    {
    }
    /**
     * Replace the store's own price decimal separator with a dot.
     *
     * Only that separator is replaced. wc_format_decimal() also strips any other comma, so on a store
     * that writes "12.50" (WooCommerce's default) it would read a typed "12,50" as 1250.
     *
     * @since 2.8.2
     *
     * @param string $amount Amount as the merchant typed it.
     *
     * @return string
     */
    function warranty_translate_decimal_separator($amount)
    {
    }
    /**
     * Remove the store's own thousand separator from the whole-number part of an amount.
     *
     * Only an amount that contains the store's decimal separator is changed, and only before its
     * last one, so "1.250,00" on a store that writes "1.250,00" reads as 1250. An amount with no
     * decimal part is left alone: "150.000" can be a grouped number or a dot decimal, and on a
     * store that writes "12.50" a typed "12,50" must not become 1250.
     *
     * @since 2.8.2
     *
     * @param string $amount Amount as the merchant typed it.
     *
     * @return string
     */
    function warranty_strip_thousand_separator($amount)
    {
    }
    /**
     * Format a posted add-on warranty cost for saving, with a dot as its decimal separator.
     *
     * @since 2.8.2
     *
     * @param mixed $amount Add-on cost as the merchant typed it.
     *
     * @return string The cost with a dot decimal, or the sanitized input when it is not a number.
     */
    function warranty_format_addon_amount($amount)
    {
    }
    /**
     * Read a stored add-on warranty cost as a number.
     *
     * Before 2.8.2 a cost was saved as typed, so a comma-decimal store can hold "2,50". Reading it
     * here keeps those costs right without a data migration.
     *
     * @since 2.8.2
     *
     * @param mixed $amount Stored add-on cost.
     *
     * @return float
     */
    function warranty_get_addon_amount($amount)
    {
    }
    /**
     * Format a stored add-on warranty cost for an admin input, in the store's own format.
     *
     * A cost saved before 2.8.2 can hold the store's separators, such as "1.250,00". Localizing it as
     * stored would show "1,250,00", which reads as 1,25 when the form is saved again, so it is
     * normalized first and the field shows "1250,00".
     *
     * @since 2.8.2
     *
     * @param mixed $amount Stored add-on cost.
     *
     * @return string
     */
    function warranty_localize_addon_amount($amount)
    {
    }
    /**
     * Validate an amount a caller asked to move against the balance still available.
     *
     * The parameters are untyped because the amount arrives from a public request handler.
     *
     * @since 2.8.0
     *
     * @param mixed $amount    Requested amount.
     * @param mixed $remaining Balance still available on the warranty request.
     *
     * @return float|WP_Error Validated amount, or WP_Error when it is outside (0, remaining].
     */
    function warranty_validate_refund_amount($amount, $remaining)
    {
    }
    /**
     * Whether a remaining balance is too small to be moved.
     *
     * A balance below one minor currency unit cannot be expressed as an amount, so
     * warranty_validate_refund_amount() rounds it away. Treating such a balance as spendable leaves a
     * request that can neither issue nor resend: it takes the "mint" branch, and the amount it derives
     * from the balance is then rejected as not greater than zero.
     *
     * The parameter is untyped because it arrives from a public request handler.
     *
     * @since 2.8.0
     *
     * @param mixed $remaining Balance still available on the warranty request.
     *
     * @return bool
     */
    function warranty_balance_is_spent($remaining)
    {
    }
    /**
     * Whether anything has already been drawn against a warranty request.
     *
     * The no-amount refund path refunds the request's pre-tax share of the order line, a figure
     * warranty_refund_item() computes for itself and which takes no account of the balance. That is only
     * safe on a request nothing has drawn against yet. Checking the _refunded marker alone is not
     * enough: Warranty_Coupons::send_coupon() records what it issued in _refund_amount without ever
     * setting _refunded, so a balance a coupon has already spent would look untouched.
     *
     * The parameter is untyped because it comes from warranty_load(), whose return passes through the
     * warranty_load filter and can be anything a callback makes it.
     *
     * @since 2.8.0
     *
     * @param mixed $request Warranty request as warranty_load() returns it.
     *
     * @return bool True when the request has been drawn against, or cannot be read.
     */
    function warranty_request_has_drawn_balance($request)
    {
    }
    /**
     * Option name holding the lock for one warranty request.
     *
     * @since 2.8.0
     *
     * @param int $request_id Warranty request ID.
     *
     * @return string
     */
    function warranty_request_lock_name($request_id)
    {
    }
    /**
     * Take an exclusive lock on one warranty request.
     *
     * It guards the refund, coupon and Return Stock actions. Each one is a read, a check and a write
     * (the balance, or the _returned marker), and those steps must not interleave with another
     * caller's. Callers must acquire this BEFORE the read, or the lock protects nothing. Release it
     * from register_shutdown_function(), because PHP does not run finally blocks on exit: the refund
     * and coupon handlers end in wp_send_json() or a redirect.
     *
     * $wpdb->insert() is what makes this atomic: the options table has a unique key on option_name, so
     * a contended INSERT fails rather than overwriting. add_option() cannot stand in for it -- it
     * issues INSERT ... ON DUPLICATE KEY UPDATE and reports success even when another request already
     * holds the lock. A MySQL GET_LOCK() would also be atomic, but WooCommerce avoids it (see
     * BatchProcessingController): it routes to a read replica on split-database setups, and its names
     * are global to the database server, so separate installs sharing a server collide.
     *
     * The parameters are untyped because they arrive from public request handlers.
     *
     * @since 2.8.0
     *
     * @param mixed $request_id Warranty request ID, or, since 2.8.3, an order ID while a request is created.
     * @param mixed $ttl        Seconds before an abandoned lock may be taken over. Must exceed the
     *                          slowest run of the guarded section -- a refund can call out to a
     *                          payment gateway, and time spent waiting on HTTP does not count
     *                          toward max_execution_time.
     *
     * @return string|false Token to release the lock with, or false when another request holds it.
     */
    function warranty_request_lock($request_id, $ttl = 300)
    {
    }
    /**
     * Release a lock taken with warranty_request_lock().
     *
     * Matching on the token as well as the name means a request that overran its TTL and had the lock
     * taken from it cannot delete the row belonging to whoever holds it now.
     *
     * @since 2.8.0
     *
     * @param mixed $request_id Warranty request ID.
     * @param mixed $token      Token returned by warranty_request_lock().
     *
     * @return void
     */
    function warranty_release_request_lock($request_id, $token)
    {
    }
    /**
     * Authorize a money-moving action on a warranty request.
     *
     * Gates the coupon and refund endpoints, which must never act on a nonce alone. Refusals for a
     * missing capability, a post that is not a warranty request, and a record the caller cannot
     * reach all return the same code, so the endpoints disclose nothing about which records exist.
     *
     * The parameters are untyped because they arrive from public request handlers.
     *
     * @since 2.8.0
     *
     * @param mixed $request_id   Warranty request ID.
     * @param mixed $request_type Request type this action requires, or '' to accept any type.
     *
     * @return array|WP_Error Array with 'request', 'order' and 'remaining' keys, or WP_Error on refusal.
     */
    function warranty_authorize_financial_action($request_id, $request_type = '')
    {
    }
    /**
     * Whether a warranty request already has an issued coupon that can be sent again.
     *
     * The parameter is untyped because it arrives from a public request handler.
     *
     * @since 2.8.0
     *
     * @param mixed $request_id Warranty request ID.
     *
     * @return bool
     */
    function warranty_coupon_can_resend($request_id)
    {
    }
    /**
     * Every coupon a warranty request has issued, oldest first.
     *
     * Each coupon is a non-unique `_warranty_coupon` row. A request whose coupon was issued before
     * those rows were recorded is read from its legacy `_coupon_code` meta instead, as one coupon.
     *
     * The parameter is untyped because it arrives from templates and request handlers.
     *
     * @since 2.8.3
     *
     * @param mixed $request_id Warranty request ID.
     *
     * @return array[] List of `array( 'id' => int, 'code' => string, 'amount' => string, 'date' => string )`.
     *                 A row also has `'not_found' => true` when its coupon could not be found when it
     *                 was recorded.
     */
    function warranty_get_request_coupons($request_id)
    {
    }
    /**
     * Record a coupon a warranty request has issued.
     *
     * Call this before the request's legacy `_coupon_code` meta is overwritten with the new code: a
     * request whose earlier coupon was only ever stored there gets that coupon recorded first, so it
     * is not lost from the list.
     *
     * @since 2.8.3
     *
     * @param int        $request_id Warranty request ID.
     * @param int        $coupon_id  Coupon post ID.
     * @param string     $code       Coupon code.
     * @param string|int $amount     Issued amount.
     * @param string     $date       Issue date, in the format current_time( 'mysql' ) returns.
     *
     * @return bool True when every row was recorded. False when one could not be: the caller must
     *              then leave the legacy meta as it is, because it may hold the only record of the
     *              earlier coupon.
     */
    function warranty_record_request_coupon($request_id, $coupon_id, $code, $amount, $date)
    {
    }
    /**
     * Find the coupon that a request's legacy `_coupon_code` meta names.
     *
     * WooCommerce finds only published coupons by code (wc_get_coupon_id_by_code()). A legacy coupon
     * that the merchant set to draft, pending or private still exists, so it is looked up in those
     * statuses too. A published coupon with the code comes first, as WooCommerce finds it. A trashed
     * coupon is not found: it counts as deleted.
     *
     * @since 2.8.3
     *
     * @param mixed $code Coupon code.
     *
     * @return int Coupon ID, or 0 when no coupon outside the trash has the code.
     */
    function warranty_find_legacy_coupon_id($code)
    {
    }
    /**
     * Shape one recorded coupon.
     *
     * @since 2.8.3
     *
     * @param mixed $id        Coupon post ID.
     * @param mixed $code      Coupon code.
     * @param mixed $amount    Issued amount.
     * @param mixed $date      Issue date.
     * @param bool  $not_found Optional. Whether the coupon could not be found when it was recorded.
     *
     * @return array The row has a `not_found` key only when `$not_found` is true.
     */
    function warranty_request_coupon_entry($id, $code, $amount, $date, $not_found = \false)
    {
    }
    /**
     * Get the number of available requests left for the given product in an order.
     *
     * @param int $order_id WC_Order ID.
     * @param int $product_id WC_Product ID.
     * @param int $idx Index.
     *
     * @return int
     */
    function warranty_get_quantity_remaining($order_id, $product_id, $idx)
    {
    }
    /**
     * How many units of an order line the admin New Request form offers.
     *
     * Earlier claims on a variation line are stored under the variation, not its parent, so they are
     * counted under the line's variation ID.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $order_id     WC_Order ID.
     * @param mixed $item         WC_Order_Item_Product object.
     * @param mixed $idx          Order item ID.
     * @param mixed $has_warranty Whether the order has a warranty.
     *
     * @return int The units left to claim; 0 when $item is not a product line.
     */
    function warranty_get_new_request_max_quantity($order_id, $item, $idx, $has_warranty)
    {
    }
    /**
     * Opposite to warranty_get_quantity_remaining()
     *
     * @param int $order_id WC_Order ID.
     * @param int $product_id WC_Product ID.
     * @param int $idx Index.
     * @return int
     */
    function warranty_count_quantity_used($order_id, $product_id, $idx)
    {
    }
    /**
     * Searches for warranty requests for a particular item in an order
     *
     * @param int $order_id WC_Order ID.
     * @param int $product_id WC_Product ID.
     * @param int $idx The index in the WC_Order::get_items results.
     *
     * @return array|bool Array of warranties or false if none are found
     */
    function warranty_search($order_id, $product_id = \null, $idx = \null)
    {
    }
    /**
     * Get all warranty statuses and allow other plugins to add their own
     *
     * @return array
     */
    function warranty_get_statuses()
    {
    }
    /**
     * Reset the statuses to the default value
     */
    function warranty_reset_statuses()
    {
    }
    /**
     * Update a warranty's status
     *
     * @param int    $warranty_id Warranty ID.
     * @param string $new_status Warranty Status.
     */
    function warranty_update_status($warranty_id, $new_status)
    {
    }
    /**
     * Return Warranty Completed Status object.
     *
     * @return WP_Term|false
     */
    function warranty_get_completed_status()
    {
    }
    /**
     * Get the warranty validity date based on the order date and warranty duration
     *
     * @param string $order_date Order date.
     * @param int    $warranty_duration Warranty duration.
     * @param string $warranty_unit Duration unit (e.g. weeks, months).
     *
     * @return string
     */
    function warranty_get_date($order_date, $warranty_duration, $warranty_unit)
    {
    }
    /**
     * Add item to Warranty Request
     *
     * @param string|int $request_id Warranty Request ID.
     * @param string|int $product_id WC_Product ID.
     * @param string|int $order_item_index Item index.
     * @param string|int $quantity Item quantity.
     *
     * @return int
     */
    function warranty_add_request_item($request_id, $product_id, $order_item_index = '', $quantity = 1)
    {
    }
    /**
     * Get Warranty Request items.
     *
     * @param int $request_id Warranty Request ID.
     * @return array|null
     */
    function warranty_get_request_items($request_id)
    {
    }
    /**
     * Process a request for warranty
     *
     * @deprecated
     * @param int    $order_id WC_Order ID.
     * @param int    $product_id WC_Product ID.
     * @param int    $idx Item Index.
     * @param string $request_type Request type.
     * @return int $request_id
     */
    function warranty_process_request($order_id, $product_id, $idx = 0, $request_type = 'replacement')
    {
    }
    /**
     * Create a new warranty request
     *
     * Refused unless the current user may access the order. A guest order has no owner to match, so with
     * no logged-in user (WP-CLI without --user, cron, imports) this returns false; such code can run as a
     * shop manager or call warranty_insert_request() after its own checks.
     *
     * Since 2.8.3 what is claimed is checked too (see warranty_validate_request()): items, product IDs,
     * quantities and the request type; a missing type is stored as 'replacement'. Only one request is
     * created at a time per order.
     *
     * @param array $args Warranty request data.
     * @return int|false|WP_Error Request ID; false when the user may not request these items; WP_Error
     *                            'warranty_invalid_request' when the request is refused,
     *                            'warranty_request_locked' while another request is being created for
     *                            the order, or the error wp_insert_post() returns when the request is
     *                            not saved.
     */
    function warranty_create_request($args = array())
    {
    }
    /**
     * Whether a user may file a goodwill claim on an order: one for an item without a valid warranty.
     *
     * Merchants may, as the admin New Request form offers. The rule is the one
     * warranty_authorize_financial_action() applies: managing warranties is not enough on an order the
     * user bought themselves unless they also manage the store, so a Product Vendors vendor who bought
     * the order is held to the customer rules on it.
     *
     * The parameters are untyped because they arrive from request handlers.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $user  WP User.
     * @param mixed $order WC_Order object.
     *
     * @return bool
     */
    function warranty_user_can_file_goodwill_claim($user, $order)
    {
    }
    /**
     * Whether a value is a whole number written plainly: an int of 0 or more, or a string such as "12".
     *
     * Negative numbers, "012", "1.5", "1e2" and floats are refused, so the value cannot mean something different to the
     * code that stores it than to the code that checked it.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $value Value to check.
     *
     * @return bool
     */
    function warranty_is_plain_whole_number($value)
    {
    }
    /**
     * Whether an add-on warranty value posted at add to cart is one the product page offers.
     *
     * The page offers each configured add-on by its key, and "No warranty" (-1) when the product has
     * the "No warranty" option or an add-on of no duration and no cost, which it shows as "No warranty".
     * Anything else would add the product without the add-on's cost.
     *
     * The parameters are untyped because they arrive from request data and a public filter.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $warranty The product's warranty, as warranty_get_product_warranty() returns it.
     * @param mixed $value    The posted `warranty` value.
     *
     * @return bool
     */
    function warranty_is_valid_addon_selection($warranty, $value)
    {
    }
    /**
     * The item indexes in request data that can name an order line: the scalar values of an array.
     *
     * Request data can nest arrays, which an order item ID, a form field and a URL cannot hold.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $indexes Item indexes from request data.
     *
     * @return array The scalar values, in their order; an empty array when $indexes is not an array.
     */
    function warranty_get_scalar_indexes($indexes)
    {
    }
    /**
     * The product ID requests for an order line are stored under: the variation on a variation line,
     * else the product, as the request forms post it.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $item WC_Order_Item_Product object.
     *
     * @return int The ID, or 0 when $item is not a product line.
     */
    function warranty_get_line_product_id($item)
    {
    }
    /**
     * Check what a new warranty request asks for, before warranty_create_request() stores it.
     *
     * Every item must be a product line of the order, listed once, under the product on that line, with
     * a whole quantity no larger than what is left to claim, read the way warranty_insert_request()
     * stores it. The remedy must be one the store offers. Customers, unlike merchants filing a goodwill
     * claim (see warranty_user_can_file_goodwill_claim()), may only claim on a completed order, items
     * outside a bundle and items with a valid warranty, as the customer form offers.
     *
     * The parameters are untyped because they arrive from request handlers.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $order WC_Order object.
     * @param mixed $args  Request arguments, as warranty_create_request() takes them.
     * @param mixed $user  WP User asking.
     *
     * @return array|WP_Error The arguments with the request type filled in, or why they are refused.
     */
    function warranty_validate_request($order, $args, $user)
    {
    }
    /**
     * Insert a warranty request without checking who is asking.
     *
     * Callers must authorize the request first: warranty_create_request() does it against the current
     * user, and the public return form does it against the order's claim key. Use this for code that runs
     * without a logged-in user and does its own checks, such as imports, WP-CLI commands or scheduled jobs.
     *
     * @since 2.8.1
     * @since 2.8.3 Returns the WP_Error from wp_insert_post() when the post is not saved, instead of 0.
     *
     * @param array $args Warranty request data, as warranty_create_request() takes it.
     * @return int|WP_Error
     */
    function warranty_insert_request($args = array())
    {
    }
    /**
     * Update a warranty request.
     *
     * @param int   $request_id Warranty Request ID.
     * @param array $data Array of data to update.
     * @return bool
     */
    function warranty_update_request($request_id, $data)
    {
    }
    /**
     * Delete Warranty Request.
     *
     * @param int $request_id Warranty Request ID.
     * @return bool
     */
    function warranty_delete_request($request_id)
    {
    }
    /**
     * Loads a warranty request, along with its metadata
     *
     * @param int     $request_id  Warranty Request ID.
     * @param boolean $need_user_check Flag to check if the user validation is needed.
     *
     * @return array|false
     */
    function warranty_load($request_id, $need_user_check = \true)
    {
    }
    /**
     * Check if current user can access warranty.
     *
     * @param WP_User             $user       WP User.
     * @param WC_Order|false|null $order      WC_Order object, false or null.
     * @param int                 $request_id Warranty ID.
     *
     * @return bool
     */
    function warranty_user_has_access($user, $order = \false, $request_id = 0)
    {
    }
    /**
     * Whether a user is allowed for a status in Warranties → Settings → Permissions.
     *
     * The setting lists, per status, the users with access to it: who may change a request that is in
     * that status, and who may move a request into it. Administrators always may, and a status with
     * nobody listed is open to every manager. The settings form saves the user IDs as strings, so they
     * are compared as numbers.
     *
     * The parameters are untyped because they arrive from request handlers and screens.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $user        WP User.
     * @param mixed $status_slug Status slug: the one a request is in, or the one it would move to.
     *
     * @return bool
     */
    function warranty_user_can_edit_status($user, $status_slug)
    {
    }
    /**
     * Check that a user may set a warranty request to a new status.
     *
     * The new status must be a registered one: the status taxonomy is not hierarchical, so
     * wp_set_post_terms() would create a term from any other name, and split a comma list into several.
     * The user must also pass warranty_user_can_edit_status() for the request's current status and for
     * the new one. The request screens use the same check to decide whether to offer the status
     * drop-down and which statuses to list in it.
     *
     * The parameters are untyped because they arrive from request handlers.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $user       WP User.
     * @param mixed $request_id Warranty request ID.
     * @param mixed $new_status Status slug to set.
     *
     * @return true|WP_Error
     */
    function warranty_user_can_change_status($user, $request_id, $new_status)
    {
    }
    /**
     * Check if a user may manage a warranty request from the admin screens.
     *
     * The order's customer also passes warranty_user_has_access(), which is what lets a customer act
     * on their own request from the front end. This check leaves the order out so that branch never
     * applies: Product Vendors roles hold manage_warranties, and a vendor who placed the order must
     * not manage a request they do not fully own through it.
     *
     * @internal
     *
     * @since 2.8.2
     *
     * @param WP_User $user       WP User.
     * @param int     $request_id Warranty request ID.
     *
     * @return bool
     */
    function warranty_user_can_manage_request($user, $request_id)
    {
    }
    /**
     * Load a warranty request for the admin screens.
     *
     * The access check in warranty_load() lets the order's customer in, which is right on the front
     * end. The admin screens use warranty_user_can_manage_request() instead, so a vendor who placed
     * the order does not manage a request they do not fully own. The warranty_load filter still fires.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param int $request_id Warranty request ID.
     *
     * @return array|false
     */
    function warranty_load_managed_request($request_id)
    {
    }
    /**
     * Check if a user may set the return tracking code on a warranty request.
     *
     * The order's customer sets it from the warranty page. Store managers, and vendors who own every
     * item on the request, pass as they do on the admin screens.
     *
     * The warranty page offers the form only once the store has asked for a code and until one is
     * given, so a submission outside that window is refused too.
     *
     * @internal
     *
     * @since 2.8.2
     *
     * @param WP_User $user       WP User.
     * @param int     $request_id Warranty request ID.
     *
     * @return bool
     */
    function warranty_user_can_update_tracking($user, $request_id)
    {
    }
    /**
     * Check a shipping provider key against the provider list.
     *
     * The tracking forms send the provider's sanitize_title() key, and the warranty page looks that
     * key up in the same list to build the tracking link, so any other value breaks that page.
     *
     * @internal
     *
     * @since 2.8.2
     *
     * @param mixed $provider Provider key from the request.
     *
     * @return bool
     */
    function warranty_is_tracking_provider($provider)
    {
    }
    /**
     * Read the submitted return tracking codes, keyed by request ID.
     *
     * Also reads the single `request_id` format that forms rendered before 2.8.3 send. The values are
     * checked by warranty_save_tracking_codes().
     *
     * @internal
     *
     * @param array $data Request data.
     *
     * @return array Arrays with 'code' and 'provider' keys, keyed by request ID.
     *
     * @since 2.8.3
     */
    function warranty_get_submitted_tracking_codes($data)
    {
    }
    /**
     * Keep only the entry of the tracking block whose button was clicked.
     *
     * All blocks share one form, so the browser sends every block. The clicked button sends its
     * request ID as `tracking_request`. A submission without it keeps its entry only in the single
     * `request_id` format of forms rendered before 2.8.3, which holds one block. Keyed fields without
     * it, or a `tracking_request` that does not name a submitted request, keep none.
     *
     * @internal
     *
     * @param array $entries Entries as warranty_get_submitted_tracking_codes() returns them.
     * @param array $data    Request data.
     *
     * @return array The entries to save, keyed by request ID.
     *
     * @since 2.8.3
     */
    function warranty_get_clicked_tracking_codes($entries, $data)
    {
    }
    /**
     * Save the submitted return tracking codes, after checking every entry first.
     *
     * An empty or "0" code is passed over. A request the user can open, but that has a code already or
     * was not asked for one, is skipped, unless its stored code is the submitted one: that counts as
     * saved. Any other refused entry refuses the whole submission.
     *
     * @internal
     *
     * @param WP_User $user    WP User.
     * @param array   $entries Entries as warranty_get_submitted_tracking_codes() returns them.
     *
     * @return array|WP_Error The 'saved', 'skipped' and 'failed' request IDs, or WP_Error on refusal.
     *
     * @since 2.8.3
     */
    function warranty_save_tracking_codes($user, $entries)
    {
    }
    /**
     * Get the notices for the result of a tracking code submission.
     *
     * @internal
     *
     * @param int $saved   Number of codes saved.
     * @param int $skipped Number of requests skipped because they have a code or were not asked for one.
     * @param int $failed  Number of codes that could not be written.
     *
     * @return array List of arrays with 'message' and 'type' keys, for wc_print_notice().
     *
     * @since 2.8.3
     */
    function warranty_get_tracking_code_notices($saved, $skipped, $failed)
    {
    }
    /**
     * Get the transient name that holds a redirect notice for a user.
     *
     * @internal
     *
     * @param int    $user_id User ID.
     * @param string $token   Notice token.
     *
     * @return string
     *
     * @since 2.8.3
     */
    function warranty_redirect_notice_transient($user_id, $token)
    {
    }
    /**
     * Get a notice type the RMA Requests list can print, defaulting to info.
     *
     * @internal
     *
     * @param mixed $type Requested type.
     *
     * @return string One of success, error, warning or info.
     *
     * @since 2.8.3
     */
    function warranty_redirect_notice_type($type)
    {
    }
    /**
     * Store a notice for the current user to show after a redirect.
     *
     * The notice is kept under a random token that only the same user can read back, so a link
     * someone else crafts can't put text on the page.
     *
     * @param string $message Message, not escaped. It is escaped when printed.
     * @param string $type    One of success, error, warning or info. Anything else is stored as info.
     *
     * @return string The token to pass in the warranty_notice query arg, or '' when no user is logged in.
     *
     * @since 2.8.3
     */
    function warranty_add_redirect_notice($message, $type = 'success')
    {
    }
    /**
     * Get the current user's notice for a token, and delete it so it shows once.
     *
     * @param mixed $token Token from the warranty_notice query arg.
     *
     * @return array|null Array with 'message' and 'type' keys, or null when there is none.
     *
     * @since 2.8.3
     */
    function warranty_take_redirect_notice($token)
    {
    }
    /**
     * Store a notice and get the RMA Requests list path that shows it.
     *
     * @param string $message Message, not escaped.
     * @param string $type    One of success, error, warning or info.
     *
     * @return string Path relative to wp-admin.
     *
     * @since 2.8.3
     */
    function warranty_rma_list_notice_path($message, $type = 'success')
    {
    }
    /**
     * Get the HTML for the current user's redirect notice on the RMA Requests list.
     *
     * @param mixed $token Token from the warranty_notice query arg.
     *
     * @return string Escaped HTML, or '' when there is no notice.
     *
     * @since 2.8.3
     */
    function warranty_render_redirect_notice($token)
    {
    }
    /**
     * Add the warranty_notice query arg to the args WordPress removes from admin URLs.
     *
     * Its token is spent once the notice shows, so it has no place in the address bar or in the
     * list's sort and pagination links. WordPress does the same for `updated`.
     *
     * @param mixed $args Query arg names, from the removable_query_args filter.
     *
     * @return mixed
     *
     * @since 2.8.3
     */
    function warranty_removable_query_args($args)
    {
    }
    /**
     * Get the warranty page notice for a warranty_notice query arg.
     *
     * The URL carries a fixed key, never the text, so a crafted link can't put its own words on the page.
     *
     * @param mixed $key Key from the warranty_notice query arg.
     *
     * @return array|null Array with 'message' and 'type' keys for wc_print_notice(), or null for an unknown key.
     *
     * @since 2.8.3
     */
    function warranty_get_page_notice($key)
    {
    }
    /**
     * Get the request IDs to look up the order to go back to, after a tracking code submission.
     *
     * The requests that passed the access check come first. After them, only the first submitted
     * request: the blocks of one form name requests of one order, and a long list of crafted keys
     * must not cost one order lookup each.
     *
     * @internal
     *
     * @param array $entries Entries as warranty_get_submitted_tracking_codes() returns them.
     * @param array $result  The result of warranty_save_tracking_codes().
     *
     * @return int[] Request IDs, in lookup order.
     *
     * @since 2.8.3
     */
    function warranty_get_tracking_code_lookup_ids($entries, $result)
    {
    }
    /**
     * Get the order to go back to after a tracking code submission.
     *
     * Uses the first request the user can open, so the redirect never names another customer's order.
     *
     * @internal
     *
     * @param WP_User $user        WP User.
     * @param int[]   $request_ids Submitted request IDs.
     *
     * @return int Order ID, or 0 when the user can open none of the requests.
     *
     * @since 2.8.3
     */
    function warranty_get_tracking_code_order_id($user, $request_ids)
    {
    }
    /**
     * Handle a tracking code submission from the warranty page, after its nonce check.
     *
     * Keeps only the block of the clicked button, saves it, and finds the order to go back to.
     *
     * @internal
     *
     * @param WP_User $user WP User.
     * @param array   $data Request data.
     *
     * @return array|WP_Error The 'saved', 'skipped' and 'failed' counts and the 'order_id' to go back
     *                        to (0 for none), or WP_Error on refusal.
     *
     * @since 2.8.3
     */
    function warranty_process_tracking_code_submission($user, $data)
    {
    }
    /**
     * The one message every rejected return-form submission shows.
     *
     * Bad keys, emails, order numbers and items all get this same text, so the form cannot be used
     * to find out which orders or items exist.
     *
     * @internal
     *
     * @since 2.8.1
     *
     * @return string
     */
    function warranty_return_form_error_message()
    {
    }
    /**
     * What the return-form page says when it has no claimable order to show a form for.
     *
     * Logged-in customers are pointed to their orders in My Account, where registered orders are claimed,
     * and to the email link for guest orders; everyone else to the email link or logging in.
     *
     * @internal
     *
     * @since 2.8.1
     *
     * @return string Notice HTML.
     */
    function warranty_return_form_guidance()
    {
    }
    /**
     * Find the completed order a return-form claim key belongs to.
     *
     * The parameter is untyped because the key arrives from a public request.
     *
     * @internal
     *
     * @since 2.8.1
     *
     * @param mixed $warranty_key Submitted claim key.
     *
     * @return WC_Order|false
     */
    function warranty_return_form_resolve_order($warranty_key)
    {
    }
    /**
     * Whether the current user may claim the order through the return form.
     *
     * A guest key cannot stand in for the account that owns a registered customer's order, which happens
     * when WooCommerce links past guest orders to a new account or a merchant reassigns the order.
     *
     * @internal
     *
     * @since 2.8.1
     *
     * @param WC_Order $order Order the claim key resolved to.
     *
     * @return bool
     */
    function warranty_return_form_user_can_claim($order)
    {
    }
    /**
     * Check a return-form submission against the order its claim key resolved to.
     *
     * The data values are untyped because they arrive from a public request.
     *
     * @internal
     *
     * @since 2.8.1
     *
     * @param WC_Order $order Order the claim key resolved to.
     * @param array    $data  Submitted 'email', 'order_id' and 'item_idx'.
     *
     * @return WC_Order_Item_Product|false The item being claimed, or false when the submission is not allowed.
     */
    function warranty_return_form_authorize($order, $data)
    {
    }
    /**
     * Whether the order has failed the return form too often to try again yet.
     *
     * Failures are counted per order only. They can only be recorded against an order by someone holding
     * its claim key, and a per-visitor count would trust a spoofable IP and let anyone write rows.
     *
     * @internal
     *
     * @since 2.8.1
     *
     * @param int $order_id Order ID, or 0 when no order resolved.
     *
     * @return bool
     */
    function warranty_return_form_is_throttled($order_id = 0)
    {
    }
    /**
     * Count a rejected return-form submission against the order.
     *
     * The counter lasts 15 minutes from the latest failure.
     *
     * @internal
     *
     * @since 2.8.1
     *
     * @param int $order_id Order ID, or 0 when no order resolved.
     *
     * @return void
     */
    function warranty_return_form_record_failure($order_id = 0)
    {
    }
    /**
     * Check if a user may open a warranty request for the given items of an order.
     *
     * A vendor passes warranty_user_has_access() for an order when they sell any item on it, so a
     * vendor is further limited to the items they own. Store managers and the order's customer may
     * request any item on the order.
     *
     * The parameters are untyped because the indexes arrive from request data.
     *
     * @since 2.8.1
     *
     * @param WP_User             $user    WP User.
     * @param WC_Order|false|null $order   WC_Order object, false or null.
     * @param mixed               $indexes Order item IDs (WC_Order::get_items() keys).
     *
     * @return bool
     */
    function warranty_user_can_request_items($user, $order, $indexes)
    {
    }
    /**
     * Get the order a user may open a warranty request on for the given items.
     *
     * The New Request page and its submit handler both call this before reading any item.
     * Administrators and shop managers pass warranty_user_can_request_items() on their role alone,
     * without an order, so the order is required to exist here.
     *
     * The parameters are untyped because they arrive from request data.
     *
     * @since 2.8.1
     *
     * @param WP_User $user     WP User.
     * @param mixed   $order_id Order ID.
     * @param mixed   $indexes  Order item IDs (WC_Order::get_items() keys).
     *
     * @return WC_Order|false The order, or false when it does not exist or the user may not request these items.
     */
    function warranty_get_requestable_order($user, $order_id, $indexes)
    {
    }
    /**
     * Get product title.
     *
     * @param int $product_id WC_Product ID.
     * @return string
     */
    function warranty_get_product_title($product_id)
    {
    }
    /**
     * Send emails based on status change
     *
     * @uses warranty_variable_replacements()
     * @param int    $request_id Warranty Request ID.
     * @param string $status Status Slug.
     * @param string $prev_status Previous status.
     * @param array  $args {
     *     Optional. Extra values for the placeholders. Since 2.8.3.
     *
     *     @type string[] $coupon_codes Codes {coupon_code} renders instead of the latest one.
     * }
     * @return void
     */
    function warranty_send_emails($request_id, $status, $prev_status = '', $args = array())
    {
    }
    /**
     * Send a tracking request to the customer
     *
     * @param int $request_id Warranty Request ID.
     * @return void
     */
    function warranty_send_tracking_request($request_id)
    {
    }
    /**
     * Return inventory if the store or product's manage inventory is enabled
     *
     * @param int $request_id Warranty Request ID.
     * @return bool|void
     */
    function warranty_return_product_stock($request_id)
    {
    }
    /**
     * Return a warranty request's stock once.
     *
     * Runs warranty_return_product_stock() at most once per request, and only in the returned status.
     * Only a user who may manage the request passes (see warranty_load_managed_request()). Callers
     * must check manage_warranties first, as both handlers do.
     *
     * @since 2.8.3
     *
     * @param mixed $request_id Warranty request ID. Untyped, because it comes from request handlers.
     *
     * @return true|WP_Error
     */
    function warranty_return_request_stock($request_id)
    {
    }
    /**
     * Add return stock note in the order.
     *
     * @param WC_Order   $order Order object.
     * @param int        $quantity Quantity of the product.
     * @param WC_Product $product Product object.
     */
    function warranty_add_return_stock_note($order, $quantity, $product)
    {
    }
    /**
     * Give a full or partial refund on the request's product
     *
     * @since 2.8.0 Added $max_amount.
     * @since 2.8.3 WooCommerce makes the gateway refund. Refuses amounts of 0 or less, amounts above the
     *              order's remaining refundable amount, and refunds WooCommerce did not save.
     *
     * @param int        $request_id Warranty Request ID.
     * @param float|null $amount     If left empty, the request's share of the order line is refunded,
     *                               pre-tax and floored to the store's currency precision.
     * @param float|null $max_amount Ceiling applied to whichever amount is used, supplied or computed.
     *                               Null applies no ceiling.
     * @return true|false|WP_Error True on success.
     *                             False if the request or its order cannot be loaded.
     *                             WP_Error if the refund is refused or fails.
     */
    function warranty_refund_item($request_id, $amount = 0, $max_amount = \null)
    {
    }
    /**
     * Find and replace variable holders. Used by warranty_send_emails()
     *
     * @param string $input String with placeholders to process.
     * @param int    $request_id Warranty Request ID.
     * @param array  $args       Optional. Extra values for the placeholders, as warranty_send_emails() takes them. Since 2.8.3.
     * @return string|false Parsed $input or false when can't load Warranty Request
     */
    function warranty_variable_replacements($input, $request_id, $args = array())
    {
    }
    /**
     * The value an email renders for {coupon_code}.
     *
     * The latest code the request issued, unless the caller passes the codes to render: sending
     * coupons again passes every one that is still usable.
     *
     * @since 2.8.3
     *
     * @param int   $request_id Warranty request ID.
     * @param array $args       Extra values for the placeholders, as warranty_send_emails() takes them.
     *
     * @return string
     */
    function warranty_email_coupon_code($request_id, $args = array())
    {
    }
    /**
     * Generate a unique RMA code
     *
     * @return string $code
     */
    function warranty_generate_rma_code()
    {
    }
    /**
     * Add an order note
     *
     * @param int $warranty_id Warranty Request ID.
     * @return bool
     */
    function warranty_add_order_note($warranty_id)
    {
    }
    /**
     * Get tracking data.
     *
     * @param int $request_id Warranty Request ID.
     * @return array|false
     */
    function warranty_get_tracking_data($request_id)
    {
    }
    /**
     * Check if the store allows refund requests
     *
     * @return bool
     */
    function warranty_refund_requests_enabled()
    {
    }
    /**
     * Check if the store allows coupon requests
     *
     * @return bool
     */
    function warranty_coupon_requests_enabled()
    {
    }
    /**
     * Check if the given order has any warranty requests
     *
     * @param int $order_id WC_Order ID.
     * @return bool
     */
    function warranty_order_has_warranty_requests($order_id)
    {
    }
    /**
     * Get sanitized $_REQUEST data.
     *
     * @return array
     */
    function warranty_request_data()
    {
    }
    /**
     * Sanitize post data.
     *
     * @param array $posts Post data.
     *
     * @return array
     */
    function warranty_post_data_cleaner($posts)
    {
    }
    /**
     * Get sanitized $_POST data.
     *
     * @return array
     */
    function warranty_request_post_data()
    {
    }
    /**
     * Get sanitized $_GET data.
     *
     * @return array
     */
    function warranty_request_get_data()
    {
    }
    /**
     * Get WC order object from warranty request id.
     *
     * @param int $request_id Warranty request ID.
     *
     * @return WC_Order|false
     */
    function warranty_get_order_from_request_id($request_id)
    {
    }
    /**
     * Find the warranty upload a download reference points to.
     *
     * A reference names a customer upload by its request and form field, or a return label by its
     * attachment, never by path. Only the stored file's name is used, looked up in the current
     * warranty_uploads/ folder as the old direct links did, so files still resolve after a site moves.
     * Only file fields are accepted.
     *
     * The parameter is untyped because it arrives from a public request handler.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $ref array( 'request' => int, 'field' => string ) or array( 'attachment' => int ).
     *
     * @return array|WP_Error Array with 'request_id', 'path' and 'subdir' keys, or WP_Error.
     */
    function warranty_resolve_upload($ref)
    {
    }
    /**
     * The warranty request a return label belongs to.
     *
     * A label uploaded through the request panel records its request as the attachment's parent. A
     * label stored before that has no parent, or a parent that is not a warranty request (a label
     * picked in the Media Library keeps the post it was uploaded to). It belongs to the lowest-ID
     * request that references it, trashed requests included, so trashing that request does not hand
     * the label to another one.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param int $attachment_id Label attachment ID.
     *
     * @return int Warranty request ID, or 0 when no request owns the label.
     */
    function warranty_get_label_owner($attachment_id)
    {
    }
    /**
     * Check that a request may use an attachment as its return label, and record it as the owner.
     *
     * Files outside warranty_uploads/ are ordinary media and are accepted as before. A warranty label
     * that belongs to another request is refused. A label stored before owners were recorded, and not
     * referenced by any other request, is recorded as this request's. If that cannot be saved, the
     * label is refused, so it is not stored with no owner.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param mixed $attachment_id Label attachment ID.
     * @param mixed $request_id    Warranty request ID.
     *
     * @return true|WP_Error
     */
    function warranty_claim_label($attachment_id, $request_id)
    {
    }
    /**
     * Whether a warranty form field key is a file upload field.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param string $key Form field key.
     *
     * @return bool
     */
    function warranty_is_file_field($key)
    {
    }
    /**
     * Whether a user may download the files of a warranty request.
     *
     * Anyone who can open the request today can open its files: users with manage_warranties, except
     * Product Vendors vendors, who only see requests they fully own; and the order's own customer.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param WP_User $user       User.
     * @param int     $request_id Warranty request ID.
     *
     * @return bool
     */
    function warranty_user_can_download_upload($user, $request_id)
    {
    }
    /**
     * The MIME type a warranty upload is sent with.
     *
     * Read from the plugin's list of accepted upload types, so a file is sent the same way whoever
     * downloads it.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param string $filename Stored file name.
     *
     * @return string
     */
    function warranty_upload_mime_type($filename)
    {
    }
    /**
     * The download link of a warranty upload.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param array $ref Reference, as warranty_resolve_upload() takes it.
     *
     * @return string
     */
    function warranty_get_upload_download_url($ref)
    {
    }
    /**
     * How a warranty upload is sent: shown in the browser, or saved.
     *
     * Photos and PDFs preview in the browser as they did when the files were served directly.
     *
     * @internal
     *
     * @since 2.8.3
     *
     * @param string $mime File MIME type.
     *
     * @return string 'inline' or 'attachment'.
     */
    function warranty_upload_content_disposition($mime)
    {
    }
    \define('WOOCOMMERCE_WARRANTY_VERSION', '2.8.3');
    // WRCS: DEFINED_VERSION.
    \define('WOOCOMMERCE_WARRANTY_FILE', __FILE__);
    \define('WOOCOMMERCE_WARRANTY_ABSPATH', \trailingslashit(__DIR__));
    \define('WOOCOMMERCE_WARRANTY_INCLUDES_PATH', \WOOCOMMERCE_WARRANTY_ABSPATH . 'includes');
    /**
     * Initialize plugin.
     */
    function wc_warranty_init()
    {
    }
    /**
     * WooCommerce Deactivated Notice.
     */
    function wc_warranty_woocommerce_deactivated()
    {
    }
}