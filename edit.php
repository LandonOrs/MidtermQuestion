<?php
// Database configuration
$db_host = 'localhost';
$db_name = 'book_manager';
$db_user = 'root';
$db_pass = '';

// Initialize error array and review variable
$errors = [];
$review = null;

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

// Fetch the review from database using prepared statement
$stmt = $pdo->prepare("SELECT id, title, author, rating, review_text FROM reviews WHERE id = ?");
$stmt->execute([$review_id]);
$review = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if review exists
if (!$review) {
    die("Review not found.");
}

// Check if form was submitted for update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and sanitize form data
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $rating = trim($_POST['rating'] ?? '');
    $review_text = trim($_POST['review_text'] ?? '');
    
    // Validation
    // Check for required fields
    if (empty($title)) {
        $errors[] = "Book title is required.";
    }
    
    if (empty($author)) {
        $errors[] = "Author name is required.";
    }
    
    if (empty($rating)) {
        $errors[] = "Rating is required.";
    } else {
        // Validate that rating is a number between 1 and 5
        if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
            $errors[] = "Rating must be a number between 1 and 5.";
        }
    }
    
    if (empty($review_text)) {
        $errors[] = "Review text is required.";
    }
    
    // If no errors, update the database
    if (empty($errors)) {
        try {
            // Prepare and execute update query using prepared statements
            $stmt = $pdo->prepare("UPDATE reviews SET title = ?, author = ?, rating = ?, review_text = ? WHERE id = ?");
            $stmt->execute([$title, $author, $rating, $review_text, $review_id]);
            
            // Success message and redirect
            $success = "Review updated successfully!";
            // Update the review variable with new data
            $review = [
                'id' => $review_id,
                'title' => $title,
                'author' => $author,
                'rating' => $rating,
                'review_text' => $review_text
            ];
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book Review</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .error {
            color: red;
            background-color: #fee;
            padding: 10px;
            border: 1px solid #f00;
            margin-bottom: 20px;
        }
        .success {
            color: green;
            background-color: #efe;
            padding: 10px;
            border: 1px solid #0f0;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 10px;
            font-weight: bold;
        }
        input, textarea {
            padding: 8px;
            margin: 5px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .button-group {
            display: flex;
            gap: 10px;
        }
        button, .cancel-btn {
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            text-align: center;
        }
        button {
            background-color: #4CAF50;
            color: white;
            flex: 1;
        }
        button:hover {
            background-color: #45a049;
        }
        .cancel-btn {
            background-color: #888;
            color: white;
            flex: 1;
        }
        .cancel-btn:hover {
            background-color: #666;
        }
        a {
            margin-top: 15px;
            color: #0066cc;
        }
    </style>
</head>
<body>

    <h1>Edit Book Review</h1>

    <!-- Display errors if any -->
    <?php if (!empty($errors)): ?>
        <div class="error">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Display success message if review was updated -->
    <?php if (isset($success)): ?>
        <div class="success">
            <?php echo htmlspecialchars($success); ?>
            <br><a href="admin.php">Back to Admin Panel</a>
        </div>
    <?php endif; ?>

    <!-- Display form with current review data -->
    <?php if ($review && !isset($success)): ?>
        <form action="edit.php?id=<?php echo $review['id']; ?>" method="POST">

            <label for="title">Book Title:</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($review['title']); ?>">

            <label for="author">Author:</label>
            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($review['author']); ?>">

            <label for="rating">Rating (1 to 5):</label>
            <input type="number" id="rating" name="rating" min="1" max="5" value="<?php echo htmlspecialchars($review['rating']); ?>">

            <label for="review_text">Review:</label>
            <textarea id="review_text" name="review_text" rows="6" cols="40"><?php echo htmlspecialchars($review['review_text']); ?></textarea>

            <div class="button-group">
                <button type="submit">Save Changes</button>
                <a href="admin.php" class="cancel-btn">Cancel</a>
            </div>

        </form>
    <?php endif; ?>

</body>
</html>
