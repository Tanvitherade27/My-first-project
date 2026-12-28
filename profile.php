
<?php

session_start();
require_once "../db.php";

/* ==========================================
   CHECK LOGIN
========================================== */

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];


/* ==========================================
   GET USER DETAILS
========================================== */

$stmt = $conn->prepare(
    "SELECT id, name, email, phone, gender, address, city, state, pincode
     FROM users
     WHERE id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$user = $result->fetch_assoc();

$stmt->close();


/* ==========================================
   GET ORDER SUMMARY
========================================== */

$orderStmt = $conn->prepare(
    "SELECT COUNT(*) AS total_orders,
       COALESCE(SUM(total_price), 0) AS total_spent
FROM orders
WHERE user_id = ?
AND status != 'Cancelled'"
);

$orderStmt->bind_param("i", $userId);
$orderStmt->execute();

$orderResult = $orderStmt->get_result();
$orderData = $orderResult->fetch_assoc();

$totalOrders = $orderData["total_orders"];
$totalSpent = $orderData["total_spent"];

$orderStmt->close();

/* ==========================================
   GET ORDER HISTORY
========================================== */

$ordersStmt = $conn->prepare(
    "SELECT id AS order_id, total_items, total_price,
            payment_method, order_date, status
     FROM orders
     WHERE user_id = ?
     ORDER BY order_date DESC"
);

$ordersStmt->bind_param("i", $userId);
$ordersStmt->execute();

$ordersResult = $ordersStmt->get_result();
$orders = [];

while ($row = $ordersResult->fetch_assoc()) {
    $orders[] = $row;
}

$ordersStmt->close();




?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Profile - Crochet Craft</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

    <style>

        /* ==========================================
           ORDER HISTORY
        ========================================== */

        .order-history-section {
            margin-top: 35px;
        }

        .order-history-title {
            margin-bottom: 20px;
        }

        .order-history-title .profile-small-title {
            margin-bottom: 5px;
        }

        .order-history-title h2 {
            margin: 0;
        }

        .order-history-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .order-history-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #f1dddd;
        }

        .order-history-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .order-id {
            font-size: 18px;
            font-weight: 700;
            color: #9B5C5C;
        }

        .order-date {
            color: #777;
            font-size: 14px;
        }

        .order-status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 20px;
            background: #e8f7e8;
            color: #3c7a3c;
            font-size: 13px;
            font-weight: 600;
        }

        .order-history-products {
            background: #fff7f5;
            padding: 15px;
            border-radius: 14px;
            margin-bottom: 18px;
        }

        .order-history-products strong {
            color: #9B5C5C;
        }

        .order-history-bottom {
            display: grid;
            grid-template-columns:
                repeat(3, 1fr);
            gap: 15px;
        }

        .order-detail-box {
            padding: 12px;
            border-radius: 12px;
            background: #fafafa;
        }

        .order-detail-box small {
            display: block;
            color: #888;
            margin-bottom: 5px;
        }

        .order-detail-box strong {
            color: #333;
        }

        .no-orders {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        }

        .no-orders-icon {
            font-size: 45px;
            margin-bottom: 10px;
        }

        .no-orders h3 {
            color: #9B5C5C;
            margin-bottom: 8px;
        }

        .no-orders p {
            color: #777;
        }

        @media (max-width: 700px) {

            .order-history-bottom {
                grid-template-columns: 1fr;
            }

            .order-history-card {
                padding: 18px;
            }

        }

    </style>

</head>


<body class="profile-page">


    <!-- ================= NAVBAR ================= -->

    <nav class="profile-navbar">

        <div class="logo">
            CROCHET <span>✿</span>
        </div>

        <ul>

            <li>
                <a href="index.php">
                    Home
                </a>
            </li>

            <li>
                <a href="products.php">
                    Products
                </a>
            </li>

            <li>
                <a href="about.php">
                    About
                </a>
            </li>

            <li>
                <a href="contact.php">
                    Contact
                </a>
            </li>

            <li>
                <a href="profile.php" class="active">
                    Profile
                </a>
            </li>

            
        </ul>

    </nav>


    <!-- ================= PROFILE HEADER ================= -->

    <section class="profile-header">

        <div class="profile-heading">

            <p class="profile-small-title">
                MY ACCOUNT
            </p>

            <h1>
                My Profile <span>♡</span>
            </h1>

            <p>
                Welcome back,
                <?php echo htmlspecialchars($user["name"]); ?>!
            </p>

        </div>

    </section>


    <!-- ================= MAIN PROFILE ================= -->

    <main class="profile-container">


        <!-- ================= PERSONAL INFORMATION ================= -->

        <section class="profile-card personal-card">

            <div class="profile-avatar">
                👩🏻‍🦰
            </div>

            <div class="personal-info">

                <p class="card-label">
                    PERSONAL INFORMATION
                </p>

                <h2 id="profileName">
                    <?php
                    echo htmlspecialchars($user["name"]);
                    ?>
                </h2>


                <!-- EMAIL -->

                <div class="info-row">

                    <span class="info-icon">
                        ✉️
                    </span>

                    <div>

                        <small>
                            Email Address
                        </small>

                        <p id="profileEmail">
                            <?php
                            echo htmlspecialchars($user["email"]);
                            ?>
                        </p>

                    </div>

                </div>


                <!-- PHONE -->

                <div class="info-row">

                    <span class="info-icon">
                        📱
                    </span>

                    <div>

                        <small>
                            Phone Number
                        </small>

                        <p>
                            <?php
                            echo htmlspecialchars($user["phone"]);
                            ?>
                        </p>

                    </div>

                </div>


                <!-- GENDER -->

                <div class="info-row">

                    <span class="info-icon">
                        👤
                    </span>

                    <div>

                        <small>
                            Gender
                        </small>

                        <p>
                            <?php
                            echo htmlspecialchars($user["gender"]);
                            ?>
                        </p>

                    </div>

                </div>


                <!-- ADDRESS -->

                <div class="info-row">

                    <span class="info-icon">
                        🏠
                    </span>

                    <div>

                        <small>
                            Address
                        </small>

                        <p>
                            <?php
                            echo htmlspecialchars($user["address"]);
                            ?>
                        </p>

                    </div>

                </div>


                <!-- CITY / STATE / PINCODE -->

                <div class="info-row">

                    <span class="info-icon">
                        📍
                    </span>

                    <div>

                        <small>
                            Location
                        </small>

                        <p>

                            <?php
                            echo htmlspecialchars($user["city"]);
                            ?>,

                            <?php
                            echo htmlspecialchars($user["state"]);
                            ?>

                            -

                            <?php
                            echo htmlspecialchars($user["pincode"]);
                            ?>

                        </p>

                    </div>

                </div>

            </div>


            <div class="verified-badge">
                ✓ Member
            </div>

        </section>



        <!-- ================= ORDER SUMMARY ================= -->

        <section class="orders-section">

            <div class="section-heading">

                <div>

                    <p class="profile-small-title">
                        SHOPPING ACTIVITY
                    </p>

                    <h2>
                        My Orders 📦
                    </h2>

                </div>


                <a
                    href="products.php"
                    class="shop-btn"
                >
                    Continue Shopping →
                </a>

            </div>


            <div class="order-cards">


                <!-- TOTAL ORDERS -->

                <div class="order-stat orders-stat">

                    <div class="stat-icon">
                        🛍️
                    </div>

                    <div class="stat-content">

                        <span
                            class="stat-number"
                            id="totalOrders"
                        >
                            <?php
                            echo $totalOrders;
                            ?>
                        </span>

                        <span class="stat-label">
                            Orders
                        </span>

                    </div>

                </div>


                <!-- TOTAL SPENT -->

                <div class="order-stat spent-stat">

                    <div class="stat-icon">
                        💰
                    </div>

                    <div class="stat-content">

                        <span class="stat-number">

                            ₹<span id="totalSpent">

                                <?php
                                echo number_format(
                                    $totalSpent,
                                    2
                                );
                                ?>

                            </span>

                        </span>

                        <span class="stat-label">
                            Total Spent
                        </span>

                    </div>

                </div>


            </div>

        </section>



        <!-- ================= MY ORDER HISTORY ================= -->

        <section class="order-history-section">

            <div class="order-history-title">

                <p class="profile-small-title">
                    ORDER HISTORY
                </p>

                <h2>
                    Your Recent Orders 📦
                </h2>

            </div>


            <?php if (count($orders) > 0): ?>

                <div class="order-history-list">

                    <?php foreach ($orders as $order): ?>

                        <div class="order-history-card">


                            <div class="order-history-top">

                                <div>

                                    <div class="order-id">
                                        Order #<?php
                                        echo htmlspecialchars(
                                            $order["order_id"]
                                        );
                                        ?>
                                    </div>

                                    <div class="order-date">

                                        <?php
                                        echo date(
                                            "d M Y, h:i A",
                                            strtotime(
                                                $order["order_date"]
                                            )
                                        );
                                        ?>

                                    </div>

                                </div>


                              <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">

    <span class="order-status">
        <?php echo htmlspecialchars($order["status"]); ?>
    </span>

    <?php if ($order["status"] === "Confirmed"): ?>

       <?php if (in_array($order["status"], ["Confirmed", "Processing"], true)) { ?>

    <a
        href="cancel_order.php?order_id=<?php echo (int)$order["order_id"]; ?>"
        onclick="return confirm('Are you sure you want to cancel this order?');"
        style="
            display: inline-block;
            padding: 8px 16px;
            margin-top: 8px;
            border-radius: 20px;
            background: #f8d7da;
            color: #a94442;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            border: 1px solid #f1bfc3;
        "
    >
        Cancel Order
    </a>

<?php } ?>

    <?php endif; ?>

</div>

                            </div>


                            <div class="order-history-products">

                                <strong>
                                    Products:
                                </strong>

                               
                            </div>


                            <div class="order-history-bottom">


                                <div class="order-detail-box">

                                    <small>
                                        Total Items
                                    </small>

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $order["total_items"]
                                        );
                                        ?>
                                    </strong>

                                </div>


                                <div class="order-detail-box">

                                    <small>
                                        Payment Method
                                    </small>

                                    <strong>
                                       <?php
$productStmt = $conn->prepare(
    "SELECT p.name, oi.quantity
     FROM order_items oi
     LEFT JOIN products p ON oi.product_id = p.id
     WHERE oi.order_id = ?"
);

$productStmt->bind_param("i", $order["order_id"]);
$productStmt->execute();

$productResult = $productStmt->get_result();
$productNames = [];

while ($product = $productResult->fetch_assoc()) {
    $productNames[] =
        htmlspecialchars($product["name"] ?? "Product", ENT_QUOTES, "UTF-8")
        . " × " . (int)$product["quantity"];
}

$productStmt->close();

echo !empty($productNames)
    ? implode(", ", $productNames)
    : "No product details available";
?>
                                    </strong>

                                </div>


                                <div class="order-detail-box">

                                    <small>
                                        Total Amount
                                    </small>

                                    <strong>
                                        ₹<?php
                                        echo number_format(
                                            $order["total_price"],
                                            2
                                        );
                                        ?>
                                    </strong>

                                </div>


                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="no-orders">

                    <div class="no-orders-icon">
                        📦
                    </div>

                    <h3>
                        No Orders Yet
                    </h3>

                    <p>
                        You haven't placed any orders yet.
                    </p>

                </div>

            <?php endif; ?>

        </section>



        <!-- ================= QUICK ACTIONS ================= -->

        <section class="quick-section">

            <p class="profile-small-title">
                QUICK ACTIONS
            </p>

            <h2>
                What would you like to do?
            </h2>


            <div class="quick-grid">


                <a
                    href="products.php"
                    class="quick-card"
                >

                    <div class="quick-icon">
                        🧶
                    </div>

                    <div>

                        <h3>
                            Explore Products
                        </h3>

                        <p>
                            Discover handmade crochet items
                        </p>

                    </div>

                    <span class="arrow">
                        →
                    </span>

                </a>



                <a
                    href="cart.php"
                    class="quick-card"
                >

                    <div class="quick-icon">
                        🛒
                    </div>

                    <div>

                        <h3>
                            My Cart
                        </h3>

                        <p>
                            View your selected products
                        </p>

                    </div>

                    <span class="arrow">
                        →
                    </span>

                </a>



                <a
                    href="contact.php"
                    class="quick-card"
                >

                    <div class="quick-icon">
                        💌
                    </div>

                    <div>

                        <h3>
                            Contact Us
                        </h3>

                        <p>
                            We'd love to hear from you
                        </p>

                    </div>

                    <span class="arrow">
                        →
                    </span>

                </a>


            </div>

        </section>



        <!-- ================= LOGOUT ================= -->

        <div class="profile-logout-area">

            <a
                href="logout.php"
                class="profile-logout-btn"
            >
                Logout Account
                <span>↪</span>
            </a>

        </div>


    </main>



    <!-- ================= FOOTER ================= -->

    <footer class="profile-footer">

        <div class="footer-logo">
            CROCHET ✿
        </div>

        <p>
            Handmade with love 🧶
        </p>

        <small>
            © 2026 Crochet Craft. All rights reserved.
        </small>

    </footer>


</body>

</html>
```