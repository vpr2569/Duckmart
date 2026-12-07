
<?php
session_start();

include_once "../credentials.php";

$conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

// Make sure the customer is logged in.
if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION["customer_id"];

$message = "";
$message_type = "";

// Get customer information.
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, first_name, last_name, email, username, password_hash, role
     FROM customers
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$customer = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$customer) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Update account information.
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_account"])
) {

    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $username = trim($_POST["username"] ?? "");

    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($first_name === "" || $last_name === "" || $username === "") {

        $message = "First name, last name, and username are required.";
        $message_type = "error";

    } else {

        // Check whether another customer already uses this username.
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM customers
             WHERE username = ? AND id != ?"
        );

        mysqli_stmt_bind_param($check, "si", $username, $customer_id);
        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "That username is already taken.";
            $message_type = "error";

        } elseif (
            $new_password !== "" &&
            $new_password !== $confirm_password
        ) {

            $message = "Passwords do not match.";
            $message_type = "error";

        } elseif (
            $new_password !== "" &&
            strlen($new_password) < 8
        ) {

            $message = "Password must be at least 8 characters.";
            $message_type = "error";

        } else {

            if ($new_password !== "") {

                // Hash the new password.
                $password_hash = password_hash(
                    $new_password,
                    PASSWORD_DEFAULT
                );

                $update = mysqli_prepare(
                    $conn,
                    "UPDATE customers
                     SET first_name = ?, last_name = ?,
                         username = ?, password_hash = ?
                     WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $update,
                    "ssssi",
                    $first_name,
                    $last_name,
                    $username,
                    $password_hash,
                    $customer_id
                );

            } else {

                // Update information without changing the password.
                $update = mysqli_prepare(
                    $conn,
                    "UPDATE customers
                     SET first_name = ?, last_name = ?, username = ?
                     WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $update,
                    "sssi",
                    $first_name,
                    $last_name,
                    $username,
                    $customer_id
                );
            }

            if (mysqli_stmt_execute($update)) {

                // Update the session with the new customer information.
                $_SESSION["customer_name"] = $first_name;
                $_SESSION["username"] = $username;

                $message = "Your account has been updated successfully!";
                $message_type = "success";

                // Get the updated customer information.
                $stmt = mysqli_prepare(
                    $conn,
                    "SELECT id, first_name, last_name, email, username, password_hash, role
                     FROM customers
                     WHERE id = ?"
                );

                mysqli_stmt_bind_param($stmt, "i", $customer_id);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $customer = mysqli_fetch_assoc($result);

                mysqli_stmt_close($stmt);

            } else {

                $message = "Unable to update your account. Please try again.";
                $message_type = "error";
            }

            mysqli_stmt_close($update);
        }

        mysqli_stmt_close($check);
    }
}

mysqli_close($conn);

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Shrikhand&display=swap" rel="stylesheet">

<title>My Account - DuckMart Grocery</title>

<style>

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        min-height: 100vh;
        font-family: Arial, sans-serif;
        background-color: white;
    }

    ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
    }

    .top-bar {
        height: 94px;
        width: 100%;
        background-color: #0b4c44;
        display: flex;
        align-items: center;
        padding: 0;
    }

    .bottom-bar {
        background-color: #0b4c44;
        text-align: center;
        padding: 25px;
        margin-top: 30px;
    }

    .bottom-bar p {
        margin: 0;
    }

    .bottom-bar a {
        color: #a2dc90;
        text-decoration: none;
        font-size: 18px;
    }

    .accent-text {
        color: #a2dc90;
        font-family: 'Shrikhand', cursive;
        font-weight: 400;
    }

    .top-bar h3 {
        font-size: 20px;
        margin-left: 10px;
    }

    .top-account-link {
        padding-right: 30px;
        font-size: 20px;
        padding-top: 15px;
    }

    .top-account-link a {
        color: #a2dc90;
        text-decoration: none;
    }

    .account-container {
        width: 90%;
        max-width: 750px;
        margin: 40px auto;
        padding: 30px;
        border: 2px solid #64a668;
        border-radius: 15px;
    }

    .account-container h2 {
        text-align: center;
        color: #64a668;
        font-size: 30px;
        font-weight: normal;
    }

    .welcome {
        text-align: center;
        color: #64a668;
    }

    .section-title {
        color: #0b4c44;
        font-size: 21px;
        font-weight: bold;
        margin-top: 25px;
    }

    .account-container label {
        display: block;
        font-weight: bold;
        margin-top: 15px;
        margin-bottom: 7px;
    }

    .account-container input {
        width: 100%;
        padding: 12px;
        border: 1px solid #aaa;
        border-radius: 5px;
        font-size: 15px;
    }

    .account-container input:focus {
        outline: none;
        border-color: #64a668;
    }

    button {
        width: 100%;
        padding: 13px;
        margin-top: 20px;
        border: none;
        border-radius: 20px;
        background-color: #0b4c44;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
    }

    button:hover {
        background-color: #64a668;
    }

    .success {
        background-color: #e1f4e4;
        color: green;
        padding: 12px;
        border-radius: 5px;
        text-align: center;
    }

    .error {
        background-color: #ffe5e5;
        color: red;
        padding: 12px;
        border-radius: 5px;
        text-align: center;
    }

    .account-link {
        display: block;
        text-decoration: none;
        color: #333;
        border-bottom: 1px solid #ddd;
        padding: 10px 0;
    }

    .account-link:hover {
        color: #64a668;
    }

    .description {
        color: #657487;
    }

    .signout {
        display: block;
        margin-top: 30px;
        padding: 13px;
        background-color: #0b4c44;
        color: white;
        text-decoration: none;
        text-align: center;
        border-radius: 20px;
        font-weight: bold;
    }

    .signout:hover {
        background-color: #64a668;
    }

    @media (max-width: 600px) {

        .top-bar img {
            width: 55px;
            height: 55px;
        }

        .top-bar h3 {
            font-size: 16px;
        }

        .top-account-link {
            font-size: 15px;
            padding-right: 10px;
        }

        .account-container {
            padding: 20px;
        }
    }

</style>

</head>

<body>

<ul class="top-bar">

    <a href="../index.php">
        <img src="../assets/duck-logo.png"
             alt="DuckMart duck"
             width="90"
             height="90">
    </a>

    <li>
        <a href="../index.php" style="text-decoration:none;">
            <h3 class="accent-text">DuckMart <br>Grocery</h3>
        </a>
    </li>

    <a href="myaccount.php"
       style="margin-left:auto; margin-right:15px; margin-top:5px;">
        <img src="../assets/green_profile.png"
             alt="account-icon"
             width="80"
             height="80">
    </a>

    <li class="top-account-link">
        <p class="accent-text">
            Welcome, <?php echo clean($customer["first_name"]); ?>
            <br>
            <a href="logout.php" style="font-size:15px;">
                Logout
            </a>
        </p>
    </li>

</ul>

<div class="account-container">

    <h2>My Account</h2>

    <h3 class="welcome">
        Welcome Back, <?php echo clean($customer["first_name"]); ?>!
    </h3>

    <?php if ($message !== ""): ?>

        <div class="<?php echo clean($message_type); ?>">
            <?php echo clean($message); ?>
        </div>

    <?php endif; ?>

    <div class="section-title">
        ♟ Personal Information
    </div>

    <p>Update your name, username, and password.</p>

    <form method="POST" action="myaccount.php">

        <label>First Name</label>

        <input
            type="text"
            name="first_name"
            value="<?php echo clean($customer["first_name"]); ?>"
            required
        >

        <label>Last Name</label>

        <input
            type="text"
            name="last_name"
            value="<?php echo clean($customer["last_name"]); ?>"
            required
        >

        <label>Email Address</label>

        <input
            type="email"
            value="<?php echo clean($customer["email"]); ?>"
            disabled
        >

        <label>Username</label>

        <input
            type="text"
            name="username"
            value="<?php echo clean($customer["username"]); ?>"
            required
        >

        <label>New Password</label>

        <input
            type="password"
            name="new_password"
            placeholder="Leave blank to keep current password"
        >

        <label>Confirm New Password</label>

        <input
            type="password"
            name="confirm_password"
            placeholder="Confirm your new password"
        >

        <button type="submit" name="update_account">
            Update Account
        </button>

    </form>

    <?php if ($customer["role"] === "employee" || $customer["role"] === "admin"): ?>
    <a href="../admin/employee_dashboard.php" class="account-link">
        <div class="section-title">▤ Employee Dashboard</div>
        <p class="description">
            Go to the employee dashboard.
        </p>
    </a>
    <?php endif; ?>

    <?php if ($customer["role"] === "admin"): ?>
    <a href="../admin/manage_customers.php" class="account-link">
        <div class="section-title">♕ Manage Customers</div>
        <p class="description">
            Give customers employee or admin status.
        </p>
    </a>
    <?php endif; ?>

    <a href="addresses.php" class="account-link">
        <div class="section-title">◎ My Addresses</div>
        <p class="description">Manage your delivery addresses.</p>
    </a>

    <a href="payment.php" class="account-link">
        <div class="section-title">▣ Payment Methods</div>
        <p class="description">Manage your payment information.</p>
    </a>

    <a href="orderhistory.php" class="account-link">
        <div class="section-title">♧ Order History</div>
        <p class="description">View your previous grocery orders.</p>
    </a>

    <a href="favorites.php" class="account-link">
        <div class="section-title">♡ Favorite Products</div>
        <p class="description">View your saved grocery items.</p>
    </a>

    <a href="rewards.php" class="account-link">
        <div class="section-title">🎁 Rewards & Discounts</div>
        <p class="description">View coupons and loyalty rewards.</p>
    </a>

    <a href="logout.php" class="signout">
        Sign Out
    </a>

</div>

<footer class="bottom-bar">
    <p><a href="../src/Contactpage.php" class="bottom-bar p">Contact</a></p>
</footer>

</body>
</html>