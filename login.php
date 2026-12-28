<?php

session_start();

require_once "../db.php";



$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // ================= VALIDATION =================

    if ($email === "" || $password === "") {

        $message = "⚠️ Please enter your email and password.";
        $messageType = "error";

    } elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/i", $email)) {

        $message = "⚠️ Please enter a valid Gmail address.";
        $messageType = "error";

    } else {

        // ================= FIND USER =================

        $stmt = $conn->prepare(
            "SELECT id, name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // ================= CHECK PASSWORD =================

            if (password_verify($password, $user["password"])) {

                // ================= CREATE SESSION =================

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];

                // Login successful
                header("Location: index.php");
                exit;

            } else {

                $message = "❌ Incorrect password.";
                $messageType = "error";
            }

        } else {

            $message = "❌ No account found with this Gmail.";
            $messageType = "error";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - Crochet Craft</title>

    <link rel="stylesheet"
          href="../css/style.css">

</head>

<body class="login-page">

    <!-- LOGIN CONTAINER -->

    <div class="login-container">

        <!-- LEFT SIDE -->

        <div class="login-image">

            <img
                src="../image/Crochet.jpg"
                alt="Crochet Craft"
            >

            <div class="login-image-text">

                <h1>
                    Handmade<br>
                    With Love 🧶
                </h1>

                <p>
                    Welcome back to Crochet Craft.
                    Discover beautiful handmade products
                    created with love.
                </p>

            </div>

        </div>


        <!-- RIGHT SIDE -->

        <div class="login-box">

            <div class="login-logo">
                CROCHET ✿
            </div>

            <h2>
                Welcome Back!
            </h2>

            <p class="login-subtitle">
                Login to your account
            </p>


            <!-- LOGIN FORM -->

            <form
                id="loginForm"
                method="POST"
                action="login.php"
            >

                <!-- EMAIL -->

                <div class="input-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?= htmlspecialchars($email ?? '') ?>"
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
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <!-- MESSAGE -->

                <?php if ($message !== ""): ?>

                    <p
                        id="loginMessage"
                        style="
                            color: #B00020;
                            font-weight: 600;
                            margin-top: 10px;
                        "
                    >
                        <?= htmlspecialchars($message) ?>
                    </p>

                <?php endif; ?>


                <!-- REMEMBER + FORGOT -->

                <div class="login-options">

                    <label>

                        <input
                            type="checkbox"
                            name="remember"
                        >

                        Remember me

                    </label>

                    <a href="#">
                        Forgot Password?
                    </a>

                </div>


                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    class="login-button"
                >
                    Login
                </button>

            </form>


            <!-- REGISTER -->

            <p class="register-text">

                Don't have an account?

                <a href="register.php">
                    Create Account
                </a>

            </p>


            <!-- BACK TO HOME -->

            <a
                href="index.php"
                class="back-home"
            >
                ← Back to Home
            </a>

        </div>

    </div>

</body>

</html>