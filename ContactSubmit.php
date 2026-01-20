<?php
require_once __DIR__ . '/config.php';

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

$sent = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contactReason = $_POST['contactReason'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $email = filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';

    $orderDate = $_POST['order-Date'] ?? '';
    $orderTime = $_POST['orderTime'] ?? '';
    $satisfaction = $_POST['satisfaction'] ?? '';
    $age = $_POST['age'] ?? '';
    $website = $_POST['website'] ?? '';
    $message = $_POST['message'] ?? '';

    $favColor = $_POST['favColor'] ?? '';
    $secretCode = $_POST['secretCode'] ?? '';
    $replyMethod = $_POST['replyMethod'] ?? 'email';
    $subscribe = ($_POST['subscribe'] ?? '') === 'yes' ? 'yes' : 'no';
    $fromPage = $_POST['fromPage'] ?? '';
    $pizzaPreference = $_POST['pizzaPreference'] ?? '';

    if ($email === '') {
        $error = 'Invalid email address.';
    } else {
        $to = CONTACT_TO_EMAIL;
        $subject = 'New Contact Form - UriKing Pizza';

        $emailContent = "Reason: $contactReason\n";
        $emailContent .= "Phone: $phone\n";
        $emailContent .= "Email: $email\n";
        $emailContent .= "Reply method: $replyMethod\n";
        $emailContent .= "Subscribe: $subscribe\n";
        $emailContent .= "Pizza preference: $pizzaPreference\n";
        $emailContent .= "Favorite color: $favColor\n";
        $emailContent .= "Order date: $orderDate\n";
        $emailContent .= "Order time: $orderTime\n";
        $emailContent .= "Satisfaction: $satisfaction\n";
        $emailContent .= "Age: $age\n";
        $emailContent .= "Website: $website\n";
        $emailContent .= "From page: $fromPage\n";
        $emailContent .= "Secret code (demo): $secretCode\n";
        $emailContent .= "\nMessage:\n$message\n";

        // File upload info (for demo - no attachment)
        if (isset($_FILES['fileUpload']) && $_FILES['fileUpload']['error'] === UPLOAD_ERR_OK) {
            $emailContent .= "\nUploaded file name: " . $_FILES['fileUpload']['name'] . "\n";
        }

        $headers = "From: $email\r\nReply-To: $email\r\n";

        if (mail($to, $subject, $emailContent, $headers)) {
            $sent = true;
        } else {
            $error = 'Failed to send the message. (Your host may block PHP mail().)';
        }
    }
} else {
    $error = 'Form submission failed (no POST).';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Result - UriKing Pizza</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="common.js" defer></script>
</head>
<body>
<header>
    <img src="assets/Uriking Pizza.webp" alt="Uri Pizza Logo" id="logo">
    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="menu.html">Menu</a></li>
            <li><a href="order.html">Order</a></li>
            <li><a href="tracking.html">Tracking</a></li>
            <li><a href="calculator.html">Calculator</a></li>
            <li><a href="contact.html">Contact</a></li>
        </ul>
    </nav>
</header>

<main>
    <h2>Contact form result</h2>

    <?php if ($sent): ?>
        <p><strong>Success!</strong> Your message was sent to: <code><?php echo h(CONTACT_TO_EMAIL); ?></code></p>
        <p>Thank you for contacting UriKing Pizza.</p>
    <?php else: ?>
        <p style="color:#b00020;"><strong>Error:</strong> <?php echo h($error); ?></p>
        <p>Tip: open <code>config.php</code> and set <code>CONTACT_TO_EMAIL</code> to your own email.</p>
    <?php endif; ?>

    <p><a href="contact.html">Back to Contact</a></p>
</main>

<footer>
    <div class="social-media-links">
        <a href="mailto:info@urikingpizza.com"><i class="fas fa-envelope"></i></a>
        <a href="https://wa.me/1234567890" target="_blank"><i class="fab fa-whatsapp"></i></a>
        <a href="https://www.instagram.com/urikingpizza" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://www.facebook.com/urikingpizza" target="_blank"><i class="fab fa-facebook"></i></a>
        <a href="tel:+1234567890"><i class="fas fa-phone"></i></a>
    </div>
</footer>
</body>
</html>
