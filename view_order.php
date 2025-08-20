<?php
session_start();
include 'db.php';

$orders = [];

$sql = "SELECT * FROM orders ORDER BY date DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($order = $result->fetch_assoc()) {
        $order_id = $order['order_id'];
        $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->bind_param("s", $order_id);
        $stmt->execute();
        $items_result = $stmt->get_result();

        $items = [];
        while ($item = $items_result->fetch_assoc()) {
            $items[] = $item;
        }

        $stmt->close();

        $order['items'] = $items;
        $orders[] = $order;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F5EBD6;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #3e2723;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #3e2723;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #3e2723;
            color: #F5EBD6;
        }
        tr:nth-child(even) {
            background-color: #d7b49e;
        }
        tr:nth-child(odd) {
            background-color: #e6c4aa;
        }
        .no-orders {
            text-align: center;
            font-style: italic;
            color: #777;
            margin-top: 30px;
        }
        .order-items {
            font-size: 14px;
            color: #3e2723;
        }
        ul {
            margin: 0;
            padding-left: 18px;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3e2723; 
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
          
        }

        .back-btn:hover {
            background-color: #606060; 
        }

        .no-data {
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>
    <h1>Order History</h1>

    <?php if (!empty($orders)): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date & Time</th>
                    <th>Customer Name</th>
                    <th>Telephone</th>
                    <th>Delivery Option</th>
                    <th>Address</th>
                    <th>Payment Method</th>
                    <th>Total (LKR)</th>
                    <th>Items</th>
                </tr>
            </thead>
            <tbody>

           

                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['order_id']) ?></td>
                        <td><?= htmlspecialchars($order['date']) ?></td>
                        <td><?= htmlspecialchars($order['name']) ?></td>
                        <td><?= htmlspecialchars($order['telephone']) ?></td>
                        <td><?= htmlspecialchars(ucfirst($order['delivery_option'])) ?></td>
                        <td>
                            <?php if ($order['delivery_option'] === 'delivery'): ?>
                                <?= nl2br(htmlspecialchars($order['address'])) ?>
                            <?php else: ?>
                                <em>N/A (Pickup)</em>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars(ucfirst($order['payment_method'])) ?></td>
                        <td><?= number_format($order['total'], 2) ?></td>
                        <td class="order-items">
                            <ul>
                                <?php foreach ($order['items'] as $item): ?>
                                    <li><?= htmlspecialchars($item['item_name']) ?> ×<?= $item['quantity'] ?> – LKR <?= number_format($item['price'] * $item['quantity'], 2) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-orders">No orders found yet.</p>
    <?php endif; ?>

     <a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html>
