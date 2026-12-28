<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cart | Crochet Craft</title>

    <link rel="stylesheet" href="../css/style.css">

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
                <a href="login.php">
                    Login
                </a>
            </li>


            <li>
                <a href="cart.php" class="active">
                    🛒 Cart
                    <span id="cartCount">0</span>
                </a>
            </li>

        </ul>

    </nav>



    <!-- ================= CART ================= -->

    <main class="cart-page">


        <h1>
            Your Crochet Cart 🧶
        </h1>


        <div class="cart-layout">


            <!-- JavaScript will show cart products here -->

            <section id="cartItems"></section>



            <!-- ================= CART SUMMARY ================= -->

            <aside id="cartSummary">


                <h2>
                    Cart Summary
                </h2>


                <p>

                    Total Items:

                    <span id="totalItems">
                        0
                    </span>

                </p>


                <p>

                    <strong>

                        Total: ₹<span id="totalPrice">0</span>

                    </strong>

                </p>


                <button
                    type="button"
                    class="checkout-btn">

                    Proceed to Checkout

                </button>


            </aside>


        </div>



        <!-- ================= EMPTY CART ================= -->

        <div id="emptyCart">


            <h2>
                Your cart is empty
            </h2>


            <p>
                Add something handmade with love 💕
            </p>


            <a
                href="products.php"
                class="explore-btn">

                Explore Products

            </a>


        </div>


    </main>



    <!-- ================= JAVASCRIPT ================= -->

    <script src="../js/script.js"></script>


</body>

</html>