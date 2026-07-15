<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Function to sync cart item with DB
function syncCartItem($conn, $user_id, $product_id, $quantity) {
    if ($quantity > 0) {
        // Insert or Update
        $stmt = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantity = ?");
        $stmt->bind_param("iiii", $user_id, $product_id, $quantity, $quantity);
        $stmt->execute();
        $stmt->close();
    } else {
        // Delete
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Handle Add to Cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = (int) $_POST['quantity'];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    // Sync with DB if logged in
    if (isset($_SESSION['user_id'])) {
        syncCartItem($conn, $_SESSION['user_id'], $product_id, $_SESSION['cart'][$product_id]);
    }

    // Set success message
    $_SESSION['flash_success'] = "Product added to cart successfully!";

    // Redirect back to the previous page
    if (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        header("Location: index.php");
    }
    exit;
}

// Handle Update Cart
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $pid => $qty) {
        if ($qty > 0) {
            $_SESSION['cart'][$pid] = (int) $qty;
        } else {
            unset($_SESSION['cart'][$pid]);
        }
        
        // Sync with DB if logged in
        if (isset($_SESSION['user_id'])) {
            syncCartItem($conn, $_SESSION['user_id'], $pid, (int)$qty);
        }
    }
    header("Location: cart.php");
    exit;
}

// Handle Remove Item
if (isset($_GET['remove'])) {
    $pid = $_GET['remove'];
    unset($_SESSION['cart'][$pid]);

    // Sync with DB if logged in
    if (isset($_SESSION['user_id'])) {
        syncCartItem($conn, $_SESSION['user_id'], $pid, 0);
    }

    header("Location: cart.php");
    exit;
}

$pageTitle = "Shopping Cart";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container mb-5">
    <h2 class="mb-4">Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="alert alert-info">
            Your cart is empty. <a href="index.php" class="alert-link">Go shopping</a>.
        </div>
    <?php else: ?>
        <form action="cart.php" method="POST">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($row['image']): ?>
                                                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt=""
                                                    style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($row['name']); ?>
                                        </div>
                                    </td>
                                    <td>Rs <?php echo number_format($row['price'], 2); ?></td>
                                    <td>
                                        <input type="number" name="quantities[<?php echo $row['id']; ?>]"
                                            value="<?php echo $qty; ?>" min="1" class="form-control form-control-sm"
                                            style="width: 80px;">
                                    </td>
                                    <td>Rs <?php echo number_format($subtotal, 2); ?></td>
                                    <td>
                                        <a href="cart.php?remove=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"><i
                                                class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Grand Total</strong></td>
                            <td colspan="2"><strong>Rs <?php echo number_format($total, 2); ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
                <div>
                    <button type="submit" name="update_cart" class="btn btn-warning me-2"><i class="fas fa-sync"></i> Update
                        Cart</button>
                    <a href="checkout.php" class="btn btn-success"><i class="fas fa-check"></i> Proceed to Checkout</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>