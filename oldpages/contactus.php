

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>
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
        line-height: 1.6;
    }

    .contact-container {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 50px;
        padding: 50px 10%;
        min-height: 80vh;
    }

    /* Left: Form */
    .contact-form {
        flex: 2;
    }

    .contact-form h2 {
        font-size: 36px;
        color: #00B140;
        margin-bottom: 20px;
    }

    .contact-form form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .contact-form input,
    .contact-form textarea {
        padding: 15px;
        border: 2px solid #00B140;
        border-radius: 10px;
        font-size: 16px;
        width: 100%;
        resize: none;
    }

    .contact-form button {
        padding: 15px;
        border: none;
        background-color: #00B140;
        color: #fff;
        font-size: 18px;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    .contact-form button:hover {
        background-color: #00FF72;
        color: #000;
    }

    /* Right: Contact info */
    .contact-info {
        margin-top: 100px;
        flex: 1;
        background-color: #f3f8f3;
        padding: 40px;
        border-radius: 15px;
        border: 2px solid #00B140;
        display: flex;
        flex-direction: column;
        
        gap: 20px;
    }

    .contact-info h3 {
        font-size: 28px;
        color: #00B140;
    }

    .contact-info p {
        font-size: 16px;
        color: #555;
    }

    
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<section class="contact-container">
    <!-- Left: Contact Form -->
    <div class="contact-form">
        <h2>Contact Us</h2>
        <form action="" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>

    <!-- Right: Contact Info -->
    <div class="contact-info">
        <h3>Get in Touch</h3>
        <p><strong>Address:</strong> 123 Glow Street, Radiant City, Country</p>
        <p><strong>Phone:</strong> +91 9876543210</p>
        <p><strong>Email:</strong> support@dailyglow.com</p>
        <p><strong>Working Hours:</strong> Mon - Sat: 9:00 AM - 6:00 PM</p>
    </div>
</section>

</body>
</html>

<?php include("includes/footer.html"); ?>
