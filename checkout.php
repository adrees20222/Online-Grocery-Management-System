<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?login=1");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process Order
    $user_id = $_SESSION['user_id'];
    $total_amount = 0;

    // Calculate total
    $ids = implode(',', array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[$row['id']] = $row;
        $total_amount += $row['price'] * $_SESSION['cart'][$row['id']];
    }

    // Create Order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("id", $user_id, $total_amount);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Insert Order Items and Update Stock
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

        foreach ($_SESSION['cart'] as $pid => $qty) {
            $price = $products[$pid]['price'];
            $stmt_item->bind_param("iiid", $order_id, $pid, $qty, $price);
            $stmt_item->execute();

            $stmt_stock->bind_param("ii", $qty, $pid);
            $stmt_stock->execute();
        }

        // Clear Cart from Session
        unset($_SESSION['cart']);

        // Clear Cart from Database (Persistent Cart)
        $stmt_clear = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
        $stmt_clear->bind_param("i", $user_id);
        $stmt_clear->execute();

        $message = "Order placed successfully! Order ID: #" . $order_id;
        $messageType = "success";
    } else {
        $message = "Error placing order.";
        $messageType = "danger";
    }
}

$pageTitle = "Checkout";
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch user details for shipping
$stmt_user = $conn->prepare("SELECT name, phone_number, address, town, region, postcode_zip, country FROM users WHERE id = ?");
$stmt_user->bind_param("i", $_SESSION['user_id']);
$stmt_user->execute();
$user_info = $stmt_user->get_result()->fetch_assoc();
?>

<main class="container mb-5">
    <h2 class="mb-4">Checkout</h2>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <?php echo $message; ?>
            <?php if ($messageType == 'success'): ?>
                <p class="mb-0 mt-2"><a href="orders.php" class="btn btn-outline-success">View Your Orders</a></p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php
                            $total = 0;
                            $ids = implode(',', array_keys($_SESSION['cart']));
                            if ($ids) {
                                $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
                                while ($row = $result->fetch_assoc()) {
                                    $qty = $_SESSION['cart'][$row['id']];
                                    $subtotal = $row['price'] * $qty;
                                    $total += $subtotal;
                                    ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="my-0"><?php echo htmlspecialchars($row['name']); ?></h6>
                                            <small class="text-muted">Quantity: <?php echo $qty; ?></small>
                                        </div>
                                        <span class="text-muted">Rs <?php echo number_format($subtotal, 2); ?></span>
                                    </li>
                                <?php
                                }
                            }
                            ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total (Rs)</span>
                                <strong>Rs <?php echo number_format($total, 2); ?></strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Shipping Details</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($user_info['name']); ?></p>
                        <p class="mb-1 text-muted"><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($user_info['phone_number']); ?></p>
                        <hr class="my-2">
                        <p class="mb-1 text-muted"><i class="fas fa-map-marker-alt"></i> <strong>Address:</strong> <?php echo htmlspecialchars($user_info['address']); ?></p>
                        <p class="mb-1 text-muted ps-3"><strong>Town:</strong> <?php echo htmlspecialchars($user_info['town']); ?></p>
                        <p class="mb-1 text-muted ps-3"><strong>Region:</strong> <?php echo htmlspecialchars($user_info['region']); ?></p>
                        <p class="mb-1 text-muted ps-3"><strong>Postcode/Zip:</strong> <?php echo htmlspecialchars($user_info['postcode_zip']); ?></p>
                        <p class="mb-0 text-muted ps-3"><strong>Country:</strong> <?php echo htmlspecialchars($user_info['country']); ?></p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Payment</h5>
                    </div>
                    <div class="card-body">
                        <form action="checkout.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select class="form-select" disabled>
                                    <option selected>Cash on Delivery</option>
                                </select>
                                <div class="form-text">Currently, we only support Cash on Delivery.</div>
                            </div>
                            <button type="submit" class="btn btn-success w-100 btn-lg">Confirm Order</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>