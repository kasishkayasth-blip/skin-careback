<?php
include("includes/navbar.php");
include("connect.php");

$user_id = $_SESSION['user_id'];

/* ==============================
   🧩 HANDLE CART ACTIONS
============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ADD to cart
    if (isset($_POST['action']) && $_POST['action'] === 'add' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id=$user_id AND product_id=$product_id");
        } else {
            mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
        }
    }

    // UPDATE quantity
    if (isset($_POST['action']) && $_POST['action'] === 'update' && isset($_POST['cart_id'], $_POST['quantity'])) {
        $cart_id = intval($_POST['cart_id']);
        $quantity = intval($_POST['quantity']);
        mysqli_query($conn, "UPDATE cart SET quantity=$quantity WHERE id=$cart_id AND user_id=$user_id");
    }

    // REMOVE item
    if (isset($_POST['action']) && $_POST['action'] === 'remove' && isset($_POST['cart_id'])) {
        $cart_id = intval($_POST['cart_id']);
        mysqli_query($conn, "DELETE FROM cart WHERE id=$cart_id AND user_id=$user_id");
    }
}

// Fetch user's cart items
$sql = "SELECT c.id AS cart_id, p.id AS product_id, p.name, p.price, p.image, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart - DailyGlow</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin: 0; 
        padding: 0;
        box-sizing: border-box; 
        font-family: 'Cinzel', serif;
     }
    body { 
        background-color: #fdfdfd;
         color: #333;
          min-height: 100vh;
         }
    h1 {
         text-align: center; 
         font-size: 42px;
          color: #00B140;
           margin: 40px 0; 
           font-family: 'Oswald', sans-serif;
         }
    .cart-container { width: 90%; max-width: 1000px; margin: auto; margin-bottom: 50px; background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .cart-item { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #eee; padding: 15px 0; gap: 15px; }
    /* .cart-item img { width: 120px; height: 120px; object-fit: cover; border-radius: 10px; } */
    
.cart-item img {
    width: 120px;
    height: 120px;
    object-fit: contain;   /* ✅ show full image without cropping */
    border-radius: 10px;
    background: #fff;      /* optional: adds white background behind transparent images */
    border: 1px solid #eee; /* optional subtle border for clean look */
    padding: 5px;          /* optional — prevents image from touching edges */
}

    .item-details { flex: 2; margin-left: 20px; }
    .item-details h3 { color: #00B140; margin-bottom: 8px; }
    .item-details p { color: #555; }
    .quantity { display: flex; align-items: center; gap: 10px; }
    .quantity input { width: 50px; text-align: center; padding: 5px; border-radius: 5px; border: 1px solid #ccc; }
    .update-btn { padding: 8px 15px; background: #00B140; color: white; border: none; border-radius: 25px; cursor: pointer; font-weight: bold; transition: 0.3s; }
    .update-btn:hover { background: #00FF72; }
    .remove-btn { background: red; color: white; padding: 8px 15px; border: none; border-radius: 25px; cursor: pointer; font-weight: bold; transition: 0.3s; }
    .remove-btn:hover { background: darkred; }
    .cart-summary { text-align: right; margin-top: 30px; font-size: 18px; }
    .checkout-btn { padding: 12px 35px; background: #00B140; color: white; border: none; border-radius: 25px; cursor: pointer; font-size: 18px; margin-top: 15px; transition: 0.3s; }
    .checkout-btn:hover { background: #00FF72; }
    @media(max-width: 768px) { .cart-item { flex-direction: column; align-items: flex-start; } .quantity { margin-top: 10px; } .cart-summary { text-align: left; } }
</style>
</head>
<body>

<h1>Your Cart</h1>

<div class="cart-container">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
        ?>
        <div class="cart-item">
            <img src="img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="item-details">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p>Price: ₹<?php echo htmlspecialchars($row['price']); ?></p>
                <p>Subtotal: ₹<?php echo $subtotal; ?></p>
            </div>

            <!-- UPDATE FORM -->
            <form class="quantity" method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                <label>Qty:</label>
                <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" min="1">
                <button class="update-btn" type="submit">Update</button>
            </form>

            <!-- REMOVE FORM -->
            <form method="POST">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                <button class="remove-btn" type="submit">Remove</button>
            </form>
        </div>
        <?php
    }

   echo '
    <div class="cart-summary">
        <p><strong>Subtotal: ₹' . $total . '</strong></p>
        <a href="checkout.php" class="checkout-btn" style="text-decoration:none; display:inline-block; text-align:center;">Proceed to Checkout</a>
    </div>';

} else {
    echo "
<p style='text-align:center; font-size:20px; color:#777; margin-top:40px;'>Your cart is empty.</p>
<div style='text-align:center; margin-top:20px;'>
    <a href='index1.php' 
       style='padding:12px 25px; border-radius:25px; background:#00B140; color:#fff; text-decoration:none; font-size:16px;'>
       Continue Shopping
    </a>
</div>
";

}
?>
</div>

<?php include("includes/footer.html"); ?>
</body>
</html>
