<?php
session_start();

echo "<!-- User ID: " . ($_SESSION["user_id"] ?? "NOT LOGGED IN") . " -->";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crochet Craft - Home</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">

</head>


<body>


    <!-- ================= NAVBAR ================= -->

    <nav>

        <div class="logo">
            CROCHET <span>✿</span>
        </div>


        <ul>

            <!-- Home -->
            <li>
                <a href="index.php">Home</a>
            </li>


            <!-- Products -->
            <li>
                <a href="products.php">Products</a>
            </li>


            <!-- About Us -->
            <li>
                <a href="about.php">About us</a>
            </li>


            <!-- Contact -->
            <li>
                <a href="contact.php">Contact</a>
            </li>

<!-- Login / Profile -->
<li>
    <?php if (isset($_SESSION["user_id"])): ?>
        <a href="profile.php" id="authLink" class="nav-login">
            Profile
        </a>
    <?php else: ?>
        <a href="login.php" id="authLink" class="nav-login">
            Login
        </a>
    <?php endif; ?>
</li>

        </ul>

    </nav>



    <!-- ================= HERO SECTION ================= -->

    <section class="hero">


        <div class="text">


            <p class="small-title">
                HANDMADE WITH LOVE
            </p>


            <h1>
                Handmade<br>
                With Love 🧶
            </h1>


            <p class="description">
                Discover beautiful handmade crochet flowers,
                bags, keychains and gifts made with love.
            </p>


            <!-- Explore Products -->
            <a href="products.php" class="explore-btn">
                Explore Collection
            </a>


        </div>



        <div class="hero-image">

            <img
                src="../image/Crochet.jpg"
                alt="Handmade Crochet"
            >

        </div>


    </section>



    <!-- ================= FEATURES ================= -->

    <section class="features">


        <!-- Handmade -->

        <div class="box">

            <div class="feature-icon">
                🧶
            </div>


            <h3>
                Handmade
            </h3>


            <p>
                Every product is handmade with care and love.
            </p>

        </div>



        <!-- Unique -->

        <div class="box">

            <div class="feature-icon">
                ❤️
            </div>


            <h3>
                Unique
            </h3>


            <p>
                Beautiful and creative crochet designs.
            </p>

        </div>



        <!-- Gift -->

        <div class="box">

            <div class="feature-icon">
                🎁
            </div>


            <h3>
                Gift Items
            </h3>


            <p>
                Perfect handmade gifts for everyone.
            </p>

        </div>


    </section>



    <!-- ================= OUR COLLECTION ================= -->

    <section class="products">


        <p class="small-title">
            OUR COLLECTION
        </p>


        <h2>
            Our Handmade Collection
        </h2>


        <p class="section-text">
            Explore our beautiful handmade crochet products.
        </p>



        <div class="product-container">


            <!-- ================= FLOWER ================= -->

            <div class="product-card">


                <div class="product-image">

                    <img
                        src="../image/crochetflower.jpg"
                        alt="Crochet Flower"
                    >

                </div>


                <div class="product-info">


                    <p class="category">
                        FLOWERS
                    </p>


                    <h3>
                        Crochet Flower
                    </h3>


                    <p>
                        Beautiful handmade crochet flower
                        created with care and creativity.
                    </p>


                </div>


            </div>



            <!-- ================= BAG ================= -->

            <div class="product-card">


                <div class="product-image">

                    <img
                        src="../image/crochetbag.jpg"
                        alt="Crochet Bag"
                    >

                </div>


                <div class="product-info">


                    <p class="category">
                        BAGS
                    </p>


                    <h3>
                        Crochet Bag
                    </h3>


                    <p>
                        Stylish handmade crochet bag,
                        perfect for everyday use.
                    </p>


                </div>


            </div>



            <!-- ================= KEYCHAIN ================= -->

            <div class="product-card">


                <div class="product-image">

                    <img
                        src="../image/crochetkeychain.jpg"
                        alt="Crochet Keychain"
                    >

                </div>


                <div class="product-info">


                    <p class="category">
                        KEYCHAINS
                    </p>


                    <h3>
                        Crochet Keychain
                    </h3>


                    <p>
                        Cute handmade crochet keychain,
                        perfect for gifting.
                    </p>


                </div>


            </div>



            <!-- ================= TEDDY ================= -->

            <div class="product-card">


                <div class="product-image">

                    <img
                        src="../image/crochetteddy.jpg"
                        alt="Crochet Teddy"
                    >

                </div>


                <div class="product-info">


                    <p class="category">
                        TOYS
                    </p>


                    <h3>
                        Crochet Teddy
                    </h3>


                    <p>
                        Soft and cute handmade crochet teddy,
                        perfect as a lovely gift.
                    </p>


                </div>


            </div>


        </div>


    </section>



    <!-- ================= CONTACT SECTION ================= -->

    <section class="contact">


        <p class="small-title">
            GET IN TOUCH
        </p>


        <h2>
            Have a Question?
        </h2>


        <p>
            We would love to hear from you.
        </p>


        <a href="contact.php" class="main-button">
            Contact Us
        </a>


    </section>



    <!-- ================= FOOTER ================= -->

    <footer>


        <div class="footer-logo">
            CROCHET ✿
        </div>


        <p>
            Handmade products made with love.
        </p>


    </footer>


    <!-- JavaScript -->
    <script src="../js/script.js"></script>


</body>

</html>