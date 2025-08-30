<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Save data to database or send email (not implemented here)
    echo "Message sent successfully. We will get back to you soon.";
}
?>