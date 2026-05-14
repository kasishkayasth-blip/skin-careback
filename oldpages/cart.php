<?php include("includes/navbar.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart - DailyGlow</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cinzel', serif; }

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

    .cart-container {
        width: 90%;
        max-width: 1000px;
        margin: auto; 
        margin-bottom: 50px;
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .cart-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #eee;
        padding: 15px 0;
        gap: 15px;
    }

    .cart-item img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
    }

    .item-details {
        flex: 2;
        margin-left: 20px;
    }

    .item-details h3 {
        color: #00B140;
        margin-bottom: 8px;
    }

    .item-details p {
        color: #555;
    }

    .quantity {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .quantity input {
        width: 50px;
        text-align: center;
        padding: 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .update-btn {
        padding: 8px 15px;
        background: #00B140;
        color: white;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    .update-btn:hover { background: #00FF72; }

    .remove-btn {
        background: red;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    .remove-btn:hover { background: darkred; }

    .cart-summary {
        text-align: right;
        margin-top: 30px;
        font-size: 18px;
    }

    .checkout-btn {
        padding: 12px 35px;
        background: #00B140;
        color: white;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-size: 18px;
        margin-top: 15px;
        transition: 0.3s;
    }

    .checkout-btn:hover { background: #00FF72; }

    @media(max-width: 768px) {
        .cart-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .quantity {
            margin-top: 10px;
        }

        .cart-summary {
            text-align: left;
        }
    }
</style>
</head>
<body>

<h1>Your Cart</h1>

<div class="cart-container">
    <div class="cart-item">
        <img src="img/p1.avif" alt="Cleansing Gel">
        <div class="item-details">
            <h3>Cleansing Gel</h3>
            <p>Price: ₹799</p>
        </div>
        <div class="quantity">
            <label>Qty:</label>
            <input type="number" value="1" min="1">
            <button class="update-btn">Update</button>
        </div>
        <button class="remove-btn">Remove</button>
    </div>

    <div class="cart-item">
        <img src="https://via.placeholder.com/120x120.png?text=Face+Wash" alt="Face Wash">
        <div class="item-details">
            <h3>Face Wash</h3>
            <p>Price: ₹650</p>
        </div>
        <div class="quantity">
            <label>Qty:</label>
            <input type="number" value="2" min="1">
            <button class="update-btn">Update</button>
        </div>
        <button class="remove-btn">Remove</button>
    </div>

    <div class="cart-summary">
        <p>Subtotal: ₹2100</p>
        <button class="checkout-btn">Proceed to Checkout</button>
    </div>
</div>

</body>
</html>
<?php include("includes/footer.html"); ?>