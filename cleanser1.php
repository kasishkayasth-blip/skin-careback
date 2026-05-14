<?php 
$category = 'cleanser';
include("includes/navbar.php"); 
include("connect.php"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cleansers - DailyGlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/cetegory.css">

</head>
<body>

    <h1>Our Cleansers Collection</h1>

    <div class="product-grid">
        <?php
        $sql = "SELECT * FROM products WHERE category='Cleanser'"; // capitalized to match admin value
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
                <div class="product-card">
                    <img src="img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p>₹<?php echo htmlspecialchars($row['price']); ?></p>
                    <div class="desc"><?php echo htmlspecialchars($row['description']); ?></div>

                    <form method="POST" action="cart1.php">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="buy-btn">Add to Cart</button>
                    </form>
                </div>
        <?php
            }
        } else {
            echo "<p style='text-align:center; font-size:20px; color:#777;'>No cleansers found.</p>";
        }
        ?>
    </div>
<?php include("includes/footer.html"); ?>
</body>
</html>
