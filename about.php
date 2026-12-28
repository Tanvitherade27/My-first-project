<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crochet Craft - About Us</title>

    <!-- Main CSS -->
    <link rel="stylesheet" href="../css/style.css">


    <!-- ================= ABOUT PAGE CSS ================= -->

    <style>

        /* ================= GENERAL ================= */

        .about-page {
            overflow-x: hidden;
        }


        /* ================= ABOUT HERO ================= */

        .about-hero {
            min-height: 520px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 70px;
            padding: 70px 8%;
        }


        .about-hero-text {
            flex: 1;
        }


        .about-hero-text .small-title {
            margin-bottom: 15px;
        }


        .about-hero-text h1 {
            font-size: 48px;
            line-height: 1.25;
            margin-bottom: 25px;
        }


        .about-hero-text .description {
            max-width: 600px;
            line-height: 1.8;
            margin-bottom: 15px;
        }


        .about-hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
        }


        .about-hero-image img {
            width: 100%;
            max-width: 430px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(183, 110, 121, 0.20);
        }


        /* ================= STORY SECTION ================= */

        .about-story {
            max-width: 950px;
            margin: 20px auto 70px;
            padding: 60px 50px;
            text-align: center;
            background: #fff;
            border-radius: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        }


        .about-story .small-title {
            margin-bottom: 12px;
        }


        .about-story h2 {
            margin-bottom: 25px;
        }


        .about-story p {
            max-width: 780px;
            margin: 15px auto;
            line-height: 1.9;
        }


        /* ================= WHY CHOOSE US ================= */

        .why-section {
            padding: 60px 8%;
            text-align: center;
        }


        .why-section .small-title {
            margin-bottom: 10px;
        }


        .why-section h2 {
            margin-bottom: 45px;
        }


        .why-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1100px;
            margin: auto;
        }


        .why-card {
            background: #fff;
            padding: 35px 25px;
            border-radius: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
            transition: transform 0.3s ease,
                        box-shadow 0.3s ease;
        }


        .why-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(183, 110, 121, 0.18);
        }


        .why-icon {
            font-size: 42px;
            margin-bottom: 15px;
        }


        .why-card h3 {
            margin-bottom: 12px;
        }


        .why-card p {
            line-height: 1.7;
        }


        /* ================= REVIEWS ================= */

        .reviews-section {
            padding: 80px 8%;
            text-align: center;
        }


        .reviews-section .small-title {
            margin-bottom: 10px;
        }


        .reviews-section h2 {
            margin-bottom: 10px;
        }


        .reviews-intro {
            margin-bottom: 45px;
            line-height: 1.7;
        }


        .reviews-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1100px;
            margin: auto;
        }


        .review-card {
            background: #fff;
            padding: 35px 28px;
            border-radius: 25px;
            text-align: left;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
            position: relative;
            transition: transform 0.3s ease;
        }


        .review-card:hover {
            transform: translateY(-7px);
        }


        .quote {
            font-size: 45px;
            line-height: 1;
            color: #B76E79;
            margin-bottom: 10px;
        }


        .stars {
            font-size: 20px;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }


        .review-text {
            line-height: 1.8;
            margin-bottom: 22px;
        }


        .reviewer {
            display: flex;
            align-items: center;
            gap: 12px;
        }


        .review-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #FFF0F0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }


        .reviewer h4 {
            margin: 0;
        }


        .reviewer span {
            font-size: 13px;
        }


        /* ================= RATING BANNER ================= */

        .rating-banner {
            max-width: 1000px;
            margin: 20px auto 80px;
            padding: 35px 30px;
            border-radius: 25px;
            text-align: center;
            background: #FFF0F0;
        }


        .rating-banner h2 {
            margin-bottom: 10px;
        }


        .big-stars {
            font-size: 28px;
            letter-spacing: 4px;
            margin-bottom: 10px;
        }


        .rating-banner p {
            margin: 0;
        }


        /* ================= CONTACT ================= */

        .about-contact {
            text-align: center;
            padding: 70px 20px;
        }


        .about-contact h2 {
            margin-bottom: 12px;
        }


        .about-contact p {
            line-height: 1.7;
        }


        .about-contact .main-button {
            display: inline-block;
            margin-top: 20px;
        }


        /* ================= MOBILE ================= */

        @media (max-width: 900px) {

            .about-hero {
                flex-direction: column;
                text-align: center;
                padding: 55px 25px;
            }


            .about-hero-text .description {
                margin-left: auto;
                margin-right: auto;
            }


            .about-hero-text h1 {
                font-size: 40px;
            }


            .about-hero-image img {
                max-width: 360px;
            }


            .why-container,
            .reviews-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

        }


        @media (max-width: 600px) {

            .about-hero-text h1 {
                font-size: 34px;
            }


            .about-story {
                margin: 20px;
                padding: 40px 22px;
            }


            .why-section,
            .reviews-section {
                padding-left: 20px;
                padding-right: 20px;
            }

        }

    </style>

</head>


<body class="about-page">


    <!-- ================= NAVBAR ================= -->

    <nav>

        <div class="logo">
            CROCHET <span>✿</span>
        </div>


        <ul>

            <!-- Home -->
            <li>
                <a href="index.php">
                    Home
                </a>
            </li>


            <!-- Products -->
            <li>
                <a href="products.php">
                    Products
                </a>
            </li>


            <!-- About -->
            <li>
                <a href="about.php">
                    About us
                </a>
            </li>


            <!-- Contact -->
            <li>
                <a href="contact.php">
                    Contact
                </a>
            </li>


            <!-- Profile -->
            <li>
                <a
                    href="profile.php"
                    id="authLink"
                    class="nav-login"
                >
                    Profile
                </a>
            </li>

        </ul>

    </nav>



    <!-- ================= ABOUT HERO ================= -->

    <section class="about-hero">


        <div class="about-hero-text">

            <p class="small-title">
                ABOUT CROCHET CRAFT
            </p>


            <h1>
                Made By Hand,<br>
                Made With Love ❤️
            </h1>


            <p class="description">
                Welcome to Crochet Craft, where creativity,
                handmade art and love come together.
            </p>


            <p class="description">
                We create beautiful crochet flowers, bags,
                keychains, toys and thoughtful handmade gifts.
            </p>

        </div>



        <div class="about-hero-image">

            <img
                src="../image/Crochet.jpg"
                alt="Handmade Crochet Craft"
            >

        </div>


    </section>



    <!-- ================= OUR STORY ================= -->

    <section class="about-story">


        <p class="small-title">
            OUR STORY
        </p>


        <h2>
            More Than Just Crochet 🧶
        </h2>


        <p>
            Crochet Craft is a handmade collection created
            with creativity, patience and love. Every product
            is carefully crafted to make it special and unique.
        </p>


        <p>
            From colourful flowers and stylish bags to cute
            keychains and soft toys, every piece is made with
            care and attention to detail.
        </p>


        <p>
            We believe handmade products are more than just
            products. Every stitch represents creativity,
            effort and emotions.
        </p>


    </section>



    <!-- ================= WHY CHOOSE US ================= -->

    <section class="why-section">


        <p class="small-title">
            WHY CHOOSE US
        </p>


        <h2>
            Made Special For You 💕
        </h2>


        <div class="why-container">


            <!-- Card 1 -->

            <div class="why-card">

                <div class="why-icon">
                    🧶
                </div>


                <h3>
                    100% Handmade
                </h3>


                <p>
                    Every product is carefully handmade
                    with patience and attention to detail.
                </p>

            </div>



            <!-- Card 2 -->

            <div class="why-card">

                <div class="why-icon">
                    🎨
                </div>


                <h3>
                    Unique Designs
                </h3>


                <p>
                    Creative crochet designs made to be
                    beautiful, useful and special.
                </p>

            </div>



            <!-- Card 3 -->

            <div class="why-card">

                <div class="why-icon">
                    ❤️
                </div>


                <h3>
                    Made With Love
                </h3>


                <p>
                    Every stitch is made with care,
                    passion and lots of love.
                </p>

            </div>


        </div>

    </section>



    <!-- ================= CUSTOMER REVIEWS ================= -->

    <section class="reviews-section">


        <p class="small-title">
            CUSTOMER REVIEWS
        </p>


        <h2>
            What Our Customers Say 💬
        </h2>


        <p class="reviews-intro">
            We love hearing from our customers.
            Here are some lovely words about our handmade products.
        </p>



        <div class="reviews-container">


            <!-- Review 1 -->

            <div class="review-card">


                <div class="quote">
                    “
                </div>


                <div class="stars">
                    ⭐⭐⭐⭐⭐
                </div>


                <p class="review-text">
                    The crochet flower was so beautiful!
                    The finishing was perfect and it looked
                    even better than I expected.
                </p>


                <div class="reviewer">

                    <div class="review-avatar">
                        👩
                    </div>


                    <div>
                        <h4>
                            Priya
                        </h4>

                        <span>
                            Happy Customer
                        </span>
                    </div>

                </div>


            </div>



            <!-- Review 2 -->

            <div class="review-card">


                <div class="quote">
                    “
                </div>


                <div class="stars">
                    ⭐⭐⭐⭐⭐
                </div>


                <p class="review-text">
                    I ordered a crochet bag as a gift.
                    It was cute, beautiful and very neatly
                    made. I loved it!
                </p>


                <div class="reviewer">

                    <div class="review-avatar">
                        👩
                    </div>


                    <div>
                        <h4>
                            Sneha
                        </h4>

                        <span>
                            Happy Customer
                        </span>
                    </div>

                </div>


            </div>



            <!-- Review 3 -->

            <div class="review-card">


                <div class="quote">
                    “
                </div>


                <div class="stars">
                    ⭐⭐⭐⭐⭐
                </div>


                <p class="review-text">
                    The teddy was adorable and very soft.
                    It made a lovely birthday gift.
                    Highly recommended!
                </p>


                <div class="reviewer">

                    <div class="review-avatar">
                        👩
                    </div>


                    <div>
                        <h4>
                            Ananya
                        </h4>

                        <span>
                            Happy Customer
                        </span>
                    </div>

                </div>


            </div>


        </div>


    </section>



    <!-- ================= RATING BANNER ================= -->

    <section class="rating-banner">


        <div class="big-stars">
            ⭐⭐⭐⭐⭐
        </div>


        <h2>
            Loved By Our Customers ❤️
        </h2>


        <p>
            Handmade with care, packed with love and
            created to make every moment special.
        </p>


    </section>



    <!-- ================= CONTACT ================= -->

    <section class="contact about-contact">


        <p class="small-title">
            GET IN TOUCH
        </p>


        <h2>
            Have a Question?
        </h2>


        <p>
            We would love to hear from you.
        </p>


        <a
            href="contact.php"
            class="main-button"
        >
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