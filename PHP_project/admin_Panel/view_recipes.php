<?php
include '../components/connect.php';

// fetch all active recipes (sab logon ko dikhane ke liye)
$stmt = $conn->prepare("SELECT r.*, c.name AS category_name 
                        FROM `recipes` r 
                        LEFT JOIN `categories` c ON r.category_id = c.id 
                        WHERE r.status = 'active'
                        ORDER BY r.created_at DESC");
$stmt->execute();
$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>All Recipes</title>
   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
      <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>
   <div class="main-container">
      <?php include '../components/admin_header.php'; ?>

      <div class="post-editor">
         <div class="heading">
            <img src="../image/separator-img.png" alt="">
         </div>

         <div class="recipes-table-wrapper">
         <table class="recipes-table">
            <thead>
               <tr>
                  <th>Image</th>
                  <th>Recipe Name</th>
                  <th>Category</th>
                  <th>Description</th>
                  <th>Ingredients</th>
                  <th>Steps</th>
               </tr>
            </thead>
            <tbody>
               <?php if ($recipes): ?>
                  <?php foreach ($recipes as $recipe): ?>
                     <tr>
                        <td>
                           <?php if(!empty($recipe['image'])): ?>
                              <img src="../uploaded_files/<?= htmlspecialchars($recipe['image']) ?>" alt="">
                           <?php else: ?>
                              <span>No Image</span>
                           <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($recipe['name']) ?></td>
                        <td><?= htmlspecialchars($recipe['category_name'] ?? 'Uncategorized') ?></td>
                        <td><?= nl2br(htmlspecialchars(substr($recipe['description'], 0, 100))) ?>...</td>
                        <td><?= nl2br(htmlspecialchars(substr($recipe['ingredients'], 0, 100))) ?>...</td>
                        <td><?= nl2br(htmlspecialchars(substr($recipe['steps'], 0, 100))) ?>...</td>
                     </tr>
                  <?php endforeach; ?>
               <?php else: ?>
                  <tr><td colspan="6">No recipes found.</td></tr>
               <?php endif; ?>
            </tbody>
         </table>
         </div>
      </div>
   </div>
               

   <?php include '../components/alert.php'; ?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
   <script src="../js/admin_script.js"></script>
</body>
</html>
