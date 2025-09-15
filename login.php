<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; // ✅ Save role in session
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
    $stmt->close();
}
?>


<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Login</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head> 
<body class="bg-light"> 
    <div class="container mt-5"> 
        <div class="card shadow-lg p-4 rounded-4"> 
            <h2 class="mb-4 text-center">🔐 Login</h2> 

            <?php if (!empty($error)): ?> 
                <div class="alert alert-danger"><?php echo $error; ?></div> 
            <?php endif; ?> 

            <form method="POST" action="login.php"> 
                <div class="mb-3"> 
                    <label for="username" class="form-label">Username</label> 
                    <input 
                        type="text" 
                        name="username" 
                        id="username" 
                        class="form-control" 
                        placeholder="Enter username" 
                        required
                    > 
                </div> 

                <div class="mb-3"> 
                    <label for="password" class="form-label">Password</label> 
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="form-control" 
                        placeholder="Enter password" 
                        required
                    > 
                </div> 

                <div class="d-flex justify-content-between"> 
                    <a href="register.php" class="btn btn-link">New user? Register</a> 
                    <button type="submit" class="btn btn-success">Login</button> 
                </div> 
            </form> 
        </div> 
    </div> 
</body> 
</html>
