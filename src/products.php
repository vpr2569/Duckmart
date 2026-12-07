<?php

header("Content-Type: application/json");
header("Cache-Control: no-store");
require_once __DIR__ . "/../credentials.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $dbuser, $dbpass, $dbname);
    $conn->set_charset("utf8mb4");
    $result = $conn->query("SELECT product_id, name, price, stock, image FROM Products ORDER BY product_id");
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            "id" => (int)$row["product_id"],
            "name" => $row["name"],
            "price" => (float)$row["price"],
            "stock" => (int)$row["stock"],
            "image" => $row["image"]
        ];
    }
    echo json_encode(["success" => true, "products" => $products]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Could not load products."]);
}
