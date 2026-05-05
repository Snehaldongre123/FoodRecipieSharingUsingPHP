<?php
include '../components/connect.php';

if(isset($_COOKIE['seller_id'])){
   $seller_id = $_COOKIE['seller_id'];
}else{
   header('Location: login.php');
   exit();
}

$select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE id = ?");
$select_profile->execute([$seller_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Seller Profile</title>
   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
   <style>
      .profile-container {
         max-width: 600px;
         margin: 150px auto;
         background: #fff;
         border-radius: 10px;
         padding: 20px;
         box-shadow: 0 4px 12px rgba(0,0,0,0.1);
         text-align: center;
      }
      .profile-container img {
         width: 120px;
         height: 120px;
         border-radius: 50%;
         object-fit: cover;
         margin-bottom: 15px;
      }
      .profile-container h2 {
         margin-bottom: 10px;
         font-size: 22px;
         color: #333;
      }
      .profile-container p {
         color: #666;
         margin-bottom: 10px;
      }
      .profile-container .btn {
         display: inline-block;
         margin: 10px 5px 0;
         padding: 8px 16px;
         background: #ff4b7d;
         color: #fff;
         border-radius: 5px;
         text-decoration: none;
         transition: 0.3s;
      }
      .profile-container .btn:hover {
         background: #e63e6e;
      }
   </style>
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<div class="profile-container">
   <?php if(!empty($fetch_profile['image'])): ?>
      <img src="../uploaded_files/<?= htmlspecialchars($fetch_profile['image']); ?>" alt="Profile Picture">
   <?php else: ?>
      <img src="../image/default-avatar.png" alt="Profile Picture">
   <?php endif; ?>

   <h2><?= htmlspecialchars($fetch_profile['name']); ?></h2>
   <p><strong>Email:</strong> <?= htmlspecialchars($fetch_profile['email']); ?></p>
   <a href="update.php" class="btn"><i class='bx bx-edit'></i> Update Profile</a>
   <a href="dashboard.php" class="btn"><i class='bx bx-arrow-back'></i> Back to Dashboard</a>
</div>

<?php include '../components/alert.php'; ?>

</body>
</html>
