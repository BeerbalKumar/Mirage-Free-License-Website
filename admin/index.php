<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('common/db.php'); // PostgreSQL PDO connection

if (isset($_POST['login'])) {
    $admin_user = $_POST['username'];
    $admin_pass = $_POST['password'];

    try {
        // Use prepared statement for security
        $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = :username AND password = :password");
        $stmt->bindParam(':username', $admin_user, PDO::PARAM_STR);
        $stmt->bindParam(':password', $admin_pass, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['admin_logged_in'] = $admin_user;
            header("Location: dashboard.php");
            exit;
        } else {
            $login_error = "Invalid username or password.";
        }
    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Beta-Testers Analytics Overview</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="login-container">
        <form method="POST" action="">
            <h1>Admin Login</h1>
            <?php if (isset($login_error)): ?>
                <p style="color: red;"><?= htmlspecialchars($login_error) ?></p>
            <?php endif; ?>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>
