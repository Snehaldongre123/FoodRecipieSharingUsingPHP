<?php
include '../components/connect.php';

if(isset($_COOKIE['seller_id'])){
   $seller_id = $_COOKIE['seller_id'];
}else{
   header('Location: login.php');
   exit();
}

// Fetch seller details
$select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE id = ?");
$select_profile->execute([$seller_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

if(!$fetch_profile){
   echo "<p>Profile not found.</p>";
   exit();
}

// --- Update Logic ---
if(isset($_POST['update'])){
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

   // Password update
   if(!empty($_POST['old_pass']) && !empty($_POST['new_pass'])){
      $old_pass = sha1($_POST['old_pass']);
      $new_pass = sha1($_POST['new_pass']);

      $verify_pass = $conn->prepare("SELECT * FROM `sellers` WHERE id = ? AND password = ?");
      $verify_pass->execute([$seller_id, $old_pass]);

      if($verify_pass->rowCount() > 0){
         $update_pass = $conn->prepare("UPDATE `sellers` SET password = ? WHERE id = ?");
         $update_pass->execute([$new_pass, $seller_id]);
      }else{
         $warning_msg[] = 'Old password is incorrect!';
      }
   }

   // Profile Image Upload
   if(!empty($_FILES['image']['name'])){
      $image = $_FILES['image']['name'];
      $image_tmp = $_FILES['image']['tmp_name'];
      $ext = pathinfo($image, PATHINFO_EXTENSION);
      $rename = uniqid().'.'.$ext;

      move_uploaded_file($image_tmp, '../uploaded_files/'.$rename);

      $update_img = $conn->prepare("UPDATE `sellers` SET image = ? WHERE id = ?");
      $update_img->execute([$rename, $seller_id]);
   }

   // Update Name + Email
   $update_profile = $conn->prepare("UPDATE `sellers` SET name = ?, email = ? WHERE id = ?");
   $update_profile->execute([$name, $email, $seller_id]);

   $success_msg[] = 'Profile updated successfully!';
   header("Location: profile.php");
   exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Update Profile</title>
   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
   <style>
      .update-container {
         max-width: 500px;
         margin: 120px auto;
         background: #fff;
         padding: 30px;
         border-radius: 12px;
         box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      }
      .update-container h2 {
         text-align: center;
         margin-bottom: 20px;
         color: #333;
      }
      .update-container label {
         font-weight: 500;
         color: #333;
         display: block;
         margin-top: 10px;
      }
      .update-container input {
         width: 100%;
         padding: 10px;
         margin-top: 6px;
         border: 1px solid #ccc;
         border-radius: 6px;
         outline: none;
      }
      .update-container .btn {
         margin-top: 20px;
         width: 100%;
         background: #ff4081;
         border: none;
         color: #fff;
         padding: 10px;
         border-radius: 6px;
         cursor: pointer;
         font-size: 16px;
      }
      .update-container .btn:hover {
         background: #e73370;
      }
   </style>
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<div class="update-container">
   <h2><i class='bx bx-user-circle'></i> Update Profile</h2>
   <form action="" method="post" enctype="multipart/form-data">
      <label>Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($fetch_profile['name']); ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($fetch_profile['email']); ?>" required>

      <label>Old Password</label>
      <input type="password" name="old_pass" placeholder="Enter old password">

      <label>New Password</label>
      <input type="password" name="new_pass" placeholder="Enter new password">

      <label>Profile Image</label>
      <input type="file" name="image" accept="image/*">

      <button type="submit" name="update" class="btn">Update Now</button>
   </form>
</div>

<?php include '../components/alert.php'; ?>

</body>
</html>
