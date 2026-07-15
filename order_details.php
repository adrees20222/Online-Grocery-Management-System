<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?login=1");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Fetch Order
if ($role == 'admin') {
    $stmt = $conn->prepare("SELECT o.*, u.name as user_name, u.email_id as user_email, u.phone_number as user_phone, u.address as user_address FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->bind_param("i", $order_id);
} else {
    $stmt = $conn->prepare("SELECT o.*, u.name as user_name, u.email_id as user_email, u.phone_number as user_phone, u.address as user_address FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
    $stmt->bind_param("ii", $order_id, $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Order not found or access denied.";
    exit;
}

$order = $result->fetch_assoc();

// Fetch Order Items
$stmt_items = $conn->prepare("SELECT oi.*, p.name as product_name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result();

$pageTitle = "Order #" . $order_id;
if ($role == 'admin') {
    // Admin View
    include 'includes/header.php'; // Need to manually include header for admin pages if not using sidebar layout completely
    // But admin pages usually have sidebar. Let's use a simple layout for details or reuse admin layout.
    // For simplicity, let's just use the standard header/footer but add a back link appropriate for role.
} else {
    include 'includes/header.php';
    include 'includes/navbar.php';
}
?>

<?php if ($role == 'admin'): ?>
    <!-- Admin specific container style -->
    <div class="d-flex">
        <?php include 'includes/admin_sidebar.php'; ?>
        <div class="container-fluid p-4">
        <?php else: ?>
            <main class="container mb-5">
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Order #<?php echo $order_id; ?> Details</h2>
                <?php if ($role == 'admin'): ?>
                    <a href="admin_orders.php" class="btn btn-secondary">Back to Orders</a>
                <?php else: ?>
                    <a href="orders.php" class="btn btn-secondary">Back to My Orders</a>
                <?php endif; ?>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    Order Information
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Date:</strong>
                                <?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></p>
                            <p><strong>Status:</strong> <span
                                    class="badge bg-secondary"><?php echo ucfirst($order['status']); ?></span></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Customer:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
                            <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
                            <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($order['user_phone']); ?></p>
                            <p class="mb-1"><strong>Shipping Address:</strong> <?php echo htmlspecialchars($order['user_address']); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    Items
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total = 0;
                                while ($item = $items->fetch_assoc()):
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if ($item['image']): ?>
                                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt=""
                                                        style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;">
                                                <?php endif; ?>
                                                <?php echo htmlspecialchars($item['product_name']); ?>
                                            </div>
                                        </td>
                                        <td>Rs <?php echo number_format($item['price'], 2); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>Rs <?php echo number_format($subtotal, 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                                    <td><strong>Rs <?php echo number_format($total, 2); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php if ($role == 'admin'): ?>
        </div>
    </div>
    <!-- Bootstrap JS for Admin -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
<?php else: ?>
    </main>
    <?php include 'includes/footer.php'; ?>
<?php endif; ?>