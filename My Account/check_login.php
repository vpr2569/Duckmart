<?php
session_start();

header("Content-Type: application/json");
header("Cache-Control: no-store");

if (isset($_SESSION["customer_id"])) {

    echo json_encode([
        "loggedIn" => true,
        "name" => $_SESSION["customer_name"]
    ]);

} else {

    echo json_encode([
        "loggedIn" => false,
        "name" => "My Account"
    ]);
}
?>