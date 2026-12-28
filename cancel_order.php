<?php

session_start();
require_once "../db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];
$orderId = intval($_GET["order_id"] ?? 0);

if ($orderId <= 0) {
    header("Location: profile.php");
    exit;
}


/* ==========================================
   CHECK ORDER
========================================== */

$stmt = $conn->prepare(
    "SELECT id, status
     FROM orders
     WHERE id = ?
     AND user_id = ?"
);

$stmt->bind_param(
    "ii",
    $orderId,
    $userId
);

$stmt->execute();

$result = $stmt->get_result();
$order = $result->fetch_assoc();

$stmt->close();


if (!$order) {
    header("Location: profile.php");
    exit;
}


/* ==========================================
   CANCEL ORDER
========================================== */

if ($order["status"] === "Confirmed") {

    $updateStmt = $conn->prepare(
        "UPDATE orders
SET status = 'Cancelled'
WHERE id = ?
AND user_id = ?
AND status IN ('Confirmed', 'Processing')"
    );

    $updateStmt->bind_param(
        "ii",
        $orderId,
        $userId
    );

    $updateStmt->execute();
    $updateStmt->close();
}


/* ==========================================
   BACK TO PROFILE
========================================== */

header("Location: profile.php");
exit;

?>