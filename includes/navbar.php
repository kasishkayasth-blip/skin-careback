<?php
include("includes/user_auth.php");
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Navbar</title>
<style>
/* ==========================
   RESET & BASE STYLES
========================== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Cinzel', serif;
}

body {
  background-color: #fdfdfd;
}

/* ==========================
   NAVBAR STYLING
========================== */
.navbar {
  /* display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 60px;
  background-color: #e0d9d9;
  flex-wrap: wrap;
  width: 100%;
  height: 80px; */
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 60px;
  background-color: #e0d9d9;
  flex-wrap: wrap;
  width: 100%;
  height: 80px;

  /* new addition */
  padding-left: 80px;   /* balances the visual weight of the right side */
  padding-right: 80px;  /* keep spacing symmetrical */


  /* box-shadow: 0 2px 8px rgba(0,0,0,0.1); */
  /* position: sticky; */
  /* top: 0; */
  /* z-index: 999; */
}

/* ==========================
   LOGO
========================== */
/* .logo {
  display: flex;
  align-items: center;
} */
  
.logo {
  /* display: flex;
  align-items: center;
  height: 100%; */
  display: flex;
  align-items: center;
  height: 100%;
  /* margin-right: 100px; */
}

.logo svg {
  /* height: 50px; /* ✅ balanced with nav links 
  display: block;
  margin-top: 2px; ✅ optical alignment tweak */
  height: 50px;
  display: block;
/* margin-right: 100px; */
  /* this centers it vertically & adjusts spacing slightly */
  margin-top: 2px;
  transform: translateX(10px); /* ✅ small nudge right to balance visually */
}
/* ==========================
   NAV LINKS
========================== */
.nav-links {
  list-style: none;
  display: flex;
  gap: 30px;
  align-items: center;
}

.nav-links li a {
  text-decoration: none;
  color: #333;
  font-size: 1.5rem;
  /* transition: color 0.3s ease; */
}

.nav-links li a:hover {
  color: #00B140;
}

/* ==========================
   LOGOUT ICON
========================== */
.logoutweb a svg {
  color: red;
  transition: color 0.3s ease, transform 0.3s ease;
}

.logoutweb a svg:hover {
  color: #970909;
  /* transform: scale(1.05); */
}
/*  */
.text {
            /* font-family: 'Cinzel', serif; */
            font-weight: 700;
            font-size: 70px;
            fill: url(#greenGradient);
            letter-spacing: -4px;
          }
</style>
</head>
<body>

<!-- Navbar Start -->
<nav class="navbar">
  <div class="logo">
    <svg width="400" height="100" viewBox="200 0 400 100" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="greenGradient" x1="0%" y1="0%" x2="100%" y2="0%">
          <stop offset="0%" style="stop-color:#00B140;stop-opacity:1"/>
          <stop offset="100%" style="stop-color:#00FF72;stop-opacity:1"/>
        </linearGradient>
        <!-- <style>
          .text {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 70px;
            fill: url(#greenGradient);
            letter-spacing: -4px;
          }
        </style> -->
      </defs>
      <text x="0" y="70" class="text">DailyGlow</text>
    </svg>
  </div>

  <ul class="nav-links">
    <li><a href="index1.php">Home</a></li>
    <li><a href="products.php">Products</a></li>
    <li><a href="contactus1.php">Contact</a></li>
    <li><a href="aboutus.php">About</a></li>
    <li><a href="cart1.php">Cart</a></li>
    <li>
      <a href="my_orders.php" title="My Orders">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <path d="M16 10a4 4 0 0 1-8 0"></path>
        </svg>
      </a>
    </li>
    <li class="logoutweb">
      <a href="userlogout.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="30" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round"
             stroke-linejoin="round" viewBox="0 0 24 24">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
          <polyline points="16 17 21 12 16 7"></polyline>
          <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
      </a>
    </li>
  </ul>
</nav>
<!-- Navbar End -->

</body>
</html>
