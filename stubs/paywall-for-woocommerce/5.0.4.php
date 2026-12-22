<?php
/**
 * Generated stub declarations for paywall-for-woocommerce 5.0.4.
 * @see https://github.com/woocommerce/php-stubs
 */

namespace WOOPAYWALL\Abstracts {
    /**
     * Class AbstractPaywallProduct
     *
     * @since 4.0.0
     */
    abstract class AbstractPaywallProductSimple extends \WOOPAYWALL\Dependencies\TIVWP\WC\Product\AbstractProductSimple
    {
        /**
         * Setup actions and filters.
         *
         * @inheritDoc
         */
        public function setup_hooks()
        {
        }
        /**
         * This product does not require processing. Orders will be marked as "completed" after payment.
         *
         * @param bool        $true_false Normally, this is true only for virtual downloadable items.
         * @param \WC_Product $product    The product object.
         *
         * @return bool
         */
        public function filter__woocommerce_order_item_needs_processing($true_false, $product)
        {
        }
        /**
         * Method action__admin_init.
         *
         * @since 4.0.0
         * @return void
         */
        public function action__admin_init()
        {
        }
        /**
         * Method get_meta_keys_to_save.
         *
         * @since 4.0.0
         * @return string[]
         */
        protected function get_meta_keys_to_save()
        {
        }
        /**
         * Save the data.
         *
         * @since 4.0.0
         *
         * @param AbstractPaywallProductSimple $product Product object.
         */
        public function action__save_data($product)
        {
        }
        /**
         * We want to sell one at a time.
         *
         * @since 0.0.1
         * @since 3.5.0 Allow disabling this restriction in Settings.
         *
         * @param string $context What the value is for. Valid values are view and edit.
         *
         * @return bool
         */
        public function get_sold_individually($context = 'view')
        {
        }
        /**
         * Override get_virtual().
         *
         * @since        4.0.0
         * @inheritDoc
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public function get_virtual($context = 'view')
        {
        }
        /**
         * Make meta key by adding prefix.
         *
         * @since 4.0.0
         * @since 4.3.0-1 Make non-static and use get_type().
         *
         * @param string $meta_name Name of the meta.
         *
         * @return string
         */
        public function make_meta_key($meta_name)
        {
        }
        /**
         * Returns true if product has custom expiration settings.
         *
         * @since 4.0.0
         *
         * @return bool
         */
        public function has_custom_expiration()
        {
        }
        /**
         * Method get_custom_expiration_value.
         *
         * @since 4.3.0-1
         * @return string
         */
        public function get_custom_expiration_value()
        {
        }
        /**
         * Method get_custom_expiration_units.
         *
         * @since 4.3.0-1
         * @return string
         */
        public function get_custom_expiration_units()
        {
        }
        /**
         * Return custom or global expiration settings.
         *
         * @since 4.0.0
         *
         * @return \WOOPAYWALL\Expiration\ExpireAfter
         */
        public function get_expire_after()
        {
        }
        /**
         * Returns true if the product is purchased and not expired.
         *
         * @since 4.0.0
         * @since 5.0.0 Force false on a cacheable GET in POST-upgrade mode (direct-serve cache).
         *
         * @param array $args Product ID in args['product_id'].
         *
         * @return bool
         */
        public function get_is_active($args = array())
        {
        }
        /**
         * Cached {@see get_is_active()}.
         *
         * @return bool
         */
        public function is_active()
        {
        }
        /**
         * Returns true is the product is purchasable.
         *
         * @since 4.0.0
         * @return bool
         */
        public function get_is_purchasable()
        {
        }
        /**
         * Override is_purchasable(). Cached {@see get_is_purchasable()}
         *
         * @since        4.0.0
         * @inheritDoc
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public function is_purchasable()
        {
        }
        /**
         * No shipping class.
         *
         * @param string $context What the value is for. Valid values are view and edit.
         *
         * @return int
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public function get_shipping_class_id($context = 'view')
        {
        }
        /**
         * Hide "Sale!" label.
         *
         * @param string                       $html    Original Sale badge HTML.
         * @param \WP_Post                     $post    Unused.
         * @param AbstractPaywallProductSimple $product The product object.
         *
         * @return string
         * @noinspection PhpUnusedParameterInspection
         */
        public function action__woocommerce_sale_flash($html, $post, $product)
        {
        }
        /**
         * Print expiration metaboxes.
         *
         * @since 4.0.0
         * @return void
         */
        protected function fieldset_expiration()
        {
        }
        /**
         * Override supports().
         *
         */
        public function supports($feature)
        {
        }
        /**
         * Override add_to_cart_text().
         *
         * @since        0.0.1
         * @since        3.0.0 Show standard text if enabled in settings.
         * @since        4.0.0 Moved to Abstract.
         *
         * @inheritDoc
         */
        public function add_to_cart_text()
        {
        }
        /**
         * Override add_to_cart_description() - the button's aria-label.
         * Must name what the button actually says (Checkout, View, Active...), not WooCommerce's
         * "Add to cart" / "Read more about". Derived from the resolved text, so the Pass's own
         * "Active" is covered too. Not altered -> WooCommerce's default description.
         *
         * @since 5.0.2
         * @inheritDoc
         */
        public function add_to_cart_description()
        {
        }
        /**
         * Get product state ID.
         *
         * @since 4.0.0 Moved to Abstract.
         *
         * @return string
         */
        public function get_state()
        {
        }
        /**
         * Get the add to url used mainly in loops.
         * If already purchased, go to the product page.
         * On archive pages, if not in the cart, to the product page.
         * On single page, go to Checkout with adding to cart. (irrelevant?)
         * If in the cart, just go to Checkout.
         *
         * @since        3.0.0 Show standard button if enabled in settings.
         * @since        4.0.0 Moved to Abstract.
         *
         * @return string
         * @noinspection PhpUnused
         */
        public function add_to_cart_url()
        {
        }
        /**
         * Product permalink.
         *
         * @since        3.4.0
         * @since        4.0.0 Moved to Abstract.
         * @return string
         */
        public function get_permalink()
        {
        }
    }
}
namespace {
    /**
     * Class WC_Product_Paywall
     */
    class WC_Product_Paywall extends \WOOPAYWALL\Abstracts\AbstractPaywallProductSimple
    {
        /**
         * Product type.
         *
         * @var string
         */
        public const PRODUCT_TYPE = 'paywall';
        /**
         * Product tab icon.
         *
         * @since 4.0.0
         * @var string
         * @link  https://developer.wordpress.org/resource/dashicons/#hidden
         */
        public const PRODUCT_ICON = 'f530';
        /**
         * Wrapper to return our product type.
         *
         * @since        0.0.1
         *
         * @param WC_Product|int|false $the_product Post object or post ID of the product.
         *
         * @return false|WC_Product_Paywall|null
         * @noinspection PhpReturnDocTypeMismatchInspection
         */
        public static function wc_get_product($the_product = \false)
        {
        }
        /**
         * Implement get_type_label().
         *
         * @since 4.0.0
         * @inheritDoc
         */
        protected function get_type_label(): string
        {
        }
        /**
         * Setup actions and filters.
         *
         * @since 0.0.1
         *
         * @inheritDoc
         */
        public function setup_hooks()
        {
        }
        /**
         * Implement action__add_to_cart().
         *
         * @since 2.0.0
         * @inheritDoc
         */
        public function action__add_to_cart()
        {
        }
        /**
         * Implement action__woocommerce_product_data_panels().
         *
         * @since 0.0.1
         *
         * @inheritDoc
         */
        public function action__woocommerce_product_data_panels()
        {
        }
        /**
         * Override get_price_html().
         *
         * @since 0.0.1
         * @inheritDoc
         */
        public function get_price_html($deprecated = '')
        {
        }
        /**
         * Implement get_is_purchasable().
         * Returns false if the product cannot be bought:
         * 1. OK to view means "not purchasable" because already purchased.
         * 2. Check parent.
         *
         * @since 0.0.1
         * @inerhitDoc
         */
        public function get_is_purchasable()
        {
        }
        /**
         * URL meta key.
         *
         * @var string
         */
        protected const META_HIDE_DESCRIPTION = '_woopaywall_hide_description';
        /**
         * Hidden media URL meta key.
         *
         * @var string
         */
        public const META_HIDDEN_MEDIA_URL = '_woopaywall_url';
        /**
         * Visible media URL meta key.
         *
         * @var string
         */
        public const META_VISIBLE_MEDIA_URL = '_woopaywall_url_trailer';
        /**
         * Options table key: TWEAK_CART_CHANGE_MESSAGES.
         *
         * @since 3.6.0
         * @var string
         */
        public const OPTION_TWEAK_CART_CHANGE_MESSAGES = 'tweak_cart_change_messages';
        /**
         * Options default: TWEAK_CART_CHANGE_MESSAGES.
         *
         * @since 3.6.0
         * @var string
         */
        public const OPTION_TWEAK_CART_CHANGE_MESSAGES_DEFAULT = 'yes';
        /**
         * Check if a product supports a given feature.
         *
         * Product classes should override this to declare support (or lack of support) for a feature.
         *
         * @since        3.0.0
         *
         * @param string $feature string The name of a feature to test support for.
         *
         * @return bool True if the product supports the feature, false otherwise.
         * @noinspection PhpUnused
         */
        public function supports($feature)
        {
        }
        /**
         * Returns the gallery attachment ids.
         * If purchased, show only the main image. Otherwise, each gallery image will be replaced with the premium content.
         * Alternative: disable `do_action( 'woocommerce_product_thumbnails' );`
         *
         * @param string $context What the value is for. Valid values are view and edit.
         *
         * @return array
         * @noinspection PhpUnused
         */
        public function get_gallery_image_ids($context = 'view')
        {
        }
        /**
         * Custom methods.
         */
        /**
         * Returns true if OK to view the product's hidden media.
         *
         * @since 0.0.1
         * @since 4.0.0 Alias to {@see is_active()}.
         * @return bool
         */
        public function is_ok_to_view()
        {
        }
        /**
         * Returns true if we need to hide the description until paid.
         *
         * @return bool
         */
        public function is_need_to_hide_description()
        {
        }
        /**
         * Allow 3rd parties to validate this item before it's added to cart and add their own notices.
         *
         * @since        3.0.0
         *
         * @param bool   $true_false If true, the item will not be added to the cart. Default: false.
         * @param string $key        Cart item key.
         * @param array  $values     Cart item values e.g. quantity and product_id.
         *
         * @return bool
         * @noinspection PhpUnusedParameterInspection
         */
        public static function filter__woocommerce_pre_remove_cart_item_from_session($true_false, $key, $values)
        {
        }
        /**
         * Do not show "... added to cart" message when we add and go to Checkout in one step.
         *
         * @since 0.0.1
         * @since 3.6.0 Option to disable this in Settings.
         *
         * @param WC_Product[] $products List of products being added.
         * @param string       $message  The message text.
         *
         * @return string
         */
        public static function tweak_added_to_cart_message($message, $products)
        {
        }
        /**
         * Override get_meta_keys_to_save().
         *
         * @since 4.0.0
         * @inheritDoc
         */
        protected function get_meta_keys_to_save()
        {
        }
        /**
         * NO override get_manage_stock.
         *
         * @since 2.0.4 Disabled.
         *
         * @param string $context What the value is for. Valid values are view and edit.
         *
         * @return bool
         * public function get_manage_stock( $context = 'view' ) {
         * return false;
         * }
         */
        /**
         * NO override get_stock_quantity.
         *
         * @since 2.0.4 Disabled.
         *
         * @param string $context What the value is for. Valid values are view and edit.
         *
         * @return int|null
         * public function get_stock_quantity( $context = 'view' ) {
         * return 0;
         * }
         */
        /**
         * NO override get_stock_status.
         *
         * @since 2.0.4 Disabled.
         *
         * @param string $context What the value is for. Valid values are view and edit.
         *
         * @return string
         * public function get_stock_status( $context = 'view' ) {
         * return 'in-stock';
         * }
         */
        /**
         * NO override get_downloadable.
         *
         * @since 2.1.0 Disabled.
         *
         * @param string $context What the value is for. Valid values are view and edit.
         *
         * @return bool
         * <code>
         * public function get_downloadable( $context = 'view' ) {
         * return false;
         * }
         * <code>
         */
    }
    /**
     * Class WC_Product_Pwpass.
     *
     * @since 4.0.0
     */
    class WC_Product_Pwpass extends \WOOPAYWALL\Abstracts\AbstractPaywallProductSimple
    {
        /**
         * Product type.
         *
         * @var string
         */
        public const PRODUCT_TYPE = 'pwpass';
        /**
         * Product tab icon.
         *
         * @since 4.0.0
         * @var string
         * @link  https://developer.wordpress.org/resource/dashicons/#visibility
         */
        public const PRODUCT_ICON = 'f177';
        /**
         * Wrapper to return our product type.
         *
         * @since        4.0.0
         *
         * @param WC_Product|int|false $the_product Post object or post ID of the product.
         *
         * @return false|WC_Product_Pwpass|null
         * @noinspection PhpReturnDocTypeMismatchInspection
         */
        public static function wc_get_product($the_product = \false)
        {
        }
        /**
         * Implement get_type_label().
         *
         * @since 4.0.0
         * @inheritDoc
         */
        protected function get_type_label(): string
        {
        }
        /**
         * Implement action__add_to_cart().
         *
         * @since 4.0.0
         * @inheritDoc
         */
        public function action__add_to_cart()
        {
        }
        /**
         * Implement action__woocommerce_product_data_panels().
         *
         * @since 4.0.0
         *
         * @inheritDoc
         */
        public function action__woocommerce_product_data_panels()
        {
        }
        /**
         * Override add_to_cart_text().
         *
         * @since 4.0.0
         * @inheritDoc
         */
        public function add_to_cart_text()
        {
        }
        /**
         * Override get_price_html().
         *
         * @since 4.0.0
         * @inheritDoc
         */
        public function get_price_html($deprecated = '')
        {
        }
        /**
         * Implement get_is_purchasable().
         *
         * @since 4.0.0
         * @inerhitDoc
         */
        public function get_is_purchasable()
        {
        }
        /**
         * Override get_downloadable().
         *
         * @since 4.0.0
         * @inheritDoc
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public function get_downloadable($context = 'view')
        {
        }
        /**
         * NO Override add_to_cart_url().
         *
         * DO NOT NEED - @see is_purchasable()
         * public function add_to_cart_url() {
         * if ( $this->is_active() ) {
         * return $this->get_permalink();
         * }
         *
         * return parent::add_to_cart_url();
         * }
         */
    }
}
namespace WOOPAYWALL\Abstracts {
    /**
     * Class Hookable.
     *
     * @since 3.0.0
     */
    abstract class Hookable implements \WOOPAYWALL\Dependencies\TIVWP\InterfaceHookable
    {
    }
}
namespace WOOPAYWALL\Admin {
    /**
     * Class BulkEdit
     *
     * @since 4.3.0-0
     */
    class BulkEdit extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Special name for the Bulk Edit form where we do not have the product type.
         *
         * @since 4.3.0-0
         * @type string
         */
        protected const BULK_META_CUSTOM_EXPIRATION = '_woopw_custom_expiration';
        /**
         * Hooks.
         *
         * @since 4.3.0-0
         * @inheritDoc
         */
        public function setup_hooks()
        {
        }
        /**
         * Add our product types to the list of those allowed for Bulk Actions -> Edit.
         *
         * @since 1.0.0
         * @since 4.0.0 Moved to Abstract
         * @since 4.3.0-0 Moved to BulkEdit. It did not work in Abstract.
         *
         * @param string[] $types List of product types.
         *
         * @return string[]
         */
        public static function filter__allow_bulk_edit_prices(array $types): array
        {
        }
        /**
         * Method action__woocommerce_product_bulk_edit_end.
         *
         * @since        4.3.0-0
         * @return void
         */
        public static function action__woocommerce_product_bulk_edit_end()
        {
        }
        /**
         * Method action__woocommerce_product_bulk_edit_save.
         *
         * @since        4.3.0-0
         *
         * @param \WOOPAYWALL\Abstracts\AbstractPaywallProductSimple $product The product.
         *
         * @return void
         */
        public static function action__woocommerce_product_bulk_edit_save($product)
        {
        }
    }
    /**
     * Class Controller
     *
     * @package WOOPAYWALL\Admin
     */
    class Controller extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
    }
    /**
     * Class QuickEdit
     *
     * @since   1.0.0
     *
     * @package WOOPAYWALL\Admin
     */
    class QuickEdit extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Special name for the Quick Edit form where we do not have the product type.
         *
         * @since 4.3.0-1
         * @type string
         */
        protected const QUICK_META_CUSTOM_EXPIRATION = '_woopw_custom_expiration';
        protected const QUICK_META_CUSTOM_EXPIRATION_VALUE = '_woopw_custom_expiration_value';
        protected const QUICK_META_CUSTOM_EXPIRATION_UNITS = '_woopw_custom_expiration_units';
        /**
         * Setup actions and filters.
         *
         * @since 1.0.0
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Display the column content
         *
         * @since 4.3.0-1
         *
         * @param string $column_name
         * @param int    $post_id
         *
         * @return void
         */
        public static function column_display($column_name, $post_id)
        {
        }
        public function action__woocommerce_product_quick_edit_end()
        {
        }
        /**
         * WC shows and handles Quick Edit prices only for 'simple' and 'external' products.
         * In our quick-edit.js, we show the price fields, and here we process the changes.
         *
         * @since 1.0.0
         * @since 4.3.0-1 Allow PWPass product, too.
         *
         * @param \WC_Product $product The product object.
         */
        public function action__woocommerce_product_quick_edit_save($product)
        {
        }
    }
    /**
     * Class Scripting
     */
    class Scripting extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Insert global var(s) to be used by our JS scripts.
         * <code>
         * var WC_Product_Paywall = {"product_type":"paywall"};
         * </code>
         * $post_type = 'product'
         * $pagenow = 'post.php'
         * $action = 'edit'
         *
         * @return void
         */
        public function js_globals()
        {
        }
        /**
         * Hide useless Quick Edit fields.
         *
         * @note         The JS must be embedded.
         *
         * @return void
         * @todo         Add our fields.
         */
        public function js_admin_quick_edit()
        {
        }
    }
    /**
     * Class StatusReport
     *
     * @package WOOPAYWALL\Admin
     */
    class StatusReport extends \WOOPAYWALL\Dependencies\TIVWP\WC\AbstractStatusReport
    {
        /**
         * Render the report.
         *
         * @internal action.
         * @noinspection PhpUnused
         */
        public function action__woocommerce_system_status_report()
        {
        }
    }
    /**
     * Class Tools
     *
     * @package WOOPAYWALL\Admin
     */
    class Tools extends \WOOPAYWALL\Dependencies\TIVWP\WC\AbstractTools
    {
        /**
         * Button(s) on the WooCommerce > Status > Tools page.
         *
         * @see          Tools::reset_all_settings()
         *
         * @param array $tools All tools array.
         *
         * @return array
         * @noinspection PhpUnused
         */
        public function tools(array $tools): array
        {
        }
        /**
         * Delete all options from the database.
         *
         * @return string
         * @noinspection PhpUnused
         */
        public function reset_all_settings()
        {
        }
    }
}
namespace WOOPAYWALL {
    /**
     * Class AdminBar
     *
     * @since 3.10.0
     */
    class AdminBar extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Implement setup_hooks
         *
         * @inheritDoc
         * @since 3.10.0
         */
        public function setup_hooks()
        {
        }
        /**
         * Method is_viewing_single_paywall_product.
         *
         * @since 4.4.1-0
         * @return bool
         */
        private static function is_viewing_single_paywall_product(): bool
        {
        }
        /**
         * Method custom_admin_bar_menu.
         *
         * @since 3.10.0
         *
         * @param \WP_Admin_Bar $wp_admin_bar The WP_Admin_Bar instance, passed by reference.
         *
         * @return void
         */
        public function action__admin_bar_menu($wp_admin_bar)
        {
        }
    }
    /**
     * Class AdminPreview
     *
     * @since 4.0.0
     */
    class AdminPreview extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Admin preview query parameter.
         *
         * @since 2.2.0-beta.1
         *
         * @var string
         */
        public const ADMIN_PREVIEW_QUERY = 'paywall_status';
        /**
         * Returns true if we are in the admin preview mode.
         *
         * @since 2.2.0-beta.1
         * @since 3.10.0 Added null as a neutral value.
         * @return bool|null
         */
        public static function is_set()
        {
        }
        /**
         * Filters the query variables allowed before processing.
         * Add ADMIN_PREVIEW_QUERY to the query vars.
         *
         * @since 2.2.0-beta.1
         *
         * @param string[] $public_query_vars The array of allowed query variable names.
         *
         * @return string[]
         * @noinspection PhpMethodMayBeStaticInspection
         */
        public function filter__query_vars($public_query_vars)
        {
        }
        /**
         * Implement setup_hooks.
         *
         * @since 4.0.0
         * @inheritDoc
         */
        public function setup_hooks()
        {
        }
    }
}
namespace WOOPAYWALL\Alter {
    /**
     * Interface Alter.
     *
     * @since 3.0.0
     */
    interface InterfaceAlter
    {
        /**
         * Settings section ID.
         *
         * @return string
         */
        public static function get_section_id();
        /**
         * Default field option for a specific product state.
         *
         * @param string $product_state [Optional] State of the product: 'PAID', 'IN_CART'.
         *
         * @return string
         * @noinspection PhpUnused
         */
        public static function get_default_option_value($product_state = '');
    }
    /**
     * Class AbstractAlter
     *
     * @package WOOPAYWALL\Alter
     */
    abstract class AbstractAlter extends \WOOPAYWALL\Abstracts\Hookable implements \WOOPAYWALL\Alter\InterfaceAlter
    {
        /**
         * Options table values.
         *
         * @var array<string, string>
         */
        protected const OPTION_VALUE = array('NO_CHANGE' => 'no_change', 'BLANK' => 'blank', 'PAYWALL_TEXT' => 'paywall_text', 'URL_PRODUCT' => 'url_product', 'URL_CART' => 'url_cart', 'URL_CHECKOUT' => 'url_checkout');
        /**
         * Hook priority.
         *
         * @var int
         */
        protected const HOOK_PRIORITY = \WOOPAYWALL\App::HOOK_PRIORITY_LATE;
        /**
         * Options table key.
         *
         * @param string $product_state Product state.
         *
         * @return string
         */
        public static function make_option_key($product_state)
        {
        }
        /**
         * Default field option for a specific product state.
         *
         * @param string $product_state [Optional] State of the product: 'PAID', 'IN_CART'.
         *
         * @return string
         */
        public static function get_default_option_value($product_state = '')
        {
        }
        /**
         * Settings field choices for a specific product state.
         *
         * @param string $product_state State of the product: 'PAID', 'IN_CART'.
         *
         * @return array
         */
        public static function get_field_options($product_state)
        {
        }
        /**
         * Settings field title for a specific product state.
         *
         * @param string $product_state State of the product: 'PAID', 'IN_CART'.
         *
         * @return string
         */
        public static function get_field_title($product_state)
        {
        }
        /**
         * Paywall text for a specific product state.
         *
         * @param string $product_state State of the product: 'PAID', 'IN_CART'.
         *
         * @return string|false False means "do not change".
         */
        protected static function get_paywall_text($product_state)
        {
        }
        /**
         * Returns the settings choice for the product in its current state.
         *
         * @param \WC_Product_Paywall $product Product instance.
         *
         * @return string
         */
        protected static function get_settings_choice($product)
        {
        }
        /**
         * Alter text.
         *
         * @param false              $altered False = do not alter.
         * @param \WC_Product_Paywall $product Product instance.
         *
         * @return false|string If a string returned, it will be used instead of the original text/HTML.
         */
        public function filter__woopaywall_alter_text($altered, $product)
        {
        }
    }
    /**
     * Class AddToCartText
     *
     * @package WOOPAYWALL\Alter
     */
    class AddToCartText extends \WOOPAYWALL\Alter\AbstractAlter
    {
        /**
         * Settings section ID.
         *
         * @return string
         */
        public static function get_section_id()
        {
        }
        /**
         * Paywall text for a specific product state.
         *
         * @param string $product_state State of the product: 'PAID', 'IN_CART'.
         *
         * @return string
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected static function get_paywall_text($product_state)
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
    }
    /**
     * Class AddToCartURL
     *
     * @package WOOPAYWALL\Alter
     */
    class AddToCartURL extends \WOOPAYWALL\Alter\AbstractAlter
    {
        /**
         * Settings section ID.
         *
         * @return string
         */
        public static function get_section_id()
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Settings field choices for a specific product state.
         *
         * @param string $product_state State of the product: 'PAID', 'IN_CART'.
         *
         * @return array
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public static function get_field_options($product_state)
        {
        }
        /**
         * Default field option for a specific product state.
         *
         * @param string $product_state State of the product: 'PAID', 'IN_CART'.
         *
         * @return string
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public static function get_default_option_value($product_state = '')
        {
        }
        /**
         * Alter Add To Cart URL.
         *
         * @param false|string              $altered False = do not alter.
         * @param \WC_Product_Paywall $product Product instance.
         *
         * @return false|string If a string returned, it will be used as the URL.
         */
        public function filter__woopaywall_alter_add_to_cart_url($altered, $product)
        {
        }
        /**
         * If button for available products goes to the product URL, we need to disable AJAX add-to-cart.
         *
         * @return bool
         */
        public static function need_to_disable_ajax_add_to_cart()
        {
        }
    }
    /**
     * Class Controller
     *
     * @package WOOPAYWALL\Alter
     */
    class Controller extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
    }
    /**
     * Class PriceHTML
     *
     * @package WOOPAYWALL\Alter
     */
    class PriceHTML extends \WOOPAYWALL\Alter\AbstractAlter
    {
        /**
         * Settings section ID.
         *
         * @return string
         */
        public static function get_section_id()
        {
        }
        /**
         * Paywall text for a specific product state.
         *
         * @param string $product_state State of the product: 'PAID', 'IN_CART'.
         *
         * @return string|false False means "do not change".
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected static function get_paywall_text($product_state)
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Settings field choices for a specific product state.
         *
         * @param string $product_state State of the product: 'PAID', 'IN_CART'.
         *
         * @return array
         */
        public static function get_field_options($product_state)
        {
        }
    }
}
namespace WOOPAYWALL {
    /**
     * Class App
     */
    class App extends \WOOPAYWALL\Dependencies\TIVWP\AbstractApp implements \WOOPAYWALL\Dependencies\TIVWP\InterfaceHookable
    {
        /**
         * The WooCommerce base URL.
         *
         * @since 4.4.1-2
         * @var string
         */
        protected const URL_WOO = 'https://woocommerce.com/';
        /**
         * WooCommerce's settings tab slug.
         *
         * @since   1.0.0
         * @since   3.9.3 Moved here from \WOOPAYWALL\Settings\Tab.
         *
         * @var string
         */
        public const TAB_SLUG = 'paywall';
        /**
         * Version string to be used in the `ver` parameter of enqueue script/style.
         *
         * @since 4.0.0
         * @var string
         */
        public static $VER = '';
        /**
         * Expiration settings.
         *
         * @since 2.0.0
         *
         * @var Expiration\GlobalSettings
         */
        protected $expiration_global_settings;
        /**
         * Expiration settings getter.
         *
         * @since        2.0.0
         *
         * @return Expiration\GlobalSettings
         * @noinspection PhpUnused
         */
        public function getExpirationGlobalSettings()
        {
        }
        /**
         * Current user lazy getter.
         *
         * @since        2.0.0
         *
         * @return \WOOPAYWALL\User\Customer|\WOOPAYWALL\User\Guest
         * @noinspection PhpMethodMayBeStaticInspection
         */
        public function get_current_user()
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         * @noinspection PhpUnused
         */
        public function setup_hooks()
        {
        }
        /**
         * This runs only after all plugins are loaded.
         *
         * @internal filter.
         */
        public function setup_hooks_after_plugins_loaded()
        {
        }
        /**
         * For both admin and frontend.
         *
         * @note  It's not under {@see admin()} because WC saves settings before the `admin_init` hook.
         *
         * @since 2.0.0
         * @since 4.6.0 Moving here everything that uses translations to avoid WP 6.7+ warning.
         * @return void
         */
        public function both()
        {
        }
        /**
         * Frontend controller.
         *
         * @return void
         */
        public function frontend()
        {
        }
        /**
         * Admin area controller.
         *
         * @return void
         */
        public function admin()
        {
        }
        /**
         * The support URL.
         *
         * @since 2.0.0
         *
         * @var string
         */
        protected $url_support = self::URL_WOO . 'my-account/contact-support/';
        /**
         * Getter for $this->url_support.
         *
         * @since 2.0.0
         *
         * @return string
         */
        public function getUrlSupport()
        {
        }
        /**
         * The docs URL.
         *
         * @since 3.9.3
         * @return string
         */
        public static function url_docs()
        {
        }
        /**
         * The page-caching docs URL (deep link to the caching article).
         *
         * @since 5.0.0
         * @return string
         */
        public static function url_docs_caching()
        {
        }
        /**
         * The "documentation" anchor for the page-caching article, built with the TIVWP HTML helper
         * (the tivwp-external-link class opens it in a new tab via JS). Shared by the two cache-section
         * call sites so the link cannot drift.
         *
         * @since 5.0.0
         * @return string
         */
        public static function link_docs_caching(): string
        {
        }
    }
}
namespace WOOPAYWALL\Cache {
    /**
     * Class BusterMode.
     *
     * @since 5.0.0
     */
    final class BusterMode
    {
        public const AUTO = 'auto';
        public const ON = 'on';
        public const OFF = 'off';
        public const DEFAULT_MODE = self::AUTO;
        /**
         * Effective buster state for a mode + detection result.
         *
         * OFF -> false; ON -> true; AUTO -> follows detection.
         *
         * @param string $mode     One of AUTO/ON/OFF (anything else degrades to AUTO).
         * @param bool   $detected Whether a needs-buster cache was detected.
         * @return bool
         */
        public static function effective(string $mode, bool $detected): bool
        {
        }
        /**
         * Whether front-end detection needs to run for this mode.
         *
         * OFF short-circuits (the opt-out / perf saving); ON and AUTO both run it
         * (ON needs it to choose overlay vs best-effort; AUTO needs it to decide at all).
         *
         * @param string $mode One of AUTO/ON/OFF.
         * @return bool
         */
        public static function runs_detection(string $mode): bool
        {
        }
        /**
         * Coerce any value to a known mode; unknown -> default (AUTO).
         *
         * @param string $mode Candidate value.
         * @return string
         */
        public static function sanitize(string $mode): string
        {
        }
    }
    /**
     * Class CacheBuster.
     *
     * @since 3.4.0
     */
    abstract class CacheAbstract extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Options table key.
         *
         * @since 3.4.1
         *
         * @var string
         */
        public const OPTION_CACHE_BUSTER_ENABLED = 'cache_buster_enabled';
        /**
         * Options table default.
         *
         * @since 3.4.1
         *
         * @var string
         */
        public const OPTION_CACHE_BUSTER_ENABLED_DEFAULT = 'no';
        /**
         * Options table key: the cache-buster mode (Automatic / Always on / Off).
         *
         * Supersedes the legacy boolean OPTION_CACHE_BUSTER_ENABLED. Resolved read-time
         * in {@see get_mode()} (no write migration); the value-set lives in {@see BusterMode}.
         *
         * @since 5.0.0
         *
         * @var string
         */
        public const OPTION_CACHE_BUSTER_MODE = 'cache_buster_mode';
        /**
         * Options table key: force the URL-hash method even when an integrated cache
         * is detected (for a URL-keyed upstream cache / CDN in a stacked setup).
         *
         * @since 4.10.0
         *
         * @var string
         */
        public const OPTION_CACHE_BUSTER_FORCE_URL = 'cache_buster_force_url';
        /**
         * Hash name (cookie + URL query parameter).
         *
         * @since 3.4.0
         * @since 5.0.0 Renamed from the generic 'TIVWP_hash' to the plugin-scoped 'woopaywall_hash'
         *               (pairs with {@see NO_CACHE_COOKIE_NAME}). Request-scoped, so no migration;
         *               an old session cookie simply converges on the next cart-touch.
         * @var string
         */
        protected const HASH_NAME = 'woopaywall_hash';
        /**
         * Empty hash value - when not needed.
         *
         * @since 3.4.0
         * @var string
         */
        protected const HASH_VALUE_NONE = 'default';
        /**
         * Hash value
         *
         * @since 3.4.0
         * @var string
         */
        protected static string $hash_value = '';
        /**
         * Getter for hash.
         *
         * @since 3.4.0
         * @return string
         */
        public static function get_hash(): string
        {
        }
        /**
         * Setter for hash.
         *
         * @since 3.4.0
         *
         * @param string $hash_value The hash value.
         *
         * @return void
         */
        public static function set_hash(string $hash_value)
        {
        }
        /**
         * Un-Setter for hash.
         *
         * @since 3.4.0
         *
         * @return void
         */
        public static function unset_hash()
        {
        }
        /**
         * Is hash set?
         *
         * @since 3.4.0
         *
         * @return bool
         */
        public static function is_hash(): bool
        {
        }
        /**
         * Logged-in cookie name.
         *
         * @since 3.4.0
         * @var string
         */
        protected const LOGGED_IN_COOKIE_NAME = 'woopaywall_logged_in';
        /**
         * "Never cache" cookie name.
         *
         * Presence signals a non-default paywall state (something in the cart or a session
         * purchase). Registered as a never-cache / reject cookie with cookie-reading page
         * caches (e.g. WP Rocket reject cookies), so such a visitor is served fresh from PHP
         * instead of a cached page - and this is honored even when the cache serves via
         * mod_rewrite, where cookie-VARY is bypassed. Distinct from {@see HASH_NAME}, which
         * still drives the URL hash for URL-keyed caches / CDNs.
         *
         * @since 5.0.0
         * @var string
         */
        protected const NO_CACHE_COOKIE_NAME = 'woopaywall_no_cache';
        /**
         * Setup actions and filters, split into three mode-independent layers.
         *
         * The old single gate ("return when the buster is not effectively enabled") collapsed
         * three distinct concerns into one switch. They are now separated so each runs on its
         * own condition:
         *
         *  - {@see setup_cookie_hooks} - ALWAYS (every mode), so a buyer always carries the
         *    never-cache cookie for an admin-configured external cache to exclude.
         *  - {@see setup_js_hooks} - whenever the admin has NOT set the mode to Off (detection
         *    independent); the reload JS is only a vehicle and stays dormant without a mismatch.
         *  - {@see setup_integration_hooks} - only when the buster is effectively enabled; Off is
         *    honored for every cache (it releases this layer and triggers reject-footprint cleanup
         *    via {@see setup_disabled_cleanup_hooks}).
         *
         * @since 3.4.0
         * @since 3.4.1 Check if enabled in Settings.
         * @since 5.0.0 Split into the three layers above (the cookie + not-Off-JS layers no
         *               longer depend on a cache being detected).
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Layer A - issue the cookies that track buyer state (hash, logged-in, never-cache).
         *
         * Front-end only and mode-independent: registered in EVERY mode - including Off and
         * Automatic-with-nothing-detected - so a buyer always carries {@see NO_CACHE_COOKIE_NAME}
         * for an admin-configured external / edge cache to exclude. The cookies are (re)issued on
         * every cart / session change via {@see action__on_cart_change}.
         *
         * @since 5.0.0
         * @return void
         */
        protected function setup_cookie_hooks()
        {
        }
        /**
         * Layer B - embed the reload JS (the footer buster script + the TIVWP library it calls).
         *
         * Front-end only and registered whenever the mode is not Off. Skipped for requests we
         * never act on (AJAX, non-cart POST, bots) via {@see is_request_to_ignore}.
         *
         * @since 5.0.0
         * @return void
         */
        protected function setup_js_hooks()
        {
        }
        /**
         * Layer C/D - write the active backend's cache config and (generic path) the URL hash.
         *
         * Runs only when the buster is effectively enabled. Admin-side it persists our reject
         * cookie into the integrated plugin's own config (the front end reads that config
         * before this plugin loads, so it cannot be a runtime filter). Front-end it wires the
         * URL-hash machinery for the generic path (integrated backends opt out via
         * {@see uses_url_hash}, so their {@see action__init} is a no-op).
         *
         * @since 5.0.0
         * @return void
         */
        protected function setup_integration_hooks()
        {
        }
        /**
         * Layer C/D inverse - when the buster is NOT effectively enabled (Off, or Auto with nothing
         * detected), remove any reject footprint a prior On/Auto run persisted into a foreign cache's
         * config. Without this, that stale entry would keep rejecting buyers and Off would not actually
         * release freshness. Admin-side only (the foreign plugin must be loaded to edit its config) and
         * idempotent: {@see unregister_reject_cookie} is a no-op for backends that never persist, and
         * once removed it finds nothing to do on later admin_init passes.
         *
         * @since 5.0.0
         * @return void
         */
        protected function setup_disabled_cleanup_hooks()
        {
        }
        /**
         * Setup frontend redirect.
         *
         * @since 3.5.0
         *
         * @return void
         */
        protected function setup_frontend_redirect()
        {
        }
        /**
         * Setup backend redirect.
         *
         * @since 3.5.0
         *
         * @return void
         */
        protected function setup_backend_redirect()
        {
        }
        /**
         * Main callback.
         * Hooked to "init" to know whether the user is logged-in or not.
         *
         * @since 3.4.0
         * @since 5.0.0 Skip the URL-hash machinery in POST-upgrade mode (clean cacheable URLs).
         *
         * @return void
         */
        public function action__init()
        {
        }
        /**
         * Whether this implementation emits the URL hash (and the backend redirect).
         *
         * True for the generic path, where the URL hash IS the cache-vary mechanism.
         * The integrated backends register our cookie instead (all of them reject it -
         * never cache or serve a carrier) and override this to opt in only when the URL hash is forced -
         * see {@see is_url_hash_forced} - so a URL-keyed upstream cache is also covered.
         *
         * @since 4.10.0
         *
         * @return bool
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Whether to force the URL-hash method even when an integrated cache is active.
         *
         * For sites where a URL-keyed upstream cache (CDN / host page cache) sits in
         * front of a WordPress caching plugin: the integrated cookie registration alone
         * does not satisfy the upstream layer, so the URL hash is layered on top (the
         * integrated cookie registration still runs).
         *
         * @since 4.10.0
         *
         * @return bool
         */
        public static function is_url_hash_forced(): bool
        {
        }
        /**
         * Current cache-buster mode, resolving the new option over the legacy checkbox.
         *
         * The select always stores a value, so a present option means the new model is in
         * use; an absent option means a pre-migration site, where we derive the mode from
         * the legacy cache_buster_enabled checkbox ('yes' -> ON, else AUTO). Read-time
         * only - the one-time persist happens admin-side.
         *
         * @since 5.0.0
         *
         * @return string One of BusterMode::AUTO/ON/OFF.
         */
        public static function get_mode(): string
        {
        }
        /**
         * Is the cache buster - the FRESHNESS machinery - effectively on for this request?
         *
         * Governs only freshness: keeping a BUYER off a stale public cache entry (the reject-cookie
         * registration into the active backend, the generic URL hash, the reload JS). It does NOT
         * govern safety - the paid view is never cached in any mode, via the always-on never-cache-paid
         * policy in {@see \WOOPAYWALL\Frontend\Controller} (DONOTCACHEPAGE + nocache_headers), so a
         * non-buyer can never be served paid content regardless of this.
         *
         * Honors the stored mode for EVERY cache, integrated or not: off -> false; on -> true;
         * auto -> on iff a cache is detected. Off therefore releases our freshness handling even when a
         * supported cache is active - the admin's opt-out - and the worst case is a buyer seeing a
         * cached public page until they refresh, never a leak.
         *
         * @since 5.0.0
         * @since 5.0.0 Honor Off for an active integrated backend too (freshness is the admin's to
         *               turn off; safety is independent and unaffected). Previously enforced on.
         *
         * @return bool
         */
        public static function is_buster_effectively_enabled(): bool
        {
        }
        /**
         * Add hash to URLs.
         *
         * @since 3.5.0
         *
         * @return void
         */
        protected function add_hash_to_urls()
        {
        }
        /**
         * Callback to regenerate hash.
         *
         * @since 3.4.0
         *
         * @return void
         */
        public function action__on_cart_change()
        {
        }
        /**
         * Debug: log hook name and user agent on cart change.
         * Call from action__on_cart_change() when needed.
         *
         * @noinspection PhpUnused
         * @return void
         */
        protected function debug_log_cart_change()
        {
        }
        /**
         * Callback to redirect to URL with hash.
         *
         * @since 3.4.0
         *
         * @return void
         */
        public function action__template_redirect()
        {
        }
        /**
         * Callback to put JS that redirects cached page
         * if the hash there doesn't match the current one.
         *
         * @since        3.4.0
         * @since        5.0.0 Bake the public hash in POST-upgrade mode so buyers POST to upgrade.
         */
        public function action__wp_footer()
        {
        }
        /**
         * Callback to add hash to the Paywall product URLs.
         *
         * @see   filter__woocommerce_loop_product_link for the additional functionality.
         *
         * @since 3.4.0
         *
         * @param string $permalink The URL.
         *
         * @return string
         */
        public function filter__woopaywall_product_permalink(string $permalink): string
        {
        }
        /**
         * Callback to add hash to the page link.
         *
         * @param string $link    The page's permalink.
         * @param int    $post_id The ID of the page.
         * @param bool   $sample  Is it a sample permalink.
         *
         * @todo Filter to add pages manually.
         * @return string
         */
        public function filter__page_link(string $link, int $post_id, bool $sample): string
        {
        }
        /**
         * Callback to add hash to the Paywall product URLs in WooCommerce loops.
         *
         * @since 3.4.0
         *
         * @param string                             $permalink The URL.
         * @param \WOOPAYWALL\Abstracts\AbstractPaywallProductSimple|mixed $product   The product object expected, but can be anything.
         *
         * @return string
         */
        public function filter__woocommerce_loop_product_link(string $permalink, $product): string
        {
        }
        /**
         * Callback to add hash to the links to WooCommerce category/tag archives.
         *
         * @since        3.4.0
         *
         * @param string         $termlink Term link URL.
         * @param \WP_Term|mixed $term     (Unused) Term object.
         * @param string         $taxonomy Taxonomy slug.
         *
         * @noinspection PhpUnusedParameterInspection
         */
        public function filter__term_link(string $termlink, $term, string $taxonomy): string
        {
        }
        /**
         * Callback to see WooCommerce attributes in Admin -> Menus.
         *
         * @since 3.4.0
         *
         * @param bool   $yes_no To show or not.
         * @param string $name   The attribute name.
         *
         * @return bool
         */
        public static function filter__woocommerce_attribute_show_in_nav_menus(bool $yes_no = false, string $name = ''): bool
        {
        }
        /**
         * Return true is taxonomy is one of WooCommerce's.
         *
         * @since 3.4.0
         *
         * @param string $taxonomy Taxonomy name.
         *
         * @return bool
         */
        protected function is_woocommerce_taxonomy(string $taxonomy): bool
        {
        }
        /**
         * (Un)Set cookie unless already.
         *
         * @since 3.5.0
         *
         * @param string $name  Cookie name.
         * @param string $value Cookie value.
         *
         * @return void
         */
        protected function maybe_set_cookie(string $name, string $value)
        {
        }
        /**
         * Set / clear the hash cookie to match the current buyer state.
         *
         * Present (the 12-hex digest) only for a buyer (cart or session purchase); DELETED for a
         * non-buyer. The presence of this cookie therefore means exactly "this visitor is a buyer" -
         * the same invariant as {@see set_no_cache_cookie}. We do NOT write the `default` sentinel
         * for a non-buyer: an absent cookie reads as "" in the buster JS, which already means "not a
         * buyer, do not reload" (the {@see HASH_VALUE_NONE} sentinel is still BAKED into the public
         * HTML - that bake is the mismatch target a real buyer's cookie reloads against, and is
         * independent of this cookie).
         *
         * @since 3.4.0
         * @since 5.0.0 Delete for a non-buyer instead of writing the `default` sentinel (cookie
         *               presence == buyer; mirrors {@see set_no_cache_cookie}).
         *
         * @return void
         */
        protected function set_hash_cookie()
        {
        }
        /**
         * Set the logged-in cookie for a logged-in user; DELETE it (when present) for a guest.
         *
         * A guest gets no cookie at all (presence == logged in, like {@see set_no_cache_cookie}):
         * W3 Total Cache 2.11.1+ never stores a response that sends Set-Cookie, so writing 'N' to
         * every first-time visitor made W3TC cache nothing for them.
         *
         * @since 3.4.0
         * @since 5.0.4 Delete for a guest instead of writing 'N'.
         *
         * @return void
         */
        protected function set_logged_in_cookie()
        {
        }
        /**
         * Set / clear the "never cache" cookie to match the current hash state.
         *
         * Present (= '1') when the hash is non-default (cart or session purchase), absent
         * otherwise. A reject cookie is matched by PRESENCE, not value, so it must be DELETED
         * - not set to '0' - when the state returns to default, or the visitor would stay
         * uncached forever.
         *
         * @since 5.0.0
         * @return void
         */
        protected function set_no_cache_cookie()
        {
        }
        /**
         * Persist this backend's never-cache cookie into the third-party cache plugin's own
         * reject / exclude configuration.
         *
         * Foreign page caches read their stored config BEFORE this plugin loads (the
         * advanced-cache drop-in, a pre-WordPress engine, the baked .htaccess), so a runtime
         * filter cannot reach them - the cookie NAME must be persisted into their config.
         * Implementations must be additive and idempotent: add {@see NO_CACHE_COOKIE_NAME}
         * only when absent, never clobber the user's own entries, and skip the write entirely
         * when it is already present (some backends clear their whole cache on every save).
         *
         * Default: a no-op. WP Rocket consumes the cookie via a runtime filter, so only the
         * persisting backends override this: Jetpack Boost (its pre-WordPress boost-cache-extra.php),
         * Hummingbird, W3 Total Cache, WP Fastest Cache and WP Super Cache (their reject / exclude lists).
         *
         * @since 5.0.0
         * @return void
         */
        public function register_reject_cookie()
        {
        }
        /**
         * Inverse of {@see register_reject_cookie}: remove our never-cache cookie from the
         * third-party config. Run on deactivation, while the foreign plugin is still loaded.
         *
         * @since 5.0.0
         * @return void
         */
        public function unregister_reject_cookie()
        {
        }
        /**
         * Delete a cookie (past expiry) when it is currently set.
         *
         * @since 5.0.0
         *
         * @param string $name Cookie name.
         *
         * @return void
         */
        protected function maybe_delete_cookie(string $name)
        {
        }
        /**
         * Generate hash value.
         *
         * @since 3.4.0
         * @since 4.4.2 Do not try to get_cart_hash() before `wp_loaded`.
         *
         * @return void
         */
        protected function generate_hash_value()
        {
        }
        /**
         * Maybe add hash to URL.
         *
         * @since 3.4.0
         *
         * @param string $url URL.
         *
         * @return string
         */
        protected function maybe_add_hash_to_url(string $url): string
        {
        }
        /**
         * Does the current page have products?
         * Could be a WC page or a page with WC blocks.
         *
         * @since 3.4.0
         *
         * @return bool
         */
        protected function is_hash_required_for_the_current_page(): bool
        {
        }
        /**
         * Does a specific page have products?
         * Could be a WC page or a page with WC blocks.
         *
         * @since 3.4.0
         *
         * @param \WP_Post $page Page object.
         *
         * @return bool
         */
        protected function is_hash_required_for_page(\WP_Post $page): bool
        {
        }
        /**
         * Does page/post have WooCommerce blocks?
         *
         * @since 3.4.0
         * @since 4.4.3-0 Fix: remove type because we can come here with `get_post()` returned null.
         *
         * @param \WP_Post|mixed $page The page
         *
         * @return bool
         * @todo  Move to TIVWP
         */
        protected function has_woocommerce_blocks($page): bool
        {
        }
        /**
         * Recursively scan parsed blocks for any WooCommerce block.
         *
         * `parse_blocks()` returns only the TOP-level blocks; a Woo block nested
         * inside a layout container (core/group, core/columns, core/cover, ...) lives
         * under `innerBlocks`. A flat scan misses it, so the page is misclassified as
         * carrying no products. Recurse so a nested Woo block still counts.
         *
         * @since        5.0.0
         *
         * @param array $blocks Parsed blocks (from parse_blocks(), or an innerBlocks array).
         *
         * @return bool
         * @noinspection PhpIfCanBeMergedWithSequentialConditionInspection
         */
        protected function blocks_contain_woocommerce(array $blocks): bool
        {
        }
        /**
         * Is request to be ignored?
         *
         * @since 3.4.0
         *
         * @return bool
         */
        protected function is_request_to_ignore(): bool
        {
        }
        /**
         * Not our business: robots.txt, favicon.ico, etc.
         *
         * @since 3.4.0
         *
         * @return bool
         * @todo  Move to TIVWP
         */
        protected function is_service_page_requested(): bool
        {
        }
        /**
         * Redirect to the URL with the correct hash, if necessary.
         *
         * @since 3.4.0
         *
         * @return void
         */
        protected function maybe_redirect()
        {
        }
    }
    /**
     * Class CacheAdvisor
     *
     * Builds the Status notice rendered below the Cache "Operating mode" control (a WooCommerce
     * 'notice' field). ALWAYS returns a line - even when nothing is detected - so the box is never
     * empty. Driven only by signals we can trust:
     *
     *   - The mode is Off while any cache is active (warning): freshness handling is released - a buyer
     *     may be served a cached public page until they refresh - while paid content stays safe (the
     *     never-cache-paid policy is independent of the mode).
     *   - An INTEGRATED backend is active and the mode is not Off (success): the site is fully supported
     *     (cookie-reject), handled automatically, nothing to do.
     *   - The WP_CACHE constant is set, not integrated, mode not Off (warning): no-cache headers prevent
     *     a leak but freshness is the admin's to verify; point at the cookie to exclude + the docs.
     *   - Nothing detected (info): say so - and that an external / CDN cache in front of WordPress is
     *     invisible from here, so it cannot be confirmed on this page.
     *
     * Deliberately does NOT invent unknown-cache detection: the direct-serve marker scan is dormant, so
     * the only trustworthy "a cache is present" front we have here is the WP_CACHE constant - hence the
     * explicit caveat in the nothing-detected line.
     *
     * @since 5.0.0
     */
    class CacheAdvisor
    {
        /**
         * The presence cookie an admin must exclude in an un-integrated cache. Mirror of
         * {@see CacheAbstract::NO_CACHE_COOKIE_NAME} (a literal here, for display copy).
         *
         * @since 5.0.0
         * @var string
         */
        private const COOKIE_NAME = 'woopaywall_no_cache';
        /**
         * Cache-state codes returned by {@see state}.
         *
         * @since 5.0.0
         * @var string
         */
        private const STATE_OFF = 'off';
        private const STATE_SUPPORTED = 'supported';
        private const STATE_UNINTEGRATED = 'unintegrated';
        private const STATE_NONE = 'none';
        /**
         * The notice TONE for the current state: one of info / success / warning (the WC 'notice' tint).
         *
         * @since 5.0.0
         * @return string
         */
        public static function status_notice_type(): string
        {
        }
        /**
         * The status MESSAGE for the current state, prefixed with the "Status:" label. Inline HTML
         * (the 'notice' field wraps it in <p>). Always populated, so the box is never empty.
         *
         * @since 5.0.0
         * @return string
         */
        public static function status_text(): string
        {
        }
        /**
         * Resolve the current cache state from the two trustworthy signals plus the stored mode.
         *
         * @since 5.0.0
         * @return string One of the STATE_* codes.
         */
        private static function state(): string
        {
        }
        /**
         * Reassurance: a supported cache is active (mode not Off), handled automatically.
         *
         * @since 5.0.0
         * @return string
         */
        private static function supported_text(): string
        {
        }
        /**
         * Warning: the mode is Off while a cache is active. Off releases freshness handling, so a buyer
         * may be served a cached public page until they refresh - but paid content is still never cached
         * (the never-cache-paid policy is independent of the mode), so nothing leaks.
         *
         * @since 5.0.0
         * @return string
         */
        private static function off_with_cache_text(): string
        {
        }
        /**
         * Warning: a page cache is present (WP_CACHE set) that we do not integrate with.
         *
         * @since 5.0.0
         * @return string
         */
        private static function unintegrated_text(): string
        {
        }
        /**
         * Neutral: nothing detected here, with the honest caveat that an external / CDN cache in front
         * of WordPress cannot be seen from this page.
         *
         * @since 5.0.0
         * @return string
         */
        private static function none_text(): string
        {
        }
    }
    /**
     * Class CacheCacheEnabler
     *
     * Cache Enabler is a PHP-served page cache (an `advanced-cache.php` drop-in). It excludes a request
     * from BOTH caching and serving when one of its cookies matches the `excluded_cookies` setting -
     * checked in `Cache_Enabler_Engine::is_excluded()` on the write path (`end_buffering`) AND the serve
     * path (`deliver_cache`), pre-WordPress. So we register our presence cookie
     * {@see CacheAbstract::NO_CACHE_COOKIE_NAME} there and the carrier falls through to fresh PHP.
     *
     * Unlike the array-based backends, `excluded_cookies` is a single REGEX string (matched against each
     * cookie NAME). We add our cookie as a top-level alternation (`...|woopaywall_no_cache`) so it never
     * disturbs the admin's own pattern, and remove it symmetrically. When the setting is empty Cache
     * Enabler falls back to a built-in default ({@see DEFAULT_EXCLUDED_COOKIES}); we seed that default
     * PLUS our cookie so the logged-in / postpass exclusions are preserved, and restore the empty value
     * (built-in default) on unregister.
     *
     * The setting lives in the on-disk settings file (regenerated from the `cache_enabler` option and
     * read before this plugin loads), so it is PERSISTED via the option + a settings-file rewrite - a
     * runtime filter cannot reach the pre-WordPress serve path. Done on `admin_init`
     * (see {@see CacheAbstract::setup_hooks}).
     *
     * The gated (paid) view is never cached regardless: the always-on never-cache-paid policy in
     * {@see \WOOPAYWALL\Frontend\Controller} defines DONOTCACHEPAGE, which Cache Enabler honors at write
     * time; the reject cookie additionally keeps the in-cart / buyer visitor fresh on listing pages.
     *
     * @since 5.0.0
     */
    class CacheCacheEnabler extends \WOOPAYWALL\Cache\CacheAbstract
    {
        /**
         * Cache Enabler's built-in default cookie-exclusion regex (used when `excluded_cookies` is
         * empty). Mirrored here so that, when we have to set the value, the default exclusions
         * (logged-in / postpass / comment author) are preserved alongside our cookie.
         *
         * @since 5.0.0
         * @var string
         */
        private const DEFAULT_EXCLUDED_COOKIES = '/^(wp-postpass|wordpress_logged_in|comment_author)_/';
        /**
         * The value we write into `excluded_cookies` when it was empty: the built-in default plus our
         * cookie as a top-level alternation. On unregister, this exact value is restored to empty.
         *
         * @since 5.0.0
         * @var string
         */
        private const SEEDED_EXCLUDED_COOKIES = '/^(wp-postpass|wordpress_logged_in|comment_author)_|woopaywall_no_cache/';
        /**
         * Is Cache Enabler caching active (engine started)?
         *
         * `Cache_Enabler_Engine::$started` is true only when the drop-in started the engine for this
         * request (settings loaded), i.e. caching is actually live - not merely the plugin present.
         *
         * @since 5.0.0
         * @return bool
         */
        public static function is_active(): bool
        {
        }
        /**
         * Cache Enabler rejects (never caches/serves) a visitor carrying our presence cookie, so the URL
         * hash is not needed. Emit it only when forced, to also cover a URL-keyed upstream cache (CDN)
         * in a stacked setup.
         *
         * @since 5.0.0
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Register our presence cookie into Cache Enabler's `excluded_cookies` regex. Idempotent.
         *
         * @since 5.0.0
         * @return void
         */
        public function register_reject_cookie()
        {
        }
        /**
         * Remove our presence cookie from Cache Enabler's `excluded_cookies` regex.
         *
         * @since 5.0.0
         * @return void
         */
        public function unregister_reject_cookie()
        {
        }
        /**
         * Add our cookie to an `excluded_cookies` regex as a top-level alternation.
         *
         * Empty -> the built-in default plus our cookie. Otherwise -> insert `|woopaywall_no_cache`
         * before the closing delimiter, preserving the pattern body and any flags. Top-level `|` is the
         * lowest-precedence operator, so this reads as "(admin pattern) OR (our cookie)" and never
         * disturbs the admin's anchors.
         *
         * @since 5.0.0
         *
         * @param string $current The current regex (possibly empty).
         *
         * @return string
         */
        private static function add_cookie_to_regex(string $current): string
        {
        }
        /**
         * Remove our cookie from an `excluded_cookies` regex, reversing {@see add_cookie_to_regex}.
         *
         * @since 5.0.0
         *
         * @param string $current The current regex.
         *
         * @return string Empty string when we restore the built-in default.
         */
        private static function remove_cookie_from_regex(string $current): string
        {
        }
        /**
         * Persist the modified settings: update the `cache_enabler` option (its update hook regenerates
         * the on-disk settings file) and rewrite the settings file explicitly so the pre-WordPress
         * engine reads the new value regardless of hook timing on this request.
         *
         * @since 5.0.0
         *
         * @param array $settings The full settings array.
         *
         * @return void
         */
        private static function persist_settings(array $settings)
        {
        }
    }
    /**
     * Class CacheController
     *
     * @since 3.5.0
     */
    class CacheController extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup hooks.
         *
         * One backend wins per request. Each integrated backend registers our presence cookie
         * into its own config so a non-default visitor is kept off the shared cache entry and
         * the URL hash is skipped: Jetpack Boost, WP Rocket, WP Super Cache, Hummingbird,
         * W3 Total Cache, WP Fastest Cache, Cache Enabler and WP-Optimize all reject it (never cache
         * or serve a carrier) and fall through to a fresh PHP render. Any unrecognized page cache
         * falls through to the generic URL-hash path.
         *
         * @since 3.5.0
         * @since 5.0.0 Added the Hummingbird, W3 Total Cache and WP Fastest Cache branches; every
         *               integrated backend except Boost moved from cookie-vary to cookie-reject.
         * @since 5.0.0 Added the Cache Enabler and WP-Optimize branches (cookie-reject).
         * @since 5.0.0 Jetpack Boost moved to cookie-reject too (boost-cache-extra.php).
         */
        public function setup_hooks()
        {
        }
        /**
         * Resolve the cache backend that owns this request: the first active integrated plugin,
         * or the generic URL-hash handler when none is recognized. One backend wins per request;
         * the priority order is fixed (first match in the list below).
         *
         * @since 5.0.0
         *
         * @return CacheAbstract
         */
        private static function resolve_backend(): \WOOPAYWALL\Cache\CacheAbstract
        {
        }
        /**
         * Is one of our INTEGRATED backends active (a recognized plugin we register the presence
         * cookie into)? High-confidence detection - each backend's own is_active() (real
         * class/function/engine probe, not a fragile .htaccess marker).
         *
         * Drives AUTO-mode detection ({@see is_any_cache_detected}) and the {@see CacheAdvisor} status.
         * The stored mode is honored for every cache including integrated ones: Off releases the
         * freshness machinery (and triggers reject-footprint cleanup), while safety (the never-cache-paid
         * policy in {@see \WOOPAYWALL\Frontend\Controller}) is independent and always on.
         *
         * @since 5.0.0
         *
         * @return bool
         */
        public static function is_integrated_backend_active(): bool
        {
        }
        /**
         * Is ANY recognized page cache active - an integrated backend or a direct-serve trace?
         *
         * Drives AUTO mode. The integrated set is {@see is_integrated_backend_active}; the direct-serve
         * trace (a cache we do NOT integrate, detected from the site .htaccess) comes from PostUpgrade.
         *
         * @since 5.0.0
         *
         * @return bool
         */
        public static function is_any_cache_detected(): bool
        {
        }
        /**
         * One-time migration of the legacy cache_buster_enabled checkbox to the new
         * cache_buster_mode select, then delete the old options.
         *
         * Idempotent: the select always stores a value, so a present mode option means the
         * migration already ran. Admin-only (hooked on admin_init); never writes on the
         * front end. The window before this runs (cron / WP-CLI / managed-WP upgrades that
         * do not fire admin_init) is covered read-only by {@see CacheAbstract::get_mode}.
         *
         * @since 5.0.0
         *
         * @return void
         */
        public static function migrate_legacy_mode()
        {
        }
    }
    /**
     * Class CacheGeneral
     *
     * @since 3.5.0
     */
    class CacheGeneral extends \WOOPAYWALL\Cache\CacheAbstract
    {
    }
    /**
     * Class CacheHummingbird
     *
     * Hummingbird keeps a serve-time "exclude cookies" list in its page-cache config
     * (the Page_Cache `exclude.cookies` setting, checked in Page_Cache::skip_custom_cookies()
     * before a cached page is served). We register our presence cookie
     * {@see CacheAbstract::NO_CACHE_COOKIE_NAME} there, so any visitor carrying it (anything
     * in cart, or a session purchase) is never served Hummingbird's cached page and falls
     * through to a fresh PHP render.
     *
     * This is the never-cache (reject) strategy WP Rocket uses, not cookie-vary: the paywall
     * hash is high-cardinality (per-purchase unique), so varying would breed single-use cache
     * files, while a reject cookie keeps the store lean and serves the entitled visitor fresh.
     * (Earlier 5.0.0 builds mirrored the hash into a `wphb_cache_` vary cookie; the reject
     * cookie supersedes that.)
     *
     * Hummingbird reads this list before our plugin loads and its match regex is not hookable
     * at runtime, so {@see register_reject_cookie} persists the cookie name into HB's stored
     * config (`wphb-cache.php`) once, idempotently - it cannot be done with a runtime filter.
     *
     * The gated (paid) view is never cached by Hummingbird regardless: the always-on
     * never-cache-paid policy in {@see \WOOPAYWALL\Frontend\Controller} defines DONOTCACHEPAGE
     * on paid views, and Hummingbird honors it. The reject cookie additionally keeps the
     * in-cart / pre-purchase visitor fresh on the unpaid / listing pages.
     *
     * @since 5.0.0
     */
    class CacheHummingbird extends \WOOPAYWALL\Cache\CacheAbstract
    {
        /**
         * Is Hummingbird active with page caching enabled?
         *
         * Reads the persisted page-cache flag from the `wphb_settings` option rather than
         * going through Hummingbird's module registry (WP_Hummingbird::get_instance()->core
         * ->modules), which is NOT guaranteed to be populated at the early `init` priority
         * where the cache CacheController dispatches - there it reads `modules` on a null
         * `core` and the probe silently fails. The option is available as soon as options
         * load, in both web and WP-CLI contexts.
         *
         * @since 5.0.0
         * @return bool
         */
        public static function is_active(): bool
        {
        }
        /**
         * Hummingbird rejects (never caches) a visitor carrying our never-cache cookie, so the
         * URL hash is not needed. Emit it only when forced, to also cover a URL-keyed upstream
         * cache (CDN) in a stacked setup.
         *
         * @since 5.0.0
         *
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Add our never-cache cookie to Hummingbird's page-cache "exclude cookies" list.
         *
         * Read-modify-write the whole settings array (HB's save_settings() rewrites the entire
         * `wphb-cache.php`), and skip the write when the cookie is already present: HB clears
         * its whole page cache on every save, so an unguarded re-save on each admin request
         * would thrash the cache.
         *
         * @since 5.0.0
         * @return void
         */
        public function register_reject_cookie()
        {
        }
        /**
         * Remove our never-cache cookie from Hummingbird's "exclude cookies" list, leaving the
         * user's own entries untouched. Re-indexes the array so HB stores a clean list.
         *
         * @since 5.0.0
         * @return void
         */
        public function unregister_reject_cookie()
        {
        }
        /**
         * The Hummingbird page-cache module instance, or null when Hummingbird is absent or its
         * API has shifted. Guarded so a foreign API change degrades to a no-op, never a fatal.
         *
         * @since 5.0.0
         * @return \Hummingbird\Core\Modules\Page_Cache|null
         */
        protected static function page_cache_module()
        {
        }
    }
    /**
     * Class CacheJetpackBoost
     *
     * Jetpack Boost serves its page cache from a PRE-WordPress engine (advanced-cache.php), so it
     * keys on a denylist of request cookies. Cookie-VARY would work (our woopaywall_hash rides in that
     * key, so a carrier is keyed away from the public entry) but the hash is high-cardinality
     * (per-cart / per-purchase unique), so Boost would STORE a single-use copy of every page a
     * carrier browses - cache bloat. Instead we REJECT.
     *
     * Boost applies the `jetpack_boost_cache_request_cacheable` filter on BOTH the serve and the
     * store path ({@see \Automattic\Jetpack_Boost\Modules\Optimizations\Page_Cache\Pre_WordPress\Boost_Cache}
     * serve_cached() / ob_start()). Returning false for a visitor carrying our presence cookie
     * {@see CacheAbstract::NO_CACHE_COOKIE_NAME} means the page is neither served from cache nor
     * written - the carrier (anything in cart, or a session purchase) falls through to a fresh PHP
     * render, on a raw GET, no JS.
     *
     * The filter must be registered PRE-WordPress: the serve decision happens before this plugin
     * loads. Boost's own extension point for that is `wp-content/boost-cache-extra.php`, which it
     * includes from Boost_Cache::init_actions() right BEFORE serve(). So {@see register_reject_cookie}
     * persists a tiny filter block into that file (preserve-block: the user's own extra code is left
     * intact), on admin_init. If the file is not writable the write is skipped and Boost still varies
     * on the cookie as a safe (if bloatier) fallback.
     *
     * The gated (paid) view is never stored regardless: the never-cache-paid policy defines
     * DONOTCACHEPAGE, which Boost honors at store time; the reject filter additionally keeps the
     * carrier fresh AND stops the per-cart store bloat.
     *
     * @since 4.10.0
     * @since 5.0.0 Moved from cookie-vary (denylist key) to cookie-reject (request_cacheable filter).
     */
    class CacheJetpackBoost extends \WOOPAYWALL\Cache\CacheAbstract
    {
        /**
         * Boost's pre-WordPress extension file (under WP_CONTENT_DIR), included before serve(),
         * where the request_cacheable filter has to be registered.
         *
         * @since 5.0.0
         * @var string
         */
        private const EXTRA_FILE = 'boost-cache-extra.php';
        /**
         * Start marker bounding OUR block in boost-cache-extra.php (preserve-block edit: we only
         * ever add/remove the text between the markers, never the rest of the file).
         *
         * @since 5.0.0
         * @var string
         */
        private const BLOCK_BEGIN = '/* BEGIN WOOPAYWALL reject */';
        /**
         * End marker for our block. See {@see BLOCK_BEGIN}.
         *
         * @since 5.0.0
         * @var string
         */
        private const BLOCK_END = '/* END WOOPAYWALL reject */';
        /**
         * Is Jetpack Boost's page-cache engine actually serving this site?
         *
         * Checks the engine, not just the plugin: Boost can be active with the page-cache
         * module off. Boost_Cache::is_loaded() is set pre-WordPress whenever the cache engine
         * ran for this request - including admin requests, where serve() flags it loaded before
         * bailing on the not-cacheable check, so the admin_init persistence below still fires.
         *
         * @since 5.0.0
         * @return bool
         */
        public static function is_active(): bool
        {
        }
        /**
         * Boost rejects a carrier via the request_cacheable filter, so the URL hash is not needed.
         * Emit it only when forced, to also cover a URL-keyed upstream cache (CDN) in a stacked setup.
         *
         * @since 4.10.0
         *
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Persist our request_cacheable reject filter into boost-cache-extra.php. Idempotent
         * (skips when our block is already present) and preserve-block (keeps any user content).
         * Bails quietly when the path is not writable - Boost still varies on the cookie as a
         * fallback, so this is a best-effort optimization, never a hard dependency.
         *
         * @since 5.0.0
         * @since 5.0.1 Reads and writes through WP_Filesystem (Env::fs_*). Admin-only hook, so the
         *              filesystem init is safe here.
         * @since 5.0.2 Through TIVWP FS:: (Env::fs_* is deprecated in TIVWP 2.19.0).
         * @return void
         */
        public function register_reject_cookie()
        {
        }
        /**
         * Inverse of {@see register_reject_cookie}: strip our block from boost-cache-extra.php,
         * deleting the file when nothing else remains. Run on deactivation, while Boost is loaded.
         *
         * @since 5.0.0
         * @since 5.0.1 Reads and writes through WP_Filesystem (Env::fs_*). Admin-only hook, so the
         *              filesystem init is safe here.
         * @since 5.0.2 Through TIVWP FS:: (Env::fs_* is deprecated in TIVWP 2.19.0).
         * @return void
         */
        public function unregister_reject_cookie()
        {
        }
        /**
         * Absolute path to boost-cache-extra.php under WP_CONTENT_DIR (where Boost includes it).
         *
         * @since 5.0.0
         * @return string
         */
        private static function extra_file_path(): string
        {
        }
        /**
         * Our marked filter block: register the pre-WordPress request_cacheable filter that rejects
         * a visitor carrying the never-cache cookie. The cookie name is baked in as a literal (the
         * file runs before this plugin - and its constants - are loaded).
         *
         * @since 5.0.0
         * @return string
         */
        private static function block(): string
        {
        }
        /**
         * Remove our marked block (and the blank space around it) from the given contents.
         *
         * @since 5.0.0
         *
         * @param string $contents File contents.
         *
         * @return string
         */
        private static function strip_block(string $contents): string
        {
        }
        /**
         * Can we write the extra file? Checks the file when it exists, else its directory.
         *
         * Asks the same WP_Filesystem that does the writes. FS::get_fs() calls WP_Filesystem()
         * without credentials, so it never prompts: when the filesystem cannot be initialized
         * non-interactively it returns null, and that counts as "not writable" - the caller then
         * skips the write and Boost keeps its own cookie keying as the fallback.
         *
         * @since 5.0.0
         * @since 5.0.2 Through WP_Filesystem, like the reads and writes.
         *
         * @param string $path Target path.
         *
         * @return bool
         */
        private static function is_path_writable(string $path): bool
        {
        }
    }
    /**
     * Class CacheW3TotalCache
     *
     * W3 Total Cache keeps a "Rejected cookies" list (`pgcache.reject.cookie`) that is honored
     * in BOTH page-cache engines: Disk: Basic (`file`, PHP-served via advanced-cache) checks it
     * in PgCache_ContentGrabber, and Disk: Enhanced (`file_generic`, served by Apache mod_rewrite
     * before PHP) bakes it into the site `.htaccess` as a `RewriteCond %{HTTP_COOKIE} !(...)`.
     * Registering our presence cookie {@see CacheAbstract::NO_CACHE_COOKIE_NAME} there makes W3TC
     * never cache/serve a visitor who carries it (anything in cart, or a session purchase) - they
     * fall through to a fresh PHP render. This is the never-cache (reject) strategy, mode-agnostic
     * and lean, rather than the high-cardinality URL hash W3TC otherwise needs.
     *
     * W3TC exposes no filter to add a reject cookie, and its config is read before this plugin
     * loads, so {@see register_reject_cookie} persists the cookie into W3TC's stored config and
     * regenerates its rules. That runs on `admin_init` (an admin request), where W3TC's
     * environment-fix resolves paths correctly.
     *
     * The gated (paid) view is never cached regardless: the always-on never-cache-paid policy in
     * {@see \WOOPAYWALL\Frontend\Controller} defines DONOTCACHEPAGE, which W3TC honors in Disk:
     * Basic. (In Disk: Enhanced the reject cookie is what keeps a cart/buyer fresh, since Apache
     * serves before PHP.)
     *
     * @since 5.0.0
     */
    class CacheW3TotalCache extends \WOOPAYWALL\Cache\CacheAbstract
    {
        /**
         * Is W3 Total Cache active?
         *
         * @since 5.0.0
         * @return bool
         */
        public static function is_active(): bool
        {
        }
        /**
         * W3TC rejects (never caches) a visitor carrying our never-cache cookie in both engines,
         * so the URL hash is not needed. Emit it only when forced, to also cover a URL-keyed
         * upstream cache (CDN) in a stacked setup.
         *
         * @since 5.0.0
         *
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Add our never-cache cookie to W3TC's `pgcache.reject.cookie` list, then regenerate rules
         * so Disk: Enhanced rewrites the `.htaccess` RewriteCond. Idempotent: skip the write (and
         * the rule regen) when the cookie is already present.
         *
         * @since 5.0.0
         * @return void
         */
        public function register_reject_cookie()
        {
        }
        /**
         * Remove our never-cache cookie from W3TC's reject list (leaving the user's own entries),
         * then regenerate rules so the Enhanced `.htaccess` RewriteCond drops it.
         *
         * @since 5.0.0
         * @return void
         */
        public function unregister_reject_cookie()
        {
        }
        /**
         * Persist W3TC's own config, tolerating a foreign write failure.
         *
         * W3TC throws when it cannot write `wp-content/w3tc-config` - a read-only `wp-content`, wrong
         * ownership, or a full disk are all enough. Our callers run on `admin_init`, so an uncaught
         * throw would take down the entire admin and name THIS plugin in the trace. Mirrors
         * {@see flush_rules}: a foreign filesystem failure must never break the request. The caller
         * skips the rule regeneration when the save did not land, since there is nothing new to write.
         *
         * @since 5.0.1
         *
         * @param \W3TC\Config $config W3TC config object, already mutated by the caller.
         *
         * @return bool Whether the config was persisted.
         */
        private static function save_config($config): bool
        {
        }
        /**
         * Regenerate W3TC's environment (rewrites the Disk: Enhanced `.htaccess`). Best-effort: a
         * foreign environment-fix failure (e.g. non-writable `.htaccess`) must never break our save
         * or the request. W3TC throws an aggregate Util_Environment_Exceptions; we swallow it here.
         *
         * @since 5.0.0
         * @return void
         */
        private static function flush_rules()
        {
        }
    }
    /**
     * Class CacheWPFastestCache
     *
     * WP Fastest Cache serves static HTML straight from the site `.htaccess` (mod_rewrite, before
     * PHP). It has no PHP-served mode, so cookie-vary is impossible - but it supports a cookie
     * EXCLUDE rule: an entry in the `WpFastestCacheExclude` option is compiled by excludeRules()
     * into a `RewriteCond %{HTTP:Cookie} !<name>` that makes Apache skip the cached file when the
     * cookie is present. We register our presence cookie {@see CacheAbstract::NO_CACHE_COOKIE_NAME}
     * there, so a visitor carrying it (anything in cart, or a session purchase) is never served the
     * static cache and falls through to a fresh PHP render - even on a raw GET, no JS.
     *
     * WPFC exposes no filter and its rules live in the baked `.htaccess`, so {@see register_reject_cookie}
     * persists the exclude entry into the option and rewrites only WPFC's own `# Start WPFC Exclude`
     * sub-block (preserve-block edit, leaving the rest of the user's WPFC config intact). That runs on
     * `admin_init` (an admin request), where WPFC's getABSPATH() resolves the site `.htaccess` correctly.
     *
     * The gated (paid) view is never cached regardless: the never-cache-paid policy in
     * {@see \WOOPAYWALL\Frontend\Controller} defines DONOTCACHEPAGE, which WPFC honors at write time;
     * the reject cookie additionally keeps the cart/buyer fresh under direct-serve.
     *
     * @since 5.0.0
     */
    class CacheWPFastestCache extends \WOOPAYWALL\Cache\CacheAbstract
    {
        /**
         * The WPFC option holding its exclude rules (a JSON-encoded array of rule objects).
         *
         * @since 5.0.0
         * @var string
         */
        private const EXCLUDE_OPTION = 'WpFastestCacheExclude';
        /**
         * Is WP Fastest Cache active?
         *
         * @since 5.0.0
         * @return bool
         */
        public static function is_active(): bool
        {
        }
        /**
         * WPFC rejects (never serves the static cache to) a visitor carrying our never-cache
         * cookie, so the URL hash is not needed. Emit it only when forced, to also cover a
         * URL-keyed upstream cache (CDN) in a stacked setup.
         *
         * @since 5.0.0
         *
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Add a cookie EXCLUDE rule for our never-cache cookie to WPFC's exclude list, then rewrite
         * its `.htaccess` exclude sub-block. Idempotent: skip when the rule is already present.
         *
         * @since 5.0.0
         * @return void
         */
        public function register_reject_cookie()
        {
        }
        /**
         * Remove our cookie EXCLUDE rule from WPFC's list (leaving the user's own rules), then
         * rewrite the `.htaccess` exclude sub-block.
         *
         * @since 5.0.0
         * @return void
         */
        public function unregister_reject_cookie()
        {
        }
        /**
         * WPFC's exclude rules as an array of associative rule arrays (the option stores a JSON
         * string; empty / "null" / malformed -> empty list).
         *
         * @since 5.0.0
         * @return array
         */
        private static function read_exclude_rules(): array
        {
        }
        /**
         * Ask WPFC to rewrite ONLY its `# Start WPFC Exclude` sub-block in the site `.htaccess`
         * (preserve-block edit; it no-ops when the block is absent). Guarded so a foreign API
         * change degrades to a no-op rather than a fatal.
         *
         * @since 5.0.0
         * @return void
         */
        private static function rewrite_htaccess_exclude()
        {
        }
    }
    /**
     * Class CacheWPOptimize
     *
     * WP-Optimize is a PHP-served page cache (an `advanced-cache.php` drop-in). It exposes a
     * cookie-exception list, `cache_exception_cookies`, checked inside `wpo_can_serve_from_cache()`
     * (which gates BOTH the serve path and the write decision, pre-WordPress). A request carrying a
     * listed cookie is neither served from cache nor written to it, falling through to a fresh PHP
     * render - so we register our presence cookie {@see CacheAbstract::NO_CACHE_COOKIE_NAME} there.
     *
     * The list is an array of SUBSTRING matches (a cookie key is excepted if it contains any listed
     * entry), so the exact name is registered directly. It lives in the on-disk cache config
     * (`wp-content/cache/wpo-cache/config/config.php`, read before this plugin loads), so it must be
     * PERSISTED via {@see \WPO_Cache_Config::update()} - a runtime filter cannot reach it. Done on
     * `admin_init` (see {@see CacheAbstract::setup_hooks}).
     *
     * The gated (paid) view is never cached regardless: the always-on never-cache-paid policy in
     * {@see \WOOPAYWALL\Frontend\Controller} defines DONOTCACHEPAGE, which WP-Optimize honors at write
     * time; the reject cookie additionally keeps the in-cart / buyer visitor fresh on listing pages.
     *
     * @since 5.0.0
     */
    class CacheWPOptimize extends \WOOPAYWALL\Cache\CacheAbstract
    {
        /**
         * Is WP-Optimize page caching active (plugin loaded AND page cache enabled)?
         *
         * @since 5.0.0
         * @return bool
         */
        public static function is_active(): bool
        {
        }
        /**
         * WP-Optimize rejects (never caches/serves) a visitor carrying our presence cookie, so the URL
         * hash is not needed. Emit it only when forced, to also cover a URL-keyed upstream cache (CDN)
         * in a stacked setup.
         *
         * @since 5.0.0
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Register our presence cookie into WP-Optimize's `cache_exception_cookies` list. Idempotent.
         *
         * @since 5.0.0
         * @return void
         */
        public function register_reject_cookie()
        {
        }
        /**
         * Remove our presence cookie from WP-Optimize's `cache_exception_cookies` list.
         *
         * @since 5.0.0
         * @return void
         */
        public function unregister_reject_cookie()
        {
        }
        /**
         * Build the WP-Optimize cache config array with our cookie added ($add = true) or removed
         * ($add = false), or null when no change is needed (idempotent no-op).
         *
         * @since 5.0.0
         *
         * @param bool $add True to add the cookie, false to remove it.
         *
         * @return array|null The updated config, or null when already in the desired state.
         */
        private static function config_with_cookie(bool $add)
        {
        }
    }
    /**
     * Class CacheWPRocket
     *
     * @since 3.5.0
     */
    class CacheWPRocket extends \WOOPAYWALL\Cache\CacheAbstract
    {
        /**
         * Is WP Rocket active?
         *
         * @since 5.0.0
         * @return bool
         */
        public static function is_active(): bool
        {
        }
        /**
         * WP Rocket is told to never-cache a non-default paywall visitor (the reject cookie
         * registered below), so the URL hash is not needed for it. Emit the URL hash only when
         * forced, to also cover a URL-keyed upstream cache (CDN) in a stacked setup.
         *
         * @since 3.5.0
         * @since 4.10.0 Opt in to the URL hash when forced.
         *
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Setup actions and filters.
         *
         * @since 3.5.0
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * When we save our settings, regenerate WP Rocket configs and clear the cache.
         *
         * @since 3.5.0
         * @return void
         */
        public static function action__flush_rocket()
        {
        }
        /**
         * Register our "never cache" cookie with WP Rocket, so Rocket bypasses the cache
         * entirely for a non-default paywall visitor (served fresh from PHP) instead of
         * cookie-VARYing the cache. Vary is bypassed by Rocket's mod_rewrite serving, and the
         * paywall hash is high-cardinality (per-purchase unique) so vary produced single-use
         * cache files; a reject cookie avoids that bloat and is honored in every serving mode.
         *
         * @url https://docs.wp-rocket.me/article/52-rejected-cookies
         *
         * @param string[] $cookies Cookies list.
         *
         * @return string[]
         * @internal Filter.
         */
        public static function filter__rocket_cache_reject_cookies($cookies)
        {
        }
    }
    /**
     * Class CacheWPSuperCache
     *
     * WP Super Cache supports a never-cache (reject) strategy in BOTH serving modes, but via two
     * different lists - so we register our presence cookie {@see CacheAbstract::NO_CACHE_COOKIE_NAME}
     * into both:
     *
     *   - SIMPLE (PHP-served): `$wpsc_rejected_cookies` is read in wp-cache-phase1 and sets
     *     DONOTCACHEPAGE for a request carrying the cookie, so it is neither cached nor served from
     *     cache. The list lives in wp-cache-config.php (loaded before this plugin), so it must be
     *     PERSISTED there (via wp_cache_setting()).
     *   - EXPERT (mod_rewrite): WPSC does NOT write the rejected list into `.htaccess`; the only
     *     serve-side cookie bypass there is the `wpsc_add_cookie()` list, interpolated into the serve
     *     RewriteCond. A request carrying a cookie in that list skips the static file and falls
     *     through to PHP. So we also register the cookie via `wpsc_add_cookie` and refresh the
     *     `.htaccess` (only when actually in Expert mode, so Simple stays PHP-served).
     *
     * (Earlier 5.0.0 builds varied WPSC by registering the high-cardinality `woopaywall_hash` via
     * `wpsc_add_cookie` plus an `init` cache-disable; the reject cookie supersedes that - leaner and
     * mode-agnostic.)
     *
     * Both lists are read before this plugin loads, so {@see register_reject_cookie} persists them on
     * `admin_init` (an admin request, where wpsc_update_htaccess resolves paths correctly).
     *
     * @since 3.5.0
     */
    class CacheWPSuperCache extends \WOOPAYWALL\Cache\CacheAbstract
    {
        /**
         * Is WP Super Cache active?
         *
         * @since 5.0.0
         * @return bool
         */
        public static function is_active(): bool
        {
        }
        /**
         * WPSC rejects (never caches/serves) a visitor carrying our never-cache cookie, so the URL
         * hash is not needed. Emit it only when forced, to also cover a URL-keyed upstream cache
         * (CDN) in a stacked setup.
         *
         * @since 3.5.0
         * @since 4.10.0 Opt in to the URL hash when forced.
         *
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function uses_url_hash(): bool
        {
        }
        /**
         * Register our never-cache cookie into WPSC's reject lists (both modes), and - only in Expert
         * mode - refresh the `.htaccess` so its serve RewriteCond excludes the cookie. Idempotent: the
         * `.htaccess` is rewritten only when a list actually changed.
         *
         * @since 5.0.0
         * @return void
         */
        public function register_reject_cookie()
        {
        }
        /**
         * Remove our never-cache cookie from WPSC's reject lists, refreshing the Expert `.htaccess`.
         *
         * @since 5.0.0
         * @return void
         */
        public function unregister_reject_cookie()
        {
        }
        /**
         * Is WPSC in Expert (mod_rewrite) serving mode? Gates the `.htaccess` rewrite so registering
         * the cookie in Simple mode never turns it into direct-serve.
         *
         * @since 5.0.0
         * @return bool
         */
        private static function is_mod_rewrite_mode(): bool
        {
        }
        /**
         * Does the Expert-mode site `.htaccess` still need our cookie written into its serve rule?
         * True when the `# BEGIN WPSuperCache` block is absent, or present but missing our cookie.
         *
         * @since 5.0.0
         * @since 5.0.1 Reads through WP_Filesystem (Env::fs_get_contents). Reached only from the
         *              admin_init hook, so the filesystem init is safe here.
         * @since 5.0.2 Through TIVWP FS::get_contents() (Env::fs_* is deprecated in TIVWP 2.19.0).
         * @return bool
         */
        private static function expert_htaccess_needs_cookie(): bool
        {
        }
        /**
         * Add our cookie to `$wpsc_rejected_cookies` (Simple-mode reject), persisted to
         * wp-cache-config.php. Idempotent.
         *
         * @since 5.0.0
         * @return bool Whether the list changed.
         */
        private static function add_rejected_cookie(): bool
        {
        }
        /**
         * Remove our cookie from `$wpsc_rejected_cookies`.
         *
         * @since 5.0.0
         * @return bool Whether the list changed.
         */
        private static function remove_rejected_cookie(): bool
        {
        }
        /**
         * Add our cookie to the `wpsc_add_cookie()` list (Expert-mode serve-RewriteCond bypass).
         * Present only for a carrier, so it does not defeat caching for the default visitor.
         *
         * @since 5.0.0
         * @return bool Whether the list changed.
         */
        private static function add_modrewrite_bypass_cookie(): bool
        {
        }
        /**
         * Remove our cookie from the `wpsc_add_cookie()` list.
         *
         * @since 5.0.0
         * @return bool Whether the list changed.
         */
        private static function remove_modrewrite_bypass_cookie(): bool
        {
        }
    }
    /**
     * Class PostUpgrade.
     *
     * The integrated backends register our presence cookie so the paid render is kept
     * away from the public entry (every integrated backend rejects it and serves the
     * carrier fresh from PHP), so it is safe to serve the paid page on a normal GET.
     *
     * A DIRECT-SERVE cache (WP Fastest Cache and similar mod_rewrite caches) serves its
     * stored HTML from an .htaccess block BEFORE PHP runs. It has no hook to vary on our
     * cookie and it keys by path only, so a buyer's paid render written under the clean
     * path is then served to a cookieless public visitor - the gated media leaks in the
     * raw GET bytes, before any JS can run (issue #5 hard limit).
     *
     * This class flips the strategy so that even those caches are safe, at the cost of an
     * extra round-trip for buyers ("ugly but safe"):
     *
     *   - On a cacheable GET, {@see is_active_request} is true, and the entitlement gate
     *     ({@see \WOOPAYWALL\Abstracts\AbstractPaywallProductSimple::get_is_active}) is
     *     forced to false. So the GET renders the PUBLIC (trailer) page for everyone,
     *     including entitled buyers. Nothing gated is ever written to a cacheable GET, so
     *     a direct-serve cache has no secret to leak.
     *   - The page bakes the "default" hash into the cache-buster script while the buyer
     *     still carries their real hash in the cookie. The mismatch makes the buster issue
     *     a POST to the same URL. Direct-serve caches never serve POST, so the POST reaches
     *     PHP, entitlement is honored (is_active_request is false for POST), and the buyer
     *     gets the paid render - which, being a POST response, is never cached.
     *
     * The order-key path (?woopaywall_order_key=...) is carved out: those URLs are
     * self-keyed by the credential (a visitor without the key cannot request them), so
     * the paid render is safe to serve on that GET and we must NOT suppress it - the
     * order-email / cross-device case has no session cookie to drive the POST upgrade.
     *
     * Known limitation: a buyer with JavaScript disabled stays on the trailer in this
     * mode (no POST upgrade fires). Acceptable for an otherwise-unsupported cache.
     *
     * @since 5.0.0
     */
    class PostUpgrade
    {
        /**
         * Known direct-serve cache .htaccess block markers. A site-root .htaccess block
         * with one of these means a cache is serving pages before PHP and we cannot vary
         * it - engage the POST-upgrade mode. Markers for OUR integrations are deliberately
         * absent (they are PHP-served / cookie-keyed and need no inversion).
         *
         * @since 5.0.0
         * @var string[]
         */
        private const DIRECT_SERVE_MARKERS = array();
        /**
         * Request-scoped memo for {@see is_active_request}. Null = not computed yet.
         *
         * @since 5.0.0
         * @var bool|null
         */
        private static ?bool $is_active_request = null;
        /**
         * Should this request be served in POST-upgrade mode (suppress paid content on the
         * GET so a direct-serve cache cannot leak it)?
         *
         * True only for a plain, cacheable front-end GET while a direct-serve cache is
         * active. Excluded: admin / AJAX / cron / REST, bots, POST (the upgrade itself),
         * and order-key URLs (self-keyed by the credential).
         *
         * @since 5.0.0
         *
         * @return bool
         */
        public static function is_active_request(): bool
        {
        }
        /**
         * Uncached body of {@see is_active_request}.
         *
         * @since 5.0.0
         *
         * @return bool
         */
        private static function compute_is_active_request(): bool
        {
        }
        /**
         * Is a known direct-serve (mod_rewrite) cache serving pages from the site-root
         * .htaccess? Best-effort, mirrors WooMC's CacheAdvisor foreign-rewrite probe.
         *
         * @since 5.0.0
         *
         * @return bool
         */
        public static function is_direct_serve_cache_active(): bool
        {
        }
        /**
         * Absolute path to the site-root .htaccess, where direct-serve caches write their
         * mod_rewrite serving blocks. dirname( WP_CONTENT_DIR ) is the web root in both a
         * standard install and the public/ split layout used here.
         *
         * @since 5.0.0
         *
         * @return string
         */
        private static function root_htaccess_path(): string
        {
        }
        /**
         * Does the web server honor .htaccess (Apache / LiteSpeed)? On nginx and others a
         * cache .htaccess block is inert, so its marker is not evidence of direct-serving.
         *
         * @since 5.0.0
         *
         * @return bool
         */
        private static function server_honors_htaccess(): bool
        {
        }
    }
}
namespace WOOPAYWALL\Expiration {
    /**
     * Class ExpirationNotifier
     *
     * @since 4.6.0
     */
    class ExpirationNotifier extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Action hook name for checking expiring orders.
         *
         * @since 4.6.0
         * @var string
         */
        protected const QUEUE_HOOK = 'paywall_expiration_notifier';
        /**
         * Queue group
         *
         * @since 4.6.0
         * @var string
         */
        protected const QUEUE_GROUP = 'paywall';
        /**
         * Setting
         *
         * @since 4.6.0
         * @var string
         */
        public const OPTION_IS_ENABLED = 'expiration_notifier_enabled';
        /**
         * Setting
         *
         * @since 4.6.0
         * @var string
         */
        public const OPTION_DAYS_BEFORE = 'expiration_notifier_days_before';
        /**
         * Setting
         *
         * @since 4.6.0
         * @var int
         */
        public const DAYS_BEFORE_DEFAULT = 7;
        /**
         * Setting
         *
         * @since 4.6.0
         * @var int
         */
        public const DAYS_BEFORE_MAX_VALUE = 30;
        /**
         * Meta key for notified products in order.
         *
         * @since 4.6.0
         *
         * @var string
         */
        private const META_KEY = \WOOPAYWALL\Order\Meta::PREFIX . 'notified';
        /**
         * Var is_enabled.
         *
         * @since 4.6.0
         * @var bool
         */
        protected bool $is_enabled = false;
        /**
         * WooCommerce mailer instance.
         *
         * @since 4.6.0
         * @var \WC_Emails
         */
        protected \WC_Emails $mailer;
        /**
         * Translatable texts.
         *
         * @since 4.6.0
         * @var string[]
         */
        public static array $txt = array('email_heading' => '', 'hello' => '', 'order' => '', 'expired' => '', 'expires_in' => '', 'email_body_start' => '', 'email_body_end' => '', 'setting_title' => '', 'setting_desc' => '', 'setting_days_before_title' => '', 'setting_days_before_desc' => '');
        /**
         * Constructor
         *
         * @since 4.6.0
         */
        public function __construct()
        {
        }
        /**
         * Setup actions and filters.
         *
         * @since 4.6.0
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Method on_deactivation.
         *
         * @since 4.6.0
         *
         * @param string $plugin_file
         *
         * @return void
         */
        public static function on_deactivation(string $plugin_file): void
        {
        }
        /**
         * Method setup_schedule.
         *
         * @since 4.6.0
         * @return void
         */
        protected function setup_schedule(): void
        {
        }
        /**
         * Schedules the daily expiration check.
         *
         * @since 4.6.0
         * @return void
         */
        protected function schedule_expiration_check(): void
        {
        }
        /**
         * Cancel any existing scheduled action.
         * Has to be static because called from the plugin loader for deactivation.
         *
         * @since  4.6.0
         * @hooked register_deactivation_hook
         * @return void
         */
        protected static function remove_schedule(): void
        {
        }
        /**
         * Method get_salutation.
         *
         * @since 4.6.0
         *
         * @param \WP_User $user
         *
         * @return string
         */
        protected function get_salutation(\WP_User $user): string
        {
        }
        /**
         * Init texts used in the settings panel.
         * Called always, even if Notifier is disabled.
         *
         * @since 4.6.0
         * @return void
         */
        protected static function init_settings_texts(): void
        {
        }
        /**
         * Init texts used in email.
         * Called only if email(s) will be sent.
         *
         * @since 4.6.0
         * @return void
         */
        protected static function init_email_texts(): void
        {
        }
        /**
         * Checks for expiring orders and sends notifications.
         *
         * @since 4.6.0
         * @return void
         */
        protected function check_expiring_orders()
        {
        }
        /**
         * Check expiring orders for a single user.
         *
         * @since 4.9.5
         *
         * @param \WP_User|mixed $user               User object.
         * @param int|string     $notify_days_before  Days before expiration to notify.
         *
         * @return void
         */
        protected function check_expiring_orders_for_user($user, $notify_days_before)
        {
        }
        /**
         * Sends the expiration email.
         *
         * @since 4.6.0
         *
         * @param string $to      Recipient email address.
         * @param string $message Email message body.
         * @param int    $user_id ID of the user.
         *
         * @return bool
         */
        protected function send_expiration_email(string $to, string $message, int $user_id): bool
        {
        }
        /**
         * Get the already notified product IDs.
         *
         * @since 4.6.0
         *
         * @param \WC_Order $wc_order
         *
         * @return int[]
         */
        protected function get_notified_product_ids_in_order(\WC_Order $wc_order): array
        {
        }
        /**
         * Method mark_as_notified.
         *
         * @since 4.6.0
         *
         * @param int   $order_id
         * @param int[] $product_ids
         *
         * @return void
         */
        protected function mark_as_notified(int $order_id, array $product_ids): void
        {
        }
    }
    /**
     * Class ExpireAfter
     *
     * @package WOOPAYWALL
     */
    class ExpireAfter
    {
        /**
         * Default expiration units.
         *
         * @var string
         */
        public const DEFAULT_UNITS = 'days';
        /**
         * Default expiration value.
         *
         * @var int
         */
        public const DEFAULT_VALUE = 0;
        /**
         * Data.
         *
         * @var array       $data  {
         * @type string|int $value Default=0 means no expiration.
         * @type string     $units Units.
         *                         }
         */
        protected $data = array('value' => self::DEFAULT_VALUE, 'units' => self::DEFAULT_UNITS);
        /**
         * ExpireAfter constructor.
         *
         * @param int|array $value {
         *
         * @type string|int $value Default=0 means no expiration.
         * @type string     $units Units.
         *                         }
         *
         * @param string    $units Units.
         */
        public function __construct($value = self::DEFAULT_VALUE, $units = self::DEFAULT_UNITS)
        {
        }
        /**
         * Getter.
         *
         * @return array
         */
        public function getData()
        {
        }
        /**
         * Setter.
         *
         * @param array $data
         */
        public function setData($data)
        {
        }
        /**
         * Getter.
         *
         * @return int
         */
        public function getValue()
        {
        }
        /**
         * Setter.
         *
         * @param int $value
         */
        public function setValue($value)
        {
        }
        /**
         * Getter.
         *
         * @return string
         */
        public function getUnits()
        {
        }
        /**
         * Setter.
         *
         * @param string $units
         */
        public function setUnits($units)
        {
        }
        /**
         * Is expired since the specified date?
         *
         * @since 3.0.4 Fix: convert dates to local TZ before comparing.
         *
         * @param \WC_DateTime $date The DateTime object.
         *
         * @return bool
         */
        public function is_expired_since($date)
        {
        }
        /**
         * Validate data.
         *
         * @param array $data  {
         *
         * @type int    $value Default=0 means no expiration.
         * @type string $units Units.
         *                     }
         * @return bool
         */
        public static function is_valid_data($data)
        {
        }
        /**
         * Format DateInterval
         *
         * @since 3.2.0
         *
         * @param \DateInterval $interval
         *
         * @return string
         */
        public static function get_formatted_interval(\DateInterval $interval)
        {
        }
        /**
         * Returns formatted expiration (value + units).
         *
         * @since 3.3.0
         *
         * @return string
         */
        public function get_expiration_string()
        {
        }
    }
    /**
     * Class Expiration/GlobalSettings
     */
    class GlobalSettings extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Maximum expiration value.
         *
         * @var int
         */
        public const MAX_VALUE = 365;
        /**
         * Options table key.
         *
         * @var string
         */
        public const OPTION_VALUE = 'expiration_value';
        /**
         * Per-product expiration (yes/no) - meta key.
         * Constructed as 'custom_' . Expiration\GlobalSettings::OPTION_VALUE
         *
         * @since 4.3.0-1
         * @var string
         */
        public const META_PRODUCT_HAS_CUSTOM_EXPIRATION = 'custom_expiration_value';
        /**
         * Options table key.
         *
         * @var string
         */
        public const OPTION_UNITS = 'expiration_units';
        /**
         * Options table key.
         *
         * @var string
         */
        public const OPTION_SHOW_AT_CHECKOUT = 'expiration_show_at_checkout';
        /**
         * Options table key.
         *
         * @var string
         */
        public const OPTION_SHOW_ON_SINGLE_PRODUCT = 'expiration_show_on_single_product';
        /**
         * To save the expiration settings at checkout in order meta.
         *
         * @var string
         */
        public const ORDER_META_KEY = 'expire_after';
        /**
         * Expiration settings.
         *
         * @var ExpireAfter
         */
        protected $expire_after;
        /**
         * Expiration constructor.
         *
         * @since 3.0.0
         */
        public function __construct()
        {
        }
        /**
         * Getter: Expiration settings.
         *
         * @return ExpireAfter
         */
        public function getExpireAfter()
        {
        }
        /**
         * Returns true if expiration value is set to > 0.
         *
         * @return bool
         */
        public function is_expiration_set()
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Load expiration settings from Options.
         */
        protected function load_expiration_settings()
        {
        }
        /**
         * Print expiration terms on Checkout.
         */
        public function show_at_checkout()
        {
        }
        /**
         * Print expiration terms on Single Product page.
         *
         * @param \WC_Product_Paywall|\WC_Product_Pwpass $product The product instance.
         *
         * @todo Move to Alerts.
         *
         */
        public function show_on_single_product_page($product)
        {
        }
    }
    /**
     * Class Units
     *
     * @package WOOPAYWALL\Expiration
     */
    class Units
    {
        /**
         * Used to force plural form.
         *
         * @var int
         */
        public const FORCE_PLURAL = 10;
        /**
         * Get all units (lazy-load).
         *
         * @return array
         */
        public static function get_all()
        {
        }
        /**
         * Return translated units name.
         *
         * @param string $units The units code.
         * @param int    $count To translate as singular or plural.
         *
         * @return string
         */
        public static function get_units_name($units, $count = 1)
        {
        }
        /**
         * Returns the units in the form key => translated name.
         *
         * @param int $count To translate as singular or plural.
         *
         * @return array
         */
        public static function get_units($count = 1)
        {
        }
    }
}
namespace WOOPAYWALL\Frontend {
    /**
     * Class Alert
     */
    class Alert
    {
        /**
         * Public access to the __CLASS__.
         *
         * @return string
         */
        public static function get_class()
        {
        }
        /**
         * Print start DIVs for Alert.
         *
         * @since 4.0.0
         *
         * @param string $our_class CSS class for the wrapper DIV.
         * @param string $severity  Alert type: 'error', 'message', 'info'.
         *
         * @return void
         */
        protected static function div_alert_start_e($our_class = '', $severity = 'error')
        {
        }
        /**
         * Method div_alert_end_e.
         *
         * @since 4.0.0
         * @return void
         */
        protected static function div_alert_end_e()
        {
        }
        /**
         * Method alert_e.
         *
         * @since 4.0.0
         *
         * @param array{msg?:string, our_class?:string, severity?:string, button_url?:string, button_text?:string} $args
         *
         * @return void
         */
        protected static function alert_e($args = array())
        {
        }
        /**
         * Already in Cart.
         *
         * @return void
         */
        public static function already_in_cart()
        {
        }
        /**
         * A Pwpass product already in Cart.
         *
         * @return void
         */
        public static function pwpass_in_cart()
        {
        }
        /**
         * A Pwpass product is active.
         *
         * @return void
         */
        public static function pwpass_active()
        {
        }
        /**
         * Should log in.
         *
         * @return void
         * @noinspection PhpUnused
         */
        public static function should_login()
        {
        }
        /**
         * Must log in to purchase.
         *
         * @since 4.0.0
         * @return void
         */
        public static function must_login_to_purchase()
        {
        }
        /**
         * Thank you.
         *
         * @return string
         * @noinspection PhpUnused
         */
        public static function get_thanks()
        {
        }
        /**
         * Thank you.
         *
         * @since 2.0.0
         * @since 3.2.0 Show expiration time.
         * @since 3.7.0 Use order key if provided.
         *
         * @param \WC_Product_Paywall|null $product Product (optional).
         *
         * @return void
         */
        public static function thanks($product = null)
        {
        }
        /**
         * On checkout page.
         *
         * @param \WC_Checkout $checkout The checkout object.
         *
         * @return void
         * @noinspection PhpUnused
         */
        public static function checkout($checkout)
        {
        }
        /**
         * Prompt to log in or register on My Account page.
         *
         * @return void
         */
        public static function prompt_to_register_on_my_account_page()
        {
        }
        /**
         * On checkout page, below the "Create an account?" checkbox.
         *
         * @param \WC_Checkout $checkout The checkout object.
         *
         * @return void
         */
        public static function checkout_why_create_account($checkout)
        {
        }
        /**
         * On checkout page, below the order totals.
         *
         * @since 2.0.0
         *
         * @param string $units Units.
         * @param int    $value Value.
         */
        public static function checkout_expiration_terms($units, $value)
        {
        }
        /**
         * On single product page, below the order totals.
         *
         * @since 2.0.0
         *
         * @param string $units Units.
         * @param int    $value Value.
         */
        public static function single_product_expiration_terms($units, $value)
        {
        }
    }
    /**
     * Class Controller
     *
     * @package WOOPAYWALL\Frontend
     */
    class Controller extends \WOOPAYWALL\Abstracts\Hookable
    {
        public const OPTION_ORDER_PAGE_BUTTONS = 'order_page_buttons';
        public const OPTION_ORDER_PAGE_BUTTONS_BEFORE = 'before';
        public const OPTION_ORDER_PAGE_BUTTONS_AFTER = 'after';
        public const OPTION_ORDER_PAGE_BUTTONS_NONE = 'none';
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Replace image with the media.
         *
         * @param string $html The image HTML.
         *
         * @return string
         */
        public function show_media_if_paid($html)
        {
        }
        /**
         * Never cache a page that renders content or state specific to the current
         * viewer, so a page cache can never serve it to someone else (or to the same
         * viewer past expiry).
         *
         * Always on, independent of the cache-buster toggle. Login-agnostic where it
         * matters, so the protection also holds under caches that DO cache logged-in
         * users (Rocket per-user, W3TC logged-in). See {@see is_viewer_specific_page}
         * for the cases.
         *
         * Runs on `template_redirect`: the session is loaded and the queried object is
         * known here, whereas the global `$product` is only set later in the loop - so
         * resolve via the queried object, not the global.
         *
         * `nocache_headers()` is the only signal external/CDN caches see;
         * `DONOTCACHEPAGE` covers WP page-cache plugins that ignore Cache-Control
         * (e.g. Jetpack Boost). Page-cache plugins decide at output-buffer flush, so
         * defining the constant here is in time.
         *
         * @internal Action on `template_redirect`.
         *
         * @return void
         */
        public function prevent_caching()
        {
        }
        /**
         * Whether the current request renders viewer-specific paywall content or state
         * that must never land in a page cache:
         *
         * 1. A paywall product page the viewer may access (`is_ok_to_view()`) - the
         *    gated media is baked into the HTML. The unpaid page (trailer only) stays
         *    cacheable, so we only act on the paid view.
         * 2. A pwpass product page for a logged-in viewer - it shows that viewer's pass
         *    state (active/expired). The logged-out page is the invariant "log in"
         *    prompt, so it stays cacheable.
         * 3. Any page carrying the `[woopaywall_purchased_products]` shortcode - it
         *    lists the viewer's own purchases.
         *
         * @since 4.10.0
         *
         * @return bool
         */
        protected function is_viewer_specific_page(): bool
        {
        }
        /**
         * Call {@see show_buttons_on_order_received_page} before the 'thankyou' template.
         *
         * @since        3.0.6
         *
         * @param string $template_name Template name.
         * @param string $template_path Template path (Unused).
         * @param string $located       Located template (Unused).
         * @param array  $args          Arguments (We need the Order ID from here).
         *
         * @noinspection PhpUnusedParameterInspection
         */
        public function action__on_checkout_thankyou($template_name, $template_path, $located, $args)
        {
        }
        /**
         * Show the "View" buttons on the "Order Received" page.
         * If logged in, these are just links to the products, to avoid questions "I paid, now what?"
         * If guest order, products in session are validated on the product page.
         *
         * @param int $order_id Order ID.
         *
         * @internal Action.
         */
        public function show_buttons_on_order_received_page($order_id)
        {
        }
        /**
         * Bind a paid order to the current session, granting access to its paywall
         * products. For guest (Session) users. Idempotent - {@see Session::append}
         * dedupes - so it is safe to call more than once per request/order.
         *
         * @since 4.10.0
         *
         * @param int $order_id Order ID.
         *
         * @return void
         */
        protected function add_order_to_session($order_id)
        {
        }
        /**
         * Bind the order to the session EARLY on the Order Received page (on
         * `template_redirect`, before any output) so the cache-buster hash reflects the
         * purchase immediately. Otherwise the hash only settles via the later
         * cart-fragments request, leaving a brief window in which a non-integrated page
         * cache serves the buyer the stale (unpaid) public page.
         *
         * Access gate: only the holder of the order key - carried in the Order Received
         * URL - may bind the order, the same check WooCommerce uses to show the page.
         * Binding an order grants session access to its paywall products, so this MUST
         * stay gated.
         *
         * @since 4.10.0
         *
         * @internal Action on `template_redirect`.
         *
         * @return void
         */
        public function prime_session_on_order_received()
        {
        }
    }
}
namespace WOOPAYWALL\Frontend\Product {
    /**
     * Class Frontend\Product\AddToCart
     */
    class AddToCart extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Options table key.
         *
         * @var string
         */
        public const OPTION_ACTION = 'add_to_cart_action';
        /**
         * Form action.
         *
         * @var string
         */
        protected const ACTION_NO_CHANGE = 'no_change';
        /**
         * Form action.
         *
         * @var string
         */
        protected const ACTION_CART = 'cart';
        /**
         * Form action.
         *
         * @var string
         */
        protected const ACTION_CHECKOUT = 'checkout';
        /**
         * Default form action.
         *
         * @var string
         */
        public const DEFAULT_ACTION = self::ACTION_CHECKOUT;
        /**
         * Form action.
         *
         * @var array|null
         */
        protected static $action = null;
        /**
         * Lazy getter for $action.
         *
         * @return array
         */
        public static function getAction()
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Change the single product page `add-to-cart` form behavior:
         * - stay on the same page
         * - go to Cart page
         * - go to Checkout page
         *
         * @file woocommerce/templates/single-product/add-to-cart/simple.php
         *
         * @param $url
         *
         * @return string
         * @noinspection PhpMethodMayBeStaticInspection
         */
        public function filter__woocommerce_add_to_cart_form_action($url)
        {
        }
    }
    /**
     * Class Description
     *
     * @package WOOPAYWALL\Frontend\Product
     */
    class Description extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Hide the product description tab until paid - if specified in Product Data.
         *
         * @param array $tabs The product tabs.
         *
         * @return array
         */
        public function hide($tabs)
        {
        }
    }
    /**
     * Class Downloads
     *
     * @package WOOPAYWALL\Frontend\Product
     */
    class Downloads
    {
        /**
         * Options table key.
         *
         * @var string
         */
        public const OPTION_SHOW_ON_PRODUCT_PAGE = 'downloads_show_on_product_page';
        /**
         * Show download buttons.
         *
         * @since 2.1.0
         *
         * @param \WC_Product_Paywall $product The product.
         */
        public static function show_buttons($product)
        {
        }
    }
}
namespace WOOPAYWALL\Frontend {
    /**
     * Class Frontend\ProductCSS
     */
    class ProductCSS extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Prefix for CSS class names.
         *
         * @since 4.0.0
         * @var string
         */
        protected const CSS_PREFIX = 'woopaywall';
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Generate array of Paywall-specific product CSS classes.
         *
         * @since 4.0.0
         *
         * @param \WOOPAYWALL\Abstracts\AbstractPaywallProductSimple $product Product object.
         *
         * @return string[]
         */
        protected function make_paywall_classes($product)
        {
        }
        /**
         * Add classes to li class="product..." in the archive views.
         *
         * @since 2.0.0
         *
         * @param string[]                     $classes Array of CSS classes.
         * @param \WOOPAYWALL\Abstracts\AbstractPaywallProductSimple $product Product object.
         *
         * @return array
         */
        public function filter__woocommerce_post_class($classes, $product)
        {
        }
        /**
         * Add Paywall state classes to the product item rendered by the MODERN WooCommerce
         * Product Collection block (woocommerce/product-collection).
         *
         * Product Collection's `product-template` builds each `<li>` with core
         * `get_post_class( 'wc-block-product' )` (WC ProductTemplate), which fires WordPress'
         * `post_class` filter - NOT `woocommerce_post_class` (the classic loop) nor
         * `woocommerce_blocks_product_grid_item_html` (the legacy grid). So the two hooks above
         * never reach it: the `<li>` already carries the WC classes (`product`,
         * `product-type-paywall`, ...) via WooCommerce's own `wc_product_post_class`, but the
         * Paywall STATE class (e.g. `woopaywall-in-cart`) was missing, so a card's button text
         * was altered while its state styling was not. This is the third class-injection seam.
         *
         * Safe for the classic loop, which ALSO passes through `post_class`
         * (wc_get_product_class): that function `array_unique()`s the merged result, so a class
         * added here and again via `woocommerce_post_class` is not duplicated. The legacy grid
         * does not call `get_post_class` for its item, so it is unaffected.
         *
         * @since        5.0.0
         *
         * @param string[]        $classes   Existing CSS classes.
         * @param string[]|string $css_class Classes passed to get_post_class() (unused).
         * @param int             $post_id   The post id.
         *
         * @return string[]
         * @noinspection PhpUnusedParameterInspection
         */
        public function filter__post_class($classes, $css_class, $post_id)
        {
        }
        /**
         * Add product classes to the blocks grid.
         *
         * @param string                          $html    The already rendered HTML.
         * @param \stdClass                       $data    Unused.
         * @param \WC_Product_Paywall|\WC_Product $product The product instance.
         *
         * @return string|string[]
         * @noinspection PhpUnusedParameterInspection
         */
        public function add_product_classes_to_grid($html, $data, $product)
        {
        }
    }
    /**
     * Class Session
     */
    class Session
    {
        /**
         * Session key: product IDs.
         *
         * @var string
         */
        protected const KEY_PURCHASED = 'paywall_purchased';
        /**
         * Session key: order IDs.
         *
         * @since 2.1.0
         *
         * @var string
         */
        protected const KEY_ORDERS = 'paywall_orders';
        /**
         * Add product ID to the list of purchased products.
         *
         * @param int $product_id Product ID.
         */
        public static function add_to_purchased($product_id)
        {
        }
        /**
         * Add order ID to the list of orders made in this session.
         *
         * @since 2.1.0
         *
         * @param int $order_id Order ID.
         */
        public static function add_to_orders($order_id)
        {
        }
        /**
         * Append to session array.
         *
         * @since 2.1.0
         * @since 3.0.0 Fix: do not append if already there.
         * @since 4.7.0 Validate if session values is an array.
         *
         * @param string $key   Key.
         * @param mixed  $value Value.
         */
        public static function append($key, $value)
        {
        }
        /**
         * Return the list of orders IDs made in this session.
         *
         * @since 2.1.0
         * @since 3.0.5 Fix the `Call to a member function get() on null` error when there is no session.
         * @return int[]
         */
        public static function get_order_ids()
        {
        }
        /**
         * Check if product ID is in the list of purchased products.
         *
         * @since   1.0.0
         * @since   3.1.0 Added filter allowing 3rd party to add/modify the Product ID to check.
         *
         * @param int $product_id Product ID.
         *
         * @return bool
         */
        public static function is_purchased($product_id)
        {
        }
    }
    /**
     * Class Frontend\Shortcode
     */
    class Shortcode extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Shortcode to hide content after purchase.
         *
         * @since        1.0.0
         *
         * @param array       $atts    Attributes (Unused).
         * @param string|null $content The shortcode content.
         *
         * @return string|null
         * @example
         *         <code>
         *         [woopaywall_hide_after_purchase]
         *         Hide this!
         *         [/woopaywall_hide_after_purchase]
         *         </code>
         *
         * @noinspection PhpUnusedParameterInspection
         */
        public function shortcode__woopaywall_hide_after_purchase($atts = array(), $content = null)
        {
        }
        /**
         * Shortcode to show content after purchase.
         *
         * @since        2.0.0
         * @since        4.4.5-0 Fix: return blank if there is no product. Happens, for example, on the Cart page.
         *
         * @param array       $atts    Attributes (Unused).
         * @param string|null $content The shortcode content.
         *
         * @return string|null
         * @example
         *         <code>
         *         [woopaywall_show_after_purchase]
         *         Show this!
         *         [/woopaywall_show_after_purchase]
         *         </code>
         *
         * @noinspection PhpUnusedParameterInspection
         */
        public function shortcode__woopaywall_show_after_purchase($atts = array(), $content = null)
        {
        }
        /**
         * Shortcode to show the purchased products.
         *
         * @since        3.0.0
         *
         * @param array       $atts    Attributes (Unused).
         * @param string|null $content The shortcode content.
         *
         * @return string|null
         * @example
         *         <code>
         *         [woopaywall_purchased_products]
         *         </code>
         *
         * @noinspection PhpUnusedParameterInspection
         */
        public function shortcode__woopaywall_purchased_products($atts = array(), $content = null)
        {
        }
        /**
         * Static method to do_shortcode_purchased_products.
         *
         * @since 3.0.0
         * @return string
         */
        public static function do_shortcode_purchased_products()
        {
        }
        /**
         * Static method to echo do_shortcode_purchased_products.
         *
         * @since 3.0.0
         * @since 3.4.0 Allow FORM tag.
         * @return void
         */
        public static function echo_shortcode_purchased_products()
        {
        }
    }
}
namespace WOOPAYWALL\Integration {
    /**
     * Class AbstractIntegration
     */
    abstract class AbstractIntegration extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         * @noinspection PhpUnused
         */
        abstract public function setup_hooks();
    }
    /**
     * Class Integration\Controller
     */
    class Controller extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Multilingual.
         *
         * @since 3.1.0
         */
        protected function multilingual_extensions()
        {
        }
        /**
         * Various.
         */
        protected function various_extensions()
        {
        }
    }
    /**
     * Class Integration\WCNameYourPrice
     */
    class WCNameYourPrice extends \WOOPAYWALL\Integration\AbstractIntegration
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Register PAYWALL as one of the NYP supported types.
         *
         * @since        2.0.0
         *
         * @param $supported_types
         *
         * @return array
         * @noinspection PhpMethodMayBeStaticInspection
         */
        public function add_to_nyp_supported_types($supported_types)
        {
        }
        /**
         * NYP removes standard price HTML on single product page and replaces it with own HTML.
         * When Paywall product is already purchased, we use the standard HTML to print "Thank you!".
         *
         * @scope Paywall+NYP, OK to view.
         */
        public function restore_woocommerce_template_single_price()
        {
        }
    }
    /**
     * Class WPML
     */
    class WPML extends \WOOPAYWALL\Integration\AbstractIntegration
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Given a product ID, return the array of IDs of all WPML translations of the product.
         *
         * @param int $product_id Product ID.
         *
         * @return int|int[]
         */
        public static function filter__woopaywall_ids_to_check($product_id)
        {
        }
    }
}
namespace WOOPAYWALL {
    /**
     * WC_Logger wrapper.
     */
    class Log extends \WOOPAYWALL\Dependencies\TIVWP\Logger\Log
    {
        /**
         * Log source.
         *
         * @return string
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected static function source(): string
        {
        }
        /**
         * Log level defined in the application settings.
         *
         * @return string
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected static function threshold(): string
        {
        }
    }
}
namespace WOOPAYWALL\MetaSet {
    /**
     * Class
     */
    class MetaSetPaywall implements \WOOPAYWALL\Dependencies\TIVWP\Abstracts\MetaSetInterface
    {
        /**
         * Meta keys.
         *
         * @var array
         */
        public const META_KEYS = array('EXPIRE_ON' => array('ID' => '_woopaywall_expire_on', 'DEFAULT' => ''));
        /**
         * Returns the MetaSet title.
         *
         * @return string
         */
        public function get_title(): string
        {
        }
        /**
         * Returns the MetaSet fields.
         *
         * @return array[]
         */
        public function get_meta_fields(): array
        {
        }
        /**
         * Implement get_type().
         *
         * @since 4.7.0
         * @inheritDoc
         */
        public function get_type(): string
        {
        }
    }
}
namespace WOOPAYWALL\MyAccount {
    /**
     * Class AbstractEndpoint
     *
     * @package WOOPAYWALL\MyAccount
     */
    abstract class AbstractEndpoint extends \WOOPAYWALL\Dependencies\TIVWP\Abstracts\AbstractData implements \WOOPAYWALL\Dependencies\TIVWP\InterfaceHookable
    {
        /**
         * Core data for this object. Name value pairs (name + default value).
         *
         * @var array $data
         */
        protected $data = array('id' => '', 'title' => '');
        /**
         * Static: ID
         *
         * @return string
         */
        public static function id()
        {
        }
        /**
         * Static: title
         *
         * @return string
         */
        public static function title()
        {
        }
        /**
         * Insert tab in My Account before this one.
         *
         * @return string
         */
        abstract protected function insert_before();
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Hooks for frontend.
         */
        protected function hooks_frontend()
        {
        }
        /**
         * Hooks for admin area.
         */
        protected function hooks_admin()
        {
        }
        /**
         * Add endpoint slug input field to the WooCommerce -> Settings -> Advanced page.
         *
         * @param array $settings Existing input fields.
         *
         * @return array
         */
        public function filter__woocommerce_settings_pages($settings)
        {
        }
        /**
         * Display the My Account tab content.
         *
         * @see \woocommerce_account_content()
         * @return void
         */
        abstract public function action__endpoint_content();
        /**
         * Add new query var.
         *
         * @param string[] $query_vars Query vars.
         *
         * @return string[]
         */
        public function filter__woocommerce_get_query_vars($query_vars)
        {
        }
        /**
         * Insert the new endpoint into the My Account menu.
         *
         * @param array $menu_items
         *
         * @return array
         */
        public function filter__woocommerce_account_menu_items($menu_items)
        {
        }
        /**
         * Return ID with dashes replaced by underscores.
         *
         * @return string
         */
        public function get_id_underscored()
        {
        }
        /**
         * Option key used in WooCommerce -> Settings -> Advanced to set endpoint slugs.
         *
         * @return string
         */
        public function get_option_key()
        {
        }
        /**
         * Returns endpoint slug.
         *
         * @return string
         */
        public function get_slug()
        {
        }
        /**
         * Flush rewrite rules if slug changed.
         *
         * @since 3.0.0
         * @since 3.0.2 Fix: Do nothing is no permalinks or permalinks option is not an array.
         *
         * @return void
         */
        public function maybe_flush_rewrite_rules()
        {
        }
        /**
         * Get endpoint URL in My account.
         *
         * @return string
         */
        public static function my_account_url()
        {
        }
    }
    /**
     * Class MyAccount\Controller
     */
    class Controller extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
    }
    /**
     * Class EndpointPurchasedProducts
     *
     * @package WOOPAYWALL\MyAccount
     */
    class EndpointPurchasedProducts extends \WOOPAYWALL\MyAccount\AbstractEndpoint
    {
        /**
         * Static: ID
         *
         * @return string
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public static function id()
        {
        }
        /**
         * Static: title
         *
         * @return string
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public static function title()
        {
        }
        /**
         * Insert tab in My Account before this one.
         *
         * @return string
         * @noinspection PhpUnused
         */
        protected function insert_before()
        {
        }
        /**
         * Display the My Account tab content.
         *
         * @see \woocommerce_account_content()
         * @return void
         * @noinspection PhpUnused
         */
        public function action__endpoint_content()
        {
        }
    }
}
namespace WOOPAYWALL\Order {
    /**
     * Class Order\Info
     *
     * @since 3.0.0
     */
    class Info extends \WOOPAYWALL\Dependencies\TIVWP\WC\Order\Info
    {
        /**
         * Order key parameter name in URLs.
         *
         * @type string
         * @since 3.7.0
         */
        public const ORDER_KEY_PARAMETER = 'woopaywall_order_key';
        /**
         * Get ExpireAfter of the product in this order.
         *
         * @since 1.5.0
         * @since 3.9.0 HPOS compatibility: use order->get_meta().
         *
         * @param \WC_Product_Paywall $product Product instance.
         *
         * @return \WOOPAYWALL\Expiration\ExpireAfter
         */
        public function get_expire_after($product)
        {
        }
        /**
         * Order expiration timestamp in the local timezone.
         *
         * @since 3.3.0
         * @since 3.9.0 HPOS compatibility: use order->get_meta().
         *
         * @return \WOOPAYWALL\Dependencies\TIVWP\WC\DTLocal|null
         */
        public function get_expires_on()
        {
        }
        /**
         * Returns true if order has expiration override meta, and it is in the past.
         *
         * @since 3.3.0
         *
         * @return bool
         */
        public function is_expired()
        {
        }
        /**
         * Returns true if the order has a specific product.
         *
         * @since 3.7.0
         *
         * @param int $product_id Product ID.
         *
         * @return bool
         * @noinspection PhpMissingParentCallCommonInspection
         */
        public function has_product($product_id): bool
        {
        }
    }
    /**
     * Class Meta
     *
     * @package WOOMC\Order
     */
    class Meta extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Meta keys prefix.
         *
         * @since 2.0.0
         * @since 4.6.0 Made public.
         * @var string
         */
        public const PREFIX = '_woopaywall_';
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Generate meta key for given product ID.
         *
         * @param int $product_id The product ID.
         *
         * @return string
         */
        public static function make_meta_key($product_id)
        {
        }
        /**
         * Add order metas at checkout.
         *
         * @since    2.0.0
         * @since    3.9.0 HPOS compatibility: use order->update_meta_data().
         *
         * @param int $order_id The order ID.
         *
         * @internal action.
         */
        public function action__woocommerce_checkout_update_order_meta($order_id)
        {
        }
    }
    /**
     * Class OrderEmail
     *
     * @since 3.7.0
     */
    class OrderEmail extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @since 3.7.0
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Action woocommerce_email_order_details.
         *
         * @since 3.7.0
         *
         * @param \WC_Order $order         The order object.
         * @param bool      $sent_to_admin True if email is sent to admin.
         * @param bool      $plain_text    True if that's the plain text email part.
         * @param \WC_Email $email         The email object.
         *
         * @return void
         */
        public function action__woocommerce_email_order_details($order, $sent_to_admin, $plain_text, $email)
        {
        }
        /**
         * Add `View` link to Paywall products.
         *
         * @since        3.7.0
         * @since        3.8.1-rc.1 Made $plain_text parameter optional for those plugins that do not send it.
         *
         * @param int                    $item_id    Item ID - Unused.
         * @param \WC_Order_Item_Product $item       Order item.
         * @param \WC_Order              $order      Order.
         * @param bool                   $plain_text True if that's the plain text email part.
         *
         * @noinspection PhpUnusedParameterInspection
         */
        public function action__woocommerce_order_item_meta_end($item_id, $item, $order, $plain_text = false)
        {
        }
    }
    /**
     * Class OrderNotes
     *
     * @package WOOPAYWALL\Order
     */
    class OrderNotes extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Callback action__tivwp_meta_changed.
         *
         * @since 3.3.0
         * @since 4.9.5 Switched from deprecated tivwp_meta_updated/deleted to tivwp_meta_changed.
         *              Uses $uni_meta->get_id() for HPOS compatibility instead of wc_get_order() without args.
         *
         * @param string $meta_action Meta action constant.
         * @param array  $meta_field  Meta Field.
         * @param string $meta_value  Meta value.
         * @param mixed  $meta_set    MetaSet.
         * @param mixed  $uni_meta    UniMeta object.
         *
         * @return void
         */
        public function action__tivwp_meta_changed($meta_action, $meta_field, $meta_value, $meta_set, $uni_meta)
        {
        }
    }
}
namespace WOOPAYWALL {
    /**
     * Class ProductQuery
     *
     * @since 4.4.1-1
     */
    class ProductQuery extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Implement setup_hooks().
         *
         * @since 4.4.1-1
         *
         * @inheritDoc
         */
        public function setup_hooks()
        {
        }
        /**
         * Add our product types to the list of types used by {@see \WC_Product_Query::get_products}.
         *
         * @since        4.4.1-1
         * @since        4.4.2 Fix: use it only with Analytics as it might break something else.
         *
         * @param string[] $args Arguments of get_products(), including of product types.
         *
         * @return string[]
         * @noinspection PhpMethodMayBeStaticInspection
         */
        public function filter__woocommerce_product_object_query_args($args)
        {
        }
    }
    /**
     * Class ProductState
     *
     * @since 4.0.0
     */
    class ProductState
    {
        /**
         * Product state.
         *
         * @since 3.0.0
         * @since 4.0.0 Moved to the ProductState class.
         * @var string
         */
        public const AVAILABLE = 'AVAILABLE';
        public const PAID = 'PAID';
        public const IN_CART = 'IN_CART';
        public const OUT_OF_STOCK = 'OUT_OF_STOCK';
        public const NOT_PURCHASABLE = 'NOT_PURCHASABLE';
    }
    /**
     * Class PurchasedProduct
     *
     * @package WOOPAYWALL
     */
    class PurchasedProduct
    {
        /**
         * Expiration status.
         *
         * @var string
         */
        public const STATUS_ACTIVE = 'active';
        /**
         * Expiration status.
         *
         * @var string
         */
        public const STATUS_EXPIRED = 'expired';
        /**
         * Product.
         *
         * @var \WC_Product_Paywall|\WC_Product_Pwpass
         */
        protected $product;
        /**
         * Order Info.
         *
         * @var \WOOPAYWALL\Order\Info
         */
        protected $order_info;
        /**
         * PurchasedProduct constructor.
         *
         * @param \WOOPAYWALL\Abstracts\AbstractPaywallProductSimple $product    Product.
         * @param \WOOPAYWALL\Order\Info                         $order_info Order Info.
         */
        public function __construct($product, \WOOPAYWALL\Order\Info $order_info)
        {
        }
        /**
         * Getter.
         *
         * @return \WC_Product_Paywall|\WC_Product_Pwpass
         */
        public function getProduct()
        {
        }
        /**
         * Getter.
         *
         * @return \WOOPAYWALL\Order\Info
         */
        public function getOrderInfo()
        {
        }
        /**
         * Get Product title.
         *
         * @return string
         */
        public function get_title()
        {
        }
        /**
         * Get date paid.
         *
         * @since 3.2.0 Try various order metas to get the date.
         *
         * @param string $context What the value is for. Valid values are view and edit.
         *
         * @return \WC_DateTime Date object.
         */
        public function get_date_paid($context = 'edit')
        {
        }
        /**
         * Get ExpireAfter of the product in this order.
         *
         * @return Expiration\ExpireAfter
         */
        public function get_expire_after()
        {
        }
        /**
         * Product permalink.
         *
         * @return string
         */
        public function get_permalink()
        {
        }
        /**
         * Returns expiration status of the product (in this order, not global).
         *
         * @since 3.0.0
         * @since 3.3.0 Order expiration overrides product expiration.
         *
         * @return string
         */
        public function get_expiration_status()
        {
        }
        /**
         * Returns true is expiration status is ACTIVE.
         *
         * @return bool
         */
        public function is_active()
        {
        }
        /**
         * Returns true if product has expiration (value not zero or order has expiration override).
         *
         * @since 3.2.0
         * @since 3.3.0 Consider order expiration.
         * @return bool
         */
        public function has_expiration()
        {
        }
        /**
         * Get formatted remaining time, or empty string if not applicable.
         *
         * @since 4.9.5
         * @return string
         */
        public function get_formatted_remaining_time(): string
        {
        }
        /**
         * Get number of days until expiration, or null if not applicable.
         *
         * @since 4.9.5
         * @return int|null
         */
        public function get_days_until_expiration(): ?int
        {
        }
        /**
         * Get expiration as DateInterval.
         *
         * @since 3.2.0
         * @since 3.3.0 Order expiration overrides product expiration.
         * @since 4.0.0 Return null on exception.
         * @return \DateInterval|null
         */
        public function get_expiration_interval()
        {
        }
    }
}
namespace WOOPAYWALL\Settings {
    /**
     * Class Controller
     */
    class Controller extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Order of the sections on the Settings Tab.
         *
         * @since    3.0.0
         * @since    3.4.1 Added SectionCache. Changed algorithm of getting priority.
         * @since    5.0.0 Moved Cache to 2nd (right after Intro) for visibility; caching is
         *                  important even though it is largely automatic.
         *
         * @param string $section_id Section ID.
         *
         * @return int
         */
        public static function get_priority($section_id): int
        {
        }
        /**
         * Options table keys prefix.
         *
         * @var string
         */
        public const OPTIONS_PREFIX = 'woopaywall_';
        /**
         * Make option key by adding prefix.
         *
         * @param string $option Name of the option.
         *
         * @return string
         */
        public static function make_option_key($option)
        {
        }
        /**
         * Get option helper.
         *
         * @param string $option        Name of option to retrieve. Expected to not be SQL-escaped.
         * @param mixed  $default_value Optional. Default value to return if the option does not exist.
         *
         * @return bool|mixed
         */
        public static function get_option($option, $default_value = false)
        {
        }
        /**
         * Returns the settings page url.
         *
         * @since 3.9.3
         *
         * @return string
         */
        public static function page_url()
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Add settings Tab.
         *
         * @since    3.0.0
         *
         * @param array $settings The "All Settings" array.
         *
         * @return array
         */
        public function filter__woocommerce_get_settings_pages($settings)
        {
        }
        /**
         * Add sections to the Tab.
         *
         * @since    3.0.0
         * @since    3.4.1 Added SectionCache.
         * @return void
         */
        protected function add_sections()
        {
        }
        /**
         * Select field type: select, radio.
         *
         * @since 3.0.0
         *
         * @param string $field_id Field ID.
         *
         * @return string
         */
        public static function get_select_type($field_id = '')
        {
        }
        /**
         * Helper make_link.
         *
         * @since 3.9.3
         *
         * @param string $url    URL.
         * @param string $text   Text.
         * @param string $target Target.
         *
         * @return string
         */
        protected static function make_link($url, $text, $target = '_self')
        {
        }
        /**
         * Adds the settings, docs and support links to the plugin screen.
         *
         * @since 3.9.3
         *
         * @param string[] $links The plugin's links displayed on the Plugins screen.
         *
         * @return string[]
         */
        public function filter__plugin_action_links($links)
        {
        }
        /**
         * Options table key: FORCE_SOLD_INDIVIDUALLY.
         *
         * @since 3.5.0
         * @var string
         */
        public const OPTION_FORCE_SOLD_INDIVIDUALLY = 'force_sold_individually';
        /**
         * Options default: FORCE_SOLD_INDIVIDUALLY.
         *
         * @since 3.5.0
         * @var string
         */
        public const OPTION_FORCE_SOLD_INDIVIDUALLY_DEFAULT = 'yes';
        /**
         * Method is_sold_individually_forced.
         *
         * @since 4.1.1
         * @return bool
         */
        public static function is_sold_individually_forced(): bool
        {
        }
    }
    /**
     * Class Section.
     *
     * @since 3.0.0
     */
    class Section extends \WOOPAYWALL\Dependencies\TIVWP\Abstracts\AbstractData
    {
        /**
         * Field sections prefix.
         *
         * @since 3.0.0
         * @var string
         */
        protected const SECTION_ID_PREFIX = 'woopaywall_';
        /**
         * Core data for this object. Name value pairs (name + default value).
         *
         * @since 3.0.0
         * @var array $data
         */
        protected $data = array('id' => '', 'title' => '', 'desc' => '');
        /**
         * Make section ID by adding prefix.
         *
         * @since 3.0.0
         *
         * @param string $id Section ID w/o prefix, underscored.
         *
         * @return string
         */
        public static function make_id(string $id): string
        {
        }
        /**
         * Get ID
         *
         * @since 3.0.0
         * @return string
         */
        public function get_id(): string
        {
        }
        /**
         * Make the section start array.
         *
         * @since 3.0.0
         * @return array{id: string, title: int|string, desc: int|string, type: string}
         */
        public function get_start(): array
        {
        }
        /**
         * Make the section end array.
         *
         * @since 3.0.0
         * @return array{id: string, type: string}
         */
        public function get_end(): array
        {
        }
        /**
         * Method text_do_not_change.
         *
         * @since 3.0.0
         * @return string
         */
        public static function text_do_not_change(): string
        {
        }
    }
}
namespace WOOPAYWALL\Settings\Sections {
    /**
     * Class AbstractSection
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    abstract class AbstractSection extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = '';
        /**
         * ID.
         *
         * @var string
         */
        protected $id = '';
        /**
         * Getter.
         *
         * @return string
         */
        public static function get_id(): string
        {
        }
        /**
         * Setter.
         *
         * @param string $id
         */
        public function set_id($id)
        {
        }
        /**
         * Title.
         *
         * @var string
         */
        protected $title = '';
        /**
         * Getter.
         *
         * @return string
         */
        public function get_title()
        {
        }
        /**
         * Setter.
         *
         * @param string $title
         */
        public function set_title($title)
        {
        }
        /**
         * Description.
         *
         * @var string
         */
        protected $desc = '';
        /**
         * Getter.
         *
         * @return string
         */
        public function get_desc()
        {
        }
        /**
         * Setter.
         *
         * @param string $desc
         */
        public function set_desc($desc)
        {
        }
        /**
         * Priority.
         *
         * @var int
         */
        protected $priority = 10;
        /**
         * Getter.
         *
         * @return int
         */
        public function get_priority()
        {
        }
        /**
         * Setter.
         *
         * @param int $priority
         */
        public function set_priority($priority)
        {
        }
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Setup actions and filters.
         *
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @return array
         */
        public function section(array $settings)
        {
        }
        /**
         * Add fields to section.
         *
         * @param array $settings The "All Settings" array (reference).
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class SectionAddToCart
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionAddToCart extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'add_to_cart';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Add fields to the section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class SectionAlterAddToCartText
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionAlterAddToCartText extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'alter_add_to_cart_text';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Add fields to the section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class SectionAlterAddToCartText
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionAlterAddToCartURL extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'alter_add_to_cart_url';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Add fields to the section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class SectionAlterPriceHTML
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionAlterPriceHTML extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'alter_price_html';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Add fields to the section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class SectionCache
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionCache extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'cache';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Build the section intro (rendered under the heading, above the Cache buster control).
         *
         * Carries the general caution about page caching and the documentation pointer (moved
         * up from the select). The state-aware {@see CacheAdvisor} stays with the control below,
         * since it reflects the current site's cache status rather than general guidance.
         *
         * @since 5.0.0
         *
         * @return string
         */
        private static function make_intro(): string
        {
        }
        /**
         * Add fields to the section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class SectionExpiration
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionExpiration extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'expiration';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Add fields to the section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class SectionIntro
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionIntro extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'intro';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
    }
    /**
     * Class SectionLogging
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionLogging extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'logging';
        /**
         * Option key.
         *
         * @var string
         */
        public const OPTION_LOG_LEVEL = 'log_level';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Add fields to the section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class SectionProductOptions
     *
     * @since   3.0.0
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionProductOptions extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @since 3.5.0
         * @var string
         */
        protected const ID = 'product_options';
        /**
         * Constructor.
         *
         * @since 3.0.0
         */
        public function __construct()
        {
        }
        /**
         * Add fields to the section.
         *
         * @since        3.0.0
         * @since        3.5.0 Added 'Sold individually?' option.
         * @since        3.6.0 Added OPTION_TWEAK_CART_CHANGE_MESSAGES.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
    /**
     * Class
     *
     * @package WOOPAYWALL\Settings\Sections
     */
    class SectionVideoPlayer extends \WOOPAYWALL\Settings\Sections\AbstractSection
    {
        /**
         * Section ID.
         *
         * @var string
         */
        protected const ID = 'video_player';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Add fields to the section.
         *
         * @param array $settings The "All Settings" array.
         *
         * @noinspection PhpMissingParentCallCommonInspection
         */
        protected function add_fields(&$settings)
        {
        }
    }
}
namespace WOOPAYWALL\Settings {
    /**
     * Class Tab
     *
     * @package WOOPAYWALL\Settings
     */
    class Tab extends \WC_Settings_Page
    {
        /**
         * Constructor.
         *
         * @since 3.0.0
         */
        public function __construct()
        {
        }
    }
}
namespace WOOPAYWALL\Template {
    /**
     * Class Controller
     *
     * @package WOOPAYWALL\Template
     */
    class Controller
    {
        /**
         * Retrieve the name of the highest priority template file that exists and require it.
         *
         * @param string $name           Template file name.
         * @param array  $args           Optional. Additional arguments passed to the template.
         *                               Default empty array.
         * @param bool   $load_once      Whether to require_once or require. Default true.
         *
         * @return void
         */
        public static function load($name, $args = array(), $load_once = true)
        {
        }
        /**
         * Wraps {@see load()} in ob_ buffering and return the template-generated content.
         *
         * @param string $name           Template file name.
         * @param array  $args           Optional. Additional arguments passed to the template.
         *                               Default empty array.
         * @param bool   $load_once      Whether to require_once or require. Default true.
         *
         * @return string
         */
        public static function get_content($name, $args = array(), $load_once = true)
        {
        }
    }
}
namespace WOOPAYWALL\TinyMCE {
    /**
     * Class TinyMCEController
     *
     * @since 3.11.0
     */
    class TinyMCEController extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Implement setup_hooks().
         *
         * @since 3.11.0
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Add custom buttons in TinyMCE.
         *
         * @since        3.11.0
         *
         * @param array $mce_buttons First-row list of buttons.
         *
         * @noinspection PhpMethodMayBeStaticInspection
         */
        public function register_buttons($mce_buttons)
        {
        }
        /**
         * Register button scripts.
         *
         * @since        3.11.0
         *
         * @param array $external_plugins An array of external TinyMCE plugins.
         *
         * @noinspection PhpMethodMayBeStaticInspection
         */
        public function add_buttons($external_plugins)
        {
        }
        /**
         * Register buttons in init.
         */
        public function buttons_init()
        {
        }
    }
}
namespace WOOPAYWALL\User {
    /**
     * Class AbstractUser
     *
     * @since   3.0.0
     *
     * @package WOOPAYWALL\User
     */
    abstract class AbstractUser extends \WC_Customer
    {
        /**
         * All Paywall products purchased by this user.
         *
         * @since 3.0.0
         *
         * @var \WOOPAYWALL\PurchasedProduct[]
         */
        protected $purchased_products = array();
        /**
         * AbstractUser constructor.
         *
         * @since 3.0.0
         *
         * @param int  $user_id    Customer ID.
         * @param bool $is_session True if this is the customer session.
         */
        public function __construct($user_id = 0, $is_session = false)
        {
        }
        /**
         * Getter for {@see $purchased_products}.
         *
         * @since 3.0.0
         *
         * @return \WOOPAYWALL\PurchasedProduct[]
         */
        public function getPurchasedProducts(): array
        {
        }
        /**
         * Populate the {@see $purchased_products}.
         *
         * @since 3.0.0
         *
         * @return void
         */
        abstract public function load_purchased_products();
        /**
         * Populate the {@see $purchased_products} from Order Info.
         *
         * @since 3.0.0
         *
         * @param \WC_Order|int $order_instance_or_id Order instance or ID.
         */
        protected function load_products_from_order($order_instance_or_id)
        {
        }
        /**
         * Returns true is a valid order key provided in GET/POST.
         * "Valid" means, there is a paid, not expired, etc... order matching the key.
         *
         * @since 3.7.0
         *
         * @param int $product_id Product ID.
         *
         * @return bool
         */
        protected function is_valid_order_key_provided(int $product_id): bool
        {
        }
        /**
         * Check if a "Paywall Pass" product was purchased and still active.
         *
         * @since 4.0.0
         *
         * @param \WOOPAYWALL\PurchasedProduct[] $purchased_products Array of Purchased Products.
         *
         * @return bool
         */
        public function is_any_pwpass_active(array $purchased_products = array()): bool
        {
        }
        /**
         * Returns true if the user can view the hidden parts of the product (purchased and not expired yet).
         *
         * @since   3.0.0
         * @since   3.1.0 Added filter allowing 3rd party to add/modify the Product ID to check.
         * @since   3.4.0 Cache.
         * @since   3.7.0 Added: Validate by order key.
         *
         * @param int $product_id Product ID.
         *
         * @return bool
         */
        public function can_view_product(int $product_id): bool
        {
        }
        /**
         * Get time to expire for a specified product.
         *
         * @since 3.0.0
         *
         * @param int $product_id Product ID.
         *
         * @return \DateInterval|false
         */
        public function get_time_to_expire(int $product_id)
        {
        }
    }
    /**
     * Class Customer
     *
     * @package WOOPAYWALL\User
     */
    class Customer extends \WOOPAYWALL\User\AbstractUser
    {
        /**
         * Default constructor: Customer as a {@see \WC_Customer}, with a User ID.
         */
        /**
         * Populate the {@see $purchased_products}.
         *
         * @return void
         * @noinspection PhpUnused
         */
        public function load_purchased_products()
        {
        }
    }
    /**
     * Class Guest
     *
     * @package WOOPAYWALL\User
     */
    class Guest extends \WOOPAYWALL\User\AbstractUser
    {
        /**
         * Construct Guest as a {@see \WC_Customer} without user ID and in the `is_session` mode.
         *
         * @noinspection PhpUnused
         */
        public function __construct()
        {
        }
        /**
         * Populate the {@see $purchased_products}.
         *
         * @return void
         * @noinspection PhpUnused
         */
        public function load_purchased_products()
        {
        }
        /**
         * Returns true if the user can view the hidden parts of the product (purchased and not expired yet).
         * A faster alternative to the method in parent class.
         *
         * @deprecated
         * @since 3.4.0 Disabled because it does not check the product expiration.
         *
         * @param int $product_id Product ID.
         *
         * @return bool
         * public function can_view_product( $product_id ) {
         * return Session::is_purchased( $product_id );
         * }
         */
    }
    /**
     * Class UserFactory
     *
     * @package WOOPAYWALL\User
     */
    class UserFactory
    {
        /**
         * Construct an instance of the current user.
         *
         * @return Customer|Guest
         */
        public static function get_current_user()
        {
        }
    }
}
namespace WOOPAYWALL {
    /**
     * Class VideoPlayer
     *
     * @since 4.5.0
     */
    class VideoPlayer extends \WOOPAYWALL\Abstracts\Hookable
    {
        /**
         * Options table key.
         *
         * @since 4.5.0
         *
         * @var string
         */
        public const OPTION_KEY = 'video_player';
        /**
         * Player type.
         *
         * @var string
         */
        protected const PLAYER_WP = 'wp';
        /**
         * Player type.
         *
         * @var string
         */
        protected const PLAYER_PAYWALL = 'paywall';
        /**
         * Player type.
         *
         * @var string
         */
        protected const PLAYER_PRESTO = 'presto';
        /**
         * Default player type.
         *
         * @var string
         */
        public const DEFAULT_PLAYER = self::PLAYER_PAYWALL;
        /**
         * Player types.
         *
         * @var array
         */
        protected static $player_types = array();
        /**
         * Lazy getter for $player_types.
         *
         * @return array
         */
        public static function get_player_types()
        {
        }
        /**
         * Setup hooks
         *
         * @inheritDoc
         * @since 4.5.0
         */
        public function setup_hooks()
        {
        }
        /**
         * Method choose_player.
         *
         * @since 4.5.0
         * @return void
         */
        protected static function choose_player(): void
        {
        }
    }
}
namespace {
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Standard WP plugin version constant.
    \define('PAYWALL_FOR_WOOCOMMERCE_VERSION', '5.0.4');
}