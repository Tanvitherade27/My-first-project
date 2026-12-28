<?php

require_once "../db.php";

/* =====================================================
   GET PRODUCTS FROM DATABASE
===================================================== */

$sql = "SELECT * FROM products ORDER BY id ASC";
$result = $conn->query($sql);

if (!$result) {
    die("Products query failed: " . $conn->error);
}


/* =====================================================
   IMAGE MAP
   Database image names are mapped to existing image files
===================================================== */

$imageMap = [
    "Handmade Flower"      => "flower.jpg",
    "Pink Lily"            => "PinkLily.jpg",
    "Red Lily"             => "redlily.jpg",
    "Crochet Rose"         => "rose.jpg",
    "Crochet Sunflower"    => "sunflower.jpg",

    "Mini Teddy Bear"      => "MiniTeddyBear.jpg",
    "Mr Bean Teddy"        => "MrBeanTeddy.jpg",
    "Cute Teddy Bear"      => "CuteTeddyBear.jpg",

    "Seashell Bag"         => "seashellbag.jpg",
    "Lily Bag"             => "Lilybag.jpg",

    "Sunflower Keychain"   => "sunshinekeychain.jpg",
    "Strawberry Keychain"  => "Strawberrykeychain.jpg"
];


/* =====================================================
   CATEGORY DISPLAY NAME
===================================================== */

$categoryNames = [
    "flowers"   => "Crochet Flowers",
    "bags"      => "Crochet Bags",
    "teddy"     => "Crochet Toys",
    "keychains" => "Crochet Keychains"
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | Crochet Craft</title>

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
                <a href="products.php" class="active">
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
                <a href="cart.php">
                    🛒 Cart
                    <span id="cartCount">0</span>
                </a>
            </li>

        </ul>

    </nav>



    <!-- ================= PRODUCTS HERO ================= -->

    <section class="products-hero">

        <p class="small-title">
            HANDMADE WITH LOVE
        </p>


        <h1>
            Our Crochet Collection 🧶
        </h1>


        <p>
            Discover beautiful handmade crochet products
            created with care, creativity and love.
        </p>

    </section>



    <!-- ================= CATEGORIES ================= -->

    <section class="category-section" id="categories">

        <p class="small-title">
            EXPLORE OUR COLLECTION
        </p>


        <h2>
            Shop By Category
        </h2>


        <div class="category-buttons">


            <!-- ALL -->

            <button
                type="button"
                class="category-btn active"
                data-category="all">

                All

            </button>



            <!-- FLOWERS -->

            <button
                type="button"
                class="category-btn"
                data-category="flowers">

                🌸 Flowers

            </button>



            <!-- BAGS -->

            <button
                type="button"
                class="category-btn"
                data-category="bags">

                👜 Bags

            </button>



            <!-- TEDDY -->

            <button
                type="button"
                class="category-btn"
                data-category="teddy">

                🧸 Teddy

            </button>



            <!-- KEYCHAINS -->

            <button
                type="button"
                class="category-btn"
                data-category="keychains">

                🔑 Keychains

            </button>


        </div>

    </section>



    <!-- ================= PRODUCTS ================= -->

    <section class="products-section">

        <div class="product-container">


            <?php

            /* =================================================
               DISPLAY PRODUCTS FROM DATABASE
            ================================================= */

            if ($result->num_rows > 0):

                while ($product = $result->fetch_assoc()):

                    $productName = $product["name"];

                    $category = strtolower($product["category"]);

                    $price = $product["price"];

                    $makingCost = $product["making_cost"];

                    $description = $product["description"];


                    /*
                       Use existing image filename if available.
                       Otherwise use database image field.
                    */

                    if (isset($imageMap[$productName])) {

                        $image = $imageMap[$productName];

                    } else {

                        $image = $product["image"];

                    }


                    /*
                       Category display name
                    */

                    if (isset($categoryNames[$category])) {

                        $categoryDisplay = $categoryNames[$category];

                    } else {

                        $categoryDisplay = "Crochet Products";

                    }

            ?>


                <!-- ================= PRODUCT CARD ================= -->

                <div
                    class="product-card"
                    data-category="<?php echo htmlspecialchars($category); ?>"
                    data-making-cost="<?php echo htmlspecialchars($makingCost); ?>"
                    data-product-id="<?php echo htmlspecialchars($product['id']); ?>">


                    <img
                        src="../image/<?php echo htmlspecialchars($image); ?>"
                        alt="<?php echo htmlspecialchars($productName); ?>">


                    <div class="product-info">


                        <span class="category">

                            <?php echo htmlspecialchars($categoryDisplay); ?>

                        </span>



                        <h3>

                            <?php echo htmlspecialchars($productName); ?>

                        </h3>



                        <p>

                            <?php echo htmlspecialchars($description); ?>

                        </p>



                        <div class="product-bottom">


                            <h4>

                                ₹<?php echo number_format($price, 0); ?>

                            </h4>



                            <button
                                type="button"
                                class="add-cart-btn">

                                Add to Cart

                            </button>


                        </div>



                        <div class="quantity-control">


                            <button
                                type="button"
                                class="minus-btn">

                                −

                            </button>



                            <span class="quantity">

                                0

                            </span>



                            <button
                                type="button"
                                class="plus-btn">

                                +

                            </button>


                        </div>



                        <p class="added-message"></p>


                    </div>


                </div>


            <?php

                endwhile;

            else:

            ?>

                <!-- ================= NO PRODUCTS ================= -->

                <p style="text-align:center; width:100%;">

                    No products available.

                </p>


            <?php

            endif;

            ?>


        </div>

    </section>



    <!-- ================= JAVASCRIPT ================= -->

    <script src="../js/script.js"></script>


</body>

</html>