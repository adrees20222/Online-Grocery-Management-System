<?php
session_start();
$pageTitle = "About Us";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h1 class="display-4 mb-4">About OGMS Grocery</h1>
            <p class="lead text-muted">A project dedicated to delivering high-quality, fresh, and local goods directly to your doorstep with guaranteed care and fast logistics.</p>
            <p>Our goal with the Online Grocery Management System (OGMS) is to modernize the way individuals procure everyday living essentials. Skip the long lines and carry heavy bags. With our service, browsing fresh produce and daily necessities requires simply a touch of your device.</p>
            <a href="category.php" class="btn btn-primary mt-3">Browse our Categories</a>
        </div>
        <div class="col-md-6 text-center">
            <i class="fas fa-shopping-basket fa-10x text-primary shadow-sm p-5 rounded-circle bg-light mb-4"></i>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
