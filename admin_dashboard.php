<?php
session_start();

// 🔒 Prevent back after logout
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// ✅ Redirect if not logged in as admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

// Fetch totals
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

// Fetch recent orders (last 5 orders)
$recentOrders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - MotoEdge</title>
<style>
/* Reset & base */
* {box-sizing: border-box; margin:0; padding:0;}
body {font-family: Poppins, sans-serif; background:#f7f7f7; line-height:1.5;}
a {text-decoration:none;}

/* Header */
header {background:#222;color:white;padding:20px;text-align:center;}
header a {color:#ff4500;}
header h1 {margin-bottom:5px; font-size:1.5rem;}

/* Navigation */
nav {padding:15px;text-align:center; flex-wrap: wrap; display:flex; justify-content:center; gap:10px;}
nav button {padding:10px 16px;background:#ff4500;border:none;color:white;border-radius:6px;cursor:pointer; transition:0.3s;}
nav button:hover {background:#ff6523;}

/* Dashboard cards */
.dashboard {display:flex; justify-content:space-around; margin:20px; flex-wrap: wrap; gap:20px;}
.card {background:white;padding:20px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.1);width:200px;text-align:center; flex:1 1 150px;}

/* Table */
table {width:100%; border-collapse:collapse; margin-top:20px; overflow-x:auto; display:block;}
th, td {padding:10px;border:1px solid #ccc;text-align:left; white-space: nowrap;}
th {background:#ff4500;color:white;}
pre {background:#f0f0f0; padding:8px; border-radius:6px; overflow-x:auto;}

/* Responsive */
@media (max-width: 768px) {
    header h1 {font-size:1.2rem;}
    nav {flex-direction: column; gap:10px;}
    .dashboard {flex-direction: column; align-items:center;}
    table {font-size:0.9rem;}
}
@media (max-width: 480px) {
    header h1 {font-size:1rem;}
    nav button {width:100%; padding:12px;}
    .card {width:90%;}
    table {font-size:0.8rem;}
}
</style>
</head>
<body>

<header>
<h1>Welcome <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
<p><a href="logout.php">Logout</a></p>
</header>

<nav>
<button onclick="location.href='admin_dashboard.php'">Dashboard</button>
<button onclick="location.href='view_orders.php'">View All Orders</button>
<button onclick="location.href='add_product.php'">Add Product</button>
</nav>

<div class="dashboard">
  <div class="card">
    <h3>Total Users</h3>
    <p><?php echo $totalUsers; ?></p>
  </div>
  <div class="card">
    <h3>Total Products</h3>
    <p><?php echo $totalProducts; ?></p>
  </div>
  <div class="card">
    <h3>Total Orders</h3>
    <p><?php echo $totalOrders; ?></p>
  </div>
</div>

<h2 style="text-align:center;">Recent Orders</h2>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Address</th>
<th>Cart</th>
<th>Total (₹)</th>
<th>Date</th>
</tr>
<?php while($row = $recentOrders->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['user_name']); ?></td>
<td><?php echo htmlspecialchars($row['user_email']); ?></td>
<td><?php echo htmlspecialchars($row['user_address']); ?></td>
<td><pre><?php echo json_encode(json_decode($row['cart_data']), JSON_PRETTY_PRINT); ?></pre></td>
<td><?php echo $row['total_amount']; ?></td>
<td><?php echo $row['order_date']; ?></td>
</tr>
<?php endwhile; ?>
</table>

<script>
// 🔒 Extra client-side protection
window.addEventListener("pageshow", function(event) {
    if (event.persisted || (performance && performance.navigation.type === 2)) {
        window.location.reload(true);
    }
});

window.onpopstate = function() {
    window.location.href = "login.php";
};
</script>

</body>
</html>
