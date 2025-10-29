<?php
session_start();

// 🧠 Stronger cache prevention (forces browser reload)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// 🚫 Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop - MotoEdge</title>
<style>
body {
  font-family:Poppins,sans-serif;
  margin:0;
  padding:0;
  background:#f7f7f7;
}
header {background:#222;color:white;padding:15px;text-align:center;}
header a {color:#ff4500;text-decoration:none;}
nav {padding:10px;text-align:center;}
nav button {margin:0 5px;padding:8px 16px;background:#ff4500;border:none;color:white;border-radius:6px;cursor:pointer;transition:0.3s;}
nav button:hover {background:#ff6523;}
section {display:none;padding:15px;}
section.active {display:block;}
.grid {display:flex;flex-wrap:wrap;gap:15px;justify-content:center;}
.card {background:#fff;border:1px solid #ccc;padding:10px;width:180px;text-align:center;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.card img {width:100%;border-radius:6px;}
button.primary {background:#ff4500;color:white;border:none;padding:8px 12px;border-radius:6px;cursor:pointer;margin-top:5px;transition:0.3s;}
button.primary:hover {background:#ff6523;}
#cart-items div {margin-bottom:8px;}
input, textarea {width:100%;padding:8px;margin:5px 0;border:1px solid #ccc;border-radius:6px;box-sizing:border-box;}
button[type="submit"] {background:#ff4500;color:white;border:none;padding:10px 20px;border-radius:6px;cursor:pointer;transition:0.3s;}
button[type="submit"]:hover {background:#ff6523;}
button.back {margin-top:10px;padding:0px 10px;cursor:pointer;}
button.remove {background:#ccc;color:#333;border-radius:4px;padding:2px 6px;margin-left:5px;cursor:pointer;transition:0.2s;}
button.remove:hover {background:#ff4500;color:white;}
button.qty-btn {background:#ddd;padding:2px 6px;margin:0 2px;border-radius:4px;cursor:pointer;transition:0.2s;}
button.qty-btn:hover {background:#ff4500;color:white;}
#checkout-table {width:100%; border-collapse: collapse; margin-top:10px;}
#checkout-table th, #checkout-table td {padding:8px; border:1px solid #ddd; text-align:center;}
#checkout-table th {background:#ff4500; color:white;}
#checkout-table tfoot td {font-weight:bold; background:#f0f0f0; text-align:right;}
</style>
</head>
<body>

<header>
<h1><span style="color:white;">Moto</span><span style="color:#ff4500;">Edge</span></h1>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> | <a href="logout.php">Logout</a></p>
</header>

<nav>
<button onclick="filterProducts('all')">All</button>
<button onclick="filterProducts('tyre')">Tyres</button>
<button onclick="filterProducts('alloy')">Alloys</button>
<button onclick="showCart()">Cart</button>
</nav>

<section id="products" class="active">
<h2>Products</h2>
<div class="grid" id="product-list"></div>
</section>

<section id="cart">
<h2>Your Cart</h2>
<div id="cart-items"></div>
<p id="cart-total">Total: ₹0</p>
<button onclick="showCheckout()">Checkout</button>
<button onclick="showProducts()" class="back">Back</button>
</section>

<section id="checkout">
<h2>Checkout</h2>
<form method="POST" action="order.php" id="checkout-form">
<input type="text" name="cust_name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" required placeholder="Name">
<input type="email" name="cust_email" placeholder="Email" required>
<textarea name="cust_address" placeholder="Address" required></textarea>

<h3>Order Summary</h3>
<table id="checkout-table">
<thead>
<tr>
<th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Action</th>
</tr>
</thead>
<tbody>
</tbody>
<tfoot>
<tr>
<td colspan="4" style="text-align:right;">Total:</td>
<td id="checkout-total">₹0</td>
</tr>
</tfoot>
</table>

<input type="hidden" name="cart_data" id="cart-data">
<button type="submit">Place Order</button>
</form>
<button onclick="showCart()" class="back">Back to Cart</button>
</section>

<script>
const products = <?php
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
$all = [];
while($row = $result->fetch_assoc()) {
    $all[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'price' => (float)$row['price'],
        'type' => $row['type'],
        'img' => 'images/' . $row['img']
    ];
}
echo json_encode($all);
?>;

let cart = [];

function displayProducts(list){
  const container = document.getElementById("product-list");
  container.innerHTML = "";
  list.forEach(p=>{
    const div = document.createElement("div");
    div.className = "card";
    div.innerHTML = `<img src="${p.img}" alt="${p.name}"><h4>${p.name}</h4><p>₹${p.price}</p>
    <button class="primary" onclick="addToCart(${p.id},'${p.name}',${p.price})">Add to Cart</button>`;
    container.appendChild(div);
  });
}

function filterProducts(type){
  showProducts();
  if(type==="all") displayProducts(products);
  else displayProducts(products.filter(p=>p.type===type));
}

function addToCart(id,name,price){
  const item = cart.find(i=>i.id===id);
  if(item) item.qty++;
  else cart.push({id,name,price,qty:1});
  updateCart();
  alert(name+" added to cart!");
}

function removeFromCart(id){
  cart = cart.filter(i=>i.id!==id);
  updateCheckoutTable();
  updateCart();
}

function changeQty(id,delta){
  const item = cart.find(i=>i.id===id);
  if(item){
    item.qty += delta;
    if(item.qty<1) removeFromCart(id);
    updateCheckoutTable();
    updateCart();
  }
}

function updateCart(){
  const container = document.getElementById("cart-items");
  container.innerHTML = "";
  let total=0;
  cart.forEach(i=>{
    total += i.price*i.qty;
    const div = document.createElement("div");
    div.innerHTML = `${i.name} - ₹${i.price} x ${i.qty}`;
    container.appendChild(div);
  });
  document.getElementById("cart-total").textContent = "Total: ₹"+total;
  document.getElementById("cart-data").value = JSON.stringify(cart);
}

function updateCheckoutTable(){
  const tbody = document.querySelector("#checkout-table tbody");
  tbody.innerHTML = "";
  let total = 0;
  cart.forEach(item=>{
    const subtotal = item.price*item.qty;
    total += subtotal;
    const tr = document.createElement("tr");
    tr.innerHTML = `<td>${item.name}</td>
    <td>₹${item.price}</td>
    <td>${item.qty} 
      <button class="qty-btn" onclick="changeQty(${item.id},-1)">-</button>
      <button class="qty-btn" onclick="changeQty(${item.id},1)">+</button>
    </td>
    <td>₹${subtotal}</td>
    <td><button class="remove" onclick="removeFromCart(${item.id})">Remove</button></td>`;
    tbody.appendChild(tr);
  });
  document.getElementById("checkout-total").textContent = "₹"+total;
  document.getElementById("cart-data").value = JSON.stringify(cart);
}

function showCart(){ 
  document.getElementById("cart").classList.add("active"); 
  document.getElementById("products").classList.remove("active"); 
  document.getElementById("checkout").classList.remove("active"); 
  updateCart();
}

function showCheckout(){ 
  document.getElementById("checkout").classList.add("active"); 
  document.getElementById("cart").classList.remove("active"); 
  document.getElementById("products").classList.remove("active"); 
  updateCheckoutTable();
}

function showProducts(){ 
  document.getElementById("products").classList.add("active"); 
  document.getElementById("cart").classList.remove("active"); 
  document.getElementById("checkout").classList.remove("active"); 
}

displayProducts(products);

// 🚫 Prevent using browser "Back" after logout
window.addEventListener("pageshow", function (event) {
  if (event.persisted) {
    window.location.reload(); // Force reload from server (not cache)
  }
});

if (window.history && window.history.pushState) {
  window.history.pushState(null, null, window.location.href);
  window.onpopstate = function() {
    window.location.replace("login.php"); // redirect if back is pressed
  };
}
</script>

</body>
</html>
