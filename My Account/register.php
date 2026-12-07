<?php
session_start();

include_once "../credentials.php";

$conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

if (isset($_SESSION["customer_id"])) {
    header("Location: ../index.php");
    exit;
}

$message = "";
$message_type = "";

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (
        $first_name === "" ||
        $last_name === "" ||
        $email === "" ||
        $username === "" ||
        $password === "" ||
        $confirm_password === ""
    ) {
        $message = "Please complete all fields.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "error";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
        $message_type = "error";

    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_type = "error";

    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM customers WHERE username = ? OR email = ?"
        );

        mysqli_stmt_bind_param($check, "ss", $username, $email);
        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "Username or email already exists. Please use another.";
            $message_type = "error";

        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO customers
                    (first_name, last_name, email, username, password_hash)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $first_name,
                $last_name,
                $email,
                $username,
                $password_hash
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Account created successfully! You can now log in.";
                $message_type = "success";

                $_POST = [];

            } else {

                $message = "Unable to create your account. Please try again.";
                $message_type = "error";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Shrikhand&display=swap" rel="stylesheet">
    <title>DuckMart | Create My Account</title>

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

        .register-container {
            width: 90%;
            max-width: 500px;
            margin: 55px auto;
            padding: 30px;
            border: 2px solid #64a668;
            border-radius: 15px;
        }

        h2 {
            color: #64a668;
            font-size: 30px;
            font-weight: normal;
            text-align: center;
            margin-top: 0;
        }

        .welcome {
            text-align: center;
            color: #64a668;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #aaa;
            border-radius: 5px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #64a668;
        }

        .register-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 20px;
            background-color: #0b4c44;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        .register-btn:hover {
            background-color: #64a668;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            text-align: center;
            border-radius: 5px;
        }

        .success {
            background-color: #e1f4e4;
            color: green;
        }

        .error {
            background-color: #ffe5e5;
            color: red;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
        }

        .login-link a {
            color: #64a668;
            font-weight: bold;
        }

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

        @media (max-width: 600px) {
            .register-container {
                padding: 22px;
                margin: 30px auto;
            }
        }
    </style>
</head>

<body>

    <ul class="top-bar">
        <img src="../assets/duck-logo.png" alt="DuckMart duck" width="90" height="90">

        <li>
            <h3 class="accent-text">DuckMart <br>Grocery</h3>
        </li>

        <img src="../assets/green_profile.png"
             alt="account-icon"
             width="80"
             height="80"
             style="margin-left:auto; margin-right:15px; margin-top:5px;">

        <li style="padding-right:30px; font-size:20px; padding-top:15px;">
            <p class="accent-text">
                <a href="login.php" style="text-decoration:none; color:#a2dc90;">
                    My Account
                </a>
            </p>
        </li>
    </ul>

    <div class="register-container">

        <h2>Create My Account</h2>

        <h3 class="welcome">Join DuckMart Grocery!</h3>

        <?php if ($message !== ""): ?>
            <div class="message <?php echo clean($message_type); ?>">
                <?php echo clean($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <div class="form-group">
                <label>First Name</label>
                <input type="text"
                       name="first_name"
                       placeholder="Enter your first name"
                       value="<?php echo clean($_POST["first_name"] ?? ""); ?>"
                       autocomplete="given-name"
                       required>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text"
                       name="last_name"
                       placeholder="Enter your last name"
                       value="<?php echo clean($_POST["last_name"] ?? ""); ?>"
                       autocomplete="family-name"
                       required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email"
                       name="email"
                       placeholder="Enter your email address"
                       value="<?php echo clean($_POST["email"] ?? ""); ?>"
                       autocomplete="email"
                       required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text"
                       name="username"
                       placeholder="Create a username"
                       value="<?php echo clean($_POST["username"] ?? ""); ?>"
                       autocomplete="username"
                       required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password"
                       name="password"
                       placeholder="Create a password (8 characters minimum)"
                       minlength="8"
                       autocomplete="new-password"
                       required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password"
                       name="confirm_password"
                       placeholder="Re-enter your password"
                       minlength="8"
                       autocomplete="new-password"
                       required>
            </div>

            <button type="submit" class="register-btn">
                Create My Account
            </button>

        </form>

        <div class="login-link">
            <p>Already have an account?</p>
            <a href="login.php">Log In</a>
        </div>

    </div>

    <footer class="bottom-bar">
        DuckMart Grocery
    </footer>

</body>
</html>