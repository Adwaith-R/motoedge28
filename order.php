<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['cust_name'] ?? '';
    $email = $_POST['cust_email'] ?? '';
    $address = $_POST['cust_address'] ?? '';
    $cartData = $_POST['cart_data'] ?? '[]';
    $cart = json_decode($cartData, true);
    
    // Calculate total
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['qty'];
    }

    // Insert into orders
    $stmt = $conn->prepare("INSERT INTO orders (user_name, user_email, user_address, cart_data, total_amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssd", $name, $email, $address, $cartData, $total);
    $stmt->execute();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Placed - MotoEdge</title>
<style>
body {font-family:Poppins,sans-serif;background:#f7f7f7;text-align:center;padding-top:100px;}
.container {background:white;display:inline-block;padding:40px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1);}
h1 {color:#ff4500;}
p {font-size:18px;}
button {background:#ff4500;color:white;padding:10px 18px;border:none;border-radius:8px;cursor:pointer;margin-top:15px;}
button:hover {background:#ff6530;}
</style>
</head>
<body>
<div class="container">
<h1>🎉 Order Placed Successfully!</h1>
<p>Thank you for shopping with MotoEdge.</p>
<p>Your order has been recorded and will be processed soon.</p>
<button onclick="window.location.href='shop.php'">Return to Dashboard</button>
</div>
</body>
</html>
