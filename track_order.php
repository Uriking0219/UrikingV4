<?php
require_once __DIR__ . '/config.php';

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

$orderNumber = $_POST['orderNumber'] ?? '';
$orderNumber = preg_replace('/[^0-9]/', '', $orderNumber);

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

$row = null;
$error = null;

if ($orderNumber === '') {
    $error = 'Please enter an order number.';
} else {
    $stmt = $conn->prepare('SELECT * FROM Orders WHERE orderNumber = ?');
    if (!$stmt) {
        $error = 'Prepare failed: ' . $conn->error;
    } else {
        $stmt->bind_param('i', $orderNumber);
        if ($stmt->execute()) {
            $res = $stmt->get_result();
            $row = $res ? $res->fetch_assoc() : null;
        } else {
            $error = 'Execute failed: ' . $stmt->error;
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - UriKing Pizza</title>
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
    <h2>Tracking results</h2>

    <?php if ($error): ?>
        <p style="color:#b00020;"><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php elseif (!$row): ?>
        <p>No order found with number <strong><?php echo h($orderNumber); ?></strong>.</p>
    <?php else: ?>
        <p>Order <strong>#<?php echo h($row['orderNumber']); ?></strong> found.</p>
        <table border="1" cellpadding="8" cellspacing="0" style="background:#ffffff;max-width:900px;">
            <tbody>
                <tr><th>Name</th><td><?php echo h($row['firstName'] . ' ' . $row['lastName']); ?></td></tr>
                <tr><th>Phone</th><td><?php echo h($row['phoneNumber']); ?></td></tr>
                <tr><th>Address</th><td><?php echo h($row['city'] . ', ' . $row['street'] . ', Apt ' . $row['apartment']); ?></td></tr>
                <tr><th>Notes</th><td><?php echo h($row['notes']); ?></td></tr>
                <tr><th>Order details</th><td><?php echo h($row['orderDetails']); ?></td></tr>
                <tr><th>Total cost</th><td><?php echo h($row['totalCost']); ?></td></tr>
                <tr><th>Created at</th><td><?php echo h($row['createdAt']); ?></td></tr>
            </tbody>
        </table>
        <p>Status: <strong>Preparing</strong> (demo status)</p>
    <?php endif; ?>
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
