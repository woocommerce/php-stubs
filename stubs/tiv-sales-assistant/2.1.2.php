<?php
/**
 * Generated stub declarations for tiv-sales-assistant 2.1.2.
 * @see https://github.com/woocommerce/php-stubs
 */

namespace TIV_WOOSA\Abstracts {
    /**
     * Class
     *
     * @since 1.0.0
     */
    abstract class AbstractMF
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        protected static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_att(): string
        {
        }
        protected static function get_tip(): string
        {
        }
        protected static function get_delete_empty(): bool
        {
        }
        protected static function get_default(): string
        {
        }
        protected static function get_additional_settings(): array
        {
        }
        //
        // Methods
        //
        private static function get_desc(): string
        {
        }
        public static function get_settings(): array
        {
        }
    }
    /**
     * Class AbstractMFOptional
     *
     * @since 2.0.0
     */
    class AbstractMFOptional extends \TIV_WOOSA\Abstracts\AbstractMF
    {
        protected static function get_additional_settings(): array
        {
        }
    }
    /**
     * Class AbstractMetaSetSale
     *
     * @since 1.0.0
     */
    abstract class AbstractMetaSetSale implements \TIV_WOOSA\Dependencies\TIVWP\Abstracts\MetaSetInterface
    {
        /**
         * Implement get_type().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        abstract public function get_type(): string;
        /**
         * Implement get_meta_fields().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        abstract public function get_meta_fields(): array;
        /**
         * Returns the MetaSet title.
         *
         * @since 1.0.0
         *
         * @return string
         */
        abstract public function get_title(): string;
    }
    /**
     * Class AbstractProductFilter
     *
     * Base class for product and visitor filters used in sale price calculations.
     *
     * @since 2.0.0
     */
    abstract class AbstractProductFilter
    {
        /**
         * Product or variation ID.
         *
         * @var int|null
         */
        protected $id;
        /**
         * Loaded properties (slugs, codes, etc.)
         *
         * @var array
         */
        protected $properties = array();
        /**
         * Constructor AbstractProductFilter
         *
         * @since 2.0.0
         *
         * @param int|null $id Product or variation ID (optional for visitor filters).
         */
        public function __construct($id = null)
        {
        }
        /**
         * Load properties specific to the filter type.
         *
         * @since 2.0.0
         *
         * @param bool $force Force reload even if already loaded.
         *
         * @return void
         */
        abstract protected function load_properties($force = false): void;
        /**
         * Check if the filter matches the given setting.
         *
         * @since 2.0.0
         *
         * @param array $setting Array of allowed values (slugs, codes, IPs, etc.)
         *
         * @return bool True if matches or if setting is empty.
         */
        public function check($setting): bool
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    abstract class AbstractSaleCPT extends \TIV_WOOSA\Dependencies\TIVWP\Abstracts\AbstractCPT
    {
        /**
         * Get the singular or plural CPT label based on count.
         *
         * @since 1.0.0
         *
         * @param int $count The number of items.
         *
         * @return string The appropriate singular or plural label.
         */
        public static function get_cpt_label(int $count): string
        {
        }
        /**
         * Implement cpt_label().
         *
         * @since 1.0.0
         *
         * @inheritDoc
         */
        public static function cpt_label(): string
        {
        }
        /**
         * Override maybe_register_post_type().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        protected function maybe_register_post_type(): void
        {
        }
        /**
         * Use WooCommerce product capabilities for Sales CPTs.
         *
         * @since 2.0.3
         * @inheritDoc
         */
        protected function capability_type(): string
        {
        }
        /**
         * Override cpt_args().
         *
         * @since        1.0.0
         * @inheritDoc
         * @noinspection ReturnTypeCanBeDeclaredInspection
         */
        protected function cpt_args()
        {
        }
        /**
         * CPT labels.
         *
         * @return array
         */
        protected function cpt_labels(): array
        {
        }
        /**
         * Override setup_hooks().
         *
         * @since        1.0.0
         *
         * @inheritDoc
         * @noinspection ReturnTypeCanBeDeclaredInspection
         */
        public function setup_hooks()
        {
        }
        /**
         * Method setup_metaboxes.
         *
         * @since 1.0.0
         * @return void
         */
        abstract protected function setup_metaboxes(): void;
        /**
         * Get meta keys configuration for saving.
         * Each child class should override this to define their specific meta fields.
         *
         * @since 1.0.0
         *
         * @return array Meta keys with their sanitization callbacks.
         */
        abstract protected function get_meta_keys_config(): array;
        /**
         * Add custom columns to the admin list table.
         *
         * @since 1.0.0
         *
         * @param array $columns Existing columns.
         *
         * @return array Modified columns.
         */
        abstract public function add_admin_columns(array $columns): array;
        /**
         * Display content for custom columns.
         *
         * @since 1.0.0
         *
         * @param string $column  Column name.
         * @param int    $post_id Post ID.
         *
         * @return void
         */
        abstract public function display_admin_column_content(string $column, int $post_id): void;
        /**
         * Make columns sortable.
         *
         * @since 1.0.0
         *
         * @param array $columns Sortable columns.
         *
         * @return array Modified sortable columns.
         */
        abstract public function make_columns_sortable(array $columns): array;
        /**
         * Handle custom column sorting.
         *
         * @since 1.0.0
         *
         * @param \WP_Query $query The WordPress query.
         *
         * @return void
         */
        public function handle_custom_column_sorting(\WP_Query $query): void
        {
        }
        /**
         * Add Quick Edit fields.
         *
         * @since 1.0.0
         *
         * @param string $column_name Column name.
         * @param string $post_type   Post type.
         *
         * @return void
         */
        abstract public function add_quick_edit_fields(string $column_name, string $post_type): void;
        /**
         * Enqueue Quick Edit JavaScript.
         *
         * @since 1.0.0
         *
         * @param string $hook Current admin page hook.
         *
         * @return void
         */
        abstract public function enqueue_quick_edit_script(string $hook): void;
        /**
         * Add Bulk Edit fields.
         *
         * @since 1.0.0
         *
         * @param string $column_name Column name.
         * @param string $post_type   Post type.
         *
         * @return void
         */
        abstract public function add_bulk_edit_fields(string $column_name, string $post_type): void;
        /**
         * Save Quick Edit data.
         *
         * @since 1.0.0
         *
         * @param int $post_id Post ID.
         *
         * @return void
         */
        public function save_quick_edit_data(int $post_id): void
        {
        }
        /**
         * Save Bulk Edit data.
         *
         * @since 1.0.0
         *
         * @param int[] $updated          An array of updated post IDs.
         * @param array $shared_post_data Associative array containing the post data.
         *
         * @return void
         */
        public function save_bulk_edit_data(array $updated, array $shared_post_data): void
        {
        }
    }
    abstract class Hookable implements \TIV_WOOSA\Dependencies\TIVWP\InterfaceHookable
    {
    }
}
namespace TIV_WOOSA\Admin {
    /**
     * Class AdminMenu
     *
     * @since 2.7.0
     */
    class AdminMenu implements \TIV_WOOSA\Dependencies\TIVWP\InterfaceHookable
    {
        /**
         * Menu slug for the parent menu.
         *
         * @since 2.7.0
         * @var string
         */
        public const MENU_SLUG = 'tiv-sales-assistant';
        /**
         * Setup hooks.
         *
         * @since 2.7.0
         * @return void
         */
        public function setup_hooks()
        {
        }
        /**
         * Register the parent admin menu.
         *
         * @since 2.7.0
         * @return void
         */
        public function register_menu(): void
        {
        }
        /**
         * Render the dashboard page.
         *
         * @since 2.7.0
         * @return void
         */
        public function render_dashboard(): void
        {
        }
    }
    /**
     * Class PluginActionLinks
     *
     * @since 1.0.0
     */
    class PluginActionLinks extends \TIV_WOOSA\Abstracts\Hookable
    {
        /**
         * Implement setup_hooks().
         *
         * @since 1.0.0
         *
         * @inheritDoc
         * @noinspection ReturnTypeCanBeDeclaredInspection
         */
        public function setup_hooks()
        {
        }
        /**
         * Adds the settings, docs and support links to the plugin screen.
         *
         * @since 1.0.0
         *
         * @param string[] $links The plugin's links displayed on the Plugins screen.
         *
         * @return string[]
         */
        public function filter__plugin_action_links(array $links): array
        {
        }
    }
}
namespace TIV_WOOSA {
    /**
     * Class App
     *
     * @since 1.0.0
     */
    class App extends \TIV_WOOSA\Dependencies\TIVWP\AbstractApp implements \TIV_WOOSA\Dependencies\TIVWP\InterfaceHookable
    {
        /**
         * Before WOOMC
         *
         * @since 1.0.0
         * @var int
         */
        public const HOOK_PRIORITY_EARLY = -5242;
        /**
         * After WOOMC
         *
         * @since 1.0.0
         * @var int
         */
        public const HOOK_PRIORITY_LATE = 5242;
        //<editor-fold desc="URLs">
        /**
         * The WooCommerce base URL.
         *
         * @since 1.0.0
         * @var string
         */
        protected const URL_WOO = 'https://woocommerce.com/';
        /**
         * The support URL.
         *
         * @since 1.0.0.
         *
         * @var string
         */
        protected $url_support = self::URL_WOO . 'my-account/contact-support/';
        /**
         * Getter for $this->url_support.
         *
         * @since 1.0.0
         * @return string
         * @todo  Move to abstract
         */
        public function getUrlSupport(): string
        {
        }
        /**
         * The docs URL.
         *
         * @since 1.0.0
         * @return string
         */
        public static function url_docs(): string
        {
        }
        //</editor-fold>
        /**
         * WooCommerce's settings tab slug.
         *
         * @since 1.0.0
         * @var string
         */
        public const TAB_SLUG = 'tiv_woosa';
        /**
         * Log file prefix.
         *
         * @see          \TIV_WOOSA\Log::source()
         * @type string
         * @since        1.0.0
         * @noinspection PhpUnnecessaryFullyQualifiedNameInspection
         */
        public const LOG_SOURCE = 'TIV Sales Assistant';
        /**
         * Setup actions and filters.
         *
         * @since        1.0.0
         * @return void
         * @noinspection ReturnTypeCanBeDeclaredInspection
         */
        public function setup_hooks()
        {
        }
        /**
         * This runs only after we checked the prerequisites.
         *
         * @since    1.0.0
         * @internal filter.
         */
        public function setup_hooks_after_plugins_loaded(): void
        {
        }
    }
}
namespace TIV_WOOSA\Config {
    /**
    * Class ProductFilter
    *
    * @since 2.0.0
    */
    class ProductFilter
    {
        public const DISABLED = false;
        /**
         * Product tags.
         *
         * @since 2.0.0
         *
         * @param int $id Product or variation ID.
         *
         * @return array Tag slugs.
         */
        public static function load_properties_tag_in(int $id): array
        {
        }
        /**
         * Visitor's country.
         *
         * @since 2.0.0
         *
         * @return array Country code.
         */
        public static function load_properties_country_in(): array
        {
        }
    }
}
namespace TIV_WOOSA\Integration {
    /**
     * Class Controller
     *
     * @since 2.1.0
     */
    class Controller extends \TIV_WOOSA\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @since 2.1.0
         * @return void
         */
        public function setup_hooks(): void
        {
        }
    }
    /**
     * Class WooMC
     *
     * Loaded only when WOOMC is active (gated by {@see Controller::setup_hooks()}),
     * so calls into \WOOMC\API are unconditional here.
     *
     * @since 2.1.0
     */
    class WooMC extends \TIV_WOOSA\Abstracts\Hookable
    {
        /**
         * Setup actions and filters.
         *
         * @since 2.1.0
         * @return void
         */
        public function setup_hooks(): void
        {
        }
        /**
         * Declare a product "on sale" when WOOMC has a per-currency custom sale
         * price for the active currency. When this returns true, SA suppresses its
         * own discount logic for the product - WOOMC's custom price wins.
         *
         * @since 2.1.0
         *
         * @param bool        $on_sale Current on-sale state from earlier callbacks.
         * @param \WC_Product $product Product being inspected.
         *
         * @return bool
         */
        public function has_custom_sale_for_active_currency(bool $on_sale, \WC_Product $product): bool
        {
        }
        /**
         * Convert a base-currency amount to the currently active currency.
         *
         * SA's fixed-amount discounts are authored in the store's base currency,
         * but by the time the sale price is calculated WOOMC has already converted
         * the regular price to the active currency. We therefore must convert the
         * discount amount the same way before subtracting.
         *
         * Both the new helper and the manual three-arg path short-circuit when
         * active == base, so no extra guard is needed here.
         *
         * @since 2.1.0
         *
         * @param float|int|string $amount Amount in base currency.
         *
         * @return float Amount in the active currency.
         */
        public function convert_to_active($amount): float
        {
        }
    }
}
namespace TIV_WOOSA {
    /**
     * Class Log
     *
     * @since 1.0.0
     */
    class Log extends \TIV_WOOSA\Dependencies\TIVWP\Logger\Log
    {
        /**
         * Log source.
         *
         * @since 1.0.0
         * @return string
         */
        protected static function source(): string
        {
        }
    }
}
namespace TIV_WOOSA\MetaField {
    /**
     * Class
     *
     * @since        1.0.0
     * @noinspection PhpUnused
     */
    class MFCategoryIn extends \TIV_WOOSA\Abstracts\AbstractMF
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        public static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_att(): string
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MFCountryIn extends \TIV_WOOSA\Abstracts\AbstractMFOptional
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        protected static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_att(): string
        {
        }
        protected static function get_tip(): string
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MFDateOnSaleFrom extends \TIV_WOOSA\Abstracts\AbstractMF
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        public static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_att(): string
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MFDateOnSaleTo extends \TIV_WOOSA\Abstracts\AbstractMF
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        public static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_att(): string
        {
        }
        protected static function get_tip(): string
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MFDiscountAmount extends \TIV_WOOSA\Abstracts\AbstractMF
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        protected static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_att(): string
        {
        }
        protected static function get_additional_settings(): array
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MFDiscountPercent extends \TIV_WOOSA\Abstracts\AbstractMF
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        public static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_additional_settings(): array
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MFNoticeProOnly extends \TIV_WOOSA\Abstracts\AbstractMF
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        protected static function get_description(): string
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MFPriority extends \TIV_WOOSA\Abstracts\AbstractMF
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        public static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_att(): string
        {
        }
        public static function get_default(): string
        {
        }
        protected static function get_additional_settings(): array
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MFTagIn extends \TIV_WOOSA\Abstracts\AbstractMFOptional
    {
        //
        // Required settings
        //
        public static function get_id(): string
        {
        }
        protected static function get_field_type(): string
        {
        }
        public static function get_label(): string
        {
        }
        protected static function get_description(): string
        {
        }
        //
        // Optional settings
        //
        protected static function get_att(): string
        {
        }
    }
}
namespace TIV_WOOSA\MetaSet {
    /**
     * Class MetaSetConfig
     *
     * @since 1.0.0
     */
    class MetaSetConfig
    {
        /**
         * Attention mark
         *
         * @since 1.0.0
         *
         * @var string
         */
        public const ATT = '<br><span class="dashicons dashicons-info-outline"></span> ';
        /**
         * Tip mark
         *
         * @since 1.0.0
         * @var string
         */
        public const TIP = '<br><span class="dashicons dashicons-star-empty"></span> ';
        /**
         * Prefix for the Options table entries
         *
         * @since 1.0.0
         */
        public const META_KEY_PREFIX = '_woosa_';
        /**
         * Method get_meta_key.
         *
         * @since 1.0.0
         *
         * @param string $meta_name
         *
         * @return string
         */
        public static function get_meta_key(string $meta_name): string
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MetaSetSaleDates extends \TIV_WOOSA\Abstracts\AbstractMetaSetSale
    {
        /**
         * Implement get_type().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_type(): string
        {
        }
        /**
         * Override get_title().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_title(): string
        {
        }
        /**
         * Implement get_meta_fields().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_meta_fields(): array
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MetaSetSaleFilter extends \TIV_WOOSA\Abstracts\AbstractMetaSetSale
    {
        /**
         * Implement get_type().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_type(): string
        {
        }
        /**
         * Override get_title().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_title(): string
        {
        }
        /**
         * Implement get_meta_fields().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_meta_fields(): array
        {
        }
    }
    /**
     * Class
     *
     * @since 1.0.0
     */
    class MetaSetSaleMain extends \TIV_WOOSA\Abstracts\AbstractMetaSetSale
    {
        /**
         * Implement get_type().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_type(): string
        {
        }
        /**
         * Override get_title().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_title(): string
        {
        }
        /**
         * Implement get_meta_fields().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        public function get_meta_fields(): array
        {
        }
    }
}
namespace TIV_WOOSA\Module\CalendarSale {
    /**
     * Class
     *
     * @since 1.0.0
     */
    class CPT extends \TIV_WOOSA\Abstracts\AbstractSaleCPT
    {
        /**
         * Post type.
         *
         * @since 1.0.0
         *
         * @var string
         */
        public const CPT_KEY = 'woosa-calendar-sale';
        /**
         * Override admin_menu_icon().
         *
         * @since 1.0.0
         *
         * @inheritDoc
         */
        protected function admin_menu_icon(): string
        {
        }
        /**
         * Get the singular or plural CPT label based on count.
         *
         * @since 1.0.0
         *
         * @param int $count The number of items.
         *
         * @return string The appropriate singular or plural label.
         */
        public static function get_cpt_label(int $count): string
        {
        }
        /**
         * Implement setup_metaboxes().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        protected function setup_metaboxes(): void
        {
        }
        /**
         * Get meta keys configuration for saving.
         *
         * @since 1.0.0
         *
         * @return array Meta keys with their sanitization callbacks.
         */
        protected function get_meta_keys_config(): array
        {
        }
        /**
         * Add custom columns to the admin list table.
         *
         * @since 1.0.0
         *
         * @param array $columns Existing columns.
         *
         * @return array Modified columns.
         */
        public function add_admin_columns(array $columns): array
        {
        }
        /**
         * Display content for custom columns.
         *
         * @since 1.0.0
         *
         * @param string $column  Column name.
         * @param int    $post_id Post ID.
         *
         * @return void
         */
        public function display_admin_column_content(string $column, int $post_id): void
        {
        }
        /**
         * Make columns sortable.
         *
         * @since 1.0.0
         *
         * @param array $columns Sortable columns.
         *
         * @return array Modified sortable columns.
         */
        public function make_columns_sortable(array $columns): array
        {
        }
        /**
         * Add Quick Edit fields.
         *
         * @since 1.0.0
         *
         * @param string $column_name Column name.
         * @param string $post_type   Post type.
         *
         * @return void
         */
        public function add_quick_edit_fields(string $column_name, string $post_type): void
        {
        }
        /**
         * Enqueue Quick Edit JavaScript.
         *
         * @since 1.0.0
         *
         * @param string $hook Current admin page hook.
         *
         * @return void
         */
        public function enqueue_quick_edit_script(string $hook): void
        {
        }
        /**
         * Add Bulk Edit fields.
         *
         * @since 1.0.0
         *
         * @param string $column_name Column name.
         * @param string $post_type   Post type.
         *
         * @return void
         */
        public function add_bulk_edit_fields(string $column_name, string $post_type): void
        {
        }
    }
}
namespace TIV_WOOSA\Module\FlashSale {
    /**
     * Class
     *
     * @since 1.0.0
     */
    class CPT extends \TIV_WOOSA\Abstracts\AbstractSaleCPT
    {
        /**
         * Post type.
         *
         * @since 1.0.0
         *
         * @var string
         */
        public const CPT_KEY = 'woosa-flash-sale';
        /**
         * Override admin_menu_icon().
         *
         * @since 1.0.0
         *
         * @inheritDoc
         */
        protected function admin_menu_icon(): string
        {
        }
        /**
         * Get the singular or plural CPT label based on count.
         *
         * @since 1.0.0
         *
         * @param int $count The number of items.
         *
         * @return string The appropriate singular or plural label.
         */
        public static function get_cpt_label(int $count): string
        {
        }
        /**
         * Implement setup_metaboxes().
         *
         * @since 1.0.0
         * @inheritDoc
         */
        protected function setup_metaboxes(): void
        {
        }
        /**
         * Get meta keys configuration for saving.
         *
         * @since 1.0.0
         *
         * @return array Meta keys with their sanitization callbacks.
         */
        protected function get_meta_keys_config(): array
        {
        }
        /**
         * Add custom columns to the admin list table.
         *
         * @since 1.0.0
         *
         * @param array $columns Existing columns.
         *
         * @return array Modified columns.
         */
        public function add_admin_columns(array $columns): array
        {
        }
        /**
         * Display content for custom columns.
         *
         * @since 1.0.0
         *
         * @param string $column  Column name.
         * @param int    $post_id Post ID.
         *
         * @return void
         */
        public function display_admin_column_content(string $column, int $post_id): void
        {
        }
        /**
         * Make columns sortable.
         *
         * @since 1.0.0
         *
         * @param array $columns Sortable columns.
         *
         * @return array Modified sortable columns.
         */
        public function make_columns_sortable(array $columns): array
        {
        }
        /**
         * Add Quick Edit fields.
         *
         * @since 1.0.0
         *
         * @param string $column_name Column name.
         * @param string $post_type   Post type.
         *
         * @return void
         */
        public function add_quick_edit_fields(string $column_name, string $post_type): void
        {
        }
        /**
         * Enqueue Quick Edit JavaScript.
         *
         * @since 1.0.0
         *
         * @param string $hook Current admin page hook.
         *
         * @return void
         */
        public function enqueue_quick_edit_script(string $hook): void
        {
        }
        /**
         * Add Bulk Edit fields.
         *
         * @since 1.0.0
         *
         * @param string $column_name Column name.
         * @param string $post_type   Post type.
         *
         * @return void
         */
        public function add_bulk_edit_fields(string $column_name, string $post_type): void
        {
        }
    }
}
namespace TIV_WOOSA\ProductFilter {
    /**
     * Class PFCategoryIn
     *
     * Filter to check if a product belongs to specific categories.
     *
     * @since 2.0.0
     */
    class PFCategoryIn extends \TIV_WOOSA\Abstracts\AbstractProductFilter
    {
        /**
         * Load product category slugs.
         *
         * @since 2.0.0
         *
         * @param bool $force Force reload even if already loaded.
         *
         * @return void
         */
        protected function load_properties($force = false): void
        {
        }
    }
    /**
     * Class PFCountryIn
     *
     * Visitor filter to check if the visitor's country or IP matches allowed regions.
     * Supports both country codes (production) and IP addresses (demo mode).
     *
     * @since 2.0.0
     */
    class PFCountryIn extends \TIV_WOOSA\Abstracts\AbstractProductFilter
    {
        /**
         * Check if the filter matches the given setting.
         *
         * @since 2.0.0
         *
         * @param array $setting Array of allowed country codes or IPs.
         *
         * @return bool True if matches, disabled, or setting is empty.
         */
        public function check($setting): bool
        {
        }
        /**
         * Load visitor's country code and IP address.
         *
         * @since 2.0.0
         *
         * @param bool $force Force reload even if already loaded.
         *
         * @return void
         */
        protected function load_properties($force = false): void
        {
        }
    }
    /**
     * Class PFTagIn
     *
     * Filter to check if a product has specific tags.
     *
     * @since 2.0.0
     */
    class PFTagIn extends \TIV_WOOSA\Abstracts\AbstractProductFilter
    {
        /**
         * Check if the filter matches the given setting.
         *
         * @since 2.0.0
         *
         * @param array $setting Array of allowed tag slugs.
         *
         * @return bool True if matches, disabled, or setting is empty.
         */
        public function check($setting): bool
        {
        }
        /**
         * Load product tag slugs.
         *
         * @since 2.0.0
         *
         * @param bool $force Force reload even if already loaded.
         *
         * @return void
         */
        protected function load_properties($force = false): void
        {
        }
    }
}
namespace TIV_WOOSA\Sale {
    /**
     * Class SaleAggregator
     *
     * @since 1.0.0
     */
    class SaleAggregator extends \TIV_WOOSA\Abstracts\Hookable
    {
        protected const OPTION_KEY = 'tiv_woosa_sale_aggregator';
        protected static $active_modules = array();
        public static function get_active_modules(): array
        {
        }
        public static function add_active_module(string $module_name): void
        {
        }
        /**
         * Implement setup_hooks().
         *
         * @since 1.0.0
         * @inheritDoc
         * @noinspection ReturnTypeCanBeDeclaredInspection
         */
        public function setup_hooks()
        {
        }
        /**
         * Method action__tivwp_meta_any_updates.
         *
         * @since 1.0.0
         *
         * @param \TIV_WOOSA\Dependencies\TIVWP\Abstracts\MetaSetInterface $meta_set MetaSet. (Unused)
         *
         * @return void
         * @noinspection PhpUnusedParameterInspection
         */
        public function action__tivwp_meta_any_updates(\TIV_WOOSA\Dependencies\TIVWP\Abstracts\MetaSetInterface $meta_set): void
        {
        }
        /**
         * Load aggregated sale settings from Options.
         *
         * @since 1.0.0
         *
         * @return array
         */
        public static function load_sale_settings(): array
        {
        }
        /**
         * Method generate.
         *
         * @since 1.0.0
         *
         * @return void
         */
        public static function generate(): void
        {
        }
    }
    /**
     * Class SaleController
     *
     * @since 1.0.0
     */
    class SaleController extends \TIV_WOOSA\Abstracts\Hookable
    {
        /**
         * Implement setup_hooks().
         *
         * @since 1.0.0
         * @inheritDoc
         * @noinspection ReturnTypeCanBeDeclaredInspection
         */
        public function setup_hooks()
        {
        }
    }
    /**
     * Class SaleManager
     *
     * @since 1.0.0
     */
    class SaleManager extends \TIV_WOOSA\Abstracts\Hookable
    {
        /**
         * Var active_currency.
         *
         * @since 1.0.0
         *
         * @var string
         */
        protected $active_currency;
        /**
         * Implement setup_hooks().
         *
         * @inheritDoc
         * @since        1.0.0
         * @noinspection ReturnTypeCanBeDeclaredInspection
         */
        public function setup_hooks()
        {
        }
        /**
         * Method filter__woocommerce_product_is_on_sale.
         *
         * @since 1.0.0
         *
         * @param bool        $on_sale
         * @param \WC_Product $product
         *
         * @return bool
         */
        public function filter__woocommerce_product_is_on_sale($on_sale, $product): bool
        {
        }
        /**
         * Returns whether the product is on sale. UNFILTERED.
         *
         * @since        1.0.0
         *
         * @param \WC_Product $product Product object.
         * @param string      $context What the value is for. Valid values are view and edit.
         *
         * @return bool
         */
        protected function is_product_on_sale(\WC_Product $product, string $context = 'view'): bool
        {
        }
        /**
         * Filter `$product->get_price()`.
         *
         * @param string|int|float $value       The price.
         * @param \WC_Product      $product     The product object.
         * @param bool             $include_tax Return price with tax?
         *
         * @return string
         *
         * @internal     filter.
         * @noinspection PhpMissingParamTypeInspection
         */
        public function filter__woocommerce_product_get_price($value, $product, $include_tax = false)
        {
        }
        /**
         * Filter `$product->get_sale_price()`.
         *
         * @param string|int|float $value       The price.
         * @param \WC_Product      $product     The product object.
         * @param bool             $include_tax Return price with tax?
         *
         * @return string
         *
         * @internal     filter.
         * @noinspection PhpMissingParamTypeInspection
         */
        public function filter__woocommerce_product_get_sale_price($value, $product, $include_tax = false)
        {
        }
        /**
         * Calculate sale price.
         *
         * @param string|int|float $value       The price.
         * @param \WC_Product      $product     The product object.
         * @param bool             $include_tax Return price with tax?
         *
         * @return string
         *
         * @internal     filter.
         * @noinspection PhpMissingParamTypeInspection
         * @noinspection PhpUnusedParameterInspection
         */
        protected function calculate_sale_price($value, $product, $include_tax = false)
        {
        }
        /**
         * Calculate variation sale prices.
         *
         * @since        1.0.0
         *
         * @param string[][]  $transient_cached_prices_array The `$price_type => $values` array.
         * @param \WC_Product $product                       The Product object.
         * @param bool        $for_display                   If true, prices will be adapted for display based on the `woocommerce_tax_display_shop` setting (including or excluding taxes).
         *
         * @return string[][]
         *
         * @todo         Filter by attributes
         * @internal     filter.
         * @noinspection PhpUnusedParameterInspection
         */
        public function filter__woocommerce_variation_prices($transient_cached_prices_array, $product = null, $for_display = false): array
        {
        }
    }
}
namespace TIV_WOOSA {
    /**
     * Class Scripting
     *
     * @since 1.0.0
     */
    class Scripting extends \TIV_WOOSA\Dependencies\TIVWP\Scripting
    {
        /**
         * Init.
         *
         * @since 1.0.0
         * @return void
         */
        public static function init(): void
        {
        }
    }
}
namespace TIV_WOOSA\Settings {
    /**
     * Class SettingsController
     *
     * @since 1.0.0
     */
    class SettingsController extends \TIV_WOOSA\Abstracts\Hookable
    {
        /**
         * Implement setup_hooks().
         *
         * @since 1.0.0
         *
         * @inheritDoc
         * @noinspection ReturnTypeCanBeDeclaredInspection
         */
        public function setup_hooks()
        {
        }
        /**
         * Returns the settings page url.
         *
         * @since 1.0.0
         *
         * @return string
         */
        public static function page_url(): string
        {
        }
    }
}
namespace {
    \define('TIV_WOOSA_VERSION', '2.1.2');
}