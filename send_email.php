<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Your Gmail credentials (replace with your actual Gmail and app password)
    $to = "johnpaulcanoy17@gmail.com"; // Replace with your Gmail address
    $subject = "New Contact Form Message from $name";

    // Email content
    $email_content = "
    <html>
    <head>
        <title>New Contact Form Message</title>
    </head>
    <body>
        <h2>New Message from Contact Form</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Message:</strong></p>
        <p>$message</p>
    </body>
    </html>
    ";

    // Headers for HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: $email" . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";

    // Send email using PHP mail function (you may need to configure SMTP settings)
    if (mail($to, $subject, $email_content, $headers)) {
        // Redirect back to the form with success message
        header("Location: index.html?status=success");
        exit();
    } else {
        // Redirect back to the form with error message
        header("Location: index.html?status=error");
        exit();
    }
} else {
    // If not a POST request, redirect to home
    header("Location: index.html");
    exit();
}
?>
