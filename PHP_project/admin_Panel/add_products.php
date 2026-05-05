<?php
// include DB connection & check seller cookie
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    // not logged in
    header('Location: login.php');
    exit();
}

// initialize message arrays (alert.php expects these)
$warning_msg = $warning_msg ?? [];
$success_msg = $success_msg ?? [];

// check if editing
$update_id = $_GET['id'] ?? '';
$edit_product = [];

if (!empty($update_id)) {
    $stmt = $conn->prepare("SELECT * FROM `products` WHERE id = ? AND seller_id = ? LIMIT 1");
    $stmt->execute([$update_id, $seller_id]);
    $edit_product = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$edit_product) {
        $warning_msg[] = 'Invalid product ID or you are not allowed to edit this product!';
        $update_id = '';
    }
}

if (isset($_POST['publish']) || isset($_POST['draft'])) {

    $id = $update_id ?: uniqid(); // if editing, use same id
    $name = filter_var($_POST['name'] ?? '', FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'] ?? '', FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'] ?? '', FILTER_SANITIZE_STRING);
    $stock = filter_var($_POST['stock'] ?? '', FILTER_SANITIZE_STRING);

    // set status based on which button was pressed
    $status = isset($_POST['publish']) ? 'active' : 'deactive';

    // handle image
    $image = $edit_product['image'] ?? '';
    $image_name = $_FILES['image']['name'] ?? '';

    if ($image_name != '') {
        $image_name = filter_var($image_name, FILTER_SANITIZE_STRING);
        $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];

        if (!in_array($ext, $allowed)) {
            $warning_msg[] = 'Invalid image format. Allowed: jpg, jpeg, png, webp, gif';
        } else {
            $image_size = $_FILES['image']['size'];
            $image_tmp_name = $_FILES['image']['tmp_name'];

            if ($image_size > 2000000) { // 2MB limit
                $warning_msg[] = 'Image size is too large (max 2MB).';
            } else {
                $rename = uniqid('img_', true) . '.' . $ext;
                $image_folder = '../uploaded_files/' . $rename;

                if (move_uploaded_file($image_tmp_name, $image_folder)) {
                    $image = $rename;
                } else {
                    $warning_msg[] = 'Failed to move uploaded file.';
                }
            }
        }
    }

    // Insert or Update
    if (empty($warning_msg)) {
        try {
            if ($update_id) {
                // update product
                $update_product = $conn->prepare("UPDATE `products` SET name=?, price=?, image=?, stock=?, product_detail=?, status=? WHERE id=? AND seller_id=?");
                $update_product->execute([$name, $price, $image, $stock, $description, $status, $update_id, $seller_id]);
                $success_msg[] = 'Product updated successfully';
            } else {
                // insert new product
                $insert_product = $conn->prepare("INSERT INTO `products` (id, seller_id, name, price, image, stock, product_detail, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
                $success_msg[] = 'Product added successfully';
            }
        } catch (PDOException $e) {
            $warning_msg[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Ice Cream Delights - <?= $update_id ? 'Edit Product' : 'Add Product' ?></title>
   <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>
   <div class="main-container">
      <?php include '../components/admin_header.php'; ?>
      <div class="post-editor">
         <div class="heading">
            <h1><?= $update_id ? 'Edit product' : 'Add product' ?></h1>
            <img src="../image/separator-img.png" alt="">
         </div>

         <div class="form-container">
   <form action="" method="post" enctype="multipart/form-data" class="register">

      <div class="form-grid">

         <div class="input-field">
            <p>product name <span>*</span></p>
            <input type="text" name="name" maxlength="100" placeholder="add product name" required class="box" value="<?= htmlspecialchars($edit_product['name'] ?? '') ?>">
         </div>

         <div class="input-field">
            <p>product price <span>*</span></p>
            <input type="number" name="price" maxlength="100" placeholder="add product price" required class="box" step="0.01" value="<?= htmlspecialchars($edit_product['price'] ?? '') ?>">
         </div>

         <div class="input-field full-width">
            <p>product detail <span>*</span></p>
            <textarea name="description" required maxlength="1000" placeholder="add product description" class="box"><?= htmlspecialchars($edit_product['product_detail'] ?? '') ?></textarea>
         </div>

         <div class="input-field">
            <p>product stock <span>*</span></p>
            <input type="number" name="stock" maxlength="10" min="0" max="9999999999" placeholder="add product stock" required class="box" value="<?= htmlspecialchars($edit_product['stock'] ?? '') ?>">
         </div>

         <div class="input-field">
            <p>product image <?= $update_id ? '(leave blank to keep old)' : '<span>*</span>' ?></p>
            <input type="file" name="image" accept="image/*" <?= $update_id ? '' : 'required' ?> class="box">
            <?php if (!empty($edit_product['image'])): ?>
               <img src="../uploaded_files/<?= htmlspecialchars($edit_product['image']) ?>" alt="" style="width:100px;margin-top:10px;">
            <?php endif; ?>
         </div>

         <div class="flex-btn full-width">
            <input type="submit" name="publish" value="<?= $update_id ? 'update product' : 'add product' ?>" class="btn">
            <input type="submit" name="draft" value="<?= $update_id ? 'save as draft' : 'save as draft' ?>" class="btn">
         </div>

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
