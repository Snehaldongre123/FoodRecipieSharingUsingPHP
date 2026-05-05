<?php
include '../components/connect.php';

// Check if seller is logged in
if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Seller Dashboard | Ice Cream Delights</title>
   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<div class="main-container">

   <?php include '../components/admin_header.php'; ?>

   <section class="dashboard">
      <h1 style="margin-bottom: 20px; text-align:center;">Dashboard</h1>

      <div class="box-container">

         <!-- Welcome Box -->
         <div class="dashboard-box">
            <h3>Welcome!</h3>
            <p>
               <?php
                  $select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE id = ?");
                  $select_profile->execute([$seller_id]);
                  $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                  echo htmlspecialchars($fetch_profile['name']);
               ?>
            </p>
            <a href="update.php" class="btn">Update Profile</a>
         </div>

         <!-- Products Added -->
         <div class="dashboard-box">
            <?php
               $select_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ?");
               $select_products->execute([$seller_id]);
            ?>
            <h3><?= $select_products->rowCount(); ?></h3>
            <p>Products Added</p>
            <a href="add_products.php" class="btn">Add Products</a>
         </div>

         <!-- Active Products -->
         <div class="dashboard-box">
            <?php
               $select_active_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ? AND status = ?");
               $select_active_products->execute([$seller_id, 'active']);
            ?>
            <h3><?= $select_active_products->rowCount(); ?></h3>
            <p>Active Products</p>
            <a href="view_products.php" class="btn">See Active</a>
         </div>

         <!-- Deactive Products -->
         <div class="dashboard-box">
            <?php
               $select_deactive_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ? AND status = ?");
               $select_deactive_products->execute([$seller_id, 'deactive']);
            ?>
            <h3><?= $select_deactive_products->rowCount(); ?></h3>
            <p>Deactive Products</p>
            <a href="view_products.php" class="btn">See Deactive</a>
         </div>

         <!-- Total Orders -->
         <div class="dashboard-box">
            <?php
               $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ?");
               $select_orders->execute([$seller_id]);
            ?>
            <h3><?= $select_orders->rowCount(); ?></h3>
            <p>Total Orders</p>
            <a href="seller_orders.php" class="btn">View Orders</a>
         </div>

         <!-- Confirmed Orders -->
         <div class="dashboard-box">
            <?php
               $select_confirm_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ? AND status = ?");
               $select_confirm_orders->execute([$seller_id, 'in progress']);
            ?>
            <h3><?= $select_confirm_orders->rowCount(); ?></h3>
            <p>Confirmed Orders</p>
            <a href="seller_orders.php" class="btn">See Confirmed</a>
         </div>

         <!-- Canceled Orders -->
         <div class="dashboard-box">
            <?php
               $select_canceled_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ? AND status = ?");
               $select_canceled_orders->execute([$seller_id, 'canceled']);
            ?>
            <h3><?= $select_canceled_orders->rowCount(); ?></h3>
            <p>Canceled Orders</p>
            <a href="seller_orders.php" class="btn">See Canceled</a>
         </div>

         <div class="dashboard-box">
            <?php
               $select_recipes = $conn->prepare("SELECT * FROM `recipes` WHERE user_id = ?");
               $select_recipes->execute([$seller_id]);
            ?>
            <h3><?= $select_recipes->rowCount(); ?></h3>
            <p>Your Recipes</p>
            <a href="add_recipe.php" class="btn">Add Recipe</a>
            <a href="view_recipes.php" class="btn" style="margin-top:8px;">View Recipes</a>
         </div>

      </div>
   </section>
</div>

<script src="../js/admin_script.js"></script>

</body>
</html>
