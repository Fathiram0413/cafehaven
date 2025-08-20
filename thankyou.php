<?php
session_start();

if (!isset($_SESSION['order_info'])) {
    header('Location: checkout.php');
    exit();
}

$order = $_SESSION['order_info'];
$dateTimePrinted = date("Y-m-d H:i:s");
// Optionally clear session after displaying receipt
// unset($_SESSION['order_info']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Order Receipt</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background-color: #F5EBD6;
            margin: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .receipt-container {
            width: 320px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            border: 2px dashed #3e2723;
            text-align: left;
            color: #3e2723;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        .receipt-header {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }

        .separator {
            text-align: center;
            font-size: 14px;
            margin: 10px 0;
        }

        .receipt-details {
            font-size: 14px;
        }

        .receipt-items {
            font-size: 14px;
            margin-top: 10px;
        }

        .receipt-items table {
            width: 100%;
            border-collapse: collapse;
        }

        .receipt-items th, .receipt-items td {
            padding: 4px 0;
        }

        .receipt-items th {
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        .receipt-total {
            font-weight: bold;
            font-size: 16px;
            text-align: center;
            margin-top: 10px;
        }

        .thank-you-note {
            text-align: center;
            margin-top: 10px;
            font-style: italic;
            font-size: 14px;
        }

        .printed-time {
            text-align: center;
            font-size: 12px;
            color: #555;
            margin-top: 5px;
        }

        .btn-container {
            text-align: center;
            margin-top: 20px;
        }

        .btn-home {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            background-color: #3e2723;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s ease-in-out;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
        }

        .btn-home:hover {
            background-color: #5e3c33;
            box-shadow: 2px 2px 14px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        <p class="receipt-header">Café Haven Receipt</p>
        <p class="separator">------------------------------</p>

        <div class="receipt-details">
            <p><strong>Name:</strong> <?= htmlspecialchars($order['name']) ?></p>
            <p><strong>Telephone:</strong> <?= htmlspecialchars($order['telephone']) ?></p>
            <p><strong>Delivery Option:</strong> <?= htmlspecialchars(ucfirst($order['delivery_option'])) ?></p>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars(ucfirst($order['payment_method'])) ?></p>
            <p><strong>Order Notes:</strong> <?= htmlspecialchars($order['order_notes']) ?: 'None' ?></p>
        </div>

        <p class="separator">------------------------------</p>

        <!-- Order items section -->
        <div class="receipt-items">
            <strong>Order Items:</strong>
            <table>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                </tr>
                <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= (int)$item['quantity'] ?></td>
                    <td>LKR <?= number_format($item['price'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <p class="separator">------------------------------</p>
        <p class="receipt-total">Total: LKR <?= number_format($order['total'], 2) ?></p>

        <p class="thank-you-note">Thank you, come again!</p>
        <p class="printed-time">Printed on: <?= $dateTimePrinted ?></p>
    </div>

    <div class="btn-container">
        <a href="index.php" class="btn-home">Back to Home</a>
    </div>

</body>
</html>
