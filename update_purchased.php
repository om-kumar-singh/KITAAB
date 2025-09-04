<?php
session_start(); // Start the session

// Check if the request is a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Decode the JSON data sent from the client
    $cartData = json_decode(file_get_contents("php://input"), true);

    // Database connection parameters
    $host = "localhost";
    $username = "root"; 
    $db_password = ""; 
    $database = "kitaab";

    // Create database connection
    $conn = new mysqli($host, $username, $db_password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Loop through each item in the cart and insert into the purchased table
    foreach ($cartData as $item) {
        $productName = $item['productName'];
        $quantity = $item['quantity'];
        $totalPrice = $item['totalPrice'];
        $productId = $item['productId'];

        // Insert data into purchased table
        $sql = "INSERT INTO purchased (user_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        // Assuming user_id is an integer
        $stmt->bind_param("iiid", $_SESSION['user_id'], $productId, $quantity, $totalPrice);
        
        if (!$stmt->execute()) {
            $error_message = "Error inserting purchased item: " . $stmt->error;
            echo json_encode(array("status" => "error", "message" => $error_message));
            exit();
        }
    }

    // Close database connection
    $conn->close();

    // If execution reaches here, all purchases were successful
    echo json_encode(array("status" => "success"));
} else {
    // If the request method is not POST, return an error
    echo json_encode(array("status" => "error", "message" => "Invalid request method"));
}
?>
