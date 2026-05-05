<?php
// include DB connection & check seller cookie
include '../components/connect.php';

if (isset($_COOKIE['seller_id']) && is_numeric($_COOKIE['seller_id'])) {
    $user_id = (int) $_COOKIE['seller_id'];
} else {
    $user_id = 0; // guest id ya default
}

$warning_msg = [];  // FIXED line
$success_msg = [];

if (isset($_POST['publish']) || isset($_POST['draft'])) {

    $name = trim(filter_var($_POST['name'] ?? '', FILTER_SANITIZE_STRING));
    $description = trim(filter_var($_POST['description'] ?? '', FILTER_SANITIZE_STRING));
    $ingredients = trim(filter_var($_POST['ingredients'] ?? '', FILTER_SANITIZE_STRING));
    $steps = trim(filter_var($_POST['steps'] ?? '', FILTER_SANITIZE_STRING));
    $category_id = (int) ($_POST['category_id'] ?? 0);

    $status = isset($_POST['publish']) ? 'active' : 'removed';

    // -------- Image Upload --------
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image_name = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
        $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];
        if (!in_array($ext, $allowed)) {
            $warning_msg[] = 'Invalid image format!';
        } else {
            $rename = uniqid('recipe_', true) . '.' . $ext;
            $image_folder = '../uploaded_files/' . $rename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $image_folder)) {
                $image = $rename;
            } else {
                $warning_msg[] = 'Image upload failed!';
            }
        }
    }

    // -------- Video Upload --------
    $video = '';
    if (!empty($_FILES['video']['name'])) {
        $video_name = filter_var($_FILES['video']['name'], FILTER_SANITIZE_STRING);
        $ext = strtolower(pathinfo($video_name, PATHINFO_EXTENSION));
        $allowed = ['mp4','webm','avi','mov'];
        if (!in_array($ext, $allowed)) {
            $warning_msg[] = 'Invalid video format!';
        } else {
            $rename = uniqid('video_', true) . '.' . $ext;
            $video_folder = '../uploaded_files/' . $rename;
            if (move_uploaded_file($_FILES['video']['tmp_name'], $video_folder)) {
                $video = $rename;
            } else {
                $warning_msg[] = 'Video upload failed!';
            }
        }
    }

    // -------- Insert Recipe --------
    if (empty($warning_msg)) {
        $stmt = $conn->prepare("INSERT INTO `recipes` 
            (user_id, name, description, ingredients, steps, image, video, category_id, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $description, $ingredients, $steps, $image, $video, $category_id, $status]);
        $success_msg[] = '✅ Recipe added successfully!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Add Recipe</title>
   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
   <style>
      .recipe-form .form-row {
         display: flex;
         gap: 20px;
         margin-bottom: 20px;
         flex-wrap: wrap;
      }
      .recipe-form .form-row .input-field {
         flex: 1;
         min-width: 250px;
      }
      .recipe-form textarea {
         resize: vertical;
      }
   </style>
</head>
<body>
   <div class="main-container">
      <?php include '../components/admin_header.php'; ?>

      <div class="post-editor">
         <div class="heading">
            <h1>Add Recipe</h1>
            <img src="../image/separator-img.png" alt="">
         </div>

         <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" class="register recipe-form">

               <div class="form-row">
                  <div class="input-field">
                     <p>Recipe Name <span>*</span></p>
                     <input type="text" name="name" required class="box">
                  </div>
                  <div class="input-field">
                     <p>Category ID <span>*</span></p>
                     <input type="number" name="category_id" required class="box" min="1">
                  </div>
               </div>

               <div class="form-row">
                  <div class="input-field">
                     <p>Image</p>
                     <input type="file" name="image" accept="image/*" class="box">
                  </div>
                  <div class="input-field">
                     <p>Video</p>
                     <input type="file" name="video" accept="video/*" class="box">
                  </div>
               </div>

               <div class="form-row">
                  <div class="input-field full-width">
                     <p>Description <span>*</span></p>
                     <textarea name="description" class="box" rows="3" required></textarea>
                  </div>
               </div>

               <div class="form-row">
                  <div class="input-field full-width">
                     <p>Ingredients <span>*</span></p>
                     <textarea name="ingredients" class="box" rows="4" required></textarea>
                  </div>
               </div>

               <div class="form-row">
                  <div class="input-field full-width">
                     <p>Steps <span>*</span></p>
                     <textarea name="steps" class="box" rows="6" required></textarea>
                  </div>
               </div>

               <div class="flex-btn full-width">
                  <input type="submit" name="publish" value="Publish Recipe" class="btn">
                  <input type="submit" name="draft" value="Save as Draft" class="btn">
               </div>

            </form>
         </div>
      </div>
   </div>

   <?php include '../components/alert.php'; ?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
   <script src="../js/admin_script.js"></script>
</body>
</html>
