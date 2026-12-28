
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us | Crochet Craft</title>

    <!-- Main CSS -->
    <link rel="stylesheet" href="../css/style.css">


    <style>

        /* =====================================
           CONTACT PAGE
        ===================================== */

        .contact-page {
            background: #fff7f5;
            min-height: 100vh;
            padding-bottom: 70px;
        }


        /* =====================================
           HERO
        ===================================== */

        .contact-hero {
            text-align: center;
            padding: 70px 20px 65px;
            background: linear-gradient(135deg, #fff1ef, #f9e4e1);
        }


        .contact-hero .small-title {
            color: #b76e79;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 3px;
            margin: 0 0 12px;
        }


        .contact-hero h1 {
            font-family: Georgia, "Times New Roman", serif;
            color: #6f4d52;
            font-size: 48px;
            margin: 0 0 15px;
        }


        .contact-hero > p:last-child {
            max-width: 680px;
            margin: auto;
            color: #666;
            font-size: 16px;
            line-height: 1.7;
        }


        /* =====================================
           CONTACT INFORMATION
        ===================================== */

        .contact-info-card {
            width: 88%;
            max-width: 1050px;
            margin: -30px auto 35px;
            padding: 45px;
            box-sizing: border-box;
            background: #ffffff;
            border-radius: 25px;
            border: 1px solid #f0dada;
            box-shadow: 0 12px 35px rgba(100, 70, 70, 0.10);
        }


        .contact-info-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
        }


        .contact-info-heading .small-title {
            color: #b76e79;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 3px;
            margin: 0 0 10px;
        }


        .contact-info-heading h2 {
            font-family: Georgia, "Times New Roman", serif;
            color: #6f4d52;
            font-size: 32px;
            margin: 0 0 12px;
        }


        .contact-info-heading > p:last-child {
            color: #777;
            font-size: 15px;
            line-height: 1.7;
            margin: 0;
        }


        /* =====================================
           CONTACT DETAILS
        ===================================== */

        .contact-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 35px;
        }


        .contact-detail {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            background: #fff7f5;
            border: 1px solid #f1dddd;
            border-radius: 16px;
            box-sizing: border-box;
            transition: 0.3s ease;
        }


        .contact-detail:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(183, 110, 121, 0.12);
        }


        .contact-icon {
            width: 52px;
            height: 52px;
            min-width: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffe9e8;
            border-radius: 50%;
            font-size: 23px;
        }


        .contact-detail h3 {
            color: #6f4d52;
            font-size: 16px;
            margin: 0 0 5px;
        }


        .contact-detail p {
            color: #777;
            font-size: 13px;
            margin: 0;
            line-height: 1.5;
            word-break: break-word;
        }


        /* =====================================
           SOCIAL BUTTONS
        ===================================== */

        .social-contact {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }


        .social-contact a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 23px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s ease;
        }


        .whatsapp-btn {
            background: #e8f7ed;
            color: #258b4b;
            border: 1px solid #bfe5cb;
        }


        .instagram-btn {
            background: #fbeaf2;
            color: #b44f78;
            border: 1px solid #edc5d6;
        }


        .whatsapp-btn:hover,
        .instagram-btn:hover {
            color: white;
            transform: translateY(-3px);
        }


        .whatsapp-btn:hover {
            background: #258b4b;
        }


        .instagram-btn:hover {
            background: #b44f78;
        }


        /* =====================================
           CONTACT FORM
        ===================================== */

        .contact-form-card {
            width: 88%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 50px;
            box-sizing: border-box;
            background: #ffffff;
            border-radius: 25px;
            border: 1px solid #f0dada;
            box-shadow: 0 12px 35px rgba(100, 70, 70, 0.10);
        }


        .form-heading {
            text-align: center;
            margin-bottom: 35px;
        }


        .form-heading .small-title {
            color: #b76e79;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 3px;
            margin: 0 0 10px;
        }


        .form-heading h2 {
            font-family: Georgia, "Times New Roman", serif;
            color: #6f4d52;
            font-size: 36px;
            margin: 0 0 10px;
        }


        .form-heading p:last-child {
            color: #777;
            font-size: 15px;
            margin: 0;
        }


        /* =====================================
           FORM ROW
        ===================================== */

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 5px;
        }


        /* =====================================
           FORM GROUP
        ===================================== */

        .contact-form-card .form-group {
            display: flex;
            flex-direction: column;
            width: 100%;
            margin-bottom: 22px;
        }


        .contact-form-card .form-group label {
            display: block;
            color: #594447;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 8px;
        }


        /* =====================================
           INPUTS
        ===================================== */

        .contact-form-card .form-group input,
        .contact-form-card .form-group textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 14px 16px;
            border: 1.5px solid #e4c7cb;
            border-radius: 12px;
            background: #fffafa;
            color: #4a3a3a;
            font-size: 14px;
            font-family: Arial, sans-serif;
            outline: none;
            transition: 0.3s ease;
        }


        .contact-form-card .form-group input {
            height: 50px;
        }


        .contact-form-card .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }


        .contact-form-card .form-group input::placeholder,
        .contact-form-card .form-group textarea::placeholder {
            color: #aaa;
        }


        /* =====================================
           INPUT FOCUS
        ===================================== */

        .contact-form-card .form-group input:focus,
        .contact-form-card .form-group textarea:focus {
            border-color: #b76e79;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(183, 110, 121, 0.10);
        }


        /* =====================================
           VALIDATION
        ===================================== */

        .contact-form-card .form-group small {
            display: block;
            margin-top: 5px;
            font-size: 12px;
        }


        /* =====================================
           SEND BUTTON
        ===================================== */

        .send-message-btn {
            display: block;
            width: 220px;
            margin: 5px auto 0;
            padding: 14px 20px;
            border: none;
            border-radius: 30px;
            background: #b76e79;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 7px 18px rgba(183, 110, 121, 0.20);
        }


        .send-message-btn:hover {
            background: #8f5962;
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(183, 110, 121, 0.25);
        }


        #contactMessage {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            font-weight: bold;
        }


        /* =====================================
           MOBILE
        ===================================== */

        @media (max-width: 800px) {

            .contact-hero {
                padding: 55px 20px 50px;
            }


            .contact-hero h1 {
                font-size: 36px;
            }


            .contact-info-card,
            .contact-form-card {
                width: 92%;
                padding: 30px 22px;
            }


            .contact-details {
                grid-template-columns: 1fr;
            }


            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }


            .social-contact {
                flex-direction: column;
            }


            .social-contact a {
                width: 100%;
                box-sizing: border-box;
            }


            .form-heading h2 {
                font-size: 30px;
            }


            .send-message-btn {
                width: 100%;
            }

        }


        @media (max-width: 450px) {

            .contact-hero h1 {
                font-size: 30px;
            }


            .contact-info-heading h2 {
                font-size: 26px;
            }


            .contact-form-card {
                padding: 25px 18px;
            }


            .contact-detail {
                align-items: flex-start;
            }

        }

    </style>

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
                    About us
                </a>
            </li>


            <li>
                <a href="contact.php" class="active">
                    Contact
                </a>
            </li>


            <li>
                <a href="profile.php">
                    profile
                </a>
            </li>

        </ul>

    </nav>



    <!-- ================= CONTACT PAGE ================= -->

    <section class="contact-page">


        <!-- HERO -->

        <div class="contact-hero">

            <p class="small-title">
                WE'D LOVE TO HEAR FROM YOU
            </p>


            <h1>
                Let's Get In Touch 💕
            </h1>


            <p>
                Have a question about our crochet products,
                need help with an order, or want a custom
                creation? We are here to help.
            </p>

        </div>



        <!-- ================= CONTACT INFORMATION ================= -->

        <div class="contact-info-card">


            <div class="contact-info-heading">

                <p class="small-title">
                    CONTACT US
                </p>


                <h2>
                    We'd Love To Hear From You 🧶
                </h2>


                <p>
                    Whether you have a question about a product,
                    want to place a custom order, or simply want
                    to share your feedback, feel free to contact us.
                </p>

            </div>



            <!-- CONTACT DETAILS -->

            <div class="contact-details">


                <!-- LOCATION -->

                <div class="contact-detail">

                    <div class="contact-icon">
                        📍
                    </div>


                    <div>

                        <h3>
                            Our Location
                        </h3>


                        <p>
                            Mumbai, Maharashtra, India
                        </p>

                    </div>

                </div>



                <!-- PHONE -->

                <div class="contact-detail">

                    <div class="contact-icon">
                        📞
                    </div>


                    <div>

                        <h3>
                            Phone
                        </h3>


                        <p>
                            +91 8369465383
                        </p>

                    </div>

                </div>



                <!-- EMAIL -->

                <div class="contact-detail">

                    <div class="contact-icon">
                        📧
                    </div>


                    <div>

                        <h3>
                            Email
                        </h3>


                        <p>
                            guravtanvi2008@gmail.com
                        </p>

                    </div>

                </div>


            </div>



            <!-- SOCIAL BUTTONS -->

            <div class="social-contact">


                <a
                    href="https://wa.me/918369465383"
                    target="_blank"
                    class="whatsapp-btn"
                >
                    💬 Chat on WhatsApp
                </a>


                <a
                    href="https://www.instagram.com/knotsandhooks_/"
                    target="_blank"
                    class="instagram-btn"
                >
                    📷 Follow on Instagram
                </a>


            </div>


        </div>



        <!-- ================= CONTACT FORM ================= -->

        <div class="contact-form-card">


            <div class="form-heading">

                <p class="small-title">
                    SEND US A MESSAGE
                </p>


                <h2>
                    Let's Talk 💌
                </h2>


                <p>
                    Fill in the details below and we'll get back
                    to you soon.
                </p>

            </div>



            <form id="contactForm">


                <!-- NAME + EMAIL -->

                <div class="form-row">


                    <div class="form-group">

                        <label for="fullName">
                            Full Name
                        </label>


                        <input
                            type="text"
                            id="fullName"
                            placeholder="Enter your full name"
                            required
                        >

                    </div>



                    <div class="form-group">

                        <label for="contactEmail">
                            Email Address
                        </label>


                        <input
                            type="email"
                            id="contactEmail"
                            placeholder="Enter your Gmail address"
                            required
                        >


                        <small id="contactEmailMessage"></small>

                    </div>


                </div>



                <!-- PHONE + SUBJECT -->

                <div class="form-row">


                    <div class="form-group">

                        <label for="phone">
                            Phone Number
                        </label>


                        <input
                            type="tel"
                            id="phone"
                            placeholder="Enter 10-digit mobile number"
                            maxlength="10"
                            inputmode="numeric"
                            required
                        >


                        <small id="phoneMessage"></small>

                    </div>



                    <div class="form-group">

                        <label for="subject">
                            Subject
                        </label>


                        <input
                            type="text"
                            id="subject"
                            placeholder="What would you like to ask?"
                            required
                        >

                    </div>


                </div>



                <!-- MESSAGE -->

                <div class="form-group">

                    <label for="message">
                        Your Message
                    </label>


                    <textarea
                        id="message"
                        rows="6"
                        placeholder="Write your message here..."
                        required
                    ></textarea>

                </div>



                <!-- BUTTON -->

                <button
                    type="submit"
                    class="send-message-btn"
                >
                    Send Message 💌
                </button>


                <p id="contactMessage"></p>


            </form>


        </div>


    </section>



    <!-- ================= FOOTER ================= -->

    <footer>

        <p>
            © 2026 Crochet Craft | Handmade with Love 💕
        </p>

    </footer>



    <!-- ================= JAVASCRIPT ================= -->

    <script src="../js/script.js"></script>


    <script>

        const contactForm =
            document.getElementById("contactForm");

        const emailInput =
            document.getElementById("contactEmail");

        const emailMessage =
            document.getElementById("contactEmailMessage");

        const phoneInput =
            document.getElementById("phone");

        const phoneMessage =
            document.getElementById("phoneMessage");

        const contactMessage =
            document.getElementById("contactMessage");


        /* =====================================
           EMAIL VALIDATION
           ONLY @gmail.com ALLOWED
        ===================================== */

        emailInput.addEventListener("input", function () {

            const email =
                emailInput.value.trim();


            if (email === "") {

                emailMessage.innerText = "";

                return;

            }


            const gmailPattern =
                /^[A-Za-z0-9._%+-]+@gmail\.com$/;


            if (gmailPattern.test(email)) {

                emailMessage.innerText =
                    "✓ Valid Gmail address";

                emailMessage.style.color =
                    "#4B8B5B";

            } else {

                emailMessage.innerText =
                    "⚠️ Please enter a valid @gmail.com address.";

                emailMessage.style.color =
                    "#B00020";

            }

        });



        /* =====================================
           PHONE VALIDATION
           ONLY NUMBERS ALLOWED
        ===================================== */

        phoneInput.addEventListener("input", function () {

            phoneInput.value =
                phoneInput.value.replace(/[^0-9]/g, "");


            const phone =
                phoneInput.value;


            if (phone === "") {

                phoneMessage.innerText = "";

            } else if (phone.length === 10) {

                phoneMessage.innerText =
                    "✓ Valid phone number";

                phoneMessage.style.color =
                    "#4B8B5B";

            } else {

                phoneMessage.innerText =
                    "⚠️ Phone number must contain 10 digits.";

                phoneMessage.style.color =
                    "#B00020";

            }

        });



        /* =====================================
           FORM SUBMIT
        ===================================== */

        contactForm.addEventListener("submit", function (event) {

            event.preventDefault();


            const email =
                emailInput.value.trim();

            const phone =
                phoneInput.value.trim();


            /* Gmail validation */

            const gmailPattern =
                /^[A-Za-z0-9._%+-]+@gmail\.com$/;


            if (!gmailPattern.test(email)) {

                emailMessage.innerText =
                    "⚠️ Please enter a valid @gmail.com address.";

                emailMessage.style.color =
                    "#B00020";

                emailInput.focus();

                return;

            }


            /* Phone validation */

            if (!/^[0-9]{10}$/.test(phone)) {

                phoneMessage.innerText =
                    "⚠️ Please enter exactly 10 digits.";

                phoneMessage.style.color =
                    "#B00020";

                phoneInput.focus();

                return;

            }


            /* SUCCESS MESSAGE */

            contactMessage.innerText =
                "✅ Message Sent Successfully! 💌";

            contactMessage.style.color =
                "#4B8B5B";


            /* Clear form */

            contactForm.reset();

            emailMessage.innerText = "";

            phoneMessage.innerText = "";

        });

    </script>


</body>

</html>
```