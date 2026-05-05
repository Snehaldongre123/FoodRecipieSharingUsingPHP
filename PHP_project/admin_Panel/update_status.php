<?php
include '../components/connect.php';

if(isset($_COOKIE['seller_id'])){
   $seller_id = $_COOKIE['seller_id'];
}else{
   header('Location: login.php');
   exit();
}

if(isset($_GET['id']) && isset($_GET['action'])){
   $product_id = $_GET['id'];
   $action = $_GET['action'];

   if($action == 'deactivate'){
      $new_status = 'inactive';
   } elseif($action == 'activate'){
      $new_status = 'active';
   } else {
      exit('Invalid action');
   }

   $update = $conn->prepare("UPDATE `products` SET status = ? WHERE id = ? AND seller_id = ?");
   $update->execute([$new_status, $product_id, $seller_id]);

   header("Location: " . ($new_status == 'active' ? 'view_products.php' : 'deactive.php'));
   exit();
} else {
   header("Location: view_products.php");
   exit();
}
?>
