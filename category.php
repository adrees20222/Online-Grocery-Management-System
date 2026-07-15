<?php
session_start();
$pageTitle = "Category";
require_once 'db_connect.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">Shop by Category</h1>
        <p class="lead">Discover our wide variety of premium selections grouped just for you.</p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php
        $cats = $conn->query("SELECT * FROM categories");
        if ($cats->num_rows > 0) {
            while ($c = $cats->fetch_assoc()) {
                ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 bg-light text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-box-open fa-3x text-primary mb-3"></i>
                            <h4 class="card-title fw-semibold"><?php echo htmlspecialchars($c['name']); ?></h4>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($c['description']); ?></p>
                            <a href="index.php?category=<?php echo $c['id']; ?>#products" class="btn btn-outline-primary mt-auto">View Products</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<div class="col-12"><p class="text-center">No categories currently available.</p></div>';
        }
        ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
