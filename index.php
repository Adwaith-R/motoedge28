<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "webuser";       // use your MySQL username
$pass = "webpassword";   // use your MySQL password
$db   = "motoedge";      // use your database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MotoEdge - Welcome</title>
<style>
body {
  font-family:'Poppins',sans-serif;
  margin:0; padding:0;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background: linear-gradient(120deg,#111,#333);
  color:white;
  text-align:center;
}

h1{font-size:3rem;}

button{
  padding:15px 30px;
  font-size:18px;
  background:#ff4500;
  color:#fff;
  border:none;
  border-radius:8px;
  cursor:pointer;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  z-index: 1;
}

button::before {
  content: '';
  position: absolute;
  top:0; left:0;
  width:100%; height:100%;
  background: rgba(255,255,255,0.2);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.4s ease;
  border-radius:8px;
  z-index: -1;
}

button:hover::before {
  transform: scaleX(1);
}

button:hover {
  background:#e65c00;
  transform: translateY(-5px);
  box-shadow: 0 6px 12px rgba(255,69,0,0.3);
  animation: glow 1s infinite alternate;
}

@keyframes glow {
  0% { box-shadow: 0 6px 10px rgba(255,69,0,0.2); }
  100% { box-shadow: 0 6px 15px rgba(255,69,0,0.35); }
}
</style>
</head>
<body>
<div>
  <h1>Welcome to
    <span style="color:white;">Moto</span><span style="color:#ff4500;">Edge</span>
  </h1>
  <p>Your one-stop shop for premium Tyres & Alloy Wheels</p>
  <button onclick="location.href='login.php'">Enter</button>
</div>
</body>
</html>
