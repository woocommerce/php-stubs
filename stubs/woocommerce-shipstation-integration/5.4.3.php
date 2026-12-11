<?php
/**
 * Generated stub declarations for woocommerce-shipstation-integration 5.4.3.
 * @see https://github.com/woocommerce/php-stubs
 */

namespace {
    // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Legacy public class name retained for backward compatibility.
    /**
     * WC_Shipstation_API_Request Class
     */
    abstract class WC_Shipstation_API_Request
    {
        // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
        /**
         * Stores logger class.
         *
         * @var WC_Logger
         */
        private $log = \null;
        /**
         * Log something.
         *
         * Isolated because a log write is a handoff: woocommerce_logging_class lets
         * any plugin replace the logger, and the dispatcher writes here before the
         * export opens its own boundary. A handler that printed put its output in
         * front of the XML declaration - a 200 no parser accepts, which is the
         * SHIPSTN-171 shape.
         *
         * @param string $message Log message.
         */
        public function log($message)
        {
        }
        /**
         * Run the request
         */
        public function request()
        {
        }
        /**
         * Validate data.
         *
         * @param array $required_fields fields to look for.
         */
        protected function validate_input($required_fields)
        {
        }
        /**
         * Trigger and log an error.
         *
         * @param string $message Error message.
         * @param int    $status_code Error status code.
         */
        public function trigger_error($message, $status_code = 400)
        {
        }
    }
    // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Legacy public class name retained for backward compatibility.
    /**
     * WC_Shipstation_API_Export Class
     */
    class WC_Shipstation_API_Export extends \WC_Shipstation_API_Request
    {
        // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
        /**
         * Order IDs the shrunken-page warning names.
         *
         * @var int
         */
        private const MAX_SKIPPED_IDS_LOGGED = 20;
        /**
         * Constructor
         */
        public function __construct()
        {
        }
        /**
         * Preparing `IN` sql statement using `WPDB::prepare()`.
         *
         * @param array $values IN values.
         */
        private static function prepare_in($values)
        {
        }
        /**
         * Parse a ShipStation date string into a Unix timestamp.
         *
         * @see https://help.shipstation.com/hc/en-us/articles/360025856192 - Custom Store Development Guide:
         *      "The start date is UTC time. Format: MM/dd/yyyy HH:mm (24 hour notation)."
         *
         * @param string $date_string Date string from ShipStation (UTC).
         * @return int|false Unix timestamp, or false on failure.
         */
        private function parse_shipstation_date($date_string)
        {
        }
        /**
         * Do the request
         */
        public function request()
        {
        }
        /**
         * Warn once per page when it carries fewer orders than the query found.
         *
         * Mirrors the REST surface: a page that shrinks below the reported total is
         * the ticket's own symptom, and one line per page keeps a store that
         * legitimately excludes orders from writing an entry per order on every
         * poll (SHIPSTN-171).
         *
         * @since 5.3.5
         *
         * @param int   $filtered_out Orders the export_order filter declined.
         * @param int[] $unavailable  Order IDs that produced no exportable order.
         * @return void
         */
        private function warn_page_shrank(int $filtered_out, array $unavailable): void
        {
        }
        /**
         * Surface a failed order query through the request() boundary, which
         * answers the endpoint's own 500 and logs the cause. Without this the
         * WP_Error a third-party woocommerce_order_query callback can return was
         * read as an empty result and served as a 200.
         *
         * @since 5.3.7
         *
         * @param mixed $result What wc_get_orders() returned.
         * @return void
         *
         * @throws \RuntimeException When the query returned an error instead of a result.
         */
        private function fail_on_query_error($result): void
        {
        }
        /**
         * Load the page's orders in batches before the export loop reads them.
         *
         * One wc_get_orders() call makes WooCommerce cache the page's orders,
         * items, item meta, products and refund totals on both storages, so the
         * plugin primes only the notes itself. Before, each order cost more than
         * ten queries.
         *
         * The loaded orders are not kept: the loop still calls wc_get_order(), now
         * from cache, so the woocommerce_shipstation_export_get_order filter still
         * sees an order saved through WooCommerce earlier in the loop. A note
         * that a callback adds during the loop is exported on the next poll.
         *
         * If the batch load throws (a corrupted refund row, SHIPSTN-164), it is
         * logged and the loop reads each order on its own. Call this after
         * Order_Util::prime_refunds_for_batch().
         *
         * @since 5.4.3
         *
         * @see \WooCommerce\Shipping\ShipStation\API\REST\Orders_Controller::get_orders_by_ids()
         *
         * @param int[] $order_ids Order IDs on the page.
         * @return void
         */
        private function prime_export_batch(array $order_ids): void
        {
        }
        /**
         * Build the export page. Runs inside the request() failure boundary.
         *
         * @since 5.3.5
         *
         * @param DOMDocument $xml               Response document.
         * @param int         $page              Requested page number.
         * @param int         $start_timestamp   Window start (Unix timestamp, UTC).
         * @param int         $end_timestamp     Window end (Unix timestamp, UTC).
         * @param mixed       $store_weight_unit Store weight unit option value.
         *
         * @return array{0: string, 1: int} The XML response body and the exported-order count.
         *
         * @throws \RuntimeException When the page cannot be serialized to XML.
         */
        private function process_export(\DOMDocument $xml, int $page, int $start_timestamp, int $end_timestamp, $store_weight_unit): array
        {
        }
        /**
         * Append XML as cdata.
         *
         * @param DOMElement $append_to XML DOMElement to append to.
         * @param string     $name      Element name.
         * @param mixed      $value     Element value.
         * @param boolean    $cdata     Using cData or not.
         */
        private function xml_append($append_to, $name, $value, $cdata = \true)
        {
        }
        /**
         * Remove the characters XML 1.0 does not allow from a value.
         *
         * Shopper text is stored as typed, and html_entity_decode() turns an
         * entity such as &#12; into the raw character. saveXML() writes either as
         * is, so one such character makes the whole export page unparseable.
         *
         * Vertical tab and form feed become a space, as they separate words in
         * practice ("1 Main\fSt" exports as "1 Main St"); the rest are removed.
         *
         * The /u pattern returns null on invalid UTF-8, so such a value is
         * repaired with wp_scrub_utf8() (U+FFFD for each invalid sequence) and
         * stripped again. wp_check_invalid_utf8() is not used: it skips the repair
         * when the site charset is not UTF-8, while the export document always is.
         *
         * @since 5.4.3
         *
         * @param string $value Element value.
         * @return string
         */
        private function strip_invalid_xml_chars(string $value): string
        {
        }
        /**
         * Convert weight unit abbreviation to Shipstation enum (Pounds, Ounces, Grams).
         *
         * @param string $unit_abbreviation Weight unit abbreviation.
         */
        private function get_shipstation_weight_units($unit_abbreviation)
        {
        }
    }
    // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Legacy public class name retained for backward compatibility.
    /**
     * WC_Shipstation_API_Shipnotify Class
     */
    class WC_Shipstation_API_Shipnotify extends \WC_Shipstation_API_Request
    {
        // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
        /**
         * Why the last get_parsed_xml() call returned false, for the refusal log.
         *
         * @var string
         */
        private $parse_error = '';
        /**
         * Constructor.
         */
        public function __construct()
        {
        }
        /**
         * Get the order ID from the order number.
         *
         * @param string $order_number Order number.
         * @return integer
         */
        private function get_order_id($order_number)
        {
        }
        /**
         * Get Parsed XML response.
         *
         * @param  string $xml XML.
         * @return SimpleXMLElement|false
         */
        private function get_parsed_xml($xml)
        {
        }
        /**
         * Get the raw request body.
         *
         * The body is read here, in one place, like WP_REST_Server::get_raw_data().
         * php://input is always empty under the CLI, so the unit tests override this
         * method to send a ShipNotice body.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.4.3
         *
         * @return string|false The body, or false when it cannot be read.
         */
        protected function get_raw_data()
        {
        }
        /**
         * Handling the request.
         *
         * @since 1.0.0
         * @version 4.1.18
         */
        public function request()
        {
        }
    }
}
namespace WooCommerce\Shipping\ShipStation\API\REST {
    /**
     * API_Controller class.
     */
    class API_Controller
    {
        /**
         * Stable error code returned when ShipStation Basic Auth fails. Surfaced so
         * the WPCOM proxy and direct callers see one consistent failure shape.
         */
        const REST_INVALID_CREDENTIALS = 'rest_shipstation_invalid_credentials';
        /**
         * Returned on the relay when a valid key's read/write permission does not
         * cover the request method.
         *
         * @since 5.4.3
         */
        const REST_KEY_PERMISSION_DENIED = 'rest_shipstation_key_permission_denied';
        /**
         * Minimum seconds between persisted writes of the last-success latch
         * ({@see Connection_Log::LAST_SUCCESS_OPTION}). The latch only answers "did a
         * real sync land recently?" for the global broken-connection banner, which
         * itself arms only after the 24h inactivity window — second-level precision is
         * needless. Throttling the write keeps the hot REST auth path from issuing a
         * `wp_options` UPDATE on every request of a paginated sync. Mirrors
         * {@see Connection_Log::THROTTLE_SECONDS}.
         */
        const LAST_SUCCESS_THROTTLE_SECONDS = 300;
        /**
         * Per-request memoisation of looked-up woocommerce_api_keys rows, keyed by
         * the `wc_api_hash()` digest of the inbound consumer_key. Repeated
         * permission_callback invocations during a single dispatch reuse the row
         * fetched on the first call.
         *
         * @var array<string, \stdClass|null>
         */
        private static array $api_key_row_cache = array();
        /**
         * Id of the WooCommerce API key that authenticated the current request, or
         * 0 when WooCommerce authenticated none. Set by capture_request_key() and
         * cleared by reset_request_key() at the start of every dispatch.
         *
         * @since 5.4.1
         *
         * @var int
         */
        private static int $request_key_id = 0;
        /**
         * Memoised request_key_can_write() answer for the current dispatch.
         *
         * @since 5.4.1
         *
         * @var bool|null
         */
        private static ?bool $request_key_can_write = null;
        /**
         * Id of the relayed key request_key_can_write() resolved on a proxied request,
         * or 0. Cleared by reset_request_key().
         *
         * @since 5.4.1
         *
         * @var int
         */
        private static int $proxied_key_id = 0;
        /**
         * Per-dispatch memoisation of the `permissions` column, keyed by key_id.
         *
         * @since 5.4.1
         *
         * @var array<int, string>
         */
        private static array $key_permissions_cache = array();
        /**
         * Relay permission refusals already logged in the current dispatch, keyed by
         * "key_id:method". WordPress runs the permission callback again for the Allow
         * header, which would log the same refusal twice. Cleared by reset_request_key().
         *
         * @since 5.4.3
         *
         * @var array<string, bool>
         */
        private static array $logged_key_refusals = array();
        /**
         * Log something.
         *
         * @param string $message Log message.
         */
        public function log($message)
        {
        }
        /**
         * Write to the log without letting the logger reach the response.
         *
         * Every write on this controller runs in a permission callback, which is
         * ahead of the export boundary. woocommerce_logging_class lets any plugin
         * replace the logger, so a handler that printed here put its output in
         * front of the payload and a handler that threw killed the request outright
         * - both the SHIPSTN-171 shape, from the code meant to report it.
         *
         * @since 5.3.5
         *
         * @param string $level   'debug', 'warning' or 'error'.
         * @param string $message Log message.
         * @return void
         */
        protected static function log_contained(string $level, string $message): void
        {
        }
        /**
         * Permission gate shared by every /wc-shipstation/v1/* route.
         *
         * Behaviour depends on the WPCOM transport flag AND whether the request
         * actually arrived through the WPCOM proxy, signalled by the presence of the
         * `X-ShipStation-Authorization` relay header:
         *
         *  - Flag ON + proxied (relay header present): the request must carry the
         *    ShipStation-issued Basic Auth credential, and the key's read/write
         *    permission must cover the request method. On match, the current user is
         *    set to that key's owner so the downstream wc_rest_check_manager_permissions
         *    check sees an authenticated identity: WC_REST_Authentication never reads
         *    the relay header, so it authenticates no one on these requests. The
         *    `wc_shipstation_user_can_manage_wc` filter is then applied as the
         *    second layer.
         *  - Flag ON + direct (no relay header): the strict step is skipped. WC core's
         *    `WC_REST_Authentication` remains the auth authority, which preserves the
         *    query-string consumer_key/secret fallback that misconfigured hosts
         *    (CGI/FastCGI, header-stripping WAFs) depend on. Scoping the strict gate to
         *    proxied requests is what keeps that fallback working once the flag is on
         *    (SHIPSTN-132).
         *  - Flag OFF: the strict step is skipped. The public
         *    `wc_shipstation_user_can_manage_wc` filter is the sole authority,
         *    preserving trunk semantics for sites that have not opted in.
         *
         * @since 5.0.5
         * @since 5.0.9 Strict gate scoped to proxied requests (relay header present).
         * @since 5.3.3 Success telemetry (connection rows, last_access, last-success)
         *              is written only after the capability layer allows the request.
         * @since 5.4.3 The strict gate enforces the key's read/write permission.
         *
         * @param \WP_REST_Request $request Current REST request.
         * @param string          $context wc_rest_check_manager_permissions context, e.g. 'attributes'.
         * @param string          $action  wc_rest_check_manager_permissions action, 'read' or 'create'.
         * @return bool|\WP_Error `true` when authorized; `false` when the capability
         *                       layer (`wc_rest_check_manager_permissions` and the
         *                       `wc_shipstation_user_can_manage_wc` filter) rejects.
         *                       `WP_Error(401, rest_shipstation_invalid_credentials)`
         *                       only on Basic Auth failure (credential missing or
         *                       wrong, or the key owner cannot be resolved).
         *                       `WP_Error(401, rest_shipstation_key_permission_denied)`
         *                       when the key's read/write permission does not cover
         *                       the method.
         */
        protected function check_namespace_permission(\WP_REST_Request $request, string $context, string $action)
        {
        }
        /**
         * Build the standard 401 response returned by every ShipStation REST
         * permission callback when the Basic Auth credential check fails.
         *
         * Centralised so the error code, message and status stay consistent
         * across controllers.
         *
         * @since 5.0.5
         *
         * @return \WP_Error
         */
        protected function invalid_credentials_error(): \WP_Error
        {
        }
        /**
         * The 401 for a relayed key whose read/write permission does not cover the
         * request method, or null when it does.
         *
         * Mirrors WC_REST_Authentication::check_permissions(): HEAD and GET need
         * read, POST, PUT, PATCH and DELETE need write, OPTIONS is always allowed,
         * and any other method is refused. The messages are WooCommerce's.
         *
         * @since 5.4.3
         *
         * @param \stdClass       $row     woocommerce_api_keys row that authenticated the request.
         * @param \WP_REST_Request $request Current REST request.
         * @return \WP_Error|null
         */
        private static function key_permission_error(\stdClass $row, \WP_REST_Request $request): ?\WP_Error
        {
        }
        /**
         * Validate the inbound Basic Auth credential and return the matching
         * woocommerce_api_keys row on success, or null on any failure. The strict
         * gate uses the returned row's user_id to authenticate the request without
         * a second DB lookup.
         *
         * The credential is read exclusively from the `X-ShipStation-Authorization`
         * relay header. Callers: the strict gate in check_namespace_permission() and
         * request_key_can_write(), both only for proxied requests (relay header
         * present, transport on). Direct (non-proxied) calls are authenticated
         * upstream by WC core's WC_REST_Authentication, not here.
         *
         * The lookup hashes the inbound consumer_key and queries the row by that
         * hash. We deliberately do not pin to `woocommerce_shipstation_api_key_id`:
         * stores that issued ShipStation keys before the auth modal landed (plugin
         * versions before 5.0.3) never wrote that option, and pinning would 401
         * their existing valid credentials. The relaxation matches WC core's own
         * `WC_REST_Authentication` model for `/wp-json/wc-*` URLs; the second-layer
         * `wc_rest_check_manager_permissions` capability check still gates access.
         *
         * @since 5.0.5
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return \stdClass|null woocommerce_api_keys row (key_id, user_id, consumer_key,
         *                       consumer_secret, truncated_key, permissions) on success;
         *                       null on rejection.
         */
        private function resolve_authenticated_api_key_row(\WP_REST_Request $request): ?\stdClass
        {
        }
        /**
         * Fetch the woocommerce_api_keys row whose consumer_key column matches the
         * given `wc_api_hash()` digest, memoised for the request lifetime so
         * repeated permission_callback invocations during a single dispatch do
         * not re-hit the database.
         *
         * @since 5.0.5
         *
         * @param string $hashed_consumer_key `wc_api_hash()` of the inbound key.
         * @return \stdClass|null DB row, or null when no row matches.
         */
        private function fetch_api_key_row_by_hash(string $hashed_consumer_key): ?\stdClass
        {
        }
        /**
         * Hook the capture of the API key WooCommerce authenticated, and its reset.
         *
         * @since 5.4.1
         *
         * @return void
         */
        public static function register_request_key_hooks(): void
        {
        }
        /**
         * Remember which API key WooCommerce authenticated for this request.
         *
         * WooCommerce keeps the authenticated key private. This filter is the only
         * public place that receives its id: WC_REST_Authentication applies it on
         * rest_pre_dispatch (priority 10) after the key passed WooCommerce's own
         * method check. Reading the id here, instead of parsing the credentials
         * again, guarantees we look at the same key WooCommerce accepted.
         *
         * @since 5.4.1
         *
         * @param bool $do_not_record Whether WooCommerce skips the last_access write. Returned unchanged.
         * @param int  $key_id        Id of the authenticated key.
         * @return bool
         */
        public static function capture_request_key($do_not_record, $key_id)
        {
        }
        /**
         * Forget the key of the previous dispatch.
         *
         * Runs on rest_pre_dispatch before WooCommerce reports the key of the new
         * dispatch, so internal rest_do_request() calls never reuse an earlier answer.
         *
         * @since 5.4.1
         *
         * @param mixed $result Response to short-circuit the dispatch with. Returned unchanged.
         * @return mixed
         */
        public static function reset_request_key($result)
        {
        }
        /**
         * Id of the API key the current dispatch was authenticated with, for logs
         * and per-key throttles: the key WooCommerce authenticated, or the relayed
         * key once request_key_can_write() resolved it. 0 when there is none.
         *
         * @since 5.4.1
         *
         * @return int
         */
        public static function current_request_key_id(): int
        {
        }
        /**
         * Whether the request may change settings.
         *
         * When the WPCOM transport is on, a proxied request uses the key relayed in
         * X-ShipStation-Authorization. Otherwise the request uses the key WooCommerce
         * authenticated. A request that names a WooCommerce credential (a ck_ key
         * or an OAuth header) but has no captured key cannot write. A request with no credential at all (cookie,
         * application password, or a route WooCommerce does not authenticate) may
         * write when the user can manage WooCommerce. A key whose permission cannot
         * be read cannot write.
         *
         * @since 5.4.1
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool
         */
        public function request_key_can_write(\WP_REST_Request $request): bool
        {
        }
        /**
         * Whether the request names a WooCommerce REST API credential, in any of the
         * places WC_REST_Authentication reads one from. Presence only: the value is
         * never used to pick a key.
         *
         * Every WooCommerce consumer key starts with "ck_". A Basic credential or
         * parameter that does not is something else, such as a WordPress application
         * password, and is left to the user's capability. An OAuth Authorization
         * header always counts.
         *
         * @since 5.4.1
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool
         */
        private function request_carries_wc_credential(\WP_REST_Request $request): bool
        {
        }
        /**
         * Whether a value looks like a WooCommerce consumer key ("ck_" prefix).
         *
         * @since 5.4.1
         *
         * @param mixed $value Value to check.
         * @return bool
         */
        private static function is_consumer_key($value): bool
        {
        }
        /**
         * Fetch the `permissions` column of a woocommerce_api_keys row by key_id,
         * memoised for the dispatch.
         *
         * @since 5.4.1
         *
         * @param int $key_id Key id.
         * @return string read, write or read_write; '' when no row matches.
         */
        private function fetch_api_key_permissions_by_id(int $key_id): string
        {
        }
        /**
         * Stamp last_access on the authenticated key row, once per request.
         *
         * Mirrors WC_REST_Authentication::update_last_access(); the per-request
         * guard keeps repeated permission_callback invocations during a single
         * dispatch from re-writing the row.
         *
         * @since 5.2.0
         *
         * @param int $key_id Authenticated woocommerce_api_keys row id.
         */
        private function update_api_key_last_access(int $key_id): void
        {
        }
        /**
         * Record 'direct' as an observed transport for the plugin key that
         * authenticated this direct (non-proxied) request.
         *
         * Telemetry for the key list's "Type" column and the connection log — it
         * never affects the auth decision (WC core authenticated the request
         * upstream). Scoped to our own keys: a credential that does not resolve to a
         * plugin key row ({@see Auth_Controller::is_plugin_key_row()}) is ignored.
         * The connection log throttles repeat writes,
         * so a steadily polling store adds no per-request overhead beyond one lookup.
         *
         * Success telemetry only (SHIPSTN-166): records nothing unless the capability
         * layer served the request and it authenticated as the key's owner. A skipped
         * plugin-key request leaves a debug breadcrumb for support.
         *
         * @since 5.2.0
         * @since 5.3.3 Records only for served requests authenticated as the key owner.
         *
         * @param \WP_REST_Request $request Current REST request.
         * @param bool            $served  Whether the capability layer allowed the request.
         *
         * @return void
         */
        private function record_direct_connection(\WP_REST_Request $request, bool $served): void
        {
        }
        /**
         * Record a rejected WordPress.com proxy attempt as a 'wpcom' connection.
         *
         * With the transport off, ShipStation may still be pointed at the proxy Store
         * URL and keep polling; the store rejects those requests (the strict gate never
         * sets a user while the toggle is off), but recording the attempt lets the
         * connection list surface the disabled, store-rejected route as live rather
         * than frozen. The credential is verified, so only a genuine ShipStation
         * attempt is recorded — a bare probe is ignored. Never sets a user; telemetry.
         *
         * The live proxy URL can't be resolved while the transport is off (the
         * connection facade is gated by the toggle), so the key's existing wpcom row
         * URL is reused rather than spawning a urless duplicate row.
         *
         * @param \WP_REST_Request $request Current REST request.
         *
         * @return void
         */
        private function record_rejected_proxy_connection(\WP_REST_Request $request): void
        {
        }
        /**
         * Stamp the UTC epoch of a real, post-feature successful plugin-key auth so
         * the global broken-connection banner can latch "was working" (SHIPSTN-142).
         *
         * Called from the two SUCCESS record sites only — the proxied gate and the
         * direct path, both already scoped to plugin keys — never from the rejected-
         * proxy path (a turned-away request is not a success). The option name is a
         * constant on Connection_Log (already loaded in REST context); the renderer
         * reads the same constant. Non-autoloaded — read only on the WC settings
         * admin render, never on a front-end page load.
         *
         * The write is throttled to a {@see LAST_SUCCESS_THROTTLE_SECONDS} window so the
         * latch costs nothing on the hot path: the `wp_options` UPDATE is skipped across
         * the many requests of a paginated sync (and across repeated permission_callback
         * invocations within a single dispatch, where the second read is served from the
         * option cache). A genuinely broken connection has no successful sync for >24h,
         * so the stored value is far outside the window when recovery lands — the latch
         * always advances on the first real success (and on the first-ever success,
         * where the stored value is 0).
         *
         * @since 5.2.0
         *
         * @return void
         */
        private function stamp_last_success(): void
        {
        }
        /**
         * The WordPress.com proxy Store URL for this site, or '' when it cannot be
         * resolved (no connection facade / not connected). Used as the source URL of
         * a proxied connection record.
         *
         * @since 5.2.0
         *
         * @return string
         */
        private function wpcom_proxy_url(): string
        {
        }
        /**
         * Emit a diagnostic breadcrumb for a recorded ShipStation connection so a
         * support engineer can see which key + URL + transport ShipStation is using
         * when a merchant reports a connection problem. Debug-gated.
         *
         * @since 5.2.0
         *
         * @param string          $transport     'wpcom' or 'direct'.
         * @param int             $key_id        Authenticated key row id.
         * @param string          $truncated_key Last-7 of the consumer key.
         * @param string          $url           Source URL ShipStation connected on.
         * @param \WP_REST_Request $request       Current REST request.
         *
         * @return void
         */
        private function log_connection(string $transport, int $key_id, string $truncated_key, string $url, \WP_REST_Request $request): void
        {
        }
        /**
         * Read the consumer key a direct request presented, from the standard
         * Authorization Basic header or the query-string `consumer_key` fallback
         * (the same two places WC core's WC_REST_Authentication looks). Only the
         * key is needed — to identify the row — not the secret; WC core already
         * validated the credential on this path.
         *
         * @since 5.2.0
         *
         * @param \WP_REST_Request $request Current REST request.
         *
         * @return string Plain consumer key, or '' when none is present.
         */
        private function read_direct_consumer_key(\WP_REST_Request $request): string
        {
        }
        /**
         * Decode an `Authorization: Basic …` header value into a consumer key / secret pair.
         *
         * @param string $authorization Raw header value.
         * @return array{0: string, 1: string} Key and secret, both '' on any failure.
         */
        private function parse_basic_auth_payload(string $authorization): array
        {
        }
    }
    /**
     * Checkout_Rates_Controller class.
     */
    class Checkout_Rates_Controller extends \WooCommerce\Shipping\ShipStation\API\REST\API_Controller
    {
        /**
         * Namespace for the REST API
         *
         * @var string
         */
        protected string $namespace = 'wc-shipstation/v1';
        /**
         * REST base for the controller.
         *
         * @var string
         */
        protected string $rest_base = 'checkout-rates';
        /**
         * Register the routes for the controller.
         *
         * @since 5.0.9
         */
        public function register_routes(): void
        {
        }
        /**
         * REST API permission callback for GET routes.
         *
         * Checkout_Rates_Controller has no GET routes; this exists so shared
         * Permission_Test_Trait tests can exercise the namespace gate.
         *
         * @since 5.0.9
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool|\WP_Error See API_Controller::check_namespace_permission().
         */
        public function check_get_permission(\WP_REST_Request $request)
        {
        }
        /**
         * REST API permission callback for POST /checkout-rates/* routes.
         *
         * @since 5.0.9
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool|\WP_Error See API_Controller::check_namespace_permission().
         */
        public function check_update_permission(\WP_REST_Request $request)
        {
        }
        /**
         * Configure Checkout Rates by storing the ShipStation-issued rates URL.
         *
         * Validates the URL, rejects SSRF targets, stores via
         * Checkout_Rates_Options::set_rates_url().
         *
         * @since 5.0.9
         *
         * @param \WP_REST_Request $request Request object.
         * @return \WP_REST_Response
         */
        public function configure(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Deactivate Checkout Rates by clearing the stored rates URL.
         *
         * Idempotent: always returns success even if no URL was stored.
         *
         * @since 5.0.9
         *
         * @param \WP_REST_Request $request Request object.
         * @return \WP_REST_Response
         */
        public function deactivate(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Validate a rates URL for safety.
         *
         * Rejects:
         *  - Invalid URLs
         *  - Non-HTTPS URLs
         *  - localhost / loopback / private IP ranges (SSRF prevention)
         *
         * @param string $url Raw URL to validate.
         * @return true|\WP_Error True when valid; WP_Error otherwise.
         */
        private function validate_rates_url(string $url)
        {
        }
        /**
         * Build a standard success response.
         *
         * @return \WP_REST_Response
         */
        private function build_success_response(): \WP_REST_Response
        {
        }
        /**
         * Build a standard error response.
         *
         * @param string $message Error code/message.
         * @param int    $status HTTP status code.
         * @return \WP_REST_Response
         */
        private function build_error_response(string $message, int $status): \WP_REST_Response
        {
        }
    }
    /**
     * Diagnostics_Controller class.
     */
    class Diagnostics_Controller extends \WooCommerce\Shipping\ShipStation\API\REST\API_Controller
    {
        /**
         * Transient key under which the diagnostics details payload is cached.
         *
         * Public so tests can reference the key instead of duplicating the literal.
         *
         * @since 5.1.0
         *
         * @var string
         */
        public const DETAILS_TRANSIENT_KEY = 'wc_shipstation_diagnostics_details';
        /**
         * Namespace for the REST API
         *
         * @var string
         */
        protected string $namespace = 'wc-shipstation/v1';
        /**
         * REST base for the controller.
         *
         * @var string
         */
        protected string $rest_base = 'diagnostics';
        /**
         * Register the routes for the controller.
         */
        public function register_routes(): void
        {
        }
        /**
         * REST API permission callback for GET /diagnostics/details.
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool|\WP_Error See API_Controller::check_namespace_permission().
         */
        public function check_get_permission(\WP_REST_Request $request)
        {
        }
        /**
         * REST API permission callback for POST /diagnostics/validate.
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool|\WP_Error See API_Controller::check_namespace_permission().
         */
        public function check_creatable_permission(\WP_REST_Request $request)
        {
        }
        /**
         * Retrieve the site information.
         *
         * Reads environment values directly from PHP/WP/WC constants and options to
         * avoid dispatching the expensive WooCommerce system_status REST request on
         * every call. The raw response is cached in a transient for 5 minutes and
         * invalidated when plugins are activated or deactivated.
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        public function get_details(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Build the human-readable memory limit string.
         *
         * Mirrors WooCommerce's system_status semantics: the effective limit is the
         * greater of WP_MEMORY_LIMIT and PHP's ini memory_limit, since WordPress
         * raises the runtime limit to WP_MEMORY_LIMIT but never lowers it below the
         * ini value. A non-positive result (e.g. ini memory_limit of -1) means
         * unlimited and is reported as an empty string, matching the prior behavior.
         *
         * @since 5.1.0
         *
         * @return string
         */
        private function get_memory_limit(): string
        {
        }
        /**
         * Build a comma-separated "Name Version" string for all active plugins.
         *
         * Reads plugin file headers from disk — no DB queries.
         * On multisite, network-active plugins are included.
         *
         * @since 5.1.0
         *
         * @return string
         */
        private function get_active_plugins_string(): string
        {
        }
        /**
         * Register cache-invalidation hooks.
         *
         * Called from REST_API_Loader::init() so hooks are active on admin requests
         * (plugin activation/deactivation) as well as REST requests.
         *
         * Note: plugin updates fire neither activated_plugin nor deactivated_plugin,
         * so updated version strings rely on the 5-minute transient TTL — this
         * staleness window is accepted.
         *
         * @since 5.1.0
         *
         * @return void
         */
        public static function register_hooks(): void
        {
        }
        /**
         * Delete the diagnostics transient cache.
         *
         * @since 5.1.0
         *
         * @return void
         */
        public static function clear_cache(): void
        {
        }
        /**
         * Validating the site.
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        public function validate_site(\WP_REST_Request $request): \WP_REST_Response
        {
        }
    }
    /**
     * Inventory_Controller class.
     */
    class Inventory_Controller extends \WooCommerce\Shipping\ShipStation\API\REST\API_Controller
    {
        /**
         * Namespace for the REST API
         *
         * @var string
         */
        protected string $namespace = 'wc-shipstation/v1';
        /**
         * REST base for the controller.
         *
         * @var string
         */
        protected string $rest_base = 'inventory';
        /**
         * Register the routes for the controller.
         */
        public function register_routes(): void
        {
        }
        /**
         * REST API permission callback for GET /inventory* routes.
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool|\WP_Error See API_Controller::check_namespace_permission().
         */
        public function check_get_permission(\WP_REST_Request $request)
        {
        }
        /**
         * REST API permission callback for POST /inventory/update.
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool|\WP_Error See API_Controller::check_namespace_permission().
         */
        public function check_update_permission(\WP_REST_Request $request)
        {
        }
        /**
         * Get product data for API response.
         *
         * @param \WC_Product $product Product object.
         *
         * @return array Product data.
         */
        private function get_product_data(\WC_Product $product): array
        {
        }
        /**
         * Get product data by product ID.
         *
         * @param int $product_id Product ID.
         *
         * @return array
         */
        public function get_product_data_by_id(int $product_id): array
        {
        }
        /**
         * Get a REST response with the provided product data.
         *
         * @param array $product_data Product data array.
         *
         * @return \WP_REST_Response
         */
        private function get_product_response(array $product_data): \WP_REST_Response
        {
        }
        /**
         * Retrieve the inventory stock data for a specific product by ID.
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        public function get_inventory_by_id(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Retrieve the inventory stock data for a specific product by SKU.
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        public function get_inventory_by_sku(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Retrieve the inventory stock data for all products and variations.
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        public function get_inventory(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Update inventory stock for specified SKUs (both products and variations).
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        public function update_inventory(\WP_REST_Request $request): \WP_REST_Response
        {
        }
    }
    /**
     * Orders_Controller class.
     */
    class Orders_Controller extends \WooCommerce\Shipping\ShipStation\API\REST\API_Controller
    {
        /**
         * Namespace for the REST API
         *
         * @var string
         */
        protected string $namespace = 'wc-shipstation/v1';
        /**
         * REST base for the controller.
         *
         * @var string
         */
        protected string $rest_base = 'orders';
        /**
         * Alias of Order_Util::NO_STATUS_MATCH_TRANSIENT. The constant was public
         * here in 5.3.5, so it stays as a compatibility alias.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.5
         *
         * @var string
         */
        public const NO_STATUS_MATCH_TRANSIENT = \WooCommerce\Shipping\ShipStation\Order_Util::NO_STATUS_MATCH_TRANSIENT;
        /**
         * Order IDs the shrunken-page warning names.
         *
         * @var int
         */
        private const MAX_SKIPPED_IDS_LOGGED = 20;
        /**
         * Per-order currency code used for export context.
         *
         * @var string
         */
        private string $currency_code = '';
        /**
         * Per-order exchange rate used to convert monetary values for ShipStation.
         *
         * @var float
         */
        private float $exchange_rate = 1.0;
        /**
         * Whether to export discounts as adjustment entries in the payment info.
         *
         * @var bool
         */
        private bool $export_discounts_as_separate_item = true;
        /**
         * Initialize per-order context values using filters.
         *
         * @param \WC_Order $order Order object.
         * @return void
         */
        private function set_order_context(\WC_Order $order): void
        {
        }
        /**
         * Get the per-order currency code.
         */
        private function get_currency_code(): string
        {
        }
        /**
         * Get the per-order exchange rate.
         */
        private function get_exchange_rate(): float
        {
        }
        /**
         * Whether to export discounts as a separate adjustment item.
         */
        private function should_export_discounts_as_separate_item(): bool
        {
        }
        /**
         * Register the routes for the controller.
         */
        public function register_routes(): void
        {
        }
        /**
         * REST API permission callback for GET /orders.
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool|\WP_Error See API_Controller::check_namespace_permission().
         */
        public function check_get_permission(\WP_REST_Request $request)
        {
        }
        /**
         * REST API permission callback for POST /orders/shipments.
         *
         * @param \WP_REST_Request $request Current REST request.
         * @return bool|\WP_Error See API_Controller::check_namespace_permission().
         */
        public function check_update_permission(\WP_REST_Request $request)
        {
        }
        /**
         * Get mapped WC order status with ShipStation status.
         *
         * @return array
         */
        public function get_order_status_mapping(): array
        {
        }
        /**
         * Map a WooCommerce order status to its ShipStation `SalesOrderStatus`.
         *
         * A status with no mapping falls back to `OnHold`, which holds the order for
         * review instead of auto-shipping it: an unmapped status's intent is unknown,
         * and a hold is recoverable while a shipment is not (SHIPSTN-131).
         *
         * @param string        $order_status The WC order status to map.
         * @param \WC_Order|null $order        The order being exported, for log context. Optional.
         *
         * @return string A ShipStation `SalesOrderStatus` value.
         */
        public function get_shipstation_status_from_order(string $order_status, ?\WC_Order $order = null): string
        {
        }
        /**
         * Get the order status mapping.
         *
         * @param string $status The ShipStation status to map.
         *
         * @return array
         */
        public function get_order_status_from_shipstation(string $status): array
        {
        }
        /**
         * Retrieve the orders data.
         *
         * A throwable escaping here used to die mid-dispatch with nothing logged
         * (SHIPSTN-171); it is answered with a logged 500 instead.
         *
         * @since 5.3.5 Uncontained failures return a logged 500.
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        public function get_orders(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Record output discarded from the export buffer.
         *
         * Keeping it out of the response is not enough on its own: the plugin that
         * printed it stays unidentifiable unless the log says so (SHIPSTN-171).
         *
         * The write runs outside the boundary and is a handoff of its own -- any
         * plugin can replace the logger -- so it is isolated: contained against a
         * handler that throws, buffered against one that prints.
         *
         * @since 5.3.5
         *
         * @param string $stray Discarded output, already bounded.
         * @return void
         */
        private function log_stray_export_output(string $stray): void
        {
        }
        /**
         * Record a contained degradation without letting the write fail the page.
         *
         * These run inside the export boundary, so a replaced logger that threw
         * would turn a page that degraded gracefully into a 500, and one that
         * printed would corrupt the payload (SHIPSTN-171).
         *
         * @since 5.3.5
         *
         * @param string $message Composed message; foreign text already sanitised.
         * @return void
         */
        private static function log_export_degradation(string $message): void
        {
        }
        /**
         * Warn once per page when it carries fewer orders than the query found.
         *
         * A page that shrinks below the advertised pagination total is the ticket's
         * own symptom, and on a default install nothing said so: the skip was a
         * debug line, and the export_order filter's skip was not logged at all
         * (SHIPSTN-171). One line per page instead of one per order, because
         * per_page reaches 500 and a store that legitimately excludes orders would
         * otherwise write that many entries on every poll, forever.
         *
         * Contained: a log write is a handoff, and one broken handler must not fail
         * the whole page.
         *
         * @since 5.3.5
         *
         * @param int   $filtered_out Orders the export_order filter declined.
         * @param int[] $unavailable  Order IDs that produced no exportable order.
         * @return void
         */
        private function warn_page_shrank(int $filtered_out, array $unavailable): void
        {
        }
        /**
         * Log when explicitly requested order IDs were not exported.
         *
         * The by-IDs path has no query and no page: ShipStation named each ID, so
         * an ID that cannot be loaded deserves its own wording, not the paged
         * surface's (an unknown ID is a data problem; a shrunken page is a hook).
         *
         * @since 5.3.5
         *
         * @param int   $filtered_out Orders declined by the export filter.
         * @param array $unavailable  Requested IDs that resolved to no exportable order.
         * @return void
         */
        private function warn_requested_ids_missing(int $filtered_out, array $unavailable): void
        {
        }
        /**
         * The empty page, in the envelope a zero-result query produces.
         *
         * @since 5.3.7
         *
         * @param int $page     Requested page number.
         * @param int $per_page Requested page size.
         * @return \WP_REST_Response
         */
        private function empty_orders_page(int $page, int $per_page): \WP_REST_Response
        {
        }
        /**
         * The orders page envelope.
         *
         * @since 5.3.7
         *
         * @param array $sales_orders Order payloads.
         * @param int   $page         Page number.
         * @param int   $per_page     Page size.
         * @param int   $total        Total orders reported.
         * @param int   $total_pages  Total pages reported.
         * @return array
         */
        private function orders_page_data(array $sales_orders, int $page, int $per_page, int $total, int $total_pages): array
        {
        }
        /**
         * Build the orders export response. Runs inside the get_orders() boundary.
         *
         * @since 5.3.5
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        private function process_get_orders(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Fetch and map a specific set of orders by WC order ID.
         *
         * Called when the `order_ids` request parameter is present. Bypasses
         * the normal modified_after/pagination query and returns orders regardless
         * of their WC status. IDs not found in the database are logged as warnings
         * and omitted from the response. Orders with nothing to ship are omitted
         * too, unmarked and without a warning (a debug line names them).
         *
         * @since 5.1.0
         *
         * @param int[] $requested_ids Sanitised list of positive integer order IDs.
         * @return \WP_REST_Response
         */
        private function get_orders_by_id_param(array $requested_ids): \WP_REST_Response
        {
        }
        /**
         * Whether the order has no item to ship, matching the XML export.
         *
         * @since 5.4.1
         *
         * @param array $order_data The payload from get_order_data().
         *
         * @return bool
         */
        private function has_nothing_to_ship(array $order_data): bool
        {
        }
        /**
         * Log, at debug level, the orders left out for having nothing to ship.
         *
         * Not a warning: on a store that sells mostly virtual products almost every
         * page leaves orders out, and that is the expected result. The line lets
         * support tell an order left out on purpose from a lost one.
         *
         * Contained: a log write is a handoff, and one broken handler must not fail
         * the whole page.
         *
         * @since 5.4.1
         *
         * @param int[] $order_ids Order IDs left out.
         * @return void
         */
        private function log_nothing_to_ship(array $order_ids): void
        {
        }
        /**
         * Bulk-fetch orders and return them indexed by ID.
         *
         * This is intentionally a second query. The upstream `wc_get_orders()` call in
         * `get_orders()` uses `'return' => 'ids'` so it can retrieve pagination metadata
         * (`total`, `max_num_pages`) without instantiating full order objects. After that
         * cheap ID fetch, the `woocommerce_shipstation_export_order` filter runs per-ID and
         * may remove some orders from the set. This method then bulk-hydrates only the
         * orders that survived the filter, so no work is done for skipped orders.
         *
         * Passing all IDs at once to `wc_get_orders( [ 'post__in' => $ids ] )` is more
         * efficient than N individual `wc_get_order()` calls on both storage backends:
         * under HPOS it routes through `OrdersTableDataStore::read_multiple()`, which
         * batches the orders/addresses/meta table queries for the whole set; under the
         * legacy CPT backend, the underlying `WP_Query( post__in )` primes the WordPress
         * post cache for every ID in one round trip so the per-order `read()` calls that
         * follow are cache hits.
         *
         * If the bulk fetch throws (core's refund prime runs inside it and can hit
         * a corrupted refund row when the batch could not be pre-primed), the
         * batch degrades to one contained `wc_get_order()` read per order.
         *
         * @since 5.0.4
         * @since 5.1.0 Added the $extra_query_args parameter.
         * @since 5.3.4 Falls back to per-order reads when the bulk fetch throws.
         *
         * @param int[] $order_ids        Order IDs to fetch.
         * @param array $extra_query_args Optional extra args merged into the wc_get_orders() call.
         * @return array<int, \WC_Order> Order objects indexed by ID.
         */
        private function get_orders_by_ids(array $order_ids, array $extra_query_args = array()): array
        {
        }
        /**
         * Warm caches for the current batch of orders before the payload pass.
         *
         * Primes the order notes for the batch, and the item lists and item meta cache
         * of any order whose items are not cached yet. On both storages `wc_get_orders()`
         * already primes the items of the orders it loads, so the items prime only adds
         * queries when `get_orders_by_ids()` fell back to one read per order. See
         * `Order_Util::prime_order_items_for_batch()`.
         *
         * Refunds are NOT primed here: both callers run
         * `Order_Util::prime_refunds_for_batch()` before hydrating the batch's
         * order objects (see its docblock, SHIPSTN-164).
         *
         * @since 5.0.4
         *
         * @param int[] $order_ids Orders IDs.
         * @return void
         */
        private function prime_batch_caches(array $order_ids): void
        {
        }
        /**
         * Get order data for the response.
         *
         * @param \WC_Order $order The order object.
         *
         * @return array
         */
        public function get_order_data(\WC_Order $order): array
        {
        }
        /**
         * Get buyer information from order.
         *
         * @param \WC_Order $order Order object.
         *
         * @return array
         */
        public function get_buyer(\WC_Order $order): array
        {
        }
        /**
         * Get Payment info for the order data.
         *
         * @param \WC_Order $order      Order object.
         * @param array    $extra_args Extra args.
         *
         * @return array
         */
        public function get_payment_info(\WC_Order $order, array $extra_args): array
        {
        }
        /**
         * Populates payment adjustment entries for order discounts in the ShipStation REST API payload.
         *
         * Coupon codes are also mapped to `payment.coupon_code` (single coupon) or
         * `payment.coupon_codes` (multiple coupons) in the payload.
         *
         * @param array    $payment_info The payment info array being built for the ShipStation API payload.
         * @param \WC_Order $order        The order object.
         *
         * @return array The modified payment info array with adjustment entries populated.
         */
        private function set_payment_adjustments(array $payment_info, \WC_Order $order): array
        {
        }
        /**
         * Get the payment status for ShipStation based on WooCommerce order status.
         *
         * @param string $order_status The WooCommerce order status.
         *
         * @return string
         */
        public function get_payment_status(string $order_status): string
        {
        }
        /**
         * Get the taxes for the order.
         *
         * @param array $order_taxes Order taxes.
         * @param array $extra_args  Extra args.
         *
         * @return array
         */
        public function get_taxes(array $order_taxes, array $extra_args): array
        {
        }
        /**
         * Get the shipping charges for the order.
         *
         * @param array $order_shipping_methods Order shipping methods.
         * @param array $extra_args Extra args.
         *
         * @return array
         */
        public function get_shipping_charges($order_shipping_methods, $extra_args): array
        {
        }
        /**
         * Format a WC_DateTime as a ShipStation-compatible ISO 8601 UTC string.
         *
         * @param \WC_DateTime|null $date The date object to format.
         *
         * @return string ISO 8601 UTC string (e.g., '2025-01-15T14:30:00.000Z'), or empty string if null.
         */
        public function get_shipstation_date_format(?\WC_DateTime $date): string
        {
        }
        /**
         * Get requested fulfillments for the order.
         *
         * @param \WC_Order $order      The order object.
         * @param array    $extra_args Extra args.
         *
         * @return array
         */
        public function get_requested_fulfillments(\WC_Order $order, array $extra_args): array
        {
        }
        /**
         * Get fulfillment info.
         *
         * @param array    $fulfillment_items Fulfillment items.
         * @param \WC_Order $order             Order object.
         * @param string   $fulfillment_id    WC Fulfillment ID.
         *
         * @return array
         */
        public function get_fulfillment(array $fulfillment_items, \WC_Order $order, string $fulfillment_id = ''): array
        {
        }
        /**
         * Get fulfillment item from WC Fulfillment.
         *
         * @param \WC_Order_Item $item       Order item object.
         * @param \WC_Order      $order      Order object.
         * @param int           $quantity   Item quantity.
         * @param array         $extra_args Extra args.
         */
        public function get_fulfillment_item($item, $order, $quantity = 0, $extra_args = array())
        {
        }
        /**
         * Get returns info for the order.
         *
         * A refund that cannot be read (corrupted row, SHIPSTN-164) degrades this
         * order to empty returns data instead of fataling the whole export batch.
         *
         * @param \WC_Order $order Order object.
         *
         * @return array
         */
        public function get_returns($order)
        {
        }
        /**
         * Get return requested fulfillments for the order refund.
         *
         * @param \WC_Order_Refund $order_refund Order refund object.
         *
         * @return array
         */
        public function get_return_requested_fulfillments($order_refund)
        {
        }
        /**
         * Get refunds info for the order refund.
         *
         * @param \WC_Order_Refund $order_refund Order refund object.
         *
         * @return array
         */
        public function get_refund_data($order_refund)
        {
        }
        /**
         * Get return item refunds for the order refund.
         *
         * @param \WC_Order_Refund $order_refund Order refund object.
         *
         * @return array
         */
        public function get_return_item_refunds($order_refund)
        {
        }
        /**
         * Get item weight.
         *
         * @param \WC_Product $product WooCommerce Product Object.
         *
         * @return array
         */
        public function get_item_weight($product)
        {
        }
        /**
         * Get the COGS value for an order item.
         *
         * Caches the result of the feature flag check in a static local variable
         * to avoid repeated container lookups across items.
         *
         * @param \WC_Order_Item_Product $item Order item.
         * @return float
         */
        private function get_item_cogs_value(\WC_Order_Item_Product $item): float
        {
        }
        /**
         * Get item dimensions.
         *
         * @param \WC_Product $product WooCommerce Product Object.
         *
         * @return array
         */
        public function get_item_dimensions($product)
        {
        }
        /**
         * Get taxes information from the item.
         *
         * @param array $item_taxes Item Taxes.
         * @param bool  $is_refund  Whether the taxes are for a refund or not, which can be used to adjust the tax data accordingly if needed in the future.
         *
         * @return array
         */
        public function get_item_taxes($item_taxes, $is_refund = false)
        {
        }
        /**
         * Get gift info.
         *
         * @param \WC_Order $order Order object.
         *
         * @return array
         */
        public function get_gift($order)
        {
        }
        /**
         * Get a list of notes.
         *
         * @param \WC_Order $order Order object.
         *
         * @return array
         */
        public function get_notes(\WC_Order $order): array
        {
        }
        /**
         * Get custom fields
         *
         * @param \WC_Order $order Order object.
         *
         * @return array
         */
        public function get_custom_fields($order)
        {
        }
        /**
         * Get item details for the order.
         *
         * @param \WC_Order_Item $item Order item.
         *
         * @return array
         */
        public function get_item_details($item): array
        {
        }
        /**
         * Get the image source URL for a given image ID and size.
         *
         * @param int    $image_id Image ID.
         * @param string $size     Image size (default is 'full').
         *
         * @return string
         */
        public function get_image_src_url($image_id, $size = 'full'): string
        {
        }
        /**
         * Update orders shipments for specified SKUs (both products and variations).
         *
         * @param \WP_REST_Request $request Request object.
         *
         * @return \WP_REST_Response
         */
        public function update_orders_shipments(\WP_REST_Request $request): \WP_REST_Response
        {
        }
        /**
         * Process items from the ShipStation notification.
         *
         * @param array    $items        Items from the notification.
         * @param \WC_Order $order        The order object.
         * @param array    $notification The notification data.
         *
         * @return void
         */
        public function process_items(array $items, \WC_Order $order, array $notification)
        {
        }
        /**
         * Parse notes and return a standardized array.
         *
         * @param array $notes Notes data, can be an array of objects.
         *
         * @return array
         */
        public function parse_notes($notes): array
        {
        }
        /**
         * Parse address information and return a standardized array.
         *
         * @param mixed $address Address data, can be an object or array.
         *
         * @return array
         */
        public function parse_address_info($address): array
        {
        }
        /**
         * Fire the legacy woocommerce_api_wc_shipstation action if it hasn't
         * already been fired in this request.
         *
         * Plugins like WooCommerce Product Bundles hook into this
         * action to register filters on woocommerce_order_get_items and
         * woocommerce_order_item_product that reshape order items.
         *
         * In the XML API path the action fires naturally via WooCommerce's
         * legacy API mechanism, but the REST API path never triggers it.
         * Calling this method at the top of the REST endpoint ensures those
         * third-party filters are in place before order items are read.
         *
         * @return void
         */
        protected function fire_legacy_api_action(): void
        {
        }
    }
}
namespace WooCommerce\Shipping\ShipStation\Checkout {
    /**
     * Contract for fetching shipping rates from the ShipStation checkout rates API.
     *
     * @since 4.9.9
     */
    interface Checkout_Rates_Api_Client_Interface
    {
        /**
         * Fetch shipping rates for the given payload.
         *
         * @since 4.9.9
         *
         * @param array $payload Rates request payload.
         *
         * @return array Rates response data.
         */
        public function get_rates(array $payload): array;
    }
    /**
     * Concrete implementation of the checkout rates API client.
     *
     * Sends JSON POST requests to the configured ShipStation rates URL and
     * returns the decoded response. All failures return an empty array.
     *
     * The cache key is derived from the rates URL plus the JSON-encoded payload
     * built by Checkout_Rates_Request_Builder. Third-party mutations applied
     * later via the `http_request_args` core filter (e.g. injected headers) are
     * intentionally not part of the key — for the checkout hot path the payload
     * fully characterises the request, and including downstream filter output
     * would require a dry-run of `wp_safe_remote_post()` per cache lookup.
     *
     * @since 5.0.8
     */
    final class Checkout_Rates_Api_Client implements \WooCommerce\Shipping\ShipStation\Checkout\Checkout_Rates_Api_Client_Interface
    {
        /**
         * In-request response cache.
         *
         * Keys are md5 hashes of the rates URL + JSON-encoded payload.
         * Values are the decoded response arrays.
         *
         * @var array
         */
        private static $request_cache = array();
        /**
         * In-request error cache.
         *
         * Keys are md5 hashes of the rates URL + JSON-encoded payload.
         * Values are boolean true for cached errors.
         *
         * @var array
         */
        private static $error_cache = array();
        /**
         * Fetch shipping rates for the given payload.
         *
         * @since 5.0.8
         *
         * @param array $payload Rates request payload.
         *
         * @return array Rates response data.
         */
        public function get_rates(array $payload): array
        {
        }
        /**
         * Strip customer PII from a payload before logging.
         *
         * @param array $payload The rates request payload.
         *
         * @return array Payload safe to log.
         */
        private static function redact_payload_for_log(array $payload): array
        {
        }
        /**
         * Strip sensitive data from an inbound response before logging.
         *
         * The current ShipStation rates response shape carries no customer PII
         * (quote_id, carrier codes, display names, and amounts only) but may echo
         * back the GUID-tail rates URL on some error envelopes. Walks every string
         * value through Checkout_Rates_Options::redact() so any future field that
         * embeds the URL or a GUID is automatically scrubbed without re-auditing.
         *
         * @param array $data Decoded response body.
         *
         * @return array Response safe to log.
         */
        private static function redact_response_for_log(array $data): array
        {
        }
    }
    /**
     * Keeps the customer's rate when a package with ShipStation rates is reordered.
     *
     * @since 5.3.9
     */
    final class Checkout_Rates_Chosen_Rate
    {
        /**
         * Per package: whether the new rate list is the old one reordered.
         *
         * @var array<int|string, array{reordered: bool}>
         */
        private static $snapshots = array();
        /**
         * Hook the snapshot and the restore.
         *
         * @since 5.3.9
         *
         * @return void
         */
        public static function register(): void
        {
        }
        /**
         * Remove the hooks added by register().
         *
         * @since 5.3.9
         *
         * @return void
         */
        public static function unregister(): void
        {
        }
        /**
         * Record whether each package's rate list was only reordered.
         *
         * @since 5.3.9
         *
         * @param mixed $packages Calculated packages.
         *
         * @return mixed The packages, unchanged.
         */
        public static function snapshot_rate_lists($packages)
        {
        }
        /**
         * Keep the customer's rate when only the order of the rates changed.
         *
         * @since 5.3.9
         *
         * @param mixed $default_rate  WooCommerce's default rate id.
         * @param mixed $rates         The package's rates.
         * @param mixed $chosen_method The customer's previous choice.
         *
         * @return mixed
         */
        public static function restore_choice($default_rate, $rates, $chosen_method)
        {
        }
        /**
         * Whether the package offers a ShipStation rate.
         *
         * @param array $rates The package's rates.
         *
         * @return bool
         */
        private static function has_shipstation_rate(array $rates): bool
        {
        }
        /**
         * Whether these rates' package was only reordered since the last lookup.
         *
         * @param array $rates The package's rates.
         *
         * @return bool
         */
        private static function was_reordered(array $rates): bool
        {
        }
        /**
         * Whether two rate id lists hold the same ids.
         *
         * @param array $a Rate ids.
         * @param array $b Rate ids.
         *
         * @return bool
         */
        private static function same_set(array $a, array $b): bool
        {
        }
        /**
         * Forget the recorded rate lists.
         *
         * @internal For tests.
         *
         * @since 5.3.9
         *
         * @return void
         */
        public static function reset(): void
        {
        }
    }
    /**
     * Appends a ShipStation checkout rate's delivery estimate and description to its
     * classic (shortcode) cart/checkout shipping label.
     *
     * The block cart/checkout renders a rate's native delivery_time and description fields
     * directly, but the classic cart/checkout renders only the label, so those details are
     * appended here at display time rather than baked into the stored rate label (which
     * WooCommerce would otherwise persist as the order shipping method title).
     *
     * @since 5.2.1
     */
    final class Checkout_Rates_Classic_Label
    {
        /**
         * Hook the classic-label filter.
         *
         * Registered unconditionally (the callback no-ops for non-ShipStation rates) because the
         * checkout-rates feature flag may be enabled after this runs - e.g. from a theme's
         * functions.php on `after_setup_theme` - just as Main::register_shipping_methods() is
         * always hooked and checks the flag lazily. Gating registration on the flag here would
         * silently drop the filter on those sites while the rate itself still appears.
         *
         * @since 5.2.1
         *
         * @return void
         */
        public static function register(): void
        {
        }
        /**
         * Append the rate's delivery estimate and description to its classic-checkout label.
         *
         * @since 5.2.1
         *
         * @param string $label  Full shipping method label (already includes the price).
         * @param mixed  $method Shipping rate being rendered (WC_Shipping_Rate).
         *
         * @return string
         */
        public static function append_details($label, $method)
        {
        }
    }
    /**
     * Thrown by Checkout_Rates_Payload_Validator when the outbound payload fails
     * validation. Callers should catch this and skip the upstream API request — the
     * validator has already logged each violation with field- and filter-level
     * context.
     *
     * @since 5.0.9
     */
    class Checkout_Rates_Invalid_Payload_Exception extends \Exception
    {
        /**
         * Whether the only problem is that the shopper has not entered a full address yet.
         *
         * @var bool
         */
        private $incomplete_address = false;
        /**
         * Create an exception for an address the shopper has not finished entering.
         *
         * @since 5.4.0
         *
         * @param string $message Exception message.
         *
         * @return self
         */
        public static function incomplete_address(string $message): self
        {
        }
        /**
         * Whether the only problem is that the shopper has not entered a full address yet.
         *
         * @since 5.4.0
         *
         * @return bool
         */
        public function is_incomplete_address(): bool
        {
        }
    }
    /**
     * Centralized accessor for Checkout Rates options.
     */
    final class Checkout_Rates_Options
    {
        /**
         * Canonical shipping method id. Lives here (not on Checkout_Rates_Shipping_Method)
         * so zone-method lookups don't require loading the shipping method class file.
         */
        const SHIPPING_METHOD_ID = 'shipstation_checkout_rates';
        /**
         * Order shipping item meta key for the selected quote's rate code (the
         * ShipStation `code`, e.g. `dos_…`). Underscore-prefixed so WooCommerce
         * treats it as protected and hides it from the admin order screen, the
         * customer order/email views, and the Store API. Exported as
         * `shipping_preferences.preplanned_fulfillment_id`.
         */
        const RATE_CODE_META_KEY = '_shipstation_rate_code';
        /**
         * Order shipping item meta key for the response-level quote id. Protected
         * (underscore-prefixed) for the same reasons as RATE_CODE_META_KEY.
         */
        const QUOTE_ID_META_KEY = '_shipstation_quote_id';
        /**
         * Order shipping item meta key for a GPDT quote's ShipStation rate id.
         * Protected (underscore-prefixed) for the same reasons as RATE_CODE_META_KEY.
         *
         * @since 5.4.1
         */
        const GPDT_RATE_ID_META_KEY = '_shipstation_gpdt_rate_id';
        /**
         * Order shipping item meta key for a GPDT quote's duties and taxes amount:
         * a decimal string at the store's price decimals, in the quote's `cost.currency`,
         * included in the rate cost. Protected like RATE_CODE_META_KEY.
         *
         * @since 5.4.1
         */
        const DUTIES_TAXES_META_KEY = '_shipstation_duties_taxes';
        /**
         * Whether rate meta marks a guaranteed GPDT quote: a rate id and a duties amount.
         *
         * The freight-only rate and the duties fee both use this rule, so the two
         * stay paired. A presence check, because "0" is a valid rate id and the
         * mapper never stores an empty one.
         *
         * @since 5.4.1
         *
         * @param array $meta Rate meta, from the mapped rate array or WC_Shipping_Rate::get_meta_data().
         *
         * @return bool
         */
        public static function is_gpdt_rate_meta(array $meta): bool
        {
        }
        /**
         * Option key for the ShipStation-issued rates URL.
         */
        const OPTION_RATES_URL = 'wc_shipstation_checkout_rates_url';
        /**
         * Key within the woocommerce_shipstation_settings array for the merchant-side enable flag.
         */
        const OPTION_ENABLED = 'checkout_rates_enabled';
        /**
         * Sentinel returned when the URL is redacted from log output.
         */
        const REDACTED_TOKEN = '<redacted-rates-url>';
        /**
         * Whether WooCommerce calculated and cached a package rate set during this request.
         *
         * @since 5.3.0
         *
         * @var bool
         */
        private static $package_rates_calculated = false;
        /**
         * Package keys WooCommerce calculated shipping for during this request, as array keys.
         *
         * @since 5.4.1
         *
         * @var array<int|string, true>
         */
        private static $calculated_package_keys = array();
        /**
         * Whether the last package rate set calculated in this request was calculated outside a
         * checkout context, so the ShipStation Rates method contributed nothing to it.
         *
         * @since 5.4.3
         *
         * @var bool
         */
        private static $out_of_context_rates_cached = false;
        /**
         * Get the configured rates URL.
         *
         * @since 5.0.9
         *
         * @return string Empty string when unset.
         */
        public static function get_rates_url(): string
        {
        }
        /**
         * Store the rates URL.
         *
         * @since 5.0.9
         *
         * @param string $url Opaque ShipStation rates URL.
         *
         * @return bool True when the value was stored, or when the new value already
         *              matches the stored one (no update_option() call is issued in
         *              that case, so pre_update_option_* filters do not fire).
         */
        public static function set_rates_url(string $url): bool
        {
        }
        /**
         * Delete the stored rates URL.
         *
         * @since 5.0.9
         *
         * @return bool True when the option was removed or was already absent; false only when the delete operation itself failed.
         */
        public static function clear_rates_url(): bool
        {
        }
        /**
         * Whether a rates URL is currently stored.
         *
         * @since 5.0.9
         *
         * @return bool
         */
        public static function is_configured(): bool
        {
        }
        /**
         * Whether the merchant-side enable flag is on.
         *
         * Reads from woocommerce_shipstation_settings['checkout_rates_enabled'], which
         * is written by WC integration settings on save — same pattern as WPCOM transport.
         *
         * @since 5.2.0
         *
         * @return bool
         */
        public static function get_enabled(): bool
        {
        }
        /**
         * Set the merchant-side enable flag.
         *
         * Updates woocommerce_shipstation_settings['checkout_rates_enabled'].
         * Returns true when the stored value already matches $enabled (no-op).
         *
         * @since 5.2.0
         *
         * @param bool $enabled Desired state.
         *
         * @return bool True when stored or when the new value already matches.
         */
        public static function set_enabled(bool $enabled): bool
        {
        }
        /**
         * Force WooCommerce to recompute shipping rates on the next request.
         *
         * WC caches calculated package rates in the customer session keyed by a hash
         * that includes WC_Cache_Helper::get_transient_version( 'shipping' ) (see
         * WC_Shipping::calculate_shipping_for_package()). Regenerating that version
         * invalidates every cached package, so the next checkout re-runs the shipping
         * methods. Without it, switching the toggle off keeps serving the ShipStation
         * rates WC cached while the feature was on.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public static function flush_shipping_rate_cache(): void
        {
        }
        /**
         * Invalidate the shipping cache when the merchant enable flag changes.
         *
         * Hooked to update_option_woocommerce_shipstation_settings so it covers both the
         * WC settings-form save and programmatic set_enabled() writes. Only a change to
         * the checkout_rates_enabled sub-key flushes; other settings changes are ignored.
         *
         * @since 5.2.0
         *
         * @param mixed $old_value Previous woocommerce_shipstation_settings value.
         * @param mixed $new_value New woocommerce_shipstation_settings value.
         *
         * @return void
         */
        public static function flush_shipping_cache_on_settings_change($old_value, $new_value): void
        {
        }
        /**
         * Invalidate the shipping cache when the store base country changes.
         *
         * The supported-country gate (SHIPSTN-155) is a second off-switch alongside the
         * merchant toggle, but no core hook regenerates the shipping transient version
         * when woocommerce_default_country changes. Without this, a session that cached
         * ShipStation rates while the store was US keeps being served them after the
         * merchant moves the store to an unsupported country.
         *
         * Only a change to the country segment flushes — 'US:CA' to 'US:NY' cannot move
         * the store across the supported-country boundary.
         *
         * @since 5.3.0
         *
         * @param mixed $old_value Previous woocommerce_default_country value (e.g. 'US:CA').
         * @param mixed $new_value New woocommerce_default_country value.
         *
         * @return void
         */
        public static function flush_shipping_cache_on_base_country_change($old_value, $new_value): void
        {
        }
        /**
         * Clear the current customer session's cached package shipping rates.
         *
         * WC caches each package's calculated rate set in the customer session under a
         * `shipping_for_package_{key}` key, where {key} is the package's key in the calculated
         * packages: its index in WC_Cart::get_shipping_packages() for the main cart, or
         * "{recurring_cart_key}_{index}" for a WooCommerce Subscriptions recurring package
         * (see WC_Shipping::calculate_shipping_for_package()).
         * Unlike flush_shipping_rate_cache(), which regenerates the global shipping
         * transient version and so invalidates every customer's cache, this clears only
         * the current session's keys — the right scope for a per-customer cart mutation.
         * Setting a session value to null unsets it (WC_Session::set()).
         *
         * The keys are derived from the live cart packages rather than from
         * WC()->session->get_session_data(), which re-reads the persisted DB row and so
         * would miss the rate set the current request cached in memory during
         * calculate_totals() — the exact set that poisons checkout (SHIPSTN-157). A stale
         * higher-index key left by a cart that has since shed a package is harmless: with
         * fewer packages, checkout never reads it.
         *
         * The given package keys are cleared too. At shutdown the cart returns only the main
         * cart's keys, so a WooCommerce Subscriptions recurring package
         * ("{recurring_cart_key}_{index}") is known only from its calculation (SHIPSTN-238).
         *
         * @since 5.3.0
         * @since 5.4.1 Added the $package_keys parameter.
         *
         * @param array<int|string> $package_keys Other package keys to clear, such as the keys
         *                                        calculated in this request.
         *
         * @return void
         */
        public static function clear_session_shipping_rate_cache(array $package_keys = array()): void
        {
        }
        /**
         * Record that WooCommerce calculated — and therefore cached — a package rate set.
         *
         * Hooked to woocommerce_package_rates, which WC_Shipping::calculate_shipping_for_package()
         * applies only inside its recalculation branch, immediately before it writes the rate set
         * to the customer session. That makes it an exact signal of "a rate set was just cached",
         * which is what discard_non_checkout_rate_cache() needs to distinguish a set this request
         * produced from one it merely read back.
         *
         * It also records whether the calculation ran in a checkout context, the same answer the
         * ShipStation Rates method got when it decided whether to ask for rates. The context can
         * change later in the request: an add-to-cart link calculates in wp_loaded, before the main
         * query makes the request a cart or checkout page (SHIPSTN-227).
         *
         * @since 5.3.0
         * @since 5.4.3 Records the checkout context of the calculation.
         *
         * @param mixed $rates Calculated package rates. Returned unmodified.
         *
         * @return mixed
         */
        public static function note_package_rates_calculated($rates)
        {
        }
        /**
         * Clear a rate set this request calculated outside a checkout context, just before a
         * calculation in a checkout context reads it.
         *
         * Hooked late to woocommerce_cart_shipping_packages, which WC_Cart::get_shipping_packages()
         * applies before WC_Shipping looks up the stored sets. An add-to-cart link to the cart or
         * checkout calculates in wp_loaded, outside a checkout context, and the page render then
         * calculates in a checkout context with the same package hash. Without this, the render
         * replays the set without the ShipStation rates (SHIPSTN-227).
         *
         * The filter also fires when code only reads the packages and does not calculate, such
         * as the local pickup check that runs during tax lookups since WooCommerce 11.2.2, or
         * third-party code. A clear there only removes the stored sets. Rate displays read the
         * request's last calculation from WC()->shipping()->get_packages(), and the chosen rates
         * are not touched, so nothing wrong is stored and the next calculation asks again.
         *
         * A request that stays outside a checkout context keeps reusing its set, as WooCommerce
         * intends, and discard_non_checkout_rate_cache() drops it once at shutdown. That way side
         * cart and pricing plugins that calculate totals several times do not make every shipping
         * method calculate again.
         *
         * @since 5.4.3
         *
         * @param mixed $packages Cart shipping packages. Returned unmodified.
         *
         * @return mixed
         */
        public static function discard_out_of_context_rates_before_calculation($packages)
        {
        }
        /**
         * Whether the ShipStation Rates method may fetch rates in the current request.
         *
         * The shipping method class loads lazily, in the woocommerce_shipping_methods filter that
         * runs during a shipping calculation. $autoload = false keeps this off the autoloader, and a
         * missing class means no ShipStation rate could have been contributed.
         *
         * @since 5.4.3
         *
         * @return bool
         */
        private static function is_checkout_context(): bool
        {
        }
        /**
         * Record the package keys WooCommerce calculated shipping for.
         *
         * Hooked to woocommerce_shipping_packages, which WC_Shipping::calculate_shipping()
         * applies after each calculation, whether the rates were calculated or replayed from
         * the session. Its keys are the session keys of the rate sets, including the
         * recurring package keys of WooCommerce Subscriptions, which the cart no longer
         * returns at shutdown. Runs first so a later callback cannot rekey the packages.
         *
         * @since 5.4.1
         *
         * @param mixed $packages Calculated packages. Returned unmodified.
         *
         * @return mixed
         */
        public static function note_shipping_package_keys($packages)
        {
        }
        /**
         * Drop package rates WooCommerce cached outside a checkout context.
         *
         * Outside a checkout context the ShipStation Rates method contributes nothing
         * (Checkout_Rates_Shipping_Method::is_checkout_context()), so WC caches a
         * ShipStation-less package rate set that a later checkout reuses via the matching
         * package hash, showing "no shipping options" (SHIPSTN-157).
         *
         * Runs on shutdown, before WC_Session_Handler saves the session (priority 20), so it
         * fires after every rate-caching path in the request: a set whose last calculation ran in
         * a checkout context is kept, anything else is discarded before it can be persisted and
         * replayed. The context is the one recorded at calculation time, not the context at
         * shutdown: an add-to-cart link to the checkout calculates before the main query, and is a
         * checkout page by shutdown (SHIPSTN-227). Guarding at
         * persistence time is what makes it robust against the requests that trail an
         * add-to-cart — notably wc-ajax=get_refreshed_fragments, which is not a checkout
         * context and would re-poison a cache cleared on a cart-mutation hook.
         *
         * Only a rate set this request calculated is eligible for discarding. A request that
         * merely replayed a cached set leaves it alone: that set was either produced in a
         * checkout context and is good, or produced outside one and was already discarded at
         * that request's own shutdown. Without this condition, every non-checkout page view
         * would throw away a valid rate set — including the live rates of any other carrier
         * sharing the package.
         *
         * The guard is per request, not per package: once one set was calculated, every
         * package the request touched is cleared, including a recurring set it only replayed.
         * Checkout quotes that package again and keeps the chosen rate, whose id comes from
         * the rate label.
         *
         * No rate request is fired here. Gated to when Checkout Rates is active.
         *
         * The recorded package keys and calculation flags are reset on every path, so none
         * carry over to a later request in the same process.
         *
         * @since 5.3.0
         * @since 5.4.3 Uses the checkout context recorded at calculation time.
         *
         * @return void
         */
        public static function discard_non_checkout_rate_cache(): void
        {
        }
        /**
         * Whether the Checkout Rates settings section should render on the current request.
         *
         * Returns true only when the store base country supports Checkout Rates and
         * the current request is a render/save of the ShipStation integration
         * settings screen (not REST, AJAX, cron, or any other admin screen).
         * Intentionally does not gate on Features::is_checkout_rates_enabled() — the
         * section must always be visible on supported stores so merchants can find
         * the enable toggle. The country gate is the exception (SHIPSTN-155): on
         * unsupported stores the toggle could never do anything, so the whole
         * section stays hidden.
         *
         * @since 5.0.9
         * @since 5.2.0 Removed the feature-flag gate to prevent merchant deadlock.
         * @since 5.3.0 Added the supported-country gate.
         *
         * @return bool
         */
        public static function should_render_settings_section(): bool
        {
        }
        /**
         * Whether a ShipStation Rates shipping method instance is attached to any
         * shipping zone (including the "Locations not covered" zone 0), regardless
         * of whether the instance is currently enabled.
         *
         * Pairs with is_shipping_method_enabled() — together they distinguish the
         * three real-world states a merchant can land in: no instance, instance
         * present but disabled, or instance present and enabled.
         *
         * @since 5.0.9
         *
         * @return bool
         */
        public static function is_shipping_method_added(): bool
        {
        }
        /**
         * Whether at least one ShipStation Rates shipping method instance exists
         * AND is currently enabled (is_enabled = 1) on any shipping zone.
         *
         * This is what the merchant cares about for the "is checkout actually
         * serving live rates right now" answer.
         *
         * @since 5.0.9
         *
         * @return bool
         */
        public static function is_shipping_method_enabled(): bool
        {
        }
        /**
         * Build the read-only HTML for the Checkout Rates settings section.
         *
         * Four branches reflect the merchant's actual position:
         *   - Not configured: no rates URL stored yet.
         *   - Disabled: rates URL stored but the merchant toggle (get_enabled()) is off.
         *   - Connected: toggle on, rates URL stored, but no enabled instance on a zone.
         *   - Active: toggle on, rates URL stored, AND at least one enabled instance.
         *
         * Keyed on the merchant checkbox (get_enabled()), so the section can never
         * read "Connected" or "Active" while the merchant has the feature switched
         * off — it never claims rates are being served when the toggle is off.
         *
         * The Connected branch further differentiates whether a disabled instance
         * exists (so the merchant just needs to toggle it on) versus no instance
         * at all (so they need to add one first). Otherwise the merchant gets
         * told to "add the method" when they've already added it.
         *
         * @since 5.0.9
         * @since 5.2.0 Added the Disabled branch so the status tracks the merchant toggle.
         *
         * @return string HTML safe to embed in the WC settings 'description' slot.
         */
        public static function get_settings_description_html(): string
        {
        }
        /**
         * "Not configured" branch — no rates URL stored.
         *
         * @return string
         */
        private static function render_not_configured_html(): string
        {
        }
        /**
         * "Disabled" branch — rates URL stored but the merchant toggle is off.
         *
         * @since 5.2.0
         *
         * @return string
         */
        private static function render_disabled_html(): string
        {
        }
        /**
         * "Connected" branch — rates URL stored, no enabled instance on any zone.
         *
         * @param bool $instance_exists Whether a (disabled) instance is already on a zone.
         *
         * @return string
         */
        private static function render_connected_html(bool $instance_exists): string
        {
        }
        /**
         * "Active" branch — rates URL stored AND an enabled instance on a zone.
         *
         * @return string
         */
        private static function render_active_html(): string
        {
        }
        /**
         * Redact the configured rates URL (and any GUID-tail HTTPS URL) from a log message.
         *
         * @since 5.0.9
         *
         * @param string $message Log message that may contain the URL.
         *
         * @return string Message with the URL replaced by REDACTED_TOKEN.
         */
        public static function redact(string $message): string
        {
        }
    }
    /**
     * Validates the final checkout rates request payload against ShipStation's wire shape.
     *
     * Runs after all five public checkout-rates filters have applied. Logs each violation
     * with field- and filter-level context, then throws Checkout_Rates_Invalid_Payload_Exception
     * so callers can skip the upstream API request rather than send a payload ShipStation
     * will reject. Address fields the shopper has not entered yet are logged at debug level.
     *
     * @since 5.0.9
     */
    final class Checkout_Rates_Payload_Validator
    {
        /**
         * Filter execution order: snapshot key => the filter that runs immediately after it.
         *
         * Used to attribute a violation to the filter that introduced it by walking the
         * snapshots in chronological order and identifying the last "clean" snapshot.
         */
        private const FILTER_AFTER_SNAPSHOT = array('pre_address_type' => 'woocommerce_shipstation_checkout_rates_address_type', 'pre_destination' => 'woocommerce_shipstation_checkout_rates_destination', 'pre_item' => 'woocommerce_shipstation_checkout_rates_item', 'pre_items' => 'woocommerce_shipstation_checkout_rates_items', 'pre_request' => 'woocommerce_shipstation_checkout_rates_request');
        /**
         * Destination fields that come from what the shopper typed.
         */
        private const SHOPPER_ADDRESS_FIELDS = array('country', 'postal_code');
        /**
         * Validate the final outbound payload.
         *
         * @since 5.0.9
         *
         * @param array $payload   Final outbound payload (post all filters).
         * @param array $snapshots Optional pre-filter snapshots for attribution. Recognised keys:
         *                         - 'pre_address_type' (string) Default address type before address_type filter.
         *                         - 'pre_destination'  (array)  Destination array before destination filter.
         *                         - 'pre_item'         (array)  Items array of line items before per-item filter.
         *                         - 'pre_items'        (array)  Items array before items filter.
         *                         - 'pre_request'      (array)  Full payload before request filter.
         *
         * @return void
         *
         * @throws Checkout_Rates_Invalid_Payload_Exception When the payload contains one or more violations.
         */
        public static function validate(array $payload, array $snapshots = array()): void
        {
        }
        /**
         * The address field the shopper has not entered yet, for a violation.
         *
         * Only called for violations no filter introduced. Returns the field only when it
         * is empty now and was already empty before the filters ran.
         *
         * @param array $violation Violation entry.
         * @param array $payload   Final outbound payload.
         * @param array $snapshots Pre-filter snapshots.
         *
         * @return string|null Destination field name, or null when the violation is an error.
         */
        private static function unentered_address_field(array $violation, array $payload, array $snapshots): ?string
        {
        }
        /**
         * Whether the checkout asks the shopper for a postcode in this country.
         *
         * Where WooCommerce hides the postcode or makes it optional, an empty one is a
         * complete address that ShipStation cannot quote, not an address in progress.
         *
         * @param mixed $country Destination country code.
         *
         * @return bool
         */
        private static function country_asks_for_postcode($country): bool
        {
        }
        /**
         * Collect all violations in the payload.
         *
         * @param array $payload Payload to inspect.
         *
         * @return array<int, array{path: string, message: string}>
         */
        private static function collect_violations(array $payload): array
        {
        }
        /**
         * Check the destination subtree for missing or malformed required fields.
         *
         * @param array $destination Destination array.
         *
         * @return array<int, array{path: string, message: string}>
         */
        private static function check_destination(array $destination): array
        {
        }
        /**
         * Check a single item entry for missing or malformed required fields.
         *
         * @param mixed $item  Item entry (expected array).
         * @param int   $index Zero-based index for error path formatting.
         *
         * @return array<int, array{path: string, message: string}>
         */
        private static function check_item($item, int $index): array
        {
        }
        /**
         * Identify the filter most likely responsible for a given violation.
         *
         * Walks the supplied snapshots in chronological order. For each snapshot that
         * the violation's path could touch, asks "is this snapshot clean for this
         * violation?". The last clean snapshot points to the filter that ran immediately
         * after — that filter introduced the violation.
         *
         * Returns null when the violation is present in every applicable snapshot
         * (pre-existing, not introduced by a filter), or when no snapshots were supplied.
         *
         * @param array $violation Violation entry.
         * @param array $snapshots Pre-filter snapshots.
         *
         * @return string|null Filter hook name, or null if not attributable.
         */
        private static function attribute_to_filter(array $violation, array $snapshots): ?string
        {
        }
        /**
         * Whether a destination snapshot is clean for a given destination-field path.
         *
         * @param array  $destination Destination array.
         * @param string $path        Violation path (e.g. "rate.destination.country").
         *
         * @return bool
         */
        private static function path_clean_in_destination(array $destination, string $path): bool
        {
        }
        /**
         * Whether an items-array snapshot is clean for a given item-path.
         *
         * @param array    $items      Items array (numerically indexed).
         * @param int|null $item_index Item index extracted from the path, if any.
         * @param string   $path       Violation path.
         *
         * @return bool
         */
        private static function path_clean_in_items(array $items, ?int $item_index, string $path): bool
        {
        }
        /**
         * Whether a full-payload snapshot is clean for a given path.
         *
         * @param array  $payload Payload snapshot.
         * @param string $path    Violation path.
         *
         * @return bool
         */
        private static function path_clean_in_payload(array $payload, string $path): bool
        {
        }
        /**
         * Log a violation as a single Logger::error call.
         *
         * @param array       $violation Violation entry.
         * @param string|null $filter    Filter hook name, or null if not attributable.
         */
        private static function log(array $violation, ?string $filter): void
        {
        }
    }
    /**
     * Builds the ShipStation checkout rates API request payload from a WC shipping package.
     *
     * @since 4.9.8
     */
    final class Checkout_Rates_Request_Builder
    {
        /**
         * Maximum length of an item description, in characters.
         *
         * @since 5.4.0
         *
         * @var int
         */
        private const DESCRIPTION_MAX_LENGTH = 2000;
        /**
         * Pre-filter payload snapshots captured during the current build() call.
         *
         * Used by Checkout_Rates_Payload_Validator to attribute a violation to the
         * public filter that introduced it. Reset on every build() call. Recognised
         * keys: 'pre_address_type', 'pre_destination', 'pre_item', 'pre_items',
         * 'pre_request'.
         *
         * @var array<string, mixed>
         */
        private array $filter_snapshots = array();
        /**
         * Build the rates request payload from a WooCommerce shipping package.
         *
         * Returns an array under a `rate` key containing `destination` and `items`.
         * The `connection_key` is not included — it is injected by the caller.
         *
         * @since 4.9.8
         *
         * @param array $package WooCommerce shipping package.
         *
         * @return array Rates request payload.
         *
         * @throws Checkout_Rates_Invalid_Payload_Exception When the final payload fails validation;
         *                                                  callers should treat this as "do not send the request".
         */
        public function build(array $package)
        {
        }
        /**
         * Build the destination portion of the payload.
         *
         * @param array $destination WC package destination array.
         *
         * @return array
         */
        private function build_destination(array $destination)
        {
        }
        /**
         * Build the items array from the package contents.
         *
         * @param array $package WooCommerce shipping package.
         *
         * @return array
         */
        private function build_items(array $package)
        {
        }
        /**
         * Get a product customs value, or an empty string when there is none.
         *
         * WooCommerce 11.3 added the customs getters, so older versions send an empty string.
         *
         * @since 5.4.1
         *
         * @param \WC_Product $product Product in the cart.
         * @param string     $getter  Customs getter name.
         *
         * @return string
         */
        private function get_customs_value(\WC_Product $product, string $getter): string
        {
        }
        /**
         * Build the plain-text item description for the rates request.
         *
         * Variation text comes first, then the parent's; the name is used when empty.
         *
         * @since 5.4.0
         *
         * @param \WC_Product $product Product in the cart.
         *
         * @return string
         */
        private function build_item_description(\WC_Product $product): string
        {
        }
        /**
         * Turn a product description into plain text on one line.
         *
         * @since 5.4.0
         *
         * @param string $raw Description as stored on the product.
         *
         * @return string
         */
        private function clean_description(string $raw): string
        {
        }
        /**
         * Replace registered shortcodes by their enclosed content.
         *
         * Keeps the content strip_shortcodes() would drop, so page-builder text survives.
         *
         * @since 5.4.0
         *
         * @param string $text Text that may contain shortcodes.
         *
         * @return string
         */
        private function replace_shortcodes_with_content(string $text): string
        {
        }
        /**
         * Replace paired shortcodes that are not registered by their enclosed content.
         *
         * Page-builder markup stays in the description when its plugin is inactive, or
         * registers its shortcodes only on front-end requests. Only a tag with a matching
         * closing tag is removed, so bracket text such as "[5 pack]" is kept.
         *
         * @since 5.4.0
         *
         * @param string $text Text after registered shortcodes are replaced.
         *
         * @return string
         */
        private function remove_unregistered_shortcode_pairs(string $text): string
        {
        }
        /**
         * Build the dimensions array for a product.
         *
         * Returns an empty array if any dimension is empty, non-numeric, zero, or negative.
         *
         * @param \WC_Product $product WooCommerce product.
         *
         * @return array
         */
        private function build_item_dimensions(\WC_Product $product)
        {
        }
        /**
         * Get the current WooCommerce customer object, if available.
         *
         * @return \WC_Customer|null
         */
        private function get_customer()
        {
        }
        /**
         * Get customer name from the customer object.
         *
         * Name is an optional API field, so absence is expected behavior and not
         * an actionable condition.
         *
         * @since 4.9.8
         *
         * @return string
         */
        private function get_customer_name(): string
        {
        }
        /**
         * Get customer phone from customer object.
         *
         * @since 4.9.8
         *
         * @return string
         */
        private function get_customer_phone(): string
        {
        }
        /**
         * Get customer email from the customer object.
         *
         * @since 4.9.8
         *
         * @return string
         */
        private function get_customer_email(): string
        {
        }
    }
    /**
     * Maps raw ShipStation checkout rates API responses into WooCommerce-compatible rate arrays.
     *
     * @since 5.0.5
     */
    final class Checkout_Rates_Response_Mapper
    {
        /**
         * Most skipped quote codes named in one currency warning.
         *
         * @since 5.4.1
         */
        private const MAX_CODES_LOGGED = 20;
        /**
         * Transient prefix that limits the currency warning to one an hour per currency pair.
         *
         * @since 5.4.1
         */
        private const CURRENCY_WARNING_TRANSIENT = 'wc_shipstation_checkout_rates_currency_warned_';
        /**
         * Transient prefix that limits the duties warning to one an hour per service.
         *
         * @since 5.4.1
         */
        private const DUTIES_WARNING_TRANSIENT = 'wc_shipstation_checkout_rates_duties_warned_';
        /**
         * Whether the prepaid duties and taxes flag is on for the response being mapped.
         *
         * @since 5.4.1
         *
         * @var bool
         */
        private bool $gpdt_enabled = false;
        /**
         * Map a ShipStation rates response to an array of WC rate arrays.
         *
         * @since 5.0.5
         * @since 5.4.1 Added the $store_currency parameter.
         *
         * @param array  $response       Raw ShipStation API response.
         * @param string $store_currency Store base currency, the one WooCommerce reads rate costs in. Quotes in another currency are skipped; empty skips the check.
         *
         * @return array List of WC-compatible rate arrays.
         */
        public function map(array $response, string $store_currency = ''): array
        {
        }
        /**
         * Get a quote's cost currency in uppercase.
         *
         * @since 5.4.1
         *
         * @param array $quote Single quote entry.
         *
         * @return string The currency, or an empty string when it is missing or not a string.
         */
        private function quote_currency(array $quote): string
        {
        }
        /**
         * Log one warning naming the quotes skipped for their currency.
         *
         * A lasting mismatch repeats on every shipping recalculation, also for cached
         * responses, so the warning is written once an hour per currency pair and the
         * repeats go to the debug log. Nothing here may throw: the quotes that did
         * match are already mapped.
         *
         * @since 5.4.1
         *
         * @param array  $skipped        Skipped quotes, each with its code and currency.
         * @param string $store_currency Store base currency.
         * @param string $quote_id       Top-level quote ID from the response.
         *
         * @return void
         */
        private function log_currency_mismatch(array $skipped, string $store_currency, string $quote_id): void
        {
        }
        /**
         * Get a transit time in days.
         *
         * @since 5.3.9
         *
         * @param array $transit_time The quote's transit_time entry.
         *
         * @return float|null Days, or null when there is no numeric duration.
         */
        private function transit_days(array $transit_time): ?float
        {
        }
        /**
         * Get a transit time's unit in lowercase, with spaces for underscores.
         *
         * @since 5.3.9
         *
         * @param array $transit_time The quote's transit_time entry.
         *
         * @return string The unit, or an empty string when there is none.
         */
        private function transit_units(array $transit_time): string
        {
        }
        /**
         * Same-name quotes get __2, __3: the GPDT quote keeps the base id, then cost and transit time.
         *
         * @since 5.3.9
         * @since 5.4.1 The GPDT quote keeps the base id.
         *
         * @param array $rates    Mapped rates, with ids from their service names.
         * @param array $transits Each rate's transit_time entry, by the same index.
         *
         * @return array The same rates with unique ids.
         */
        private function make_ids_unique(array $rates, array $transits): array
        {
        }
        /**
         * Rate ids come from the service name, so they survive a new quote.
         *
         * @since 5.3.9
         *
         * @param string $label Quote display name.
         *
         * @return string
         */
        private function rate_id(string $label): string
        {
        }
        /**
         * Map a single quote entry to a WC rate array.
         *
         * Returns null if the entry should be skipped (missing or empty code, a missing, negative or
         * non-finite cost, or a display name with no text).
         *
         * @since 5.0.5
         *
         * @param array  $quote    Single quote entry.
         * @param string $quote_id Top-level quote ID from the response.
         *
         * @return array|null WC rate array or null when quote should be skipped.
         */
        private function map_quote(array $quote, string $quote_id): ?array
        {
        }
        /**
         * Get a GPDT quote's rate id and duties amount as rate meta.
         *
         * @since 5.4.1
         *
         * @param array  $quote    Single quote entry.
         * @param string $quote_id Top-level quote ID from the response.
         * @param string $code     The quote's code.
         *
         * @return array Meta entries, empty when the quote carries neither.
         */
        private function gpdt_meta(array $quote, string $quote_id, string $code): array
        {
        }
        /**
         * Get a quote's duties and taxes amount at the store's price decimals.
         *
         * The amount must be above zero and no more than the quote's cost. null, an
         * empty string, zero and an amount that rounds to zero at the store's price
         * decimals mean no amount; any other invalid value is logged and ignored.
         *
         * @since 5.4.1
         *
         * @param array  $quote    Single quote entry, with a display_name and a numeric cost.amount.
         * @param string $quote_id Top-level quote ID from the response.
         * @param string $code     The quote's code.
         *
         * @return string|null The amount, or null when there is none.
         */
        private function duties_taxes(array $quote, string $quote_id, string $code): ?string
        {
        }
        /**
         * Log a duties and taxes value that was not stored.
         *
         * A bad value repeats on every shipping recalculation, also for cached responses, so the
         * warning is written once an hour per service and the repeats go to the debug log. The
         * throttle is keyed on the service name, because ShipStation sends a new quote code on
         * every rates call. When the throttle cannot be read, the warning is written.
         *
         * @since 5.4.1
         *
         * @param mixed  $value    The value from the response.
         * @param string $reason   Why the value was not stored.
         * @param string $quote_id Top-level quote ID from the response.
         * @param string $code     The quote's code.
         * @param string $service  The quote's display name.
         *
         * @return void
         */
        private function log_invalid_duties($value, string $reason, string $quote_id, string $code, string $service): void
        {
        }
        /**
         * Format a ShipStation transit_time block into a human-readable delivery estimate.
         *
         * Returns an empty string when the duration is missing, non-numeric, or not positive.
         * The duration is rounded to the nearest whole unit. Known units (day, business day,
         * hour, week) are localized with correct singular/plural forms; a missing unit defaults
         * to days. An unrecognized unit is passed through sanitized of any markup.
         *
         * @since 5.2.1
         *
         * @param array $transit_time ShipStation transit_time block (duration, units).
         *
         * @return string Delivery estimate such as "2 days" or "1 business day", or '' when unavailable.
         */
        private function format_delivery_time(array $transit_time): string
        {
        }
    }
    /**
     * ShipStation checkout rates shipping method.
     *
     * @since 4.9.6
     */
    class Checkout_Rates_Shipping_Method extends \WC_Shipping_Method
    {
        /**
         * API client instance.
         *
         * @var Checkout_Rates_Api_Client_Interface|null
         */
        private $api_client = null;
        /**
         * Constructor.
         *
         * @since 4.9.6
         *
         * @param int $instance_id Shipping method instance ID.
         */
        public function __construct($instance_id = 0)
        {
        }
        /**
         * Define instance form fields.
         *
         * @since 4.9.6
         */
        public function init_form_fields()
        {
        }
        /**
         * Set the API client instance.
         *
         * @since 5.0.8
         *
         * @param Checkout_Rates_Api_Client_Interface $client API client.
         *
         * @return void
         */
        public function set_api_client(\WooCommerce\Shipping\ShipStation\Checkout\Checkout_Rates_Api_Client_Interface $client): void
        {
        }
        /**
         * Calculate shipping rates.
         *
         * @since 4.9.6
         *
         * @param array $package Shipping package.
         */
        public function calculate_shipping($package = array())
        {
        }
        /**
         * Charge a GPDT rate as freight only.
         *
         * ShipStation's cost.amount includes the prepaid duties and taxes, and WooCommerce
         * taxes the whole rate cost, so the duties are taken out before add_rate() and
         * store tax applies to the freight alone. The duties stay on the rate as meta
         * for the duties fee and the export to read. Only a rate carrying both the GPDT
         * rate id and a duties amount is a guaranteed quote; any other rate is charged
         * whole. No rate is charged below zero.
         *
         * @since 5.4.1
         *
         * @param array $rate Mapped rate array from Checkout_Rates_Response_Mapper.
         *
         * @return array The rate, with the freight as its cost.
         */
        private function freight_only(array $rate): array
        {
        }
        /**
         * Apply the mapped description and delivery time to the WC_Shipping_Rate object.
         *
         * The add_rate() method only maps id/label/cost/taxes/meta_data, so the native description
         * and delivery_time fields (WC 9.2+) that the block cart/checkout renders must be set on the
         * rate object after it is created. The classic checkout, which renders only the label, gets
         * these details appended at display time by Checkout_Rates_Classic_Label::append_details().
         *
         * @since 5.2.1
         *
         * @param \WC_Shipping_Rate $wc_rate The rate object add_rate() inserted into $this->rates.
         * @param array             $rate    Mapped rate array from Checkout_Rates_Response_Mapper.
         *
         * @return void
         */
        private function apply_rate_display_fields(\WC_Shipping_Rate $wc_rate, array $rate): void
        {
        }
        /**
         * Whether the current request is a checkout render or a checkout-driven AJAX/Store API call.
         *
         * Static and public so the cache guard in Checkout_Rates_Options can reuse the exact
         * same context definition when deciding whether a just-calculated package rate set was
         * produced in a context where this method could contribute rates (SHIPSTN-157). Reads
         * only request globals, never instance state.
         *
         * A subclass overriding this must declare it static too. PHP fatals at class-declaration
         * time on a non-static override, and the error is not catchable.
         *
         * @since 5.0.8
         * @since 5.3.0 Promoted to public static for reuse by the rate-cache guard.
         * @since 5.3.9 Filterable.
         *
         * @return bool
         */
        public static function is_checkout_context(): bool
        {
        }
        /**
         * Whether the request is a cart or checkout request, before the filter.
         *
         * @since 5.3.9
         *
         * @return bool
         */
        private static function request_is_checkout_context(): bool
        {
        }
    }
    /**
     * Stateless converter mapping WooCommerce units onto ShipStation-accepted ones.
     *
     * @since 5.0.9
     */
    final class ShipStation_Unit_Converter
    {
        /**
         * Dimension units accepted by the ShipStation Checkout Rates API.
         *
         * @var array<int, string>
         */
        private const ACCEPTED_DIMENSION_UNITS = array('in', 'cm');
        /**
         * Weight units accepted by the ShipStation Checkout Rates API.
         *
         * @var array<int, string>
         */
        private const ACCEPTED_WEIGHT_UNITS = array('oz', 'lbs', 'g', 'kg');
        /**
         * Convert a dimension value from the given store unit into a ShipStation-accepted unit.
         *
         * @since 5.0.9
         *
         * @param mixed  $value      Numeric value (int, float, or numeric string).
         * @param string $store_unit Source unit identifier (e.g. 'mm', 'in').
         *
         * @return array{value: float, unit: string}|null Converted value and target unit, or null if the
         *                                                input is non-numeric or the unit is unknown.
         */
        public static function convert_dimension($value, string $store_unit): ?array
        {
        }
        /**
         * Convert a weight value from the given store unit into a ShipStation-accepted unit.
         *
         * @since 5.0.9
         *
         * @param mixed  $value      Numeric value (int, float, or numeric string).
         * @param string $store_unit Source unit identifier (e.g. 'mg', 'kg').
         *
         * @return array{value: float, unit: string}|null Converted value and target unit, or null if the
         *                                                input is non-numeric or the unit is unknown.
         */
        public static function convert_weight($value, string $store_unit): ?array
        {
        }
        /**
         * Shared conversion driver.
         *
         * @param mixed                                              $value          Numeric value.
         * @param string                                             $store_unit     Source unit.
         * @param array<string, array{family: string, to_base: int}> $units          Validated unit table.
         * @param array<int, string>                                 $accepted_units ShipStation-accepted units.
         *
         * @return array{value: float, unit: string}|null
         */
        private static function convert($value, string $store_unit, array $units, array $accepted_units): ?array
        {
        }
        /**
         * Built-in dimension table (extensible via filter).
         *
         * Imperial base = inch. Metric base = millimetre.
         *
         * @return array<string, array{family: string, to_base: int}>
         */
        private static function dimension_units(): array
        {
        }
        /**
         * Built-in weight table (extensible via filter).
         *
         * Imperial base = ounce. Metric base = milligram.
         *
         * @return array<string, array{family: string, to_base: int}>
         */
        private static function weight_units(): array
        {
        }
        /**
         * Drop malformed table entries so third-party filters cannot break checkout rates.
         *
         * @param mixed $units Possibly-mutated unit table from the filter pipeline.
         *
         * @return array<string, array{family: string, to_base: int}>
         */
        private static function sanitize_units($units): array
        {
        }
    }
}
namespace WooCommerce\Shipping\ShipStation {
    /**
     * Creates and protects the ShipStation API user.
     *
     * WooCommerce runs a request authenticated by an API key as the key's owner.
     * The plugin's keys belong to this user, which holds only a ShipStation-specific
     * capability, granting no access to WooCommerce core configuration routes.
     * The account is not tied to a member of staff and cannot sign in.
     *
     * One user serves the whole install (the whole network on multisite). Its role
     * is registered and assigned per site: when a key is generated there, when the
     * site's keys are moved, or when a REST request runs as the user.
     *
     * @internal Not part of the plugin's public API.
     *
     * @since 5.4.2
     */
    final class API_User
    {
        /**
         * Role given to the API user.
         *
         * @var string
         */
        const ROLE = 'wc_shipstation_api';
        /**
         * Capabilities required of staff generating keys and of legacy key owners:
         * what wc_rest_check_manager_permissions() asks for
         * on the "system_status" and "attributes" contexts the ShipStation routes use.
         *
         * @var string[]
         */
        const CAPABILITIES = array('manage_woocommerce', 'manage_product_terms');
        /**
         * Capability accepted only by ShipStation REST permission callbacks.
         *
         * @var string
         */
        const CAPABILITY = 'manage_wc_shipstation';
        /**
         * User meta that marks the API user. The value is '1'.
         *
         * @var string
         */
        const USER_META = '_wc_shipstation_api_user';
        /**
         * Start of the API user's login. A marked user with another login is not the API user.
         *
         * @var string
         */
        const LOGIN_PREFIX = 'shipstation-';
        /**
         * Network option caching the API user's id.
         *
         * @var string
         */
        const USER_ID_OPTION = 'woocommerce_shipstation_api_user_id';
        /**
         * Network option listing the ids of deleted API users, so their keys can be
         * given to the replacement while keys of other deleted users stay refused.
         *
         * @var string
         */
        const FORMER_IDS_OPTION = 'woocommerce_shipstation_api_user_former_ids';
        /**
         * Per-site option set once the site's existing keys were moved to the API user.
         *
         * @var string
         */
        const SYNCED_OPTION = 'woocommerce_shipstation_api_user_synced';
        /**
         * Per-site option, not autoloaded, with what the key sync did on this site:
         * 'moved' maps each moved key id to its previous owner (the record needed to
         * undo the move; 0 when an earlier move changed the row and could not save
         * its record), 'skipped' lists key ids left alone because their owner could
         * not use them, 'fingerprints' maps each of those key ids to the key's
         * truncated_key, so a new key that gets a recorded id is not taken for it,
         * and 'move_error' and 'repair_error' hold the error code of the last failed
         * one-time move and repair, or ''. The full message goes to the log.
         *
         * @var string
         */
        const STATE_OPTION = 'woocommerce_shipstation_api_user_state';
        /**
         * Per-site transient set after a failed key move, so it is retried hourly and not on every request.
         *
         * @var string
         */
        const RETRY_TRANSIENT = 'woocommerce_shipstation_api_user_retry';
        /**
         * Option row that serialises creating the API user. Lives in the main site's options table.
         *
         * @var string
         */
        const LOCK_OPTION = 'woocommerce_shipstation_api_user_lock';
        /**
         * Seconds after which a creation lock left by a dead request is ignored.
         *
         * @var int
         */
        const LOCK_TTL_SECONDS = 30;
        /**
         * Value of the creation lock row this request wrote, or '' when it holds no lock.
         *
         * @var string
         */
        private static $lock_token = '';
        /**
         * Network option holding the multisite role upgrade: ROLE_UPGRADE_DONE once
         * every site's role is restricted, else the current pass ('after', the last
         * blog id done; 'failed', the blog ids whose write failed; 'retry_at').
         *
         * @var string
         */
        const ROLE_UPGRADE_OPTION = 'woocommerce_shipstation_restricted_roles';
        /**
         * ROLE_UPGRADE_OPTION value once every site's role is restricted.
         *
         * @var int
         */
        const ROLE_UPGRADE_DONE = 1;
        /**
         * Seconds before a pass with a failed site starts over.
         *
         * @var int
         */
        const ROLE_UPGRADE_RETRY_SECONDS = HOUR_IN_SECONDS;
        /**
         * Option row that serialises the network role upgrade. Lives in the main site's options table.
         *
         * @var string
         */
        const ROLE_UPGRADE_LOCK_OPTION = 'woocommerce_shipstation_role_upgrade_lock';
        /**
         * Seconds after which a role upgrade lock left by a dead request is ignored.
         *
         * @var int
         */
        const ROLE_UPGRADE_LOCK_TTL_SECONDS = 60;
        /**
         * Sites upgraded per request. A property so that the tests can lower it.
         *
         * @var int
         */
        private static $role_upgrade_batch_size = 50;
        /**
         * Query argument of the "deactivate anyway" link on a refused network deactivation.
         *
         * @var string
         */
        const DEACTIVATE_ANYWAY_ARG = 'wc_shipstation_deactivate_anyway';
        /**
         * Whether an administrator chose, in this request, to network-deactivate before the role upgrade finished.
         *
         * @var bool
         */
        private static $deactivation_confirmed = false;
        /**
         * Hook the one-time key move and the account protections.
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function register(): void
        {
        }
        /**
         * Hook the account protections alone. They do not need WooCommerce, so the
         * account stays protected while WooCommerce is inactive.
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function register_protection(): void
        {
        }
        /**
         * Persist restricted roles after WordPress starts switching role caches.
         *
         * Plugin loading is too early: wp_switch_roles_and_user() does nothing
         * before init, so a network loop there reads the originating site's roles.
         * Init also runs before admin deactivation and uninstall requests.
         *
         * @internal
         * @return void
         */
        public static function upgrade_roles(): void
        {
        }
        /**
         * Keep runtime protections active until every site's stored role is restricted.
         *
         * Runs before WordPress removes the plugin from active_sitewide_plugins.
         * Does not run another batch: init already did the bounded work for this request.
         *
         * A backstop for callers other than the Plugins screen, which
         * guard_network_deactivation_request() refuses earlier: deactivate_plugins()
         * saves the active list only after its loop, so stopping here leaves the
         * plugins before this one in a bulk call active with their deactivation
         * hooks already run.
         *
         * @internal
         *
         * @param mixed $plugin               Plugin basename being deactivated.
         * @param mixed $network_deactivating Whether this is a network deactivation.
         *
         * @return void
         */
        public static function guard_network_deactivation($plugin = '', $network_deactivating = false): void
        {
        }
        /**
         * Refuse a network deactivation from Network Admin > Plugins before
         * WordPress starts deactivating anything, so that a bulk action which
         * includes this plugin does not stop partway (see guard_network_deactivation()).
         *
         * The refusal links back here with DEACTIVATE_ANYWAY_ARG, which lets a
         * single deactivation through: an administrator must be able to turn the
         * plugin off while a site keeps failing the upgrade.
         *
         * @internal
         *
         * @return void
         */
        public static function guard_network_deactivation_request(): void
        {
        }
        /**
         * Stop the request while the network role upgrade is unfinished, unless the
         * administrator chose to deactivate anyway.
         *
         * @return void
         */
        private static function refuse_pending_network_deactivation(): void
        {
        }
        /**
         * The network role upgrade state, read past this request's option cache:
         * a stale completion marker must not allow a deactivation.
         *
         * @return int|array{after: int, failed: int[], retry_at: int}
         */
        private static function fresh_role_upgrade_state()
        {
        }
        /**
         * Restrict the role on the next batch of the network's sites.
         *
         * Network deactivation also stops the protections on sites that have not
         * received a request since the update, so each existing site's stored role
         * is upgraded once. One batch per request, under a lock, from a cursor
         * saved between requests, so no request walks the whole network. A pass
         * with a failed site starts over after ROLE_UPGRADE_RETRY_SECONDS.
         *
         * @return void
         */
        private static function upgrade_network_roles(): void
        {
        }
        /**
         * The network role upgrade state: ROLE_UPGRADE_DONE, or the current pass.
         *
         * @return int|array{after: int, failed: int[], retry_at: int}
         */
        private static function role_upgrade_state()
        {
        }
        /**
         * A network role upgrade pass from the first site.
         *
         * @param int $retry_at Unix time before which the pass does not start.
         *
         * @return array{after: int, failed: int[], retry_at: int}
         */
        private static function new_role_upgrade_pass(int $retry_at): array
        {
        }
        /**
         * Take the network role upgrade lock, without waiting: a busy lock means
         * another request is upgrading this batch. Same row pattern as the creation lock.
         *
         * @return string The lock row's value, or '' when this request does not hold the lock.
         */
        private static function acquire_role_upgrade_lock(): string
        {
        }
        /**
         * Extend only our unexpired lease. A paused worker must stop after a takeover.
         *
         * @param string $token Current lock token, replaced on a successful renewal.
         *
         * @return bool Whether this request still owns the lock.
         */
        private static function renew_role_upgrade_lock(string &$token): bool
        {
        }
        /**
         * Release the network role upgrade lock, unless another request took it over.
         *
         * @param string $token The value this request wrote.
         *
         * @return void
         */
        private static function release_role_upgrade_lock(string $token): void
        {
        }
        /**
         * Restrict this site's stored role atomically and verify the persisted value.
         *
         * WP_Role::remove_cap() mutates its in-memory copy even when the option
         * write fails. Do not use that copy to declare a security migration done.
         *
         * @param bool $rewritten Set to true when the stored role held other capabilities and was written.
         *
         * @return bool Whether the role is absent or safely persisted.
         */
        private static function upgrade_existing_role(bool &$rewritten = false): bool
        {
        }
        /**
         * Remove every hook this class adds. Used by the tests.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function unregister(): void
        {
        }
        /**
         * Whether a user id is the ShipStation API user.
         *
         * The marker alone is not enough: a marked row carried in by an import or a
         * site clone must not turn a real account into the API user.
         *
         * @since 5.4.2
         *
         * @param mixed $user_id User id.
         *
         * @return bool
         */
        public static function is_api_user($user_id): bool
        {
        }
        /**
         * Id of the existing API user, or 0 when there is none.
         *
         * The network option is only a cache. A cached id counts only while that
         * user is still the API user; otherwise the user is looked up by marker.
         *
         * @since 5.4.2
         *
         * @return int
         */
        public static function get_user_id(): int
        {
        }
        /**
         * Make sure the API user exists and holds exactly the ShipStation role on this site.
         *
         * @since 5.4.2
         *
         * @return int|\WP_Error User id, or why there is no usable API user.
         */
        public static function ensure()
        {
        }
        /**
         * Move this site's plugin-generated keys to the API user and record the result.
         *
         * Only the owner changes, so the key and secret saved in ShipStation keep
         * working. Does nothing, and creates no user, on a site without such keys.
         *
         * Keys with the plugin's secret prefix, and keys this method moved or left
         * alone before, are always looked at. Keys from before 5.0.8 have no prefix. They are known by
         * the description the plugin gave them, or by the legacy pointer option
         * while the row it names still mentions ShipStation (after a database
         * restore the pointer can name a key made for something else). A key the
         * merchant made by hand can match too, so these are moved only when
         * $include_legacy is true, which the one-time move in maybe_sync() passes.
         *
         * A key is left alone when its owner lacks a capability the routes check, or
         * was deleted and was not an API user: that key is refused today, and moving
         * it would make it work again for whoever still holds it.
         *
         * A repair runs on every settings view and in the daily key job. While no
         * API user exists and the retry time is not over (after a failed creation,
         * or while the keys table is missing), it does nothing and returns true.
         *
         * A callback of another plugin that throws during the sync is reported as an
         * error, like any other failure.
         *
         * @since 5.4.2
         *
         * @param bool $include_legacy Whether to also move unprefixed keys from before 5.0.8.
         *
         * @return true|\WP_Error
         */
        public static function sync_keys(bool $include_legacy = false)
        {
        }
        /**
         * Move this site's existing keys once. Runs on admin requests and in the daily key job.
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function maybe_sync(): void
        {
        }
        /**
         * Run the one-time move on an admin request by someone who manages WooCommerce.
         *
         * WordPress also fires admin_init for signed-out admin-ajax.php and
         * admin-post.php requests. A visitor must not be the one who creates the API user and
         * moves the keys; the daily key job covers stores nobody signs in to.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function maybe_sync_on_admin_request(): void
        {
        }
        /**
         * Error codes of the last failed one-time move and repair on this site, '' where it worked.
         *
         * @since 5.4.2
         *
         * @return array{move:string,repair:string}
         */
        public static function get_errors(): array
        {
        }
        /**
         * Ids of this site's keys left alone because their owner could not use them.
         * The key list shows them, prefixed or not, and can delete them. It marks them
         * refused, except a key whose owner still passes the order and inventory routes.
         *
         * @since 5.4.2
         *
         * @return int[]
         */
        public static function get_skipped_key_ids(): array
        {
        }
        /**
         * Ids of this site's keys the plugin moved to the API user. Keys from before
         * 5.0.8 among them have no prefix, so the key list shows them by this record.
         *
         * @since 5.4.2
         *
         * @return int[]
         */
        public static function get_moved_key_ids(): array
        {
        }
        /**
         * Put the API user back to exactly the ShipStation role when a REST request
         * runs as that user: without the role, for example after the user was
         * removed from this site, or with a capability someone added.
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function repair_current_user(): void
        {
        }
        /**
         * Put the API user back to exactly the ShipStation role before any REST
         * request it makes is routed, not only a ShipStation one: a capability added
         * to the role would otherwise reach the other WooCommerce routes until the
         * next ShipStation request.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param mixed $result Response to short-circuit with, or null.
         *
         * @return mixed
         */
        public static function repair_before_rest_dispatch($result)
        {
        }
        /**
         * Whether the user holds the ShipStation role and nothing else on this site,
         * and the role holds exactly its capabilities.
         *
         * @param int $user_id API user id.
         *
         * @return bool
         */
        private static function holds_exactly_the_role(int $user_id): bool
        {
        }
        /**
         * First capability of the role the current user lacks, or '' when it has them all.
         *
         * @return string
         */
        private static function first_missing_capability(): string
        {
        }
        /**
         * Refuse a sign-in as the API user.
         *
         * On wp_authenticate_user this runs before the password is checked, so a
         * right and a wrong password get the same answer. On authenticate it catches
         * a user resolved by any other sign-in method.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param \WP_User|\WP_Error|null $user Sign-in result so far.
         *
         * @return \WP_User|\WP_Error|null
         */
        public static function deny_login($user)
        {
        }
        /**
         * Refuse a password reset for the API user.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param bool|\WP_Error $allow   Whether the reset is allowed.
         * @param int           $user_id User asking for the reset.
         *
         * @return bool|\WP_Error
         */
        public static function deny_password_reset($allow, $user_id)
        {
        }
        /**
         * Turn application passwords off for the API user.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param bool    $available Whether application passwords are available.
         * @param \WP_User $user      User being checked.
         *
         * @return bool
         */
        public static function deny_application_passwords($available, $user)
        {
        }
        /**
         * Stop every user, super admins included, from deleting the API user,
         * removing it from a site, changing its role, or switching to it.
         *
         * The plural capabilities are covered too: WooCommerce's customers endpoint
         * checks delete_users with the user id. Editing stays allowed, because
         * WooCommerce checks edit_user before an administrator may edit or revoke a
         * key on its REST API keys screen.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param string[] $caps    Primitive capabilities required.
         * @param string   $cap     Capability being checked.
         * @param int      $user_id User the check is for.
         * @param array    $args    Extra arguments; the first is the target user id.
         *
         * @return string[]
         */
        public static function protect_user($caps, $cap, $user_id, $args)
        {
        }
        /**
         * Leave the API user out of a bulk role change or delete on the Users screens.
         *
         * WordPress shows its checkbox to anyone who can list users, then checks each
         * selected user inside the loop and stops at the API user, after the users
         * before it were already changed. Only removes an id: users.php still checks
         * the nonce and every remaining user.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function skip_in_bulk_actions(): void
        {
        }
        /**
         * Leave the API user out of a bulk role change or removal on Network Admin >
         * Sites > Edit > Users.
         *
         * That screen stops at the API user on a role change, after the users before
         * it were already changed. Its removal checks no single user, so it would
         * take the API user off the site, from the bulk list or from a single
         * `user` id in the URL. When only the API user was selected, the list is
         * dropped, so the screen says no user was selected instead of reporting a
         * change.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function skip_in_site_bulk_actions(): void
        {
        }
        /**
         * Drop the API user's id from a bulk action's list of users, and remember to say so.
         *
         * @param string   $field          Request field holding the selected user ids.
         * @param string[] $actions        Bulk actions to filter.
         * @param bool     $drop_if_empty  Whether to remove the field when only the API user was selected.
         *
         * @return void
         */
        private static function leave_out_of_bulk_action(string $field, array $actions, bool $drop_if_empty = false): void
        {
        }
        /**
         * Say once that a bulk action left out the API user.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @return void
         */
        public static function skipped_in_bulk_notice(): void
        {
        }
        /**
         * Keep the role out of role pickers, so it cannot be given to another user.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param array<string, array> $roles Editable roles, keyed by role name.
         *
         * @return array<string, array>
         */
        public static function hide_role($roles)
        {
        }
        /**
         * Log that the API user is being deleted, and remember its id. Its keys stop
         * working: WooCommerce deletes them when the user is deleted from a single
         * site, and a network delete leaves them without an owner until the next key sync gives them to the
         * replacement.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param int $user_id User being deleted.
         *
         * @return void
         */
        public static function log_deletion($user_id): void
        {
        }
        /**
         * Keep the API user out of the network's super admin list, on read and on save.
         *
         * A super admin passes every capability check whatever its role. The network
         * user-edit screen grants super admin without a per-user capability check,
         * and the list can also be written directly, which fires no grant action.
         * Filtering the read covers an entry saved while the plugin was inactive.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param mixed $logins Super admin logins.
         *
         * @return mixed
         */
        public static function drop_from_super_admins($logins)
        {
        }
        /**
         * Clear any role or capability but the ShipStation role from the API user,
         * on whichever site it was written.
         *
         * Some screens and WP-CLI set a role without the per-user capability check
         * protect_user() answers, and a role or capability can also be added with
         * add_cap() or by writing the meta row. Watching the stored row covers every
         * one of those paths, including a stale WP_User object that writes its old
         * roles back. The user is left with no role until its next REST request, or
         * a key sync, gives the ShipStation role back.
         *
         * @internal
         *
         * @since 5.4.2
         *
         * @param int    $meta_id  Meta row id.
         * @param int    $user_id  User the meta belongs to.
         * @param string $meta_key Meta key.
         * @param mixed  $value    Meta value written.
         *
         * @return void
         */
        public static function guard_capabilities($meta_id, $user_id, $meta_key, $value): void
        {
        }
        /**
         * Find the keys to move, make sure the API user exists, and move them.
         *
         * @param bool $include_legacy Whether to also move unprefixed keys from before 5.0.8.
         *
         * @return true|\WP_Error
         */
        private static function move_keys(bool $include_legacy)
        {
        }
        /**
         * Whether a key owner's keys may move to the API user: the owner holds every
         * capability the routes check, so the key works today, or the owner was a
         * deleted API user. A key of any other deleted user is refused today and
         * must stay refused.
         *
         * @param int   $owner_id   Key owner.
         * @param int[] $former_ids Ids of deleted API users.
         *
         * @return bool
         */
        private static function owner_may_move(int $owner_id, array $former_ids): bool
        {
        }
        /**
         * Ids of deleted API users.
         *
         * @return int[]
         */
        private static function get_former_user_ids(): array
        {
        }
        /**
         * Record the id of a deleted API user.
         *
         * @param int $user_id Deleted API user.
         *
         * @return void
         */
        private static function remember_former_user(int $user_id): void
        {
        }
        /**
         * Descriptions the plugin gave its keys before 5.0.8.
         *
         * The description was stored in the language of the person who generated
         * the key, so every installed language is tried, not only the current one.
         *
         * @return string[]
         */
        private static function legacy_descriptions(): array
        {
        }
        /**
         * Read the sync state of this site.
         *
         * @return array{moved:array<int,int>,skipped:int[],fingerprints:array<int,string>,move_error:string,repair_error:string}
         */
        private static function get_state(): array
        {
        }
        /**
         * Whether a key row is one the key sync moved or left alone: its id is
         * recorded, and so is its truncated key, or no fingerprint was recorded for it.
         *
         * @since 5.4.2
         *
         * @param int    $key_id        Row id.
         * @param string $truncated_key Row truncated_key.
         *
         * @return bool
         */
        public static function is_recorded_key(int $key_id, string $truncated_key): bool
        {
        }
        /**
         * Whether ShipStation can use a key from before 5.0.8 that this user owns:
         * the API user owns it, or its owner still holds `manage_product_terms`,
         * which passes the order and inventory routes. The key list and the
         * Credentials section both ask here, so they name the same keys as refused.
         *
         * @since 5.4.3
         *
         * @param int $owner_id Owner of the key row.
         *
         * @return bool
         */
        public static function owner_can_use_key(int $owner_id): bool
        {
        }
        /**
         * Whether a state records a key row, by id and fingerprint.
         *
         * @param array  $state         State from get_state().
         * @param int    $key_id        Row id.
         * @param string $truncated_key Row truncated_key.
         *
         * @return bool
         */
        private static function is_recorded(array $state, int $key_id, string $truncated_key): bool
        {
        }
        /**
         * Record the fingerprint of every moved and skipped key, and drop the rest.
         *
         * @param array              $state     State from get_state().
         * @param array<int, string> $truncated Truncated keys read in this sync, by key id.
         *
         * @return array
         */
        private static function with_fingerprints(array $state, array $truncated): array
        {
        }
        /**
         * Read the sync state from the database, not from this request's options cache.
         *
         * @return array{moved:array<int,int>,skipped:int[],fingerprints:array<int,string>,move_error:string,repair_error:string}
         */
        private static function get_fresh_state(): array
        {
        }
        /**
         * Forget a deleted key, so a new key that gets its id is not taken for a plugin key.
         *
         * @since 5.4.2
         *
         * @param int $key_id Deleted key id.
         *
         * @return void
         */
        public static function forget_key(int $key_id): void
        {
        }
        /**
         * Save the sync state of this site.
         *
         * @param array{moved:array<int,int>,skipped:int[],fingerprints:array<int,string>,move_error:string,repair_error:string} $state State from get_state().
         *
         * @return bool Whether the stored state holds every moved and skipped key, and every fingerprint, of the given one.
         */
        private static function save_state(array $state): bool
        {
        }
        /**
         * Write to the plugin log. WooCommerce, and so its logger, can be inactive
         * while the account protections still run.
         *
         * @param string $level   Logger method: info, warning or error.
         * @param string $message Message.
         *
         * @return void
         */
        private static function log(string $level, string $message): void
        {
        }
        /**
         * Register the role on this site, or put its capabilities back.
         *
         * The display name is stored as given, so it is not translated here.
         *
         * @return bool Whether anything changed.
         */
        private static function ensure_role(): bool
        {
        }
        /**
         * Leave the user with the ShipStation role and nothing else on this site.
         *
         * @param int $user_id API user id.
         *
         * @return bool Whether anything changed.
         */
        private static function reset_user_role(int $user_id): bool
        {
        }
        /**
         * Create the API user, one request at a time.
         *
         * WordPress saves the marker a few queries after the user row, so two
         * requests checking for a marked user at the same moment would each create
         * one. A lock row makes the second request wait for the first.
         *
         * @return int|\WP_Error
         */
        private static function create_user()
        {
        }
        /**
         * Insert the API user row.
         *
         * Another plugin's callback can throw after the row is inserted and before
         * the marker is saved (wp_set_password, the user meta hooks, user_register),
         * and a filter can drop the marker. The row is then found by its login and
         * finished, or deleted when it cannot be marked, so a failed attempt leaves
         * no unmarked account behind.
         *
         * @return int|\WP_Error
         */
        private static function insert_user()
        {
        }
        /**
         * Delete an account this request created for the API user but could not mark.
         *
         * @param int $user_id Account created by insert_user().
         *
         * @return bool Whether the account is gone.
         */
        private static function delete_unmarked_user(int $user_id): bool
        {
        }
        /**
         * Lowest id among the users that are the API user, or 0. Reads the database, not a cached query.
         *
         * @return int
         */
        private static function find_marked_user_id(): int
        {
        }
        /**
         * Take the creation lock: insert a row that the options table's unique
         * option_name index allows only once. Written directly so that no options
         * cache answers for it, and to the main site's table so that every site of
         * a network shares it.
         *
         * @return bool|\WP_Error Whether this request holds the lock, or why the lock row could not be written.
         */
        private static function acquire_creation_lock()
        {
        }
        /**
         * Release the creation lock this request holds. A lock another request took
         * over, after this one went stale, has another value and is left alone.
         *
         * @return void
         */
        private static function release_creation_lock(): void
        {
        }
        /**
         * Options table that holds the creation lock: the main site's.
         *
         * @return string
         */
        private static function lock_table(): string
        {
        }
        /**
         * Whether WooCommerce's API keys table exists on this site.
         *
         * @return bool|null Null when the check itself failed.
         */
        private static function keys_table_exists(): ?bool
        {
        }
    }
    /**
     * Auth_Controller Class
     *
     * Manages authentication data display and WooCommerce API key generation.
     */
    class Auth_Controller
    {
        /**
         * Option name for storing WooCommerce API key ID.
         *
         * @var string
         */
        const API_KEY_ID_OPTION = 'woocommerce_shipstation_api_key_id';
        /**
         * Plaintext prefix prepended to every plugin-generated consumer_key.
         *
         * Combined with a 35-char `wc_rand_hash()` tail this keeps the total
         * plaintext at 43 chars, matching WooCommerce's own `ck_<40-hex>` shape
         * and leaving room inside the hashed `consumer_key char(64)` column and
         * the `truncated_key char(7)` column without adjustment.
         *
         * Surfaced in logs so a support engineer can tell at a glance whether a
         * key was generated by this plugin or pasted in by hand.
         *
         * @since 5.0.8
         *
         * @var string
         */
        const API_KEY_PREFIX = 'ck_wcss_';
        /**
         * Plaintext prefix prepended to every plugin-generated consumer_secret.
         *
         * Stored verbatim in `consumer_secret char(43)`, so this prefix tells which
         * rows this plugin minted, without false-positive risk against
         * merchant-created keys. The inline credentials section, the settings-tab
         * key list and the per-row delete ({@see delete_plugin_key_row()}) use it.
         * The key list and the delete also accept unprefixed rows from before 5.0.8
         * that the ShipStation API user key sync moved or left alone
         * ({@see API_User::get_moved_key_ids()}, {@see API_User::get_skipped_key_ids()}).
         *
         * Length budget: prefix (8) + `wc_rand_hash()` tail (35) = 43, exactly
         * filling `char(43)`. A longer total would silently truncate on insert
         * in non-strict SQL mode and break authentication.
         *
         * @since 5.0.8
         *
         * @var string
         */
        const API_SECRET_PREFIX = 'cs_wcss_';
        /**
         * Legacy plaintext prefix on consumer_key rows minted by the short-lived
         * two-key-set design (SHIPSTN-142).
         *
         * No longer minted: a WC REST API key is transport-agnostic — the same key
         * authenticates a direct request and a WordPress.com-proxied one, so the
         * separate "WPCOM" key set was a distinction without an external difference
         * (decided 2026-06-15). The single go-forward prefix is {@see API_KEY_PREFIX}.
         * This prefix is still RECOGNIZED everywhere (plugin-row lookups, the
         * prefix-guarded delete, the orphan prune) so rows minted on the interim
         * design stay manageable.
         *
         * @since 5.2.0
         *
         * @var string
         */
        const WPCOM_API_KEY_PREFIX = 'ck_wcsw_';
        /**
         * Legacy plaintext prefix on consumer_secret rows from the two-key-set design.
         *
         * Retained as a recognized "plugin-minted" marker alongside
         * {@see API_SECRET_PREFIX}; nothing mints it anymore (see
         * {@see WPCOM_API_KEY_PREFIX}). The plugin-row lookups, per-row delete, and
         * orphan prune all treat both prefixes as the one plugin key set.
         *
         * @since 5.2.0
         *
         * @var string
         */
        const WPCOM_API_SECRET_PREFIX = 'cs_wcsw_';
        /**
         * Option storing per-key mint metadata, keyed by `key_id`.
         *
         * `woocommerce_api_keys` has no created/minted timestamp column (`key_id`
         * gives creation order, not time), so the plugin records mint time itself:
         * `{ <key_id>: { minted_at: <epoch> } }`. Written at mint in
         * {@see insert_api_key_row()} and cleaned on delete in
         * {@see delete_plugin_key_row()}. Drives the "Minted" column (later slice)
         * and the age check in the orphan prune. Presence of an entry also marks a
         * row as "plugin-minted with intent".
         *
         * @since 5.2.0
         *
         * @var string
         */
        const KEY_META_OPTION = 'woocommerce_shipstation_key_meta';
        /**
         * Action Scheduler hook for the daily orphan-key prune.
         *
         * @since 5.2.0
         *
         * @var string
         */
        const PRUNE_HOOK = 'woocommerce_shipstation_prune_orphan_keys';
        /**
         * Action Scheduler group for the orphan-key prune action.
         *
         * @since 5.2.0
         *
         * @var string
         */
        const PRUNE_GROUP = 'woocommerce-shipstation';
        /**
         * Option name for the atomic single-flight lock guarding key generation.
         *
         * @since 5.0.8
         *
         * @var string
         */
        const GEN_LOCK_OPTION = 'woocommerce_shipstation_generate_keys_lock';
        /**
         * Maximum age of the generation lock before it's treated as stale and cleared.
         *
         * Generation should take well under a second; 30s is comfortably above any
         * legitimate runtime and well below any merchant-perceptible wait.
         *
         * @since 5.0.8
         *
         * @var int
         */
        const GEN_LOCK_TTL_SECONDS = 30;
        /**
         * Default "active" recency window in seconds: the single source of truth for
         * how recently ShipStation must have pinged for a key/route to count as
         * connected (24h). Exposed as a constant so the connection UI can derive its
         * tiers from it (e.g. the "Last sync" freshness colours: green under half this,
         * red past all of it). {@see active_window_seconds()} applies the filter on top.
         *
         * @since 5.2.0
         *
         * @var int
         */
        const ACTIVE_WINDOW_SECONDS = DAY_IN_SECONDS;
        /**
         * Optional injected WPCOM connection facade. Null resolves through Main at
         * call time. Injected in tests so WPCOM mode is exercisable without the
         * Main singleton.
         *
         * @var WPCOM_Connection|null
         */
        private ?\WooCommerce\Shipping\ShipStation\WPCOM_Connection $connection_override;
        /**
         * Constructor
         *
         * @param WPCOM_Connection|null $connection Optional injected WPCOM connection facade.
         */
        public function __construct(?\WooCommerce\Shipping\ShipStation\WPCOM_Connection $connection = null)
        {
        }
        /**
         * Enqueue scripts and styles for auth display.
         */
        public function enqueue_scripts()
        {
        }
        /**
         * Look up the most recent woocommerce_api_keys row that this plugin
         * generated, identified by either recognized plugin prefix on its
         * `consumer_secret` column ({@see API_SECRET_PREFIX} or the legacy
         * {@see WPCOM_API_SECRET_PREFIX} — both are the one plugin key set now).
         *
         * `consumer_secret` is stored as plaintext in `char(43)`, so a LIKE
         * match against the prefix is reliable and locale-independent.
         * `consumer_key` is stored hashed and cannot be used for the lookup.
         *
         * Pre-5.0.8 rows (no prefix) intentionally cannot be matched here: their
         * ownership is ambiguous from the DB alone, so the legacy
         * `API_KEY_ID_OPTION` pointer remains the only safe identification for
         * them.
         *
         * @return array|null ['key_id' => int, 'truncated_key' => string] for the most recent plugin-prefixed row, or null if none exists.
         */
        private function find_plugin_prefixed_api_key_row(): ?array
        {
        }
        /**
         * Generate new WooCommerce REST API credentials for the direct key set.
         *
         * @return array API credentials.
         */
        private function generate_api_credentials(): array
        {
        }
        /**
         * Insert a woocommerce_api_keys row for one key set.
         *
         * Set-agnostic core shared by the direct and WPCOM mint paths; callers own
         * any option bookkeeping (e.g. {@see API_KEY_ID_OPTION}) and sweeping.
         *
         * @since 5.2.0
         *
         * @param string $key_prefix    Plaintext consumer_key prefix (8 chars).
         * @param string $secret_prefix Plaintext consumer_secret prefix (8 chars).
         * @param string $description   Row description shown in WC's REST API key list.
         *
         * @return array ['consumer_key', 'consumer_secret', 'api_key_id'], or empty array on DB failure.
         */
        private function insert_api_key_row(string $key_prefix, string $secret_prefix, string $description): array
        {
        }
        /**
         * Read the per-key mint metadata map ({@see KEY_META_OPTION}).
         *
         * @since 5.2.0
         *
         * @return array<int, array> Map of key_id => metadata (e.g. ['minted_at' => int]).
         */
        public static function get_key_meta(): array
        {
        }
        /**
         * Record the mint timestamp for a freshly inserted key row.
         *
         * `woocommerce_api_keys` has no created column, so the plugin keeps its own
         * timestamp keyed by `key_id`. Stored non-autoloaded — it's read only on the
         * settings tab and by the prune.
         *
         * @since 5.2.0
         *
         * @param int $key_id Inserted row id.
         *
         * @return void
         */
        private static function record_key_minted_at(int $key_id): void
        {
        }
        /**
         * Return the recorded mint time for a key row, or null when unknown.
         *
         * Null means the row predates mint-time tracking (or its meta was cleaned):
         * its age is unknowable, so the prune leaves it alone.
         *
         * @since 5.2.0
         *
         * @param int $key_id Row id.
         *
         * @return int|null Epoch seconds, or null when no mint time is recorded.
         */
        public static function get_key_minted_at(int $key_id): ?int
        {
        }
        /**
         * Stamp a mint time on any plugin key row that lacks one (keys minted before
         * mint-time tracking existed). Uses "now" as the baseline, so a never-used
         * legacy key — already an orphan, since it never authenticated — joins the
         * normal lifecycle: it shows the auto-remove countdown and is pruned after the
         * TTL. Idempotent and cheap; only writes when something is missing.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public static function backfill_missing_minted_at(): void
        {
        }
        /**
         * Distinct transports a plugin key has authenticated over, for the key
         * list's "Type" column. Delegates to the connection log (custom table).
         *
         * @since 5.2.0
         *
         * @param int $key_id Row id.
         *
         * @return string[] Subset of ['wpcom', 'direct']; empty when never observed.
         */
        public static function get_key_transports(int $key_id): array
        {
        }
        /**
         * Whether a plaintext consumer_secret carries one of the recognized plugin
         * prefixes — i.e. this plugin minted the row (current or legacy interim
         * set). The REST gate uses it to scope transport recording to our own keys.
         *
         * @since 5.2.0
         *
         * @param string $consumer_secret Plaintext secret from the keys table.
         *
         * @return bool
         */
        public static function is_plugin_secret(string $consumer_secret): bool
        {
        }
        /**
         * Whether a key row is one of the plugin's keys: it has a plugin prefix, or
         * it is a key from before 5.0.8 that the API user key sync moved or left
         * alone. The REST gate uses it to scope connection recording.
         *
         * @since 5.4.3
         *
         * @param int    $key_id          Row id.
         * @param string $truncated_key   Row truncated_key.
         * @param string $consumer_secret Plaintext secret from the keys table.
         *
         * @return bool
         */
        public static function is_plugin_key_row(int $key_id, string $truncated_key, string $consumer_secret): bool
        {
        }
        /**
         * Drop the mint metadata for a key row that is being deleted.
         *
         * @since 5.2.0
         *
         * @param int $key_id Row id.
         *
         * @return void
         */
        private static function forget_key_meta(int $key_id): void
        {
        }
        /**
         * State for the inline connection/credentials section on the settings tab
         * (SHIPSTN-142). Replaces the auth modal's AJAX-loaded state with a
         * server-rendered one.
         *
         * `cred_state` is one of:
         *  - 'reference': a plugin key exists — show the consumer key's last 7 chars,
         *    the stored consumer secret, the auth key, and the Store URL.
         *    A key from before 5.0.8 that ShipStation can still use counts too: the
         *    saved one, or the newest one when none was saved.
         *  - 'refused': the saved key (or, when none was saved, every key) is one
         *    from before 5.0.8 that ShipStation refuses: name it and prompt to Generate.
         *  - 'missing': the API_KEY_ID_OPTION pointer is set but no plugin row exists
         *    (deleted externally) — show the recovery notice. A key from before 5.0.8
         *    does not stand in for the deleted key the pointer names.
         *  - 'none': no plugin key has ever been generated — prompt to Generate.
         *
         * `last_access` is when the current key ('reference') was last used, as a Unix
         * timestamp, or 0 when it never was.
         *
         * The full consumer key is never returned (it is hashed at rest); only a fresh
         * Generate reveals it.
         *
         * @since 5.4.3 Recognizes keys from before 5.0.8, adds the 'refused' state and `last_access`.
         *
         * @return array{cred_state:string,conn_url:string,auth_key:string,truncated_key:string,consumer_secret:string,last_access:int}
         */
        public function get_connection_section_data(): array
        {
        }
        /**
         * A key row's `last_access` as a Unix timestamp, or 0 when the key was never
         * used. WooCommerce stores it in site time; a never-used row reads NULL, or
         * the zero datetime in some MySQL modes.
         *
         * @since 5.4.3
         *
         * @param mixed $last_access The row's last_access.
         *
         * @return int
         */
        private static function last_access_timestamp($last_access): int
        {
        }
        /**
         * The key from before 5.0.8 that ShipStation can use, and the one it refuses,
         * among the keys the API user key sync moved or left alone: the saved key,
         * or the newest of each when no key id was saved.
         *
         * These keys have no plugin prefix, so {@see get_latest_wpcom_key()} cannot
         * find them. ShipStation can use a key while {@see API_User::owner_can_use_key()}
         * says so, as in the settings key list. Only the secret of a key the API user
         * owns is returned: another owner's key is not the plugin's to show.
         *
         * When the store saved a key id, that key is the one ShipStation was given,
         * so only that key is looked at: it is returned as usable or refused, and no
         * other key stands in for it. If it is not among these keys any more (it was
         * a newer key, or it was deleted outside the plugin), both are null.
         *
         * @since 5.4.3
         *
         * @param int $pointer_id Key id from API_KEY_ID_OPTION, or 0 when none was saved.
         *
         * @return array{0:array|null,1:array|null} Usable key, refused key; each ['key_id' => int, 'truncated_key' => string, 'consumer_secret' => string, 'last_access' => string|null] or null.
         */
        private function get_latest_legacy_keys(int $pointer_id): array
        {
        }
        /**
         * Resolve the URL the merchant should paste into ShipStation's "Store URL"
         * field. With WPCOM transport active and the site Jetpack-connected, that's
         * the WPCOM proxy entry point; otherwise (or while a disconnect is pending,
         * when the merchant is being told to set up the direct route) it's the
         * merchant's own site URL.
         *
         * The proxy URL routes ShipStation traffic via WordPress.com (which signs
         * each call with the blog token before forwarding to the merchant), so a
         * merchant whose site is firewalled / behind a security plugin only needs
         * to allowlist `*.wordpress.com` rather than reverse-engineer their host's
         * blocking layer. The plugin's REST gate accepts both transports
         * identically; the URL surfaced in the credentials section decides which one
         * ShipStation actually uses.
         *
         * @since 5.0.5
         *
         * @return string Site or proxy URL, without a trailing slash.
         */
        private function get_conn_url_for_shipstation(): string
        {
        }
        /**
         * Resolve the WPCOM connection facade (injected in tests, else via Main).
         *
         * @return WPCOM_Connection|null
         */
        private function get_connection(): ?\WooCommerce\Shipping\ShipStation\WPCOM_Connection
        {
        }
        /**
         * List every plugin-generated key row (both sets), newest first.
         *
         * Rows are identified by the set prefixes on the plaintext
         * `consumer_secret`, plus the keys from before 5.0.8 that were moved to the
         * ShipStation API user or left alone because their owner could not use
         * them, which have no prefix. Other merchant-created keys never appear here.
         * A hand-made key described "ShipStation Integration" can be among the
         * moved or skipped rows, because the one-time move cannot tell it apart.
         * Powers the settings-tab key list from which the merchant retires old pairs.
         *
         * @since 5.2.0
         *
         * @return array[] Each: ['key_id' => int, 'user_id' => int, 'transports' => string[], 'transport_last_seen' => array<string,string>, 'description' => string, 'truncated_key' => string, 'last_access' => string|null, 'is_prefixed' => bool].
         */
        public static function get_plugin_key_rows(): array
        {
        }
        /**
         * Whether the current user may delete a key row through the plugin's key list.
         *
         * A prefixed row is the plugin's. A row from before 5.0.8 is deletable while
         * the ShipStation API user owns it after the move. A row the key sync left
         * alone may still work on other routes as its owner, so it follows
         * WooCommerce's revoke rule: the current user can edit the owner, which
         * includes the owner itself. A key whose owner was deleted works nowhere, so
         * anyone who manages the key list may delete it.
         *
         * @internal The row values must come from the database, as in {@see delete_plugin_key_row()}.
         *
         * @since 5.4.2
         *
         * @param int  $key_id      Row id.
         * @param int  $owner_id    Row owner.
         * @param bool $is_prefixed Whether the row's consumer secret has a plugin prefix.
         *
         * @return bool
         */
        public static function current_user_may_delete_key_row(int $key_id, int $owner_id, bool $is_prefixed): bool
        {
        }
        /**
         * Delete one plugin-generated key row by id.
         *
         * Checks {@see current_user_may_delete_key_row()} first, so a row that is
         * neither prefixed nor recorded by the API user key sync can never be
         * deleted through this path no matter what id is posted, and the delete is
         * bound to the owner that was checked.
         *
         * @since 5.2.0
         *
         * @param int $key_id Row to delete.
         *
         * @return bool True when a plugin-generated row was deleted.
         */
        public static function delete_plugin_key_row(int $key_id): bool
        {
        }
        /**
         * Fetch the most recent plugin key row of either recognized prefix, or null
         * when none exists.
         *
         * Used to report `keys_exist` and the `truncated_key` for the inline
         * credentials section ({@see get_connection_section_data()}). Since the
         * two-key-set collapse this resolves the one plugin key set (both legacy
         * prefixes). The full consumer key (hashed at rest) is revealed only at
         * generation time, never re-rendered from here.
         *
         * @since 5.2.0
         *
         * @since 5.4.3 Returns `last_access` too.
         *
         * @return array|null ['key_id' => int, 'truncated_key' => string, 'consumer_secret' => string, 'last_access' => string|null], or null.
         */
        public function get_latest_wpcom_key(): ?array
        {
        }
        /**
         * Atomically acquire the generation lock, or return false if another
         * request already holds it.
         *
         * Two near-simultaneous generate requests (a double-clicked Generate button,
         * a second admin tab) can both POST to ajax_generate_new_keys. Generation is
         * non-destructive, so the hazard is no longer a mutual sweep but a duplicate
         * mint: both inserts succeed and race to write {@see API_KEY_ID_OPTION},
         * leaving an orphaned extra pair and an option that may track a different row
         * than the one whose plaintext a given tab displayed. The lock serialises
         * generation so a single click mints a single pair.
         *
         * Implemented via add_option(), which is atomic at the DB level (UNIQUE
         * constraint on option_name) and works without an object cache. The
         * stale-clear path is also race-safe: if two requests both observe an
         * expired lock and both delete + add_option(), the UNIQUE constraint
         * still picks exactly one winner.
         *
         * `add_option()` returns false for any failure — option already exists
         * (genuine contention) or a transient DB write error. After a false
         * return we re-read the option to disambiguate: an existing lock value
         * means real contention, while no value means the write failed and the
         * caller can retry on the merchant's next attempt. The DB-error case is
         * surfaced via the logger so support can trace it without confusing the
         * merchant.
         *
         * @return bool True if the lock was acquired by this request.
         */
        private function acquire_generation_lock(): bool
        {
        }
        /**
         * Release the generation lock.
         */
        private function release_generation_lock(): void
        {
        }
        /**
         * AJAX handler for generating new API keys.
         */
        public function ajax_generate_new_keys()
        {
        }
        /**
         * AJAX handler for deleting one plugin-generated API key row from the
         * settings-tab key list (SHIPSTN-142).
         *
         * @since 5.2.0
         */
        public function ajax_delete_api_key()
        {
        }
        /**
         * Wire the daily orphan-key prune: register the action handler and ensure
         * the recurring Action Scheduler job is scheduled.
         *
         * Called once from {@see Main::init()} (on plugins_loaded). Scheduling is
         * deferred to `init` so Action Scheduler is loaded before we query it.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public static function register_orphan_prune(): void
        {
        }
        /**
         * Ensure a single daily recurring Action Scheduler action is scheduled.
         *
         * Idempotent: no-ops when one is already scheduled, so it can run on every
         * load. No-ops too when Action Scheduler is unavailable (it ships with
         * WooCommerce, so this only guards the rare pre-init / partial-install path).
         *
         * @since 5.2.0
         *
         * @return void
         */
        public static function schedule_orphan_prune(): void
        {
        }
        /**
         * Cancel the recurring orphan-prune action. Called on plugin deactivation.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public static function unschedule_orphan_prune(): void
        {
        }
        /**
         * The orphan-key TTL in seconds: how long a provisional (never-used) plugin
         * key may live before the prune removes it. Default 48h, filterable.
         *
         * 48h is safe because ShipStation validates a custom store on save by
         * calling the export endpoint, which stamps `last_access` within minutes — a
         * pair with zero auth after 48h was never wired into ShipStation.
         *
         * @since 5.2.0
         *
         * @return int Seconds.
         */
        public static function orphan_ttl_seconds(): int
        {
        }
        /**
         * The "active" window in seconds: how recently ShipStation must have pinged a
         * key (its `last_access`) for the key to count as actively connected rather
         * than stale. Default 24h, filterable.
         *
         * ShipStation's polling cadence varies and can be much longer than once
         * assumed, so 24h is a deliberately generous buffer: it never falsely flags a
         * store that simply polls infrequently, while still surfacing keys that have
         * genuinely stopped connecting. This is the single recency window for the whole
         * connection UI — it drives the key list's display (active = full opacity;
         * once-used-but-now-silent = dimmed + flagged for manual delete), the
         * Connections table's per-row pill, and the section/global health banner — so
         * the banner can never warn while a route's pill still reads Active. It never
         * auto-deletes anything.
         *
         * @since 5.2.0
         *
         * @return int Seconds.
         */
        public static function active_window_seconds(): int
        {
        }
        /**
         * Maximum the latest DIRECT ShipStation hit may lag the latest WordPress.com
         * proxy hit before the direct route counts as no longer keeping pace — the
         * pre-disconnect safety signal (SHIPSTN-142).
         *
         * ShipStation polls every route it has on essentially the same cadence, so
         * when both are live their last hits land within a second or two (drifts of
         * ~10s have been observed on healthy stores). Once direct falls well behind
         * the proxy, that route has stopped while the proxy keeps going. 30s sits
         * comfortably above the healthy drift, so it flags a genuinely stalled direct
         * route without tripping on ordinary jitter.
         *
         * @since 5.2.0
         *
         * @return int Seconds.
         */
        public static function direct_lag_tolerance_seconds(): int
        {
        }
        /**
         * Prune provisional (never-used) plugin key rows older than the TTL.
         *
         * A row is pruned only when ALL hold:
         *  - it is plugin-minted (recognized prefix — never a merchant key);
         *  - it has never been used — `last_access` is NULL (the column default),
         *    empty, or the MySQL zero datetime; ShipStation never authenticated with
         *    it, so it is not a live credential (this is how the live connection is
         *    preserved);
         *  - its recorded `minted_at` is older than {@see orphan_ttl_seconds()} (rows
         *    with no recorded mint time have unknowable age and are left alone);
         *  - it is NOT the newest plugin row — cheap insurance against deleting a
         *    freshly minted pair a slow-to-paste merchant is still about to use.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public static function prune_orphan_keys(): void
        {
        }
        /**
         * Get the CTA that sends the merchant to the ShipStation settings tab, where
         * the connection details and credentials now live inline (SHIPSTN-142). This
         * replaces the former "View Authentication Data" modal trigger; the modal was
         * removed in favour of the inline section.
         *
         * @return string Link HTML.
         */
        public static function get_auth_button_html(): string
        {
        }
    }
    /**
     * Checkout Class
     */
    class Checkout
    {
        /**
         * The namespace for our checkout fields.
         *
         * @var string
         */
        const FIELD_NAMESPACE = 'woocommerce_shipstation';
        /**
         * Maximum length of the gift message.
         *
         * @var int
         */
        public int $gift_message_max_length;
        /**
         * Constructor method.
         */
        public function __construct()
        {
        }
        /**
         * Enqueue checkout scripts and styles.
         *
         * @return void
         */
        public function enqueue_scripts(): void
        {
        }
        /**
         * Get a list of gift fields.
         *
         * @return array
         */
        protected function get_gift_fields(): array
        {
        }
        /**
         * Add gift fields to the classic checkout form.
         *
         * @param array $checkout_fields List of checkout fields.
         *
         * @return array Modified list of checkout fields including gift fields if enabled.
         */
        public function add_gift_fields_to_classic_checkout(array $checkout_fields): array
        {
        }
        /**
         * Hide (optional) text in checkbox label.
         *
         * @param string $field Field HTML.
         * @param string $key   Field key.
         *
         * @return string
         */
        public function modify_optional_label(string $field, string $key): string
        {
        }
        /**
         * Add gift fields to the block checkout form.
         *
         * @return void
         */
        public function add_gift_fields_to_block_checkout(): void
        {
        }
        /**
         * Deregister gift fields when they are not needed.
         *
         * This method removes gift fields from the block checkout in the following cases:
         * - When the cart doesn't need shipping
         * - On order-received page when the order is not a gift
         * - On view-order page when the order is not a gift
         *
         * @return void
         */
        public function maybe_deregister_fields()
        {
        }
        /**
         * Is the order a gift?
         *
         * Checks if the order is marked as a gift.
         *
         * @param int $order_id The order ID.
         *
         * @return bool
         */
        private function is_order_a_gift(int $order_id): bool
        {
        }
        /**
         * Display gift field descriptions on the block checkout form by injecting CSS styles.
         *
         * Generates CSS rules that use custom properties to display description text
         * below each gift-related field in the block checkout form. This allows the
         * descriptions to be styled and positioned consistently while maintaining
         * proper spacing.
         *
         * @return string CSS rules for displaying gift field descriptions, with each rule
         *                targeting a specific gift field class and setting its description text.
         */
        private function display_gift_field_descriptions_on_block_checkout(): string
        {
        }
        /**
         * Validates the gift fields during checkout.
         *
         * Checks if the gift message length is within allowed limits when an order is marked as a gift.
         * Returns validation error details if the message exceeds the maximum characters.
         *
         * @param boolean $is_gift      Whether the order is marked as a gift.
         * @param string  $gift_message Optional gift message text.
         *
         * @return array Empty array if validation passes, or array with error details.
         */
        protected function validate_gift_fields(bool $is_gift, string $gift_message): array
        {
        }
        /**
         * Validates gift fields during block checkout validation.
         *
         * @param \WP_Error $errors WordPress error object to add validation errors.
         * @param array    $fields List of checkout fields.
         *
         * @return void
         */
        public function validate_block_checkout_gift_fields(\WP_Error $errors, array $fields): void
        {
        }
        /**
         * Deletes gift-related metadata from an order if the order is not marked as a gift.
         * This helps keep the order metadata clean by removing unnecessary gift fields when they are not being used.
         *
         * @param \WC_Order $order WooCommerce Order object to check and potentially clean gift metadata from.
         *
         * @return void
         */
        public function maybe_delete_order_gift_field_meta_data(\WC_Order $order): void
        {
        }
        /**
         * Deletes gift-related metadata from an order.
         *
         * @param \WC_Order $order WooCommerce Order object.
         *
         * @return void
         */
        public function delete_order_gift_field_meta_data(\WC_Order $order): void
        {
        }
        /**
         * Validates gift fields during classic checkout validation.
         *
         * @return void
         */
        public function validate_classic_checkout_gift_fields(): void
        {
        }
        /**
         * Saves gift-related field values submitted during classic checkout to order meta data.
         *
         * @param int $order_id Order ID.
         *
         * @return void
         */
        public function save_gift_field_values_to_classic_checkout_order_meta(int $order_id): void
        {
        }
        /**
         * Gets formatted gift data from an order.
         *
         * Retrieves and formats gift-related data from order meta, including
         * - Gift status (whether order is marked as gift)
         * - Gift message if present
         * - Formatted values appropriate for admin or frontend display
         *
         * @param \WC_Order $order   WooCommerce order object to get gift data from.
         *
         * @return array{
         *     is_gift: bool,
         *     field_data: array,
         * } Array of gift field data.
         */
        public function get_order_gift_data(\WC_Order $order): array
        {
        }
        /**
         * Displays gift fields for the customer order detail views if conditions are met.
         * Shows gift details only if:
         * - Order was created via the classic checkout
         * - WooCommerce does not show the gift fields itself
         * - Gift fields data exists
         * - Order is marked as a gift
         *
         * @param \WC_Order|int $order Order object or order ID.
         *
         * @return void
         */
        public function maybe_display_order_gift_data_for_customers($order): void
        {
        }
        /**
         * Whether WooCommerce has the order's gift fields to show itself.
         *
         * WooCommerce 11.3 and above also show additional fields on classic-checkout orders, so the plugin's own
         * output would repeat them. What each field shows is then up to filter_fields_for_order_confirmation().
         *
         * @param \WC_Order $order Order.
         *
         * @return bool
         */
        private function woocommerce_renders_gift_fields(\WC_Order $order): bool
        {
        }
        /**
         * Show or hide gift fields based on conditions.
         *
         * @param bool  $show_field Should field be shown flag.
         * @param array $field       Field data.
         *
         * @return bool
         */
        public function filter_fields_for_order_confirmation($show_field, $field): bool
        {
        }
        /**
         * Displays or modifies gift data fields shown below shipping fields in the admin order screen.
         * When context is 'edit', removes gift fields from shipping fields to prevent editing the fields.
         * When context is not 'edit', adds gift data to shipping fields if the order is marked as gift.
         *
         * @param array          $shipping_fields List of shipping fields to display in admin.
         * @param \WC_Order|false $order           WooCommerce order object containing gift data.
         * @param string         $context         Context of display - 'edit' for editing, other for viewing.
         *
         * @return array Modified list of shipping fields including gift data if applicable.
         */
        public function maybe_display_gift_data_below_admin_shipping_fields($shipping_fields, $order, $context): array
        {
        }
        /**
         * Set session.
         *
         * @param string $name  Session name.
         * @param mixed  $value Session value.
         *
         * @return void
         */
        public static function session_set(string $name, $value): void
        {
        }
        /**
         * Get Session.
         *
         * @param string $name Session name.
         *
         * @return mixed Session.
         */
        public static function session_get(string $name)
        {
        }
        /**
         * Delete session variables.
         *
         * @return void
         */
        public function delete_sessions(): void
        {
        }
        /**
         * Delete session.
         *
         * @param string $name Session name.
         *
         * @return void
         */
        public static function session_delete(string $name): void
        {
        }
        /**
         * Get the fully prefixed block checkout meta key for a given meta key.
         *
         * @param string $meta_key The meta key.
         *
         * @return string The fully prefixed block checkout meta key.
         */
        public static function get_block_prefixed_meta_key(string $meta_key): string
        {
        }
        /**
         * Get the namespaced field key.
         *
         * @param string $field_key The field key to be namespaced.
         *
         * @return string The namespaced field key.
         */
        public static function get_namespaced_field_key(string $field_key): string
        {
        }
        /**
         * Get the CSS class field key.
         *
         * @param string $field_key The field key to be namespaced.
         *
         * @return string The CSS class.
         */
        public static function get_css_class_field_key(string $field_key): string
        {
        }
        /**
         * Check if the cart needs shipping in a safe way.
         *
         * @return bool
         */
        private static function cart_needs_shipping(): bool
        {
        }
        /**
         * Check if the page contains checkout.
         *
         * @return bool
         */
        private static function is_checkout(): bool
        {
        }
        /**
         * Check if the page contains block checkout.
         *
         * @return bool
         */
        private static function is_block_checkout(): bool
        {
        }
        /**
         * Check if page contains classic checkout.
         *
         * @return bool
         */
        private static function is_classic_checkout(): bool
        {
        }
        /**
         * AJAX handler for saving field value to session.
         *
         * @return void
         */
        public function ajax_save_field_value(): void
        {
        }
        /**
         * Sanitize the gift message field value.
         *
         * @param string $gift_message Gift message.
         *
         * @return string Sanitized gift message.
         */
        private function sanitize_gift_message(string $gift_message): string
        {
        }
        /**
         * AJAX handler for loading field values from session.
         *
         * @return void
         */
        public function ajax_load_field_values(): void
        {
        }
        /**
         * Display gift fields in order confirmation email beneath customer details.
         *
         * @param \WC_Order $order         Order object.
         * @param bool     $sent_to_admin Whether the email is being sent to admin.
         * @param bool     $plain_text    Whether the email is plain text.
         *
         * @return void
         */
        public function display_gift_fields_in_order_email($order, $sent_to_admin = false, $plain_text = false): void
        {
        }
    }
    /**
     * Records and reads incoming ShipStation connections in a dedicated table.
     *
     * Every time ShipStation authenticates against the REST API the permission gate
     * records the route it came in on — which key, which transport (WordPress.com
     * proxy vs direct), and the source URL — with first/last-seen timestamps and a
     * hit counter. One row per (key, URL) pair.
     *
     * Stored in its own table rather than per-key metadata so the record survives
     * the key being deleted (recovery / audit: "this URL was used by a key you've
     * since removed") and so the hot auth path never rewrites a growing option.
     *
     * @since 5.2.0
     */
    class Connection_Log
    {
        /**
         * Table name without the WordPress table prefix.
         *
         * @var string
         */
        const TABLE = 'wc_shipstation_connections';
        /**
         * Option storing the installed schema version, so the table is (re)built
         * exactly once per schema change rather than on every load.
         *
         * @var string
         */
        const DB_VERSION_OPTION = 'woocommerce_shipstation_connlog_db_version';
        /**
         * Current schema version. Bump when the table definition changes.
         *
         * @var string
         */
        const DB_VERSION = '2';
        /**
         * Minimum seconds between on-disk `last_seen` refreshes for one connection.
         *
         * ShipStation polls on an interval; without throttling every poll would
         * write the row. 60s keeps "last seen" accurate to the minute while
         * collapsing bursts/retries.
         *
         * @var int
         */
        const THROTTLE_SECONDS = 60;
        /**
         * Cap on the connection rows surfaced to the settings UI by {@see all()}.
         *
         * Comfortably above any realistic install's lifetime route set (a few keys
         * each over direct/wpcom) while bounding the query and the unpaginated list.
         * Rows are ordered by `last_seen DESC`, so only the oldest, least-relevant
         * entries are ever dropped — never an active route.
         *
         * @var int
         */
        const MAX_DISPLAYED = 25;
        /**
         * Site option holding the UTC epoch of the most recent successful plugin-key
         * auth observed since this feature shipped (the global banner's "was working"
         * latch). Written by the REST auth gate ({@see \WooCommerce\Shipping\ShipStation\API\REST\API_Controller})
         * at its success record() sites, and read by the global-banner renderer.
         *
         * Lives on this class — not the admin-only renderer — because the writer is
         * REST-path code where Connection_Log is already loaded; the renderer must
         * never make the REST gate depend on an admin-only class's load order.
         * Deliberately distinct from `last_access` on woocommerce_api_keys, which
         * carries pre-feature history and would fire on an already-broken connection
         * at upgrade. Absent on upgrade so a connection already broken at upgrade
         * stays quiet until it pings successfully once and then stops.
         *
         * @var string
         */
        const LAST_SUCCESS_OPTION = 'woocommerce_shipstation_last_success_ts';
        /**
         * Fully-qualified table name.
         *
         * @since 5.2.0
         *
         * @return string
         */
        public static function table_name(): string
        {
        }
        /**
         * Create or update the table when the stored schema version is out of date.
         *
         * Cheap to call on every load — it short-circuits on an option compare and
         * only runs dbDelta after an install or a schema bump.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public static function maybe_install(): void
        {
        }
        /**
         * Create/upgrade the connection table via dbDelta and stamp the version.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public static function install(): void
        {
        }
        /**
         * Record (or refresh) an incoming ShipStation connection.
         *
         * One row per (key, source URL). A repeat hit refreshes `last_seen` and bumps
         * `hits`, throttled to {@see THROTTLE_SECONDS} so a polling store does not
         * write on every request. Telemetry only — never affects authentication.
         *
         * @since 5.2.0
         *
         * @param int    $key_id        Plugin key row id.
         * @param string $truncated_key Last-7 of the consumer key (legible after deletion).
         * @param string $transport     'wpcom' or 'direct'.
         * @param string $url           Store URL ShipStation connects to (the WordPress.com proxy URL for wpcom, the site URL for direct); '' falls back to the transport.
         * @param string $target_url    The site URL the request actually resolved to (home_url() at request time). For wpcom this is the final hop after the proxy; equals $url for direct.
         *
         * @return void
         */
        public static function record(int $key_id, string $truncated_key, string $transport, string $url = '', string $target_url = ''): void
        {
        }
        /**
         * The most-recent connection rows (capped at {@see MAX_DISPLAYED}), newest
         * first, as raw table rows — WITHOUT the `key_exists` annotation.
         *
         * The health/banner path ({@see health_from_rows()}) reads only last_seen, url,
         * target_url and transport, so it consumes these rows directly and skips the
         * key-row lookup {@see all()} performs purely to stamp `key_exists`. Keeping the
         * shared SELECT here lets that path run one query instead of three on every
         * non-ShipStation WC settings screen. {@see all()} layers the annotation on top.
         *
         * @since 5.2.0
         *
         * @return array[] Each: ['id','key_id','truncated_key','transport','url','target_url','first_seen','last_seen','hits'].
         */
        public static function recent_rows(): array
        {
        }
        /**
         * The most-recent connections (capped at {@see MAX_DISPLAYED}), newest first,
         * mapped onto the live key rows.
         *
         * Each record is annotated with `key_exists` — false when the key it was
         * recorded against has since been deleted, so the merchant-facing list can
         * still surface "this URL was used by a key you've removed" (recovery). The
         * health/banner path does not need this and reads {@see recent_rows()} directly.
         *
         * @since 5.2.0
         *
         * @return array[] Each: ['id','key_id','truncated_key','transport','url','target_url','first_seen','last_seen','hits','key_exists'].
         */
        public static function all(): array
        {
        }
        /**
         * Classify one connection row's route status.
         *
         * The single source of truth for both the per-row pill in the connections
         * table and the aggregate {@see health()}. Pure: no I/O.
         *
         * @since 5.2.0
         *
         * @param array  $conn               One row from {@see all()} (keys: last_seen, url, target_url, transport, key_exists).
         * @param int    $window             Seconds within which a ping counts as recent.
         * @param bool   $transport_enabled  Whether the WordPress.com transport is on.
         * @param string $current_host       Host of the current home_url().
         * @param bool   $is_wpcom_connected Whether the site currently has a live Jetpack/WordPress.com connection. Defaults to true so existing callers keep working; the live value is supplied by the settings render. Only consulted for wpcom rows.
         *
         * @return string One of 'deleted', 'mismatch', 'disconnected', 'inactive', 'rejected', 'active'.
         */
        public static function connection_status(array $conn, int $window, bool $transport_enabled, string $current_host, bool $is_wpcom_connected = true): string
        {
        }
        /**
         * Roll a key's connection rows up into a single status for the API Keys list,
         * so the Keys pill and the Connections pills can never disagree about the same
         * key (SHIPSTN-142).
         *
         * A key can authenticate over several connections at once, so the pill answers
         * "is this credential working, and if not, what's its latest state": if ANY of
         * the key's connections is {@see connection_status() active}, the key is
         * active; otherwise it reports the status of the most-recently-seen connection.
         * Equivalent to sorting the rows by (active-first, then last_seen desc) and
         * taking the top one — so the returned status always equals a real row in the
         * Connections table, which the merchant can scroll to for the detail.
         *
         * Pure: no I/O. Returns '' when the key has no connection rows, leaving the
         * caller to fall back to its bare last_access recency (the New/Unused states).
         *
         * @since 5.2.0
         *
         * @param array  $conn_rows          The key's rows from {@see all()} (already filtered to one key_id).
         * @param int    $window             Seconds within which a ping counts as recent.
         * @param bool   $transport_enabled  Whether the WordPress.com transport is on.
         * @param string $current_host       Host of the current home_url().
         * @param bool   $is_wpcom_connected Whether the site currently has a live Jetpack/WordPress.com connection.
         *
         * @return string A {@see connection_status()} result, or '' when there are no rows.
         */
        public static function key_rollup_status(array $conn_rows, int $window, bool $transport_enabled, string $current_host, bool $is_wpcom_connected = true): string
        {
        }
        /**
         * Whether any connection of a given transport currently resolves to a given
         * {@see connection_status()} (SHIPSTN-142).
         *
         * Drives both directions of the pre-save transport warning, which it suppresses
         * when toggling needs no ShipStation reconfiguration:
         *  - OFF: a direct connection is already `active`, so the proxy can go away with
         *    no change — ShipStation already reaches the store directly.
         *  - ON: a wpcom connection is `rejected` (recent, WordPress.com-connected,
         *    matching host — turned away only because the transport is off), so flipping
         *    the toggle on makes it `active` on ShipStation's next pull, no change.
         *
         * Pure: no I/O.
         *
         * @since 5.2.0
         *
         * @param array  $rows               Rows from {@see all()}.
         * @param string $transport          Transport to match: 'direct' or 'wpcom'.
         * @param string $status             Target {@see connection_status()} result.
         * @param int    $window             Seconds within which a ping counts as recent.
         * @param bool   $transport_enabled  Whether the WordPress.com transport is on.
         * @param string $current_host       Host of the current home_url().
         * @param bool   $is_wpcom_connected Whether the site currently has a live Jetpack/WordPress.com connection.
         *
         * @return bool True when at least one matching connection resolves to $status.
         */
        public static function has_connection_with_status(array $rows, string $transport, string $status, int $window, bool $transport_enabled, string $current_host, bool $is_wpcom_connected = true): bool
        {
        }
        /**
         * Per-hop glyph states for a connection's route cell, derived from its
         * resolved {@see connection_status()} (D3, SHIPSTN-142).
         *
         * A route renders as up to two hops: g1 is the first hop (ShipStation ->
         * next), g2 the second (proxy -> store, proxied rows only). Each hop is one
         * of four states the template maps to a coloured glyph: 'arrow' (working,
         * green ->), 'uncertain' (idle/unknown, gray ?), 'down' (broken, red x) and
         * 'reject' (broken because the transport is off, amber x).
         *
         * The break always lands on the store-edge hop (proxied g2 / direct g1); a
         * proxied first hop stays an arrow unless the whole route is idle. A direct
         * row has no second hop, so g2's store-edge state is folded onto g1 (the
         * single rendered glyph). Any unrecognised status renders healthy, matching
         * the prior inline fall-through.
         *
         * @since 5.2.0
         *
         * @param string $status     A {@see connection_status()} result ('deleted'|'mismatch'|'disconnected'|'inactive'|'rejected'|'active').
         * @param bool   $is_proxied Whether the row routes through the WordPress.com proxy (a second hop exists).
         *
         * @return array Keyed 'g1' (first hop) and 'g2' (store-edge hop); each one of 'arrow'|'uncertain'|'down'|'reject'.
         */
        public static function route_glyph_states(string $status, bool $is_proxied): array
        {
        }
        /**
         * Whether the global, WC-Settings-wide broken-connection banner should fire
         * (SHIPSTN-142). Pure and static, mirroring {@see section_verdict()} /
         * {@see route_glyph_states()} — no I/O — so the firing rule is unit-pinned in
         * isolation before any renderer is wired to it.
         *
         * The banner exists to surface a break the merchant does NOT already know
         * about, so it fires only for `inactive` — ShipStation stopped successfully
         * pinging us while nothing on our side changed (an external WordPress.com-side
         * revocation or a ShipStation-side stop both land here). Every merchant-caused
         * break is excluded for free by the {@see health_from_rows()} reason priority
         * (`disconnected`/`rejected` outrank or replace `inactive`), and a local
         * disconnect mid-flow is excluded explicitly via $disconnect_intent.
         *
         * All four conditions must hold to fire:
         *  1. no local disconnect in progress ($disconnect_intent false);
         *  2. the health reason is exactly 'inactive';
         *  3. the latch is set ($last_success_ts non-null) — we observed a real
         *     successful sync since this feature shipped, so the connection was
         *     genuinely working and is now broken (not merely never set up);
         *  4. not dismissed for this episode — either never dismissed, or a fresh
         *     success has landed since the dismiss ($last_success_ts > $dismissed_at),
         *     which re-arms after a genuine recover-then-stop.
         *
         * The render-scope guard — show on WC settings screens but NOT the ShipStation
         * tab, where the inline section banner already speaks — lives in the renderer,
         * NOT here. This helper is concerned only with the firing rule.
         *
         * @since 5.2.0
         *
         * @param string   $health_reason     Reason from {@see health_from_rows()}: ''|'none'|'inactive'|'mismatch'|'disconnected'|'rejected'.
         * @param int|null $last_success_ts   Epoch of the most recent post-feature successful plugin-key auth; null = no real success observed (latch off).
         * @param int|null $dismissed_at      Epoch the merchant last dismissed the banner site-wide; null = never dismissed.
         * @param bool     $disconnect_intent Whether a local WordPress.com disconnect is mid-flow.
         *
         * @return bool True only when a previously-working connection has stopped and the merchant should be pulled to the ShipStation tab.
         */
        public static function should_show_global_banner(string $health_reason, ?int $last_success_ts, ?int $dismissed_at, bool $disconnect_intent): bool
        {
        }
        /**
         * Derive the unified ShipStation Connection section verdict from the two
         * independent state axes the settings render already computes.
         *
         * Merging the WordPress.com transport row and the credentials row into one
         * section (SHIPSTN-142 reqs 6 & 7) needs a single source of truth for: the
         * section status pill (D10), whether to show the inline top banner and which
         * copy (D11/D13), which folds auto-open on load (D12), and what the banner's
         * recoverable-action button does. This pure map produces all four as symbolic
         * tokens; the renderer maps them to translated copy and markup, exactly as the
         * template maps {@see route_glyph_states()} to coloured glyphs.
         *
         * Credential state dominates (D11): with no usable key pair the only honest
         * message is "finish setup", regardless of any stale telemetry row -- so when
         * $cred_state is 'none', 'missing' or 'refused' the $health_reason is ignored and the
         * auto-opened Credentials fold's own setup copy speaks (no banner). Only when
         * a key pair exists ('reference') does the banner defer to health.
         *
         * @since 5.2.0
         *
         * @param string $cred_state    Credential state from {@see Auth_Controller::get_connection_section_data()}: 'none'|'missing'|'refused'|'reference'.
         * @param string $health_reason Health reason from {@see health_from_rows()}: ''|'none'|'inactive'|'mismatch'|'disconnected'|'rejected'.
         *
         * @return array Keyed: 'pill' ('connected'|'action'|'pending'), 'banner' ('' = none, else 'never_synced'|'inactive'|'mismatch'|'disconnected'|'rejected'), 'open_credentials' (bool), 'action' ('' = no button, else 'check_credentials'|'show_store_url'|'reconnect_wpcom'|'review_transport'), 'action_target' ('' | 'credentials'|'wpcom_connect'|'transport_toggle').
         */
        public static function section_verdict(string $cred_state, string $health_reason): array
        {
        }
        /**
         * The health reason for the section when no connection is recorded but the
         * current key has been used.
         *
         * Connections are recorded since 5.2.0, and since 5.4.3 for a key from before
         * 5.0.8. A store whose key was last used before that has no connection row,
         * so its health reads 'none' and the section would say ShipStation never
         * connected. The key's last use says more: 'inactive' when it is older than
         * the recency window, healthy when it is not.
         *
         * @since 5.4.3
         *
         * @param string $health_reason   Reason from {@see health_from_rows()}.
         * @param int    $key_last_access When the current key was last used, as a Unix timestamp; 0 when never.
         * @param int    $stale_after     Seconds; the recency window of the section.
         *
         * @return string The reason to pass to {@see section_verdict()}.
         */
        public static function reason_from_key_use(string $health_reason, int $key_last_access, int $stale_after): string
        {
        }
        /**
         * Aggregate connection health for the section-level warning banner.
         *
         * 'ok' when at least one route is active within $stale_after. Otherwise
         * 'error': no route has reached this store within the window (or a domain
         * mismatch / rejected proxy means none can, or ShipStation has never
         * connected), so the merchant must take action. `reason` carries the
         * dominant cause so the banner copy can be specific.
         *
         * @since 5.2.0
         *
         * @param int    $stale_after        Seconds; a route with no sync newer than this is no longer active.
         * @param bool   $transport_enabled  Whether the WordPress.com transport is on.
         * @param string $current_host       Host of the current home_url().
         * @param bool   $is_wpcom_connected Whether the site currently has a live Jetpack/WordPress.com connection. Defaults to true; the live value is supplied by the settings render.
         *
         * @return array Keyed: 'level' ('ok'|'error'), 'reason' ('' when level is 'ok'; otherwise 'mismatch'|'disconnected'|'inactive'|'rejected'|'none'), 'last_sync_ts' (int|null).
         */
        public static function health(int $stale_after, bool $transport_enabled, string $current_host, bool $is_wpcom_connected = true): array
        {
        }
        /**
         * {@see health()} for already-fetched rows, so a caller that has loaded the
         * connection list (e.g. the settings tab) need not query {@see all()} twice.
         *
         * @since 5.2.0
         *
         * @param array[] $rows               Rows as returned by {@see all()}.
         * @param int     $stale_after        Seconds; a route with no sync newer than this is no longer active.
         * @param bool    $transport_enabled  Whether the WordPress.com transport is on.
         * @param string  $current_host       Host of the current home_url().
         * @param bool    $is_wpcom_connected Whether the site currently has a live Jetpack/WordPress.com connection. Defaults to true; the live value is supplied by the settings render.
         *
         * @return array Keyed: 'level' ('ok'|'error'), 'reason' ('' when level is 'ok'; otherwise 'mismatch'|'disconnected'|'rejected'|'inactive'|'none'), 'last_sync_ts' (int|null).
         */
        public static function health_from_rows(array $rows, int $stale_after, bool $transport_enabled, string $current_host, bool $is_wpcom_connected = true): array
        {
        }
        /**
         * Whether it is safe to disconnect WordPress.com — a DIRECT route is live AND
         * keeping pace with the WordPress.com proxy (SHIPSTN-142). Two conditions,
         * both required:
         *
         *  1. A direct hit within $window_seconds — the route has been seen recently
         *     at all.
         *  2. The latest direct hit is no more than $max_lag_seconds behind the latest
         *     proxy hit. ShipStation polls every route on essentially the same
         *     cadence, so once the direct hit falls well behind the proxy that route
         *     has stopped while the proxy keeps going — ShipStation is now reaching
         *     the store only over WordPress.com and disconnecting would cut it off.
         *     (A direct hit that is level with or ahead of the proxy is fine.)
         *
         * When no proxy hit has ever been recorded there is nothing to fall behind, so
         * only condition 1 applies. A missing/erroring table returns false — the safe
         * direction (warn rather than risk locking ShipStation out).
         *
         * @since 5.2.0
         *
         * @param int $window_seconds  Recency window for the direct hit.
         * @param int $max_lag_seconds Allowed lag of the latest direct hit behind the latest proxy hit.
         *
         * @return bool
         */
        public static function is_direct_connection_safe(int $window_seconds, int $max_lag_seconds): bool
        {
        }
        /**
         * Distinct transports a key has authenticated over, in first-seen order.
         * Powers the key list's "Type" column.
         *
         * @since 5.2.0
         *
         * @param int $key_id Row id.
         *
         * @return string[] Subset of ['wpcom', 'direct']; empty when never observed.
         */
        public static function transports_for_key(int $key_id): array
        {
        }
        /**
         * Most-recent recorded source URL for a key over a given transport.
         *
         * Lets a caller refresh the row ShipStation already used over a transport when
         * the live URL can't be resolved — e.g. recording a rejected proxy attempt
         * while the WordPress.com transport is off (the connection facade, and thus the
         * proxy URL, is gated by the toggle), so the existing wpcom row is reused
         * rather than spawning a urless duplicate.
         *
         * @since 5.2.0
         *
         * @param int    $key_id    Row id.
         * @param string $transport 'wpcom' or 'direct'.
         *
         * @return string The stored url, or '' when none recorded.
         */
        public static function latest_url_for_transport(int $key_id, string $transport): string
        {
        }
        /**
         * Batched transport summary for many keys at once: the distinct transports
         * each key has authenticated over (first-seen order) and the latest `last_seen`
         * per transport, gathered in a single grouped query so the settings key list
         * does not fan out to a per-row query for each key.
         *
         * @since 5.2.0
         *
         * @param int[] $key_ids Plugin key row ids.
         *
         * @return array<int,array<string,mixed>> Keyed by key_id; each value has
         *               'transports' (string[]) and 'transport_last_seen' (array<string,string>).
         *               Only ids with recorded connections are present.
         */
        public static function transports_summary_for_keys(array $key_ids): array
        {
        }
    }
    /**
     * Resolves WooCommerce order-status and product-type enum values, falling back
     * to the equivalent slug when the enum class is not available.
     *
     * The `Automattic\WooCommerce\Enums` namespace was added to WooCommerce core
     * over several releases (`OrderInternalStatus` and `OrderStatus` in 9.5.0,
     * `ProductType` in 9.7.0). WooCommerce constructs the integration during its own
     * `init`, so on an older WooCommerce that does not ship a referenced enum the
     * dereference is a fatal error that takes down every page of the site, not just
     * the integration (SHIPSTN-152).
     *
     * Each enum value is the exact status/type slug the plugin used before adopting
     * the enums (for example `OrderInternalStatus::COMPLETED === 'wc-completed'`), so
     * returning the slug when the class is absent is behavior-identical while keeping
     * the plugin on core's enums wherever they exist. `class_exists()` autoloads by
     * default and the Jetpack Autoloader returns false for a class it cannot resolve
     * rather than fataling, so the lookup is safe on old WooCommerce.
     */
    class Enum_Helper
    {
        /**
         * Per-request memo of resolved enum values, keyed by `Class::CASE`. A string
         * is the resolved enum value; null means the enum is unavailable on this
         * WooCommerce. Whether an enum class exists cannot change within a request, so
         * this caches both outcomes and, on old WooCommerce, avoids re-invoking the
         * autoloader on every call (class_exists() re-runs it for an absent class).
         *
         * @var array<string, string|null>
         */
        private static $resolved = array();
        /**
         * Resolve an enum constant value, falling back to a slug when the enum class
         * or the constant is unavailable on the active WooCommerce version.
         *
         * @param string $enum_class Fully-qualified enum class name.
         * @param string $enum_case  Constant name on the enum, e.g. 'COMPLETED'.
         * @param string $fallback   Slug to return when the enum is unavailable.
         * @return string
         */
        public static function value(string $enum_class, string $enum_case, string $fallback): string
        {
        }
        /**
         * OrderInternalStatus::PENDING, or its 'wc-pending' slug.
         *
         * @return string
         */
        public static function internal_pending(): string
        {
        }
        /**
         * OrderInternalStatus::PROCESSING, or its 'wc-processing' slug.
         *
         * @return string
         */
        public static function internal_processing(): string
        {
        }
        /**
         * OrderInternalStatus::ON_HOLD, or its 'wc-on-hold' slug.
         *
         * @return string
         */
        public static function internal_on_hold(): string
        {
        }
        /**
         * OrderInternalStatus::COMPLETED, or its 'wc-completed' slug.
         *
         * @return string
         */
        public static function internal_completed(): string
        {
        }
        /**
         * OrderInternalStatus::CANCELLED, or its 'wc-cancelled' slug.
         *
         * @return string
         */
        public static function internal_cancelled(): string
        {
        }
        /**
         * OrderInternalStatus::REFUNDED, or its 'wc-refunded' slug.
         *
         * @return string
         */
        public static function internal_refunded(): string
        {
        }
        /**
         * OrderInternalStatus::FAILED, or its 'wc-failed' slug.
         *
         * @return string
         */
        public static function internal_failed(): string
        {
        }
        /**
         * OrderStatus::PENDING, or its 'pending' slug.
         *
         * @return string
         */
        public static function status_pending(): string
        {
        }
        /**
         * OrderStatus::ON_HOLD, or its 'on-hold' slug.
         *
         * @return string
         */
        public static function status_on_hold(): string
        {
        }
        /**
         * OrderStatus::CANCELLED, or its 'cancelled' slug.
         *
         * @return string
         */
        public static function status_cancelled(): string
        {
        }
        /**
         * OrderStatus::REFUNDED, or its 'refunded' slug.
         *
         * @return string
         */
        public static function status_refunded(): string
        {
        }
        /**
         * OrderStatus::FAILED, or its 'failed' slug.
         *
         * @return string
         */
        public static function status_failed(): string
        {
        }
        /**
         * ProductType::SIMPLE, or its 'simple' slug.
         *
         * @return string
         */
        public static function product_simple(): string
        {
        }
        /**
         * ProductType::VARIABLE, or its 'variable' slug.
         *
         * @return string
         */
        public static function product_variable(): string
        {
        }
        /**
         * ProductType::GROUPED, or its 'grouped' slug.
         *
         * @return string
         */
        public static function product_grouped(): string
        {
        }
        /**
         * ProductType::EXTERNAL, or its 'external' slug.
         *
         * @return string
         */
        public static function product_external(): string
        {
        }
        /**
         * ProductType::VARIATION, or its 'variation' slug.
         *
         * @return string
         */
        public static function product_variation(): string
        {
        }
    }
    /**
     * Centralized feature flags for the ShipStation integration.
     */
    final class Features
    {
        /**
         * Store base countries Checkout Rates is available for. ShipStation limits
         * the feature to US accounts at launch (SHIPSTN-155); add 'CA' here once
         * ShipStation expands support to Canada.
         *
         * WooCommerce lists the US territories as separate base countries, but
         * ShipStation confirmed they are in scope for the US launch, so they are
         * allowed alongside 'US': Puerto Rico, Guam, U.S. Virgin Islands, American
         * Samoa, Northern Mariana Islands, and US Minor Outlying Islands.
         *
         * @var string[]
         */
        private const CHECKOUT_RATES_SUPPORTED_COUNTRIES = array('US', 'PR', 'GU', 'VI', 'AS', 'MP', 'UM');
        /**
         * Whether the checkout-rates feature is enabled.
         *
         * Requires a supported store base country plus the merchant toggle (or the
         * enable filter): the country restriction is absolute, so neither the
         * toggle nor the filter can surface the feature where ShipStation will not
         * return rates.
         *
         * @return bool
         */
        public static function is_checkout_rates_enabled(): bool
        {
        }
        /**
         * Whether the store base country is one Checkout Rates supports.
         *
         * Reads the base location option directly (wc_get_base_location()) rather
         * than WC()->countries so the check is safe before the countries instance
         * exists.
         *
         * The country is upper-cased before the match. The Country / State selector
         * always stores an uppercase ISO code, but an import or a callback on
         * woocommerce_get_base_location can leave a lowercase one behind, and a
         * supported store should not lose rates over letter case.
         *
         * @since 5.3.0
         *
         * @return bool
         */
        public static function is_checkout_rates_supported_country(): bool
        {
        }
        /**
         * Whether the prepaid duties and taxes feature is enabled. Default off.
         *
         * Always false while Checkout Rates is disabled, since the feature builds on it.
         *
         * @since 5.4.0
         *
         * @return bool
         */
        public static function is_gpdt_enabled(): bool
        {
        }
        /**
         * Whether TLS was terminated before the request reached this origin: the store
         * is served over HTTPS but this request arrived at PHP as plain HTTP, which is
         * what a proxy such as Cloudflare "Flexible" looks like from here.
         *
         * WooCommerce accepts Basic Auth REST key credentials only over HTTPS, and
         * ShipStation sends Basic Auth, so such a store returns 401 for every
         * ShipStation request whatever the credentials (SHIPSTN-166).
         *
         * Neither input can be spoofed by another request: is_ssl() reflects only the
         * connection PHP received, home_url() reads the `home` option. Never
         * X-Forwarded-Proto or CF-Visitor, which any client can send. site_url() is
         * unusable here because it rewrites its scheme to http while is_ssl() is false.
         *
         * @since 5.3.3
         *
         * @return bool
         */
        public static function is_ssl_terminated_upstream(): bool
        {
        }
        /**
         * Whether the WPCOM-brokered transport is enabled. Default off.
         *
         * Enabled via any of three additive sources, checked in this order:
         *  1. the merchant-facing "Enable WordPress.com Transport" settings checkbox,
         *     stored under `wpcom_transport_enabled` in the integration's
         *     `woocommerce_shipstation_settings` option (SHIPSTN-133);
         *  2. the WC_SHIPSTATION_WPCOM_TRANSPORT constant (developer override, retained);
         *  3. the wc_shipstation_wpcom_transport_enabled filter (the legacy snippet path, retained).
         *
         * Any one being on enables the transport: a merchant who set the constant or
         * filter before the checkbox existed cannot turn the feature off by leaving
         * the box un-ticked — the override still forces it on (resolution is to remove
         * the snippet/constant). This is the single gate for the whole transport, so
         * enabling it also widens the strict ShipStation Basic Auth check in
         * API_Controller::check_namespace_permission() to proxied requests — which is
         * why this work was gated behind SHIPSTN-132.
         *
         * @since 5.0.3
         * @since 5.1.0 Added the settings-checkbox source.
         *
         * @return bool True when the transport is enabled.
         */
        public static function is_wpcom_transport_enabled(): bool
        {
        }
        /**
         * Whether a developer override — the WC_SHIPSTATION_WPCOM_TRANSPORT constant
         * or the wc_shipstation_wpcom_transport_enabled filter — forces the transport
         * on regardless of the settings checkbox.
         *
         * The settings UI uses this to render the checkbox checked + disabled (and to
         * explain which override is in control) when an override is active, since the
         * checkbox cannot turn the feature off while the override stands.
         *
         * @since 5.1.0
         *
         * @return bool True when the constant or filter forces the transport on.
         */
        public static function is_wpcom_transport_forced_by_override(): bool
        {
        }
    }
    /**
     * Raises a single, site-wide-dismissable RED banner across the WooCommerce
     * settings screens (every tab EXCEPT the ShipStation tab) when a connection
     * that was previously working has stopped — to pull the merchant's attention
     * back to ShipStation from wherever else in WC settings they happen to be.
     *
     * It fires only for the one break the merchant may NOT already know about:
     * ShipStation has stopped successfully pinging the store while nothing on the
     * store's side changed (an external WordPress.com-side revocation or a
     * ShipStation-side stop both surface as the `inactive` health reason). Every
     * merchant-caused break (a completed local WordPress.com disconnect, the
     * transport switched off, a mid-flow disconnect) is excluded — see
     * {@see Connection_Log::should_show_global_banner()}, which owns the firing
     * rule; this class owns only the render scope and the rendering.
     *
     * The ShipStation tab itself is deliberately excluded: its inline section banner
     * already speaks there, so a second banner would be redundant. The two never
     * show on the same screen.
     *
     * "Previously working" is gated on the success latch
     * ({@see Connection_Log::LAST_SUCCESS_OPTION}), stamped by the REST auth gate on
     * a real successful plugin-key auth. An install whose connection is already
     * broken at upgrade has no latch, so it stays quiet until it pings successfully
     * once and then stops.
     *
     * @since 5.2.0
     */
    class Global_Connection_Banner
    {
        /**
         * Site option ('time()' epoch when set): the merchant dismissed the banner
         * site-wide. Admin-only state, so the constant lives here rather than on
         * Connection_Log. Re-arms automatically: the firing predicate re-fires once a
         * fresh success lands after the dismiss (last_success_ts > dismissed_at), so
         * no reset logic is needed here.
         *
         * @var string
         */
        const DISMISS_OPTION = 'woocommerce_shipstation_global_banner_dismissed_at';
        /**
         * AJAX action that records a dismissal.
         *
         * @var string
         */
        const DISMISS_ACTION = 'shipstation_dismiss_global_banner';
        /**
         * Nonce action shared with the rest of the settings-tab AJAX surface.
         *
         * @var string
         */
        const NONCE_ACTION = 'shipstation_auth_nonce';
        /**
         * Register the admin-notice render and the dismiss AJAX handler.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public function bootstrap(): void
        {
        }
        /**
         * Render the banner when a previously-working connection has gone silent and
         * the current screen is a WooCommerce settings tab other than ShipStation.
         *
         * Guards run cheap-first: the screen scope and capability gates short-circuit
         * before any option read, the latch read short-circuits before the disconnect-
         * intent and (most expensive) health computation, so a never-latched install —
         * the common case — costs only two get_option() calls and no row scan.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public function maybe_render(): void
        {
        }
        /**
         * AJAX handler: record a site-wide dismissal so the banner stays gone for
         * every admin until a genuine recover-then-stop re-arms it.
         *
         * @since 5.2.0
         *
         * @return void
         */
        public function ajax_dismiss(): void
        {
        }
        /**
         * Whether the current admin request is a WooCommerce settings tab OTHER than
         * the ShipStation tab.
         *
         * True for WC settings (any tab) AND NOT (tab=integration AND
         * section=shipstation). The ShipStation tab is excluded because its inline
         * section banner already speaks there. Reads $_GET directly with the same
         * sanitize and nonce-suppression the rest of the settings screen detection
         * uses (read-only page context).
         *
         * @return bool
         */
        private function is_target_settings_screen(): bool
        {
        }
        /**
         * Read a site option that stores a UTC epoch, coercing WordPress's absent
         * sentinel (false) and any empty value to null and everything else to int.
         *
         * @param string $option_name Option key.
         * @return int|null Stored epoch, or null when absent/empty.
         */
        private function read_epoch_option(string $option_name): ?int
        {
        }
        /**
         * Compute the connection health reason the SAME way the inline ShipStation
         * section does, so the global banner's notion of "broken" is identical to the
         * inline one (one source of truth).
         *
         * Mirrors the health block in
         * {@see \WC_ShipStation_Integration::generate_shipstation_credentials_html()}
         * exactly, including the same recency window — {@see Auth_Controller::active_window_seconds()},
         * 24h — that the section verdict and the Connections table's per-row pill use, so
         * the banner can never warn while a route's pill still reads Active.
         *
         * @param WPCOM_Connection|null $connection The WordPress.com connection facade, or null.
         * @return string Health reason from {@see Connection_Log::health_from_rows()}.
         */
        private function compute_health_reason($connection): string
        {
        }
        /**
         * Echo the broken-connection banner markup and the inline dismiss-persistence
         * script.
         *
         * The copy stays general ("stopped syncing"): we can prove the connection went
         * silent and that nothing local changed, but not whether WordPress.com revoked
         * the link or ShipStation stopped on its side — so it never claims a specific
         * cause. The CTA deep-links to the ShipStation tab, whose inline section
         * carries the recoverable action.
         *
         * @return void
         */
        private function render_banner(): void
        {
        }
        /**
         * Print the small inline script that persists a dismissal to the AJAX action.
         *
         * WordPress core's `is-dismissible` only hides the notice client-side; it does
         * not persist. This handler POSTs the nonce to {@see DISMISS_ACTION} when the
         * core dismiss button is clicked, so the dismissal survives a reload. An inline
         * script is used rather than an enqueued file because the banner renders on WC
         * settings pages where the plugin's settings JS (auth-display.js) is not
         * enqueued, and the snippet is tiny, single-purpose, and only printed when the
         * banner actually shows (no separate scope-guarded enqueue plumbing, and no
         * risk of referencing a missing built `.min.js`).
         *
         * @return void
         */
        private function render_dismiss_script(): void
        {
        }
    }
    /**
     * Logger class.
     */
    class Logger
    {
        /**
         * WC Logger instance.
         *
         * Typed to the interface, not to WC_Logger: woocommerce_logging_class
         * accepts any WC_Logger_Interface implementation, and wc_get_logger()
         * checks against the interface too. A narrower type rejects a logger
         * WooCommerce itself considers valid, which fatals every request that
         * writes to the log.
         *
         * @var \WC_Logger_Interface|null
         */
        private static ?\WC_Logger_Interface $logger = null;
        /**
         * Is debug enabled.
         *
         * @var bool
         */
        private static bool $is_debug_enabled = false;
        /**
         * Constructor.
         */
        private function __construct()
        {
        }
        /**
         * Initialize the logger.
         *
         * @return void
         */
        private static function init(): void
        {
        }
        /**
         * Merge default data with provided data.
         *
         * @param array $data Data to merge.
         *
         * @return array
         */
        private static function get_merged_data(array $data): array
        {
        }
        /**
         * Add a debug log entry if logging is enabled.
         *
         * @param string $message Message to log.
         * @param array  $data    Additional contextual data (e.g., array( 'source' => 'shipstation' ) ).
         *
         * @return void
         */
        public static function debug(string $message, array $data = array()): void
        {
        }
        /**
         * Add an info log entry. Always logged, regardless of the debug-logging setting.
         *
         * @param string $message Message to log.
         * @param array  $data    Additional contextual data (e.g., array( 'source' => 'shipstation' ) ).
         *
         * @return void
         */
        public static function info(string $message, array $data = array()): void
        {
        }
        /**
         * Add a warning log entry. Always logged, regardless of the debug-logging setting.
         *
         * Use for non-error conditions the merchant should see — e.g. a fallback being
         * triggered because the primary input was invalid.
         *
         * @param string $message Message to log.
         * @param array  $data    Additional contextual data (e.g., array( 'source' => 'shipstation' ) ).
         *
         * @return void
         */
        public static function warning(string $message, array $data = array()): void
        {
        }
        /**
         * Handles error logging or reporting with a message and optional associated data.
         *
         * @param string $message The error message to log or report.
         * @param array  $data    Optional additional data relevant to the error.
         *
         * @return void
         */
        public static function error(string $message, array $data = array()): void
        {
        }
    }
    /**
     * WC_Shipstation Class
     */
    class Main
    {
        /**
         * REST route that records a shipment, used to classify the request before
         * WordPress has routed it.
         *
         * Duplicates the route Orders_Controller::register_routes() registers: the
         * classification runs at init:9, before any controller exists to ask. If
         * the route moves there, it must move here too; a test pins the two
         * against the registered route table.
         *
         * @since 5.3.3
         *
         * @var string
         */
        private const SHIPMENTS_ROUTE = 'wc-shipstation/v1/orders/shipments';
        /**
         * Instance to call certain functions globally within the plugin
         *
         * @var Main|null
         */
        protected static ?\WooCommerce\Shipping\ShipStation\Main $instance = null;
        /**
         * WPCOM connection facade. Null until the feature flag enables it.
         *
         * @var WPCOM_Connection|null
         */
        protected ?\WooCommerce\Shipping\ShipStation\WPCOM_Connection $wpcom_connection = null;
        /**
         * Main Websparks People Singleton.
         *
         * Ensures only one instance is loaded or can be loaded.
         *
         * @static
         * @return self Main instance.
         */
        public static function instance()
        {
        }
        /**
         * Class constructor.
         */
        public function __construct()
        {
        }
        /**
         * WooCommerce fallback notice.
         *
         * @since 4.1.26
         *
         * @return void
         */
        public function missing_wc_notice()
        {
        }
        /**
         * Include shipstation class.
         *
         * @since 1.0.0
         */
        public function init()
        {
        }
        /**
         * Whether the current request is a ShipStation shipment notification write.
         *
         * Covers the legacy XML shipnotify endpoint and the REST
         * `POST /wc-shipstation/v1/orders/shipments` route, in every URL form each
         * one is served under.
         *
         * It reads the raw request because it has to answer before `init`, long
         * before `rest_api_init` has matched a route -- the same signal
         * `wc_is_rest_api_request()` uses. `$_GET` is preferred where available
         * because PHP has already decoded it and the URI has not.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.3
         *
         * @return bool
         */
        public static function is_shipment_notification_request(): bool
        {
        }
        /**
         * Keep the emails a shipment notification triggers out of the request.
         *
         * Recording a shipment writes a note and transitions the order, and
         * WooCommerce sends the customer-note and completed-order emails inline off
         * the back of that. Rendering an email is an unbounded amount of core and
         * third-party work -- template hooks, the bundled CSS inliner, the mail
         * transport -- and a fatal anywhere in it took the response down (SHIPSTN-165).
         *
         * The Order_Util helpers contain the failures that can be caught; this covers
         * the ones that cannot. Memory exhaustion in the CSS inliner is an E_ERROR,
         * so the only defence is to not render the email in this request at all.
         * WooCommerce's own deferral hands the mail to Action Scheduler, which sends
         * it moments later with per-email failure isolation, so nothing is lost.
         *
         * That last sentence is only true from WooCommerce 10.8, where
         * `DeferredEmailQueue` was introduced. Before it, the same filter built a
         * `WC_Background_Emailer`, and that object's constructors are the only thing
         * that register the queue's two drain handlers -- the
         * `wp_ajax_nopriv_wp_{blog_id}_wc_emailer` loopback worker and the
         * `wp_{blog_id}_wc_emailer_cron` healthcheck. Because the filter is turned on
         * for shipment notifications alone, the object exists only inside those
         * requests, and the loopback the queue posts to itself
         * (`admin-ajax.php?action=wp_{blog_id}_wc_emailer`) is not one of them. Nothing
         * would ever drain the queue: the mail would never be sent and a
         * `wp_{blog_id}_wc_emailer_batch_*` options row would leak per notification.
         * Silently dropping the customer's shipment email is worse than the 500 this
         * is fixing, so below 10.8 the deferral is skipped and delivery stays as it is
         * today -- the Order_Util containment still covers the note-hook and
         * email-render clusters there, leaving only the uncatchable OOM cluster,
         * which is the current behaviour on those versions anyway. The probe is the
         * `deferred_transactional_emails` registration in the public
         * `FeaturesUtil::get_features()`, which shipped with the queue in 10.8; the
         * queue class itself is off limits, like everything in WooCommerce's
         * Internal namespace. Presence, not `feature_is_enabled()`: the toggle only
         * sets the filter's default, and defaults to off. If the registration ever
         * disappears, this fails closed onto today's behaviour.
         *
         * Two priorities matter here:
         *  - `init:9` -- late enough for themes and plugins to have registered, and
         *    for a merchant's own `init` callback at priorities 1-8 to reach the
         *    opt-out filter, while WooCommerce has not yet read its own filter at
         *    `init:10`.
         *  - `99` on the deferral itself, so an ordinary site-wide opt-out at the
         *    default priority does not quietly reinstate the inline render. That is
         *    precedence, not a guarantee: a callback at 100 or higher still wins,
         *    which is why the plugin ships its own opt-out filter.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.3
         *
         * @return void
         */
        public static function maybe_defer_shipment_emails(): void
        {
        }
        /**
         * Bootstrap the WPCOM/Jetpack connection when the feature flag is on.
         *
         * @return void
         */
        protected function maybe_init_wpcom_connection(): void
        {
        }
        /**
         * WPCOM connection facade accessor.
         *
         * Re-runs the gated init when the facade is missing: the settings-checkbox
         * source of the feature flag can turn on after plugins_loaded (the settings
         * save persists mid-request), in which case maybe_init_wpcom_connection()
         * already skipped. Late bootstrap still wires this request's admin hooks;
         * Jetpack's own plugins_loaded-time configuration completes on the next load.
         *
         * @return WPCOM_Connection|null Null when the feature flag is off.
         */
        public function get_wpcom_connection(): ?\WooCommerce\Shipping\ShipStation\WPCOM_Connection
        {
        }
        /**
         * Run instances on time.
         *
         * @since 4.4.6
         */
        public function before_woocommerce_init()
        {
        }
        /**
         * Include needed files.
         *
         * @since 4.4.5
         */
        public function load_files()
        {
        }
        /**
         * Initialize REST API.
         *
         * @since 4.5.2
         */
        public function load_rest_api()
        {
        }
        /**
         * Define integration.
         *
         * @since 1.0.0
         *
         * @param array $integrations Integrations.
         *
         * @return array Integrations.
         */
        public function load_integration($integrations)
        {
        }
        /**
         * Register ShipStation shipping methods.
         *
         * @since 4.9.6
         *
         * @param array $methods Registered shipping methods.
         *
         * @return array Shipping methods.
         */
        public function register_shipping_methods(array $methods): array
        {
        }
        /**
         * Listen for API requests.
         *
         * @since 1.0.0
         */
        public function load_api()
        {
        }
        /**
         * Save refund meta data.
         *
         * @since 4.9.5
         *
         * @param int   $refund_id Refund ID.
         * @param array $args Refund arguments.
         */
        public function save_refund_meta_data($refund_id, $args)
        {
        }
        /**
         * Added ShipStation custom plugin action links.
         *
         * @since 4.1.17
         * @version 4.1.17
         *
         * @param array $links Links.
         *
         * @return array Links.
         */
        public function api_plugin_action_links($links)
        {
        }
        /**
         * Declaring HPOS compatibility.
         */
        public function declare_hpos_compatibility()
        {
        }
        /**
         * Hide ShipStation Checkout Rates internal shipping-item meta from the admin
         * order screen and orders list table. The underscore prefix already hides
         * these from the storefront, emails, and the Store API; wp-admin renders item
         * meta with an empty hide-prefix, so it needs the allow-list filter instead.
         *
         * Fee rows on the admin order screen print no item meta, so the prepaid
         * duties fee tag never shows there. Its entry here reserves the key instead:
         * on WooCommerce 11.0+ admin item saves skip the keys on this list, so the
         * tag cannot be added or edited as custom meta from wp-admin.
         *
         * @since 5.0.9
         * @since 5.4.0 Also reserves the prepaid duties fee tag key.
         * @since 5.4.1 Hides the GPDT rate id and duties amount keys.
         *
         * @param array $hidden Hidden order item meta keys.
         *
         * @return array
         */
        public function hide_internal_order_item_meta(array $hidden): array
        {
        }
    }
    /**
     * Class Order_Util
     *
     * A proxy-style class that centralizes order-related utilities for ShipStation.
     * It abstracts away WooCommerce internals, normalizes differences between legacy
     * and HPOS order storage, and provides convenience methods for common order tasks.
     */
    class Order_Util
    {
        /**
         * Maximum number of shipment identifiers kept in the
         * _shipstation_processed_shipments order meta.
         *
         * @var int
         */
        private const MAX_PROCESSED_SHIPMENTS = 50;
        /**
         * Default maximum number of order notes exported per order.
         *
         * The fetch was unbounded, so orders with a large note history could
         * exhaust PHP's memory limit (SHIPSTN-161's suspected mechanism,
         * reproduced on a seeded store). Orders over the bound export their
         * newest notes.
         *
         * @since 5.3.2
         *
         * @var int
         */
        public const DEFAULT_ORDER_NOTES_LIMIT = 50;
        /**
         * Ceiling for the order-notes limit filter.
         *
         * The batch fetch scales as limit times batch size (up to 500 orders per
         * REST page), so an uncapped filter value could rebuild the unbounded
         * fetch this limit exists to prevent.
         *
         * @since 5.3.2
         *
         * @var int
         */
        public const MAX_ORDER_NOTES_LIMIT = 500;
        /**
         * Maximum comment rows a single bulk note query may materialise.
         *
         * The per-order limit alone does not bound the batch: at the documented
         * ceilings (500 notes x 500 orders per page) a single query could fetch
         * 250,000 rows, more than the unbounded fetch this bound replaces
         * (SHIPSTN-161). The batch is chunked so no query exceeds this many
         * counted notes; 5,000 matches the configuration the fix was measured
         * safe at (100 orders x 50 notes, 143 MB full-request peak). It has not
         * been re-measured at the 500-order page ceiling.
         *
         * @var int
         */
        private const MAX_BATCH_NOTES = 5000;
        /**
         * Comment author WooCommerce writes on its own system notes.
         *
         * @var string
         */
        private const SYSTEM_NOTE_AUTHOR = 'WooCommerce';
        /**
         * Characters of foreign text a single log entry may carry.
         *
         * @var int
         */
        private const LOG_TEXT_CHAR_BOUND = 500;
        /**
         * Bytes of foreign text the sanitising passes will walk.
         *
         * Four bytes is the widest UTF-8 character, so this cannot cut anything
         * that would have survived LOG_TEXT_CHAR_BOUND, and it keeps a dumped
         * payload from being scanned in full only to be thrown away.
         *
         * @var int
         */
        private const LOG_TEXT_BYTE_BOUND = 2048;
        /**
         * Bytes of discarded output the drain keeps, per buffer and in total.
         *
         * @var int
         */
        private const STRAY_OUTPUT_BYTE_BOUND = 4096;
        /**
         * Transient prefix for the throttled export-status warnings.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.7
         *
         * @var string
         */
        public const NO_STATUS_MATCH_TRANSIENT = 'wc_shipstation_no_export_status_match_warned';
        /**
         * Entries of a status list a warning will name; the list is stored or
         * request text.
         *
         * @var int
         */
        private const MAX_STATUSES_LOGGED = 20;
        /**
         * Distinct throttle keys one warning cause may arm within an hour.
         *
         * A cause seeded from request data would otherwise mint a transient per
         * distinct value an authenticated caller sends.
         *
         * @var int
         */
        private const MAX_THROTTLE_KEYS_PER_CAUSE = 20;
        /**
         * Largest buffer the drain will copy out for logging, in bytes.
         *
         * Copying is what costs: ob_get_contents() materialises the whole buffer,
         * doubling peak memory while the request is already failing, and running
         * out there is E_ERROR, which nothing can catch (SHIPSTN-171). Only
         * STRAY_OUTPUT_BYTE_BOUND of the copy survives anyway, so above this the
         * drain logs the size instead.
         *
         * @var int
         */
        private const STRAY_OUTPUT_CAPTURE_LIMIT = 1048576;
        /**
         * Constant variable for admin screen name.
         *
         * @var string $legacy_order_admin_screen.
         */
        public static string $legacy_order_admin_screen = 'shop_order';
        /**
         * Checks whether the OrderUtil class exists
         *
         * @return bool
         */
        public static function wc_order_util_class_exists(): bool
        {
        }
        /**
         * Checks whether the OrderUtil class and the given method exist
         *
         * @param String $method_name Class method name.
         *
         * @return bool
         */
        public static function wc_order_util_method_exists(string $method_name): bool
        {
        }
        /**
         * Checks whether we are using custom order tables.
         *
         * @return bool
         */
        public static function custom_orders_table_usage_is_enabled(): bool
        {
        }
        /**
         * Checks whether HPOS data sync (dual-write to both wc_orders_meta and
         * wp_postmeta) is currently enabled.
         *
         * During a HPOS migration, WooCommerce keeps both storage backends in sync
         * by firing CRUD hooks on every meta change. Direct SQL writes bypass those
         * hooks, so callers must write to both tables manually when sync is on.
         *
         * @return bool
         */
        public static function data_sync_is_enabled(): bool
        {
        }
        /**
         * Returns the relevant order screen depending on whether
         * custom order tables are being used.
         *
         * @return string
         */
        public static function get_order_admin_screen(): string
        {
        }
        /**
         * Check if the object is WC_Order object.
         *
         * @param Mixed $post_object Either Post object or Order object.
         *
         * @return Boolean
         */
        public static function is_wc_order($post_object): bool
        {
        }
        /**
         * Returns the WC_Order object from the object passed to
         * the add_meta_box callback function.
         *
         * @param \WC_Order|\WP_Post $post_or_order_object Either Post object or Order object.
         *
         * @return \WC_Order
         */
        public static function init_theorder_object($post_or_order_object): \WC_Order
        {
        }
        /**
         * Returns the order ID from the order number.
         *
         * @param string $order_number Order number.
         *
         * @return int Order ID.
         */
        public static function get_order_id_from_order_number(string $order_number): int
        {
        }
        /**
         * Determine whether an order line item should be treated as shippable for export.
         *
         * Normally this is just the product's own needs_shipping() flag. The one
         * exception is a WooCommerce Product Bundles "container" line item: when a
         * bundle is configured as "Assembled" the whole bundle ships as a single
         * physical parcel (the container), and Product Bundles records the immutable
         * order-time meta `_bundle_weight` on that container item. If the merchant
         * later switches the bundle to "Unassembled", the live bundle product is
         * forced virtual and its needs_shipping() returns false, which would
         * retroactively strip historical Assembled orders of their only shippable
         * line and leave ShipStation with nothing to ship and no ShipNotify to send
         * (SHIPSTN-138). The order-time `_bundle_weight` meta lets us keep treating
         * such a container as shippable, matching how the order was originally
         * exported.
         *
         * @since 5.1.2
         *
         * @param \WC_Order_Item         $item    Order line item.
         * @param \WC_Product|false|null $product Pre-fetched product for the item when
         *                                        available; pass null to resolve it here.
         *
         * @return bool
         */
        public static function item_needs_shipping($item, $product = null): bool
        {
        }
        /**
         * Whether the order item is a Product Bundles container that shipped as a
         * single assembled parcel at order time.
         *
         * Product Bundles writes the `_bundle_weight` meta on a container line item
         * only when the bundle needed shipping at purchase time, and never rewrites
         * it afterwards, so its presence is a reliable record that the container was
         * a physical shipment for this order regardless of the live product's
         * current virtual state.
         *
         * @since 5.1.2
         *
         * @param \WC_Order_Item $item Order line item.
         *
         * @return bool
         */
        private static function is_assembled_bundle_container($item): bool
        {
        }
        /**
         * Check whether a given item ID is a shippable item.
         *
         * @since 4.7.6
         * @version 4.7.6
         *
         * @param \WC_Order $order   Order object.
         * @param int      $item_id Item ID.
         *
         * @return bool Returns true if item is shippable product.
         */
        public static function is_shippable_item(\WC_Order $order, int $item_id): bool
        {
        }
        /**
         * See how many items in the order need shipping.
         *
         * @param \WC_Order $order Order object.
         *
         * @return int
         */
        public static function order_items_to_ship_count(\WC_Order $order): int
        {
        }
        /**
         * Get address data from Order.
         *
         * @param \WC_Order $order Order object.
         *
         * @result array.
         */
        public static function get_address_data(\WC_Order $order)
        {
        }
        /**
         * Get shipping method names from the order joined with " | ".
         *
         * @param \WC_Order $order Order object.
         * @param boolean  $strip_chars Flag to strip non-alphanumeric characters from method names.
         *
         * @return string Shipping method names, or empty string if none.
         */
        public static function get_shipping_methods(\WC_Order $order, bool $strip_chars = true): string
        {
        }
        /**
         * Get the ShipStation Checkout Rates code stored on the order's shipping item(s).
         *
         * Reads the protected meta written when the customer selects a ShipStation rate
         * at checkout. Returns the first non-empty code found across the order's shipping
         * items, or '' when none carry one (e.g. a flat-rate shipment). The REST export
         * maps this to shipping_preferences.preplanned_fulfillment_id.
         *
         * @since 5.0.9
         *
         * @param \WC_Order $order Order object.
         *
         * @return string Rate code (e.g. 'dos_…'), or '' when absent.
         */
        public static function get_checkout_rate_code(\WC_Order $order): string
        {
        }
        /**
         * Get the GPDT rate ID stored on the order's shipping item(s).
         *
         * Reads the protected meta written when the customer selects a GPDT rate at
         * checkout. Returns the ID of the shipping item the prepaid duties fee tag
         * names, else the first non-empty ID found across the order's shipping
         * items (see get_gpdt_shipping_item()), or '' when none carry one. A
         * rolled-in package has an ID but no duties, so the first ID can belong to
         * a package the fee does not charge. The REST export maps this to
         * shipping_preferences.gpdt_rate_id and adds the duties object only when it
         * is present. It does not check Features::is_gpdt_enabled(): the ID is
         * historical order data, so an order placed while the flag was on keeps
         * exporting it after the flag is turned off.
         *
         * @since 5.4.1
         *
         * @param \WC_Order $order Order object.
         *
         * @return string GPDT rate ID, or '' when absent.
         */
        public static function get_gpdt_rate_id(\WC_Order $order): string
        {
        }
        /**
         * Get the shipping item the order's GPDT fields are read from.
         *
         * That is the item the prepaid duties fee tag names, else the first item
         * with a non-empty GPDT rate ID. The REST export reads the GPDT rate ID and
         * the rate code from this one item, so the two always name the same quote.
         *
         * @since 5.4.1
         *
         * @param \WC_Order $order Order object.
         *
         * @return \WC_Order_Item_Shipping|null The item, or null when no shipping item has a GPDT rate ID.
         */
        public static function get_gpdt_shipping_item(\WC_Order $order): ?\WC_Order_Item_Shipping
        {
        }
        /**
         * Get the shipping item whose GPDT rate ID the prepaid duties fee tag names.
         *
         * The tag's reference is checked against the order's shipping items, so a
         * stale or edited tag that names no quote on the order is not trusted.
         *
         * @since 5.4.1
         *
         * @param \WC_Order $order Order object.
         *
         * @return \WC_Order_Item_Shipping|null The item, or null when no tag reference matches one.
         */
        public static function get_tagged_gpdt_shipping_item(\WC_Order $order): ?\WC_Order_Item_Shipping
        {
        }
        /**
         * The first non-empty scalar value of a meta key across the order's shipping items.
         *
         * @param \WC_Order $order    Order object.
         * @param string   $meta_key Shipping item meta key.
         *
         * @return string The value, or '' when no shipping item carries one.
         */
        private static function get_shipping_item_meta(\WC_Order $order, string $meta_key): string
        {
        }
        /**
         * The entries of an export-status list that name a registered order status.
         *
         * Legacy storage drops unregistered statuses, HPOS reads an empty list or
         * 'any' as every registered status, and 'all' means no filter: each of
         * those exports orders the setting excludes (SHIPSTN-174). Callers query
         * only what is kept and answer with an empty page when nothing is.
         *
         * Registered means listed by wc_get_order_statuses(). On legacy storage
         * the status must also be a registered post status: WP_Query builds its
         * status clause from get_post_stati() and drops the rest, so a status a
         * plugin adds only through the wc_order_statuses filter would pass the
         * guard and still select every order.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.7
         *
         * @param array $statuses Statuses, with or without the wc- prefix.
         * @return string[] The registered entries, in the form they are registered under (wc- prefixed for every WooCommerce status).
         */
        public static function matchable_export_statuses(array $statuses): array
        {
        }
        /**
         * Split an export-status list into registered entries and skipped ones.
         *
         * One pass decides both, so a bare slug the stores accept is never
         * reported as skipped. Callers that need both halves partition once and
         * hand the skipped half to warn_skipped_export_statuses().
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.7
         *
         * @param array $statuses Statuses, with or without the wc- prefix.
         * @return array{kept: string[], skipped: string[]} Kept entries as registered, skipped entries as stored.
         */
        public static function partition_export_statuses(array $statuses): array
        {
        }
        /**
         * The wc- prefixed form of every string entry of a status list,
         * registered or not, so callers can compare a stored list with the
         * prefixed statuses a request resolves to.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.7
         *
         * @param array $statuses Statuses, with or without the wc- prefix.
         * @return string[]
         */
        public static function prefixed_export_statuses(array $statuses): array
        {
        }
        /**
         * A status in its wc- prefixed form.
         *
         * @param string $status Status, with or without the wc- prefix.
         * @return string
         */
        private static function prefixed_status(string $status): string
        {
        }
        /**
         * Keep the non-empty strings of a status list.
         *
         * @param array $statuses Raw list, possibly from a filter or option write.
         * @return string[]
         */
        private static function string_statuses(array $statuses): array
        {
        }
        /**
         * Warn, throttled, that the enabled export statuses select nothing.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.7
         *
         * @param array $statuses The list that cannot match.
         * @return void
         */
        public static function warn_export_statuses_cannot_match(array $statuses): void
        {
        }
        /**
         * Warn, throttled, naming enabled export statuses that are not registered.
         *
         * Their orders are left out while the rest of the list exports, so this
         * line is the merchant's only clue. Call it only when some entries are
         * kept: an all-skipped list is reported by warn_export_statuses_cannot_match().
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.7
         *
         * @param array $skipped The skipped half of partition_export_statuses().
         * @return void
         */
        public static function warn_skipped_export_statuses(array $skipped): void
        {
        }
        /**
         * A status list as one bounded, single-line log fragment.
         *
         * The list is stored or request text this plugin does not control:
         * unbounded, a poll could write a large entry, and a newline would read
         * as a second entry (SHIPSTN-171).
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.7
         *
         * @param array $statuses Statuses to name.
         * @return string
         */
        public static function statuses_for_log(array $statuses): string
        {
        }
        /**
         * Log an export-status warning at most once an hour per distinct cause.
         *
         * Keys share the export-status prefix, so this is not a general throttle.
         * The transient arms only after the write lands, so a swallowed warning
         * retries on the next poll. Every transient call is contained: their
         * hooks are foreign code inside the export boundary (SHIPSTN-171).
         *
         * The seed is "cause|sorted entries". Each cause may arm
         * MAX_THROTTLE_KEYS_PER_CAUSE distinct keys an hour; past that the cause
         * shares one key, so a caller varying a request-seeded mapping can neither
         * mint a transient per value nor write a log line per poll.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.7
         *
         * @param string $key_seed Distinct cause, hashed into the transient key.
         * @param string $message  Warning message.
         * @return void
         */
        public static function warn_export_status_once(string $key_seed, string $message): void
        {
        }
        /**
         * Whether a throttle key is armed. A failed read counts as not armed.
         *
         * @param string $throttle_key Transient name.
         * @return bool
         */
        private static function throttle_is_armed(string $throttle_key): bool
        {
        }
        /**
         * Whether a cause may still arm a distinct key this hour.
         *
         * @param string $cause Cause prefix of the seed.
         * @return bool
         */
        private static function throttle_budget_allows(string $cause): bool
        {
        }
        /**
         * Record that a cause armed one more distinct key.
         *
         * @param string $cause Cause prefix of the seed.
         * @return void
         */
        private static function count_throttle_key(string $cause): void
        {
        }
        /**
         * Transient name holding the distinct-key count of a cause.
         *
         * @param string $cause Cause prefix of the seed.
         * @return string
         */
        private static function throttle_count_key(string $cause): string
        {
        }
        /**
         * Get all WooCommerce order statuses.
         *
         * @return array
         */
        public static function get_all_order_statuses(): array
        {
        }
        /**
         * Get order notes grouped by visibility.
         *
         * Fetches the order's newest notes, up to the order-notes limit (see
         * get_order_notes_limit()), and separates them into:
         * - Customer notes (visible to the customer).
         * - Private notes (internal use only).
         *
         * The limit applies to each group on its own: an order over the limit keeps
         * its newest notes per group, so a run of newer customer notes cannot push
         * every private note out of the export, or the other way round.
         *
         * @since 4.9.0
         * @since 5.0.2 Grouped by visibility.
         * @since 5.3.2 Bounded at the order-notes limit, applied per visibility group.
         *
         * @param \WC_Order $order Order object.
         *
         * @return array{
         * private: string[],
         * customer: string[]
         * }
         */
        public static function get_order_notes(\WC_Order $order): array
        {
        }
        /**
         * Build the get_comments() args shared by every order-note fetch.
         *
         * One builder so the live fetch paths cannot drift apart. The raw-SQL
         * counts mirror these defaults by hand and are the one place that can
         * still drift; keep them in step when editing this.
         *
         * @since 5.3.2
         *
         * @param array $target Target clause: array( 'post_id' => $id ) or array( 'post__in' => $ids ).
         * @param int   $number Maximum rows to fetch.
         * @return array Arguments for get_comments().
         */
        private static function order_note_query_args(array $target, int $number): array
        {
        }
        /**
         * Maximum number of order notes exported per order.
         *
         * @since 5.3.2
         *
         * @return int Always between 1 and MAX_ORDER_NOTES_LIMIT.
         */
        public static function get_order_notes_limit(): int
        {
        }
        /**
         * Run an order-note comment query with the export's own visibility rules.
         *
         * Swaps two clauses for the duration of the query: WooCommerce's
         * `exclude_order_comments` comes off, and system notes are excluded in SQL.
         * System notes are dropped from the payload anyway, so fetching them only
         * builds WP_Comment objects to throw away.
         *
         * @since 5.3.2
         *
         * @param array $args Arguments for get_comments().
         * @return array|null Comment objects, or null when the query failed.
         */
        private static function fetch_order_notes(array $args): ?array
        {
        }
        /**
         * The empty grouped-notes structure every note path starts from.
         *
         * @since 5.3.2
         *
         * @return array{private: string[], customer: string[]}
         */
        private static function empty_note_groups(): array
        {
        }
        /**
         * Comment authors WooCommerce writes on its own system notes.
         *
         * WC stores the author as the translatable __( 'WooCommerce', 'woocommerce' )
         * (WC_Order::add_order_note()) and compares against the translated string
         * when classifying notes (wc_get_order_notes()), so on a translated locale
         * the stored author is the translation, not the literal. Both are excluded
         * so the plugin and core agree on what a system note is; undetected system
         * notes would consume cap slots and can evict every merchant note.
         *
         * @since 5.3.2
         *
         * @return string[] One or two author strings, literal first.
         */
        private static function system_note_authors(): array
        {
        }
        /**
         * Placeholder SQL template excluding system notes, byte-exact on the author.
         *
         * CAST AS BINARY keeps the comparison byte-exact, matching the strict
         * in_array() in export_note_content(); the column collation would otherwise
         * also drop authors differing only in case or trailing spaces. One builder
         * for the live fetch's clause filter and the raw count query, so the two
         * comparisons cannot drift apart.
         *
         * The template is unprepared on purpose: the caller passes the same
         * $authors array through its own prepare(), so no prepared fragment is ever
         * re-scanned by a second prepare().
         *
         * The authors are a parameter rather than a second system_note_authors()
         * call so the placeholder count and the bound values cannot disagree: one
         * array sizes the template and supplies the arguments. Deriving them
         * separately would leave prepare() to fail on a count mismatch, and a
         * failed prepare() returns an empty string, degrading the WHERE fragment
         * into malformed SQL.
         *
         * @since 5.3.2
         *
         * @param string   $column  Comment-author column reference, caller-built
         *                          from wpdb table names, never from input.
         * @param string[] $authors System authors, from system_note_authors(); the
         *                          same array must be bound by the caller.
         * @return string SQL fragment with one %s per system author.
         */
        private static function system_author_exclusion_sql(string $column, array $authors): string
        {
        }
        /**
         * Decode one note's exportable content, or null for a system note.
         *
         * System notes are already excluded in SQL; a third-party clause could put
         * them back, so the byte-exact author guard runs here too.
         *
         * The authors are a parameter because this runs once per note: resolving
         * them here would put a __() call and its two filter dispatches on the
         * per-note path, thousands of times on a full page. Callers resolve once
         * per loop.
         *
         * @since 5.3.2
         *
         * @param object   $note    Comment object.
         * @param string[] $authors System authors, from system_note_authors().
         * @return string|null Decoded content, or null when the note is not exported.
         */
        private static function export_note_content(object $note, array $authors): ?string
        {
        }
        /**
         * Split order-note comments into the customer-visible and private groups.
         *
         * @since 5.3.2
         *
         * @param array $notes Comment objects for a single order.
         * @return array{private: string[], customer: string[]}
         */
        private static function group_order_notes(array $notes): array
        {
        }
        /**
         * Fetch an over-limit order's notes with the bound applied per visibility group.
         *
         * One bounded query per group, selected in SQL on the `is_customer_note`
         * meta, so each group keeps its own newest notes. A single newest-N query
         * cannot do that: whichever group dominates the newest N evicts the other.
         * The group is known from the query itself, so no note needs a meta read.
         *
         * @since 5.3.2
         *
         * @param int $order_id Order ID.
         * @param int $limit    Maximum notes per group.
         * @return array{private: string[]|null, customer: string[]|null} Grouped
         *                     note contents; a group is null when its own query
         *                     failed, so the caller can degrade just that group.
         */
        private static function fetch_order_notes_by_group(int $order_id, int $limit): array
        {
        }
        /**
         * Run one bounded order-note query narrowed to a single visibility group.
         *
         * @since 5.3.2
         *
         * @param array  $target Target clause: array( 'post_id' => $id ) or array( 'post__in' => $ids ).
         * @param string $group  'private' or 'customer'.
         * @param int    $number Maximum rows to fetch.
         * @return array|null Comment objects, or null when the query failed.
         */
        private static function fetch_group_notes(array $target, string $group, int $number): ?array
        {
        }
        /**
         * Reduce comment objects to their exportable contents, in query order.
         *
         * @since 5.3.2
         *
         * @param array $notes Comment objects.
         * @return string[] Decoded contents, system notes dropped.
         */
        private static function collect_note_contents(array $notes): array
        {
        }
        /**
         * Meta query selecting one visibility group of order notes.
         *
         * Follows group_order_notes(): a note is customer-visible when its
         * `is_customer_note` meta is truthy, private when the meta is absent or
         * falsy ('' or '0'). The match is exact for the values WooCommerce
         * writes; shapes it never produces can diverge, such as a
         * whitespace-padded value under a PAD SPACE collation, or duplicate meta
         * rows, where SQL matches any row but PHP reads a single one.
         *
         * @since 5.3.2
         *
         * @param string $group 'private' or 'customer'.
         * @return array Meta query clauses.
         */
        private static function group_meta_query(string $group): array
        {
        }
        /**
         * Mark a batch of orders as exported in a single SQL round-trip for the
         * `_shipstation_exported` meta marker. Order notes are still inserted
         * per-order so the buyer-facing audit trail is preserved and existing
         * comment hooks continue to fire.
         *
         * The marker write goes direct-to-SQL rather than through `save_meta_data()`.
         * That is the point of the bulk path: one query per batch instead of N, and
         * — as a side effect — HPOS's `after_meta_change` cascade that would have
         * bumped `wc_orders.date_updated_gmt` (re-triggering ShipStation's
         * `modified_after` poll) never fires, so no filter dance is needed.
         *
         * Already-exported orders are skipped so the call is idempotent. Neither
         * `wp_postmeta` nor `wc_orders_meta` carries a unique index on
         * `(object_id, meta_key)` — `wc_orders_meta` indexes that pair with a plain
         * `KEY`, not a `UNIQUE KEY` — so prior `_shipstation_exported` rows for the
         * batch are deleted before the bulk `INSERT` on both storage backends to
         * keep concurrent calls and post-crash retries from accumulating duplicate
         * meta rows.
         *
         * Trade-off: bypassing `save_meta_data()` skips WC's per-meta hooks
         * (`update_post_meta` / `updated_postmeta`, HPOS `after_meta_change`).
         * Third-party code listening for those events on `_shipstation_exported`
         * will not be notified by this path. The marker value, key, and the
         * "Order has been exported to Shipstation" order note are unchanged.
         *
         * @since 5.0.4
         *
         * @param \WC_Order[] $orders Order objects.
         * @return void
         */
        public static function mark_orders_exported_bulk(array $orders): void
        {
        }
        /**
         * Write one meta key of an order without changing its modified date.
         *
         * The export must not move an order's modified date: ShipStation pages by
         * it. A CRUD save_meta_data() on HPOS updates date_updated_gmt, so this
         * writes the way mark_orders_exported_bulk() writes the export marker: a
         * direct delete and insert in every live meta table (the same delete then
         * insert as that marker), then the same cache invalidation. The order
         * object's meta is then re-read from storage so this request sees the new
         * value too: that also drops any unsaved meta change on the object passed
         * in, so pass an order with no pending meta changes.
         *
         * @since 5.4.3
         *
         * @param \WC_Order   $order Order to write.
         * @param string     $key   Meta key.
         * @param mixed|null $value Value to store (serialized when needed), or null to delete the key.
         * @return bool Whether every table was written.
         */
        public static function write_order_meta_silently(\WC_Order $order, string $key, $value): bool
        {
        }
        /**
         * Invalidate the per-order object/meta caches for the `_shipstation_exported`
         * marker after a raw-SQL write bypassed WC's data store.
         *
         * Mirrors the invalidation WooCommerce performs itself when CRUD is bypassed
         * for performance (see OrdersTableDataStore::clear_cached_data() and
         * get_post_orders_for_ids()). Without this, a persistent object cache keeps
         * serving the pre-marker order/meta, so the idempotency guard and other
         * get_meta() readers miss the marker (SHIPSTN-139).
         *
         * @since 5.3.1
         *
         * @param int[] $ids     Order IDs whose marker was just written.
         * @param bool  $hpos    Whether HPOS is the active storage backend.
         * @param bool  $sync_on Whether HPOS<->posts sync is enabled.
         * @return void
         */
        private static function invalidate_exported_marker_cache(array $ids, bool $hpos, bool $sync_on): void
        {
        }
        /**
         * Prime the WooCommerce order-items and order-itemmeta caches for a batch of order IDs.
         *
         * WooCommerce's CPT order data store (which HPOS inherits `read_items()` from) caches
         * items under `'order-items-{order_id}'` in the `'orders'` group. When either data store
         * loads full orders with `wc_get_orders()`, it calls `prime_order_item_caches_for_orders()`
         * and bulk-loads the items for the whole batch. Orders read any other way, such as one
         * `wc_get_order()` call each, fire one `wc_order_items` SELECT per order on
         * `$order->get_items()`.
         *
         * This method is for orders that are not loaded through `wc_get_orders()`. It primes
         * less than core does: only the item lists and the item meta cache, in two queries:
         *   1. `SELECT ... FROM wc_order_items WHERE order_id IN ( ... )`: the `'order-items-{order_id}'` lists.
         *   2. `update_meta_cache( 'order_item', $all_item_ids )`: WordPress's `order_item` meta cache.
         *
         * Core's prime also caches each item row, the raw item meta and the product posts.
         *
         * @since 5.0.4
         *
         * @param int[] $order_ids Order IDs to prime.
         * @return void
         */
        public static function prime_order_items_for_batch(array $order_ids): void
        {
        }
        /**
         * Prime the refund cache for a batch of order IDs.
         *
         * `$order->get_refunds()` caches each order's refunds in the `'orders'`
         * group, but WooCommerce changed the key and the payload in 10.8.0:
         *
         * - WC 10.8+  reads `WC_Cache_Helper::get_cache_prefix( 'orders' ) . 'refund_ids' . $id`, holding refund IDs.
         * - WC 10.7.x reads `WC_Cache_Helper::get_cache_prefix( 'orders' ) . 'refunds' . $id`, holding refund objects.
         *
         * Core's own batch helper, `prime_refund_caches_for_orders()`, checks
         * whichever key its version reads and skips every order already cached; it
         * exists from WC 10.7 only. Only the key the running version reads is
         * primed and checked for warmth here: hydrated refund objects are
         * expensive to serialize into a persistent cache group and nothing reads
         * their key on 10.8+, while the `refund_ids` key costs one small array and
         * is written on every version. Checking the running version's key alone
         * also lets a batch that core primed moments earlier skip cleanly, since
         * core writes only that key. The plugin declares `WC requires at least:
         * 10.8`, but WordPress does not enforce that header, so a 10.7 store can
         * update the plugin and land in this method: there the objects key is
         * primed too, because core's prime would otherwise re-fetch and fatal on
         * the corrupted row exactly as it does without this method.
         *
         * The `'orders'` group can be persistent, so a degraded entry written here
         * stays visible to every later reader - other requests included - until an
         * order write rotates the group prefix (`wc_delete_shop_order_transients()`).
         * The keys written on the degraded path are recorded so
         * flush_degraded_refund_primes() can drop them at the end of the request.
         *
         * Fetches every refund whose parent is in the batch with a single
         * `wc_get_orders()` call (HPOS aliases `post_parent__in` to
         * `parent_order_id`), groups the refunds by parent, and stashes each
         * parent's IDs and objects under the two keys above.
         *
         * A refund that cannot be hydrated (corrupted row, SHIPSTN-164) is logged
         * and skipped instead of fataling the batch: its parent order is primed
         * with its readable refunds only, so downstream `get_refunds()` callers
         * (and core's own prime, which would otherwise re-fetch and hit the same
         * fatal) do not touch the bad row for the rest of the request;
         * flush_degraded_refund_primes() then leaves the next reader to query
         * again. Call this BEFORE hydrating the batch's order objects: a
         * `wc_get_orders()` fetch of shop_orders runs core's refund prime
         * internally, and only a warm cache keeps it from throwing.
         *
         * A fetch that returns zero refunds for the whole batch writes nothing:
         * that result cannot be told apart from a query failure that HPOS
         * swallows into an empty set, and an empty entry would stop core's prime
         * from ever re-checking. The batch is left cold for core's prime instead.
         * On a page with no refunds at all this forfeits the prime's saving (both
         * exports then rely on core's prime, which runs when they load the page);
         * that costs one query and is accepted over trusting an
         * ambiguous empty answer, since the batch query and the per-order queries
         * do not necessarily fail together.
         *
         * @since 5.0.4
         * @since 5.3.4 Primes the key the running WooCommerce reads (plus the
         *              pre-10.8 `refunds` key below 10.8), falls back to
         *              per-refund reads when the bulk fetch throws, and skips the
         *              write entirely when the fetch reports no refunds for the
         *              batch.
         * @since 5.3.9 Records the keys written on the degraded path for
         *              flush_degraded_refund_primes().
         *
         * @see \WC_Order::get_refunds() Reads the cache keys primed here.
         * @see \Abstract_WC_Order_Data_Store_CPT::prime_refund_caches_for_orders() Core's
         *      batch prime; runs inside shop_order hydration and skips warm keys.
         *
         * @param int[] $order_ids Order IDs to prime.
         * @return void
         */
        public static function prime_refunds_for_batch(array $order_ids): void
        {
        }
        /**
         * Cache keys written by prime_refunds_for_batch() on its degraded path.
         *
         * @var string[]
         */
        private static array $degraded_refund_keys = array();
        /**
         * Remember a key written on the degraded path.
         *
         * The first key also arms a shutdown flush, so an uncaught throw or a
         * fatal before the surface's own flush call cannot leave the key behind.
         * The exact key is kept rather than the order ID because an order save
         * mid-batch rotates the group prefix.
         *
         * @since 5.3.9
         *
         * @param string $key Cache key in the 'orders' group.
         * @return void
         */
        private static function record_degraded_refund_key(string $key): void
        {
        }
        /**
         * Drop the refund cache entries written on the degraded prime path.
         *
         * A list primed after a hydration failure leaves out the refunds that could
         * not be read, under the key `WC_Order::get_refunds()` reads in the shared,
         * possibly persistent `'orders'` group. Every other reader would see the
         * order with fewer refunds than it has until an order save rotates the
         * prefix (SHIPSTN-168). Called at the end of every export page and
         * shipnotify request, and once more at shutdown when a degraded prime ran;
         * a clean prime records no keys, so it costs nothing there. A concurrent
         * request can still read the list before this runs. Each delete is
         * contained on its own: a throwing object cache must not turn a built
         * page into a 500 from inside a finally, nor keep the other keys.
         *
         * @since 5.3.9
         *
         * @return void
         */
        public static function flush_degraded_refund_primes(): void
        {
        }
        /**
         * Overrides the WC_VERSION check in needs_legacy_refund_cache_key().
         *
         * Test seam only: WC_VERSION is a constant and cannot vary per test.
         * Null derives the answer from the running WooCommerce.
         *
         * @var bool|null
         */
        private static ?bool $needs_legacy_refund_cache_key = null;
        /**
         * Whether the pre-10.8 refund objects cache key must be primed.
         *
         * `WC_Order::get_refunds()` reads `refund_ids{id}` (IDs) from WC 10.8 and
         * `refunds{id}` (hydrated objects) before that. Nothing reads the objects
         * key on 10.8+, and hydrated refund objects are expensive to store in a
         * persistent cache group, so it is primed only where it is read.
         *
         * @since 5.3.4
         *
         * @return bool
         */
        private static function needs_legacy_refund_cache_key(): bool
        {
        }
        /**
         * Fetch the refunds for a set of parent orders, skipping any refund that
         * cannot be hydrated.
         *
         * Fallback for prime_refunds_for_batch() when the bulk fetch throws. One
         * ID-only query lists the batch's refunds - `'return' => 'ids'` never
         * hydrates a refund object, so a corrupted row (SHIPSTN-164) cannot throw
         * there - and each refund is then read individually. An unreadable refund
         * is logged and left out while every readable refund is still returned.
         *
         * A listing that returns zero IDs marks every parent as unprimable: the
         * bulk fetch only throws while hydrating a refund, so the batch
         * demonstrably holds at least one refund row, and an empty listing can
         * only mean the query failed silently (HPOS swallows a query-build
         * exception into an empty result). Trusting it would prime every order
         * in the batch as refund-less and hide real refunds from the shared
         * cache. A listing that returns IDs proves the query ran, so parents
         * whose refunds all turn out unreadable are still safely primed with an
         * empty, filtered set.
         *
         * Cost is one query plus one read per refund, independent of how many
         * orders the page holds.
         *
         * @since 5.3.4
         *
         * @param int[] $parent_ids Parent order IDs whose refunds to fetch.
         * @return array{refunds: \WC_Order_Refund[], skip_parents: int[]} Readable
         *               refunds, plus the parents whose refund IDs could not be
         *               listed (callers must not prime those orders).
         */
        private static function get_readable_refunds(array $parent_ids): array
        {
        }
        /**
         * Orders whose refund read failure was already logged this request.
         *
         * @var array<int, bool>
         */
        private static array $qty_refund_failure_logged = array();
        /**
         * Read the refunded quantity for a line item, tolerating unreadable refunds.
         *
         * `WC_Order::get_qty_refunded_for_item()` iterates `$order->get_refunds()`,
         * which re-queries and hydrates the order's refunds whenever the refund
         * cache is cold - after an eviction on a persistent object cache, or when
         * the prime's fallback could not determine the order's refund IDs. A
         * corrupted refund row (SHIPSTN-164) then throws at the consumption site
         * even though prime_refunds_for_batch() already ran. Degrade to zero
         * refunded quantity so the export continues; the order then exports its
         * full, un-refunded item quantities, matching the batch-prime degradation.
         *
         * Every shippable item of the order fails the same way, so the failure is
         * logged once per order per export page rather than once per item. The
         * memo is flushed with flush_qty_refund_failure_log() at the end of each
         * export page and shipnotify request, so a long-lived process (WP-CLI,
         * cron) keeps logging a failure that recurs later.
         *
         * @since 5.3.4
         *
         * @param \WC_Order $order   Order being exported.
         * @param int      $item_id Line item ID.
         * @return int|float Absolute refunded quantity, or 0 when the order's refunds cannot be read.
         */
        public static function safe_qty_refunded_for_item(\WC_Order $order, int $item_id)
        {
        }
        /**
         * Reset the once-per-order memo of logged refund read failures.
         *
         * Called at the end of every export page (alongside the notes-cache flush)
         * and of every shipnotify request, so the memo cannot grow across pages in
         * a long-lived process or silence a recurring failure.
         *
         * @since 5.3.4
         *
         * @return void
         */
        public static function flush_qty_refund_failure_log(): void
        {
        }
        /**
         * Pre-fetched order-notes cache, keyed by order ID.
         *
         * @var array<int, array{private: string[], customer: string[]}>
         */
        private static array $order_notes_cache = array();
        /**
         * Prime the order-notes cache for a batch of order IDs.
         *
         * WordPress's `get_comments()` result cache is keyed by a hash of its arguments,
         * so a per-order call cannot be served from a batch query's cache. This method
         * instead bulk-fetches the at-or-under-limit orders' notes in chunks whose
         * counted notes fit the batch budget, primes `wp_commentmeta` per chunk with
         * one `update_meta_cache()`, and stores the resolved `{ private, customer }`
         * arrays in a class-level map that `get_order_notes()` consults before
         * falling back to the per-order path.
         *
         * Each order is bounded on its own: an aggregate counts the notes per order
         * first, and over-limit orders are routed per visibility group (see
         * prime_over_limit_orders()) so one order cannot consume the whole batch's
         * fetch window and neither group starves the other (SHIPSTN-161).
         *
         * @since 5.0.4
         * @since 5.3.2 Bounded per order.
         *
         * @param int[] $order_ids Order IDs to prime.
         * @return void
         */
        public static function prime_order_notes_for_batch(array $order_ids): void
        {
        }
        /**
         * Prime the notes of orders whose total count exceeds the per-order limit.
         *
         * On the store population this bound targets, most of a page can be over
         * the limit, and a per-order refetch (two meta-joined queries each) would
         * trade the memory failure for a request-time one. Instead the orders are
         * counted per visibility group and each group is routed on its own:
         *
         * - A group at or under the limit is complete inside a shared window, so
         *   it shares one bounded `post__in` query with other orders. The window
         *   is the chunk's exact group-count sum: it covers every row of every
         *   order's group, so a neighbour's newer notes cannot clip an order.
         * - A group over the limit needs its own newest-N query; only that group
         *   pays the per-order cost. Measured slope: two queries per over-limit
         *   group per order, so a page where every order's private group is
         *   bloated still pays one to two queries per order. That residue is
         *   close to inherent (newest-N-per-order cannot be batched without
         *   window functions); healthy pages stay flat regardless of page size.
         * - An empty group issues no query at all.
         *
         * Failures unseed the affected orders (logged at the fetch), so
         * get_order_notes() can retry them instead of exporting empty notes.
         *
         * @since 5.3.2
         *
         * @param array<int, array{private: int, customer: int}> $group_counts Per-group
         *                   note counts keyed by over-limit order ID, already seeded.
         * @param int                                            $limit Per-group note limit.
         * @return void
         */
        private static function prime_over_limit_orders(array $group_counts, int $limit): void
        {
        }
        /**
         * Split a counted batch into chunks whose note totals fit the batch budget.
         *
         * @since 5.3.2
         *
         * @param array<int, int> $counts Note count keyed by order ID; every count
         *                                is at most MAX_ORDER_NOTES_LIMIT, so any
         *                                single order fits a chunk.
         * @return int[][] Lists of order IDs.
         */
        private static function chunk_by_note_count(array $counts): array
        {
        }
        /**
         * Fetch and cache the notes for one chunk of at-or-under-limit orders.
         *
         * @since 5.3.2
         *
         * @param int[] $order_ids Order IDs whose counted notes fit the batch budget.
         * @param int   $limit     Per-order note limit.
         * @return void
         */
        private static function prime_bulk_chunk(array $order_ids, int $limit): void
        {
        }
        /**
         * Count each order's exportable notes per visibility group.
         *
         * Mirrors the WHERE that `get_comments()` builds above. Note that
         * `'approve' => 'approve'` is not a `WP_Comment_Query` argument (`approve`
         * is a value of `status`), so the live query leaves `status` at its default
         * and matches held notes too. This count does the same so the two agree.
         *
         * The mirror is of the default clauses only: this count is raw SQL, so it
         * bypasses the comment-query filter chain (`comments_clauses`,
         * `pre_get_comments`) that the live fetch runs. A plugin narrowing
         * order-note visibility desynchronises the two on every request, not just
         * under a race. It only routes orders between bounded paths, so a
         * disagreement cannot make the fetch unbounded: the bulk query carries its
         * own ceiling. A stale-low or filter-skewed count can still let that
         * ceiling clip a neighbouring order's notes for the one request.
         *
         * The group split mirrors group_meta_query(): a note is customer-visible
         * when a truthy `is_customer_note` meta row exists, private otherwise. The
         * meta table joins once per note on the keyed row and both counts are
         * DISTINCT over comment IDs, so a note carrying duplicate meta rows is
         * still counted once (as customer when any row is truthy) while both fetch
         * arms match it; that degenerate shape can undersize a shared window by
         * the duplicate, nothing more.
         *
         * @since 5.3.2
         *
         * @param int[] $order_ids Order IDs, already sanitised to integers.
         * @return array<int, array{private: int, customer: int}>|null Counts keyed
         *                       by order ID, omitting orders with no notes. Null
         *                       when the query failed.
         */
        private static function count_order_notes_by_group(array $order_ids): ?array
        {
        }
        /**
         * Flush the pre-fetched order-notes cache.
         *
         * The cache is scoped to one export page by design. Both export surfaces
         * flush after each page's payload pass (the REST controller in a finally,
         * so a throwing payload cannot skip it; the XML export after its page is
         * built); long-lived processes (WP-CLI, Action Scheduler) exporting many
         * pages would otherwise grow the map without bound. Tests use it to reset
         * state between cases.
         *
         * @since 5.3.2
         *
         * @return void
         */
        public static function flush_order_notes_cache(): void
        {
        }
        /**
         * Drop cache entries so get_order_notes() can query those orders itself.
         *
         * @since 5.3.2
         *
         * @param int[] $order_ids Order IDs to unseed.
         * @return void
         */
        private static function unseed_order_notes_cache(array $order_ids): void
        {
        }
        /**
         * Prime the WP post + postmeta caches for every product referenced by a batch of orders.
         *
         * `$item->get_product()` routes through `WC_Product_Factory`, which does not cache
         * instances across calls — every call runs the data-store `read()`, hitting
         * `wp_posts` and `wp_postmeta` on a cache miss. On a 500-order batch with a few
         * items each that is ~1,500 uncached round trips per request.
         *
         * Priming the post + postmeta caches once for every unique product or variation ID
         * across the batch turns all subsequent `get_product()` calls into cache hits.
         * `_prime_post_caches()` internally skips already-cached IDs, so this is safe to
         * call unconditionally. Call after `prime_order_items_for_batch()` so the
         * `$order->get_items()` iteration below is itself a cache hit.
         *
         * @since 5.0.4
         *
         * @param \WC_Order[] $orders Hydrated orders whose line-item products should be primed.
         * @return void
         */
        public static function prime_products_for_batch(array $orders): void
        {
        }
        /**
         * Checks whether the WooCommerce Cost of Goods Sold feature is enabled.
         *
         * @return bool
         */
        public static function is_cogs_enabled(): bool
        {
        }
        /**
         * Whether a ShipStation shipment has already been recorded on an order.
         *
         * Backs the shipnotify idempotency guard (SHIPSTN-53) so ShipStation's
         * hourly retries do not re-add the tracking note or re-increment the
         * shipped-item counter. An empty key disables dedup (the caller has no
         * stable identifier for this shipment).
         *
         * @since 5.3.1
         *
         * @param \WC_Order $order Order to check.
         * @param string   $key   Stable shipment identifier (REST: notification_id; XML: "tracking|carrier").
         * @return bool True when the key is non-empty and already recorded.
         */
        public static function shipment_already_processed(\WC_Order $order, string $key): bool
        {
        }
        /**
         * Record a ShipStation shipment identifier on an order.
         *
         * Later retries carrying the same key are then recognized as duplicates by
         * self::shipment_already_processed(). No-op on an empty key or a key that is
         * already recorded. (SHIPSTN-53)
         *
         * @since 5.3.1
         *
         * @param \WC_Order $order Order to update.
         * @param string   $key   Stable shipment identifier.
         * @return void
         */
        public static function mark_shipment_processed(\WC_Order $order, string $key): void
        {
        }
        /**
         * Record a tracking number with the Shipment Tracking extension, containing
         * any failure, with an order-meta fallback when the write did not land.
         *
         * The writer hands control to the Shipment Tracking extension and
         * everything hooked into its write, so it runs contained (SHIPSTN-165).
         * When the writer is unavailable (Shipment Tracking older than 1.4.0) or
         * threw and was contained, the tracking number falls back to the
         * _tracking_provider / _tracking_number / _date_shipped order meta: the
         * shipment is marked processed either way, so without the fallback the
         * number would be lost for good. The fallback save fires foreign-hookable
         * meta hooks of its own, so it runs contained as well; when even that
         * fails, the containment log entries are what remains of the number.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.3
         *
         * @param \WC_Order      $order           Order the shipment belongs to.
         * @param string        $tracking_number Tracking number.
         * @param string        $carrier         Carrier name; stored lower-case.
         * @param int           $timestamp       Shipped date as a Unix timestamp.
         * @param callable|null $writer          Tracking writer, receiving order ID,
         *                                       tracking number, lower-cased carrier
         *                                       and timestamp. Defaults to
         *                                       wc_st_add_tracking_number() when the
         *                                       extension exposes it; overridable so
         *                                       tests can drive the fallback paths.
         * @return bool True when the extension write landed, false when the meta
         *              fallback ran (whether or not it succeeded).
         */
        public static function store_tracking_number_safely(\WC_Order $order, string $tracking_number, string $carrier, int $timestamp, ?callable $writer = null): bool
        {
        }
        /**
         * Add an order note, containing any failure in the tail that follows it.
         *
         * WC_Order::add_order_note() writes the comment row first, then hands control
         * to everyone else: woocommerce_new_customer_note, where WooCommerce renders
         * and sends the customer-note email, and woocommerce_order_note_added, which
         * fires for private notes too. A fatal anywhere in there used to turn an
         * already-recorded shipment into a 500 (SHIPSTN-165).
         *
         * The note ID is captured from wp_insert_comment as well as taken from the
         * return value: the row lands before the tail runs, and the return value is
         * unreachable when the tail throws. Callers do not consume the ID today; it
         * exists so the log entry and the return contract can report the note that
         * actually landed.
         *
         * Memory exhaustion in the tail is an E_ERROR and is not catchable here.
         * Main::maybe_defer_shipment_emails() is what covers that.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.3
         *
         * @param \WC_Order $order            Order to annotate.
         * @param mixed    $note             Note content, normally a string. Untyped on
         *                                   purpose: it arrives from the public
         *                                   woocommerce_shipstation_shipnotify_tracking_note
         *                                   filter, and a type hint would fatal at the call
         *                                   site, outside this method's own containment.
         * @param bool     $is_customer_note Whether the note is customer-facing.
         * @return int Comment ID, or 0 when no note was written.
         */
        public static function add_order_note_safely(\WC_Order $order, $note, bool $is_customer_note): int
        {
        }
        /**
         * Move an order to a new status, containing any failure in the tail.
         *
         * The transition sends the shipped-status emails and runs every callback
         * attached to them, so it needs the same containment as the note
         * (SHIPSTN-165).
         *
         * Whether it landed cannot be read from the call. WC_Order::save() writes the
         * row and only then runs status_transition(), whose try/catch misses Error --
         * so an Error from a transition callback escapes after the order is saved,
         * while an Exception thrown before the write is swallowed and returns false.
         * The woocommerce_after_order_object_save capture is a fast path, but it can
         * be skipped without anything visible here (the hook fires after save_items(),
         * so a throw from woocommerce_update_order lands in between), so the answer
         * of record is a re-read of the persisted status.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.3
         *
         * @param \WC_Order    $order      Order to transition.
         * @param string|null $new_status Target status, with or without the wc- prefix. Untyped
         *                                for the same reason as $note above: callers pass
         *                                WC_ShipStation_Integration::$shipped_status, which is
         *                                null until plugins_loaded populates it.
         * @return bool True when the order reached the new status.
         */
        public static function transition_order_status_safely(\WC_Order $order, $new_status): bool
        {
        }
        /**
         * Log an uncontained export failure without letting the logging throw.
         *
         * One format for both export surfaces' boundaries (SHIPSTN-171); the
         * message is bounded and the write goes through log_safely().
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.5
         *
         * @param \Throwable $e            The uncontained throwable.
         * @param string     $stray_output Output captured before the failure, if any.
         * @return void
         */
        public static function log_uncontained_export_failure(\Throwable $e, string $stray_output = ''): void
        {
        }
        /**
         * Discard the output buffers opened above $level and return what they held.
         *
         * Both export surfaces buffer their payload phase, because third-party
         * output emitted mid-batch commits the response before the endpoint can
         * answer: ShipStation then receives a 200 with an unparseable body instead
         * of an error it would retry (SHIPSTN-171).
         *
         * Stops at a buffer PHP cannot pop. One opened without
         * PHP_OUTPUT_HANDLER_REMOVABLE keeps its level after ob_end_clean() fails,
         * so looping on it never terminates, and the notice that call raises
         * becomes a throwable under an error-to-exception handler.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.5
         *
         * @param int $level Buffer level to drain back down to.
         * @return string The discarded output, bounded for logging.
         */
        public static function discard_buffers_safely(int $level): string
        {
        }
        /**
         * Log from inside a containment path without letting the logging throw.
         *
         * Logger::error() runs apply_filters( 'woocommerce_logger_log_message' )
         * plus every registered log handler - more foreign code - so the catch
         * blocks that must not throw route through this instead. Buffered for the
         * same reason log_isolated() is: a replaced logger can print, and this runs
         * where a response is half built.
         *
         * @since 5.3.3
         *
         * @param string $message Message to log.
         * @param string $level   'error' or 'warning'.
         * @return void
         */
        private static function log_safely(string $message, string $level = 'error'): void
        {
        }
        /**
         * A contained throwable's message, bounded for logging.
         *
         * A foreign exception can carry an arbitrarily large payload in its
         * message (a dumped request body, a DSN with credentials). 500 characters
         * keeps the entry useful without letting the log become the dump; the
         * class and file:line logged alongside stay intact.
         *
         * @since 5.3.3
         *
         * @param \Throwable $e Contained throwable.
         * @return string
         */
        private static function throwable_message(\Throwable $e): string
        {
        }
        /**
         * Bound and flatten foreign text for a single log entry.
         *
         * Control characters are collapsed because a newline ends our entry and
         * begins what reads as a separate, genuine one -- timestamp and level
         * included, and carrying whatever tail of our own sentence followed the
         * interpolation. Foreign text is not guaranteed to be UTF-8, so that pass
         * runs without /u -- with it, one stray byte makes preg_replace() return
         * null and the entry loses the evidence entirely -- and only the sequences
         * that are actually invalid are replaced, because a log handler writing to
         * a utf8mb4 column drops the whole row on them while a store's non-Latin
         * text still has to stay readable. The cap is character-based, not
         * byte-based: a byte cut can split a UTF-8 sequence mid-character.
         *
         * Every value that reaches a log line from outside this plugin goes through
         * here: throwable messages, discarded output, and WP_Error messages from
         * third-party query filters. It is called from paths with no containment
         * above them, so it never throws.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.5
         *
         * @param string $text Foreign text.
         * @return string
         */
        public static function sanitize_for_log(string $text): string
        {
        }
        /**
         * Replace the invalid sequences in foreign text, keeping the valid ones.
         *
         * A log handler writing to a utf8mb4 column drops the whole row on an
         * invalid byte, so they have to go. Replacing only what is actually
         * invalid keeps the evidence readable on a store whose plugins speak
         * Japanese, Cyrillic or Greek, where blanking every high byte would
         * reduce the entry to question marks.
         *
         * @param string $text Foreign text that failed the UTF-8 check.
         * @return string
         */
        private static function replace_invalid_utf8(string $text): string
        {
        }
        /**
         * Cut foreign text down to a byte bound, keeping the head.
         *
         * The head is what names the plugin: the drain prepends outer buffers, and
         * a throwable's message leads with its own text.
         *
         * @param string   $text  Foreign text.
         * @param int|null $bound Byte bound; defaults to the drain's.
         * @return string
         */
        private static function bound_bytes(string $text, ?int $bound = null): string
        {
        }
        /**
         * Run a log write with its output kept out of the response.
         *
         * Containment covers a logger that throws; the buffer here covers one that
         * prints. A write that runs before or after an export boundary puts that
         * output in front of or behind the payload, and ShipStation then gets a
         * 200 carrying a body no parser accepts - the SHIPSTN-171 shape, from the
         * code meant to report it. What the handler printed is dropped rather than
         * logged: reporting it means writing through the logger that just
         * misbehaved.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.5
         *
         * @param string   $context  Description of the handoff, used in the log entry.
         * @param callable $callback Log write to run.
         * @return bool True when the write completed, false when it threw.
         */
        public static function log_isolated(string $context, callable $callback): bool
        {
        }
        /**
         * Run a handoff to code outside this plugin, containing any failure.
         *
         * Used where the shipnotify flow gives control away: the Shipment Tracking
         * write, the plugin's own public actions, and its public filters (whose
         * callers keep the unfiltered value when a callback throws). Failures in
         * this plugin's own export and shipnotify logic are deliberately not routed
         * through here -- those should still surface (SHIPSTN-165).
         *
         * The export surfaces also route their log writes through it (SHIPSTN-171).
         * A log write reads as this plugin's own code but is not: WooCommerce lets
         * any plugin replace the logger through `woocommerce_logging_class`, so the
         * write lands in foreign code that can throw. On the XML summary log the
         * page has already been echoed by then, so a broken handler must not
         * disturb a response that has gone out. Order_Util's own contained logging
         * uses log_safely() instead, which is private to this class.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.3
         *
         * @param string   $context  Description of the handoff, used in the log entry.
         * @param callable $callback Handoff to run.
         * @return bool True when the callback completed, false when it threw.
         */
        public static function dispatch_safely(string $context, callable $callback): bool
        {
        }
        /**
         * Drop an order's pending meta after a contained meta write failed.
         *
         * A throwable from the meta hooks leaves the change pending on the order
         * object: WC_Data::save_meta_data() never reaches the meta's
         * apply_changes(). The next save of that order then retries the same write
         * and throws again -- and on the posts-storage data store that retry is the
         * first statement of update(), ahead of the post row, so the shipped-status
         * transition is lost along with it. HPOS writes the order row first and
         * hides the problem.
         *
         * Re-reading discards the pending changes. The meta whose hooks threw was
         * already committed before they ran; anything later in the same batch is
         * dropped, which the retry would have thrown on again anyway.
         *
         * @internal Not a public API: subject to change without a deprecation window.
         *
         * @since 5.3.3
         *
         * @param \WC_Order $order Order whose pending meta is dropped.
         * @return void
         */
        public static function discard_pending_meta_safely(\WC_Order $order): void
        {
        }
    }
    /**
     * Class REST_API_Loader
     *
     * This class is responsible for loading the REST API routes for the ShipStation integration.
     */
    class REST_API_Loader
    {
        /**
         * Initialize the REST API routes.
         */
        public function init()
        {
        }
        /**
         * Register the REST API routes.
         *
         * @since 5.0.9
         */
        public function register_routes()
        {
        }
        /**
         * Enable WC consumer key/secret auth on our namespace when using plain permalinks.
         *
         * WC's default check only matches request URIs containing `/wp-json/`, so it misses
         * requests using the `?rest_route=/wc-shipstation/...` fallback. This filter extends
         * the check to cover our namespace, allowing WC consumer key/secret auth to work
         * regardless of permalink structure.
         *
         * @since 5.0.9
         *
         * @param bool $is_request_to_rest_api Whether the current request targets the WC REST API.
         * @return bool
         */
        public function allow_plain_permalink_auth($is_request_to_rest_api)
        {
        }
        /**
         * Registers the ShipStation namespaces for the REST API.
         *
         * @since 5.0.9
         *
         * @param array $controllers List of current REST API controllers.
         *
         * @return array Updated list of REST API controllers with added ShipStation namespaces.
         */
        public function register_shipstation_namespaces(array $controllers): array
        {
        }
    }
}
namespace {
    // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Legacy public class name retained for backward compatibility.
    /**
     * WC_Shipstation_API Class
     */
    class WC_Shipstation_API extends \WC_Shipstation_API_Request
    {
        // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
        /**
         * Stores whether or not shipstation has been authenticated.
         *
         * @var boolean
         */
        private static $authenticated = \false;
        /**
         * Being used to store $_GET variable from ShipStation API request.
         *
         * @var array
         */
        protected $request;
        /**
         * Constructor
         */
        public function __construct()
        {
        }
        /**
         * Has API been authenticated?
         *
         * @return bool
         */
        public static function authenticated()
        {
        }
        /**
         * Handle the request
         */
        public function request()
        {
        }
    }
    // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Legacy public class name retained for backward compatibility.
    /**
     * WC_ShipStation_Integration Class
     */
    class WC_ShipStation_Integration extends \WC_Integration
    {
        // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
        /**
         * Authorization key for ShipStation API.
         *
         * @var string
         */
        public static $auth_key = \null;
        /**
         * Export statuses.
         *
         * @var array
         */
        public static $export_statuses = array();
        /**
         * Flag for logging feature.
         * `true` means log feature is on.
         *
         * @var boolean
         */
        public static $logging_enabled = \true;
        /**
         * Shipment status.
         *
         * @var string
         */
        public static $shipped_status = \null;
        /**
         * Gift enable flag.
         *
         * @var boolean
         */
        public static $gift_enabled = \false;
        /**
         * Status mapping.
         *
         * @var array
         */
        public static $status_mapping = array();
        /**
         * Status mapping mode: 'api' (ShipStation-driven) or 'plugin' (merchant-managed).
         *
         * @since 5.0.8
         * @var string
         */
        public static $status_mode = 'api';
        /**
         * ShipStation status for awaiting payment.
         *
         * @var string
         */
        public const AWAITING_PAYMENT_STATUS = 'AwaitingPayment';
        /**
         * ShipStation status for awaiting shipment.
         *
         * @var string
         */
        public const AWAITING_SHIPMENT_STATUS = 'AwaitingShipment';
        /**
         * ShipStation status for on-hold.
         *
         * @var string
         */
        public const ON_HOLD_STATUS = 'OnHold';
        /**
         * Transient prefix that throttles the skipped settings sync warning, per key and setting.
         *
         * @since 5.4.1
         */
        public const SETTINGS_SYNC_SKIPPED_TRANSIENT = 'wc_shipstation_settings_sync_skipped';
        /**
         * ShipStation status for completed.
         *
         * @var string
         */
        public const COMPLETED_STATUS = 'Completed';
        /**
         * ShipStation status for Cancelled.
         *
         * @var string
         */
        public const CANCELLED_STATUS = 'Cancelled';
        /**
         * ShipStation status for Payment Cancelled.
         *
         * @var string
         */
        public const PAYMENT_CANCELLED_STATUS = 'PaymentCancelled';
        /**
         * ShipStation status for Payment Failed.
         *
         * @var string
         */
        public const PAYMENT_FAILED_STATUS = 'PaymentFailed';
        /**
         * ShipStation status for Paid.
         *
         * @var string
         */
        public const PAID_STATUS = 'Paid';
        /**
         * Status mapping mode: ShipStation owns the mappings and overwrites plugin-side values on every poll.
         *
         * @since 5.0.8
         * @var string
         */
        public const STATUS_MODE_API = 'api';
        /**
         * Status mapping mode: plugin-side mappings are authoritative and ShipStation polls do not overwrite them.
         *
         * @since 5.0.8
         * @var string
         */
        public const STATUS_MODE_PLUGIN = 'plugin';
        /**
         * Order meta keys.
         *
         * @var array
         */
        public static array $order_meta_keys = array('is_gift' => 'shipstation_is_gift', 'gift_message' => 'shipstation_gift_message');
        /**
         * WooCommerce status prefix.
         *
         * @var string
         */
        public static $wc_status_prefix = 'wc-';
        /**
         * WooCommerce core order statuses (prefixed with `wc-`).
         *
         * Used by maybe_save_status_mapping() to distinguish merchant-added custom
         * statuses (which ShipStation's account-side mapping UI does not know about)
         * from WC core statuses (which it does). Custom statuses are preserved across
         * API-mode overwrites so a merchant's custom mapping is not silently dropped
         * on the next ShipStation poll.
         *
         * Built at call time rather than declared as a class constant because the
         * values come from Enum_Helper, which resolves the WooCommerce enum with a
         * slug fallback and cannot be evaluated in a constant expression.
         *
         * @return string[]
         */
        private static function wc_core_order_statuses(): array
        {
        }
        /**
         * Stores logger class.
         *
         * @var WC_Logger
         */
        private static $log = \null;
        /**
         * Auth controller instance, created in init_auth_display() and reused by the
         * inline connection/credentials section renderer (SHIPSTN-142). Null on
         * front-end / non-admin contexts where the section never renders.
         *
         * @var \WooCommerce\Shipping\ShipStation\Auth_Controller|null
         */
        private $auth_controller = \null;
        /**
         * Per-request memo of the connection-log rows (SHIPSTN-142) so the settings
         * tab reads {@see Connection_Log::all()} once, shared by both the
         * connection-changed warning and the connections list.
         *
         * @var array[]|null
         */
        private $connection_rows = \null;
        /**
         * Constructor
         */
        public function __construct()
        {
        }
        /**
         * Refresh status mapping after being updated.
         */
        public function refresh_status_mapping()
        {
        }
        /**
         * Update the status_mode option and keep the static cache in sync.
         *
         * @since 5.0.8
         *
         * @param string $value New status mode value. Must be one of self::STATUS_MODE_API or self::STATUS_MODE_PLUGIN.
         */
        public function update_status_mode($value)
        {
        }
        /**
         * Build the description string for the export_statuses settings field.
         *
         * Renders two spans that the settings-page JS keeps in sync as the merchant
         * toggles checkboxes:
         *
         *   #shipstation-excluded-statuses — informational list of statuses that
         *                                    will NOT be exported (always shown).
         *   #shipstation-unmapped-warning  — error notice listing statuses that ARE
         *                                    selected for export but are missing
         *                                    from every ShipStation→WC mapping slot.
         *                                    Hidden when the list is empty.
         *
         * @return string HTML description (safe to pass to WC_Settings_API field — rendered via wp_kses_post).
         */
        private function get_export_statuses_description(): string
        {
        }
        /**
         * Return display names of export_statuses entries missing from every mapping slot.
         *
         * Returns an empty array when:
         *  - api_mode is XML (the mapping UI is hidden in legacy mode), or
         *  - status_mode is 'api' (ShipStation owns the mappings — the merchant can't
         *    resolve the mismatch from this screen, so surfacing it would be noise), or
         *  - every selected export status appears in at least one mapping slot.
         *
         * Reads option values directly so it works both at field-render time (GET) and
         * post-save time (after process_admin_options() has persisted new values).
         *
         * @return string[] Display-name labels (e.g. "Custom A"), or slugs as fallback.
         */
        private function get_unmapped_export_statuses(): array
        {
        }
        /**
         * Check that every status in export_statuses is covered by at least one mapping slot.
         *
         * Only runs in REST mode. Calls WC_Admin_Settings::add_error() when unmapped
         * statuses are found so WooCommerce shows a red error box on the settings page.
         * Because WC_Admin_Settings::show_messages() uses an `elseif` between errors and
         * messages, adding an error here also suppresses the default "Your settings have
         * been saved." success notice — no extra work needed.
         *
         * @return void
         */
        private function validate_export_statuses_mapping(): void
        {
        }
        /**
         * Get REST API setting fields.
         * These fields will be available only if the REST API is being used instead of XML API.
         *
         * @return array
         */
        public function get_rest_api_setting_fields()
        {
        }
        /**
         * Update options for ShipStation settings.
         *
         * `WC_Integration::process_admin_options()` cannot be hooked directly because it
         * returns a value and PHPStan rejects that for action callbacks.
         *
         * When Status Mapping Mode is "API" (`status_mode === 'api'`), the five status
         * mapping <select> elements are HTML-disabled in the browser and therefore do
         * not arrive in `$_POST`. WC's validate_*_field() helpers turn an absent key
         * into `''`, so without intervention `process_admin_options()` would clear the
         * stored mappings on every save. Pre-fill the missing keys from `get_option()`
         * so the values round-trip unchanged, matching the merchant's expectation that
         * saving while ShipStation owns the mappings is a no-op for those fields.
         *
         * The WPCOM-transport checkbox gets the same pre-fill when a constant or
         * filter override renders it disabled, and the form fields are rebuilt after
         * the save so the conditional WordPress.com connection section reflects the
         * new opt-in value on the same request (SHIPSTN-141).
         *
         * The Checkout Rates checkbox gets the same pre-fill while it is disabled
         * because ShipStation has not provisioned a rates URL, so a merchant's
         * stored opt-in survives a de-provision/re-provision cycle (SHIPSTN-143).
         */
        public function update_shipstation_options()
        {
        }
        /**
         * Initialize the authentication display functionality.
         */
        private function init_auth_display()
        {
        }
        /**
         * Bootstrap the global broken-connection banner — the site-wide RED notice
         * that fires on WooCommerce settings screens (other than the ShipStation tab)
         * when a previously-working connection has gone silent (SHIPSTN-142). Guarded
         * so a partial load never fatals.
         *
         * @return void
         */
        private function init_global_connection_banner()
        {
        }
        /**
         * Update the status mode and the status mapping fields if the plugin is a fresh installed.
         *
         * @param array $request_params Request parameters.
         */
        public function maybe_update_status_mode($request_params)
        {
        }
        /**
         * Check if the plugin has been used to export the orders.
         *
         * @return bool
         */
        public function check_shipstation_has_exported_orders()
        {
        }
        /**
         * Update API Mode.
         *
         * @since 5.4.1 Added the $key_can_write parameter.
         *
         * @param array $request_params Request parameters.
         * @param bool  $key_can_write  Whether the request may change settings.
         */
        public function maybe_update_api_mode($request_params, $key_can_write = \true)
        {
        }
        /**
         * Save status mapping.
         *
         * @since 5.4.1 Added the $key_can_write parameter.
         *
         * @param array $request_params Request parameter.
         * @param bool  $key_can_write  Whether the request may change settings.
         */
        public function maybe_save_status_mapping($request_params, $key_can_write = \true)
        {
        }
        /**
         * Warn that a settings change sent by ShipStation was not saved because the
         * request may not change settings.
         *
         * Logged as a warning, so the merchant sees it with debug logging off, at
         * most once an hour per API key and setting. The throttle is armed only
         * after the log write lands, and every call is contained like the export
         * warnings, so a failing log handler or transient store cannot break the poll.
         *
         * @since 5.4.1
         *
         * @param string $setting What was not saved, for the log line.
         * @return void
         */
        private static function warn_settings_sync_skipped(string $setting)
        {
        }
        /**
         * Handle a custom variable query var to get orders with the 'order_number' meta for HPOS.
         *
         * @param array $query_vars - Query vars from WC_Order_Query.
         *
         * @return array modified $query_vars
         */
        public function add_custom_query_vars_for_hpos($query_vars)
        {
        }
        /**
         * Handle a custom variable query var to get orders with the 'order_number' meta for order post type.
         *
         * @param array $query      Main query of WC_Order_Query.
         * @param array $query_vars Query vars from WC_Order_Query.
         *
         * @return array modified $query.
         */
        public function add_custom_query_vars_for_cpt($query, $query_vars)
        {
        }
        /**
         * Add more information into diagnostic API results.
         *
         * @param array $site_info Site informations.
         *
         * @return array
         */
        public function add_more_diagnostics_details($site_info)
        {
        }
        /**
         * Enqueue admin scripts/styles
         */
        public function enqueue_scripts()
        {
        }
        /**
         * Enqueue scripts and styles for the ShipStation integration settings page.
         *
         * @since 5.0.8
         *
         * @param string $hook_suffix Current admin page hook suffix.
         */
        public function enqueue_admin_settings_scripts($hook_suffix)
        {
        }
        /**
         * Generate a key.
         *
         * @return string
         */
        public function generate_key()
        {
        }
        /**
         * Init integration form fields
         */
        public function init_form_fields()
        {
        }
        /**
         * Render no standalone row for the WordPress.com transport field (SHIPSTN-142,
         * reqs 6 & 7). The save-bearing `wpcom_transport_enabled` field stays registered
         * in data-settings so its checkbox POSTs under
         * `woocommerce_shipstation_wpcom_transport_enabled` and
         * {@see validate_wpcom_transport_field()} runs — but the checkbox itself is now
         * hand-rendered inside the unified "ShipStation Connection" section's
         * always-visible transport strip by {@see generate_shipstation_credentials_html()},
         * so this WC-dispatched renderer emits nothing to avoid a duplicate row.
         *
         * @since 5.2.0
         *
         * @param string $key  Field key.
         * @param array  $data Field data.
         *
         * @return string Empty string (the field is rendered inside the unified section).
         */
        public function generate_wpcom_transport_html($key, $data)
        {
        }
        /**
         * Render the always-visible WordPress.com transport strip for the unified
         * "ShipStation Connection" section (SHIPSTN-142, reqs 6 & 7): the relocated
         * "Enable WordPress.com Transport" checkbox followed by the connect / connected +
         * guarded-disconnect controls.
         *
         * The checkbox is hand-rendered with the exact WC field name and id so it POSTs
         * to the registered `wpcom_transport_enabled` field and so the page JS can focus
         * it (`#woocommerce_shipstation_wpcom_transport_enabled`). When a constant or
         * filter override forces the transport on
         * ({@see Features::is_wpcom_transport_forced_by_override()}), the checkbox renders
         * disabled + checked with the override note — matching the prior data-settings
         * behaviour; the disabled-checked POST is round-tripped in
         * {@see update_shipstation_options()} so the stored opt-in is preserved.
         *
         * @since 5.2.0
         *
         * @param bool $transport_enabled Whether the saved/effective transport toggle is on.
         *
         * @return string Transport strip HTML.
         */
        private function build_wpcom_transport_strip_html(bool $transport_enabled): string
        {
        }
        /**
         * The help text shown beneath the relocated transport checkbox: the standard
         * "what this does" copy, prefixed with the locked-by-override note when a
         * constant or filter is forcing the transport on (SHIPSTN-142, reqs 6 & 7).
         *
         * Mirrors the description previously assembled in data-settings.php so the
         * relocated checkbox keeps the same guidance and the same forced-override note.
         *
         * @since 5.2.0
         *
         * @param bool $forced Whether a constant/filter override is forcing the transport on.
         *
         * @return string Escaped description HTML.
         */
        private function wpcom_transport_description_html(bool $forced): string
        {
        }
        /**
         * Save the WordPress.com transport toggle exactly like a checkbox; the custom
         * field type only changes rendering, not persistence.
         *
         * @since 5.2.0
         *
         * @param string $key   Field key.
         * @param mixed  $value Posted value.
         *
         * @return string 'yes' or 'no'.
         */
        public function validate_wpcom_transport_field($key, $value)
        {
        }
        /**
         * Whether the site currently has a live Jetpack/WordPress.com connection,
         * resolved null-safely for the connection-status logic (SHIPSTN-142).
         *
         * Threaded into {@see Connection_Log::connection_status()} and
         * {@see Connection_Log::health_from_rows()} so a proxy (wpcom) route reads as
         * "Disconnected" the moment Jetpack drops, instead of staying "Active" until
         * the recency window lapses. When the WordPress.com package is unavailable the
         * facade is null — there is no live link, so this is `false` (a proxy row is
         * genuinely disconnected), never a misleading `true`.
         *
         * {@see WPCOM_Connection::is_connected()} is synchronous and render-time safe.
         *
         * @since 5.2.0
         *
         * @return bool
         */
        private function is_wpcom_connected(): bool
        {
        }
        /**
         * Connection-log rows for the current settings render, fetched once.
         *
         * {@see generate_shipstation_credentials_html()} reads these rows twice on the
         * same render — once for the section verdict's health computation and once for
         * the Connections fold's list — so memoising avoids a second
         * {@see Connection_Log::all()} (and its key-row fan-out) on the same request.
         *
         * @since 5.2.0
         *
         * @return array[] Rows as returned by {@see Connection_Log::all()}.
         */
        private function get_connection_rows(): array
        {
        }
        /**
         * Render the unified "ShipStation Connection" section row (SHIPSTN-142, reqs 6
         * & 7). One settings row whose body, top to bottom, is:
         *   - an always-visible header: a section status pill (the overall sync verdict
         *     — Connected / Action needed / Not connected yet) (D10);
         *   - a conditional inline banner driven by the same verdict (D11/D13);
         *   - the always-visible WordPress.com transport strip: the "Enable WordPress.com
         *     Transport" checkbox + connect/connected/disconnect/repair controls (D9);
         *   - three collapsible <details> subsections, collapsed by default unless the
         *     verdict auto-opens Credentials (D12):
         *       - Credentials: the values ShipStation needs (Consumer Key, Consumer
         *         Secret, Authentication Key, Store URL) with inline Generate. In direct
         *         mode the Store URL is the site URL.
         *       - Connections: where ShipStation has authenticated from.
         *       - API Keys: the plugin-generated REST key pairs, with per-row delete.
         *
         * @since 5.2.0
         *
         * @param string $key  Field key.
         * @param array  $data Field data (title).
         *
         * @return string Row HTML.
         */
        public function generate_shipstation_credentials_html($key, $data)
        {
        }
        /**
         * The nonced WordPress.com connect URL the inline banner's "Reconnect
         * WordPress.com" action links to (SHIPSTN-142, reqs 6 & 7). Reuses the exact
         * same admin-post action + nonce the wpcom-controls.php Connect button builds,
         * so the relay/handler path is identical — no second nonce is introduced.
         *
         * @since 5.2.0
         *
         * @return string Nonced admin-post URL.
         */
        private static function wpcom_connect_url(): string
        {
        }
        /**
         * Build the section-level status pill for the unified "ShipStation Connection"
         * section (SHIPSTN-142, D10): the OVERALL ShipStation sync verdict, distinct
         * from {@see wpcom_status_pill()} (which reflects only the Jetpack link state)
         * and carrying no WordPress.com logo. Colour-coded by the verdict pill state.
         *
         * @internal Template render helper; not part of the public plugin API.
         *
         * @since 5.2.0
         *
         * @param string $pill One of 'connected', 'action', 'pending' (from {@see Connection_Log::section_verdict()}).
         *
         * @return string Pill HTML.
         */
        public static function section_status_pill(string $pill): string
        {
        }
        /**
         * The inline banner copy for a verdict's symbolic banner state (SHIPSTN-142,
         * D13). Maps the symbolic `banner` token (never_synced|inactive|mismatch|
         * disconnected|rejected) onto the merchant-facing body string and the action
         * button label. The input is the symbolic verdict state — not a health reason —
         * because {@see Connection_Log::section_verdict()} already resolved credential
         * dominance and the never-synced/setup split.
         *
         * @since 5.2.0
         *
         * @param string $banner_state One of 'never_synced', 'inactive', 'mismatch', 'disconnected', 'rejected'.
         *
         * @return array{body: string, action_label: string} The banner body, and the action button label ('' when no button).
         */
        private static function connection_banner_copy(string $banner_state): array
        {
        }
        /**
         * The credentials section carries no value; keep saves from persisting a
         * junk setting for it.
         *
         * @since 5.2.0
         *
         * @param string $key   Field key.
         * @param mixed  $value Posted value (always absent).
         *
         * @return string Empty string.
         */
        public function validate_shipstation_credentials_field($key, $value)
        {
        }
        /**
         * Build the WordPress.com connection controls shown atop the inline section:
         * the connect button, the connected state with the guarded disconnect intent
         * flow (pending → confirm when a direct fallback is detected; blocked +
         * "Dangerously disconnect" otherwise). In the admin these always render (the
         * connection is initialized regardless of the transport toggle), and the CSS
         * hides the block until the checkbox is ticked; '' only when the WordPress.com
         * package is unavailable outside the admin. Mirrors the guarded disconnect
         * flow in WPCOM_Connection (SHIPSTN-142).
         *
         * @since 5.2.0
         *
         * @return string Controls HTML.
         */
        private function build_wpcom_controls_html(): string
        {
        }
        /**
         * Build a WordPress.com connection-status pill: the WordPress.com icon, an
         * optional check mark, and a label, colour-coded by state via a modifier
         * class (connected = green, pending = amber, disconnected = gray).
         *
         * Static so the WordPress.com controls template can render pills without an
         * instance handle.
         *
         * @internal Template render helper; not part of the public plugin API.
         *
         * @since 5.2.0
         *
         * @param string $modifier State modifier: 'connected', 'pending', or 'disconnected'.
         * @param string $label    Pill label text.
         * @param string $dashicon Optional dashicon class to prepend (e.g. 'dashicons-yes-alt' for connected, 'dashicons-ellipsis' for pending).
         *
         * @return string Pill HTML.
         */
        public static function wpcom_status_pill($modifier, $label, $dashicon = '')
        {
        }
        /**
         * Translated labels for every status-pill state, shared by the API key list and
         * the observed-connection list so the two never drift. The key list uses
         * active/inactive/new/unused; the connection list active/inactive/rejected/
         * disconnected/mismatch/deleted — the union lives here.
         *
         * Static so the observed-connections template can render pills without an
         * instance handle.
         *
         * @return array<string,string> State modifier => translated label.
         */
        public static function pill_labels(): array
        {
        }
        /**
         * Render an inline status pill. Both the API key list and the observed-
         * connection list share this `shipstation-key-pill` markup so a markup or
         * state change lands in one place.
         *
         * @param string $modifier Pill state modifier (see {@see pill_labels()}).
         * @param string $label    Already-translated pill label.
         *
         * @return string Span HTML (internally escaped).
         */
        public static function key_pill(string $modifier, string $label): string
        {
        }
        /**
         * Gather the plugin-generated API key rows for the "API Keys" subsection,
         * sorted for display (SHIPSTN-142).
         *
         * Key generation is non-destructive everywhere — any older pair may be the
         * one currently configured in ShipStation — so this list is where the
         * merchant retires pairs they no longer use. Rows are fetched at render
         * time so the table reflects keys minted earlier in the same request.
         *
         * @since 5.2.0
         *
         * @return array{0: array, 1: int} The sorted rows and the newest key id.
         */
        private static function get_sorted_plugin_key_rows(): array
        {
        }
        /**
         * Render the "API Keys" subsection table to a string.
         *
         * Shared by the settings-tab render and the generate-keys AJAX response so the
         * just-minted key appears in the list without a page reload, using the exact
         * same server-authored markup (no client-side row building to drift).
         *
         * @since 5.2.0
         *
         * @return string Rendered api-key-list.php output.
         */
        public static function render_api_key_list_html(): string
        {
        }
        /**
         * The Unix timestamp at which a never-used key will be auto-removed by the
         * orphan prune, or 0 when it carries no countdown.
         *
         * No countdown when the key cannot actually be pruned: the newest plugin row
         * is always protected, and a row with no recorded mint time has an unknowable
         * age. The deadline is surfaced as a machine instant; relative-time.js renders
         * the live "auto-deletes in …" countdown in the viewer's locale.
         *
         * Static so the API key list template can compute the deadline without an
         * instance handle.
         *
         * @internal Template render helper; not part of the public plugin API.
         *
         * @since 5.2.0
         *
         * @param int  $key_id    Key row id.
         * @param bool $is_newest Whether this is the prune-protected newest row.
         *
         * @return int Deadline Unix timestamp, or 0 when no countdown applies.
         */
        public static function prune_deadline_ts(int $key_id, bool $is_newest): int
        {
        }
        /**
         * Prevents WooCommerce Subscriptions from copying across certain meta keys to renewal orders.
         *
         * @param string $order_meta_query Order meta query.
         * @param int    $original_order_id Original order ID.
         * @param int    $renewal_order_id Order ID after being renewed.
         * @param string $new_order_role New order role.
         *
         * @return array
         */
        public function subscriptions_renewal_order_meta_query($order_meta_query, $original_order_id, $renewal_order_id, $new_order_role)
        {
        }
        /**
         * Hides any admin notices.
         *
         * @since 4.1.37
         * @return void
         */
        public function hide_notices()
        {
        }
        /**
         * Settings prompt
         */
        public function settings_notice()
        {
        }
    }
    // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Legacy public class name retained for backward compatibility.
    /**
     * A class to maintain privacy.
     *
     * @package WC_ShipStation
     */
    class WC_ShipStation_Privacy extends \WC_Abstract_Privacy
    {
        // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
        /**
         * Constructor
         */
        public function __construct()
        {
        }
        /**
         * Returns a list of orders.
         *
         * @param string $email_address Email address.
         * @param int    $page Current page number in pagination.
         *
         * @return WC_Order[]
         */
        protected function get_orders($email_address, $page)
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
         * Handle eraser of data tied to Orders
         *
         * @param WC_Order $order Order object.
         *
         * @return array
         */
        protected function maybe_handle_order($order)
        {
        }
    }
}
namespace WooCommerce\Shipping\ShipStation {
    /**
     * Thin facade over Jetpack's Connection Manager.
     */
    class WPCOM_Connection
    {
        /**
         * Jetpack connection slug used to identify this plugin in the Connection Manager.
         */
        const SLUG = 'woocommerce-shipstation';
        /**
         * Human-readable plugin name registered with the Jetpack connection.
         */
        const NAME = 'ShipStation for WooCommerce';
        /**
         * Pending flow: merchant clicked "Connect to WordPress.com".
         */
        const ACTION_CONNECT = 'connect';
        /**
         * Pending flow: merchant clicked "Disconnect from WordPress.com".
         */
        const ACTION_DISCONNECT = 'disconnect';
        /**
         * Outcome flow: a disconnect was intentionally refused because other plugins
         * still use the WordPress.com connection. A connection-respecting disconnect
         * is a no-op in that case (see {@see disconnect()}), so this drives an
         * informational notice — not the "could not disconnect" error — and steers
         * the merchant to the transport toggle, the real lever for ShipStation.
         */
        const ACTION_DISCONNECT_SHARED = 'disconnect_shared';
        /**
         * Outcome flow: connect fresh was refused because another plugin still uses
         * the WordPress.com connection. Resetting it would break that plugin, so the
         * plain link only explains why; an administrator can use the separate reset
         * action instead.
         */
        const ACTION_CONNECT_FRESH_SHARED = 'connect_fresh_shared';
        /**
         * Outcome flow: connect fresh or the forced reset tore the connection down,
         * but registering the site again or building the authorize link failed. The
         * site is left disconnected, so the notice gives the reason and says how to
         * finish. The reason and, for the forced reset, the other plugin names are
         * kept in {@see ACTION_DETAIL_TRANSIENT}.
         */
        const ACTION_CONNECT_FRESH_FAILED = 'connect_fresh_failed';
        /**
         * Jetpack connection-consumer slugs that do NOT count as "another plugin"
         * when deciding whether a disconnect is safe.
         *
         * WooCommerce core registers slug 'woocommerce' on every store
         * (class-woocommerce.php init_jetpack_connection_config(), unconditional), so
         * counting it would make ShipStation never the sole consumer and suppress the
         * disconnect control everywhere. It also re-registers harmlessly on the next
         * load, so excluding it is safe. ShipStation's own slug is excluded for the
         * same self-evident reason.
         *
         * @var string[]
         */
        const BASELINE_CONNECTION_SLUGS = array('woocommerce');
        /**
         * Site option recording a pending disconnect *intent*. Disconnect is a
         * two-step, guarded flow (SHIPSTN-142): clicking "Disconnect from
         * WordPress.com" records this intent rather than tearing down the connection,
         * because the proxy may be ShipStation's only working route. The real Jetpack
         * disconnect runs only once a direct ShipStation connection is detected (the
         * fallback signal) and the merchant confirms — or via the explicit
         * "Dangerously disconnect" override. Presence of the option = a disconnect is
         * pending; the value is the epoch the intent was recorded.
         *
         * @var string
         */
        const DISCONNECT_INTENT_OPTION = 'woocommerce_shipstation_disconnect_intent';
        /**
         * Site option recording the site URL that was registered with WordPress.com
         * when the connection was established (SHIPSTN-142, slice 4 — stale-URL / IDC
         * detection). It mirrors the `siteurl` that {@see Jetpack_Connection_Manager}
         * `register()` sent to WordPress.com, which is the address WordPress.com
         * forwards proxied ShipStation traffic to. If the site later moves (domain
         * migration), `home_url()` changes but WordPress.com keeps delivering to this
         * recorded URL — a Jetpack "identity crisis" that makes the proxy dead while
         * `is_connected()` (local tokens only) still reports connected. Comparing this
         * value's host to the current `home_url()` host is our detection signal.
         * Stamped on connect/reconnect, cleared on disconnect.
         *
         * @var string
         */
        const CONNECTED_URL_OPTION = 'woocommerce_shipstation_connected_url';
        /**
         * URL status (connection_url_status()): the site is not registered with
         * WordPress.com, so the URL check does not apply.
         */
        const URL_STATUS_NOT_CONNECTED = 'not_connected';
        /**
         * URL status (connection_url_status()): the site is registered and the
         * recorded URL host matches the current site host. For a connected site the
         * proxy route is sound; a site without a connected owner can finish connecting.
         */
        const URL_STATUS_OK = 'ok';
        /**
         * URL status (connection_url_status()): the site is registered but the
         * recorded URL host differs from the current site host, a stale registration
         * (identity crisis) that needs a repair (reconnect). For a connected site the
         * proxy is delivering to the old address; for a site without a connected owner
         * WordPress.com refuses to authorize the old registration.
         */
        const URL_STATUS_MISMATCH = 'mismatch';
        /**
         * URL status (connection_url_status()): the site is registered but no URL was
         * ever recorded (a connection established before slice 4 shipped, or a
         * registration made by another plugin). Treated as OK. For a connected site
         * the next settings render backfills the stamp so future moves are detected;
         * a site without a connected owner gets no stamp until it connects.
         */
        const URL_STATUS_UNKNOWN = 'unknown';
        /**
         * Per-user transient carrying the pending action that kicked off the current flow.
         * Cleared when the resulting notice is rendered or the TTL elapses.
         */
        const ACTION_TRANSIENT = 'shipstation_wpcom_action';
        /**
         * TTL for the pending-action transient. Short enough to bound the "stale notice
         * on next admin visit" window, long enough to cover the WPCOM authorize round-trip.
         */
        const ACTION_TRANSIENT_TTL = 90;
        /**
         * Per-user transient carrying the details a pending action's notice needs
         * (for {@see ACTION_CONNECT_FRESH_FAILED}: the reason and the other plugin
         * names). Set and cleared together with {@see ACTION_TRANSIENT}.
         */
        const ACTION_DETAIL_TRANSIENT = 'shipstation_wpcom_action_detail';
        /**
         * Cached Jetpack Connection Manager instance.
         *
         * @var \Automattic\Jetpack\Connection\Manager|null
         */
        private ?\Automattic\Jetpack\Connection\Manager $manager = null;
        /**
         * Guards bootstrap() against double-registration of hooks.
         *
         * @var bool
         */
        private bool $bootstrapped = false;
        /**
         * Register the connection package with Jetpack and wire admin hooks.
         * Idempotent: guarded by $bootstrapped so repeat calls don't double-register hooks.
         */
        public function bootstrap(): void
        {
        }
        /**
         * Bounce the merchant from `?page=jetpack` (the Calypso post-authorize
         * landing) back to the ShipStation settings tab when our connect/disconnect
         * action transient is set.
         *
         * Hooked on `wp_admin_page_not_found` (WordPress 7.2+) and
         * `admin_page_access_denied` so we run immediately before WP would otherwise
         * wp_die. Without the Jetpack plugin the `jetpack` page is not registered:
         * WordPress 7.2+ answers it with a 404 and fires only the first action, while
         * older versions answer with "Sorry, you are not allowed to access this page."
         * and fire only the second.
         *
         * Tightened compared to maybe_redirect_to_settings(): only intercepts the
         * specific `?page=jetpack` URL — any other missing or denied admin page that
         * fires these hooks during our 90s transient window is left to its normal
         * wp_die so we don't yank merchants away from unrelated errors.
         * (Network admin context is skipped inside maybe_redirect_to_settings(),
         * so these hooks and the admin_init hook share that protection.)
         */
        public function maybe_redirect_post_authorize_landing(): void
        {
        }
        /**
         * Append the Jetpack/WPCOM hosts to allowed_redirect_hosts so wp_safe_redirect()
         * accepts our outbound jump from handle_connect_action() to jetpack.wordpress.com.
         *
         * Mirrors the host list Jetpack itself adds inside Webhooks\Authorize_Redirect::handle().
         *
         * @param array $hosts Existing allowed redirect hosts.
         * @return array Hosts with Jetpack/WPCOM/Calypso entries appended.
         */
        public function allow_wpcom_redirect_hosts($hosts): array
        {
        }
        /**
         * Whether the site has a Jetpack connection to WPCOM.
         *
         * Requires both site-level (`is_connected`) and a connected owner
         * (`has_connected_owner`) — matches WooCommerce Shipping's definition in
         * classes/class-wc-connect-jetpack.php so we don't treat a half-completed
         * registration (site token written, no user-token yet) as connected.
         *
         * @return bool True when Jetpack reports both a site connection and an owner.
         */
        public function is_connected(): bool
        {
        }
        /**
         * Return the site's WPCOM blog id, or null if the site isn't registered.
         *
         * @return int|null WPCOM blog id when known, otherwise null.
         */
        public function get_blog_id(): ?int
        {
        }
        /**
         * Build the WordPress.com proxy URL ShipStation should use as the Store URL.
         *
         * @since 5.2.0
         *
         * @return string|null Proxy URL, or null when the site has no WPCOM blog id.
         */
        public function get_proxy_url(): ?string
        {
        }
        /**
         * Build the Jetpack site-level authorize URL.
         *
         * Uses the default `auth_type=calypso` flow for the smoothest WPCOM-side UI
         * and appends a `from=woocommerce-shipstation` query arg so WordPress.com
         * recognizes the originating plugin and renders the standalone-plugin
         * authorize UI rather than landing the merchant on the generic Jetpack admin
         * page. Same pattern WooCommerce Shipping uses in
         * classes/class-wc-connect-jetpack.php.
         *
         * @param string $return_url Where to redirect the merchant after the flow completes. Defaults to the ShipStation settings tab.
         * @return string|null Null if the Connection package is unavailable.
         */
        public function get_authorize_url(string $return_url = ''): ?string
        {
        }
        /**
         * Disconnect the site from WordPress.com.
         *
         * Uses the full Manager::disconnect_site() ($ignore_connected_plugins = true).
         * The respectful variant ($ignore_connected_plugins = false) is unusable here:
         * WooCommerce core always registers slug 'woocommerce', so Jetpack's own
         * is_only() guard would refuse the disconnect on every store. We gate the
         * tear-down at the application level instead — callers only reach here once
         * {@see has_other_connection_consumers()} is false, so the only other
         * registered consumer is WooCommerce core, which re-registers harmlessly on
         * the next load. With that gate satisfied, a still-connected result is a
         * genuine failure.
         *
         * @return bool True if the site ended up disconnected.
         */
        public function disconnect(): bool
        {
        }
        /**
         * Whether a genuine third-party plugin — beyond WooCommerce core and
         * ShipStation itself — currently holds the WordPress.com connection (e.g.
         * Jetpack, Jetpack Backup, WooCommerce Shipping & Tax). When true, a full
         * disconnect would tear the connection down for that plugin too, so the UI
         * steers the merchant to the transport toggle instead of disconnecting.
         *
         * WooCommerce core is excluded ({@see BASELINE_CONNECTION_SLUGS}) because it
         * registers the connection unconditionally on every store; counting it would
         * suppress the disconnect control everywhere. An unknown registry reads as
         * false; see {@see get_other_connection_consumers()}.
         *
         * @return bool
         */
        public function has_other_connection_consumers(): bool
        {
        }
        /**
         * Slugs of the plugins that hold the WordPress.com connection besides
         * WooCommerce core and ShipStation.
         *
         * Reads Plugin_Storage, which is configured on plugins_loaded; callers run
         * on admin_post or the settings render, both later. When the registry is
         * unknown (connection package missing, or get_all() returns a WP_Error
         * because it is not configured yet) this returns an empty list, so the
         * disconnect control stays available rather than being silently blocked.
         * A WP_Error is logged. Connect fresh does not rely on the empty list: it
         * also checks {@see is_connection_registry_unknown()} and refuses.
         *
         * @since 5.4.1
         *
         * @return string[]
         */
        public function get_other_connection_consumers(): array
        {
        }
        /**
         * Display names of the plugins from {@see get_other_connection_consumers()},
         * in the same order, for the repair card and the notices. A plugin that
         * registered without a name is listed by its slug.
         *
         * @since 5.4.1
         *
         * @return string[]
         */
        public function get_other_connection_consumer_names(): array
        {
        }
        /**
         * Whether Jetpack, or a standalone Jetpack plugin such as Jetpack Backup,
         * Boost or Protect, is among the other consumers. Their slugs all start
         * with "jetpack", and they show Jetpack's site-address notice on the
         * dashboard, which is where the address is fixed without a reset.
         *
         * @since 5.4.1
         *
         * @return bool
         */
        public function shares_connection_with_jetpack(): bool
        {
        }
        /**
         * Registry entries (slug => registration arguments) of the plugins that
         * hold the connection besides WooCommerce core and ShipStation. Empty when
         * the registry is unknown; see {@see get_other_connection_consumers()}.
         *
         * @return array<string, mixed>
         */
        private function get_other_connection_consumer_entries(): array
        {
        }
        /**
         * Whether the Jetpack plugin registry cannot be read, so it is unknown which
         * plugins use the connection: the connection package is missing or
         * Plugin_Storage::get_all() returns a WP_Error (not yet configured).
         *
         * @return bool
         */
        private function is_connection_registry_unknown(): bool
        {
        }
        /**
         * Classify the WordPress.com connection's URL health (slice 4).
         *
         * Compares the host of the URL recorded at connect ({@see CONNECTED_URL_OPTION})
         * against the current `home_url()` host. A difference means the site moved and
         * WordPress.com is still forwarding proxied traffic to the old address — a
         * Jetpack identity crisis — even though `is_connected()` (local tokens only)
         * still reports connected. Pure: no side effects (the lazy stamp lives in
         * {@see backfill_connected_url()}).
         *
         * The check also runs for a site that registered but whose connection was
         * never approved (no connected owner, SHIPSTN-242): WordPress.com keeps that
         * registration under the old address too and refuses to authorize it.
         *
         * @return string One of self::URL_STATUS_NOT_CONNECTED, URL_STATUS_UNKNOWN,
         *                URL_STATUS_MISMATCH, or URL_STATUS_OK.
         */
        public function connection_url_status(): string
        {
        }
        /**
         * Whether the site registered with WordPress.com (it has a blog token) but no
         * user approved the connection, so it has no connected owner.
         *
         * @return bool
         */
        private function is_registered_without_owner(): bool
        {
        }
        /**
         * Whether the site is registered to a different site URL than the site now
         * uses, the actionable identity-crisis state the settings UI repairs. This
         * covers a connected site and a site whose connection was never finished
         * (no connected owner).
         *
         * @return bool
         */
        public function has_url_mismatch(): bool
        {
        }
        /**
         * Record the current site URL as the one registered with WordPress.com for a
         * connection that predates slice 4 (no stamp yet). Starts mismatch tracking
         * from "now" so the next domain change is detected. No-op once a URL is
         * recorded, or when the site isn't connected. Call on settings render.
         *
         * Note: a connection that was ALREADY on a stale URL when slice 4 shipped
         * cannot be detected retroactively — WordPress.com won't reveal the old URL
         * once the site is unreachable — so this assumes the current URL is sound.
         *
         * @return void
         */
        public function backfill_connected_url(): void
        {
        }
        /**
         * The host of the URL registered with WordPress.com (the "previous" domain
         * when a mismatch exists), or '' when none is recorded.
         *
         * @return string
         */
        public function get_connected_host(): string
        {
        }
        /**
         * The host of the site's current `home_url()` (the "current" domain).
         *
         * @return string
         */
        public function get_current_host(): string
        {
        }
        /**
         * Read the recorded connect URL, or '' when none is stored.
         *
         * @return string
         */
        public function get_connected_url(): string
        {
        }
        /**
         * Record the URL registered with WordPress.com.
         *
         * @param string $url Site URL that was registered (typically home_url()).
         * @return void
         */
        private function set_connected_url(string $url): void
        {
        }
        /**
         * Listen for any plugin re-registering the site with WordPress.com.
         *
         * Called from Main::init() for every request, outside the bootstrap() gate:
         * Jetpack's "Start fresh" runs over REST, where bootstrap() does not run
         * while the transport toggle is off. Safe to call more than once.
         *
         * @since 5.4.1
         *
         * @return void
         */
        public static function register_url_restamp(): void
        {
        }
        /**
         * Record the current site URL after a re-registration, so a repair done in
         * another plugin (for example Jetpack's "Start fresh") clears the repair
         * card. Does nothing when no URL is recorded yet; the settings page
         * backfills one later ({@see backfill_connected_url()}).
         *
         * @since 5.4.1
         *
         * @return void
         */
        public static function restamp_connected_url(): void
        {
        }
        /**
         * Clear the recorded connect URL (on disconnect).
         *
         * @return void
         */
        private function clear_connected_url(): void
        {
        }
        /**
         * Whether two URLs share the same (case-insensitive) host. Host-only by
         * design: a domain move is what breaks the WordPress.com proxy route; a
         * scheme tweak on the same host does not.
         *
         * @param string $a First URL.
         * @param string $b Second URL.
         * @return bool
         */
        private function same_host(string $a, string $b): bool
        {
        }
        /**
         * Extract the lower-cased host from a URL, or '' when it has none.
         *
         * @param string $url URL to parse.
         * @return string
         */
        private function url_host(string $url): string
        {
        }
        /**
         * Admin-post handler: register the site if needed and kick off the Jetpack
         * authorize flow. Records the action so the return-trip lands on the settings tab.
         * On a moved site it only returns to the settings tab, where the repair card is.
         */
        public function handle_connect_action(): void
        {
        }
        /**
         * Admin-post handler: re-establish the WordPress.com connection as a NEW site
         * after the site address changed (slice 4).
         *
         * When the domain changes, the connection is bound to a dead URL. Keeping the
         * same blog id across a domain change would require jetpack-sync's IDC migrate
         * (declined for footprint — it means continuous full-site sync), so the
         * supported fix is a fresh connection: WordPress.com mints a NEW blog id / proxy
         * URL, and the merchant updates ShipStation's Store URL afterward.
         *
         * Runs only on a moved site, and only when no other plugin uses the
         * connection; otherwise it explains why and changes nothing. The checks and
         * the teardown are in {@see reset_connection_and_authorize()}.
         */
        public function handle_connect_fresh_action(): void
        {
        }
        /**
         * Admin-post handler: the administrator-only reset for a moved site whose
         * connection another plugin also uses. Runs the same teardown as connect
         * fresh, so that plugin and every user's WordPress.com link need
         * reconnecting afterward. Has its own nonce action and needs manage_options,
         * so the plain connect-fresh link can never reach it.
         *
         * @since 5.4.1
         */
        public function handle_connect_fresh_force_action(): void
        {
        }
        /**
         * Drop this site's Jetpack tokens locally, register again as a new site and
         * send the merchant to the authorize step. Shared by the connect-fresh and
         * force handlers. It returns to the settings tab without a change when the
         * site has not moved, and, unless forced, when another plugin uses the
         * connection or the plugin registry is unknown.
         *
         * If registering again or building the authorize link fails, the teardown is
         * not rolled back: the site is left disconnected, the failure is logged and
         * {@see ACTION_CONNECT_FRESH_FAILED} queues a notice with the reason.
         *
         * The teardown is local only: `disconnect_site( false, ... )` does not tell
         * WordPress.com to deregister, so the site this one was cloned from keeps its
         * record. `$ignore_connected_plugins = true` lets the clear run although
         * WooCommerce core also registered the connection.
         *
         * @param string $flow   Flow name for the log lines: 'connect-fresh' or 'connect-fresh-force'.
         * @param bool   $forced True for the administrator-only reset, which goes ahead although
         *                       other plugins use the connection.
         * @return void
         */
        private function reset_connection_and_authorize(string $flow, bool $forced): void
        {
        }
        /**
         * Queue the failed-reset notice with its reason and the other plugin names.
         *
         * @param string   $reason          Why the site could not be registered again.
         * @param string[] $other_consumers Names of the other plugins the reset disconnected.
         * @return void
         */
        private function report_reset_failure(string $reason, array $other_consumers): void
        {
        }
        /**
         * Admin-post handler: record the *intent* to disconnect, without touching the
         * Jetpack connection. Disconnecting tears down the proxy Store URL, so if
         * ShipStation is reaching the store only through WordPress.com the disconnect
         * is gated until a direct fallback connection is detected (or the merchant
         * uses the "Dangerously disconnect" override). The settings section reflects
         * the pending state and offers Confirm / Cancel / Dangerously disconnect.
         */
        public function handle_disconnect_request(): void
        {
        }
        /**
         * Admin-post handler: perform the real Jetpack disconnect — the GUARDED
         * execution. Refuses unless a direct ShipStation connection has been seen
         * within the active window (the fallback signal) OR the request carries the
         * explicit `force` flag ("Dangerously disconnect"). A refusal leaves the
         * pending intent intact and returns to the settings tab.
         */
        public function handle_disconnect_complete(): void
        {
        }
        /**
         * Admin-post handler: abandon a pending disconnect intent, leaving the
         * WordPress.com connection intact.
         */
        public function handle_disconnect_cancel(): void
        {
        }
        /**
         * Tear down the Jetpack site connection and keep the heartbeat schedule sane.
         * Shared by the confirm and forced ("Dangerously disconnect") paths.
         */
        private function perform_disconnect(): void
        {
        }
        /**
         * Re-schedule the Jetpack heartbeat cron event after a teardown that
         * unschedules it (disconnect, or the staging local-token clear).
         *
         * Manager::disconnect_site() unschedules `jetpack_v2_heartbeat`. On the *next*
         * page load Jetpack's plugins_loaded callback re-instantiates Heartbeat and
         * re-schedules the event — but plugins_loaded fires before after_setup_theme,
         * so the wp_schedule_event() call triggers WC's cron_schedules filter callback
         * (WC_Install::cron_schedules) which calls __('Monthly', 'woocommerce') before
         * WP 6.7's textdomain timing check passes. That emits a "_doing_it_wrong"
         * notice, the notice text echoes into the response body, and the settings
         * page's admin-header.php then fails with "Cannot modify header information —
         * headers already sent."
         *
         * Re-scheduling here (post-init, with after_setup_theme already fired) is safe
         * and means Jetpack's next plugins_loaded run finds an existing schedule and
         * skips the problematic wp_schedule_event() call.
         *
         * @return void
         */
        private function ensure_heartbeat_scheduled(): void
        {
        }
        /**
         * Whether a disconnect intent is currently pending.
         *
         * @return bool
         */
        public function has_disconnect_intent(): bool
        {
        }
        /**
         * Record a pending disconnect intent (epoch of the request).
         *
         * @return void
         */
        private function set_disconnect_intent(): void
        {
        }
        /**
         * Clear any pending disconnect intent.
         *
         * @return void
         */
        public function clear_disconnect_intent(): void
        {
        }
        /**
         * Log the WP_Error surfaced by Jetpack's webhook when authorize() fails.
         *
         * Unconditionally logs, so errors that fire outside our originating flow (other
         * Jetpack consumers, user-context-less webhook callbacks) are still captured.
         *
         * @param mixed $error WP_Error from Jetpack; loosely typed because the action is shared.
         */
        public function log_authorize_error($error): void
        {
        }
        /**
         * If the merchant landed on any admin page while a connect/disconnect flow
         * is still pending, bounce them to the ShipStation settings tab so the
         * notice renders in context.
         */
        public function maybe_redirect_to_settings(): void
        {
        }
        /**
         * Render a success/error admin notice on the ShipStation settings tab based on
         * the action transient and the resulting connection state, then clear the action.
         */
        public function render_admin_notice(): void
        {
        }
        /**
         * Build the failed-reset notice text.
         *
         * @param array $detail Stored detail: 'reason' (string) and 'other_consumers' (string[]).
         * @return string Translated, user-facing message text.
         */
        private function reset_failure_message(array $detail): string
        {
        }
        /**
         * Return the translated notice message for the given action/outcome pair.
         *
         * @param string $action  One of self::ACTION_CONNECT or self::ACTION_DISCONNECT.
         * @param bool   $success Whether the action achieved the desired end state.
         * @return string Translated, user-facing message text.
         */
        private function notice_message_for(string $action, bool $success): string
        {
        }
        /**
         * Whether the given string is one of the known pending-action identifiers.
         *
         * @param string $action Candidate action identifier.
         * @return bool
         */
        private function is_known_action(string $action): bool
        {
        }
        /**
         * Store the current flow's action for the current user.
         *
         * Rejects unknown action identifiers so typos fail loudly rather than rendering
         * the wrong notice branch.
         *
         * @param string $action One of self::ACTION_CONNECT, self::ACTION_DISCONNECT, self::ACTION_DISCONNECT_SHARED,
         *                       self::ACTION_CONNECT_FRESH_SHARED, or self::ACTION_CONNECT_FRESH_FAILED.
         */
        private function set_action(string $action): void
        {
        }
        /**
         * Read the current user's pending action, or '' if none is queued or the value
         * is not one of the known action constants.
         *
         * @return string Stored action (one of the self::ACTION_* constants), or ''
         *                when nothing valid is pending.
         */
        private function get_action(): string
        {
        }
        /**
         * Read the current user's pending action detail, or an empty array.
         *
         * @return array
         */
        private function get_action_detail(): array
        {
        }
        /**
         * Clear the current user's pending action and its detail.
         */
        private function clear_action(): void
        {
        }
        /**
         * Redirect to the ShipStation settings tab and end the request.
         */
        private function redirect_to_settings(): void
        {
        }
        /**
         * Absolute URL of the ShipStation settings tab.
         *
         * @return string Fully qualified admin URL for the ShipStation integration tab.
         */
        private static function settings_url(): string
        {
        }
        /**
         * Whether the current admin request is for the ShipStation settings tab.
         *
         * @return bool True when page/tab/section query args match the ShipStation integration tab.
         */
        private function is_shipstation_settings_screen(): bool
        {
        }
        /**
         * Persist the WordPress.com transport toggle to match the (possibly unsaved)
         * checkbox state carried on a connect/disconnect action link, before the
         * action runs. The settings tab now renders the connect/disconnect controls
         * regardless of the saved toggle (CSS-hidden until the box is ticked), so the
         * merchant can act on the connection without saving the form first; the link's
         * `wpcom_transport` param lets us keep the option and the action consistent.
         * Nonce + capability are already verified by the calling handler.
         *
         * @return void
         */
        private function maybe_persist_transport_toggle(): void
        {
        }
        /**
         * Verify the admin-post nonce and capability for a connection action, dying
         * with a clear message on failure.
         *
         * @param string $nonce_action Nonce action name to verify.
         * @param string $capability   Capability the current user needs.
         *
         * @return void
         */
        private function assert_admin_action_allowed(string $nonce_action, string $capability = 'manage_woocommerce'): void
        {
        }
        /**
         * Lazy-instantiate and cache the Jetpack Connection Manager.
         *
         * @return \Automattic\Jetpack\Connection\Manager|null Manager instance, or null when the Connection package is unavailable.
         */
        private function get_manager(): ?\Automattic\Jetpack\Connection\Manager
        {
        }
        /**
         * Whether Jetpack's Composer autoloader has loaded the Connection package.
         *
         * @return bool True when the Manager class is available to instantiate.
         */
        private function is_jetpack_autoloader_ready(): bool
        {
        }
    }
}
namespace WooCommerce\Shipping\ShipStation\GPDT {
    /**
     * Adds a Prepaid duties column to the Analytics Orders report and its export.
     *
     * Analytics counts the prepaid duties fee in net sales, so the column gives the
     * merchant a figure to subtract. The amount is added to each row of the
     * report's REST response, which both export paths read: the server-side export
     * through the export filters, and the browser export, built from the on-screen
     * table, through the script this class enqueues.
     *
     * Refund rows show the duties the refund returned as a negative amount, as
     * Analytics does for net sales, so the column totals the same way.
     *
     * Only active while the prepaid duties and taxes feature is enabled
     * (Features::is_gpdt_enabled(), which requires Checkout Rates).
     *
     * @since 5.4.0
     */
    final class Prepaid_Duties_Analytics
    {
        /**
         * Report row field and export column ID.
         */
        public const COLUMN = 'prepaid_duties';
        /**
         * Handle of the script that adds the column to the on-screen table.
         */
        public const SCRIPT_HANDLE = 'shipstation-analytics-prepaid-duties';
        /**
         * Hook the column into the Orders report.
         *
         * @since 5.4.0
         *
         * @return void
         */
        public static function register(): void
        {
        }
        /**
         * Remove the hooks added by register().
         *
         * @since 5.4.0
         *
         * @return void
         */
        public static function unregister(): void
        {
        }
        /**
         * Add the prepaid duties amount to an Orders report row.
         *
         * @since 5.4.0
         *
         * @param mixed $response Report row response.
         * @param mixed $report   Report row from the data store.
         * @return mixed
         */
        public static function add_report_field($response, $report)
        {
        }
        /**
         * Add the Prepaid duties column to the export headers.
         *
         * @since 5.4.0
         *
         * @param mixed $columns Column ID => label.
         * @return mixed
         */
        public static function add_export_column($columns)
        {
        }
        /**
         * Add the prepaid duties amount to an export row.
         *
         * @since 5.4.0
         *
         * @param mixed $export_item Column ID => value.
         * @param mixed $item        Report row.
         * @return mixed
         */
        public static function add_export_value($export_item, $item)
        {
        }
        /**
         * Enqueue the script that adds the column to the on-screen table, which is
         * also what the browser export is built from.
         *
         * @since 5.4.0
         *
         * @return void
         */
        public static function enqueue_script(): void
        {
        }
        /**
         * Column label, shared by the export headers and the on-screen table.
         *
         * @return string
         */
        private static function get_label(): string
        {
        }
        /**
         * Prepaid duties for a report row: the charged amount on an order row, the
         * returned amount as a negative on a refund row.
         *
         * Reading the amount runs foreign code: the fee total filters, and on a
         * refund row the hydration of earlier refunds, which throws on a corrupted
         * refund row (SHIPSTN-164). A failure shows 0 and is logged, so the report
         * and its export still load.
         *
         * @param mixed $order_id Order or refund ID from the report row.
         * @return float
         */
        private static function get_row_amount($order_id): float
        {
        }
        /**
         * Prepaid duties returned by a refund, as a negative amount.
         *
         * Splits the refund the way WooCommerce 11.1+ splits its Analytics row
         * (Orders\Stats\DataStore::update()), so the duties line up with the row's
         * net sales. A full refund takes the parent's duties less what earlier
         * refunds returned; any other refund takes its own lines for a tagged fee.
         * An amount-only partial refund has no such line and returns 0. WooCommerce
         * 11.0 does not subtract earlier refunds from a full refund's net sales,
         * so there the column still nets to 0 while net sales does not.
         *
         * @param \WC_Order_Refund $refund Refund.
         * @return float
         */
        private static function get_refund_amount(\WC_Order_Refund $refund): float
        {
        }
        /**
         * Whether WooCommerce takes this refund's Analytics amounts from the parent
         * order. Mirrors Orders\Stats\DataStore::update() and its
         * should_split_full_refund_using_parent_order() on WooCommerce 11.1+. The
         * amount is read when the report loads, while WooCommerce stores its row
         * when the order syncs, so a row stored earlier (on 11.0, or before a
         * refund was deleted) can differ until it is synced again.
         *
         * @param \WC_Order_Refund $refund       Refund.
         * @param \WC_Order        $parent_order Parent order.
         * @return bool
         */
        private static function is_split_from_parent(\WC_Order_Refund $refund, \WC_Order $parent_order): bool
        {
        }
        /**
         * Total of a refund's lines for the given fees, excluding tax. Negative,
         * as refund line totals are.
         *
         * @param \WC_Order_Refund $refund  Refund.
         * @param int[]           $fee_ids Parent fee item IDs.
         * @return float
         */
        private static function get_refunded_fee_total(\WC_Order_Refund $refund, array $fee_ids): float
        {
        }
    }
    /**
     * Adds the duties of the chosen GPDT rates to the cart as one non-taxable fee.
     *
     * The GPDT rate is charged as freight only, so this fee brings the shopper's total
     * back to the amount ShipStation quoted while store tax applies to the freight
     * alone. It reads the rate meta, never the feature flag, so a rate cached in the
     * shopper's session keeps its fee across a flag flip.
     *
     * @since 5.4.1
     */
    final class Prepaid_Duties_Fee
    {
        /**
         * Cart fee id, passed as $fee_key to woocommerce_checkout_create_order_fee_item.
         * Order code finds the fee by it, never by its label.
         *
         * @since 5.4.1
         */
        const FEE_ID = 'shipstation_prepaid_duties';
        /**
         * Property on the cart fee object that holds the chosen rates' GPDT rate ids.
         *
         * @since 5.4.1
         */
        const RATE_IDS = 'gpdt_rate_ids';
        /**
         * Property on the cart fee object that holds the cart currency when the fee was added.
         *
         * @since 5.4.1
         */
        const CURRENCY = 'gpdt_currency';
        /**
         * Transient prefix that throttles each warning to once an hour.
         *
         * @since 5.4.1
         */
        const WARNING_TRANSIENT = 'wc_shipstation_prepaid_duties_fee_warned_';
        /**
         * Subscriptions carts built from a saved order, which copy that order's fees.
         *
         * Each is the cart item key in woocommerce_adjust_order_fees_for_setup_cart_for_{$key}:
         * paying a renewal, paying a pending initial order, and resubscribing.
         *
         * @since 5.4.1
         */
        const ORDER_CART_TYPES = array('subscription_renewal', 'subscription_initial_payment', 'subscription_resubscribe');
        /**
         * Hook the fee into the cart totals and its order line into checkout.
         *
         * @since 5.4.1
         *
         * @return void
         */
        public static function register(): void
        {
        }
        /**
         * Remove the hooks added by register().
         *
         * @since 5.4.1
         *
         * @return void
         */
        public static function unregister(): void
        {
        }
        /**
         * The fee label the shopper sees.
         *
         * @since 5.4.1
         *
         * @return string
         */
        public static function get_label(): string
        {
        }
        /**
         * Add one fee for the duties of the cart's chosen GPDT rates.
         *
         * WC_Cart_Totals calculates shipping before fees, so the passed cart holds the
         * chosen rate of each package.
         *
         * @since 5.4.1
         *
         * @param mixed $cart The cart WooCommerce is calculating.
         *
         * @return void
         */
        public static function add_fee($cart): void
        {
        }
        /**
         * Tag the order line of the duties fee and store it as not taxable.
         *
         * Runs on woocommerce_checkout_create_order_fee_item, which classic checkout,
         * the Store API and Subscriptions all fire, so subscriptions and their renewals
         * carry the tag too. WooCommerce 11.0 and 11.1 store a non-taxable fee as
         * taxable with tax class 0, so the status and class are set the way 11.2 sets
         * them. The reference is the first GPDT rate id on the fee, the first package
         * whose duties it charges.
         *
         * @since 5.4.1
         *
         * @param mixed $item    The order fee item being created.
         * @param mixed $fee_key The cart fee id.
         * @param mixed $fee     The cart fee object.
         * @param mixed $order   The order or subscription the item is for.
         *
         * @return void
         */
        public static function tag_order_fee($item, $fee_key, $fee, $order): void
        {
        }
        /**
         * Leave the duties fee out when Subscriptions copies a saved order's fees into the cart.
         *
         * Subscriptions copies the fees by name and amount, so the duties would sit
         * untagged beside the fee add_fee() charges for the cart's own rate. The cart
         * quotes again, so its fee is the one that matches the freight and rate id the
         * order is rebuilt with. Subscriptions passes the order so callbacks can change
         * its fees for the cart only and does not save it; the item stays on the
         * stored order unless another callback saves this object.
         *
         * @since 5.4.1
         *
         * @param mixed $order The order or subscription whose fees are copied.
         *
         * @return void
         */
        public static function skip_order_fee($order): void
        {
        }
        /**
         * Keep the duties fee when Subscriptions clears the fees of a renewal cart.
         *
         * Subscriptions keeps a fee in that cart only if its name and amount match a fee
         * on the renewal order, so a new quote would lose the duties. A recurring cart
         * adds its own fee, so the fee is not copied into one.
         *
         * @since 5.4.1
         *
         * @param mixed $is_recurring Whether Subscriptions keeps the fee.
         * @param mixed $fee          The cart fee.
         * @param mixed $cart         The cart the fee is kept in.
         *
         * @return mixed
         */
        public static function keep_in_order_cart($is_recurring, $fee, $cart)
        {
        }
        /**
         * The chosen ShipStation rates that carry a GPDT rate id and a duties amount.
         *
         * @param \WC_Cart $cart The cart being calculated.
         *
         * @return \WC_Shipping_Rate[] Keyed by package position, as WC_Cart::get_shipping_methods() keys them.
         */
        private static function get_gpdt_rates(\WC_Cart $cart): array
        {
        }
        /**
         * Warn when the store sells in another currency and nothing converts the fee.
         *
         * @return void
         */
        private static function warn_when_unconverted(): void
        {
        }
        /**
         * Write a debug line without letting a failing log handler reach the cart.
         *
         * @param string $message Log message.
         *
         * @return void
         */
        private static function debug_safely(string $message): void
        {
        }
        /**
         * A filtered amount as text for the log.
         *
         * PHP 8.5 warns when NAN is converted to a string, so it is named instead.
         *
         * @param mixed $value The filtered amount.
         *
         * @return string
         */
        private static function describe_amount($value): string
        {
        }
        /**
         * Log a warning once an hour per key; the repeats go to the debug level.
         *
         * A failing transient store or log handler must not reach the shopper's cart.
         *
         * @param string $key     Throttle key.
         * @param string $message Log message.
         *
         * @return void
         */
        private static function warn_once(string $key, string $message): void
        {
        }
    }
    /**
     * Class Prepaid_Duties
     *
     * Identifies the prepaid duties fee (ShipStation GPDT) on an order and reads
     * its charged and refunded amounts. The fee is recognised by hidden item meta,
     * never by its label, which merchants and translations can change.
     */
    class Prepaid_Duties
    {
        /**
         * Order fee item meta key that tags a fee as prepaid duties.
         *
         * Underscore-prefixed so WooCommerce keeps it out of the storefront and
         * emails. The Store API leaves it out because its fee schema reads no item
         * meta, and wp-admin because fee rows print no item meta. It is not private:
         * the WooCommerce REST API (wc/v3 `fee_lines` `meta_data`) and order webhooks
         * carry it. Main::hide_internal_order_item_meta() lists the key, which on
         * WooCommerce 11.0+ reserves it in admin item saves so it cannot be added or
         * edited as custom meta there. The value is a single array:
         *
         * - `kind`      `combined`: one figure covering duty, import tax and the carrier's disbursement fee.
         * - `amount`    Decimal string: the fee amount charged at checkout.
         * - `currency`  ISO 4217 code of the order.
         * - `provider`  `shipstation`.
         * - `reference` The GPDT rate ID, the first one when the fee covers several packages.
         *
         * The shape stays open to a breakdown: a later version may add an optional
         * `components` list beside these keys, with `amount` remaining the total,
         * so existing tags stay valid without a migration.
         *
         * @since 5.4.0
         */
        const META_KEY = '_shipstation_prepaid_duties';
        /**
         * Whether a fee item is tagged as prepaid duties.
         *
         * @since 5.4.0
         *
         * @param \WC_Order_Item_Fee $item Fee item.
         * @return bool
         */
        public static function is_prepaid_duties_fee(\WC_Order_Item_Fee $item): bool
        {
        }
        /**
         * Total charged for prepaid duties on an order.
         *
         * Sums the totals of the tagged fee items, excluding tax, which is what the
         * customer was charged for the fee; the tag's own `amount` records the amount
         * charged at checkout and is not read here, so later edits to the line count.
         *
         * @since 5.4.0
         *
         * @param \WC_Order $order Order.
         * @return float Charged total excluding tax, in the order's currency ($order->get_currency()), rounded to the store's price decimals, or 0.0 when the order has no tagged fee.
         */
        public static function get_prepaid_duties(\WC_Order $order): float
        {
        }
        /**
         * Total refunded for prepaid duties across the order's refunds.
         *
         * Only refunds that carry a line for the tagged fee count. A refund made by
         * setting the order to Refunded, or an amount-only refund, has no fee line
         * and is not included, even when it covers the duties.
         *
         * Reading refunds hydrates them, which throws on a corrupted refund row
         * (SHIPSTN-164). The amount then degrades to 0.0 and the failure is
         * logged on every call, so an export reading it is not broken by it. A
         * caller that reads it more than once per order should memo the result.
         *
         * That fallback only runs when the refunds are read from the store. After
         * Order_Util::prime_refunds_for_batch() has skipped a refund it could not
         * hydrate, WC_Order::get_refunds() returns the primed list without that
         * refund and does not throw, so the amount is the total of the readable
         * refunds and can be lower than what was refunded. The prime logs that
         * failure itself; this method does not.
         *
         * @since 5.4.0
         *
         * @param \WC_Order $order Order.
         * @return float Refunded total excluding tax, in the order's currency ($order->get_currency()), as a positive number rounded to the store's price decimals, or 0.0 when nothing was refunded or the refunds cannot be read.
         */
        public static function get_prepaid_duties_refunded(\WC_Order $order): float
        {
        }
        /**
         * The GPDT rate ID the order's prepaid duties fee tag names.
         *
         * Reads the `reference` of the first tagged fee whose reference is a
         * non-empty string. It is the first package whose duties the fee charges.
         *
         * @since 5.4.1
         *
         * @param \WC_Order $order Order.
         * @return string The reference, or '' when no tagged fee carries one.
         */
        public static function get_reference(\WC_Order $order): string
        {
        }
        /**
         * The order's tagged fee items, keyed as WC_Order::get_fees() keys them
         * (an unsaved item's key is not its ID).
         *
         * @param \WC_Order $order Order.
         * @return \WC_Order_Item_Fee[]
         */
        private static function get_tagged_fees(\WC_Order $order): array
        {
        }
    }
}
namespace WooCommerce\Shipping\ShipStation\Integrations {
    /**
     * Gives PayPal Payments checkout requests ShipStation checkout rates.
     *
     * Admits ppc-validate-checkout, and ppc-create-order from the checkout page.
     * The body gives the context until PayPal's create-order action fires.
     * The body only allows a rates request. PayPal checks its own nonce.
     *
     * @since 5.3.9
     */
    final class PayPal_Payments_Integration
    {
        /**
         * PayPal action fired when a create-order request starts.
         */
        private const CREATE_ORDER_STARTED_HOOK = 'woocommerce_paypal_payments_create_order_request_started';
        /**
         * PayPal wc-ajax action that creates the PayPal order.
         */
        private const CREATE_ORDER_ACTION = 'ppc-create-order';
        /**
         * PayPal wc-ajax action that validates the checkout form.
         */
        private const VALIDATE_CHECKOUT_ACTION = 'ppc-validate-checkout';
        /**
         * Prefix of every PayPal wc-ajax action.
         */
        private const ACTION_PREFIX = 'ppc-';
        /**
         * Create-order contexts sent from the checkout page, classic and block.
         */
        private const CHECKOUT_CONTEXTS = array('checkout', 'checkout-block');
        /**
         * Whether create-order came from the checkout page. Null until known.
         *
         * @var bool|null
         */
        private static $checkout_create_order = null;
        /**
         * Request body set by tests. Null reads php://input.
         *
         * @var string|null
         */
        private static $raw_request_body = null;
        /**
         * Hook PayPal's create-order action and the context filter.
         *
         * @since 5.3.9
         *
         * @return void
         */
        public static function register(): void
        {
        }
        /**
         * Remove the hooks added by register().
         *
         * @since 5.3.9
         *
         * @return void
         */
        public static function unregister(): void
        {
        }
        /**
         * Record whether create-order came from the checkout page.
         *
         * @since 5.3.9
         *
         * @param mixed $data PayPal Payments request data.
         *
         * @return void
         */
        public static function note_create_order_request($data): void
        {
        }
        /**
         * Admit PayPal checkout requests through the context filter.
         *
         * @since 5.3.9
         *
         * @param mixed $is_checkout_context Answer so far.
         *
         * @return mixed True for a PayPal checkout request, else the answer unchanged.
         */
        public static function filter_is_checkout_context($is_checkout_context)
        {
        }
        /**
         * Whether this create-order request came from the checkout page.
         *
         * @return bool
         */
        private static function is_checkout_create_order(): bool
        {
        }
        /**
         * Whether PayPal request data names a checkout context.
         *
         * @param mixed $data Decoded request data.
         *
         * @return bool
         */
        private static function is_checkout_context_data($data): bool
        {
        }
        /**
         * The raw request body.
         *
         * @return string
         */
        private static function raw_request_body(): string
        {
        }
        /**
         * Forget the recorded create-order context.
         *
         * @internal For tests.
         *
         * @since 5.3.9
         *
         * @return void
         */
        public static function reset(): void
        {
        }
        /**
         * Use the given string as the request body instead of php://input.
         *
         * @internal For tests.
         *
         * @since 5.3.9
         *
         * @param string|null $body Request body, or null to read php://input.
         *
         * @return void
         */
        public static function set_raw_request_body(?string $body): void
        {
        }
    }
    /**
     * Exports each package of a Shipping Multiple Addresses order to ShipStation.
     *
     * When a shopper sends items to more than one address, Shipping Multiple
     * Addresses blanks the parent order's shipping address and saves each package
     * as a child order of the order_shipment type, with its own items, shipping
     * line and address. Both exports used to send only the parent, so ShipStation
     * got the billing address or a country with no street.
     *
     * Export: a parent with two or more packages is replaced by its packages, each
     * numbered "<parent number>-<package order ID>". A parent with one package
     * keeps its number and exports the package address. A parent exported as
     * itself before this integration existed is left as it is.
     *
     * Shipnotify: a package resolves by its own order ID or its number. The
     * package's tracking number is recorded on the parent, which the customer
     * sees, and the parent moves to the shipped status when its last package
     * ships.
     *
     * Every entry point returns early, with no query, when the order_shipment
     * order type is not registered, except one: a shipnotify order number of
     * the form "X-N" reads the stored type of order N once, so a number left
     * from a package answers "not found". The payloads are unchanged.
     *
     * @since 5.4.3
     */
    final class Shipping_Multiple_Addresses_Integration
    {
        /**
         * Order type of the package (child) orders.
         */
        public const SHIPMENT_TYPE = 'order_shipment';
        /**
         * Filter that turns the package export off for a parent order.
         */
        public const SPLIT_FILTER = 'woocommerce_shipstation_export_multiple_addresses_shipments';
        /**
         * Parent meta set once its packages were exported in its place.
         *
         * Kept apart from `_shipstation_exported`, which on a parent means the
         * parent itself was exported, before this integration existed.
         */
        public const SPLIT_EXPORTED_META = '_shipstation_exported_as_shipments';
        /**
         * Parent meta: refunded units per parent line already noted as unmapped.
         */
        private const UNMAPPED_REFUNDS_META = '_shipstation_unmapped_package_refunds';
        /**
         * Parent meta: the package count mismatch already logged.
         */
        private const COUNT_STATE_META = '_shipstation_package_count_state';
        /**
         * Parent meta: the package coverage problem already logged.
         */
        private const COVERAGE_STATE_META = '_shipstation_package_coverage_state';
        /**
         * Option name prefix of the lock that lets one request ship a parent.
         *
         * @internal Public for the tests only.
         */
        public const LOCK_OPTION_PREFIX = 'wc_shipstation_ms_parent_lock_';
        /**
         * Option name prefix of the lock around the package records on a parent.
         *
         * @internal Public for the tests only.
         */
        public const RECORD_LOCK_OPTION_PREFIX = 'wc_shipstation_ms_parent_record_lock_';
        /**
         * Seconds after which a record lock left by a request that died is ignored.
         * The record work takes milliseconds, so a short TTL bounds the wait.
         *
         * @internal Public for the tests only.
         */
        public const RECORD_LOCK_TTL = 10;
        /**
         * Seconds after which a lock left by a request that died is ignored.
         */
        private const LOCK_TTL = 60;
        /**
         * Parent meta Shipping Multiple Addresses sets on a multiple-address order.
         */
        private const MULTIPLE_SHIPPING_META = '_multiple_shipping';
        /**
         * Package meta set when a shipnotify handler moved the package to the
         * shipped status. Multiple Addresses copies parent status changes to the
         * packages, which can reset that status, but never touches this meta.
         */
        private const PACKAGE_SHIPPED_META = '_shipstation_package_shipped';
        /**
         * Prefix of the processed-shipment keys recorded on the parent.
         */
        private const PACKAGE_KEY_PREFIX = 'package:';
        /**
         * Seconds a request waits for another request's parent lock.
         *
         * Two package notifications for one order usually arrive together; the
         * wait lets the second write after the first instead of over it.
         *
         * @internal Public for the tests only, which lower it.
         *
         * @var float
         */
        public static float $lock_wait_seconds = 5.0;
        /**
         * Seconds of record-lock wait left in this request, or null before the
         * first wait. One shipnotify request can carry many notifications; the
         * budget caps their waits together at $lock_wait_seconds. Reset with the
         * per-request caches.
         *
         * @var float|null
         */
        private static ?float $wait_budget = null;
        /**
         * Value each lock row held by this request was written with, by lock name.
         *
         * @var array<string, string>
         */
        private static array $lock_tokens = array();
        /**
         * Package line maps built in this request, by blog ID and package order ID.
         *
         * The map is structure only (which parent line each package line comes
         * from), so a refund created in the request does not make it stale: the
         * refunded units are read from the parent each time. Flushed at the end
         * of every export page and shipnotify request, with
         * Order_Util::flush_qty_refund_failure_log().
         *
         * @var array<string, array{parent: \WC_Order|null, map: array<int, array{parent_item: int, holders: int}>|null}>
         */
        private static array $package_links = array();
        /**
         * Package orders of each parent read in this request, by blog ID and
         * parent order ID. Flushed with the line maps.
         *
         * @var array<string, \WC_Order[]>
         */
        private static array $shipments_by_parent = array();
        /**
         * Hook the address, order number and shipnotify callbacks.
         *
         * @since 5.4.3
         *
         * @return void
         */
        public static function register(): void
        {
        }
        /**
         * Remove the hooks added by register().
         *
         * @since 5.4.3
         *
         * @return void
         */
        public static function unregister(): void
        {
        }
        /**
         * Forget the package line maps built in this request.
         *
         * @since 5.4.3
         *
         * @return void
         */
        public static function flush_package_maps(): void
        {
        }
        /**
         * Key of the per-request caches: the blog ID, then the order ID, so a
         * process that switches blogs never reads another site's entry.
         *
         * @param int $order_id Order ID.
         * @return string
         */
        private static function cache_key(int $order_id): string
        {
        }
        /**
         * Seconds of record-lock wait this request may still spend.
         *
         * @return float
         */
        private static function wait_budget_left(): float
        {
        }
        /**
         * Take spent wait time off this request's budget.
         *
         * @param float $seconds Seconds spent waiting.
         * @return void
         */
        private static function spend_wait_budget(float $seconds): void
        {
        }
        /**
         * Whether the order_shipment order type is registered.
         *
         * Checks what the code needs rather than which plugin file is active, so a
         * renamed plugin folder or a fork that registers the type still works.
         *
         * @since 5.4.3
         *
         * @return bool
         */
        public static function is_available(): bool
        {
        }
        /**
         * Order types the export may load by ID.
         *
         * @since 5.4.3
         *
         * @return string|string[] 'shop_order' alone when the package type is not registered.
         */
        public static function export_order_types()
        {
        }
        /**
         * Replace each split parent in a list of export IDs with its packages.
         *
         * One query finds the Shipping Multiple Addresses parents in the list, so
         * a plain order costs no extra read. The result has no duplicate, so a
         * request naming a parent and one of its packages gets each package once.
         *
         * @since 5.4.3
         *
         * @param array $order_ids Order IDs from the export query or the request.
         * @return array The same list when nothing is split.
         */
        public static function expand_order_ids(array $order_ids): array
        {
        }
        /**
         * Read orders in one query, or one by one when the batch read throws.
         *
         * A batch read hydrates every order and can throw on one bad row; the
         * per-order fallback lets that order drop out alone, as the export's own
         * get_orders_by_ids() does. Each failure is logged once.
         *
         * @param array      $args WC_Order_Query arguments for the batch read.
         * @param int[]|null $ids  The IDs to read one by one if it throws; null lists them with the same query.
         * @return \WC_Order[]
         */
        private static function read_orders(array $args, ?array $ids): array
        {
        }
        /**
         * Log an error, contained like the export's own degradation log.
         *
         * @param string $message Message.
         * @return void
         */
        private static function log_error(string $message): void
        {
        }
        /**
         * The Shipping Multiple Addresses parents among some order IDs, in one query.
         *
         * HPOS takes a meta_query. Legacy storage does not, so the meta query is
         * added through the data store's query filter for this call only, the
         * way WC_ShipStation_Integration adds its own order query vars.
         *
         * @param array $order_ids Order IDs.
         * @return int[]
         */
        private static function find_parents_among(array $order_ids): array
        {
        }
        /**
         * The order number exported for an order.
         *
         * @since 5.4.3
         *
         * @param \WC_Order $order Order being exported.
         * @return string "<parent number>-<package order ID>" for a package, the order's own number otherwise.
         */
        public static function get_export_order_number(\WC_Order $order): string
        {
        }
        /**
         * The order to read order-level export data from.
         *
         * A package order holds its own items, address, totals and customer note,
         * but not what the shopper and the merchant set on the whole order: the
         * gift fields, the custom field meta, the coupons, the payment method
         * title. Those stay on the parent. The export reads them from here.
         *
         * @since 5.4.3
         *
         * @param \WC_Order $order Order being exported.
         * @return \WC_Order The parent for a package, the order itself otherwise.
         */
        public static function get_order_level_source(\WC_Order $order): \WC_Order
        {
        }
        /**
         * Add the parent's coupon codes to a package's REST payment info.
         *
         * The codes are labels on the parent's coupon lines; a package order has
         * no coupon lines, so it would send none. Only the labels are added. The
         * package carries no discount amount and no adjustment line (the coupon
         * adjustments stay on the parent), so nothing is counted twice. Called
         * where the whole order's codes are set, so the same filter decides
         * whether they are sent.
         *
         * @since 5.4.3
         *
         * @param array    $payment_info REST payment info built for the order.
         * @param \WC_Order $order        Order being exported.
         * @return array Unchanged for anything but a package.
         */
        public static function add_order_level_coupon_codes(array $payment_info, \WC_Order $order): array
        {
        }
        /**
         * The order ID passed to the custom field value filters.
         *
         * A package's custom field meta is on its parent, so the filters get the
         * parent's ID. Any other order passes the ID the export asked for,
         * unchanged, as before.
         *
         * @since 5.4.3
         *
         * @param \WC_Order   $order    Order being exported.
         * @param int|string $order_id The order ID the export asked for.
         * @return int|string
         */
        public static function get_custom_field_order_id(\WC_Order $order, $order_id)
        {
        }
        /**
         * The modified date exported for an order.
         *
         * ShipStation pages by the parent's modified date and gets the packages in
         * its place. A change saved on the parent (a refund, an address edited in
         * Multiple Addresses' order box) moves only the parent's date, so a
         * package sends the later of the two dates.
         *
         * @since 5.4.3
         *
         * @param \WC_Order $order Order being exported.
         * @return \WC_DateTime|null The order's own date for anything but a package.
         */
        public static function get_export_modified_date(\WC_Order $order): ?\WC_DateTime
        {
        }
        /**
         * The private notes exported for an order.
         *
         * Merchants write private notes on the parent, the only one of the two
         * they can open. A package exports the parent's private notes first, then
         * its own.
         *
         * @since 5.4.3
         *
         * @param \WC_Order $order Order being exported.
         * @param string[] $own   The order's own private notes.
         * @return string[]
         */
        public static function get_private_notes(\WC_Order $order, array $own): array
        {
        }
        /**
         * Mark the parents of exported packages, and note the export on each once.
         *
         * Runs after Order_Util::mark_orders_exported_bulk(), which marks the
         * packages themselves. The parent gets SPLIT_EXPORTED_META, never
         * `_shipstation_exported`, so later exports keep sending its packages.
         *
         * @since 5.4.3
         *
         * @param \WC_Order[] $exported_orders Orders the export page sent.
         * @return void
         */
        public static function note_split_parents(array $exported_orders): void
        {
        }
        /**
         * Export the address Shipping Multiple Addresses holds for a package.
         *
         * Hooked on woocommerce_shipstation_export_address_data.
         *
         * - A package exports the destination the parent stores for it in
         *   `_wcms_packages`. That is where Multiple Addresses' "Order Shipping
         *   Addresses" box saves an edit; the package order keeps the address from
         *   checkout. A key the destination lacks keeps the package order's field.
         * - A parent with one package keeps its own export and takes that
         *   package's address: block checkout blanks the parent address even when
         *   every item goes to one address, and classic checkout copies it onto the
         *   parent once, so an edit does not reach it either. A parent whose
         *   package list and package orders do not both count one is left as it is.
         *
         * The phone is left as Order_Util::get_address_data() sets it (the billing
         * phone), as on a plain order.
         *
         * @since 5.4.3
         *
         * @param array    $address Address data from Order_Util::get_address_data().
         * @param \WC_Order $order   Order being exported.
         * @return array
         */
        public static function filter_address_data($address, $order)
        {
        }
        /**
         * Overlay a package's destination from `_wcms_packages` on export address data.
         *
         * The package index comes from the package order key
         * (`wcms_order_shipment_<i>_`). Each destination key that is present
         * replaces the matching field; the phone is not touched.
         *
         * @param array    $address      Address data in the export's keys.
         * @param \WC_Order $shipment     Package order.
         * @param \WC_Order $parent_order Its parent order.
         * @return array
         */
        private static function apply_destination(array $address, \WC_Order $shipment, \WC_Order $parent_order): array
        {
        }
        /**
         * Resolve a package order number to the package order.
         *
         * Without this, "18-19" resolves to order 18 through absint(). Only a
         * suffix that is a package of the parent with that number is accepted, so
         * "-1" style suffixes other tools add stay as they were. Hooked on
         * woocommerce_shipstation_get_order_id_from_order_number.
         *
         * Without the order_shipment type (Shipping Multiple Addresses
         * deactivated), a suffix stored as a package resolves to 0, so the
         * notification is "not found": absint() of the number would name the
         * parent, or another order when order numbers differ from IDs.
         *
         * @since 5.4.3
         *
         * @param int|string $order_id     Order ID resolved so far.
         * @param string|int $order_number Order number ShipStation sent.
         * @return int|string
         */
        public static function filter_order_id_from_order_number($order_id, $order_number)
        {
        }
        /**
         * Record a package shipment on the parent order.
         *
         * The customer sees only the parent: Shipping Multiple Addresses sends no
         * email for a package order. With Shipment Tracking active, the tracking
         * number is stored on the parent, so the parent's completed email and
         * account page show it. Without it, Shipping Multiple Addresses copies the
         * package's customer tracking note to the parent as a customer note. In
         * both cases the parent also gets a private note naming the package. Runs
         * once per package shipment. Hooked on woocommerce_shipstation_shipnotify,
         * which both shipnotify handlers fire before they change the package
         * status.
         *
         * @since 5.4.3
         *
         * @param \WC_Order $order         Order the notification was for.
         * @param array    $tracking_data Tracking data from the handler.
         * @return void
         */
        public static function record_package_shipment($order, $tracking_data): void
        {
        }
        /**
         * Write a package shipment on its parent, re-read from storage.
         *
         * @param \WC_Order $order           Package order.
         * @param int      $parent_id       Parent order ID.
         * @param string   $key             Processed-shipment key, or '' for no dedup.
         * @param string   $tracking_number Tracking number.
         * @param string   $carrier         Carrier.
         * @param int      $ship_date       Ship date timestamp.
         * @return void
         */
        private static function record_package_shipment_on_parent(\WC_Order $order, int $parent_id, string $key, string $tracking_number, string $carrier, int $ship_date): void
        {
        }
        /**
         * Move the parent to the shipped status once every package has shipped.
         *
         * Uses the same status, the same transition helper and the same
         * woocommerce_shipstation_shipnotify_status_updated action as a whole-order
         * shipment. Hooked on woocommerce_shipstation_shipnotify_status_updated,
         * which fires when a package transition persisted, and on
         * woocommerce_shipstation_shipnotify, which fires for every notification:
         * a ShipStation retry then ships a parent whose own transition failed
         * after its last package shipped. A short-lived lock row keeps two
         * packages notified at the same moment from both shipping the parent.
         *
         * A package with nothing left to ship (all its units refunded on the
         * parent) counts as done, but only next to a package with the shipped
         * status: a parent whose packages were all emptied by refunds is not
         * moved until one of its packages is shipped. A notification for an
         * emptied package ships that package, and so can move the parent.
         *
         * @since 5.4.3
         *
         * @param \WC_Order $order         Package order that just shipped.
         * @param array    $tracking_data Tracking data from the handler.
         * @return void
         */
        public static function maybe_ship_parent($order, $tracking_data): void
        {
        }
        /**
         * Take the lock row for a parent.
         *
         * The option_name column is a unique key, so INSERT IGNORE lets one request in. A
         * lock older than LOCK_TTL was left by a request that died; the takeover
         * compares the old value, so again only one request wins. add_option()
         * cannot do this: it inserts with ON DUPLICATE KEY UPDATE. Retries every
         * 50 ms until the wait runs out.
         *
         * @param string $name         Lock option name.
         * @param float  $wait_seconds How long to wait for a held lock; 0 tries once.
         * @param int    $ttl          Seconds after which a held lock counts as left by a dead request.
         * @return bool Whether this request holds the lock.
         */
        private static function acquire_lock(string $name, float $wait_seconds = 0.0, int $ttl = self::LOCK_TTL): bool
        {
        }
        /**
         * One attempt to take the lock row. See acquire_lock().
         *
         * The row holds "<time>.<random>", so a release can tell this request's
         * lock from one another request took over. The insert is tried twice, as
         * for API_User's creation lock: the holder can release its row between a
         * refused insert and the read.
         *
         * @param string $name Lock option name.
         * @param int    $ttl  Seconds after which a held lock counts as stale.
         * @return bool
         */
        private static function try_lock(string $name, int $ttl): bool
        {
        }
        /**
         * Release a lock taken by acquire_lock().
         *
         * Deletes the row only while it still holds the value this request
         * wrote. A lock another request took over, after this one went stale, is
         * left alone.
         *
         * @param string $name Lock option name.
         * @return void
         */
        private static function release_lock(string $name): void
        {
        }
        /**
         * The packages to export in place of a parent.
         *
         * A parent whose packages were already exported keeps exporting its
         * current packages, even when they no longer hold every unit (an item
         * added later, a package trashed) or the split filter is off now: ShipStation
         * holds the packages, so the parent itself would ship twice. The missing
         * units are logged instead.
         *
         * @param \WC_Order $order Order from the export page.
         * @return \WC_Order[]|null The packages, possibly none; null exports the order itself.
         */
        private static function get_export_shipments(\WC_Order $order): ?array
        {
        }
        /**
         * Compare the shippable units of a parent with those of its packages.
         *
         * Counts by product and variation. Missing units compare what is left
         * after refunds on both sides: an item added to the parent later, or a
         * package that failed to save or was trashed, leaves units in no package.
         * Extra units compare the packages, after refunds, with what the parent
         * line was ordered: a line lowered on the parent after checkout without a
         * refund leaves the packages holding more. Shipping Multiple Addresses
         * does not update the packages in either case.
         *
         * @param \WC_Order   $parent_order Parent order.
         * @param \WC_Order[] $shipments    Its packages.
         * @return array{missing: array<string, int>, extra: array<string, int>} Units by item name.
         */
        private static function package_coverage(\WC_Order $parent_order, array $shipments): array
        {
        }
        /**
         * Log a package coverage problem once per state.
         *
         * The state is kept on the parent, so a poll that finds the same units
         * missing or extra logs nothing, and a change logs again.
         *
         * @param \WC_Order                                                      $parent_order  Parent order.
         * @param array{missing: array<string, int>, extra: array<string, int>} $coverage      From package_coverage().
         * @param bool                                                          $already_split Whether the parent was already exported as its packages.
         * @return void
         */
        private static function log_coverage_once(\WC_Order $parent_order, array $coverage, bool $already_split): void
        {
        }
        /**
         * Log, once per state, a parent whose package list names more packages
         * than exist.
         *
         * Shipping Multiple Addresses keeps `_wcms_packages` after a package fails
         * to save or is deleted. Such a parent is not split and exports as one
         * order with the address stored on it, which is blank on block checkout;
         * the warning says so. The state is written like the coverage state.
         *
         * @param \WC_Order $parent_order Parent order.
         * @param int      $found        Package orders that exist.
         * @return void
         */
        private static function log_count_mismatch_once(\WC_Order $parent_order, int $found): void
        {
        }
        /**
         * Format units by item name as "Name x 2, Other x 1".
         *
         * @param array<string, int> $units Units by item name.
         * @return string
         */
        private static function list_units(array $units): string
        {
        }
        /**
         * Note, once per refund state, refunds that cannot be applied to one package.
         *
         * A refunded parent line held by several packages, partly refunded, or a
         * line the package mapping cannot read, leaves the packages at their full
         * quantities. The parent gets a private note and the log a warning, once
         * for each refunded quantity of each line.
         *
         * @param \WC_Order   $parent_order Parent order.
         * @param \WC_Order[] $shipments    Its packages.
         * @return void
         */
        private static function note_unmapped_refunds(\WC_Order $parent_order, array $shipments): void
        {
        }
        /**
         * Units of a package line refunded on its parent.
         *
         * Called from Order_Util::safe_qty_refunded_for_item() for a package, so
         * both exports and the shipnotify item count see the same quantity.
         * Returns the parent refund when the line is in this package only, every
         * unit when the parent line is fully refunded, and 0 when the line cannot
         * be mapped or is partly refunded across several packages.
         *
         * @since 5.4.3
         *
         * @internal
         *
         * @param \WC_Order $package Package order.
         * @param int      $item_id Package line item ID.
         * @return int
         */
        public static function get_package_qty_refunded(\WC_Order $package, int $item_id): int
        {
        }
        /**
         * Map the lines of a package to the parent lines they come from.
         *
         * Shipping Multiple Addresses stores the cart key on each parent line
         * (`_wcms_cart_key`), the units of package i by cart key in the parent's
         * `_wcms_packages[ i ]['contents']`, and the index in the package order key
         * (`wcms_order_shipment_<i>_`). It adds one package line per contents
         * entry, in order. A line whose product or variation does not match on
         * all three sides is left out.
         *
         * @param \WC_Order $package Package order.
         * @return array<int, array{parent_item: int, holders: int}>|null Package line ID to parent line ID and the number of packages holding that parent line; null when the package cannot be read.
         */
        private static function get_package_line_map(\WC_Order $package): ?array
        {
        }
        /**
         * The parent and the line map of a package, built once per request.
         *
         * @param \WC_Order $package Package order.
         * @return array{parent: \WC_Order|null, map: array<int, array{parent_item: int, holders: int}>|null}
         */
        private static function get_package_link(\WC_Order $package): array
        {
        }
        /**
         * Build the line map of a package. See get_package_line_map().
         *
         * @param \WC_Order $package Package order.
         * @param \WC_Order $parent_order Its parent order.
         * @return array<int, array{parent_item: int, holders: int}>|null
         */
        private static function build_package_line_map(\WC_Order $package, \WC_Order $parent_order): ?array
        {
        }
        /**
         * Whether every package of a parent is done.
         *
         * Done is the shipped status, the shipped flag a handler's transition left
         * on the package (the status may have been reset by a parent status change
         * copied to the packages), or nothing left to ship. At least one package
         * must be shipped by one of the first two. The shipped packages come from a
         * query on the status, so a package another request shipped counts even
         * when this request read it earlier: legacy storage would serve that
         * earlier read from the object cache.
         *
         * The package being notified counts by its status only. A sibling's flag
         * is written after its record is on the parent and after its transition,
         * so the parent never ships ahead of a package's tracking.
         *
         * @param \WC_Order $parent_order Parent order.
         * @param string   $status       Shipped status without the wc- prefix.
         * @param int      $notified_id  ID of the package being notified.
         * @return bool
         */
        private static function all_shipments_done(\WC_Order $parent_order, string $status, int $notified_id): bool
        {
        }
        /**
         * Mark a package as shipped by a shipnotify handler.
         *
         * Hooked on woocommerce_shipstation_shipnotify_status_updated before
         * maybe_ship_parent(). Both handlers fire it only after the package
         * reached the shipped status, and after its record was written on the
         * parent. A filter that keeps the package open means no transition and no
         * flag. Written like the export marker: no save hooks run.
         *
         * @since 5.4.3
         *
         * @param \WC_Order $order Order whose status was updated.
         * @return void
         */
        public static function mark_package_shipped($order): void
        {
        }
        /**
         * Whether a shipnotify handler shipped a package, read from storage.
         *
         * @param \WC_Order $shipment Package order.
         * @return bool
         */
        private static function is_marked_shipped(\WC_Order $shipment): bool
        {
        }
        /**
         * Drop an order from this request's caches so the next read hits storage.
         *
         * Legacy storage reads the post through the object cache, and HPOS can
         * serve the order from OrderCache. Best effort: a failure only means the
         * re-read may be stale, as it was before.
         *
         * @param int $order_id Order ID.
         * @return void
         */
        private static function clear_order_caches(int $order_id): void
        {
        }
        /**
         * The package orders of a parent, oldest first.
         *
         * @param \WC_Order $parent_order Parent order.
         * @return \WC_Order[]
         */
        private static function get_shipments(\WC_Order $parent_order): array
        {
        }
        /**
         * The shop order a package belongs to.
         *
         * @param \WC_Order $shipment Package order.
         * @return \WC_Order|null
         */
        private static function get_parent(\WC_Order $shipment): ?\WC_Order
        {
        }
        /**
         * The ShipStation order number of a package.
         *
         * The package order ID, not its position, keeps the number stable for the
         * life of the package and apart from the "-1" suffixes split tools add.
         *
         * @param \WC_Order $parent_order   Parent order.
         * @param \WC_Order $shipment Package order.
         * @return string
         */
        private static function package_number(\WC_Order $parent_order, \WC_Order $shipment): string
        {
        }
    }
}
namespace {
    /**
     * Drop the connection-log table and delete the feature options for one blog.
     *
     * Option names mirror the class constants (kept as literals because the plugin
     * is not loaded at uninstall time):
     *  - Connection_Log::TABLE / DB_VERSION_OPTION
     *  - Connection_Change_Notice::SEEN_URL_OPTION / PENDING_OPTION
     *  - Auth_Controller::KEY_META_OPTION / GEN_LOCK_OPTION
     *  - WPCOM_Connection::DISCONNECT_INTENT_OPTION / CONNECTED_URL_OPTION
     *  - API_User::SYNCED_OPTION
     *
     * @return void
     */
    function woocommerce_shipstation_uninstall_cleanup()
    {
    }
    /**
     * Run the cleanup for every blog on multisite, or just the current site.
     *
     * Wrapped in a function so the iteration variables stay out of the global scope.
     *
     * @return void
     */
    function woocommerce_shipstation_run_uninstall()
    {
    }
    // Plugin Check infers only "woocommerce" as this plugin's prefix. These
    // constants predate Plugin Check and other plugins use them, so they keep
    // their names.
    // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound
    \define('WC_SHIPSTATION_FILE', __FILE__);
    \define('WC_SHIPSTATION_ABSPATH', \trailingslashit(__DIR__));
    \define('WC_SHIPSTATION_PLUGIN_DIR', \plugin_dir_path(__FILE__));
    \define('WC_SHIPSTATION_PLUGIN_URL', \plugin_dir_url(__FILE__));
    \define('WC_SHIPSTATION_VERSION', '5.4.3');
    /**
     * Load WooCommerce ShipStation Instance.
     */
    function woocommerce_shipstation_instance()
    {
    }
    /**
     * Clean up scheduled background jobs on deactivation.
     *
     * Cancels the daily Action Scheduler orphan-key prune (SHIPSTN-142). Guarded by
     * class_exists because the class is only loaded once WooCommerce is active.
     *
     * @return void
     */
    function woocommerce_shipstation_deactivate()
    {
    }
    /**
     * Create the ShipStation connection-log table on activation (SHIPSTN-142).
     *
     * The class is loaded explicitly here because activation fires before this
     * plugin's plugins_loaded bootstrap has run load_files(). Existing installs get
     * the table via Connection_Log::maybe_install() on the next load, so this only
     * fast-tracks a fresh activation.
     *
     * @return void
     */
    function woocommerce_shipstation_activate()
    {
    }
}