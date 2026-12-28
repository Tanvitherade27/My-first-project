
<?php

session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/../db.php";
require_once __DIR__ . "/../razorpay_config.php";
require_once __DIR__ . "/../vendor/autoload.php";

use Razorpay\Api\Api;

function sendResponse($success, $message, $extra = [])
{
    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra));
    exit;
}

if (!isset($_SESSION["user_id"])) {
    sendResponse(false, "Please login first.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(false, "Invalid request method.");
}

$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    sendResponse(false, "Invalid order data.");
}

$products = $input["products"] ?? [];

if (!is_array($products) || empty($products)) {
    sendResponse(false, "Your cart is empty.");
}

$orderProducts = [];
$totalItems = 0;
$totalPaise = 0;

try {
    foreach ($products as $product) {
        $name = trim($product["name"] ?? "");
        $quantity = filter_var(
            $product["quantity"] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($name === "" || $quantity === false ||
            $quantity < 1 || $quantity > 99) {
            sendResponse(false, "Invalid product or quantity.");
        }

        $stmt = $conn->prepare(
            "SELECT id, name, price, making_cost
             FROM products
             WHERE name = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();
        $dbProduct = $result->fetch_assoc();
        $stmt->close();

        if (!$dbProduct) {
            sendResponse(false, "Product not found: " . $name);
        }

        $pricePaise = (int) round(
            (float) $dbProduct["price"] * 100
        );

        $totalPaise += $pricePaise * $quantity;
        $totalItems += $quantity;

        $orderProducts[] = [
            "product_id" => (int) $dbProduct["id"],
            "quantity" => $quantity,
            "price" => (float) $dbProduct["price"],
            "making_cost" => (float) $dbProduct["making_cost"]
        ];
    }

    if ($totalPaise <= 0 || $totalItems <= 0) {
        sendResponse(false, "Invalid order total.");
    }

    // Create Razorpay order using server-side credentials.
    $api = new Api(
        RAZORPAY_KEY_ID,
        RAZORPAY_KEY_SECRET
    );

    $razorpayOrder = $api->order->create([
        "amount" => $totalPaise,
        "currency" => "INR",
        "receipt" => "crochet_" . bin2hex(random_bytes(8))
    ]);

    $razorpayOrderId = $razorpayOrder["id"];

    // Save an unpaid order in MySQL.
    $conn->begin_transaction();

    $userId = (int) $_SESSION["user_id"];
    $totalPrice = $totalPaise / 100;
    $paymentMethod = "Online Payment";
    $status = "Pending";
    $paymentStatus = "Pending";

    $orderStmt = $conn->prepare(
        "INSERT INTO orders
        (user_id, total_items, total_price, payment_method,
         status, payment_status, razorpay_order_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $orderStmt->bind_param(
        "iidssss",
        $userId,
        $totalItems,
        $totalPrice,
        $paymentMethod,
        $status,
        $paymentStatus,
        $razorpayOrderId
    );

    $orderStmt->execute();
    $dbOrderId = $conn->insert_id;
    $orderStmt->close();

    $itemStmt = $conn->prepare(
        "INSERT INTO order_items
        (order_id, product_id, quantity, price, making_cost)
        VALUES (?, ?, ?, ?, ?)"
    );

    foreach ($orderProducts as $item) {
        $itemStmt->bind_param(
            "iiidd",
            $dbOrderId,
            $item["product_id"],
            $item["quantity"],
            $item["price"],
            $item["making_cost"]
        );

        $itemStmt->execute();
    }

    $itemStmt->close();
    $conn->commit();

    sendResponse(true, "Razorpay order created.", [
        "key_id" => RAZORPAY_KEY_ID,
        "razorpay_order_id" => $razorpayOrderId,
        "amount" => $totalPaise,
        "currency" => "INR",
        "db_order_id" => $dbOrderId
    ]);

} catch (Throwable $e) {
    if ($conn->connect_errno === 0) {
        try {
            $conn->rollback();
        } catch (Throwable $ignored) {
        }
    }

    error_log("Razorpay order creation error: " . $e->getMessage());

    sendResponse(
        false,
        "Could not create the payment order. Please try again."
    );
}
?>
