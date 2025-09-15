<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Only editors & admins can edit
if ($_SESSION['role'] === 'user') {
    die("Access Denied: Only editors/admins can edit posts.");
}

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Edit Post</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head> 
<body class="bg-light"> 
    <div class="container mt-5"> 
        <div class="card shadow-lg p-4 rounded-4"> 
            <h2 class="mb-4 text-center">✏️ Edit Blog Post</h2> 
            
            <form method="POST" action=""> 
                <div class="mb-3"> 
                    <label for="title" class="form-label">Post Title</label> 
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        class="form-control" 
                        value="<?php echo htmlspecialchars($post['title']); ?>" 
                        required
                    > 
                </div> 
                
                <div class="mb-3"> 
                    <label for="content" class="form-label">Content</label> 
                    <textarea 
                        name="content" 
                        id="content" 
                        class="form-control" 
                        rows="6" 
                        required
                    ><?php echo htmlspecialchars($post['content']); ?></textarea> 
                </div> 
                
                <div class="d-flex justify-content-between"> 
                    <a href="index.php" class="btn btn-secondary">⬅ Back</a> 
                    <button type="submit" class="btn btn-primary">💾 Save Changes</button> 
                </div> 
            </form> 
        </div> 
    </div> 
</body> 
</html>
