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

// Fetch all reviews from the database using prepared statement
$stmt = $pdo->prepare("SELECT id, title, author, rating, review_text, created_at FROM reviews ORDER BY created_at DESC");
$stmt->execute();
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Review Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .edit-btn, .delete-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .edit-btn {
            background-color: #2196F3;
            color: white;
        }
        .edit-btn:hover {
            background-color: #0b7dda;
        }
        .delete-btn {
            background-color: #f44336;
            color: white;
        }
        .delete-btn:hover {
            background-color: #da190b;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #0066cc;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .no-reviews {
            color: #666;
            font-style: italic;
            padding: 20px;
            text-align: center;
        }
        .review-text {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>

    <h1>Book Review Admin Panel</h1>
    <a href="process.php" class="back-link">← Back to Submit Review</a>

    <?php if (empty($reviews)): ?>
        <!-- Display message when there are no reviews -->
        <div class="no-reviews">
            <p>No reviews found. <a href="process.php">Submit your first review</a></p>
        </div>
    <?php else: ?>
        <!-- Display all reviews in a table -->
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($review['title']); ?></td>
                        <td><?php echo htmlspecialchars($review['author']); ?></td>
                        <td><?php echo htmlspecialchars($review['rating']); ?>/5</td>
                        <td class="review-text" title="<?php echo htmlspecialchars($review['review_text']); ?>">
                            <?php echo htmlspecialchars(substr($review['review_text'], 0, 50)); ?>...
                        </td>
                        <td><?php echo date('M d, Y H:i', strtotime($review['created_at'])); ?></td>
                        <td>
                            <!-- Action buttons for edit and delete -->
                            <div class="action-buttons">
                                <a href="edit.php?id=<?php echo $review['id']; ?>" class="edit-btn">Edit</a>
                                <a href="delete.php?id=<?php echo $review['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>
