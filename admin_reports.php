<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: index.php?login=1");
    exit;
}

// Fetch Sales Data (Completed Orders)
$sales_query = "SELECT o.id, u.name as user_name, o.total_amount, o.created_at 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.status = 'completed' 
                ORDER BY o.created_at DESC";
$sales = $conn->query($sales_query);
$total_sales = 0;

// Fetch Stock Data
$stock_query = "SELECT * FROM products ORDER BY stock ASC";
$stock = $conn->query($stock_query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - OGMS</title>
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
        <h2 class="mb-4">Reports</h2>

        <ul class="nav nav-tabs mb-4" id="reportTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales"
                    type="button" role="tab" aria-controls="sales" aria-selected="true">Sales Report</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="stock-tab" data-bs-toggle="tab" data-bs-target="#stock" type="button"
                    role="tab" aria-controls="stock" aria-selected="false">Stock Report</button>
            </li>
        </ul>

        <div class="tab-content" id="reportTabsContent">
            <!-- Sales Report Tab -->
            <div class="tab-pane fade show active" id="sales" role="tabpanel" aria-labelledby="sales-tab">
                <div class="card">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Sales Report (Completed Orders)</h5>
                        <button onclick="printDiv('sales-table', 'Sales Report')" class="btn btn-light btn-sm"><i
                                class="fas fa-print"></i> Print</button>
                    </div>
                    <div class="card-body">
                        <div id="sales-table" class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($sales->num_rows > 0) {
                                        while ($row = $sales->fetch_assoc()) {
                                            $total_sales += $row['total_amount'];
                                            ?>
                                            <tr>
                                                <td>#<?php echo $row['id']; ?></td>
                                                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                                <td>Rs <?php echo number_format($row['total_amount'], 2); ?></td>
                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center'>No sales found.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary">
                                        <td colspan="3" class="text-end"><strong>Total Revenue</strong></td>
                                        <td><strong>Rs <?php echo number_format($total_sales, 2); ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="text-muted small mt-2">Generated on: <?php echo date('F d, Y h:i A'); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Report Tab -->
            <div class="tab-pane fade" id="stock" role="tabpanel" aria-labelledby="stock-tab">
                <div class="card">
                    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Stock Report</h5>
                        <button onclick="printDiv('stock-table', 'Stock Report')" class="btn btn-dark btn-sm"><i
                                class="fas fa-print"></i> Print</button>
                    </div>
                    <div class="card-body">
                        <div id="stock-table" class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Product ID</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Current Stock</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $stock->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td>Rs <?php echo number_format($row['price'], 2); ?></td>
                                            <td><strong><?php echo $row['stock']; ?></strong></td>
                                            <td>
                                                <?php if ($row['stock'] == 0): ?>
                                                    <span class="badge bg-danger">Out of Stock</span>
                                                <?php elseif ($row['stock'] < 10): ?>
                                                    <span class="badge bg-warning text-dark">Low Stock</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">In Stock</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            <div class="text-muted small mt-2">Generated on: <?php echo date('F d, Y h:i A'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function printDiv(divId, title) {
            var content = document.getElementById(divId).innerHTML;
            var printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>' + title + '</title>');
            printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
            printWindow.document.write('</head><body>');
            printWindow.document.write('<div class="container mt-4">');
            printWindow.document.write('<h2 class="mb-4 text-center">' + title + '</h2>');
            printWindow.document.write(content);
            printWindow.document.write('</div>');
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.focus();
            // Wait for CSS to load
            setTimeout(function () {
                printWindow.print();
                printWindow.close();
            }, 1000);
        }
    </script>
</body>

</html>