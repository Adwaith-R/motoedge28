<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

// Delete product
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    
    // First, get the image file to delete from the server
    $res = $conn->query("SELECT img FROM products WHERE id=$id");
    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $filePath = "images/".$row['img'];
        if(file_exists($filePath)) unlink($filePath);
    }

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: add_product.php");
    exit;
}

// Add new product
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $type = $_POST['type'] ?? '';
    $file = $_FILES['img'] ?? null;

    if($name && $price && $type && $file && $file['error'] === 0){
        $uploadDir = "images/";

        // Create folder if not exists
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        // Generate unique filename
        $filename = time() . "_" . basename($file['name']);
        $targetFile = $uploadDir . $filename;

        if(move_uploaded_file($file['tmp_name'], $targetFile)){
            $stmt = $conn->prepare("INSERT INTO products (name, price, type, img) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("siss", $name, $price, $type, $filename);
            if($stmt->execute()){
                $msg = "Product added successfully!";
            } else {
                $msg = "Error: ".$stmt->error;
            }
        } else {
            $msg = "Failed to upload image!";
        }
    } else {
        $msg = "All fields are required!";
    }
}

// Fetch all products
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add / Manage Products - Admin</title>
<style>
body {font-family:Poppins,sans-serif; margin:20px; background:#f7f7f7;}
form {background:white; padding:20px; border-radius:8px; max-width:400px; margin:auto; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
input, select {width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:6px; box-sizing:border-box;}
button {padding:10px 20px; background:#ff4500; color:white; border:none; border-radius:6px; cursor:pointer; transition:0.3s;}
button:hover {background:#ff6523;}
button.back {background:#ccc; color:#333; margin-top:10px;}
button.back:hover {background:#ff4500; color:white;}
button.delete {padding:5px 10px; background:#ccc; color:#333; border:none; border-radius:4px; cursor:pointer; transition:0.3s;}
button.delete:hover {background:#ff4500; color:white;}
p.msg {color:green; font-weight:bold;}
table {width:100%; border-collapse: collapse; margin-top:20px;}
th, td {padding:10px; border:1px solid #ccc; text-align:center;}
th {background:#ff4500; color:white;}
img.prod-img {width:80px; height:auto; border-radius:4px;}
</style>
</head>
<body>

<h2 style="text-align:center;">Add New Product</h2>
<?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="price" placeholder="Price" required>
    <select name="type" required>
        <option value="">Select Type</option>
        <option value="tyre">Tyre</option>
        <option value="alloy">Alloy</option>
    </select>
    <input type="file" name="img" accept="image/*" required>
    <button type="submit">Add Product</button>
</form>

<div style="text-align:center;">
    <button class="back" onclick="window.location.href='admin_dashboard.php'">Back to Dashboard</button>
</div>

<h2 style="text-align:center; margin-top:40px;">Existing Products</h2>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Type</th>
<th>Image</th>
<th>Action</th>
</tr>
<?php while($row = $products->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo htmlspecialchars($row['type']); ?></td>
<td><img class="prod-img" src="images/<?php echo htmlspecialchars($row['img']); ?>" alt="Product Image"></td>
<td>
    <button class="delete" onclick="if(confirm('Are you sure to delete this product?')){ window.location.href='add_product.php?delete_id=<?php echo $row['id']; ?>'; }">Delete</button>
</td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
