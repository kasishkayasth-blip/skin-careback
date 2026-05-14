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

    /* Semi-transparent overlay */
    /* body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* background-color: rgba(0,0,0,0.5); 
        z-index: 0;
    } */

    .register-container {
        position: relative;
        z-index: 1;
        max-width: 500px;
        width: 90%;
        background: white;
        padding: 40px;
        /* transform: ; */
        border-radius: 15px;
        /* box-shadow: 0 8px 25px rgba(0,0,0,0.2); */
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

    
</style>
</head>
<body>

<div class="register-container">
    <h2>Create an Account</h2>

    <form action="#" method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone (optional)">
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>

    <a href="signin.php">Already have an account? Login here</a>
</div>

</body>
</html>
