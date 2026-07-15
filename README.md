# Online Grocery Management System (OGMS)

A secure, modern, and robust Object-Oriented PHP and MySQL web application designed to streamline grocery shopping operations and store inventory management. This project features a clean separation of concerns, secure authentication mechanisms, responsive interfaces for both customers and administrators, dynamic shopping cart capabilities, and comprehensive reporting tools.

---

## 🚀 Key Features

### 🛒 Customer Portal
- **User Registration & Secure Login:** Session-based user profiles with dynamic registration validation.
- **Dynamic Catalog Browsing:** Browse products by categories or search with filters (name, category, price).
- **Interactive Shopping Cart:** Real-time updates (add, update quantities, remove items) persisted in database-backed sessions.
- **Checkout & Order Placement:** Seamless checkout process tracking shipping details and total amounts.
- **Order History:** Track user orders and order statuses (`pending`, `completed`, `cancelled`).

### 🔑 Administrative Dashboard
- **Catalogue & Category Management:** Create, view, update, and delete product categories to organize store catalogs.
- **Product Inventory Management:** Add, edit, or delete items, set price/cost price details, update stock numbers, and upload product images.
- **Order Administration:** Track all customer orders, inspect detailed order items, and transition statuses.
- **Stock & Sales Reports:**
  - **Sales Report:** Real-time revenue summary showing completed orders, date-wise reports, and total sales.
  - **Stock Report:** Visual indicators for stock levels (In Stock, Low Stock, Out of Stock).
  - **Print Utility:** Integrated printer-friendly layouts for immediate offline auditing.

---

## 🛠️ Architecture & Technical Stack

### Backend
- **Core Language:** PHP 8.x (Object-Oriented Programming paradigm)
- **Database:** MySQL (relational structure with cascading deletes and foreign keys)
- **OOP Domain Model:** Implements clean inheritance using an abstract `Person` class extended by specialized `Customer` and `Admin` classes.
- **Security Practices:**
  - **SQL Injection Prevention:** Utilizes prepared statements (`mysqli_stmt`) for all dynamic queries.
  - **Password Hashing:** Implements one-way secure hashing with PHP's `password_hash` (bcrypt).
  - **Session-Based Authentication:** Dynamic, role-based checks for secure routing (preventing unauthorized dashboard access).

### Frontend
- **Styling:** Bootstrap 5 (Responsive Layouts) & FontAwesome 6 (Vector Icons).
- **Asynchronous Operations:** Vanilla JavaScript Fetch API (AJAX) for forms (such as dynamic login and registration modal handling) to deliver a modern feel without blocking page reloads.

---

## 📂 Project Structure

```text
ogms/
├── classes/
│   ├── Database.php        # Database connection handler (MySQLi)
│   └── User.php            # Abstract Person class, Customer & Admin classes (OOP Logic)
├── includes/
│   ├── admin_sidebar.php   # Admin Navigation Sidebar
│   ├── auth_modals.php     # Dynamic Login & Registration Bootstrap modals
│   ├── footer.php          # Global footer and JS script imports
│   ├── header.php          # Global head definitions and CSS imports
│   └── navbar.php          # Customer Navigation Bar
├── uploads/                # Stores uploaded product images
├── database_schema.sql     # Database schema structure
├── db_connect.php          # Global DB connection bootstrap
├── style.css               # Custom theme overrides
└── [page_files].php        # User-facing and Admin panel modules
```

---

## 🔧 Installation & Setup

Follow these steps to deploy the application on your local machine using a PHP/MySQL server environment (e.g., XAMPP, WAMP, or Laragon).

### Prerequisites
- **Web Server:** Apache (with PHP 7.4 or newer)
- **Database Server:** MySQL / MariaDB
- **Git** (for version control)

### Step 1: Clone the Repository
Clone this repository into your local web root directory (e.g., `htdocs` for XAMPP):
```bash
git clone https://github.com/adrees20222/Online-Grocery-Management-System.git
cd Online-Grocery-Management-System
```

### Step 2: Set Up the Database
1. Start Apache and MySQL on your web server stack (e.g., XAMPP Control Panel).
2. Open your web browser and navigate to `http://localhost/phpmyadmin/`.
3. Import the `database_schema.sql` file:
   - Create a new database named `ogms_db` (or let the schema file create it automatically).
   - Go to the **Import** tab, select the `database_schema.sql` file in the root of the project, and click **Go**.

### Step 3: Configure Database Connection
If you are using custom database credentials (different host, user, or password):
1. Open `classes/Database.php`.
2. Edit the database credentials accordingly:
   ```php
   private $host = "localhost";
   private $username = "your_username";
   private $password = "your_password";
   private $dbname = "ogms_db";
   ```

### Step 4: Run the Application
1. Open your browser and navigate to:
   ```text
   http://localhost/ogms/
   ```
2. You should see the customer portal homepage.

### Step 5: Setup Administrator Account
To access the Admin Panel, you need to create an administrator user:
1. Navigate to:
   ```text
   http://localhost/ogms/add_admin.php
   ```
2. Fill out the administrative profile form and set a secure password.
3. Click **Create Admin**.
4. Once created, delete the `add_admin.php` file from the server for security:
   ```bash
   # Windows PowerShell
   Remove-Item add_admin.php
   
   # Linux/macOS
   rm add_admin.php
   ```
5. You can now login as an Admin and access the dashboard at `admin_dashboard.php`.

---

## 📝 License

Distributed under the MIT License. See `LICENSE` for more information.

---

## 👥 Contact

**Muhammad Adrees**  
GitHub: [@adrees20222](https://github.com/adrees20222)  
