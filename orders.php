<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?login=1");
    exit;
}

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");

$pageTitle = "My Orders";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container mb-5">
    <h2 class="mb-4">My Orders</h2>

    <?php if ($orders->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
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
                                <span class="badge bg-<?php echo $statusClass; ?>"><?php echo ucfirst($row['status']); ?></span>
                            </td>
                            <td>
                                <a href="order_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">View
                                    Details</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            You have no orders yet. <a href="index.php" class="alert-link">Start shopping</a>.
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>