<?php
require_once __DIR__ . '/config.php';

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Connect to DB
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

$orderNumber = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read inputs
    $firstName = $_POST['firstName'] ?? '';
    $lastName = $_POST['lastName'] ?? '';
    $phoneNumber = $_POST['phoneNumber'] ?? '';
    $city = $_POST['city'] ?? '';
    $street = $_POST['street'] ?? '';
    $postCode = $_POST['postCode'] ?? '';
    $floor = $_POST['floor'] ?? '';
    $apartment = $_POST['apartment'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $orderDetails = $_POST['orderDetails'] ?? '';
    $totalCost = $_POST['totalCost'] ?? '0';

    // Insert using prepared statement
    $stmt = $conn->prepare(
        'INSERT INTO Orders (firstName, lastName, phoneNumber, city, street, postCode, floor, apartment, notes, orderDetails, totalCost)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    if (!$stmt) {
        $error = 'Prepare failed: ' . $conn->error;
    } else {
        $stmt->bind_param(
            'ssssssssssd',
            $firstName,
            $lastName,
            $phoneNumber,
            $city,
            $street,
            $postCode,
            $floor,
            $apartment,
            $notes,
            $orderDetails,
            $totalCost
        );

        if ($stmt->execute()) {
            $orderNumber = $stmt->insert_id;
        } else {
            $error = 'Execute failed: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch latest orders to display (table requirement + "show updated table" requirement)
$rows = [];
$res = $conn->query('SELECT orderNumber, firstName, lastName, city, street, totalCost, createdAt FROM Orders ORDER BY orderNumber DESC LIMIT 20');
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $rows[] = $r;
    }
    $res->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Submitted - UriKing Pizza</title>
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
    <section>
        <h2>Order status</h2>

        <?php if ($error): ?>
            <p style="color:#b00020;"><strong>Error:</strong> <?php echo h($error); ?></p>
            <p>Tip: update <code>config.php</code> with the correct DB password and make sure the table exists (run <code>schema.sql</code>).</p>
        <?php elseif ($orderNumber): ?>
            <script>
                alert('Awesome! We got your order. Your order number is: <?php echo (int)$orderNumber; ?>. Save it for tracking.');
            </script>
            <h3>Congratulations on your order!</h3>
            <p>Your order number is: <strong><?php echo (int)$orderNumber; ?></strong></p>
            <img src="assets/Congradulation.webp" alt="Congrats" id="cheff">
        <?php else: ?>
            <p>No order submitted.</p>
        <?php endif; ?>
    </section>

    <section>
        <h2>Latest orders (from MySQL)</h2>
        <p>This table is shown right after submitting the order form, so you can see the updated data.</p>
        <table border="1" cellpadding="8" cellspacing="0" style="background:#ffffff;max-width:900px;">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Name</th>
                    <th>City</th>
                    <th>Street</th>
                    <th>Total ($)</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($rows) === 0): ?>
                <tr><td colspan="6">No orders yet (or DB connection not configured).</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?php echo h($r['orderNumber']); ?></td>
                        <td><?php echo h($r['firstName'] . ' ' . $r['lastName']); ?></td>
                        <td><?php echo h($r['city']); ?></td>
                        <td><?php echo h($r['street']); ?></td>
                        <td><?php echo h($r['totalCost']); ?></td>
                        <td><?php echo h($r['createdAt']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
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
