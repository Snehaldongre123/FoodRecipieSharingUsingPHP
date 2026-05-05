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
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Read Product</title>
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
<?php include '../components/admin_header.php'; ?>

<div class="product-view-container">
   <div class="heading">
      <h1><?= htmlspecialchars($product['name']); ?></h1>
      <img src="../image/separator-img.png" alt="">
   </div>

   <div class="product-card">
      <img src="../uploaded_files/<?= htmlspecialchars($product['image']); ?>" class="image" alt="">
      <div class="price">₹<?= htmlspecialchars($product['price']); ?></div>
      <p>Status: <strong style="color:<?= $product['status']=='active'?'limegreen':'coral' ?>">
         <?= htmlspecialchars($product['status']); ?>
      </strong></p>
      <p>Description: <?= nl2br(htmlspecialchars($product['description'])); ?></p>
   </div>
</div>
</body>
</html>
