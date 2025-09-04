<?php
session_start(); // Start the session

// Database connection parameters
$host = "localhost";
$username = "root";
$db_password = "";
$database = "kitaab";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "failed"; // Return failure message if not logged in
    exit();
}

// Create database connection
$conn = new mysqli($host, $username, $db_password, $database);

// Check connection
if ($conn->connect_error) {
    echo "failed"; // Return failure message if connection fails
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if necessary fields are set
    if (!isset($_POST['product_id']) || !isset($_POST['price'])) {
        echo "failed"; // Return failure message if data is missing
        exit();
    }

    // Collect form data
    $product_id = $_POST['product_id'];
    $price = $_POST['price'];

    // Prepare and bind statement to prevent SQL injection
    $insert_sql = $conn->prepare("INSERT INTO cart (user_id, product_id, price) VALUES (?, ?, ?)");
    $insert_sql->bind_param("iii", $user_id, $product_id, $price);

    // Execute statement
    if ($insert_sql->execute()) {
        echo "success"; // Return success message
    } else {
        echo "failed"; // Return failure message
    }

    // Close statement
    $insert_sql->close();
}
?>
