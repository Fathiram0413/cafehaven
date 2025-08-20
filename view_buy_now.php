<?php
include 'db.php';

// Fetch orders from the database
$result = $conn->query("SELECT * FROM buy_now_orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Buy Now Orders</title>
    <style>        body {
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
        .back-btn a{
            text-decoration: none;
            color: white;
        }

        .back-btn:hover {
            background-color: #606060; 
        }



    </style>
</head>
<body>
    <h1>View Buy Now Orders</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Price (RM)</th>
            <th>Customer Name</th>
            <th>Telephone</th>
            <th>Date</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['item_name']) . "</td>
                    <td>" . number_format($row['item_price'], 2) . "</td>
                    <td>" . htmlspecialchars($row['customer_name']) . "</td>
                    <td>" . htmlspecialchars($row['telephone']) . "</td>
                    <td>{$row['created_at']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No orders found.</td></tr>";
        }

        $conn->close();
        ?>
    </table>

    <div class="back-btn">
        <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
