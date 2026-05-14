<?php
session_start();
include("../connect.php");

// ✅ Redirect if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin1.php");
    exit();
}

// ✅ Get product details
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id'");
    $product = mysqli_fetch_assoc($result);
    if (!$product) {
        header("Location: add_products.php?msg=Product not found");
        exit();
    }
} else {
    header("Location: add_products.php");
    exit();
}

// ✅ Update product
if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image = $product['image']; // Keep old image by default

    // ✅ Handle image upload (optional)
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../img/";
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                // Delete old image if exists
                if (!empty($product['image']) && file_exists("../img/" . $product['image'])) {
                    unlink("../img/" . $product['image']);
                }
                $image = $fileName;
            }
        }
    }

    $update = "UPDATE products 
               SET name='$name', category='$category', price='$price', description='$description', image='$image' 
               WHERE id='$product_id'";
    mysqli_query($conn, $update);

    header("Location: add_products.php?msg=Product Updated Successfully");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product | Admin Panel</title>
<style>
    body {
        background-color: #f5f6fa;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 30px;
    }

    h2 {
        color: #333;
        margin-bottom: 20px;
    }

    form {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        max-width: 600px;
    }

    input, textarea, select {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }

    img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 6px;
        margin-top: 10px;
    }

    button {
        background-color: #00B140;
        color: #fff;
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }

    button:hover {
        background-color: #008c35;
    }

    .back-btn {
        background-color: #333;
        color: #fff;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    .back-btn:hover {
        background-color: #555;
    }
</style>
</head>
<body>

<!-- <a href="products.php" class="back-btn">← Back to Products</a> -->
<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Product Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

    <label>Category:</label>
    <select name="category" required>
        <option value="">Select Category</option>
        <?php
        $categories = [
            'Special Collection', 'Serum', 'Face Mask', 'Oily Skin', 'Body Care',
            'Cleanser', 'Exfoliator', 'Eye Care', 'Lip Care', 'Moisturizer',
            'Scrub', 'Sunscreen', 'Tan Remove'
        ];
        foreach ($categories as $cat) {
            $selected = ($product['category'] == $cat) ? 'selected' : '';
            echo "<option value='$cat' $selected>$cat</option>";
        }
        ?>
    </select>

    <label>Price (₹):</label>
    <input type="text" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>

    <label>Description:</label>
    <textarea name="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>

    <label>Product Image:</label>
    <?php if (!empty($product['image'])) { ?>
        <br><img src="../img/<?php echo htmlspecialchars($product['image']); ?>" alt="Current Image">
    <?php } ?>
    <input type="file" name="image" accept="image/*">

    <button type="submit" name="update_product">Update Product</button>
</form>

</body>
</html>
