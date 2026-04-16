<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $eventDate = htmlspecialchars(trim($_POST['eventDate'] ?? ''));
    $flavor  = htmlspecialchars(trim($_POST['flavor'] ?? ''));
    $size    = htmlspecialchars(trim($_POST['size'] ?? ''));
    $theme   = htmlspecialchars(trim($_POST['theme'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Basic validation
    if (empty($name) || empty($email) || empty($eventDate) || empty($flavor) || empty($size)) {
        die("<div style='font-family: Inter, sans-serif; text-align: center; padding: 50px; color: #c25d3a;'>❌ Please fill all required fields. <a href='inquiry.html'>Go back</a></div>");
    }

    // Email details
    $to = "hello@tegascake.com"; // Replace with actual business email
    $subject = "New Custom Cake Inquiry from $name";
    $body = "You have received a new cake inquiry:\n\n"
          . "Name: $name\n"
          . "Email: $email\n"
          . "Phone: $phone\n"
          . "Event Date: $eventDate\n"
          . "Flavor: $flavor\n"
          . "Size: $size\n"
          . "Theme: $theme\n"
          . "Special Requests: $message\n";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Send email
    $mailSent = mail($to, $subject, $body, $headers);

    // Return styled confirmation page
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inquiry Sent | Tega\'s Cake</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <style>
            body { font-family: "Inter", sans-serif; background: #fffef7; text-align: center; padding: 80px 20px; color: #2d2a24; }
            .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 48px; padding: 40px; box-shadow: 0 20px 35px -10px rgba(0,0,0,0.05); border: 1px solid #f3e2d4; }
            h1 { font-family: "Playfair Display", serif; color: #b45f3b; margin-bottom: 16px; }
            .btn { display: inline-block; margin-top: 24px; background: #b45f3b; color: white; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-weight: 600; }
            .btn:hover { background: #934e2f; }
            .icon { font-size: 4rem; color: #2c7a4a; margin-bottom: 20px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <h1>Thank you, ' . $name . '!</h1>
            <p>Your custom cake inquiry has been sent successfully. Tega will reply within 24 hours.</p>
            <a href="index.html" class="btn">Back to Home</a>
        </div>
    </body>
    </html>';
} else {
    // If someone accesses this file directly without POST, redirect to inquiry page
    header("Location: inquiry.html");
    exit;
}
?>