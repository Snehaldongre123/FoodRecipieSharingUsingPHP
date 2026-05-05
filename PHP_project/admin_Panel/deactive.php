<?php
include '../components/connect.php';

if(isset($_COOKIE['seller_id'])){
   $seller_id = $_COOKIE['seller_id'];
}else{
   header('Location: login.php');
   exit();
}

// --- Delete Product Logic ---
if(isset($_POST['delete'])){
   $p_id = $_POST['product_id'];
   $p_id = filter_var($p_id, FILTER_SANITIZE_STRING);

   $delete_products = $conn->prepare("DELETE FROM `products` WHERE id = ? AND seller_id = ?");
   $delete_products->execute([$p_id, $seller_id]);

   $success_msg[] = 'Product deleted successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Deactivated Products</title>

   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="../css/view_products.css">
   <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">

   <style>
      .product-grid {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
         gap: 20px;
         margin-top: 30px;
      }
      .product-card {
         background: #fff;
         border-radius: 10px;
         box-shadow: 0 2px 10px rgba(0,0,0,0.1);
         overflow: hidden;
         transition: 0.3s ease;
         padding-bottom: 15px;
      }
      .product-card:hover {
         transform: translateY(-3px);
      }
      .product-card img.image {
         width: 100%;
         height: 200px;
         object-fit: cover;
      }
      .product-card .price {
         color: #ff6b35;
         font-weight: 600;
         font-size: 18px;
         margin: 10px;
      }
      .product-card .status {
         text-transform: capitalize;
         font-size: 14px;
         margin: 0 10px;
         color: coral;
         font-weight: 500;
      }
      .product-card .title {
         font-size: 16px;
         font-weight: 600;
         margin: 10px;
      }
      .flex-btn {
         display: flex;
         justify-content: space-around;
         margin: 15px 10px 0;
         flex-wrap: wrap;
         gap: 8px;
      }
      .btn {
         background: #ff6b35;
         color: #fff;
         border: none;
         padding: 8px 12px;
         border-radius: 6px;
         text-decoration: none;
         font-size: 14px;
         cursor: pointer;
         display: inline-flex;
         align-items: center;
         gap: 5px;
      }
      .btn:hover {
         background: #e85a2a;
      }
   </style>
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<div class="product-view-container">
   <div class="heading">
      <h1><i class='bx bx-block'></i> Deactivated Products</h1>
      <img src="../image/separator-img.png" alt="">
   </div>

   <div class="product-grid">
      <?php
         // ✅ Only show deactivated/inactive products
         $select_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ? AND status != 'active'");
         $select_products->execute([$seller_id]);

         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
      ?>
      <form action="" method="post" class="product-card">
         <input type="hidden" name="product_id" value="<?= htmlspecialchars($fetch_products['id']); ?>">

         <?php if(!empty($fetch_products['image'])){ ?>
            <img src="../uploaded_files/<?= htmlspecialchars($fetch_products['image']); ?>" class="image" alt="Product image">
         <?php } ?>

         <div class="status"><?= htmlspecialchars($fetch_products['status']); ?></div>

         <div class="price">₹<?= htmlspecialchars($fetch_products['price']); ?></div>

         <div class="content">
            <div class="title"><?= htmlspecialchars($fetch_products['name']); ?></div>

            <div class="flex-btn">
               <a href="edit_product.php?id=<?= $fetch_products['id']; ?>" class="btn">
                  <i class='bx bx-edit'></i> Edit
               </a>

               <a href="read_product.php?id=<?= $fetch_products['id']; ?>" class="btn">
                  <i class='bx bx-show'></i> View
               </a>

               <a href="update_status.php?id=<?= $fetch_products['id']; ?>&action=activate" 
                  class="btn" onclick="return confirm('Activate this product?');">
                  <i class='bx bx-check-circle'></i> Activate
               </a>

               <button type="submit" name="delete" class="btn" onclick="return confirm('Delete this product permanently?');">
                  <i class='bx bx-trash'></i> Delete
               </button>
            </div>
         </div>
      </form>
      <?php
            }
         }else{
            echo '<div class="empty"><p>No deactivated products found! <br> 
            <a href="view_products.php" class="btn" style="margin-top:1.5rem;">
               <i class="bx bx-package"></i> Back to Active Products
            </a></p></div>';
         }
      ?>
   </div>
</div>

<?php include '../components/alert.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../js/admin_script.js"></script>

</body>
</html>
