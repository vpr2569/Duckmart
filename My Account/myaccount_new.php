
<?php

session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Shrikhand&display=swap" rel="stylesheet">

    <title>My Account | DuckMart Grocery</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

     <ul class="top-bar">
        <a href="#home"><img src="../assets/duck-logo.png" alt="DuckMart duck" width="90" height = "90"></a>

        <li>
            <a href="#home" style="text-decoration:none;"><h3 class="accent-text">DuckMart <br>Grocery</h3></a>
        </li>
        <a href="#myAccount" style="margin-left:auto; margin-right: 15px; margin-top:5px;">
        <img src="../assets/green_profile.png" alt="account-icon" width="80" height = "80">
        </a>
        <li style=" padding-right: 30px; font-size: 20px; padding-top: 15px;">
            <a href="#myAccount" style="text-decoration:none;"><p class="accent-text">My Account</p></a>
        </li>

    </ul>

    <nav>
        <li><a href="#idk" class="nav-link-new">Produce</a></li>
        <li><a href="#idk" class="nav-link-new">Bakery</a></li>
        <li><a href="#idk" class="nav-link-new">Deli</a></li>
        <li><a href="#idk" class="nav-link-new">Eggs & Dairy</a></li>
        <li><a href="#idk" class="nav-link-new">Condiments</a></li>
        <li><a href="#idk" class="nav-link-new">Canned Goods</a></li>
        <li><a href="#idk" class="nav-link-new">On Sale</a></li>

    </nav>
    <br>
    <hr>

    <style>
        body {
            margin: 0;
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;

        }
        .dashimg{
            align-self:center;
        }
        .top-bar {
            background-color: #0b4c44;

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
        .accent-text {
            color: #a2dc90;
            font-family: 'Shrikhand';
            font-weight: 400;
        }

        nav {
            margin-top: 10px;
            padding-top: 10px;
            background-color: white;
            color: #64a668;
            display: flex;
            justify-content: space-around;
            align-items: center;
            list-style: none;
        }
    .bold-text {
            color: #0b4c44;
            font-family: 'Shrikhand';
            font-weight: 400;
            text-align:center;
        }
        .nav-link-new {
            color: #64a668;
            text-decoration: none;
            font-size: clamp(1.5rem, 3vw, 2.5rem);
            font-family:'Times New Roman', Times, serif;
        }

        hr {
            background-color: #64a668;
            height: 2px
        }

        .contact-info {
            color: #64a668;
            text-align: center;
            font-size: clamp(1.2rem, 2.5vw, 2rem);
        }

        .edit-form {
            width:100%;
            max-width: 600px;
            margin: 0 auto;
            padding-bottom: 25px;
            display: grid;
            gap: 12px;
            font-size: 1rem;
            color: #64a668;
        }

        .form-message {
            text-align: center;
        }

        footer {
            background-color: #0b4c44;
            text-align: center;
            padding: 25px;
        }

        footer a {
            color: #a2dc90;
            font-size: 1.5rem;
        }

        @keyframes pulse-size {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(1.15);
            }
        }

        #success-animation {
            animation: pulse-size 2s ease-in-out infinite alternate;
        }
    </style>

<main class="auth-container">

    <h1>My Account</h1>

    <h2>
        Welcome Back, <?= htmlspecialchars($_SESSION["first_name"]) ?>!
    </h2>

    <div class="dashboard-grid">
    <form method="POST" action="myaccount.php">
        <div class="dashboard-card">
            <h3>Name: <?= htmlspecialchars($_SESSION["first_name"]) ?> <?= htmlspecialchars($_SESSION["last_name"]) ?></h3>
        </div>

        <div class="dashboard-card">
            <h3>Username: <?= htmlspecialchars($_SESSION["username"]) ?></h3>
        </div>

        <div class="dashboard-card">
            <h3>Email Address: <?= htmlspecialchars($_SESSION["email"]) ?></h3>
            <p>Enter a new address below to change your email.</p>
            <input type="email" id="email"
                   name="email">
        </div>
        <div class="dashboard-card">
            <h3>Password</h3>
            <p>Enter a new password below to change your password.</p>
            <input type="password" id="password"
                   name="password">
        </div>
        <button type="submit" class="auth-button">
            Save
        </button>
    </form>
    </div>

    <p class="signout">
        <a href="logout.php">Sign Out</a>
    </p>

</main>

<?php
require_once "db.php";

$message = "";
/*
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        empty($email) &&
        empty($password)
    ) {
        $message = "Please fill in a field to update your information.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";

    } else {

        try {

            $check = $pdo->prepare(
                "SELECT id FROM customers
                 WHERE email = ?"
            );

            $check->execute([$email]);

            if ($check->fetch()) {

                $message = "Email or username already exists.";

            } else {

                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "UPDATE customers
                        SET email = ?, password_hash = ?,
                        WHERE id=?";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $email,
                    $password_hash,
                    $_SESSION["customer_id"]
                ]);

                $message = "Your information has been saved!";

            }

        } catch (PDOException $e) {

    $message = "An error occured while saving your changes." . $e->getMessage();

}
    }
}
    */
?>
<footer class="bottom-bar">
    <p><a href="../contact/Contactpage.php" class="bottom-bar p">Contact</a></p>
</footer>

</body>
</html>
