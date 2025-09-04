<?php
// Initialize variables
$name = $email = $password = $address = $phone = "";
$error = "";

$icon_path = "bok.jpg"; // Replace this with the path to your icon file
echo "<link rel='icon' href='$icon_path' type='image/x-icon'>";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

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

    // Check if email already exists
    $sql_check = "SELECT * FROM User WHERE Email='$email'";
    $result_check = mysqli_query($conn, $sql_check);
    if (mysqli_num_rows($result_check) > 0) {
        $error = "Email already exists. Please <a href='login.php'>login</a> instead.";
    } else {
        // Insert data into the user table without checking for duplicates
        $sql_insert = "INSERT INTO User (Name, Email, Password, Address, Phone) VALUES ('$name', '$email', '$password', '$address', '$phone')";
        $result_insert = mysqli_query($conn, $sql_insert);  

        if ($result_insert) { 
            // Redirect to success page if form submitted successfully
            header("Location: success.php");
            exit();
        } else {
            $error = "Error: " . $sql_insert . "<br>" . mysqli_error($conn);
        } 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitaab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="signup">
    <h2>Sign-up / <a href='login.php' style = " color: white;text-decoration: none;cursor: pointer;">Login</a></h2>
    <?php if (!empty($error)) { ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php } ?>
    <form method="post" action="index.php">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" value="<?php echo $name; ?>" required><br>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>" required><br>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br>
        <label for="address">Address:</label><br>
        <textarea id="address" name="address" required><?php echo $address; ?></textarea><br>
        <label for="phone">Phone:</label><br>
        <input type="text" id="phone" name="phone" value="<?php echo $phone; ?>" required><br><br>
        <input type="submit" value="Submit">
    </form>
</div>

</body>
</html>
