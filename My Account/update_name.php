<?php 
session_start();

require_once "db.php";

// Make sure the customer is logged in 
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

// Make sure the form was submitted
if ($_SERVER["REQEUEST_METHOD"] == "POST") {

    // Get the updated names
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');

    // Check that both names are entered
    if ($first_name === '' || $last_name === '') {
        header("Location: myaccount.php?error=1");
        exit;
    }

    try {
        // Update the customer's name in the database
        $sql = "UPDATE customers
                SET first_name = :first_name,
                    last_name = :last_name
                WHERE id = :customer_id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':first_name' => $first_name,
            ':last_name' => $last_name,
            ':customer_id' => $_SESSION['customer_id']
        ]);

        // Update the session so the new name appears immediately 
        $_SESSION['first_name'] = $first_name;
        $_SESSION['last_name'] = $last_name;

        // Return to My Account
        header("Location: myaccount.php?updated=1");
        exit;
    } catch (PDOException $e) {
        
        header("Location: myaccount.php?error=1");
        exit;
    }

} else {
    header("Location: myaccount.php");
    exit;
}

?>