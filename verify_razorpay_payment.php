
<?php

session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/../db.php";
require_once __DIR__ . "/../razorpay_config.php";
require_once __DIR__ . "/../vendor/autoload.php";

use Razorpay\Api\Api;

function respond($success, $message, $extra = [])
{
    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra));
    exit;
}

if (!isset($_SESSION["user_id"])) {
    respond(false, "Please login first.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Invalid request method.");
}

$input = json_decode(file_get_contents("php://input"), true);

$razorpayOrderId = trim($input["razorpay_order_id"] ?? "");
$razorpayPaymentId = trim($input["razorpay_payment_id"] ?? "");
$razorpaySignature = trim($input["razorpay_signature"] ?? "");

if (
    $razorpayOrderId === "" ||
    $razorpayPaymentId === "" ||
    $razorpaySignature === ""
) {
    respond(false, "Payment verification details are missing.");
}

$userId = (int) $_SESSION["user_id"];

try {
    // Confirm that this pending order belongs to the logged-in user.
    $stmt = $conn->prepare(
        "SELECT id, status, payment_status
         FROM orders
         WHERE razorpay_order_id = ? AND user_id = ?
         LIMIT 1"
    );

    $stmt->bind_param("si", $razorpayOrderId, $userId);
    $stmt->execute();

    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$order) {
        respond(false, "Order not found.");
    }

    if ($order["payment_status"] === "Paid") {
        respond(false, "This order has already been processed.");
    }

    if ($order["payment_status"] !== "Pending") {
        respond(false, "This order is not awaiting payment.");
    }

    // Verify Razorpay's signature on the server.
    $expectedSignature = hash_hmac(
        "sha256",
        $razorpayOrderId . "|" . $razorpayPaymentId,
        RAZORPAY_KEY_SECRET
    );

    if (!hash_equals($expectedSignature, $razorpaySignature)) {
        respond(false, "Payment signature verification failed.");
    }

    // Fetch payment from Razorpay and check its actual status.
    $api = new Api(
        RAZORPAY_KEY_ID,
        RAZORPAY_KEY_SECRET
    );

    $payment = $api->payment->fetch($razorpayPaymentId);

    if (
        $payment["order_id"] !== $razorpayOrderId ||
        $payment["status"] !== "captured"
    ) {
        respond(
            false,
            "Payment is not captured yet. Please check the payment status."
        );
    }

    // Update only the matching pending order.
    $conn->begin_transaction();

    $update = $conn->prepare(
        "UPDATE orders
         SET payment_status = 'Paid',
             status = 'Confirmed',
             razorpay_payment_id = ?
         WHERE id = ?
           AND user_id = ?
           AND payment_status = 'Pending'"
    );

    $orderId = (int) $order["id"];

    $update->bind_param(
        "sii",
        $razorpayPaymentId,
        $orderId,
        $userId
    );

    $update->execute();

    if ($update->affected_rows !== 1) {
        $update->close();
        $conn->rollback();
        respond(false, "Order could not be updated. Please check your orders.");
    }

    $update->close();
    $conn->commit();

    respond(true, "Payment verified successfully.", [
        "order_id" => $orderId
    ]);

} catch (Throwable $e) {
    try {
        $conn->rollback();
    } catch (Throwable $ignored) {
    }

    error_log("Razorpay verification error: " . $e->getMessage());

    respond(
        false,
        "Could not verify payment right now. Please check your order status."
    );
}
?>
