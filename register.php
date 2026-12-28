<?php

require_once "../db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");
    $pincode = trim($_POST["pincode"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    /* ================= VALIDATION ================= */

    if (
        $name === "" ||
        $email === "" ||
        $phone === "" ||
        $gender === "" ||
        $address === "" ||
        $city === "" ||
        $state === "" ||
        $pincode === "" ||
        $password === "" ||
        $confirmPassword === ""
    ) {

        $message = "⚠️ Please fill all fields.";
        $messageType = "error";

    } elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/i", $email)) {

        $message = "⚠️ Please enter a valid Gmail address.";
        $messageType = "error";

    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {

        $message = "⚠️ Phone number must contain exactly 10 digits.";
        $messageType = "error";

    } elseif (!preg_match("/^[0-9]{6}$/", $pincode)) {

        $message = "⚠️ Pincode must contain exactly 6 digits.";
        $messageType = "error";

    } elseif (strlen($password) < 6) {

        $message = "⚠️ Password must be at least 6 characters.";
        $messageType = "error";

    } elseif ($password !== $confirmPassword) {

        $message = "⚠️ Password and Confirm Password must be the same.";
        $messageType = "error";

    } else {

        /* ================= CHECK EMAIL ================= */

        $checkEmail = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->store_result();

        if ($checkEmail->num_rows > 0) {

            $message = "⚠️ This Gmail is already registered.";
            $messageType = "error";

        } else {

            /* ================= HASH PASSWORD ================= */

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            /* ================= INSERT USER ================= */

            $stmt = $conn->prepare(
                "INSERT INTO users
                (name, email, phone, gender, address, city, state, pincode, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssssssss",
                $name,
                $email,
                $phone,
                $gender,
                $address,
                $city,
                $state,
                $pincode,
                $hashedPassword
            );

            if ($stmt->execute()) {

                $message = "✅ Account created successfully!";
                $messageType = "success";

                /* Clear form values after successful registration */
                $name = "";
                $email = "";
                $phone = "";
                $gender = "";
                $address = "";
                $city = "";
                $state = "";
                $pincode = "";

            } else {

                $message = "❌ Something went wrong. Please try again.";
                $messageType = "error";
            }

            $stmt->close();
        }

        $checkEmail->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create Account | Crochet Craft</title>

    <link rel="stylesheet"
          href="../css/style.css">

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
                <a href="contact.php">
                    Contact
                </a>
            </li>

            <li>
                <a href="login.php">
                    Login
                </a>
            </li>

        </ul>

    </nav>


    <!-- ================= REGISTER PAGE ================= -->

    <section class="register-page">

        <div class="register-box">

            <div class="register-icon">
                🧶
            </div>

            <p class="register-small-title">
                WELCOME TO CROCHET CRAFT
            </p>

            <h1>
                Create Your Account
            </h1>

            <p class="register-subtitle">
                Join us and discover beautiful handmade
                crochet creations.
            </p>


            <!-- ================= REGISTER FORM ================= -->

            <form method="POST"
                  action="register.php">


                <!-- FULL NAME -->

                <div class="input-group">

                    <label for="name">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        value="<?= htmlspecialchars($name ?? '') ?>"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="input-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your Gmail address"
                        value="<?= htmlspecialchars($email ?? '') ?>"
                        required
                    >

                </div>


                <!-- PHONE NUMBER -->

                <div class="input-group">

                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter 10-digit mobile number"
                        maxlength="10"
                        value="<?= htmlspecialchars($phone ?? '') ?>"
                        required
                    >

                </div>


                <!-- GENDER -->

                <div class="input-group">

                    <label for="gender">
                        Gender
                    </label>

                    <select
                        id="gender"
                        name="gender"
                        required
                    >

                        <option value="">
                            Select Gender
                        </option>

                        <option value="Female"
                            <?= (($gender ?? '') === 'Female') ? 'selected' : '' ?>>
                            Female
                        </option>

                        <option value="Male"
                            <?= (($gender ?? '') === 'Male') ? 'selected' : '' ?>>
                            Male
                        </option>

                        <option value="Other"
                            <?= (($gender ?? '') === 'Other') ? 'selected' : '' ?>>
                            Other
                        </option>

                    </select>

                </div>


                <!-- ADDRESS -->

                <div class="input-group">

                    <label for="address">
                        Address
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Enter your address"
                        rows="3"
                        required
                    ><?= htmlspecialchars($address ?? '') ?></textarea>

                </div>


                <!-- CITY -->

                <div class="input-group">

                    <label for="city">
                        City
                    </label>

                    <input
                        type="text"
                        id="city"
                        name="city"
                        placeholder="Enter your city"
                        value="<?= htmlspecialchars($city ?? '') ?>"
                        required
                    >

                </div>


                <!-- STATE -->

                <div class="input-group">

                    <label for="state">
                        State
                    </label>

                    <input
                        type="text"
                        id="state"
                        name="state"
                        placeholder="Enter your state"
                        value="<?= htmlspecialchars($state ?? '') ?>"
                        required
                    >

                </div>


                <!-- PINCODE -->

                <div class="input-group">

                    <label for="pincode">
                        Pincode
                    </label>

                    <input
                        type="text"
                        id="pincode"
                        name="pincode"
                        placeholder="Enter 6-digit pincode"
                        maxlength="6"
                        value="<?= htmlspecialchars($pincode ?? '') ?>"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div class="input-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        minlength="6"
                        required
                    >

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="input-group">

                    <label for="confirmPassword">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="confirmPassword"
                        name="confirmPassword"
                        placeholder="Confirm your password"
                        minlength="6"
                        required
                    >

                </div>


                <!-- MESSAGE -->

                <?php if ($message !== ""): ?>

                    <p
                        id="registerMessage"
                        style="
                            color: <?= $messageType === 'success'
                                ? '#4B8B5B'
                                : '#B00020' ?>;
                            font-weight: 600;
                            margin-top: 10px;
                        "
                    >
                        <?= htmlspecialchars($message) ?>
                    </p>

                <?php endif; ?>


                <!-- CREATE ACCOUNT BUTTON -->

                <button
                    type="submit"
                    class="register-button"
                >
                    Create Account
                </button>

            </form>


            <!-- LOGIN LINK -->

            <p class="login-link">

                Already have an account?

                <a href="login.php">
                    Login
                </a>

            </p>

        </div>

    </section>


</body>

</html>