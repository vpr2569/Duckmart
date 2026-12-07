<?php
session_start();

// Same connection method as edit_products.php (credentials live in ../credentials.php, not on GitHub)
include_once "../credentials.php";
$conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);
if (!$conn) {
    die('Database connection failed.');
}
mysqli_set_charset($conn, 'utf8mb4');

// ---------- 1. Only logged-in ADMINS can use this page ----------
if (!isset($_SESSION['customer_id'])) {
    header("Location: ../My%20Account/login.php");
    exit;
}
$my_id = (int) $_SESSION['customer_id'];

// Look up the role in the database every time (not in the session),
// so a role change takes effect right away.
try {
    $sql_role = "SELECT role FROM customers WHERE id = ?";
    $sql_role_stmt = mysqli_prepare($conn, $sql_role);
    mysqli_stmt_bind_param($sql_role_stmt, "i", $my_id);
    mysqli_stmt_execute($sql_role_stmt);
    $role_row = mysqli_fetch_assoc(mysqli_stmt_get_result($sql_role_stmt));
} catch (mysqli_sql_exception $e) {
    die('The customers table has no role column yet. Run role_migration.sql first.');
}
$my_role = $role_row['role'] ?? '';

if ($my_role !== 'admin') {
    http_response_code(403);
    die('Access denied. Only administrators can manage customers.');
}

// ---------- 2. Which customer is selected? ----------
$selected_id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($selected_id === false || $selected_id < 1) {
    $selected_id = null;
}

$error = '';

// ---------- 3. Handle the buttons (Save Role / Delete User) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $target_id = filter_var($_POST['customer_id'] ?? '', FILTER_VALIDATE_INT);
    $selected_id = ($target_id !== false && $target_id > 0) ? $target_id : null;

    if ($selected_id === null) {
        $error = 'Invalid customer.';

    } elseif ($selected_id === $my_id) {
        // An admin can't change or delete themselves, so the site can never end up with no admin
        $error = "You can't change or delete your own account here.";

    } elseif ($action === 'save') {
        $new_role = $_POST['role'] ?? '';

        if (!in_array($new_role, ['customer', 'employee', 'admin'], true)) {
            $error = 'Invalid role.';
        } else {
            $sql_update = "UPDATE customers SET role = ? WHERE id = ?";
            $sql_update_stmt = mysqli_prepare($conn, $sql_update);
            mysqli_stmt_bind_param($sql_update_stmt, "si", $new_role, $selected_id);
            mysqli_stmt_execute($sql_update_stmt);

            // Reload the page so refreshing doesn't resubmit the form
            header("Location: manage_customers.php?id=" . $selected_id . "&saved=1");
            exit;
        }

    } elseif ($action === 'delete') {
        $sql_delete = "DELETE FROM customers WHERE id = ?";
        $sql_delete_stmt = mysqli_prepare($conn, $sql_delete);
        mysqli_stmt_bind_param($sql_delete_stmt, "i", $selected_id);
        mysqli_stmt_execute($sql_delete_stmt);

        header("Location: manage_customers.php?deleted=1");
        exit;
    }
}

// ---------- 4. Get the data to show ----------
$customer = null;
$customers = [];
$search = trim($_GET['search'] ?? '');

if ($selected_id !== null) {
    // One customer (edit view)
    $sql_one = "SELECT id, first_name, last_name, username, email, role FROM customers WHERE id = ?";
    $sql_one_stmt = mysqli_prepare($conn, $sql_one);
    mysqli_stmt_bind_param($sql_one_stmt, "i", $selected_id);
    mysqli_stmt_execute($sql_one_stmt);
    $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($sql_one_stmt));
} else {
    // All customers (list view), with optional search
    $like = '%' . $search . '%';
    $sql_all = "SELECT id, first_name, last_name, username, role
                FROM customers
                WHERE first_name LIKE ? OR last_name LIKE ? OR username LIKE ? OR email LIKE ?
                ORDER BY last_name, first_name";
    $sql_all_stmt = mysqli_prepare($conn, $sql_all);
    mysqli_stmt_bind_param($sql_all_stmt, "ssss", $like, $like, $like, $like);
    mysqli_stmt_execute($sql_all_stmt);
    $customers = mysqli_fetch_all(mysqli_stmt_get_result($sql_all_stmt), MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://fonts.googleapis.com/css2?family=Shrikhand&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers</title>
</head>

<body>


    <ul class="top-bar">
        <a href="employee_dashboard.php"><img src="../assets/duck-logo.png" alt="DuckMart duck" width="90" height = "90"></a>

        <li>
            <a href="employee_dashboard.php" style="text-decoration:none;"><h3 class="accent-text">DuckMart <br>Grocery</h3></a>
        </li>
        <a href="../My%20Account/login.php" style="margin-left:auto; margin-right: 15px; margin-top:5px;">
        <img src="../assets/green_profile.png" alt="account-icon" width="80" height = "80">
        </a>
        <li style=" padding-right: 30px; font-size: 20px; padding-top: 15px;">
            <a href="../My%20Account/login.php" style="text-decoration:none;"><p class="accent-text">My Account</p></a>
        </li>

    </ul>

    <nav>


        <li><a href="employee_dashboard.php" class="nav-link">Dashboard</a></li>
        <li><a href="edit_products.php" class="nav-link">Edit Products</a></li>
        <li><a href="manage_customers.php" class="nav-link"><strong>Manage Customers</strong></a></li>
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

        .search-form {
            color: #64a668;
            padding-left: 25px;
        }

        .customer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            padding: 25px;
        }

        .customer-card {
            display: block;
            border: 2px solid #64a668;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            color: #64a668;
            text-decoration: none;
        }

        .customer-card img {
            width: 120px;
        }

        .customer-card h3 {
            font-size: 1.5rem;
            margin: 10px 0 5px;
        }

        .edit-box {
            max-width: 450px;
            margin-left: 90px;
            padding-bottom: 25px;
            color: #64a668;
        }

        .edit-box p {
            font-size: 1.2rem;
        }

        .role-options label {
            display: block;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        button {
            color: white;
            background-color: #0b4c44;
            border: none;
            border-radius: 20px;
            padding: 12px 28px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .delete-button {
            background-color: #a21b2b;
        }

        .form-message {
            margin-left: 25px;
            font-weight: bold;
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

    <?php if (isset($_GET['deleted'])): ?>
        <p style="color: green;" class="form-message">User deleted.</p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p style="color: red;" class="form-message"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($selected_id === null): ?>

        <!-- ===== LIST VIEW: pick a customer ===== -->
        <p id="if-not-started">Select a customer to manage...</p>

        <form method="get" class="search-form">
            <input type="text" name="search" placeholder="Search customers..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
            <a href="manage_customers.php">Show all</a>
        </form>

        <div class="customer-grid">
            <?php foreach ($customers as $c): ?>
                <a class="customer-card" href="manage_customers.php?id=<?= (int) $c['id'] ?>">
                    <img src="../assets/green_profile.png" alt="">
                    <h3><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></h3>
                    <p><?= htmlspecialchars($c['username']) ?></p>
                    <p><strong><?= htmlspecialchars(ucfirst($c['role'])) ?></strong></p>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (count($customers) === 0): ?>
            <p style="color: red;" class="form-message">No customers found.</p>
        <?php endif; ?>

    <?php elseif ($customer === null): ?>

        <!-- ===== customer id doesn't exist ===== -->
        <p style="color: red;" class="form-message">Customer not found.</p>
        <p class="form-message"><a href="manage_customers.php">Back to all customers</a></p>

    <?php else: ?>

        <!-- ===== EDIT VIEW: one customer ===== -->
        <?php if (isset($_GET['saved'])): ?>
            <p style="color: green;" id="success-animation">Role saved!</p>
        <?php endif; ?>

        <div class="edit-box">
            <img src="../assets/green_profile.png" alt="" width="150">

            <p>Name: <strong><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?></strong></p>
            <p>Username: <strong><?= htmlspecialchars($customer['username']) ?></strong></p>
            <p>Email: <strong><?= htmlspecialchars($customer['email']) ?></strong></p>

            <?php if ((int) $customer['id'] === $my_id): ?>

                <p>Role: <strong><?= htmlspecialchars(ucfirst($customer['role'])) ?></strong></p>
                <p style="color: red;">This is your own account, so it can't be changed here.</p>

            <?php else: ?>

                <form method="post">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="customer_id" value="<?= (int) $customer['id'] ?>">
                    <div class="role-options">
                        <label><input type="radio" name="role" value="customer" <?= $customer['role'] === 'customer' ? 'checked' : '' ?>> Customer</label>
                        <label><input type="radio" name="role" value="employee" <?= $customer['role'] === 'employee' ? 'checked' : '' ?>> Employee</label>
                        <label><input type="radio" name="role" value="admin" <?= $customer['role'] === 'admin' ? 'checked' : '' ?>> Admin</label>
                    </div>
                    <button type="submit">Save Role</button>
                </form>

                <form method="post" onsubmit="return confirm('Delete this user? This cannot be undone.');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="customer_id" value="<?= (int) $customer['id'] ?>">
                    <button type="submit" class="delete-button">Delete User</button>
                </form>

            <?php endif; ?>

            <p><a href="manage_customers.php">Back to all customers</a></p>
        </div>

    <?php endif; ?>


<footer class="bottom-bar">
    <p><a href="../src/Contactpage.php" class="bottom-bar p">Contact</a></p>
</footer>
</body>

</html>
