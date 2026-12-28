<?php

session_start();

require_once "../db.php";

header("Content-Type: application/json");


/* =====================================================
   LOGIN CHECK
===================================================== */

if (!isset($_SESSION["user_id"])) {

    echo json_encode([
        "success" => false,
        "message" => "Please login before placing an order."
    ]);

    exit;
}


/* =====================================================
   GET USER ID
===================================================== */

$userId = $_SESSION["user_id"];


/* =====================================================
   GET JSON DATA
===================================================== */

$input = json_decode(
    file_get_contents("php://input"),
    true
);


if (!$input) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid order data."
    ]);

    exit;
}


/* =====================================================
   GET ORDER DATA
===================================================== */

$paymentMethod = trim(
    $input["paymentMethod"] ?? ""
);

$products = $input["products"] ?? [];


if ($paymentMethod === "") {

    echo json_encode([
        "success" => false,
        "message" => "Please select a payment method."
    ]);

    exit;
}


if (empty($products)) {

    echo json_encode([
        "success" => false,
        "message" => "Your cart is empty."
    ]);

    exit;
}


/* =====================================================
   CALCULATE TOTALS FROM DATABASE
===================================================== */

$totalItems = 0;
$totalPrice = 0;

$orderProducts = [];


foreach ($products as $product) {

    $productName = trim(
        $product["name"] ?? ""
    );

    $quantity = intval(
        $product["quantity"] ?? 0
    );


    if ($productName === "" || $quantity <= 0) {
        continue;
    }


    /* ---------------------------------------------
       GET REAL PRODUCT INFORMATION FROM DATABASE
    --------------------------------------------- */

    $stmt = $conn->prepare(
        "SELECT id, name, price, making_cost
         FROM products
         WHERE name = ?
         LIMIT 1"
    );


    $stmt->bind_param(
        "s",
        $productName
    );


    $stmt->execute();


    $result = $stmt->get_result();


    $dbProduct = $result->fetch_assoc();


    $stmt->close();


    if (!$dbProduct) {

        echo json_encode([
            "success" => false,
            "message" => "Product not found: " . $productName
        ]);

        exit;
    }


    $productId = intval(
        $dbProduct["id"]
    );


    $price = floatval(
        $dbProduct["price"]
    );


    $makingCost = floatval(
        $dbProduct["making_cost"]
    );


    $itemTotal = $price * $quantity;


    $totalItems += $quantity;

    $totalPrice += $itemTotal;


    $orderProducts[] = [

        "product_id" => $productId,

        "quantity" => $quantity,

        "price" => $price,

        "making_cost" => $makingCost

    ];
}


/* =====================================================
   CHECK VALID PRODUCTS
===================================================== */

if (empty($orderProducts)) {

    echo json_encode([
        "success" => false,
        "message" => "No valid products found in cart."
    ]);

    exit;
}


/* =====================================================
   START DATABASE TRANSACTION
===================================================== */

$conn->begin_transaction();


try {


    /* =================================================
       ORDER STATUS
    ================================================= */

    $status = "Confirmed";


    /* =================================================
       INSERT INTO ORDERS
    ================================================= */

    $orderStmt = $conn->prepare(
        "INSERT INTO orders
        (user_id, total_items, total_price, payment_method, status)
        VALUES (?, ?, ?, ?, ?)"
    );


    $orderStmt->bind_param(
        "iidss",
        $userId,
        $totalItems,
        $totalPrice,
        $paymentMethod,
        $status
    );


    $orderStmt->execute();


    $orderId = $conn->insert_id;


    $orderStmt->close();


    /* =================================================
       INSERT INTO ORDER ITEMS
    ================================================= */

    $itemStmt = $conn->prepare(
        "INSERT INTO order_items
        (order_id, product_id, quantity, price, making_cost)
        VALUES (?, ?, ?, ?, ?)"
    );


    foreach ($orderProducts as $item) {

        $itemStmt->bind_param(
            "iiidd",
            $orderId,
            $item["product_id"],
            $item["quantity"],
            $item["price"],
            $item["making_cost"]
        );


        $itemStmt->execute();
    }


    $itemStmt->close();


    /* =================================================
       COMMIT
    ================================================= */

    $conn->commit();


    echo json_encode([

        "success" => true,

        "message" => "Order placed successfully!",

        "order_id" => $orderId,

        "total_items" => $totalItems,

        "total_price" => $totalPrice

    ]);

} catch (Exception $e) {


    /* =================================================
       ROLLBACK
    ================================================= */

    $conn->rollback();


    echo json_encode([

        "success" => false,

        "message" => "Order could not be placed."

    ]);
}

?>