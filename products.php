<?php
session_start();
include("includes/user_auth.php");
include("connect.php");
include("includes/navbar.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>All Products - DailyGlow</title>
</head>

<style>
body{
    background:#f9fff9;
    font-family: 'Gabriela', serif;
}

.products-section{
    padding:80px 20px;
    text-align:center;
}

.products-section h1{
    color:#00B140;
    margin-bottom:40px;
}

.product-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
    max-width:1200px;
    margin:auto;
}

.product-card{
    background:#fff;
    padding:15px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.product-card img{
    width:100%;
    height:300px;
    object-fit:cover;
}

.product-card h3{
    margin:15px 0 10px;
    color:#00B140;
}

.buy-btn{
    display:inline-block;
    padding:8px 20px;
    background:#00B140;
    color:#fff;
    border-radius:20px;
    text-decoration:none;
}
</style>

<body>

<section class="products-section">
    <h1>All Products</h1>

    <div class="product-grid">

        <div class="product-card">
            <img src="img/hyphenclean.webp">
            <h3>Cleansers</h3>
            <a href="cleanser1.php" class="buy-btn">View</a>
        </div>

        <div class="product-card">
            <img src="img/dot.jpeg">
            <h3>Moisturizers</h3>
            <a href="moisturizers1.php" class="buy-btn">View</a>
        </div>

        <div class="product-card">
            <img src="img/serum.webp">
            <h3>Serums</h3>
            <a href="serum1.php" class="buy-btn">View</a>
        </div>

<div class="product-card">
    <img src="img/koreamask.jpg">
    <h3>Face Masks</h3>
    <a href="facemask1.php" class="buy-btn">View</a>
</div>

<div class="product-card">
    <img src="img/dermae.webp">
    <h3>Exfoliators</h3>
    <a href="exfoliator1.php" class="buy-btn">View</a>
</div>

<div class="product-card">
    <img src="img/hyphenss.webp">
    <h3>Sunscreens</h3>
    <a href="sunscreen1.php" class="buy-btn">View</a>
</div>

<div class="product-card">
    <img src="img/faceoil.jpg">
    <h3>Face Oils</h3>
    <a href="faceoil1.php" class="buy-btn">View</a>
</div>

<div class="product-card">
    <img src="img/lipbalm.webp">
    <h3>Lip Care</h3>
    <a href="lipscare1.php" class="buy-btn">View</a>
</div>

<div class="product-card">
    <img src="img/niveabody.webp">
    <h3>Body Care</h3>
    <a href="bodycare1.php" class="buy-btn">View</a>
</div>

<div class="product-card">
    <img src="img/mscrub.jpg">
    <h3>Scrubs</h3>
    <a href="scrubs1.php" class="buy-btn">View</a>
</div>

<div class="product-card">
    <img src="img/dtan.jpg">
    <h3>Tann Remove</h3>
    <a href="tannremove1.php" class="buy-btn">View</a>
</div>

<div class="product-card">
    <img src="img/blink.webp">
    <h3>Eye care</h3>
    <a href="eyecare1.php" class="buy-btn">View</a>
</div>


        <!-- Add more as needed -->

    </div>
</section>

<?php include("includes/footer.html"); ?>

</body>
</html>