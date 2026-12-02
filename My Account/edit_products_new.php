<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://fonts.googleapis.com/css2?family=Shrikhand&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Products</title>
</head>

<body>


    <ul class="top-bar">
        <img src="../assets/duck-logo.png" alt="DuckMart duck" width="90" height = "90">

        <li>
            <h3 class="accent-text">DuckMart <br>Grocery</h3>
        </li>
        <img src="../assets/green_profile.png" alt="account-icon" width="80" height = "80"
            style="margin-left:auto; margin-right: 15px; margin-top:5px;">
        <li style=" padding-right: 30px; font-size: 20px; padding-top: 15px;">
            <p class="accent-text">My Account</p>
        </li>

    </ul>

    <nav>


        <li><a href="#Dashboard" class="nav-link">Dashboard</a></li>
        <li><a href="/admin/edit_products.php"class="nav-link"><strong>Edit Products</strong></a></li>
        <li><a href="#Customers" class="nav-link">Manage Customers</a></li>
    </nav>
    <br>
    <hr>

    <p id="if-not-started">Select a product to begin editing...</p>

    

    <form method="post">
        <button type="submit" name="create_product" class="create-product">Create Product</button>
    </form>


    
    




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
<?php

    // Elijah Goglin
    // Set these to YOUR OWN MySQL credentials. Never commit real credentials to public GitHub.
    $host = '54.158.145.56';
    $dbname = 'groupD';
    $dbuser = 'groupD';
    $dbpass = '8nLvIzAp33wI!';
    $conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);
    if (!$conn) {
        die('Database connection failed.');
    }

    mysqli_set_charset($conn, 'utf8mb4');

    $submitted = false;
    $noEffect = false;
    $inputError = false;
    // create a new product
    

    $createProduct = false;
    
    // onclick event for the create product button


    // user input for creating a new product
    

         if (isset($_POST['create_product'])) {
        $sql_create = "INSERT INTO Products (name, image, price, stock) VALUES ('New Product', 'assets/', 0.00, 0)";

        $createProduct = true;
        
        
        

        


        
        // Execute the query
        if (mysqli_query($conn, $sql_create)) {
            
            $new_product_id = mysqli_insert_id($conn);
            echo '<form method="post" action="edit_products.php?product_id=' . (int) $new_product_id . '" class="edit-form">
            
                    <label>NAME: </label> 
                    <input type="text" name="name" value=""><br>
                    <label>PRICE: </label> <input type="text" name="price" value=""><br>
                    <label>IMAGE: </label> <input type="text" name="image" value="../assets/"><br>
                    <label>STOCK: </label><input type="number" name="stock" value=""><br>
                    <label>CATEGORY: <select id="category" name = "category">
                        <option value="Produce">Produce</option>
                        <option value="Bakery">Bakery</option>
                        <option value="Deli">Deli</option>
                        <option value="Eggs & Dairy">Eggs & Dairy</option>
                        <option value="Condiments">Condiments</option>
                        <option value="Canned Goods">Canned Goods</option>
                        </select></label>
                    <button type="submit" name="submit_new_product">Submit</button>
                    </form>';
            
        } else {
            echo "Error creating product: " . mysqli_error($conn);
        }


    }


    // Delete Product
    if (isset($_POST['delete_product'])) {
        $product_id_to_delete = $_POST['delete_product'];
        $sql_delete = "DELETE FROM Products WHERE product_id=?";
        $stmt_delete = mysqli_prepare($conn, $sql_delete);
        mysqli_stmt_bind_param($stmt_delete, "i", $product_id_to_delete);
        mysqli_stmt_execute($stmt_delete);
        if (mysqli_stmt_affected_rows($stmt_delete) > 0) {
            echo '<p style="color: green; margin-left: 90px;">Product deleted successfully.</p>';
        } else {
            echo '<p style="color: gray; margin-left: 90px;">No Products Deleted.</p>';
        }

    }








    if (isset($_GET['product_id'])) {
        $product_id = $_GET['product_id'];

        if (filter_var($_GET['product_id'], FILTER_VALIDATE_INT) !== false) {
            if ($_GET['product_id'] > 0) {
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $name = trim($_POST['name'] ?? '');
                    $price = $_POST['price'] ?? '';
                    $image = trim($_POST['image'] ?? '');
                    $stock = $_POST['stock'] ?? '';
                    $category = $_POST['category']??'';




                    if ($name !== '' && is_numeric($price) && $price >= 0 && filter_var($stock, FILTER_VALIDATE_INT) !== false && $stock >= 0) {
                        $sql_update = "UPDATE Products SET name = ?, price = ?, image = ?, stock = ?, category=? WHERE product_id=?";
                        $sql_update_stmt = mysqli_prepare($conn, $sql_update);

                        mysqli_stmt_bind_param($sql_update_stmt, "sdsisi", $name, $price, $image, $stock, $category, $product_id);
                        mysqli_stmt_execute($sql_update_stmt);
                        $changedRows = mysqli_stmt_affected_rows($sql_update_stmt);
                    



                        if ($changedRows == 0) {
                            $noEffect = true;
                        } elseif ($changedRows > 0) {
                            $submitted = true;
                        }
                    }

                    else {
                        $inputError = true;
                    }

                }

                $sql_id = "SELECT product_id, name, image, price, stock, category FROM Products WHERE product_id=?";
                
                $id_result = mysqli_prepare($conn, $sql_id);
                $stmt_bind = mysqli_stmt_bind_param($id_result, "i", $product_id);
                mysqli_stmt_execute($id_result);
                $stmt_result = mysqli_stmt_get_result($id_result);
                $row = mysqli_fetch_assoc($stmt_result);

               









    if ($row) {
        


        echo '<form method="post" class="edit-form">
                    <label>NAME: </label> 
                    <input type="text" name="name" value="' . htmlspecialchars($row['name']) . '"><br>
                    <label>PRICE: </label> <input type="text" name="price" value="' . htmlspecialchars($row['price']) . '"><br>
                    <label>IMAGE: </label> <input type="text" name="image" value="' . htmlspecialchars($row['image']) . '"><br>
                    <label>STOCK: </label><input type="number" name="stock" value="' . htmlspecialchars($row['stock']) . '"><br>
                    <label>CATEGORY: </label>
                    <select name="category">
                        <option value = "Produce" '.($row['category']==='Produce'?'selected':'').'>Produce</option>
                        <option value = "Bakery" '.($row['category']==='Bakery'?'selected':'').'>Bakery</option>
                        <option value = "Deli" '.($row['category']==='Deli'?'selected':'').'>Deli</option>
                        <option value = "Eggs & Dairy" '.($row['category']==='Eggs & Dairy'?'selected':'').'>Eggs & Dairy</option>
                        <option value = "Condiments" '.($row['category']==='Condiments'?'selected':'').'>Condiments</option>
                        <option value = "Canned Goods" '.($row['category']==='Canned Goods'?'selected':'').'>Canned Goods</option>
                    </select>
                    <button type="submit" value="' . htmlspecialchars($row['product_id']) . '">Submit</button>
                    <button type="submit" name="delete_product" value="' . htmlspecialchars($row['product_id']) . '" style="background-color: red; color: white;">Delete Product</button>
                    </form>
                    ';
        if ($submitted) {
            echo '<p style="color: green;" id="success-animation">Changes Saved!</p>';
        } elseif ($noEffect == true) {
            echo '<p style="color: gray; margin: 0 0 0 90px;">No changes made.</p>';
        } else if ($inputError) {
            echo '<p style="color: red; margin: 0 0 0 90px;">Invalid Input</p>';
        }
    }

    else {
        echo '<p style="color: red;">Product not found.</p>';
    }
        

            }

            else {
                echo '<p style="color: red;">Invalid Product</p>';
            }
        }

        else {
            echo '<p style="color: red;">Invalid Product</p>';
        }
    }

    $sql = "SELECT product_id, name, image, price, stock, category FROM Products";
    $result = mysqli_query($conn, $sql);

    echo '<div class="product-grid">';

    foreach ($result as $product) {

        echo '<div class="product-card";>';
        echo '<h3>' . htmlspecialchars($product['name']) . '<h3>';
        echo '<a href="edit_products.php?product_id=' . (int) $product['product_id'] . '">';
        echo '<img src="' . htmlspecialchars($product['image']  ?? '') . '" width="150" style="display: block; margin 0 auto;">';
        echo '</a>';
        echo '<p>Price: $' .  number_format($product['price'], 2) . '</p>';
        echo '<p>Category: ' .  htmlspecialchars($product['category']). '</p>';
        echo '<p style="color: green;">Quantity: ' . (int) $product['stock'] . '</p>';
        echo '</div>';

    }

    echo '</div>';

    ?>

<footer class="bottom-bar">
    <p><a href="../contact/Contactpage.php" class="bottom-bar p">Contact</a></p>
</footer>
</body>

</html>
