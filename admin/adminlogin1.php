<?php
session_start();
include("../connect.php"); // ✅ connects to your root connect.php file

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "admin_login") {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    // 1️⃣ First check traditional admin table
    $hashed_password = md5($password);
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$hashed_password' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["username"];
        echo "success";
        exit;
    } 
    
    // 2️⃣ If not found, check if it's a promoted user from the `users` table
    $u_query = "SELECT * FROM users WHERE email='$username' AND is_admin=1 LIMIT 1";
    $u_res = mysqli_query($conn, $u_query);
    
    if ($u_res && mysqli_num_rows($u_res) === 1) {
        $user_admin = mysqli_fetch_assoc($u_res);
        if (password_verify($password, $user_admin['password'])) {
            $_SESSION["admin_id"] = $user_admin["id"]; // or prefix it if needed
            $_SESSION["admin_name"] = $user_admin["fullname"];
            echo "success";
            exit;
        }
    }

    echo "Invalid username or password!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - DailyGlow</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background-image: url('../img/adminimg.png'); /* ✅ path fixed (since you’re inside /admin folder) */
      background-size: cover;
      background-position: center;
    }
    .login-box {
      background: #fff;
      width: 320px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .login-header {
      background: #1db954;
      color: #fff;
      text-align: center;
      padding: 18px 0;
      font-size: 22px;
      font-weight: 600;
    }
    .login-box form {
      padding: 30px 25px;
      text-align: center;
    }
    .login-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      font-size: 15px;
    }
    .login-box input:focus {
      border-color: #1db954;
      box-shadow: 0 0 5px rgba(29, 185, 84, 0.3);
    }
    .login-box button {
      width: 100%;
      padding: 12px;
      background: #1db954;
      color: #fff;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 10px;
    }
    .login-box button:hover { background: #169c46; }
    .login-box p { margin-top: 15px; font-size: 13px; color: #777; }
    #responseMsg { margin-top: 10px; font-weight: bold; text-align: center; }
  </style>
</head>
<body>

  <div class="login-box">
    <div class="login-header">Admin Login</div>
    <form id="adminLoginForm" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
      <p>Only authorized admins can access</p>
    </form>
    <div id="responseMsg"></div>
  </div>

  <script>
  $(document).ready(function() {
    $("#adminLoginForm").on("submit", function(e) {
      e.preventDefault();
      var formData = $(this).serialize() + "&action=admin_login";
      
      $.ajax({
        type: "POST",
        url: "adminlogin1.php", // ✅ current file name
        data: formData,
        success: function(response) {
          response = response.trim();
          if (response === "success") {
            $("#responseMsg").css("color", "green").text("Login successful! Redirecting...");
            setTimeout(() => {
              window.location.href = "add_products.php"; // ✅ redirects to your products page
            }, 1500);
          } else {
            $("#responseMsg").css("color", "red").text(response);
          }
        },
        error: function() {
          $("#responseMsg").css("color", "red").text("Something went wrong!");
        }
      });
    });
  });
  </script>

</body>
</html>
