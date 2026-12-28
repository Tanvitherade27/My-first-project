<?php

session_start();

require_once "../db.php";


/* =====================================================
   LOGIN CHECK
===================================================== */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


/* =====================================================
   GET LOGGED-IN USER DETAILS
===================================================== */

$userId = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT name, email, phone, address, city, state, pincode
    FROM users
    WHERE id = ?
");

$stmt->bind_param("i", $userId);

$stmt->execute();

$userResult = $stmt->get_result();

$user = $userResult->fetch_assoc();

$stmt->close();


if (!$user) {

    session_destroy();

    header("Location: login.php");
    exit;

}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Checkout | Crochet Craft</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>


<body>


    <!-- ================= NAVBAR ================= -->

    <nav>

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
                <a href="profile.php">
                    Profile
                </a>
            </li>


            <li>
                <a href="cart.php">
                    🛒 Cart
                    <span id="cartCount">0</span>
                </a>
            </li>

        </ul>

    </nav>



    <!-- ================= CHECKOUT PAGE ================= -->

    <main class="checkout-page">

        <div class="checkout-container">


            <!-- ================= CUSTOMER DETAILS ================= -->

            <section class="checkout-form">


                <h1>
                    Checkout 🧶
                </h1>


                <p class="checkout-subtitle">
                    Please enter your delivery details
                </p>



                <form id="checkoutForm">


                    <!-- Full Name -->

                    <div class="form-group">

                        <label for="fullName">
                            Full Name
                        </label>


                        <input
                            type="text"
                            id="fullName"
                            name="fullName"
                            placeholder="Enter your full name"
                            value="<?php echo htmlspecialchars($user['name']); ?>"
                            required
                        >

                    </div>



                    <!-- Mobile Number -->

                    <div class="form-group">

                        <label for="phone">
                            Mobile Number
                        </label>


                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="Enter 10-digit mobile number"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            value="<?php echo htmlspecialchars($user['phone']); ?>"
                            required
                        >


                        <small id="phoneMessage"></small>

                    </div>



                    <!-- Email -->

                    <div class="form-group">

                        <label for="checkoutEmail">
                            Email Address
                        </label>


                        <input
                            type="email"
                            id="checkoutEmail"
                            name="email"
                            placeholder="example@gmail.com"
                            pattern="[a-zA-Z0-9._%+-]+@gmail\.com"
                            title="Please enter a valid Gmail address ending with @gmail.com"
                            value="<?php echo htmlspecialchars($user['email']); ?>"
                            required
                        >

                    </div>



                    <!-- Address -->

                    <div class="form-group">

                        <label for="address">
                            Delivery Address
                        </label>


                        <textarea
                            id="address"
                            name="address"
                            rows="4"
                            placeholder="House No., Street, Area..."
                            required
                        ><?php echo htmlspecialchars($user['address']); ?></textarea>

                    </div>



                    <!-- City + Pincode -->

                    <div class="checkout-row">


                        <!-- City -->

                        <div class="form-group">

                            <label for="city">
                                City
                            </label>


                            <input
                                type="text"
                                id="city"
                                name="city"
                                placeholder="Enter city"
                                value="<?php echo htmlspecialchars($user['city']); ?>"
                                required
                            >

                        </div>



                        <!-- Pincode -->

                        <div class="form-group">

                            <label for="pincode">
                                Pincode
                            </label>


                            <input
                                type="text"
                                id="pincode"
                                name="pincode"
                                placeholder="6-digit pincode"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                value="<?php echo htmlspecialchars($user['pincode']); ?>"
                                required
                            >

                        </div>


                    </div>



                    <!-- State -->

                    <div class="form-group">

                        <label for="state">
                            State
                        </label>


                        <select
                            id="state"
                            name="state"
                            required
                        >

                            <option value="">
                                Select State
                            </option>


                            <option
                                value="Maharashtra"
                                <?php if ($user['state'] == 'Maharashtra') echo 'selected'; ?>
                            >
                                Maharashtra
                            </option>


                            <option
                                value="Gujarat"
                                <?php if ($user['state'] == 'Gujarat') echo 'selected'; ?>
                            >
                                Gujarat
                            </option>


                            <option
                                value="Karnataka"
                                <?php if ($user['state'] == 'Karnataka') echo 'selected'; ?>
                            >
                                Karnataka
                            </option>


                            <option
                                value="Delhi"
                                <?php if ($user['state'] == 'Delhi') echo 'selected'; ?>
                            >
                                Delhi
                            </option>


                            <option
                                value="Tamil Nadu"
                                <?php if ($user['state'] == 'Tamil Nadu') echo 'selected'; ?>
                            >
                                Tamil Nadu
                            </option>


                            <option
                                value="Telangana"
                                <?php if ($user['state'] == 'Telangana') echo 'selected'; ?>
                            >
                                Telangana
                            </option>


                            <option
                                value="West Bengal"
                                <?php if ($user['state'] == 'West Bengal') echo 'selected'; ?>
                            >
                                West Bengal
                            </option>


                            <option
                                value="Other"
                                <?php if ($user['state'] == 'Other') echo 'selected'; ?>
                            >
                                Other
                            </option>


                        </select>

                    </div>



                    <!-- Payment -->

                    <div class="form-group">

                        <label for="paymentMethod">
                            Payment Method
                        </label>


                        <select
                            id="paymentMethod"
                            name="paymentMethod"
                            required
                        >

                            <option value="">
                                Select Payment Method
                            </option>


                            <option value="Cash on Delivery">
                                Cash on Delivery
                            </option>


                            <option value="Online Payment">
                                Online Payment
                            </option>

                        </select>

                    </div>

<!-- Online Payment QR Section -->
<div id="qrPaymentSection" style="
    display: none;
    margin-top: 20px;
    padding: 20px;
    background: #fff7f5;
    border: 1px solid #e8c5ca;
    border-radius: 15px;
    text-align: center;
">

    <h3 style="color: #9b5c5c;">
        Scan & Pay
    </h3>

    <p>
        Scan this QR code using your UPI app to make payment.
    </p>

    <img
    src="../image/upi-qr.jpeg"
    alt="UPI Payment QR Code"
    width="220"
>

    <p style="margin-top: 12px; color: #9b5c5c;">
        Use PhonePe, Google Pay or another UPI app.
    </p>

    <p style="font-size: 13px; color: #8a5555;">
        Please complete payment before placing your order.
    </p>

</div>




                    <!-- Message -->

                    <p id="checkoutMessage"></p>



                    <!-- Place Order -->

                    <button
                        type="submit"
                        class="place-order-btn"
                    >
                        Place Order 💕
                    </button>



                    <!-- Back to Cart -->

                    <a
                        href="cart.php"
                        class="back-cart"
                    >
                        ← Back to Cart
                    </a>


                </form>


            </section>



            <!-- ================= ORDER SUMMARY ================= -->

            <aside class="checkout-summary">


                <h2>
                    Order Summary
                </h2>


                <div id="checkoutItems">

                    <!-- JavaScript will add products -->

                </div>



                <hr>



                <div class="summary-row">

                    <span>
                        Total Items
                    </span>


                    <strong id="checkoutTotalItems">
                        0
                    </strong>

                </div>



                <div class="summary-row total-row">

                    <span>
                        Total
                    </span>


                    <strong>

                        ₹<span id="checkoutTotalPrice">
                            0
                        </span>

                    </strong>

                </div>


            </aside>


        </div>

    </main>



    <!-- ================= JAVASCRIPT ================= -->
  
<script>
document.addEventListener("DOMContentLoaded", function () {
    const paymentMethod = document.getElementById("paymentMethod");
    const qrSection = document.getElementById("qrPaymentSection");

    if (!paymentMethod || !qrSection) return;

    function toggleQRSection() {
        qrSection.style.display =
            paymentMethod.value === "Online Payment"
                ? "block"
                : "none";
    }

    paymentMethod.addEventListener("change", toggleQRSection);

    toggleQRSection();
});
</script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="../js/script.js"></script>


</body>

</html>