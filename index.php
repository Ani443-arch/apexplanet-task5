<?php
include 'config.php';
session_start();

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Search functionality
$search = $_GET['search'] ?? "";
$searchParam = "";
if (!empty($search)) {
    $like = "%" . $search . "%";
    $searchParam = "&search=" . urlencode($search);

    $stmt = $conn->prepare("SELECT * FROM posts WHERE title LIKE ? OR content LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $like, $like, $limit, $offset);

    $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM posts WHERE title LIKE ? OR content LIKE ?");
    $countStmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM posts ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);

    $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM posts");
}

$stmt->execute();
$result = $stmt->get_result();

$countStmt->execute();
$countResult = $countStmt->get_result();
$totalPosts = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalPosts / $limit);

$stmt->close();
$countStmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blog Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">📝 My Blog</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['username'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="create.php">➕ Create Post</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-danger" href="logout.php">🚪 Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="login.php">🔑 Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="register.php">📝 Register</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Search Bar -->
<div class="container mt-4">
  <form method="GET" class="d-flex mb-3">
    <input type="text" name="search" class="form-control me-2" placeholder="Search posts..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="btn btn-primary">🔍 Search</button>
  </form>
</div>

<!-- Blog Posts -->
<div class="container">
  <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="card mb-3 shadow-sm">
        <div class="card-body">
          <h3><?php echo htmlspecialchars($row['title']); ?></h3>
          <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 200))); ?>...</p>
          <small class="text-muted">Posted on <?php echo htmlspecialchars($row['created_at']); ?></small>
          <div class="mt-2">
            <?php if (isset($_SESSION['username'])): ?>
              <?php if ($_SESSION['role'] === 'editor' || $_SESSION['role'] === 'admin'): ?>
                <a href="edit.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-warning btn-sm">✏ Edit</a>
              <?php endif; ?>
              <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="delete.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">🗑 Delete</a>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="alert alert-info">No posts found.</div>
  <?php endif; ?>
</div>

<!-- Pagination -->
<div class="container my-4">
  <nav>
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
          <a class="page-link" href="index.php?page=<?php echo $i . $searchParam; ?>"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>

</body>
</html>
