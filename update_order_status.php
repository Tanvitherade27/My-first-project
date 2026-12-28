
<?php
session_start();

require_once "../db.php";

/* ================= LOGIN CHECK ================= */

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

/* ================= REQUEST CHECK ================= */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request method.");
}

/* ================= GET FORM DATA ================= */

$orderId = filter_input(
    INPUT_POST,
    "order_id",
    FILTER_VALIDATE_INT
);

$status = trim($_POST["status"] ?? "");

/* ================= ALLOWED STATUSES ================= */

$allowedStatuses = [
    "Confirmed",
    "Processing",
    "Shipped",
    "Out for Delivery",
    "Delivered",
    "Cancelled"
];

/* ================= VALIDATION ================= */

if (
    !$orderId ||
    !in_array($status, $allowedStatuses, true)
) {
    http_response_code(400);
    exit("Invalid order ID or status.");
}

/* ================= UPDATE ORDER STATUS ================= */

$stmt = $conn->prepare(
    "UPDATE orders SET status = ? WHERE id = ?"
);

if (!$stmt) {
    http_response_code(500);
    exit("Database query preparation failed.");
}

$stmt->bind_param("si", $status, $orderId);

if ($stmt->execute()) {

    $stmt->close();
    $conn->close();

    header("Location: seller.php?updated=1");
    exit;
}

/* ================= ERROR HANDLING ================= */

$stmt->close();
$conn->close();

http_response_code(500);
exit("Failed to update order status.");

?>
