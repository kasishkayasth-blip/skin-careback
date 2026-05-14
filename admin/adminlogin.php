<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      /* background: linear-gradient(135deg, #f5f5f5, #dcdcdc); */
      background-image: url(img/adminimg.png);
    }

    .login-box {
      background: #fff;
      width: 320px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      overflow: hidden; /* ensures the top color bar stays clean */
    }

    .login-header {
      background: #1db954; /* Spotify-like green you used before */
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

    .login-box button:hover {
      background: #169c46;
    }

    .login-box p {
      margin-top: 15px;
      font-size: 13px;
      color: #777;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <div class="login-header">Admin Login</div>
    <form action="#">
      <input type="text" placeholder="Username" required>
      <input type="password" placeholder="Password" required>
      <button type="submit">Login</button>
      <p>Only authorized admins can access</p>
    </form>
  </div>

</body>
</html>
