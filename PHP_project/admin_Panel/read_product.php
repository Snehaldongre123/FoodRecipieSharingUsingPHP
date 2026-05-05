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
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Read Product</title>
   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
   <style>
      .product-view-container {
         max-width: 700px;
         margin: 100px auto;
         background: #fff;
         padding: 20px;
         border-radius: 10px;
         box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      .product-card img.image {
         width: 100%;
         height: auto;
         border-radius: 10px;
         margin-bottom: 15px;
      }
      .product-card p { margin: 10px 0; }
   </style>
</head>
<body>
<?php include '../components/admin_header.php'; ?>

<div class="product-view-container">
   <div class="heading">
      <h1><i class='bx bx-ice-cream'></i> <?= htmlspecialchars($product['name']); ?></h1>
      <img src="../image/separator-img.png" alt="">
   </div>

   <div class="product-card">
      <img src="../uploaded_files/<?= htmlspecialchars($product['image']); ?>" class="image" alt="">
      <div class="price">₹<?= htmlspecialchars($product['price']); ?></div>
      <p>Status: <strong style="color:<?= $product['status']=='active'?'limegreen':'coral' ?>">
         <?= htmlspecialchars($product['status']); ?>
      </strong></p>
      <p>Description:<br> <?= nl2br(htmlspecialchars($product['product_detail'] ?? 'No details available')); ?></p>
   </div>
</div>
</body>
</html>
