<?php
session_start();

// Database configuration
$db_host = 'localhost';
$db_name = 'tech_portal';
$db_user = 'root';
$db_pass = '';

// Admin registration code (change this in production)
define('ADMIN_REGISTER_CODE', 'TechAdmin123');

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $admin_request = isset($_POST['admin_request']) ? true : false;
        $admin_code = $_POST['admin_code'] ?? '';

        // Validate inputs
        if ($password !== $confirm_password) {
            header("Location: register.html?error=password_mismatch");
            exit();
        }

        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            header("Location: register.html?error=username_exists");
            exit();
        }

        // Validate admin code if requesting admin
        if ($admin_request && $admin_code !== ADMIN_REGISTER_CODE) {
            header("Location: register.html?error=invalid_admin_code");
            exit();
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hashed_password, $admin_request ? 1 : 0]);

        // Auto-login after registration
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['username'] = $username;
        $_SESSION['is_admin'] = $admin_request;
        
        header("Location: " . ($admin_request ? "admin.php" : "dashboard.php"));
        exit();
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>