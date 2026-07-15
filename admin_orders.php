<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: index.php?login=1");
    exit;
}

$message = '';
$messageType = '';

// Handle Status Update
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    if ($stmt->execute()) {
        $message = "Order status updated.";
        $messageType = "success";
    } else {
        $message = "Error updating status.";
        $messageType = "danger";
    }
    $stmt->close();
}

// Fetch Orders
$orders = $conn->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - OGMS</title>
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
        <h2 class="mb-4">Manage Orders</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Order History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $orders->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td>Rs <?php echo number_format($row['total_amount'], 2); ?></td>
                                    <td>
                                        <?php
                                        $statusClass = 'secondary';
                                        if ($row['status'] == 'completed')
                                            $statusClass = 'success';
                                        if ($row['status'] == 'cancelled')
                                            $statusClass = 'danger';
                                        if ($row['status'] == 'pending')
                                            $statusClass = 'warning text-dark';
                                        ?>
                                        <span
                                            class="badge bg-<?php echo $statusClass; ?>"><?php echo ucfirst($row['status']); ?></span>
                                    </td>
                                    <td>
                                        <form action="admin_orders.php" method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" style="width: auto;">
                                                <option value="pending" <?php if ($row['status'] == 'pending')
                                                    echo 'selected'; ?>>Pending</option>
                                                <option value="completed" <?php if ($row['status'] == 'completed')
                                                    echo 'selected'; ?>>Completed</option>
                                                <option value="cancelled" <?php if ($row['status'] == 'cancelled')
                                                    echo 'selected'; ?>>Cancelled</option>
                                            </select>
                                            <button type="submit" name="update_status"
                                                class="btn btn-primary btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="order_details.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-info btn-sm text-white"><i class="fas fa-eye"></i> View</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>