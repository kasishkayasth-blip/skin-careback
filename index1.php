<?php
session_start();
include("includes/user_auth.php");
include("connect.php");
include("includes/navbar.php");
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DailyGlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gabriela:wght@400&display=swap" rel="stylesheet">
</head>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Cinzel', serif;
    }

    body {
        background: #fdfdfd;
        color: #333;
    }

    /*  Video  */
    .containvideo{
        position: relative;
        width: 100%;
        height: 90vh;
        overflow: hidden;
    }

    .hero-video-bg {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        filter: brightness(0.5);
    }

    .hero-video-overlay {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        text-align: center;
        color: #fff;
        padding: 0 20px;
    }

    .hero-video-overlay h1 {
        font-size: 64px;
        margin-bottom: 20px;
        letter-spacing: -2px;
        background: linear-gradient(90deg, #00B140, #00FF72);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-video-overlay p {
        font-size: 20px;
        max-width: 600px;
        margin-bottom: 30px;
    }

    .hero-video-overlay button {
        padding: 15px 40px;
        font-size: 18px;
        color: #fff;
        background: #00B140;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        transition: 0.3s;
    }

    .hero-video-overlay button:hover {
        background: #00FF72;
    }

    /* collection */
    .home-products {
        padding: 80px 20px;
        background: #f9fff9;
        text-align: center;
    }

    .home-products h2 {
        font-size: 42px;
        margin-bottom: 50px;
        color: #00B140;
        font-family: 'Gabriela', serif;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        justify-items: center;
    }

    .product-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: transform 0.3s;
        width: 100%;
        max-width: 250px;
    }

    .product-card:hover {
        transform: translateY(-10px);
    }

    .product-card img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    .product-card h3 {
        padding: 15px 0 5px;
        color: #00B140;
    }

    .product-card p {
        padding-bottom: 15px;
        color: #555;
    }

    .buy-now {
        display: block;
        width: 80%;
        margin: 10px auto 20px;
        padding: 10px 0;
        background: #00B140;
        color: #fff;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-size: 16px;
    }

    .buy-now:hover {
        background: #00FF72;
    }

    /* category */
    .category-section {
        padding: 80px 20px;
        text-align: center;
        background: #f9fff9;
    }

    .category-section h2 {
        font-size: 42px;
        color: #00B140;
        margin-bottom: 50px;
        font-family: 'Gabriela', serif;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 30px;
        justify-items: center;
    }

    .category-card {
        position: relative;
        width: 220px;
        height: 280px;
        border-radius: 20px;
        overflow: hidden;
        cursor: pointer;
    }

    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .category-card img {
        /* width: 100%;
        height: 100%;
        object-fit: cover; */
         width: 100%;
    height: 100%;
    object-fit: contain;    /* show full image */
    background-color: #fff; /* white background for balance */
    padding: 10px;          /* small inner space */
    /* transition: transform 0.3s ease; */
    }

    .category-card:hover img {
        transform: scale(1.1);
    }

    .category-card .category-name {
        position: absolute;
        bottom: 0;
        width: 100%;
        padding: 15px 0;
        background: rgba(0, 177, 64, 0.85);
        color: #fff;
        font-size: 20px;
        font-weight: 600;
        text-align: center;
        letter-spacing: 1px;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
    }

    .category-card:hover .category-name {
        background: rgba(0, 255, 114, 0.85);
    }
</style>

<body>
    <section class="containvideo">
        <video autoplay muted loop playsinline class="hero-video-bg">
            <source src="https://www.w3schools.com/howto/rain.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="hero-video-overlay">
            <h1>Glow Every Day</h1>
            <p>Experience freshness, luxury, and a radiant glow with our premium daily-use products.</p>
            <button onclick="window.location.href='#products'">Shop Now</button>
        </div>
    </section>

    <section class="home-products" id="products">
        <h2>Our Exclusive Collection</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="img/p2.png" alt="Product 1">
                <h3>Product 1</h3>
                <p>₹1200</p>
                <a class="buy-now" href="exclusivcollection1.php" style="text-decoration:none; ">
                    <!-- <img src="img/scrub.webp" alt="Scrubs"> -->
                    <div class="category-name">Explore more</div>
                </a>
            </div>
            <div class="product-card">
                <img src="img/oilskin1.webp" alt="Product 2">
                <h3>Product 2</h3>
                <p>₹1500</p>
               <a class="buy-now" href="exclusivcollection1.php" style="text-decoration:none; ">
                    <!-- <img src="img/scrub.webp" alt="Scrubs"> -->
                    <div class="category-name">Explore more</div>
                </a>
            </div>
            <div class="product-card">
                <img src="img/p1.avif" alt="Product 3">
                <h3>Product 3</h3>
                <p>₹900</p>
               <a class="buy-now" href="exclusivcollection1.php" style="text-decoration:none; ">
                    <!-- <img src="img/scrub.webp" alt="Scrubs"> -->
                    <div class="category-name">Explore more</div>
                </a>
            </div>
            <div class="product-card">
                <img src="img/lipcare.webp" alt="Product 4">
                <h3>Product 4</h3>
                <p>₹2000</p>
               <a class="buy-now" href="exclusivcollection1.php" style="text-decoration:none; ">
                    <!-- <img src="img/scrub.webp" alt="Scrubs"> -->
                    <div class="category-name">Explore more</div>
                </a>
            </div>
        </div>
    </section>

    <section class="category-section">
        <h2>Shop by Category</h2>
        <div class="category-grid">
            <div class="category-card">
                <a href="cleanser1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/hyphenclean.webp" alt="Cleansers">
                    <div class="category-name">Cleansers</div>
                </a>
            </div>
            <div class="category-card">
                <a href="moisturizers1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/dot.jpeg" alt="Moisturizers">
                    <div class="category-name">Moisturizers</div>
                </a>
            </div>
            <div class="category-card">
                <a href="serum1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/serum.webp" alt="Serums">
                    <div class="category-name">Serums</div>
                </a>
            </div>
            <div class="category-card">
                <a href="facemask1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/koreamask.jpg" alt="Face Masks">
                    <div class="category-name">Face Masks</div>
                </a>
            </div>
            <div class="category-card">
                <a href="exfoliator1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/dermae.webp" alt="Exfoliators">
                    <div class="category-name">Exfoliators</div>
                </a>
            </div>
            <div class="category-card">
                <a href="sunscreen1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/hyphenss.webp" alt="Sunscreens">
                    <div class="category-name">Sunscreens</div>
                </a>
            </div>
            <div class="category-card">
                <a href="eyecare1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/blink.webp" alt="Eye Care">
                    <div class="category-name">Eye Care</div>
                </a>
            </div>
            <div class="category-card">
                <a href="faceoil1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/faceoil.jpg" alt="Face Oils">
                    <div class="category-name">Face Oils</div>
                </a>
            </div>
            <div class="category-card">
                <a href="lipscare1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/lipbalm.webp" alt="Lip Care">
                    <div class="category-name">Lip Care</div>
                </a>
            </div>
            <div class="category-card">
                <a href="bodycare1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/niveabody.webp" alt="Body Care">
                    <div class="category-name">Body Care</div>
                </a>
            </div>
            <div class="category-card">
                <a href="scrubs1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/mscrub.jpg" alt="Scrubs">
                    <div class="category-name">Scrubs</div>
                </a>
            </div>
            <div class="category-card">
                <a href="tannremove1.php" style="text-decoration:none; color:inherit;">
                    <img src="img/dtan.jpg" alt="Tann Remove">
                    <div class="category-name">Tann Remove</div>
                </a>
            </div>
        </div>
    </section>

    <?php include("includes/footer.html"); ?>
</body>
</html>