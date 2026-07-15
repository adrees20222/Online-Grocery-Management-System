<?php
require_once __DIR__ . '/classes/Database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
