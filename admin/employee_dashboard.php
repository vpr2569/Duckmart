<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://fonts.googleapis.com/css2?family=Shrikhand&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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


        <li><a href="/admin/employee_dashboard" class="nav-link"><strong>Dashboard</strong></a></li>
        <li><a href="./edit_products.php"class="nav-link">Edit Products</a></li>
        <li><a href="/admin/manage_customers" class="nav-link">Manage Customers</a></li>
    </nav>
    <br>
    <hr>
    <div>
        <h2 class="accent-text" style="margin-left:50px; font-size:50px;">Hello <?= htmlspecialchars($_SESSION["first_name"]) ?>!</h2>
        <p class="nav-link"style="margin-left:50px;">Welcome to your employee dashboard!</p>
    </div>
        <img src="../assets/duck-dashboard.png" alt="account-icon" class="dashimg" width="500" height = "500">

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

        .nav-link {
            color: #64a668;
            text-decoration: none;
            font-size: clamp(1.5rem, 3vw, 2.5rem);
        }

        hr {
            background-color: #64a668;
            height: 2px
        }

        #if-not-started {
            color: #64a668;
            font-size: clamp(1.5rem, 3vw, 2.5rem);
            padding-left: 25px;
        }

        .create-product {
            color:white;
            background-color: #0b4c44;
            border-radius: 20px;
            margin-left: 50px;
            text-decoration: none;
            border: none;
            display: inline-block;
            font-size: 16px;
            font-weight: 600;
            padding: 16px 32px;
            
        }

        .create-product:hover {
            padding: 18px 34px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            padding: 25px;

        }

        .product-card {
            border: 2px solid #64a668;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            color: #64a668;
        }

        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: contain;


        }

        .product-card h3 {
            font-size: 1.5rem;
        }



        .product-card :hover img {
            transform: scale(1.05);
        }

        .edit-form {
            max-width: 450px;
            margin-left: 90px;
            margin-bottom: 0px;
            padding-bottom: 25px;
            border-radius: 20px;
            display: grid;
            gap: 12px;
            font-size: 1rem;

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
            margin: 0 0 0 90px;
            animation: pulse-size 2s ease-in-out infinite alternate;
        }
    </style>


<footer class="bottom-bar">
    <p><a href="../contact/Contactpage.php" class="bottom-bar p">Contact</a></p>
</footer>
</body>

</html>
