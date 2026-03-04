<?php
// Database configuration
$db_host = 'localhost';
$db_name = 'book_manager';
$db_user = 'root';
$db_pass = '';

// Initialize error array
$errors = [];

try {
    // Connect to database using PDO
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Check if form was submitted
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
    
    // If no errors, insert into database
    if (empty($errors)) {
        try {
            // Prepare and execute query using prepared statements
            $stmt = $pdo->prepare("INSERT INTO reviews (title, author, rating, review_text) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $author, $rating, $review_text]);
            
            // Success message
            $success = "Review submitted successfully!";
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
    <title>Book Review Submission</title>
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
        button {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        a {
            margin-top: 15px;
            color: #0066cc;
        }
    </style>
</head>
<body>

    <h1>Submit a Book Review</h1>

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

    <!-- Display success message if review was added -->
    <?php if (isset($success)): ?>
        <div class="success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <!-- Display form -->
    <form action="process.php" method="POST">

        <label for="title">Book Title:</label>
        <input type="text" id="title" name="title" value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">

        <label for="author">Author:</label>
        <input type="text" id="author" name="author" value="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : ''; ?>">

        <label for="rating">Rating (1 to 5):</label>
        <input type="number" id="rating" name="rating" min="1" max="5" value="<?php echo isset($_POST['rating']) ? htmlspecialchars($_POST['rating']) : ''; ?>">

        <label for="review_text">Review:</label>
        <textarea id="review_text" name="review_text" rows="6" cols="40"><?php echo isset($_POST['review_text']) ? htmlspecialchars($_POST['review_text']) : ''; ?></textarea>

        <button type="submit">Submit Review</button>

    </form>
    
    <p>
        <a href="admin.php">Go to Admin Page</a>
    </p>

</body>
</html>
