<?php
function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// --- Requirements used in this file (PHP without DB) ---
// - Function: calcTotal, applyDiscount
// - Array: $sizes
// - Loop: foreach to search best option
// - String function: strtoupper + trim
// - Computation: pizzas/drinks/discount total cost

function applyDiscount(float $total, string $coupon): float {
    $coupon = strtoupper(trim($coupon)); // string function
    if ($coupon === 'PIZZA10') {
        return $total * 0.90; // 10% off
    }
    if ($coupon === 'FAMILY5') {
        return max(0, $total - 5); // $5 off
    }
    return $total;
}

function calcTotal(int $people, string $appetite, bool $includeDrinks): array {
    // Array of sizes
    $sizes = [
        'small' => ['price' => 10.0, 'slices' => 6],
        'medium' => ['price' => 12.0, 'slices' => 8],
        'large' => ['price' => 14.0, 'slices' => 10],
    ];

    // Slices per person based on appetite
    $slicesPerPerson = 2;
    if ($appetite === 'light') $slicesPerPerson = 1;
    if ($appetite === 'hungry') $slicesPerPerson = 3;

    $neededSlices = $people * $slicesPerPerson;

    // Find cheapest combination by trying each size (simple loop approach)
    $best = null;
    foreach ($sizes as $sizeName => $info) { // loop
        $count = (int)ceil($neededSlices / $info['slices']);
        $cost = $count * $info['price'];
        if ($best === null || $cost < $best['cost']) {
            $best = ['size' => $sizeName, 'count' => $count, 'cost' => $cost, 'slices' => $count * $info['slices']];
        }
    }

    $drinksCost = $includeDrinks ? ($people * 2.0) : 0.0;
    $grandTotal = $best['cost'] + $drinksCost;

    return [
        'neededSlices' => $neededSlices,
        'best' => $best,
        'drinksCost' => $drinksCost,
        'grandTotal' => $grandTotal,
    ];
}

$people = isset($_POST['people']) ? (int)$_POST['people'] : 0;
$appetite = $_POST['appetite'] ?? 'normal';
$includeDrinks = ($_POST['includeDrinks'] ?? '') === 'yes';
$coupon = $_POST['coupon'] ?? '';

if ($people < 1) {
    $people = 1;
}

$result = calcTotal($people, $appetite, $includeDrinks);
$afterDiscount = applyDiscount($result['grandTotal'], $coupon);
$discountValue = $result['grandTotal'] - $afterDiscount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Results - UriKing Pizza</title>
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
    <h2>Pizza Party Calculator - Results</h2>

    <p><strong>People:</strong> <?php echo h($people); ?></p>
    <p><strong>Appetite:</strong> <?php echo h($appetite); ?></p>
    <p><strong>Needed slices:</strong> <?php echo h($result['neededSlices']); ?></p>

    <h3>Recommendation</h3>
    <ul>
        <li><?php echo h($result['best']['count']); ?> x <?php echo h($result['best']['size']); ?> pizza(s)</li>
        <li>Total slices provided: <?php echo h($result['best']['slices']); ?></li>
        <li>Pizza cost: $<?php echo h(number_format($result['best']['cost'], 2)); ?></li>
        <li>Drinks cost: $<?php echo h(number_format($result['drinksCost'], 2)); ?></li>
    </ul>

    <h3>Totals</h3>
    <table border="1" cellpadding="8" cellspacing="0" style="background:#ffffff;max-width:600px;">
        <tbody>
            <tr><th>Subtotal</th><td>$<?php echo h(number_format($result['grandTotal'], 2)); ?></td></tr>
            <tr><th>Discount</th><td>$<?php echo h(number_format($discountValue, 2)); ?></td></tr>
            <tr><th><strong>Final total</strong></th><td><strong>$<?php echo h(number_format($afterDiscount, 2)); ?></strong></td></tr>
        </tbody>
    </table>

    <p><a href="calculator.html">Back to calculator</a></p>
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
