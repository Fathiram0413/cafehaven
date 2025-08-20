<?php
session_start();
include 'db.php'; // Your DB connection file
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order History</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #F5EBD6; margin: 0; padding: 20px; }
        h1 { color: #3e2723; text-align: center; }
        table {
            width: 100%; border-collapse: collapse; margin-top: 20px;
            background: #fff; border-radius: 10px; overflow: hidden;
        }
        th, td {
            padding: 12px; border-bottom: 1px solid #3e2723; text-align: left;
        }
        th {
            background-color: #3e2723; color: #F5EBD6;
        }
        tr:nth-child(even) { background-color: #d7b49e; }
        tr:nth-child(odd) { background-color: #e6c4aa; }
        .order-items { font-size: 14px; color: #3e2723; }
    </style>
</head>
<body>
<h1>Order History</h1>
<?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Customer Name</th>
                <th>Telephone</th>
                <th>Delivery Option</th>
                <th>Payment Method</th>
                <th>Total (LKR)</th>
                <th>Items</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['order_id']) ?></td>
                <td><?= htmlspecialchars($row['date']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['telephone']) ?></td>
                <td><?= htmlspecialchars($row['delivery_option']) ?></td>
                <td><?= htmlspecialchars($row['payment_method']) ?></td>
                <td><?= number_format($row['total'], 2) ?></td>
                <td class="order-items">
                    <ul>
                    <?php
                        $orderId = $row['order_id'];
                        $items = $mysqli->query("SELECT * FROM order_items WHERE order_id='$orderId'");
                        while ($item = $items->fetch_assoc()):
                    ?>
                        <li><?= htmlspecialchars($item['item_name']) ?> x<?= $item['quantity'] ?> - LKR <?= number_format($item['price'] * $item['quantity'], 2) ?></li>
                    <?php endwhile; ?>
                    </ul>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No orders found.</p>
<?php endif; ?>
</body>
</html>
