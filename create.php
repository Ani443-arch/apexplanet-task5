<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Only allow editors & admins
if ($_SESSION['role'] === 'user') {
    die("Access Denied: Only editors/admins can create posts.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (strlen($title) < 3) {
        echo "Title must be at least 3 characters.";
    } elseif (strlen($content) < 10) {
        echo "Content must be at least 10 characters.";
    } else {
        $stmt = $conn->prepare("INSERT INTO posts (title, content, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $title, $content);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-lg p-4 rounded-4">
            <h2 class="mb-4 text-center">✍️ Create a New Blog Post</h2>
            
            <form method="POST" action="create.php">
                <div class="mb-3">
                    <label for="title" class="form-label">Post Title</label>
                    <input type="text" name="title" id="title" class="form-control" 
                           placeholder="Enter your blog title" required>
                </div>
                
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea name="content" id="content" class="form-control" rows="6" 
                              placeholder="Write your blog content here..." required></textarea>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">⬅ Back</a>
                    <button type="submit" class="btn btn-success">✅ Publish Post</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
