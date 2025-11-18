# 🎂 SweetWhisk - Online Cake Shop

A modern, full-featured e-commerce web application for an online bakery specializing in cakes, cupcakes, donuts, and desserts. Built with PHP and MySQL, SweetWhisk offers a delightful shopping experience with a beautiful pink and gold themed interface.

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Configuration](#configuration)
- [Project Structure](#project-structure)
- [Usage](#usage)
- [Admin Panel](#admin-panel)
- [Payment Integration](#payment-integration)
- [Screenshots](#screenshots)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### Customer Features
- **User Authentication**
  - Secure user registration and login
  - Password encryption using PHP's password_hash
  - Remember me functionality
  - Session management

- **Product Browsing**
  - Dynamic product catalog with category filtering
  - Beautiful product cards with images
  - Category-based navigation (Cakes, Cupcakes, Donuts, Desserts)
  - Responsive grid layout

- **Shopping Cart**
  - Add/remove products
  - Update quantities
  - Real-time cart total calculation
  - Session-based cart management
  - Promotional offers:
    - 10% discount on orders above ₹800
    - Free cupcake on orders above ₹1500

- **Checkout System**
  - Multi-step checkout process
  - Shipping information form
  - Multiple payment options:
    - Cash on Delivery (COD)
    - Razorpay online payment integration
  - Order summary with itemized billing

- **Order Management**
  - Order confirmation page
  - Order history tracking
  - Detailed order status

- **Contact & Support**
  - Contact form for customer inquiries
  - Email and phone support information

### Admin Features
- **Admin Dashboard**
  - Key metrics overview:
    - Total revenue
    - Total orders
    - Total customers
    - Total products
    - Total messages
  - Sales analytics with Chart.js:
    - Last 7 days sales trend (line chart)
    - Top selling products (doughnut chart)
  - Recent orders table

- **Product Management**
  - Add new products
  - Edit existing products
  - Delete products
  - Upload product images
  - Manage stock levels
  - Category assignment

- **Order Management**
  - View all orders
  - Update order status
  - View detailed order information
  - Customer details

- **Customer Management**
  - View all registered customers
  - Customer information and statistics

- **Contact Messages**
  - View customer inquiries
  - Message management

- **Admin Settings**
  - Update admin profile
  - Change password
  - System configuration

## 🛠️ Tech Stack

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with custom properties
  - Flexbox & Grid layouts
  - Responsive design
  - Custom animations and transitions
- **JavaScript** - Interactive features
  - Form validation
  - Dynamic filtering
  - Cart management
- **Font Awesome 6.4.0** - Icons
- **Google Fonts** - Typography (Lobster, Nunito, Playfair Display, Poppins)
- **Chart.js** - Data visualization for admin dashboard

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL** - Database management
- **MySQLi** - Database connectivity

### Payment Integration
- **Razorpay** - Online payment gateway

## 📦 Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP/LAMP (recommended for local development)

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/MONESHMergu/online-beakery-management-sys.git
   cd online-beakery-management-sys
   ```

2. **Set up web server**
   - Copy the project folder to your web server's document root
   - For XAMPP: `C:\xampp\htdocs\SweetWhisk`
   - For WAMP: `C:\wamp64\www\SweetWhisk`

3. **Configure the database connection**
   - Edit `config/database.php` or `db_connect.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'SweetWhisk');
     ```

4. **Import the database**
   - Access phpMyAdmin at `http://localhost/phpmyadmin`
   - Create a new database named `SweetWhisk`
   - Import the `database.sql` file
   - Run additional setup scripts if needed:
     - `create_tables.php`
     - `create_product_images.php`
     - `populate_sw_products.php`

5. **Configure Razorpay (optional)**
   - Edit `config/razorpay_config.php`
   - Add your Razorpay API keys:
     ```php
     $razorpay_key_id = 'your_razorpay_key_id';
     $razorpay_key_secret = 'your_razorpay_key_secret';
     ```

6. **Set up image directories**
   - Create `images/products/` directory for product images
   - Ensure proper write permissions (755 or 777)

7. **Access the application**
   - Open your browser and navigate to:
     - Customer site: `http://localhost/SweetWhisk/`
     - Admin panel: `http://localhost/SweetWhisk/admin/admin_login.php`

## 🗄️ Database Setup

### Main Tables

1. **sw_users** - User accounts
   - id (INT, AUTO_INCREMENT, PRIMARY KEY)
   - username (VARCHAR)
   - email (VARCHAR, UNIQUE)
   - password (VARCHAR, hashed)
   - created_at (TIMESTAMP)
   - last_login (TIMESTAMP)

2. **sw_products** - Product catalog
   - id (INT, AUTO_INCREMENT, PRIMARY KEY)
   - name (VARCHAR)
   - description (TEXT)
   - price (DECIMAL)
   - category (VARCHAR)
   - image (VARCHAR)
   - stock (INT)
   - created_at (TIMESTAMP)

3. **sw_orders** - Order records
   - id (INT, AUTO_INCREMENT, PRIMARY KEY)
   - user_id (INT, FOREIGN KEY)
   - order_number (VARCHAR)
   - total_amount (DECIMAL)
   - order_status (VARCHAR)
   - payment_method (VARCHAR)
   - shipping details (TEXT)
   - created_at (TIMESTAMP)

4. **sw_order_items** - Order line items
   - id (INT, AUTO_INCREMENT, PRIMARY KEY)
   - order_id (INT, FOREIGN KEY)
   - product_id (INT, FOREIGN KEY)
   - quantity (INT)
   - price (DECIMAL)

5. **sw_contact_messages** - Customer inquiries
   - id (INT, AUTO_INCREMENT, PRIMARY KEY)
   - name (VARCHAR)
   - email (VARCHAR)
   - subject (VARCHAR)
   - message (TEXT)
   - created_at (TIMESTAMP)

6. **admin** - Admin accounts
   - id (INT, AUTO_INCREMENT, PRIMARY KEY)
   - username (VARCHAR)
   - email (VARCHAR, UNIQUE)
   - password (VARCHAR, hashed)
   - created_at (TIMESTAMP)

### Setup Scripts

Run these PHP files in order to set up the database:
1. `create_tables.php` - Creates all necessary tables
2. `create_order_tables.php` - Creates order-related tables
3. `create_contact_messages_table.php` - Creates contact messages table
4. `create_admin_table.php` - Creates admin table
5. `populate_sw_products.php` - Populates sample products

## ⚙️ Configuration

### Database Configuration
Located in `config/database.php` and `db_connect.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'SweetWhisk');
```

### Razorpay Configuration
Located in `config/razorpay_config.php`:
```php
$razorpay_key_id = 'your_razorpay_key_id';
$razorpay_key_secret = 'your_razorpay_key_secret';
```

### Session Configuration
Sessions are used throughout the application for:
- User authentication
- Shopping cart
- Admin authentication
- Flash messages

## 📁 Project Structure

```
SweetWhisk/
├── admin/                          # Admin panel
│   ├── admin_dashboard.php        # Dashboard with analytics
│   ├── admin_login.php            # Admin login
│   ├── admin_logout.php           # Admin logout
│   ├── admin_sidebar.php          # Sidebar navigation
│   ├── admin_settings.php         # Admin settings
│   ├── admin_style.css            # Admin panel styles
│   ├── contact_messages.php       # View contact messages
│   ├── customers.php              # Customer management
│   ├── edit_product.php           # Edit product form
│   ├── orders.php                 # Order management
│   ├── products.php               # Product management
│   └── view_order.php             # Order details
│
├── config/                         # Configuration files
│   ├── database.php               # Database config
│   ├── db_connect.php             # Database connection
│   └── razorpay_config.php        # Razorpay API keys
│
├── includes/                       # Reusable components
│   ├── db_connect.php             # Database connection
│   ├── footer.php                 # Footer component
│   ├── footer_new.php             # Updated footer
│   └── header.php                 # Header/navigation
│
├── images/                         # Image assets
│   ├── products/                  # Product images
│   └── ...                        # Other images
│
├── css/                           # Stylesheets
│   └── style.css                  # Main stylesheet
│
├── js/                            # JavaScript files
│   └── main.js                    # Main JavaScript
│
├── home.php                       # Landing page
├── login.php                      # User login
├── signup.php                     # User registration
├── logout.php                     # User logout
├── Products1.php                  # Product catalog
├── cart1.php                      # Shopping cart
├── checkout.php                   # Checkout page
├── process_order.php              # Order processing
├── razorpay_checkout.php          # Razorpay payment
├── payment_callback.php           # Payment callback handler
├── order_confirmation.php         # Order confirmation
├── order_success.php              # Order success page
├── orders.php                     # User order history
├── contact.php                    # Contact form
├── about.php                      # About page
├── database.sql                   # Database schema
└── README.md                      # This file
```

## 🚀 Usage

### For Customers

1. **Registration & Login**
   - Navigate to the signup page
   - Create an account with username, email, and password
   - Login with your credentials

2. **Browse Products**
   - View all products on the Products page
   - Filter by category (All, Cakes, Cupcakes, Donuts, Desserts)
   - Click on products to view details

3. **Shopping**
   - Click "Add to Cart" icon on product cards
   - View cart by clicking the cart icon in header
   - Update quantities or remove items
   - Proceed to checkout

4. **Checkout**
   - Fill in shipping information
   - Select payment method (COD or Razorpay)
   - Review order summary
   - Place order

5. **View Orders**
   - Access order history from user menu
   - View order details and status

### For Administrators

1. **Admin Login**
   - Navigate to `/admin/admin_login.php`
   - Login with admin credentials

2. **Dashboard**
   - View key metrics and analytics
   - Monitor sales trends
   - Check recent orders

3. **Manage Products**
   - Add new products with images
   - Edit product details
   - Update stock levels
   - Delete products

4. **Manage Orders**
   - View all orders
   - Update order status
   - View customer details

5. **View Messages**
   - Check customer inquiries
   - Respond to contact form submissions

## 👨‍💼 Admin Panel

### Access
- URL: `http://localhost/SweetWhisk/admin/admin_login.php`
- Default credentials: Set during admin table creation

### Features

**Dashboard Analytics**
- Real-time metrics cards
- Sales trend graph (Last 7 days)
- Top selling products chart
- Recent orders table

**Product Management**
- CRUD operations for products
- Image upload functionality
- Stock management
- Category assignment

**Order Management**
- Order listing with filters
- Status updates
- Customer information
- Order details view

**Customer Management**
- Customer listing
- Registration statistics
- Contact information

**Settings**
- Profile management
- Password change
- System configuration

## 💳 Payment Integration

### Razorpay Setup

1. **Create Razorpay Account**
   - Sign up at [razorpay.com](https://razorpay.com)
   - Complete KYC verification

2. **Get API Keys**
   - Navigate to Settings > API Keys
   - Generate new API keys (Test/Live)

3. **Configure Application**
   - Add keys to `config/razorpay_config.php`
   ```php
   $razorpay_key_id = 'rzp_test_xxxxxxxxxxxxx';
   $razorpay_key_secret = 'xxxxxxxxxxxxxxxxxxxxxxx';
   ```

4. **Testing**
   - Use Razorpay test cards for testing
   - Monitor transactions in Razorpay dashboard

### Payment Flow

1. Customer selects Razorpay at checkout
2. Redirected to `razorpay_checkout.php`
3. Razorpay payment modal opens
4. Payment processed
5. Callback to `payment_callback.php`
6. Order status updated
7. Redirect to success/failure page

## 🎨 Design Theme

### Color Palette
- Primary Pink: `#ffd6e0`
- Primary Gold: `#ffe082`
- Primary Cream: `#fff8f0`
- Highlight Gold: `#ffd54f`
- Text Dark: `#4e2a3a`
- Accent Pink: `#c2185b`

### Typography
- Headers: Lobster (cursive)
- Subheadings: Playfair Display (serif)
- Body: Nunito (sans-serif)
- Admin: Poppins (sans-serif)

### Design Elements
- Border Radius: 22px for cards
- Box Shadow: Soft pink shadows
- Gradient Backgrounds: Pink to gold
- Circular Product Images: 130px with pink border
- Hover Effects: Lift and shadow increase

## 🔒 Security Features

- **Password Hashing**: Using PHP's `password_hash()` and `password_verify()`
- **Prepared Statements**: MySQLi prepared statements to prevent SQL injection
- **Session Security**: Secure session management
- **Input Sanitization**: Using `htmlspecialchars()` for output
- **CSRF Protection**: Recommended to implement CSRF tokens
- **XSS Prevention**: Input validation and output encoding

## 📱 Responsive Design

The application is fully responsive and works on:
- Desktop (1200px+)
- Laptop (992px - 1199px)
- Tablet (768px - 991px)
- Mobile (320px - 767px)

## 🐛 Known Issues / Future Enhancements

### To Do
- [ ] Implement forgot password functionality
- [ ] Add email notifications for orders
- [ ] Implement CSRF protection
- [ ] Add product reviews and ratings
- [ ] Implement advanced search
- [ ] Add wishlist feature
- [ ] Multi-image support for products
- [ ] PDF invoice generation
- [ ] SMS notifications
- [ ] Admin analytics export

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👥 Authors

- **Monesh Mergu** - Initial work - [MONESHMergu](https://github.com/MONESHMergu)

## 🙏 Acknowledgments

- Font Awesome for icons
- Google Fonts for typography
- Chart.js for data visualization
- Razorpay for payment gateway
- All contributors and testers

## 📞 Support

For support and queries:
- Email: moneshmergu@gmail.com
- Phone: +91 9699545020
- Location: Solapur, Maharashtra, India

## 🌐 Repository

GitHub: [https://github.com/MONESHMergu/online-beakery-management-sys](https://github.com/MONESHMergu/online-beakery-management-sys)

---

**Made with ❤️ and 🍰 by Monesh Mergu**
