<?php
include("connect.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch user by email
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_email'] = $user['email'];

            echo "<script>alert('Login successful!'); window.location='index1.php';</script>";
            exit();
        } else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        echo "<script>alert('No account found with this email!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - DailyGlow</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cinzel', serif; }

    body {
        background: url('img/model2.avif') no-repeat center center/cover;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        z-index: 0;
    }

    .login-container {
        position: relative;
        z-index: 1;
        max-width: 400px;
        width: 90%;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
        color: #00B140;
        margin-bottom: 30px;
        font-family: 'Oswald', sans-serif;
        font-size: 3rem;
    }

    form { display: flex; flex-direction: column; gap: 20px; }
    input {
        padding: 12px 15px;
        border-radius: 15px;
        border: 1px solid #ccc;
        font-size: 16px;
    }

    button {
        padding: 12px;
        border: none;
        border-radius: 25px;
        background: #00B140;
        color: white;
        font-size: 18px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover { background: #00FF72; }

    a { text-decoration: none; color: #00B140; text-align: center; display: block; margin-top: 15px; }

    .error {
        color: red;
        font-size: 14px;
        margin-top: -10px;
        text-align: center;
    }
</style>
</head>
<body>

<div class="login-container">
    <h2>Login</h2>

    <form id="loginForm" action="" method="POST" onsubmit="return validateLoginForm()">
        <input type="email" name="email" id="email" placeholder="Email Address" required>
        <p id="emailError" class="error"></p>

        <input type="password" name="password" id="password" placeholder="Password" required>
        <p id="passwordError" class="error"></p>

        <button type="submit">Login</button>
    </form>

    <a href="signup1.php">Don't have an account? Register here</a>
</div>

<script>
function validateLoginForm() {
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value.trim();
    let emailError = document.getElementById('emailError');
    let passwordError = document.getElementById('passwordError');

    let valid = true;

    // Reset errors
    emailError.textContent = '';
    passwordError.textContent = '';

    // Validate email format
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        emailError.textContent = "Please enter a valid email address.";
        valid = false;
    }

    // Validate password length
    if (password.length < 6) {
        passwordError.textContent = "Password must be at least 6 characters.";
        valid = false;
    }

    return valid;
}
</script>

</body>
</html>
