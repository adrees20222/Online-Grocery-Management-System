<?php
session_start();
$pageTitle = "Contact Us";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container py-5">
    <div class="row g-5">
        <div class="col-md-6">
            <h1 class="mb-4">Get in Touch</h1>
            <p class="text-muted mb-4">Have inquiries? Experiencing issues? Reach out to us directly through the form provided or via our physical contact channels.</p>
            
            <ul class="list-unstyled">
                <li class="mb-3">
                    <i class="fas fa-map-marker-alt text-primary fa-lg me-2"></i>
                    <strong>Address:</strong> Chowk Azam, Layyah, Punjab, Pakistan
                </li>
                <li class="mb-3">
                    <i class="fas fa-phone-alt text-primary fa-lg me-2"></i>
                    <strong>Phone:</strong> +92 300 1234567
                </li>
                <li class="mb-3">
                    <i class="fas fa-envelope text-primary fa-lg me-2"></i>
                    <strong>Email:</strong> ogms@mail.com
                </li>
            </ul>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
