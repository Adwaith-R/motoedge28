<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
require 'db.php';

$orders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Orders - MotoEdge Admin</title>
<style>
body {font-family:Poppins,sans-serif;background:#f7f7f7;margin:0;}
header {background:#222;color:white;padding:20px;text-align:center;}
table {width:90%;margin:30px auto;border-collapse:collapse;background:white;}
th, td {padding:10px;border:1px solid #ccc;text-align:left;vertical-align:top;}
th {background:#ff4500;color:white;}
pre {background:#f0f0f0;padding:8px;border-radius:6px;white-space:pre-wrap;word-wrap:break-word;}
button {background:#ff4500;color:white;padding:8px 14px;border:none;border-radius:6px;cursor:pointer;}
button:hover {background:#ff6523;}
</style>
</head>
<body>
<header><h1>All Orders</h1></header>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Address</th>
<th>Cart Items</th>
<th>Total (₹)</th>
<th>Date</th>
</tr>
<?php while($row = $orders->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['user_name']); ?></td>
<td><?php echo htmlspecialchars($row['user_email']); ?></td>
<td><?php echo htmlspecialchars($row['user_address']); ?></td>
<td><pre><?php echo json_encode(json_decode($row['cart_data']), JSON_PRETTY_PRINT); ?></pre></td>
<td><?php echo number_format($row['total_amount'], 2); ?></td>
<td><?php echo $row['order_date']; ?></td>
</tr>
<?php endwhile; ?>
</table>
<div style="text-align:center;margin-bottom:40px;">
<button onclick="window.location.href='admin_dashboard.php'">← Back to Dashboard</button>
</div>
</body>
</html>
