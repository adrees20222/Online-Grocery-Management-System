<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark no-print" style="width: 280px; min-height: 100vh;">
    <a href="admin_dashboard.php"
        class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4">Admin Panel</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="admin_dashboard.php"
                class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : ''; ?>"
                aria-current="page">
                <i class="fas fa-tachometer-alt me-2"></i>
                Dashboard
            </a>
        </li>
        <li>
            <a href="admin_categories.php"
                class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'admin_categories.php' ? 'active' : ''; ?>">
                <i class="fas fa-list me-2"></i>
                Categories
            </a>
        </li>
        <li>
            <a href="admin_products.php"
                class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'admin_products.php' ? 'active' : ''; ?>">
                <i class="fas fa-box me-2"></i>
                Products
            </a>
        </li>
        <li>
            <a href="admin_orders.php"
                class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'admin_orders.php' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart me-2"></i>
                Orders
            </a>
        </li>
        <li>
            <a href="admin_reports.php"
                class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'admin_reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar me-2"></i>
                Reports
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1"
            data-bs-toggle="dropdown" aria-expanded="false">
            <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="index.php">View Site</a></li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
        </ul>
    </div>
</div>