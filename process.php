<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function computeSubtotal(float $price, int $quantity): float
{
    return $price * $quantity;
}

function computeDiscount(float $subtotal): float
{
    $discountRate = 0.10;
    return $subtotal * $discountRate;
}

function computeTax(float $taxableAmount): float
{
    $taxRate = 0.12;
    return $taxableAmount * $taxRate;
}

function computeFinalAmount(float $subtotal, float $discount, float $tax): float
{
    return $subtotal - $discount + $tax;
}

function formatCurrency(float $amount): string
{
    return '₱' . number_format(round($amount, 2), 2);
}

$itemNameInput = trim($_POST['item_name'] ?? '');
$priceInput = $_POST['price'] ?? 0;
$quantityInput = $_POST['quantity'] ?? 0;

$itemName = strtoupper(htmlspecialchars($itemNameInput));
$itemNameLength = strlen($itemNameInput);
$price = (float) $priceInput;
$quantity = (int) $quantityInput;

$subtotal = computeSubtotal($price, $quantity);
$discount = computeDiscount($subtotal);
$taxableAmount = $subtotal - $discount;
$tax = computeTax($taxableAmount);
$finalAmount = computeFinalAmount($subtotal, $discount, $tax);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Summary</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 24px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e6ebf5;
        }

        td:first-child {
            font-weight: 600;
            width: 55%;
        }

        .final-row td {
            font-weight: 700;
            font-size: 18px;
            border-bottom: none;
            padding-top: 14px;
        }

        .meta {
            color: #5b6474;
            margin-bottom: 16px;
        }

        a {
            display: inline-block;
            text-decoration: none;
            color: #1f6feb;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Transaction Summary</h1>
        <div class="meta">Item name length: <?php echo $itemNameLength; ?> character(s)</div>

        <table>
            <tr>
                <td>Item Name</td>
                <td><?php echo $itemName; ?></td>
            </tr>
            <tr>
                <td>Price</td>
                <td><?php echo formatCurrency($price); ?></td>
            </tr>
            <tr>
                <td>Quantity</td>
                <td><?php echo $quantity; ?></td>
            </tr>
            <tr>
                <td>Subtotal</td>
                <td><?php echo formatCurrency($subtotal); ?></td>
            </tr>
            <tr>
                <td>Discount (10%)</td>
                <td><?php echo formatCurrency($discount); ?></td>
            </tr>
            <tr>
                <td>Tax (12%)</td>
                <td><?php echo formatCurrency($tax); ?></td>
            </tr>
            <tr class="final-row">
                <td>Final Amount to Pay</td>
                <td><?php echo formatCurrency($finalAmount); ?></td>
            </tr>
        </table>

        <a href="index.php">← Back to Transaction Form</a>
    </div>
</body>
</html>
