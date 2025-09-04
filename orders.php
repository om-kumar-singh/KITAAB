<?php
session_start(); // Start the session

// Database connection parameters
$host = "localhost";
$username = "root";
$db_password = "";
$database = "kitaab";

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Create database connection
$conn = new mysqli($host, $username, $db_password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle "buy now" action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['products'])) {
    // Get user ID from session
    $email = $_SESSION['email'];

    // Prepare statement to insert order details
    $insert_order_stmt = $conn->prepare("INSERT INTO orders (user_id, Email, product_id, quantity, total_price) VALUES (?, ?, ?, ?, ?)");
    $insert_order_stmt->bind_param("isidd", $user_id, $email, $product_id, $quantity, $total_price);

    // Fetch user ID from database
    $fetch_user_id_stmt = $conn->prepare("SELECT UserID FROM user WHERE Email = ?");
    $fetch_user_id_stmt->bind_param("s", $email);
    $fetch_user_id_stmt->execute();
    $fetch_user_id_result = $fetch_user_id_stmt->get_result();
    $user_id_row = $fetch_user_id_result->fetch_assoc();
    $user_id = $user_id_row['UserID'];

    // Insert each product from the cart into the orders table
    foreach ($_POST['products'] as $product_info) {
        list($product_id, $quantity) = explode(":", $product_info);

        // Fetch product details from the products table
        $fetch_product_stmt = $conn->prepare("SELECT price FROM products WHERE product_id = ?");
        $fetch_product_stmt->bind_param("i", $product_id);
        $fetch_product_stmt->execute();
        $fetch_product_result = $fetch_product_stmt->get_result();
        $product_row = $fetch_product_result->fetch_assoc();
        $product_price = $product_row['price'];

        // Calculate total price
        $total_price = $product_price * $quantity;

        // Insert order details into the orders table
        $insert_order_stmt->execute();
    }

    // Close prepared statements
    $insert_order_stmt->close();
    $fetch_user_id_stmt->close();
    $fetch_product_stmt->close();

    // Clear the cart after successful purchase
    // (You can implement this functionality if needed)
}

// Redirect to home page after purchase
header("Location: index.php");
exit();
?>
