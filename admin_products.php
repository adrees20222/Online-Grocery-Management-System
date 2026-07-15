<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: index.php?login=1");
    exit;
}

$message = '';
$messageType = '';

function handleDbError($e, $customMsg) {
    global $conn;
    if ($conn->errno == 1062) {
        return "Error: Duplicate entry. Product name must be unique.";
    }
    return $customMsg . " " . $e->getMessage();
}

// Handle Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $cost_price = isset($_POST['cost_price']) ? $_POST['cost_price'] : 0;
    $stock = $_POST['stock'];
    $description = trim($_POST['description']);
    
    // Image Upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        } else {
            $message = "Error uploading image.";
            $messageType = "danger";
        }
    }

    if (!empty($name) && !empty($price) && empty($message)) {
        $stmt = $conn->prepare("INSERT INTO products (name, category_id, price, cost_price, stock, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siddiss", $name, $category_id, $price, $cost_price, $stock, $description, $image_path);
        try {
            if ($stmt->execute()) {
                $message = "Product added successfully.";
                $messageType = "success";
            } else {
                throw new Exception($stmt->error);
            }
        } catch (Exception $e) {
            $message = handleDbError($e, "Error adding product:");
            $messageType = "danger";
        }
        $stmt->close();
    }
}

// Handle Update Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $id = $_POST['product_id'];
    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $cost_price = isset($_POST['cost_price']) ? $_POST['cost_price'] : 0;
    $description = trim($_POST['description']);
    
    // Image logic
    $image_sql = "";
    // Fixed types: name(s), cat(i), price(d), cost(d), desc(s), id(i) -> "siddsi"
    $types = "siddsi"; 
    $params = [$name, $category_id, $price, $cost_price, $description, $id];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_sql = ", image = ?";
            // Fixed types with image: name(s), cat(i), price(d), cost(d), desc(s), image(s), id(i) -> "siddssi"
            $types = "siddssi"; 
            $params = [$name, $category_id, $price, $cost_price, $description, $target_file, $id];
        }
    }

    $sql = "UPDATE products SET name = ?, category_id = ?, price = ?, cost_price = ?, description = ? $image_sql WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    try {
        if ($stmt->execute()) {
            $message = "Product updated successfully.";
            $messageType = "success";
        } else {
            throw new Exception($stmt->error);
        }
    } catch (Exception $e) {
        $message = handleDbError($e, "Error updating product:");
        $messageType = "danger";
    }
    $stmt->close();
}

// Handle Manage Stock
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['manage_stock'])) {
    $id = $_POST['product_id'];
    $add_qty = (int)$_POST['add_quantity'];
    $new_price = $_POST['new_price'];
    $new_cost = $_POST['new_cost'];

    // Update stock and prices
    $stmt = $conn->prepare("UPDATE products SET stock = stock + ?, price = ?, cost_price = ? WHERE id = ?");
    $stmt->bind_param("iddi", $add_qty, $new_price, $new_cost, $id);
    
    if ($stmt->execute()) {
        $message = "Stock and prices updated successfully.";
        $messageType = "success";
    } else {
        $message = "Error updating stock.";
        $messageType = "danger";
    }
    $stmt->close();
}

// Handle Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Product deleted successfully.";
        $messageType = "success";
    } else {
        $message = "Error deleting product.";
        $messageType = "danger";
    }
    $stmt->close();
}

// Fetch Products and Categories
$products = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$categories = $conn->query("SELECT * FROM categories");
// We need to loop categories twice (modal + add form), so fetch into array
$cats_arr = [];
while($row = $categories->fetch_assoc()) {
    $cats_arr[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - OGMS</title>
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
        <h2 class="mb-4">Manage Products</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add New Product</h5>
            </div>
            <div class="card-body">
                <form action="admin_products.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach($cats_arr as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Selling Price (Rs)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                         <div class="col-md-3 mb-3">
                            <label class="form-label">Purchase Cost (Rs)</label>
                            <input type="number" step="0.01" name="cost_price" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" name="add_product" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Existing Products</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Selling Price</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $products->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td>
                                    <?php if($row['image']): ?>
                                        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product" style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="text-muted">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                                <td>Rs <?php echo number_format($row['price'], 2); ?></td>
                                <td>
                                    <?php if($row['stock'] < 5): ?>
                                        <span class="badge bg-danger"><?php echo $row['stock']; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?php echo $row['stock']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info btn-sm text-white" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#stockModal"
                                                data-id="<?php echo $row['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                data-currentstock="<?php echo $row['stock']; ?>"
                                                data-price="<?php echo $row['price']; ?>"
                                                data-cost="<?php echo isset($row['cost_price']) ? $row['cost_price'] : '0.00'; ?>"
                                                title="Manage Stock">
                                            <i class="fas fa-boxes"></i>
                                        </button>
                                        <button type="button" class="btn btn-warning btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal"
                                                data-id="<?php echo $row['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                data-catid="<?php echo $row['category_id']; ?>"
                                                data-price="<?php echo $row['price']; ?>"
                                                data-cost="<?php echo isset($row['cost_price']) ? $row['cost_price'] : '0.00'; ?>"
                                                data-desc="<?php echo htmlspecialchars($row['description']); ?>"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="admin_products.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="admin_products.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="product_id" id="edit-id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" id="edit-name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" id="edit-category" class="form-select" required>
                                    <?php foreach($cats_arr as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Selling Price (Rs)</label>
                                <input type="number" step="0.01" name="price" id="edit-price" class="form-control" required>
                            </div>
                             <div class="col-md-4 mb-3">
                                <label class="form-label">Purchase Cost (Rs)</label>
                                <input type="number" step="0.01" name="cost_price" id="edit-cost" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Update Image (Optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="edit-desc" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Stock Modal -->
    <div class="modal fade" id="stockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-dark">
                    <h5 class="modal-title">Manage Stock & Price</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="admin_products.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="product_id" id="stock-id">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Details</label>
                            <input type="text" id="stock-name" class="form-control-plaintext" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Current Stock</label>
                            <input type="text" id="stock-current" class="form-control-plaintext fs-4" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Add Quantity (Enter 0 if just updating price)</label>
                            <input type="number" name="add_quantity" class="form-control" value="0" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Purchase Cost</label>
                            <input type="number" step="0.01" name="new_cost" id="stock-cost" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Selling Price</label>
                            <input type="number" step="0.01" name="new_price" id="stock-price" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="manage_stock" class="btn btn-info">Update Stock & Price</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Edit Modal Logic
        var editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            document.getElementById('edit-id').value = button.getAttribute('data-id');
            document.getElementById('edit-name').value = button.getAttribute('data-name');
            document.getElementById('edit-category').value = button.getAttribute('data-catid');
            document.getElementById('edit-price').value = button.getAttribute('data-price');
            document.getElementById('edit-cost').value = button.getAttribute('data-cost');
            document.getElementById('edit-desc').value = button.getAttribute('data-desc');
        });

        // Stock Modal Logic
        var stockModal = document.getElementById('stockModal');
        stockModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            document.getElementById('stock-id').value = button.getAttribute('data-id');
            document.getElementById('stock-name').value = button.getAttribute('data-name');
            document.getElementById('stock-current').value = button.getAttribute('data-currentstock');
            document.getElementById('stock-price').value = button.getAttribute('data-price');
            document.getElementById('stock-cost').value = button.getAttribute('data-cost');
        });
    </script>
</body>
</html>