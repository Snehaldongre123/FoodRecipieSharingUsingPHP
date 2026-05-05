<?php
include '../components/connect.php';

if(isset($_COOKIE['seller_id'])){
   $seller_id = $_COOKIE['seller_id'];
}else{
   $seller_id = '';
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

if(isset($_POST['confirm_delete'])){
   $delete = $conn->prepare("DELETE FROM `products` WHERE id=? AND seller_id=?");
   $delete->execute([$id, $seller_id]);
   header("Location: view_products.php");
   exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Delete Product</title>
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
<?php include '../components/admin_header.php'; ?>

<div class="product-form">
   <h1>Delete Product</h1>
   <p>Are you sure you want to delete <strong><?= htmlspecialchars($product['name']); ?></strong>?</p>
   <form action="" method="post">
      <button type="submit" name="confirm_delete" class="btn" style="background:red;">Yes, Delete</button>
      <a href="view_products.php" class="btn">Cancel</a>
   </form>
</div>
</body>
</html>
