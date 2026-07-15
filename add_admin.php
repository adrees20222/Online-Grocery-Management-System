<?php
require_once 'classes/User.php';

$message = '';
$messageType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = [
        'name' => trim($_POST['name']),
        'email_id' => trim($_POST['email']),
        'password' => $_POST['password'],
        'cnic' => trim($_POST['cnic']),
        'phone_number' => trim($_POST['phone_number']),
        'address' => trim($_POST['address']),
        'town' => trim($_POST['town']),
        'region' => trim($_POST['region']),
        'postcode_zip' => trim($_POST['postcode_zip']),
        'country' => trim($_POST['country'])
    ];

    // Basic validation
    // Allowing some fields to be empty if they are not strictly required, but following the DB schema
    if (empty($data['name']) || empty($data['email_id']) || empty($data['password'])) {
        $message = "Name, Email, and Password are required.";
        $messageType = "alert";
    } else {
        try {
            $admin = new Admin();
            if ($admin->register($data)) {
                $message = "Admin user added successfully!";
                $messageType = "success alert-success";
            }
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = "alert";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Admin - OGMS</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1><span class="highlight">OGMS</span> Admin Creator</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php?login=1">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="form-container" style="max-width: 600px; margin: auto;">
            <h2>Create New Admin</h2>
            <?php if ($message): ?>
                <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>
            <form action="add_admin.php" method="POST">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" name="name" id="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="cnic">CNIC</label>
                    <input type="text" name="cnic" id="cnic">
                </div>
                <div class="form-group">
                    <label for="phone_number">Phone Number</label>
                    <input type="text" name="phone_number" id="phone_number">
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" name="address" id="address">
                </div>
                <div class="form-group">
                    <label for="town">Town</label>
                    <input type="text" name="town" id="town">
                </div>
                <div class="form-group">
                    <label for="region">Region</label>
                    <input type="text" name="region" id="region">
                </div>
                <div class="form-group">
                    <label for="postcode_zip">Postcode/Zip</label>
                    <input type="text" name="postcode_zip" id="postcode_zip">
                </div>
                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" name="country" id="country">
                </div>
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn" style="flex: 1;">Create Admin</button>
                    <button type="reset" class="btn btn-secondary" style="flex: 1; background: #6c757d; color: white;">Reset</button>
                </div>
                <p style="margin-top: 15px; text-align: center;"><a href="index.php?login=1">Go to Login</a></p>
            </form>
        </div>
    </div>
</body>

</html>