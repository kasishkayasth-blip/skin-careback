<?php
include("connect.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        // Check if user already exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Email already registered! Please login.');</script>";
        } else {
            include("includes/email_helper.php");
            // Hash the password before storing
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (fullname, email, phone, password) VALUES ('$fullname', '$email', '$phone', '$hashedPassword')";
            if (mysqli_query($conn, $query)) {
                // Send welcome email
                $welcome_subject = "Welcome to DailyGlow - Skin Care for You";
                $welcome_body = "<h1>Welcome, $fullname!</h1>
                                <p>Thank you for registering at DailyGlow. Your account has been successfully created.</p>
                                <p>You can now log in and explore our exclusive collection of skin care products.</p>
                                <br>
                                <p>Stay Glowing!</p>
                                <p>The DailyGlow Team</p>";
                
                sendEmail($email, $welcome_subject, $welcome_body);

                echo "<script>alert('Registration successful! A welcome email has been sent.'); window.location='signin1.php';</script>";
            } else {
                echo "<script>alert('Error registering user. Please try again.');</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - DailyGlow</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cinzel', serif; }

    body {
        background: url('img/model1.avif') no-repeat center center/cover;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .register-container {
        position: relative;
        max-width: 500px;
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
    }

    form { display: flex; flex-direction: column; gap: 20px; }
    input {
        padding: 12px 15px;
        border-radius: 10px;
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
<div class="register-container">
    <h2>Create an Account</h2>

    <form id="registerForm" action="signup1.php" method="POST" onsubmit="return validateRegisterForm()">
        <input type="text" name="fullname" id="fullname" placeholder="Full Name" required>
        <p id="nameError" class="error"></p>

        <input type="email" name="email" id="email" placeholder="Email Address" required>
        <p id="emailError" class="error"></p>

        <input type="text" name="phone" id="phone" placeholder="Phone (optional)">
        <p id="phoneError" class="error"></p>

        <input type="password" name="password" id="password" placeholder="Password" required>
        <p id="passwordError" class="error"></p>

        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
        <p id="confirmError" class="error"></p>

        <button type="submit">Register</button>
    </form>

    <a href="signin1.php">Already have an account? Login here</a>
</div>

<script>
function validateRegisterForm() {
    let fullname = document.getElementById('fullname').value.trim();
    let email = document.getElementById('email').value.trim();
    let phone = document.getElementById('phone').value.trim();
    let password = document.getElementById('password').value;
    let confirm_password = document.getElementById('confirm_password').value;

    let nameError = document.getElementById('nameError');
    let emailError = document.getElementById('emailError');
    let phoneError = document.getElementById('phoneError');
    let passwordError = document.getElementById('passwordError');
    let confirmError = document.getElementById('confirmError');

    let valid = true;

    // Reset errors
    nameError.textContent = emailError.textContent = phoneError.textContent = passwordError.textContent = confirmError.textContent = "";

    // Full name validation
    if (fullname.length < 3) {
        nameError.textContent = "Full name must be at least 3 characters.";
        valid = false;
    }

    // Email validation
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        emailError.textContent = "Enter a valid email address.";
        valid = false;
    }

    // Phone validation (optional)
    if (phone && !/^[0-9]{10}$/.test(phone)) {
        phoneError.textContent = "Phone must be 10 digits.";
        valid = false;
    }

    // Password validation
    if (password.length < 6) {
        passwordError.textContent = "Password must be at least 6 characters.";
        valid = false;
    }

    // Confirm password validation
    if (password !== confirm_password) {
        confirmError.textContent = "Passwords do not match.";
        valid = false;
    }

    return valid;
}
</script>

</body>
</html>
