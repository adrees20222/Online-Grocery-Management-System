<?php
session_start();
require_once 'db_connect.php';
require_once 'classes/User.php';

// --- AJAX Authentication Handler ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action === 'login') {
        $identifier = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        try {
            // Attempt to login as Admin first
            $adminObj = new Admin();
            $user_data = $adminObj->login($identifier, $password);

            // If not found in admin, attempt to login as Customer
            if (!$user_data) {
                $customerObj = new Customer();
                $user_data = $customerObj->login($identifier, $password);
            }

            if ($user_data) {
                $_SESSION['user_id'] = $user_data['id'];
                $_SESSION['user_name'] = $user_data['name'];
                $_SESSION['user_email'] = $identifier;
                $_SESSION['user_role'] = $user_data['role'];

                if ($user_data['role'] == 'user') {
                    $db = new Database();
                    $conn_db = $db->getConnection();
                    $cart_stmt = $conn_db->prepare("SELECT product_id, quantity FROM cart_items WHERE user_id = ?");
                    $cart_stmt->bind_param("i", $user_data['id']);
                    $cart_stmt->execute();
                    $cart_res = $cart_stmt->get_result();
                    while ($cart_row = $cart_res->fetch_assoc()) {
                        $_SESSION['cart'][$cart_row['product_id']] = $cart_row['quantity'];
                    }
                    $cart_stmt->close();
                }

                $redirect = ($user_data['role'] == 'admin') ? 'admin_dashboard.php' : 'index.php';
                echo json_encode(['status' => 'success', 'message' => 'Login successful', 'redirect' => $redirect]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Invalid credentials or role mismatch.']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Login error: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'register') {
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email_id' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'cnic' => trim($_POST['cnic'] ?? ''),
            'phone_number' => trim($_POST['phone_number'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'town' => trim($_POST['town'] ?? ''),
            'region' => trim($_POST['region'] ?? ''),
            'postcode_zip' => trim($_POST['postcode_zip'] ?? ''),
            'country' => trim($_POST['country'] ?? '')
        ];
        $confirm_password = $_POST['confirm_password'] ?? '';

        $required_fields = ['name', 'email_id', 'password', 'cnic', 'phone_number', 'address', 'town', 'region', 'postcode_zip', 'country'];
        $has_empty = false;
        foreach ($required_fields as $field) {
            if (empty($data[$field])) {
                $has_empty = true;
                break;
            }
        }

        if ($has_empty || empty($confirm_password)) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
            exit;
        } elseif ($data['password'] !== $confirm_password) {
            echo json_encode(['status' => 'error', 'message' => 'Passwords do not match.']);
            exit;
        }

        try {
            $customer = new Customer();
            if ($customer->register($data)) {
                echo json_encode(['status' => 'success', 'message' => 'Registration successful! Processing login...']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to register.']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
}
// --- End Authentication Handler ---

require_once 'db_connect.php';
$pageTitle = "Home";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <section class="py-5 text-center container">
        <div class="row py-lg-5">
            <div class="col-lg-6 col-md-8 mx-auto">
                <h1 class="fw-light">Fresh Groceries Delivered</h1>
                <p class="lead text-muted">Shop for fresh vegetables, fruits, and daily essentials from the comfort of
                    your home.</p>
                <p>
                    <a href="#products" class="btn btn-primary my-2">Shop Now</a>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal" class="btn btn-secondary my-2">Register</a>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </section>

    <div class="container mb-5" id="products">
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['flash_success']; 
                unset($_SESSION['flash_success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <div class="row mb-4">
            <div class="col-md-8 mx-auto">
                <form action="index.php" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Search products..."
                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <select name="category" class="form-select" style="width: auto;">
                        <option value="">All Categories</option>
                        <?php
                        $cats = $conn->query("SELECT * FROM categories");
                        while ($c = $cats->fetch_assoc()) {
                            $selected = (isset($_GET['category']) && $_GET['category'] == $c['id']) ? 'selected' : '';
                            echo "<option value='" . $c['id'] . "' $selected>" . $c['name'] . "</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <h2 class="mb-4">Featured Products</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
            <?php
            $where = "1=1";
            if (isset($_GET['search']) && !empty($_GET['search'])) {
                $search = $conn->real_escape_string($_GET['search']);
                $where .= " AND name LIKE '%$search%'";
            }
            if (isset($_GET['category']) && !empty($_GET['category'])) {
                $cat_id = (int) $_GET['category'];
                $where .= " AND category_id = $cat_id";
            }

            $products = $conn->query("SELECT * FROM products WHERE $where");

            if ($products->num_rows > 0) {
                while ($row = $products->fetch_assoc()) {
                    ?>
                    <div class="col">
                        <div class="card shadow-sm h-100">
                            <?php if ($row['image']): ?>
                                <img src="<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top"
                                    alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center text-muted">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?php echo htmlspecialchars($row['description']); ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="h5 mb-0 text-primary">Rs <?php echo number_format($row['price'], 2); ?></span>
                                    <?php if ($row['stock'] > 0): ?>
                                        <form action="cart.php" method="POST" class="d-flex align-items-center">
                                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                            <input type="number" name="quantity" value="1" min="1"
                                                max="<?php echo $row['stock']; ?>" class="form-control form-control-sm me-2"
                                                style="width: 60px;">
                                            <button type="submit" name="add_to_cart"
                                                class="btn btn-sm btn-outline-primary">Add</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Out of Stock</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="col-12"><p class="text-center">No products found.</p></div>';
            }
            ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>