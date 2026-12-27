<?php
/**
 * CLI-only isolated inventory regression tests.
 *
 * Does not load WordPress, WooCommerce or a database.
 */

if ( PHP_SAPI !== 'cli' || defined( 'ABSPATH' ) ) {
    exit( 1 );
}

define( 'ABSPATH', '/isolated-inventory-test/' );

error_reporting( E_ALL );

set_error_handler(
    static function ( $severity, $message, $file, $line ) {
        throw new ErrorException(
            $message,
            0,
            $severity,
            $file,
            $line
        );
    }
);

$passed = 0;
$failed = 0;
$notices = array();
$held_stock = array();
$held_calls = array();
$woocommerce = null;

function check( $condition, $label ) {
    global $passed, $failed;

    if ( $condition ) {
        $passed++;
        echo "PASS: $label\n";
    } else {
        $failed++;
        echo "FAIL: $label\n";
    }
}

function __( $message, $domain = '' ) {
    return $message;
}

function absint( $value ) {
    return abs( (int) $value );
}

function wp_strip_all_tags( $value ) {
    return strip_tags( $value );
}

function wc_add_notice( $message, $type = 'success' ) {
    global $notices;

    $notices[] = array( $message, $type );
}

function wc_has_notice( $message, $type = 'success' ) {
    global $notices;

    return in_array(
        array( $message, $type ),
        $notices,
        true
    );
}

function wc_format_stock_quantity_for_display(
    $quantity,
    $product
) {
    return (string) $quantity;
}

function WC() {
    global $woocommerce;

    return $woocommerce;
}

function wc_get_held_stock_quantity(
    $product,
    $exclude_order_id = 0
) {
    global $held_stock, $held_calls;

    $id = $product->get_stock_managed_by_id();

    $held_calls[] = array(
        $id,
        $exclude_order_id
    );

    $total = 0;

    foreach ( $held_stock[ $id ] ?? array() as $order => $qty ) {
        if ( (int) $order !== $exclude_order_id ) {
            $total += $qty;
        }
    }

    return $total;
}

class WP_Error {
    private array $messages;

    public function __construct( array $messages ) {
        $this->messages = $messages;
    }

    public function get_error_messages() {
        return $this->messages;
    }
}

function is_wp_error( $value ) {
    return $value instanceof WP_Error;
}

class WC_Product {
    public int $id = 1;
    public int $managed_id = 1;
    public $stock = 10;
    public bool $managed = true;
    public bool $backorders = false;
    public bool $in_stock = true;
    public bool $individual = false;
    public string $name = 'Test product';

    public function get_stock_managed_by_id() {
        return $this->managed_id;
    }

    public function get_stock_quantity() {
        return $this->stock;
    }

    public function managing_stock() {
        return $this->managed;
    }

    public function backorders_allowed() {
        return $this->backorders;
    }

    public function is_in_stock() {
        return $this->in_stock;
    }

    public function is_sold_individually() {
        return $this->individual;
    }

    public function get_name() {
        return $this->name;
    }
}

class TestSession {
    public array $values = array();

    public function get( $key, $default = null ) {
        return $this->values[ $key ] ?? $default;
    }
}

class WC_Cart {
    public array $items = array();
    public $stock_result = true;
    public int $stock_checks = 0;

    public function get_cart() {
        return $this->items;
    }

    public function is_empty() {
        return empty( $this->items );
    }

    public function check_cart_item_stock() {
        $this->stock_checks++;

        return $this->stock_result;
    }
}

require dirname( __DIR__ )
    . '/includes/inventory-validation.php';

function reset_fixture( $quantity = 3 ) {
    global $woocommerce, $notices;
    global $held_stock, $held_calls;

    $notices = array();
    $held_stock = array();
    $held_calls = array();

    $product = new WC_Product();

    $woocommerce = (object) array(
        'cart' => new WC_Cart(),
        'session' => new TestSession()
    );

    $woocommerce->cart->items['a'] = array(
        'data' => $product,
        'quantity' => $quantity
    );

    return $product;
}

function validate_quantity(
    $quantity,
    $previous_result = true,
    $key = 'a'
) {
    return sps_inventory_validate_cart_update(
        $previous_result,
        $key,
        WC()->cart->items[ $key ],
        $quantity
    );
}

function add_shared_item(
    $quantity,
    $managed_id = 1
) {
    $product = new WC_Product();

    $product->id = 2;
    $product->managed_id = $managed_id;

    WC()->cart->items['b'] = array(
        'data' => $product,
        'quantity' => $quantity
    );

    return $product;
}

echo "=== BASIC QUANTITY VALIDATION ===\n";

reset_fixture();
check(
    validate_quantity( 5 ) === true,
    'Valid increase accepted'
);

reset_fixture();
check(
    validate_quantity( 10 ) === true,
    'Exact stock limit accepted'
);

reset_fixture();
check(
    validate_quantity( 11 ) === false,
    'Excessive increase rejected'
);

check(
    count( $notices ) === 1
    && $notices[0][1] === 'error',
    'Rejected increase produces error notice'
);

check(
    WC()->cart->items['a']['quantity'] === 3,
    'Validator preserves original cart quantity'
);

reset_fixture( 5 );
check(
    validate_quantity( 3 ) === true,
    'Valid reduction accepted'
);

reset_fixture();
check(
    validate_quantity( 0 ) === true,
    'Product removal permitted'
);

reset_fixture();
check(
    validate_quantity( 5, false ) === false,
    'Previous rejection preserved'
);

check(
    count( $notices ) === 0,
    'Previous rejection creates no duplicate notice'
);

echo "\n=== INVENTORY POLICY VALIDATION ===\n";

$product = reset_fixture();
$product->managed = false;
$product->stock = null;

check(
    validate_quantity( 100 ) === true,
    'Unmanaged inventory preserved'
);

$product = reset_fixture();
$product->backorders = true;

check(
    validate_quantity( 100 ) === true,
    'Authorized backorders preserved'
);

$product = reset_fixture();
$product->in_stock = false;

check(
    validate_quantity( 4 ) === false,
    'Out-of-stock increase rejected'
);

check(
    validate_quantity( 2 ) === true,
    'Out-of-stock corrective reduction accepted'
);

$product = reset_fixture();
$product->stock = 5;

check(
    validate_quantity( 6 ) === false,
    'Dynamic stock reduction respected'
);

$product = reset_fixture( 1 );
$product->individual = true;

check(
    validate_quantity( 2 ) === false,
    'Sold-individually increase rejected'
);

echo "\n=== STOCK RESERVATION VALIDATION ===\n";

reset_fixture();
$held_stock[1] = array( 200 => 4 );

check(
    validate_quantity( 6 ) === true,
    'Exact unreserved inventory accepted'
);

check(
    validate_quantity( 7 ) === false,
    'Reserved inventory cannot be exceeded'
);

reset_fixture();
$held_stock[1] = array( 200 => 4 );
WC()->session->values['order_awaiting_payment'] = 200;

check(
    validate_quantity( 10 ) === true,
    'Current order reservation excluded'
);

check(
    $held_calls === array( array( 1, 200 ) ),
    'Correct pending order ID passed'
);

reset_fixture();
WC()->session->values['store_api_draft_order'] = 300;

check(
    validate_quantity( 5 ) === true
    && $held_calls === array( array( 1, 300 ) ),
    'Draft order fallback used'
);

reset_fixture();
WC()->session = null;
$held_stock[1] = array( 200 => 4 );

check(
    validate_quantity( 7 ) === false
    && $held_calls === array( array( 1, 0 ) ),
    'Missing session uses conservative reservation check'
);

echo "\n=== SHARED INVENTORY VALIDATION ===\n";

reset_fixture();
add_shared_item( 4 );

check(
    validate_quantity( 6 ) === true,
    'Shared inventory exact limit accepted'
);

check(
    validate_quantity( 7 ) === false,
    'Shared inventory excessive total rejected'
);

reset_fixture();
add_shared_item( 9, 2 );

check(
    validate_quantity( 10 ) === true,
    'Independent inventory validated separately'
);

$product = reset_fixture();
$product->backorders = true;
add_shared_item( 4 );

check(
    validate_quantity( 7 ) === false,
    'Mixed shared-stock policy respects limited item'
);

reset_fixture( 4 );
add_shared_item( 6 );

check(
    validate_quantity( 7 ) === false,
    'Increase cannot rely on unapplied reduction'
);

WC()->cart->items['b']['quantity'] = 3;

check(
    validate_quantity( 7 ) === true,
    'Increase accepted after actual reduction'
);

echo "\n=== INVALID CART RECOVERY ===\n";

reset_fixture( 11 );

check(
    validate_quantity( 10 ) === true,
    'Existing invalid cart can return to stock limit'
);

check(
    validate_quantity( 10.5 ) === true,
    'Partial corrective reduction permitted'
);

check(
    validate_quantity( 12 ) === false,
    'Existing invalid cart cannot increase'
);

echo "\n=== MALFORMED INPUT VALIDATION ===\n";

reset_fixture();

foreach (
    array(
        'negative' => -1,
        'non-numeric' => 'invalid',
        'infinite' => INF,
        'not-a-number' => NAN,
        'null' => null,
        'array' => array()
    ) as $label => $quantity
) {
    check(
        validate_quantity( $quantity ) === false,
        "Malformed quantity rejected: $label"
    );
}

reset_fixture();

WC()->cart->items['a']['data'] = null;

check(
    validate_quantity( 4 ) === false,
    'Missing product rejects unsafe increase'
);

check(
    validate_quantity( 0 ) === true,
    'Missing product permits removal at validator level'
);

$product = reset_fixture();
$product->stock = null;

check(
    validate_quantity( 4 ) === false,
    'Missing managed stock quantity rejected'
);

echo "\n=== RESULTING-CART VERIFICATION ===\n";

reset_fixture();

check(
    sps_inventory_verify_resulting_cart( false ) === false
    && WC()->cart->stock_checks === 0,
    'Unchanged cart skips verification'
);

reset_fixture();

check(
    sps_inventory_verify_resulting_cart( true ) === true
    && WC()->cart->stock_checks === 1
    && count( $notices ) === 0,
    'Valid resulting cart verified'
);

reset_fixture();

WC()->cart->stock_result = new WP_Error(
    array( 'Insufficient stock.' )
);

check(
    sps_inventory_verify_resulting_cart( true ) === true
    && count( $notices ) === 1,
    'Native stock error reported without altering update result'
);

sps_inventory_verify_resulting_cart( true );

check(
    count( $notices ) === 1,
    'Duplicate resulting-cart notice prevented'
);

check(
    WC()->cart->items['a']['quantity'] === 3,
    'Resulting-cart verification does not mutate quantity'
);

reset_fixture();

WC()->cart->items = array();

check(
    sps_inventory_verify_resulting_cart( true ) === true
    && WC()->cart->stock_checks === 0,
    'Empty cart skips stock verification'
);

reset_fixture();

WC()->cart->stock_result = false;

check(
    sps_inventory_verify_resulting_cart( true ) === true
    && count( $notices ) === 1,
    'Unexpected native result produces warning notice'
);

reset_fixture();

$woocommerce = null;

check(
    sps_inventory_verify_resulting_cart( true ) === true
    && count( $notices ) === 1,
    'Missing cart produces verification error'
);

echo "\n=== INVENTORY REGRESSION SUMMARY ===\n";

$total = $passed + $failed;

echo "Passed: $passed/$total\n";
echo "Failed: $failed\n";

if ( $failed > 0 ) {
    exit( 1 );
}

echo "ALL INVENTORY REGRESSION TESTS PASSED\n";
