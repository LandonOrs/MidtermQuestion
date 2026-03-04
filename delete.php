<?php
// Database configuration
$db_host = 'localhost';
$db_name = 'book_manager';
$db_user = 'root';
$db_pass = '';

try {
    // Connect to database using PDO
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Get review ID from URL parameter
$review_id = $_GET['id'] ?? null;

// Validate that ID exists and is numeric
if (!$review_id || !is_numeric($review_id)) {
    die("Invalid review ID.");
}

try {
    // Prepare and execute delete query using prepared statement
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$review_id]);
    
    // Redirect back to admin page after successful deletion
    header("Location: admin.php");
    exit;
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
