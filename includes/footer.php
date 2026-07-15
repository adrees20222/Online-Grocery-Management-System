<footer class="bg-dark text-white text-center py-3 mt-auto">
    <div class="container">
        <p class="mb-0">Online Grocery Management System &copy; <?php echo date('Y'); ?></p>
    </div>
</footer>

<?php
// Include modals if user is not logged in
if (!isset($_SESSION['user_id'])) {
    include_once 'auth_modals.php';
}
?>
<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>