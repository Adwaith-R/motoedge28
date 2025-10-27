<?php
session_start();
require 'db.php'; // Your mysqli connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Hardcoded admin login
    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        $_SESSION['user_id'] = 0; // special ID for admin
        $_SESSION['role'] = 'admin';
        $_SESSION['name'] = 'Admin';
        header("Location: admin_dashboard.php");
        exit;
    }

    // Otherwise, check user login from DB
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        header("Location: shop.php"); // User dashboard/home
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - MotoEdge</title>
<style>
body { font-family:Poppins,sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; background:#f0f0f0; }
form { background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.2); width:300px; text-align:center;}
input { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; }
button { background:#ff4500; color:#fff; border:none; padding:10px; width:100%; border-radius:6px; cursor:pointer; }
button:hover { background:#ff6523; }
.error { color:red; }
</style>
</head>
<body>
<form method="POST">
<h2>Login</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
<p>Don't have an account? <a href="register.php">Register</a></p>
</form>
</body>
</html>
