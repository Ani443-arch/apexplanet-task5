<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Server-side validation
    if (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
        $stmt->bind_param("ss", $username, $hashed);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Username already exists or error occurred.";
        }
        $stmt->close();
    }
}
?>
 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Register</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head> 
<body class="bg-light"> 
    <div class="container mt-5"> 
        <div class="card shadow-lg p-4 rounded-4"> 
            <h2 class="mb-4 text-center">📝 Register</h2> 

            <?php if (!empty($error)): ?> 
                <div class="alert alert-danger"><?php echo $error; ?></div> 
            <?php endif; ?> 

            <form method="POST" action="register.php"> 
                <div class="mb-3"> 
                    <label for="username" class="form-label">Username</label> 
                    <input 
                        type="text" 
                        name="username" 
                        id="username" 
                        class="form-control" 
                        placeholder="Choose a username" 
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
                        placeholder="Create a password" 
                        required
                    > 
                </div> 

                <div class="d-flex justify-content-between"> 
                    <a href="login.php" class="btn btn-link">Already registered? Login</a> 
                    <button type="submit" class="btn btn-primary">Register</button> 
                </div> 
            </form> 
        </div> 
    </div> 
</body> 
</html>
