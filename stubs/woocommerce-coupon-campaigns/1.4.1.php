<?php
/**
 * Generated stub declarations for woocommerce-coupon-campaigns 1.4.1.
 * @see https://github.com/woocommerce/php-stubs
 */

/**
 * Apply the membership changes the merchant reviewed.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Apply_Memberships_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
{
    /**
     * Get the registered ability name.
     *
     * @since 1.4.0
     * @return string
     */
    public static function get_name(): string
    {
    }
    /**
     * Require the versions returned by the read-only preview.
     *
     * @since 1.4.0
     * @return array<string,mixed>
     */
    public static function get_registration_args(): array
    {
    }
}
/**
 * Retain core rendering while keeping the row ID expected by wp-lists.js.
 *
 * @version 1.4.0
 */
class WC_Coupon_Campaign_Checklist extends \Walker_Category_Checklist
{
    /**
     * Render one campaign with a stable row ID and core's unique checkbox ID.
     *
     * @param string               $output            Output HTML, passed by reference.
     * @param WP_Term              $data_object       Campaign term.
     * @param int                  $depth             Nesting depth.
     * @param array<string, mixed> $args              Walker arguments.
     * @param int                  $current_object_id Current object ID.
     * @return void
     */
    public function start_el(&$output, $data_object, $depth = 0, $args = array(), $current_object_id = 0)
    {
    }
}
/**
 * Compare selected campaigns while counting shared orders once in combined totals.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Comparison_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
{
    /**
     * Get the registered ability name.
     *
     * @return string
     */
    public static function get_name(): string
    {
    }
    /**
     * Define the read-only campaign comparison tool.
     *
     * @return array<string, mixed>
     */
    public static function get_registration_args(): array
    {
    }
    /**
     * Compare the selected campaigns over the same cohort.
     *
     * @param array{campaign_ids: list<int>, start_date: string, end_date: string, page?: int, per_page?: int} $input Validated ability input.
     * @return array<string, mixed>|WP_Error
     */
    public static function execute($input)
    {
    }
}
/**
 * Create only the term reviewed by the current manager.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Create_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
{
    /**
     * Get the registered ability name.
     *
     * @since 1.4.0
     * @return string
     */
    public static function get_name(): string
    {
    }
    /**
     * Require approval of the preview and delegate creation to the campaign endpoint.
     *
     * @since 1.4.0
     * @return array<string,mixed>
     */
    public static function get_registration_args(): array
    {
    }
}
/**
 * The coupon campaign filter class.
 *
 * @class   WC_Coupon_Campaign_Filter
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Filter
{
    /**
     * Campaign selected by the current Analytics REST callback.
     *
     * @var int|null
     */
    private $rest_campaign_id;
    /**
     * Hooks the necessary methods into their actions.
     */
    public function load(): void
    {
    }
    /**
     * Add the campaign parameter to the native coupon reports.
     *
     * @param array<string, mixed> $endpoints Registered REST endpoints.
     * @return array<string, mixed>
     */
    public function register_analytics_campaign_parameter($endpoints)
    {
    }
    /**
     * Validate the campaign before the authorized report reads it.
     *
     * @param WP_REST_Request $request  Analytics request.
     * @param callable        $callback Native report callback.
     * @return mixed
     */
    private function dispatch_campaign_report($request, $callback)
    {
    }
    /**
     * Refresh Analytics after coupon campaign assignments change.
     *
     * @since 1.2.40
     * @param int    $object_id Object whose terms changed.
     * @param mixed  $tt_ids Changed term taxonomy ID or IDs.
     * @param string $taxonomy Changed taxonomy.
     * @return void
     */
    public function invalidate_campaign_report_cache($object_id, $tt_ids, $taxonomy)
    {
    }
    /**
     * Load coupon campaign query filters.
     */
    private function load_coupon_campaign_query_filters(): void
    {
    }
    /**
     * Add the coupon campaign param to the query args.
     *
     * @param array<string, mixed> $args The Query parameters.
     * @return array<string, mixed>
     */
    public function update_query_args(array $args)
    {
    }
    /**
     * Check if current page is a WooCommerce Admin report page.
     *
     * @return bool
     */
    public function is_wc_admin_page(): bool
    {
    }
    /**
     * Load coupon campaign settings data if on a WooCommerce Admin report page.
     */
    public function load_coupon_campaign_settings(): void
    {
    }
    /**
     * Add coupon campaign data to WooCommerce Admin JS settings.
     */
    public function add_coupon_campaign_settings(): void
    {
    }
    /**
     * Get current coupon campaign query string data.
     * If coupon campaign id is not set it returns 0.
     *
     * @return int
     */
    public function get_current_coupon_campaign_id()
    {
    }
    /**
     * Add JOIN coupon campaign information on WC admin queries.
     *
     * @param string[] $clauses The array of JOIN clauses.
     * @return string[]
     */
    public function add_join_subquery(array $clauses): array
    {
    }
    /**
     * Add WHERE coupon campaign filter on WC admin queries.
     *
     * @param string[] $clauses The array of WHERE clauses.
     * @return string[]
     */
    public function add_where_subquery(array $clauses): array
    {
    }
}
/**
 * Review proposed changes without writing coupon memberships.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Membership_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
{
    /**
     * Get the registered ability name.
     *
     * @since 1.4.0
     * @return string
     */
    public static function get_name(): string
    {
    }
    /**
     * Use the same preview versions and per-coupon checks as REST and the CLI.
     *
     * @since 1.4.0
     * @return array<string,mixed>
     */
    public static function get_registration_args(): array
    {
    }
}
/**
 * Edit memberships for an explicit list of coupons.
 *
 * @internal
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Membership_Command
{
    /**
     * Preview campaign membership changes as JSON, or apply a reviewed preview.
     *
     * ## OPTIONS
     *
     * --coupon-ids=<ids>
     * : Comma-separated coupon IDs, up to 100.
     *
     * --operation=<operation>
     * : Add, remove, or replace memberships. Use add, remove, or replace.
     *
     * --campaign-ids=<ids>
     * : Comma-separated campaign term IDs, up to 100. An empty list clears memberships with replace.
     *
     * [--apply=<preview-json>]
     * : Pass the JSON from a reviewed preview. Use the same operation and campaign IDs, and select all or a subset of its coupons.
     *
     * @since 1.3.0
     * @param list<string>              $args    Positional CLI arguments.
     * @param array<string,string|bool> $options CLI options.
     * @return void
     */
    public static function run($args, $options)
    {
    }
    /**
     * Check campaign assignment access before disclosing coupon membership.
     *
     * @since 1.4.0
     * @return bool
     */
    public static function can_assign()
    {
    }
    /**
     * Define the membership preview and its optional approval versions.
     *
     * @since 1.4.0
     * @return array<string,array<string,mixed>>
     */
    public static function get_input_properties()
    {
    }
    /**
     * Accept a bounded JSON preview or the exact versions returned by one.
     *
     * @since 1.4.0
     * @param mixed $input Membership operation and IDs.
     * @return array<string,mixed>|WP_Error
     */
    public static function review($input)
    {
    }
    /**
     * Compare and optionally edit authorized coupon memberships.
     *
     * @internal
     * @since 1.3.0
     * @param list<int>             $coupon_ids Coupon post IDs.
     * @param list<int>             $campaign_ids Campaign term IDs in ascending order.
     * @param string                $operation add, remove, or replace.
     * @param array<int,mixed>|null $expected Reviewed versions keyed by coupon ID, or null for a preview.
     * @param bool                  $explicit_clear Require an empty replacement to clear the last assignment.
     * @return array<string,mixed>|WP_Error
     */
    public static function change_memberships($coupon_ids, $campaign_ids, $operation, $expected = \null, $explicit_clear = \false)
    {
    }
    /**
     * Read a coupon's saved campaign IDs.
     *
     * @phpstan-impure Memberships can change between reads.
     * @param int $coupon_id Coupon post ID.
     * @return list<int>|null
     */
    private static function read_memberships($coupon_id)
    {
    }
    /**
     * Parse a bounded comma-separated set of IDs.
     *
     * @param mixed $value CLI option.
     * @return list<int>|null
     */
    private static function parse_ids($value)
    {
    }
    /**
     * Normalize IDs for set comparisons and reject invalid values.
     *
     * @param array<mixed> $values Input IDs.
     * @return list<int>|null
     */
    private static function normalize_ids($values)
    {
    }
}
/**
 * Compare saved order credit with current coupon membership.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Order_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
{
    /**
     * Get the registered ability name.
     *
     * @since 1.4.0
     * @return string
     */
    public static function get_name(): string
    {
    }
    /**
     * Define the read-only attribution tool.
     *
     * @since 1.4.0
     * @return array<string,mixed>
     */
    public static function get_registration_args(): array
    {
    }
    /**
     * Resolve current assignments by saved coupon ID. A reused code cannot identify a deleted coupon.
     *
     * @since 1.4.0
     * @param array{order_id:int} $input Selected order.
     * @return array<string,mixed>|WP_Error
     */
    public static function execute($input)
    {
    }
}
/**
 * Read performance and readiness for one coupon campaign.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Performance_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
{
    /**
     * Get the registered ability name.
     *
     * @return string
     */
    public static function get_name(): string
    {
    }
    /**
     * Define the read-only campaign performance tool.
     *
     * @return array<string, mixed>
     */
    public static function get_registration_args(): array
    {
    }
    /**
     * Define the report query's shared page arguments.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function get_pagination_properties(): array
    {
    }
    /**
     * Describe the shape shared by campaign report consumers.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function get_summary_properties()
    {
    }
    /**
     * Build a report from historical order attribution.
     *
     * @param array{campaign_id: int, start_date: string, end_date: string, page?: int, per_page?: int} $input Validated ability input.
     * @return array<string, mixed>|WP_Error
     */
    public static function execute($input)
    {
    }
}
/**
 * Review the proposed term before creation.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Preview_Ability implements \Automattic\WooCommerce\Abilities\AbilityDefinition
{
    /**
     * Get the registered ability name.
     *
     * @since 1.4.0
     * @return string
     */
    public static function get_name(): string
    {
    }
    /**
     * Define the read-only preview.
     *
     * @since 1.4.0
     * @return array<string,mixed>
     */
    public static function get_registration_args(): array
    {
    }
    /**
     * Check the same term identity on preview and approval.
     *
     * @since 1.4.0
     * @param array{name:string,slug?:string,parent?:int} $input Proposed campaign.
     * @return array<string,mixed>|WP_Error
     */
    public static function preview($input)
    {
    }
}
/**
 * Reconcile a bounded campaign report to its saved orders.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaign_Report_Command
{
    /**
     * Print campaign totals, contributing orders and attribution differences as JSON.
     *
     * ## OPTIONS
     *
     * <campaign-id>
     * : Coupon campaign term ID.
     *
     * --start-date=<date>
     * : First included day, YYYY-MM-DD in the store timezone.
     *
     * --end-date=<date>
     * : Last included day, YYYY-MM-DD in the store timezone.
     *
     * [--page=<page>]
     * : Order page. Follow next_page until it is zero.
     * ---
     * default: 1
     * ---
     *
     * [--per-page=<count>]
     * : Number of order candidates per page. Keep this value when following next_page.
     * ---
     * default: 100
     * ---
     *
     * ## EXAMPLES
     *
     *     wp wc coupon-campaigns report 12 --start-date=2026-03-01 --end-date=2026-03-07 --user=admin
     *
     * @param list<string>          $args    Positional CLI arguments.
     * @param array<string, string> $options CLI options.
     * @return void
     */
    public static function run($args, $options)
    {
    }
    /**
     * Build a report with source order IDs and membership differences.
     *
     * @param int    $campaign_id Campaign term ID.
     * @param string $start_date  First included day.
     * @param string $end_date    Last included day.
     * @param int    $page        Order page.
     * @param int    $per_page    Order candidates per page.
     * @return array<string, mixed>|WP_Error
     */
    public static function build_report($campaign_id, $start_date, $end_date, $page = 1, $per_page = \WC_Coupon_Campaign_Reporting::MAX_PER_PAGE)
    {
    }
}
/**
 * Build bounded, read-only campaign reports for either order datastore.
 *
 * @version 1.4.1
 * @phpstan-type ReportOrder array{order_id: int, campaign_ids: list<int>, currency: string, gross: float, refund: float, coupon_discount: float|null}
 * @phpstan-type CurrencyTotals array{currency: string, orders: int, gross_revenue: float, refunds: float, net_revenue: float, known_coupon_discount: float, orders_without_coupon_discount: int}
 */
class WC_Coupon_Campaign_Reporting
{
    public const MAX_DAYS = 31;
    public const MAX_PAGE = 1000;
    public const MAX_PER_PAGE = 100;
    /**
     * Resolve a selected coupon campaign.
     *
     * @param int $campaign_id Campaign term ID.
     * @return WP_Term|WP_Error
     */
    public static function get_campaign($campaign_id)
    {
    }
    /**
     * Get the order statuses that contribute to period reports.
     *
     * @since 1.4.0
     * @return array<int,string>
     */
    public static function get_order_statuses()
    {
    }
    /**
     * Read one page of sales by creation date, including fully refunded orders.
     *
     * @param string $start_date First day in the store timezone, YYYY-MM-DD.
     * @param string $end_date   Last day in the store timezone, YYYY-MM-DD.
     * @param int    $page       One-based order page.
     * @param int    $per_page   Maximum order candidates per page.
     * @return array{rows: list<ReportOrder>, page: int, next_page: int}|WP_Error
     */
    public static function read_orders($start_date, $end_date, $page = 1, $per_page = self::MAX_PER_PAGE)
    {
    }
    /**
     * Build a single order's contribution to campaign reporting.
     *
     * @since 1.4.0
     * @param WC_Order            $order Order to inspect.
     * @param list<int>           $campaign_ids Saved campaign references.
     * @param list<WC_Order_Item> $coupons Coupon lines.
     * @return ReportOrder
     */
    public static function order_row($order, $campaign_ids, $coupons)
    {
    }
    /**
     * Read present-day campaign memberships for the order's saved coupon IDs.
     *
     * @since 1.4.0
     * @param mixed $order Loaded WooCommerce order.
     * @return list<int>|null Null for the entire order when any coupon identity or terms cannot be verified.
     */
    public static function read_current_membership($order)
    {
    }
    /**
     * Compute one campaign's performance and readiness from the order cohort.
     *
     * @param int               $campaign_id Campaign term ID.
     * @param list<ReportOrder> $rows        Report order rows.
     * @return array{campaign_id: int, has_published_coupons: bool, currencies: list<CurrencyTotals>, orders_without_currency: int, unattributed_orders: int}
     */
    public static function summarize($campaign_id, $rows)
    {
    }
    /**
     * Total an already selected set of orders by its saved currencies.
     *
     * @param list<ReportOrder> $rows Report order rows, each included once.
     * @return array{currencies: list<CurrencyTotals>, orders_without_currency: int}
     */
    public static function sum_by_currency($rows)
    {
    }
    /**
     * Check whether the campaign has a published coupon attached.
     *
     * @param int $campaign_id Campaign term ID.
     * @return bool
     */
    private static function has_published_coupons($campaign_id)
    {
    }
    /**
     * Parse a real calendar date without accepting a normalized invalid day.
     *
     * @param string       $value    Date string.
     * @param DateTimeZone $timezone Store timezone.
     * @return DateTimeImmutable|false
     */
    private static function parse_day($value, $timezone)
    {
    }
}
/**
 * Register Coupon Campaigns privacy handlers.
 *
 * @class   WC_Coupon_Campaigns_Privacy
 * @version 1.4.0
 */
class WC_Coupon_Campaigns_Privacy extends \WC_Abstract_Privacy
{
    /**
     * Raw count from the most recent native order selection.
     *
     * @var int|null
     */
    private $queried_order_count = \null;
    /**
     * A failed legacy identity write during the current order page.
     *
     * @var WP_Error|null
     */
    private $legacy_note_error = \null;
    /**
     * Constructor
     */
    public function __construct()
    {
    }
    /**
     * Initial registration of privacy erasers and exporters.
     *
     * Due to the use of translation functions, this should run only after plugins loaded.
     *
     * @return void
     */
    public function register_erasers_exporters()
    {
    }
    /**
     * Returns a list of orders that have post meta in coupons by Coupon Campaigns.
     *
     * @param string $email_address Verified privacy email address.
     * @param int    $page Result offset.
     *
     * @return WC_Order[] Orders whose coupons have Coupon Campaigns data.
     */
    protected function get_orders_with_coupons($email_address, $page)
    {
    }
    /**
     * Returns a list of orders that have post meta in coupons by Coupon Campaigns.
     *
     * @param string $email_address Verified privacy email address.
     * @param int    $page Result offset.
     *
     * @return WP_Comment[] Coupon notes of the subject.
     */
    protected function get_coupon_notes($email_address, $page)
    {
    }
    /**
     * Query coupon notes without changing the exclusion on unrelated comment queries.
     *
     * @param array<string, mixed> $comment_query Native comment query arguments.
     * @param string               $identity      Prepared SQL identity condition.
     * @return WP_Comment[]
     */
    private function query_coupon_notes($comment_query, $identity)
    {
    }
    /**
     * Recover old guest identities while core walks the subject's paged order data.
     *
     * Order callbacks run before note callbacks. Only the generated order link on a
     * coupon actually used by this guest order can establish the missing identity.
     *
     * @param WC_Order $order         Selected order.
     * @param int[]    $coupon_ids    Coupons used by the order.
     * @param string   $email_address Verified privacy email address.
     * @return void
     */
    private function recover_legacy_guest_notes($order, $coupon_ids, $email_address)
    {
    }
    /**
     * Gets the message of the privacy to display.
     */
    public function get_privacy_message()
    {
    }
    /**
     * Finds and erases order data by email address.
     *
     * @since 3.4.0
     * @param string $email_address The user email address.
     * @param int    $page  Page.
     * @return array{items_removed: bool|int, items_retained: bool|int, messages: string[], done: bool}|WP_Error Erasure result or an identity recovery error.
     */
    public function order_data_eraser($email_address, $page)
    {
    }
    /**
     * Handle eraser of coupon data tied to Orders
     *
     * @param WC_Order $order Order whose coupon data is being erased.
     * @return array{bool, bool, string[]} Whether data was removed, whether data was retained, and messages.
     */
    protected function maybe_handle_order_coupons($order)
    {
    }
    /**
     * Export the subject's order-linked coupon tracking data.
     *
     * @param string $email_address Verified privacy email address.
     * @param int    $page          Order page.
     * @return array{data: array<int, array{group_id: string, group_label: string, item_id: string, data: array<int, array{name: string, value: string|false}>}>, done: bool}|WP_Error Export data or an identity recovery error.
     */
    public function order_data_exporter($email_address, $page = 1)
    {
    }
    /**
     * Handle exporting data for notes.
     *
     * @param string $email_address E-mail address to export.
     * @param int    $page          Pagination of data.
     *
     * @return array{data: array<int, array{group_id: string, group_label: string, item_id: string, data: array<int, array{name: string, value: int|string}>}>, done: bool}
     */
    public function coupon_note_data_exporter($email_address, $page = 1)
    {
    }
    /**
     * Finds and erases notes data by email address.
     *
     * @since 3.4.0
     * @param string $email_address The user email address.
     * @param int    $page  Page.
     * @return array{items_removed: bool, items_retained: bool, messages: string[], done: bool} An array of personal data in name value pairs
     */
    public function coupon_note_data_eraser($email_address, $page)
    {
    }
}
/**
 * Read campaigns and filter the WooCommerce coupon collection.
 *
 * @version 1.4.1
 */
class WC_Coupon_Campaigns_REST
{
    /**
     * Register campaign routes and the optional v3 coupon filter.
     *
     * @return void
     */
    public static function init()
    {
    }
    /**
     * Register campaign routes.
     *
     * @return void
     */
    public static function register_routes()
    {
    }
    /**
     * Create an unassigned campaign or update its name and hierarchy.
     *
     * @since 1.4.0
     * @param WP_REST_Request $request Campaign data.
     * @return WP_REST_Response|WP_Error
     */
    public static function save_campaign($request)
    {
    }
    /**
     * Match access to campaign management in wp-admin.
     *
     * @return bool
     */
    public static function check_permissions()
    {
    }
    /**
     * Read a page of campaigns, including campaigns that have no coupons yet.
     *
     * @param WP_REST_Request $request Request arguments.
     * @return WP_REST_Response|WP_Error
     */
    public static function get_campaigns($request)
    {
    }
    /**
     * Read a single campaign by its term ID.
     *
     * @param WP_REST_Request $request Request arguments.
     * @return WP_REST_Response|WP_Error
     */
    public static function get_campaign($request)
    {
    }
    /**
     * Format a campaign identity.
     *
     * @param mixed $term Result of a filterable term lookup.
     * @return array{id: int, name: string, slug: string, parent: int}|null
     */
    private static function prepare_campaign($term)
    {
    }
    /**
     * Document and validate the parameter on WooCommerce's existing v3 route.
     *
     * @param array<string, array<array-key, mixed>> $endpoints Registered REST endpoints.
     * @return array<string, array<array-key, mixed>>
     */
    public static function add_coupon_collection_parameter($endpoints)
    {
    }
    /**
     * Restrict the v3 coupon query to direct campaign membership.
     *
     * @param array<string, mixed> $args    WooCommerce coupon query arguments.
     * @param WP_REST_Request      $request WooCommerce coupon request.
     * @return array<string, mixed>
     */
    public static function filter_coupon_query($args, $request)
    {
    }
    /**
     * Prime relationships once the IDs-only query has selected this page of coupons.
     *
     * @since 1.3.0
     * @param int   $found_posts Number of matching coupons.
     * @param mixed $query       Query passed to the filter.
     * @return int
     */
    public static function prime_coupon_campaign_terms($found_posts, $query = \null)
    {
    }
}
/**
 * Coupon Campaigns class.
 *
 * @class   WC_Coupon_Campaigns
 * @version 1.4.1
 */
class WC_Coupon_Campaigns
{
    /**
     * Campaigns grouped by coupon ID.
     *
     * @var array<int, array<int, WP_Term>>
     */
    private $column_campaigns = array();
    /**
     * Term cache version when the coupon list was read.
     *
     * @var string
     */
    private $column_terms_version = '';
    /**
     * Plugin directory.
     *
     * @var string
     */
    private $dir;
    /**
     * Main plugin filename.
     *
     * @var string
     */
    private $file;
    /**
     * Coupon post type.
     *
     * @var string
     */
    private $post_type;
    /**
     * Campaign taxonomy.
     *
     * @var string
     */
    public $tax;
    /**
     * The constructor.
     *
     * @param string $file The main plugin filename.
     */
    public function __construct($file)
    {
    }
    /**
     * Add campaign membership to authenticated WooCommerce coupon reads.
     *
     * @since 1.3.0
     * @return void
     */
    public function register_coupon_rest_fields()
    {
    }
    /**
     * Queue the one-time cleanup for existing installs and retry interrupted runs.
     *
     * @return void
     */
    public function schedule_legacy_meta_cleanup()
    {
    }
    /**
     * Collapse legacy padding one row at a time, so only one oversized value is in memory.
     *
     * Versions before 1.1.4 wrote usage data into a string at the order ID's offset, padding
     * it with spaces. Later uses cast that string into element 0 of the serialized usage map.
     *
     * @param int $last_meta_id Last row handled by the previous batch.
     * @return void
     * @throws RuntimeException When a database operation fails.
     */
    public function trim_legacy_coupon_meta($last_meta_id = 0)
    {
    }
    /**
     * Collapse the space padding of a legacy usage string.
     *
     * @param string $legacy Legacy usage string.
     * @return string
     */
    private static function collapse_legacy_padding($legacy)
    {
    }
    /**
     * Remove legacy padding before saving a usage map.
     *
     * Checkout and privacy erasure can read the map before cleanup and save it afterwards.
     *
     * @since 1.2.43
     * @internal
     * @param array<array-key, mixed> $usage Coupon usage map.
     * @return array<array-key, mixed>
     */
    public static function normalize_legacy_usage_map($usage)
    {
    }
    /**
     * Hides View row action on coupon campaigns page.
     *
     * @param array<string, string> $actions Array of all action links.
     * @return array<string, string> Modified array of action links without view action.
     * @since 1.2.38
     */
    public function remove_view_action_campaign($actions)
    {
    }
    /**
     * Register the scripts used in WooCommerce admin.
     *
     * @return void
     */
    public function register_script()
    {
    }
    /**
     * Register coupon campaigns taxonomy.
     *
     * @return void
     */
    public function register_taxonomy()
    {
    }
    /**
     * Keep campaign rows addressable by WordPress's AJAX checklist replacement.
     *
     * @param array<string, mixed>|string $args Checklist arguments.
     * @return array<string, mixed>|string
     */
    public function campaign_checklist_args($args)
    {
    }
    /**
     * Edit the taxonomy term column headers.
     *
     * @param array<string, string> $columns The column header labels keyed by column ID.
     * @return array<string, string> The column header labels keyed by column ID.
     */
    public function edit_tax_columns($columns)
    {
    }
    /**
     * Edit the taxonomy term column data.
     *
     * @param string $value       Custom column output.
     * @param string $column_name Name of the column.
     * @param int    $term_id     Term ID.
     * @return string Custom column output.
     */
    public function edit_tax_column_data($value, $column_name, $term_id)
    {
    }
    /**
     * Use relationships primed by the list table for an unmodified campaign lookup.
     * A filter may treat a single coupon differently from a bulk priming query.
     *
     * @since 1.3.0
     * @param int $coupon_id Coupon ID.
     * @return array<int, mixed> Campaign terms, including values supplied by term lookup filters.
     */
    private function get_column_campaigns($coupon_id)
    {
    }
    /**
     * Register 'Campaigns' column heading for coupons list table.
     *
     * @param  array<string, string> $columns existing columns.
     * @return array<string, string> Updated columns.
     */
    public function register_custom_column_headings($columns)
    {
    }
    /**
     * Register 'Campaigns' column for coupons list table.
     *
     * @param  string $column_name Name of column.
     * @param  int    $id          ID of column.
     * @return void
     */
    public function register_custom_columns($column_name, $id)
    {
    }
    /**
     * Add option to filter coupons by campaign.
     *
     * @return void
     */
    public function campaign_filter_option()
    {
    }
    /**
     * Filter coupons by campaign.
     *
     * @param  array<string, mixed> $request Current request.
     * @return array<string, mixed>          Modified request.
     */
    public function campaign_filter_action($request)
    {
    }
    /**
     * Register meta boxes for coupon edit screen.
     *
     * @return void
     */
    public function register_meta_boxes()
    {
    }
    /**
     * Add menu items.
     *
     * @return void
     */
    public function admin_menu_items()
    {
    }
    /**
     * Get the parent menu slug. WooCommerce only registers the Marketing menu while its marketing feature is enabled.
     *
     * @since 1.2.38
     *
     * @return string
     */
    private function get_menu_parent()
    {
    }
    /**
     * Highlight the correct menu item when handling campaigns.
     *
     * @return void
     */
    public function admin_menu_highlight()
    {
    }
    /**
     * Display coupon usage notes on coupon edit screen.
     *
     * @param  WP_Post $post Coupon post object.
     * @return void
     */
    public function display_usage_notes($post)
    {
    }
    /**
     * Save coupon usage data.
     *
     * @param  int $order_id ID of order.
     * @return void
     */
    public function save_usage_data($order_id)
    {
    }
    /**
     * Get coupons from order.
     *
     * @param  WC_Order $order Order object.
     * @return WC_Order_Item_Coupon[] Array of coupons applied to order.
     */
    public function get_order_coupons($order)
    {
    }
    /**
     * Assign order to appropriate campaigns.
     *
     * @param  WC_Coupon $coupon   Coupon post object.
     * @param  int       $order_id Order ID.
     * @return void
     */
    private function save_order_data($coupon, $order_id)
    {
    }
    /**
     * Save coupon usage data to coupon post.
     *
     * @param  WC_Coupon     $coupon        Coupon post object.
     * @param  int           $order_id      ID of order.
     * @param  float         $order_total   Total value of order.
     * @param  string        $discount      Total discount provided by coupon.
     * @param  WP_User|false $user          Customer's user object.
     * @param  string        $time          Time & date of order.
     * @param  string        $billing_email Normalized order billing email.
     * @return void
     */
    private function save_coupon_data($coupon, $order_id, $order_total, $discount, $user, $time, $billing_email)
    {
    }
    /**
     * Preserve the traditional read/write path when another callback can observe a conditional write.
     *
     * @return bool Whether usage values can be read together.
     */
    private function can_use_coupon_meta_snapshot()
    {
    }
    /**
     * Add one order's value to a coupon's saved usage data.
     *
     * @param string $key       Usage meta key.
     * @param mixed  $previous  Saved usage value.
     * @param mixed  $value     Value for this order.
     * @param int    $order_id  Order being recorded.
     * @return array<array-key, mixed>|string Updated usage data or formatted total.
     */
    private function calculate_coupon_usage_value($key, $previous, $value, $order_id)
    {
    }
    /**
     * Add note to post containing usage data.
     *
     * @param  WC_Coupon     $coupon        Coupon post object.
     * @param  string        $discount      Total discount provided by coupon.
     * @param  int           $order_id      ID of order.
     * @param  float         $order_total   Total value of order.
     * @param  WP_User|false $user          Customer's user object.
     * @param  string        $time          Time & date of order.
     * @param  string        $billing_email Normalized order billing email.
     * @return void
     */
    private function save_coupon_note($coupon, $discount, $order_id, $order_total, $user, $time, $billing_email)
    {
    }
    /**
     * Exclude coupon comments from queries and RSS, similarly to how WooCommerce does it for order notes.
     *
     * @param  string[] $clauses A compacted array of comment query clauses.
     * @return string[]
     */
    public function exclude_coupon_comments($clauses)
    {
    }
    /**
     * Display coupone notes on coupon edit screen.
     *
     * @return void
     */
    private function display_coupon_notes()
    {
    }
    /**
     * Display copoun campaigns on order edit screen.
     *
     * @param  WC_Order $order Order post object.
     * @return void
     */
    public function display_order_campaigns($order)
    {
    }
    /**
     * Coupon info form for use on front-end.
     *
     * @return string HTML of form
     */
    public function coupon_info()
    {
    }
    /**
     * Load plugin localisation files.
     *
     * @return void
     */
    public function load_localisation()
    {
    }
    /**
     * Load plugin text domain.
     *
     * @return void
     */
    public function load_plugin_textdomain()
    {
    }
    /**
     * Hide coupon note.
     *
     * @since 1.0.3
     *
     * @param WP_Comment_Query $comments_query The comments query object.
     * @return WP_Comment_Query
     */
    public function hide_coupon_note_comments($comments_query)
    {
    }
}
/**
 * WC_Report_Coupon_Campaign
 *
 * @package     WooCommerce/Admin/Reports
 * @version     2.1.0
 */
/**
 * Display the legacy coupon campaign report.
 *
 * @class   WC_Report_Campaigns
 * @version 1.4.0
 */
class WC_Report_Campaigns extends \WC_Admin_Report
{
    /**
     * Chart series colours.
     *
     * @var array<string, string>
     */
    public $chart_colours = array();
    /**
     * Coupon codes selected for the report.
     *
     * @var string[]
     */
    public $coupon_codes = array();
    /**
     * Campaign taxonomy.
     *
     * @var string
     */
    private $taxonomy;
    /**
     * Selected campaign ID.
     *
     * @var string
     */
    private $selected_campaign;
    /**
     * Order counts prepared for the chart.
     *
     * @var array|null
     */
    private $order_counts;
    /**
     * Discount amounts prepared for the chart.
     *
     * @var array|null
     */
    private $order_discount_amounts;
    /**
     * Revenue prepared for the chart.
     *
     * @var array|null
     */
    private $order_revenue;
    /**
     * Order count total for the legend.
     *
     * @var int|float|null
     */
    private $legend_order_counts;
    /**
     * Discount total for the legend.
     *
     * @var int|float|null
     */
    private $legend_order_discount_amounts;
    /**
     * Revenue total for the legend.
     *
     * @var int|float|null
     */
    private $legend_order_revenue;
    /**
     * Constructor.
     */
    public function __construct()
    {
    }
    /**
     * Get the legend for the main chart sidebar.
     *
     * @return array<int, array{title: string, color: string, highlight_series: int}>
     */
    public function get_chart_legend()
    {
    }
    /**
     * Calculate the coupon statistics we'll need for the legend.
     *
     * @return void
     */
    public function get_legend_stats()
    {
    }
    /**
     * Get the coupon query.
     *
     * @return WP_Query
     */
    public function get_coupon_query()
    {
    }
    /**
     * Output the report.
     *
     * @return void
     */
    public function output_report()
    {
    }
    /**
     * [get_chart_widgets description].
     *
     * @return array<int, array{title: string, callback: callable}>
     */
    public function get_chart_widgets()
    {
    }
    /**
     * Product selection.
     *
     * @return void
     */
    public function coupons_widget()
    {
    }
    /**
     * Get the campaigns.
     *
     * @return string
     */
    public function get_campaigns()
    {
    }
    /**
     * Output an export link.
     *
     * @return void
     */
    public function get_export_button()
    {
    }
    /**
     * Round our totals correctly.
     *
     * @param  string|array{0: int|string, 1: int|float} $amount The amount to be rounded, or a chart data point pair.
     * @return string|array{0: int|string, 1: string}
     */
    private function round_chart_totals($amount)
    {
    }
    /**
     * Get the main chart.
     *
     * @return void
     */
    public function get_main_chart()
    {
    }
    /**
     * Figure out exactly which orders have coupons attached to them.
     *
     * @return array Order IDs the coupons have been applied to.
     */
    public function get_orders_with_coupons()
    {
    }
    /**
     * Select the campaign's coupon items, using the coupon identity saved when the order was placed.
     *
     * @param array $coupon_orders Orders belonging to this campaign.
     * @return int[] Matching coupon item IDs.
     */
    private function get_campaign_coupon_item_ids($coupon_orders)
    {
    }
    /**
     * Query the DB and figure out the data that will go in the chart.
     *
     * @return void
     */
    public function prepare_all_chart_data()
    {
    }
}
/**
 * Load the extension when its WooCommerce requirements are met.
 *
 * @return void
 */
function wc_coupon_campaigns_tracking()
{
}
\define('WC_COUPON_CAMPAIGNS_VERSION', '1.4.1');
