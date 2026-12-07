<?php
header("Content-Type: application/json");
header("Cache-Control: no-store");



include_once "../credentials.php";






header("Content-Type: application/json");

// Read raw JSON sent by Javascript
$json = file_get_contents("php://input");
// 400 error means that the issue is with the client
// 500 error means that there is an issue with the server
function rejectCart(string $message) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => $message]);
    exit;
}

// Convert JSON into PHP associative array
$data = json_decode($json, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    rejectCart("Please send a valid JSON request.");
    exit();
}



// Retreive the cart items
$items = $data["items"] ?? [];



if ($items === []) {
    rejectCart("Your cart is empty by the way. Do better.");

}

error_log(print_r($items, true));


if (!is_array($items) || !array_is_list($items)) {
    rejectCart("Your cart needs to have at least one item. What are you doing?");
    

}






$id_array = [];

foreach ($items as $item) {
    $id = $item["id"] ?? null;
    $quantity = $item["quantity"] ?? null;

    if (!is_int($id) || $id < 1) {
        rejectCart("Each Product ID must be a positive integer.");

    }

    

    

    if (in_array($id, $id_array, true)) {
        rejectCart("Duplicate ID.");
    }

    else {
        $id_array[] = $id;
    }

    if (!is_int($quantity) || $quantity < 1 || $quantity > 20) {
        rejectCart("Each item count must be between 1 and 20");
    }

    


}






try {
    $conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);

    $sql = "SELECT product_id, name, price, stock FROM Products WHERE product_id = ?";

    

} catch (mysqli_sql_exception) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database Connection Failed.']);
    exit();
}

$stmt = mysqli_prepare($conn, $sql);









$totalCost = 0;
$verifiedItems = [];



    
    foreach ($items as $item) {
        // How to use? $item ===? $item["id], $item["quanity"]
        mysqli_stmt_bind_param($stmt, "i", $item["id"]);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $num_rows = mysqli_num_rows($result);

        if ($num_rows > 0) {

        $singleProduct = mysqli_fetch_assoc($result);

        
        if ($item["quantity"] > $singleProduct["stock"]) {
            rejectCart("Quantity exceeds avaliable stock.");
        }

        
        $lineTotal = $singleProduct["price"] * $item["quantity"];
        $totalCost += $lineTotal;
        $totalCost = round($totalCost, 2);
        $verifiedItems[] = [
        'id' => $singleProduct["product_id"], 
        'name' => $singleProduct["name"], 
        'quantity' => $item["quantity"], 
        'lineTotal' => $lineTotal,
        'stock' => $singleProduct["stock"]
        
        ];
        
        
        // how to use? $singleProduct["price"]
        // One item is grabbed from db, do stuff with it
        
        

        }

        elseif ($num_rows == 0) {
            rejectCart("Product ID doesn't exist");
        }

        
        


        
    }





    



$total = round($totalCost, 2);



    


















echo json_encode([
    "success" => true,
    "items" => $verifiedItems,
    "total" => $total
    
]);
