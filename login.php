<?php
session_start(); // Start the session

// Database connection parameters
$host = "localhost";
$username = "root"; 
$db_password = ""; 
$database = "kitaab";

$icon_path = "bok.jpg"; // Replace this with the path to your icon file
echo "<link rel='icon' href='$icon_path' type='image/x-icon'>";


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Create database connection
    $conn = new mysqli($host, $username, $db_password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize input to prevent SQL injection
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);

    // Hash the password (if not already hashed in the user table)
    // Example: $password = password_hash($password, PASSWORD_DEFAULT);

    // Query to check if the provided email and password exist in the user table
    $checkSql = "SELECT * FROM user WHERE email='$email' AND password='$password'";

    // Execute the query
    $result = mysqli_query($conn, $checkSql);

    // Check if a row exists with the provided email and password
    if (mysqli_num_rows($result) > 0) {
        // Email and password exist in the user table, update login table
        $insertSql = "INSERT INTO `login` (`id`, `email`, `password`, `timestamp`) 
                      VALUES (NULL, '$email', '$password', CURRENT_TIMESTAMP)";

        if ($conn->query($insertSql) === TRUE) {
            // Update successful, redirect to success page
            $_SESSION['email'] = $email; // Store email in session for future use
            header("Location: success.php");
            exit();
        } else {
            // Update failed, display error message
            $error = "Error updating login table: " . $conn->error;
        }
    } else {
        // Email and/or password do not match, display error message
        $error = "Invalid email or password.";
    }

    // Close the database connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitaab</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .error-message {
            color: red;
        }
    </style>
</head>
<body>

<div class="signup">
    <h2>Login</h2>
    <?php if (isset($error)) { ?>
        <p class="error-message"><?php echo $error; ?></p>
    <?php } ?>
    <form method="post" action="login.php">
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
</div>

</body>
</html>
