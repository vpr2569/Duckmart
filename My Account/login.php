
<?php
session_start();

include_once "../credentials.php";

$conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

// Already logged in? Go to My Account
if (isset($_SESSION["customer_id"])) {
    header("Location: myaccount.php");
    exit;
}

$message = "";

// Process login
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $message = "Please enter your username and password.";

    } else {

        $sql = "SELECT id, first_name, username, password_hash
                FROM customers
                WHERE username = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $customer = mysqli_fetch_assoc($result);

        if ($customer && password_verify($password, $customer["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["customer_id"] = $customer["id"];
            $_SESSION["customer_name"] = $customer["first_name"];
            $_SESSION["username"] = $customer["username"];
            if (isset($_POST["remember"])) {
                setcookie("customer_id", $customer["id"], time() + (86400 * 30), "/");
            }
            header("Location: myaccount.php");
            exit;

        } else {

            $message = "Incorrect username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Shrikhand&display=swap" rel="stylesheet">

    <title>DuckMart | Login</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: white;
            font-family: Arial, sans-serif;
            color: #333;
        }

        /* SAME HEADER STYLING AS EDIT PRODUCTS */

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        .top-bar {
            background-color: #0b4c44;
            height: 94px;
            min-height: 90px;
            width: 100%;
            flex-shrink: 0;
        }

        .accent-text {
            color: #a2dc90;
            font-family: 'Shrikhand';
            font-weight: 400;
        }

        /* LOGIN FORM - KEEP ORIGINAL DESIGN */

        .login-container {
            width: 90%;
            max-width: 480px;
            margin: 80px auto;
            padding: 35px;
            border: 2px solid #64a668;
            border-radius: 15px;
        }

        h2 {
            color: #64a668;
            font-size: 30px;
            font-weight: normal;
            text-align: center;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        input:focus {
            outline: none;
            border-color: #64a668;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 20px;
            background-color: #0b4c44;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            background-color: #64a668;
        }

        .message {
            color: red;
            text-align: center;
            margin-bottom: 20px;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
        }

        .register-link a {
            color: #64a668;
            font-weight: bold;
        }

        /* SAME FOOTER PADDING AS EDIT PRODUCTS */

        .bottom-bar {
            background-color: #0b4c44;
            color: #a2dc90;
            font-family: 'Shrikhand';
            text-align: center;
            padding: 40px;
            margin-top: auto;
        }

        .bottom-bar p {
            margin: 0;
            font-size: 20px;
        }

        /* MOBILE FORM ADJUSTMENTS */

        @media (max-width: 600px) {

            .login-container {
                padding: 22px;
                margin: 35px auto;
            }

        }

    </style>

</head>

<body>

    <!-- HEADER - MATCHES EDIT PRODUCTS -->

    <ul class="top-bar">

        <a href="index.php"><img src="../assets/duck-logo.png"
             alt="DuckMart duck"
             width="90"
             height="90"></a>

        <li>
            <a href="index.php"><h3 class="accent-text">DuckMart <br>Grocery</h3></a>
        </li>

        <img src="../assets/green_profile.png"
             alt="account-icon"
             width="80"
             height="80"
             style="margin-left:auto; margin-right:15px; margin-top:5px;">

        <li style="padding-right: 30px; font-size: 20px; padding-top: 15px;">

            <p class="accent-text">
                <a href="login.php" style="text-decoration:none; color:#a2dc90;">
                    My Account
                </a>
            </p>

        </li>

    </ul>

    <!-- LOGIN FORM -->

    <div class="login-container">

        <h2>My Account</h2>

        <h3 style="text-align:center; color:#64a668;">
            Welcome to DuckMart Grocery!
        </h3>

        <?php if ($message !== ""): ?>

            <p class="message">
                <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="form-group">

                <label>Username</label>

                <input type="text"
                       name="username"
                       placeholder="Enter your username"
                       autocomplete="username"
                       required>

            </div>

            <div class="form-group">

                <label>Password</label>

                <input type="password"
                       name="password"
                       placeholder="Enter your password"
                       autocomplete="current-password"
                       required>

            </div>
            <label><input type="checkbox" name="remember">Remember Me</label>
            <button type="submit" class="login-btn">
                Log In
            </button>

        </form>

        <div class="register-link">

            <p>Don't have an account?</p>

            <a href="register.php">Create My Account</a>

        </div>

    </div>

    <!-- FOOTER -->

    <footer class="bottom-bar">
        DuckMart Grocery
    </footer>

</body>
</html>
