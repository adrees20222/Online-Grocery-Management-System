<?php
session_start();
require_once 'db_connect.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: index.php?login=1");
    exit;
}

// Fetch stats
$product_count = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
$order_count = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];
$user_count = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$total_sales = $conn->query("SELECT SUM(total_amount) FROM orders WHERE status='completed'")->fetch_row()[0];

$pageTitle = "Admin Dashboard";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - OGMS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-wrap: nowrap;
            overflow-x: hidden;
        }
    </style>
</head>

<body>

    <?php include 'includes/admin_sidebar.php'; ?>

    <div class="container-fluid p-4">
        <h2 class="mb-4">Dashboard Overview</h2>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body">
                        <h5 class="card-title">Products</h5>
                        <p class="card-text display-4"><?php echo $product_count; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body">
                        <h5 class="card-title">Orders</h5>
                        <p class="card-text display-4"><?php echo $order_count; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning text-dark h-100">
                    <div class="card-body">
                        <h5 class="card-title">Users</h5>
                        <p class="card-text display-4"><?php echo $user_count; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger h-100">
                    <div class="card-body">
                        <h5 class="card-title">Total Sales</h5>
                        <p class="card-text display-4">Rs <?php echo number_format($total_sales ?? 0, 2); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>