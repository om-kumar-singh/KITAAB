<?php
session_start(); // Start the session

// Database connection parameters
$host = "localhost";
$username = "root"; 
$db_password = ""; 
$database = "kitaab";

$icon_path = "bok.jpg"; // Replace this with the path to your icon file
echo "<link rel='icon' href='$icon_path' type='image/x-icon'>";
// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Create database connection
$conn = new mysqli($host, $username, $db_password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch all user details from the user table except userid
$email = $_SESSION['email'];

$sql_user = "SELECT * FROM user WHERE email='$email'";
$result_user = $conn->query($sql_user);

// Check if user exists in the user table
if ($result_user->num_rows > 0) {
    $row_user = $result_user->fetch_assoc();
    // Fetch all user details
    $name = $row_user['Name'];
    $address = $row_user['Address'];
    $phone = $row_user['Phone'];
    $password = $row_user['Password'];
    // Fetch all user details except userid
    $user_details = array();
    foreach ($row_user as $key => $value) {
        if ($key !== 'userid') {
            $user_details[$key] = $value;
        }
    }
} else {
    // If user not found in the user table, display a default message or handle as needed
    $user_details = array(); // Empty array
    $name = "";
    $address = "";
    $phone = "";
    $password = "";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $nameEdit = $_POST['nameEdit'];
    $addressEdit = $_POST['addressEdit'];
    $phoneEdit = $_POST['phoneEdit'];
    $passwordEdit = $_POST['passwordEdit'];

    // Update user information in the database
    $update_sql = "UPDATE user SET Name='$nameEdit', Address='$addressEdit', Phone='$phoneEdit', Password='$passwordEdit' WHERE email='$email'";
    
    if ($conn->query($update_sql) === TRUE) {
        
        header("Refresh:0");
    } else {
        // Update failed
        echo "Error updating record: " . $conn->error;
    }
}

// If the delete parameter is set in the URL, perform deletion
if (isset($_GET['confirmDelete'])) {
    // Delete the user account from the database
    $delete_sql = "DELETE FROM user WHERE email='$email'";
    if ($conn->query($delete_sql) === TRUE) {
        // Redirect to the login page after successful deletion
        header("Location: index.php");
        exit();
    } else {
        // Deletion failed
        echo "Error deleting record: " . $conn->error;
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitaab</title>
   
    <link rel="stylesheet" href="stylelog.css">
    <style>
           /* Styling for the cart */
        .cart {
            margin-top: 20px;
        }

        .cart-item {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
        }

        .cart-item h3 {
            margin: 0;
        }

        .cart-item p {
            margin: 10px 0;
        }

        .cart-item input[type="number"] {
            float: right;
            width: 50px;
            padding: 5px;
            margin-right: 10px;
            margin-top: -30px;
        }


        /* Styling for total price */
        #total-price {
            font-weight: bold;
            margin-top: 10px;
        }


    </style>
    
</head>
<body>
    <div class="head">
        <h2>Kitaab</h2>
        <div class="logo"><img src="bok.jpg"></div>
    </div>
   <!-- Modal -->
   <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Update Info</h2>
                
                <form method="post" action="success.php">
                    <label for="name">Name:</label><br>
                    <input type="text" id="nameEdit" name="nameEdit" value="<?php echo $name; ?>" required><br>
                    <label for="email">Email:</label><br>
                    <input type="email" id="emailEdit" name="emailEdit" value="<?php echo $email; ?>" required><br>
                    <label for="password">Password:</label><br>
                    <input type="text" id="passwordEdit" name="passwordEdit" value="<?php echo $password; ?>"required><br>
                    <label for="address">Address:</label><br>
                    <textarea id="addressEdit" name="addressEdit" required><?php echo $address; ?></textarea><br>
                    <label for="phone">Phone:</label><br>
                    <input type="text" id="phoneEdit" name="phoneEdit" value="<?php echo $phone; ?>" required><br><br>
                    <input type="submit" value="Update">
                </form>
        </div>
    </div>
    <!-- Modal -->
    <div id="deleteModal" class="modal hidden">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Warning!</h2>
            <p>Are you sure you want to delete your account?</p>
            <div class="modal-buttons">
                <button id="cancelDeleteBtn">Cancel</button>
                <button id="confirmDeleteBtn">OK</button>
            </div>
        </div>
    </div>



    <div class="navbar">
        <a href="#" class="active" onclick="showSection('home')">Home</a>
        <a href="#" onclick="showSection('account')">Account</a>
        <a href="#" onclick="showSection('cart')">Cart</a>
        <a href="#" onclick="showSection('orders')">Orders</a>
    </div>
    <div class="home">
    <div class="home-content">
        <?php
        // Query to fetch product details from the database
        $sql_products = "SELECT * FROM products";
        $result_products = $conn->query($sql_products);

        // Check if products exist
        if ($result_products->num_rows > 0) {
            // Fetch and display product details
            while ($row_product = $result_products->fetch_assoc()) {
                // Display product image and details
                echo '<div class="item">';
                echo '<div class="product-image"><img src="' . $row_product['image_url'] . '"></div>';
                echo '<div class="product-details">';
                echo '<h3>' . $row_product['name'] . '</h3>';
                echo '<p>Price: $' . $row_product['price'] . '</p>';
                echo '<p>Description: ' . $row_product['description'] . '</p>';
                echo '<button class="add-to-cart" onclick="addToCart(' . $row_product['product_id'] . ', \'' . $row_product['name'] . '\', ' . $row_product['price'] . ')">Add to Cart</button>';
                echo '</div>'; // Close product-details div
                echo '</div>'; // Close item div
            }
        } else {
            // If no products found, display a message
            echo "No products available.";
        }
        
        ?>
    </div>
</div>

    <div class="account" style="display: none;">
        <div class="acc-details">
            <?php 
            if (!empty($user_details)) {
                // Display all user details except userid
                foreach ($user_details as $key => $value) {
                    echo ucfirst($key) . "  : " . $value . "<br>"; // Display key-value pair
                }
            } else {
                echo "User details not found."; // Display if user details not found
            }
            ?>
        </div>
        <div class="account-buttons">
            <button id="updateBtn">Update</button>
            <button id="deleteBtn" onclick="showDeleteModal()">Delete</button>
        </div>

    </div>

    <div class="cart hidden">
        <h2>Cart</h2>
        <div id="cart-items"></div>
        <p id="total-price">Total: $0.00</p>
        <button type="button" id="buy-now-btn" onclick="buyNow()">Buy Now</button>
    </div>

    <div class="orders" style="display: none;">
        <h2>Orders</h2>
        <div id="orders-items"></div>
    </div>

    <script src="index.js"></script>
    <script>
        function showSection(sectionName) {
            var sections = document.querySelectorAll('.home, .account, .cart, .orders');
            for (var i = 0; i < sections.length; i++) {
                sections[i].style.display = 'none';
            }
            document.querySelector('.' + sectionName).style.display = 'block';
        }

        function addToCart(productId, productName, productPrice) {
            var button = event.target;

            var xhr = new XMLHttpRequest();

            // Prepare the POST request
            xhr.open("POST", "addToCart.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            // Callback function when the state of the request changes
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Handle the response from the server
                    if (xhr.responseText.trim() === "success") {
                        // Update UI if item added successfully
                        button.innerText = "Added to Cart";
                        button.classList.add("added-to-cart");
                        // Rest of your UI update code...
                    } else {
                        // Handle error case
                        console.log("Failed to add item to cart.");
                    }
                }
            };

            // Send the request with appropriate parameters
            var params = "product_id=" + productId + "&product_name=" + encodeURIComponent(productName) + "&product_price=" + productPrice;
            xhr.send(params);
                                    
            
            if (button.innerText === "Add to Cart") {
                button.innerText = "Added to Cart";
                button.classList.add("added-to-cart");

                // Create a new cart item element
                var cartItem = document.createElement("div");
                cartItem.classList.add("cart-item");

                // Create elements for product details
                var productNameElement = document.createElement("h3");
                productNameElement.innerText = productName;

                var productPriceElement = document.createElement("p");
                productPriceElement.innerText = "Price: $" + productPrice;

                // Quantity input field
                var quantityInput = document.createElement("input");
                quantityInput.type = "number";
                quantityInput.min = "1";
                quantityInput.value = "1"; // Default quantity
                quantityInput.addEventListener("input", function() {
                    updateCartItemTotal(cartItem, productPrice, quantityInput.value);
                    updateTotalPrice();
                });

                // Total price for this item
                var totalPriceElement = document.createElement("p");
                totalPriceElement.classList.add("total-price");
                totalPriceElement.innerText = "Total: $" + productPrice;

                // Append elements to cart item
                cartItem.appendChild(productNameElement);
                cartItem.appendChild(productPriceElement);
                cartItem.appendChild(quantityInput);
                cartItem.appendChild(totalPriceElement);

                // Append the cart item to the cart section
                var cartSection = document.querySelector(".cart");
                var cartItemsContainer = cartSection.querySelector("#cart-items");
                cartItemsContainer.appendChild(cartItem);

                // Update total price
                updateTotalPrice();

                // Show the "Buy Now" button
                document.getElementById("buy-now-btn").style.display = "block";
            } else {
                button.innerText = "Add to Cart";
                button.classList.remove("added-to-cart");

                // Remove the corresponding cart item from the cart section
                var cartSection = document.querySelector(".cart");
                var cartItemsContainer = cartSection.querySelector("#cart-items");
                var cartItems = cartItemsContainer.querySelectorAll(".cart-item");
                cartItems.forEach(function(item) {
                    if (item.querySelector("h3").innerText === productName) {
                        cartItemsContainer.removeChild(item);
                        updateTotalPrice();
                    }
                });

                // Hide the "Buy Now" button if the cart is empty
                if (cartItemsContainer.children.length === 0) {
                    document.getElementById("buy-now-btn").style.display = "none";
                }
            }
        }

        function updateTotalPrice() {
            var totalPrice = 0;
            var cartSection = document.querySelector(".cart");
            var cartItemsContainer = cartSection.querySelector("#cart-items");
            var cartItems = cartItemsContainer.querySelectorAll(".cart-item");
            cartItems.forEach(function(item) {
                var itemPrice = parseFloat(item.querySelector(".total-price").innerText.replace("Total: $", ""));
                totalPrice += itemPrice;
            });
            var totalPriceElement = document.getElementById("total-price");
            totalPriceElement.innerText = "Total: $" + totalPrice.toFixed(2);
        }

        function updateCartItemTotal(cartItem, productPrice, quantity) {
            var totalPrice = parseFloat(productPrice) * parseInt(quantity);
            cartItem.querySelector(".total-price").innerText = "Total: $" + totalPrice.toFixed(2);
        }

       





        function buyNow() {

        var cartItemsContainer = document.querySelector("#cart-items");
        var ordersItemsContainer = document.querySelector("#orders-items");
        var cartItems = cartItemsContainer.querySelectorAll(".cart-item");

        // Send AJAX request to update the orders table for each item in the cart
        var formData = new FormData();
        cartItems.forEach(function(item) {
            var productId = item.dataset.productId;
            var quantity = item.querySelector("input[type='number']").value;
            formData.append('products[]', productId + ':' + quantity);
        });

        // Create a new XMLHttpRequest object
        var xhr = new XMLHttpRequest();

        // Prepare the POST request
        xhr.open("POST", "orders.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        // Callback function when the state of the request changes
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4) {
                if (xhr.status == 200) {
                    // Handle successful response
                    console.log("Purchase successful.");
                    // Optionally, you can handle any UI updates or redirection here
                } else {
                    // Handle error case
                    console.log("Failed to process purchase.");
                }
            }
        };

    // Send the request with form data
    xhr.send(formData);
        // Move cart items to orders
        cartItems.forEach(function(item) {
            // Clone the item
            var clonedItem = item.cloneNode(true);
            // Remove quantity input from cloned item
            var quantityInput = clonedItem.querySelector("input[type='number']");
            if (quantityInput) {
                quantityInput.parentNode.removeChild(quantityInput);
            }
            // Get the quantity
            var quantity = item.querySelector("input[type='number']").value;
            // Create a text element to display the quantity
            var quantityElement = document.createElement("p");
            quantityElement.innerText = "Quantity: " + quantity;
            // Append the quantity text element to the cloned item
            clonedItem.appendChild(quantityElement);
            // Append the cloned item to orders
            ordersItemsContainer.appendChild(clonedItem);
        });

        // Reset the "Add to Cart" buttons to their initial state
        var addToCartButtons = document.querySelectorAll(".add-to-cart");
        addToCartButtons.forEach(function(button) {
            button.innerText = "Add to Cart";
            button.classList.remove("added-to-cart");
        });

        // Clear cart items
        cartItemsContainer.innerHTML = "";

        // Reset total price
        document.getElementById("total-price").innerText = "Total: $0.00";

        // Hide the "Buy Now" button
        document.getElementById("buy-now-btn").style.display = "none";

        // Show the orders section
        showSection('orders');

        // Prepare the data to be sent
        var formData = new FormData();
        cartItems.forEach(function(item) {
            var productId = item.dataset.productId;
            var quantity = item.querySelector("input[type='number']").value;
            formData.append('products[]', productId + ':' + quantity);
        });

    }
    </script>
</body>
</html>