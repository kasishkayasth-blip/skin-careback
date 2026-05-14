<?php
session_start();
include("../connect.php");

// ✅ Redirect if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin1.php");
    exit();
}

// ✅ Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: adminlogin1.php");
    exit();
}

// ✅ Add Product
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // ✅ Use selected file name only, DO NOT upload again
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']); // just store filename
    }

    $insert = "INSERT INTO products (name, category, price, description, image) 
               VALUES ('$name', '$category', '$price', '$description', '$image')";
    mysqli_query($conn, $insert);
    header("Location: add_products.php?msg=Product Added Successfully");
    exit();
}

// ✅ Delete Product (only removes DB record)
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM products WHERE id='$delete_id'");
    header("Location: add_products.php?msg=Product Deleted Successfully");
    exit();
}

// ✅ Search Products
$search_query = "";
if (isset($_GET['search']) && $_GET['search'] !== "") {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
    $result = mysqli_query($conn, "SELECT * FROM products 
        WHERE name LIKE '%$search_query%' OR category LIKE '%$search_query%' 
        ORDER BY id DESC");
} else {
    $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Products | Admin Panel</title>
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

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .logout-btn {
        background-color: #ff4d4d;
        color: #fff;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    .logout-btn:hover {
        background-color: #d93636;
    }

    .msg {
        background: #d4edda;
        color: #155724;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 15px;
        border: 1px solid #c3e6cb;
        display: inline-block;
    }

    form.add-form {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 40px;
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

    button, .search-btn {
        background-color: #00B140;
        color: #fff;
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }

    button:hover, .search-btn:hover {
        background-color: #008c35;
    }

    /* ✅ Search Bar */
    .search-bar {
        margin-bottom: 20px;
    }

    .search-bar form {
        display: flex;
        gap: 10px;
        align-items: center;
        max-width: 500px;
    }

    .search-bar input {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
    }

    .search-reset {
        background-color: #444;
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        transition: 0.3s;
    }

    .search-reset:hover {
        background-color: #222;
    }

    /* ✅ Table */
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
        word-wrap: break-word;
    }

    th {
        background-color: #333;
        color: #fff;
    }

    tr:hover {
        background-color: #f7f7f7;
    }

    /* ✅ Image Cell Fix */
    /* td img {
        display: block;
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
        margin: auto;
    } */
        td img {
    display: block;
    width: 100px;
    height: auto;
    max-height: 100px;
    object-fit: contain; /* ensures full image is visible */
    border-radius: 6px;
    border: 1px solid #ddd;
    margin: auto;
    background-color: #fff;
    padding: 5px;
}


    td {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .action-btn {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 5px;
        text-decoration: none;
        color: #fff;
        margin-right: 8px;
        transition: 0.3s;
    }

    .edit-btn {
        background-color: #00B140;
    }

    .edit-btn:hover {
        background-color: #008c35;
    }

    .delete-btn {
        background-color: #ff4d4d;
    }

    .delete-btn:hover {
        background-color: #d93636;
    }

</style>
</head>
<body>

<div class="nav" style="background:#333; padding:15px; border-radius:8px; margin-bottom:20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <a href="add_products.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Products</a>
        <a href="admin_orders.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Orders</a>
        <a href="admin_users.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Customers</a>
        <a href="messages1.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Messages</a>
    </div>
    <a href="add_products.php?logout=true" style="color:#ff4d4d; text-decoration:none; font-weight:500;">Logout</a>
</div>

<!-- ✅ Top Bar -->
<div class="top-bar">
    <h2>Manage Products</h2>
</div>

<?php if (isset($_GET['msg'])) { ?>
    <div class="msg"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php } ?>

<!-- ✅ Search Bar -->
<div class="search-bar">
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by name or category..." value="<?php echo htmlspecialchars($search_query); ?>">
        <button type="submit" class="search-btn">Search</button>
        <?php if (!empty($search_query)) { ?>
            <a href="add_products.php" class="search-reset">Reset</a>
        <?php } ?>
    </form>
</div>

<!-- ✅ Add Product Form -->
<form method="POST" enctype="multipart/form-data" class="add-form">
    <h3>Add New Product</h3>
    <input type="text" name="name" placeholder="Product Name" required>
    
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="Special Collection">Exclusive Collection</option>
        <option value="Serum">Serum</option>
        <option value="Face Mask">Face Mask</option>
        <option value="Oily Skin">Oily Skin</option>
        <option value="Body Care">Body Care</option>
        <option value="Cleanser">Cleanser</option>
        <option value="Exfoliator">Exfoliator</option>
        <option value="Eye Care">Eye Care</option>
        <option value="Lip Care">Lip Care</option>
        <option value="Moisturizer">Moisturizer</option>
        <option value="Scrub">Scrub</option>
        <option value="Sunscreen">Sunscreen</option>
        <option value="Tan Remove">Tan Remove</option>
    </select>

    <input type="text" name="price" placeholder="Price (₹)" required>
    <textarea name="description" rows="3" placeholder="Product Description"></textarea>
    
    <label>Upload Product Image (select from img folder):</label>
    <input type="file" name="image" accept="image/*" required>

    <button type="submit" name="add_product">Add Product</button>
</form>

<!-- ✅ Product Table -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price (₹)</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <?php if (!empty($row['image'])) { ?>
                            <img src="../img/<?php echo htmlspecialchars($row['image']); ?>" alt="Product">
                        <?php } else { echo "No Image"; } ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><?php echo htmlspecialchars($row['price']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Edit</a>
                        <a href="add_products.php?delete_id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this product?');" 
                           class="action-btn delete-btn">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="7" style="text-align:center;">No products found.</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
