<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cleansers - DailyGlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cinzel', serif;
        }

        body {
            /* background: #fdfdfd; */
            background-color: whitesmoke;
            color: #333;
        }

        h1 {
            text-align: center;
            font-size: 48px;
            margin: 40px 0;
            color: #00B140;

  font-family: 'Oswald', sans-serif;


        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 30px;
            width: 95%;
            margin: auto;
            margin-bottom: 60px;
        }

        .product-card {
            /* background: #fff; */
            border-radius: 15px;
            /* box-shadow: 0 8px 20px rgba(0,0,0,0.08); */
            overflow: hidden;
            /* transition: transform 0.3s; */
            /* background-color: rgb(231, 237, 237); */
            /* background-color: whitesmoke; */
            background-color: white;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .product-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            
        }

        .product-card:hover img {
            transform: scale(1.05);
        }

        .product-card h3 {
            padding: 15px 10px 5px;
            color: #00B140;
            text-align: center;
        }

        .product-card p {
            padding: 0 10px 15px;
            color: #555;
            font-weight: 500;
            text-align: center;
        }

        .product-card button {
            padding: 10px 25px;
            margin-bottom: 15px;
            background: #00B140;
            color: #fff;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .product-card button:hover {
            background: #00FF72;
        }

    </style>
</head>
<body>
    <?php include("includes/navbar.php"); ?>

    <h1>Our Sunscreen Collection</h1>

    <div class="product-grid">
        <div class="product-card">
            <img src="img/p1.avif" alt="Cleansing Gel">
            <h3>Cleansing Gel</h3>
            <p>₹799</p>
            <button >Buy Now</button>
        </div>
         <div class="product-card">
            <img src="img/p1.avif" alt="Cleansing Gel">
            <h3>Cleansing Gel</h3>
            <p>₹799</p>
            <button>Buy Now</button>
        </div>
         <div class="product-card">
            <img src="img/p1.avif" alt="Cleansing Gel">
            <h3>Cleansing Gel</h3>
            <p>₹799</p>
            <button>Buy Now</button>
        </div>
         <div class="product-card">
            <img src="img/p1.avif" alt="Cleansing Gel">
            <h3>Cleansing Gel</h3>
            <p>₹799</p>
            <button>Buy Now</button>
        </div>
         <div class="product-card">
            <img src="img/p1.avif" alt="Cleansing Gel">
            <h3>Cleansing Gel</h3>
            <p>₹799</p>
            <button>Buy Now</button>
        </div>
         <div class="product-card">
            <img src="img/p1.avif" alt="Cleansing Gel">
            <h3>Cleansing Gel</h3>
            <p>₹799</p>
            <button>Buy Now</button>
        </div>
         <div class="product-card">
            <img src="img/p1.avif" alt="Cleansing Gel">
            <h3>Cleansing Gel</h3>
            <p>₹799</p>
            <button>Buy Now</button>
        </div>
         <div class="product-card">
            <img src="img/p1.avif" alt="Cleansing Gel">
            <h3>Cleansing Gel</h3>
            <p>₹799</p>
            <button>Buy Now</button>
        </div>
    </div>

</body>
</html>
<?php include("includes/footer.html"); ?>