# 📚 Kitaab - E-commerce Book Store

A full-stack web application for an online bookstore built with PHP, MySQL, HTML, CSS, and JavaScript.

## ✨ Features

- **User Authentication**
  - User registration and login system
  - Session management
  - Password protection

- **Product Management**
  - Browse available books
  - View product details with images
  - Dynamic product display from database

- **Shopping Cart**
  - Add/remove items to cart
  - Quantity management
  - Real-time price calculation
  - Persistent cart during session

- **Order Management**
  - Complete purchase workflow
  - Order history tracking
  - User order dashboard

- **User Account**
  - Profile management
  - Update personal information
  - Account deletion option

## 🚀 Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: Apache (XAMPP recommended)

## 📋 Prerequisites

- XAMPP or similar local server environment
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Safari, Edge)

## ⚙️ Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/kitaab.git
   cd kitaab
   ```

2. **Set up XAMPP**
   - Download and install [XAMPP](https://www.apachefriends.org/)
   - Start Apache and MySQL services

3. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `kitaab`
   - Import the database structure using the SQL commands in `db.txt`

4. **Configure the project**
   - Copy project files to `C:\xampp\htdocs\kitaab\` (Windows) or `/opt/lampp/htdocs/kitaab/` (Linux)
   - Update database connection parameters in PHP files if needed:
     ```php
     $host = "localhost";
     $username = "root"; 
     $db_password = ""; 
     $database = "kitaab";
     ```

5. **Access the application**
   - Open your browser and navigate to `http://localhost/kitaab/`

## 🗄️ Database Schema

### Tables

- **User**: Stores user account information
- **products**: Contains book inventory and details
- **cart**: Manages shopping cart items
- **orders**: Tracks completed purchases
- **login**: Maintains login session history

### Key Relationships

- Users can have multiple cart items and orders
- Each order is linked to specific products and users
- Cart items are temporary, orders are permanent records

## 🎯 Usage

1. **Registration/Login**
   - New users: Sign up with name, email, password, address, and phone
   - Existing users: Login with email and password

2. **Shopping**
   - Browse available books on the home page
   - Click "Add to Cart" to add items
   - Navigate to Cart section to review items
   - Adjust quantities as needed

3. **Checkout**
   - Click "Buy Now" in the cart
   - Items move to order history
   - Cart is cleared after successful purchase

4. **Account Management**
   - View profile information in Account section
   - Update personal details
   - View order history

## 📁 File Structure

```
kitaab/
├── index.php              # User registration page
├── login.php              # User login page
├── success.php            # Main dashboard (post-login)
├── orders.php             # Order processing
├── buynow.php             # Purchase handling
├── addToCart.php          # Cart management
├── update_purchased.php   # Purchase updates
├── style.css              # Login/registration styles
├── stylelog.css           # Dashboard styles
├── index.js               # Client-side JavaScript
├── db.txt                 # Database schema
├── bok.jpg                # Logo/favicon
└── README.md              # Project documentation
```

## 🔧 Configuration

### Database Connection
Update connection parameters in all PHP files:
```php
$host = "localhost";        // Database host
$username = "root";         // Database username
$db_password = "";          // Database password
$database = "kitaab";       // Database name
```

### File Paths
Ensure image paths and includes are correctly set for your server environment.

## 🚨 Security Notes

**Important**: This is a development/learning project. For production use, implement:

- Password hashing (currently stores plain text)
- SQL injection protection (use prepared statements consistently)
- Input validation and sanitization
- HTTPS enforcement
- Session security measures
- Cross-Site Request Forgery (CSRF) protection

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 🐛 Known Issues

- Passwords are stored in plain text (security concern)
- Limited input validation
- Basic error handling
- No email verification system

## 🔮 Future Enhancements

- [ ] Password encryption
- [ ] Email verification
- [ ] Payment gateway integration
- [ ] Advanced search and filtering
- [ ] Product reviews and ratings
- [ ] Admin panel for inventory management
- [ ] Mobile responsive design improvements
- [ ] Order status tracking

## 📧 Contact

For questions or support, please open an issue on GitHub.

---

**Made with ❤️ for book lovers everywhere**