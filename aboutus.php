<?php 
 include("includes/user_auth.php"); 

include("includes/navbar.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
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
      line-height: 1.8;
    }

    .about-container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 80px 10%;
      gap: 50px;
      min-height: 80vh;
    }

    /* Left: Logo */
    .about-logo {
      flex: 1;
      text-align: center;
    }

    /* Right: Text */
    .about-text {
      flex: 2;
    }

    .about-text h2 {
      font-size: 36px;
      color: #00B140;
      margin-bottom: 20px;
    }

    .about-text p {
      font-size: 18px;
      margin-bottom: 20px;
      color: #555;
    }

    /* First letter style for luxury touch */
    .about-text p::first-letter {
      font-size: 28px;
      font-weight: bold;
      color: #00B140;
    }

    /* Highlight short large paragraph */
    .highlight {
      font-size: 28px;
      font-weight: bold;
      color: #00B140;
      margin-top: 30px;
    }

  </style>
</head>
<body>

  <section class="about-container">
    <!-- Left Side Logo -->
    <div class="about-logo">
      <svg width="400" height="100" viewBox="0 0 400 100" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="greenGradient" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" style="stop-color:#00B140;stop-opacity:1"/>
            <stop offset="100%" style="stop-color:#00FF72;stop-opacity:1"/>
          </linearGradient>
          <style>
            .text {
              font-family: 'Cinzel', serif;
              font-weight: 700;
              font-size: 70px;
              fill: url(#greenGradient);
              letter-spacing: -4px;
            }
          </style>
        </defs>
        <text x="0" y="70" class="text">DailyGlow</text>
      </svg>
    </div>

    <!-- Right Side Content -->
    <div class="about-text">
      <h2>About Us</h2>
      <p>
        At <strong> DailyGlow</strong>, we believe that true beauty begins with self-care and confidence. 
        Our journey started with a vision to bring luxurious yet daily-usable skincare products to everyone. 
        We meticulously craft each product with natural ingredients, combining modern science and traditional wisdom, 
        ensuring every application nourishes, protects, and enhances your natural glow. 
        From morning rituals to evening indulgences, our products are designed to fit seamlessly into your lifestyle, 
        making self-care effortless, enjoyable, and transformative. Every step, every touch, every product is a promise 
        to help you shine with radiant health and inner confidence, turning ordinary moments into extraordinary ones.
      </p>
      <p class="highlight">
        Experience luxury and radiance in every daily ritual!
      </p>
    </div>
  </section>

</body>
</html>

<?php include("includes/footer.html"); ?>
