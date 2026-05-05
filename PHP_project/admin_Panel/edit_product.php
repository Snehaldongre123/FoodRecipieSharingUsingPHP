<?php
include '../components/connect.php';

if(isset($_COOKIE['seller_id'])){
   $seller_id = $_COOKIE['seller_id'];
}else{
   header('Location: login.php');
   exit();
}

$id = $_GET['id'] ?? null;
if(!$id){
   header('Location: view_products.php');
   exit();
}

$stmt = $conn->prepare("SELECT * FROM `products` WHERE id = ? AND seller_id = ?");
$stmt->execute([$id, $seller_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product){
   echo "<p>Product not found or no access.</p>";
   exit();
}

if(isset($_POST['update'])){
   $name = $_POST['name'];
   $price = $_POST['price'];
   $status = $_POST['status'];
   $product_detail = $_POST['product_detail'];

   $update = $conn->prepare("UPDATE `products` SET name=?, price=?, status=?, product_detail=? WHERE id=? AND seller_id=?");
   $update->execute([$name, $price, $status, $product_detail, $id, $seller_id]);

   header("Location: view_products.php");
   exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Edit Product</title>
   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
   <style>
      .product-form {
         max-width: 600px;
         margin: 50px auto;
         background: #fff;
         padding: 25px;
         border-radius: 12px;
         box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      .product-form input, 
      .product-form select, 
      .product-form textarea {
         width: 100%;
         margin-bottom: 15px;
         padding: 10px;
         border-radius: 6px;
         border: 1px solid #ccc;
      }
      .product-form button {
         background: #4CAF50;
         color: white;
         border: none;
         padding: 10px 20px;
         border-radius: 6px;
         cursor: pointer;
      }
      .product-form button:hover { background: #45a049; }
   </style>
</head>
<body>
<?php include '../components/admin_header.php'; ?>

<div class="product-form">
   <h1><i class='bx bx-edit'></i> Edit Product</h1>
   <form action="" method="post">
      <label>Product Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required>

      <label>Price (₹)</label>
      <input type="number" name="price" value="<?= htmlspecialchars($product['price']); ?>" required>

      <label>Status</label>
      <select name="status">
         <option value="active" <?= $product['status']=="active" ? "selected" : "" ?>>Active</option>
         <option value="inactive" <?= $product['status']=="inactive" ? "selected" : "" ?>>Inactive</option>
      </select>

      <label>Product Details</label>
      <textarea name="product_detail" rows="5" required><?= htmlspecialchars($product['product_detail']); ?></textarea>

      <button type="submit" name="update"><i class='bx bx-save'></i> Update</button>
   </form>
</div>
</body>
</html>
