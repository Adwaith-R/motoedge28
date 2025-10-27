<?php
require 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; // default role

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if($stmt->execute()){
        $success = "Registration successful! <a href='login.php'>Login here</a>.";
    } else {
        $error = "Error: ".$stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - MotoEdge</title>
<style>
body { font-family:Poppins,sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; background:#f0f0f0; }
form { background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.2); width:300px; text-align:center;}
input { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; }
button { background:#ff4500; color:#fff; border:none; padding:10px; width:100%; border-radius:6px; cursor:pointer; }
button:hover { background:#ff6523; }
.error{color:red;}
.success{color:green;}
</style>
</head>
<body>
<form method="POST">
<h2>Register</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Register</button>
<p>Already have an account? <a href="login.php">Login</a></p>
</form>
</body>
</html>
