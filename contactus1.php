<?php
include("includes/user_auth.php");
// --- contactus.php (DailyGlow) ---
include("connect.php"); // ✅ Use the same connection file used by admin

include("includes/email_helper.php");

// handle AJAX contact submission
if (isset($_POST['action']) && $_POST['action'] === 'contact') {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, subject, message, created_at)
            VALUES ('$name', '$email', '$subject', '$message', NOW())";

    if (mysqli_query($conn, $sql)) {
        // Send email notification
        $email_subject = "New Contact Message: " . $subject;
        $email_body = "<h3>New Message from DailyGlow Contact Form</h3>
                      <p><strong>Name:</strong> $name</p>
                      <p><strong>Email:</strong> $email</p>
                      <p><strong>Subject:</strong> $subject</p>
                      <p><strong>Message:</strong><br>$message</p>";
        
        sendEmail('kasishkayasth@gmail.com', $email_subject, $email_body);
        
        echo "success";
    } else {
        echo "Database error: " . mysqli_error($conn);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - DailyGlow</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

    #responseMsg {
        margin-top: 15px;
        text-align: center;
        font-weight: bold;
    }

    a {
        text-decoration: none; /* ✅ Inline CSS to remove text underline */
    }
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<section class="contact-container">
    <!-- Left: Contact Form -->
    <div class="contact-form">
        <h2>Contact Us</h2>
        <form id="contactForm" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
        <div id="responseMsg"></div>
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

<?php include("includes/footer.html"); ?>

<script>
$(document).ready(function() {
    $("#contactForm").on("submit", function(e) {
        e.preventDefault();
        var formData = $(this).serialize() + "&action=contact";
        $.ajax({
            type: "POST",
            url: "contactus1.php",
            data: formData,
            success: function(response) {
                response = response.trim();
                if (response === "success") {
                    $("#responseMsg")
                        .css("color", "green")
                        .text("✅ Message sent successfully!");
                    $("#contactForm")[0].reset();
                } else {
                    $("#responseMsg")
                        .css("color", "red")
                        .text("❌ " + response);
                }
            },
            error: function() {
                $("#responseMsg")
                    .css("color", "red")
                    .text("⚠️ Something went wrong. Please try again!");
            }
        });
    });
});
</script>

</body>
</html>
