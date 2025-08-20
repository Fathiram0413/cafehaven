<?php
session_start();
include 'db.php';

// Sanitize POST inputs
$item_id = $_POST['item_id'] ?? '';
$item_name = $_POST['item_name'] ?? '';
$item_price = $_POST['item_price'] ?? '';
$customer_name = $_POST['customer_name'] ?? '';
$telephone = $_POST['telephone'] ?? '';

// Basic validation
if (empty($item_name) || empty($item_price) || empty($customer_name) || empty($telephone)) {
    die("Error: All fields are required.");
}

// Insert order
$stmt = $conn->prepare("INSERT INTO buy_now_orders (item_id, item_name, item_price, customer_name, telephone) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isdss", $item_id, $item_name, $item_price, $customer_name, $telephone);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>
    <style>
        body {
             background-color: #F5E8C7; 
            font-family: 'Courier New', Courier, monospace;
            padding: 40px;
            text-align: center;
        }

        .receipt {
            background-color: #fff;
            width: 320px;
            margin: auto;
            padding: 20px;
            border: 1px dashed #000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .receipt h2 {
            margin: 0;
            font-size: 20px;
        }

        .receipt p {
            margin: 5px 0;
            font-size: 14px;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .footer {
            font-size: 12px;
            margin-top: 15px;
        }
        .back-link {
            display: inline-block;
            margin-top: 30px;
            text-decoration: none;
            font-size: 15px;
            color: #ffffff;
            background-color:  #3e2723;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: background-color 0.3s, transform 0.2s;
        }

        .back-link:hover {
            background-color:rgb(97, 65, 59);
            transform: scale(1.05);
        }

       

    </style>
</head>
<body>
    <div class="receipt">
        <?php
        if ($stmt->execute()) {
            echo "<h2>🧾 Cafe Haven's Order Receipt</h2>";
            echo "<div class='line'></div>";
            echo "<p><strong>Name:</strong> " . htmlspecialchars($customer_name) . "</p>";
            echo "<p><strong>Phone:</strong> " . htmlspecialchars($telephone) . "</p>";
            echo "<div class='line'></div>";
            echo "<p><strong>Item:</strong> " . htmlspecialchars($item_name) . "</p>";
            echo "<p><strong>Price:</strong> RM " . number_format($item_price, 2) . "</p>";
            echo "<div class='line'></div>";
            echo "<p><strong>Payment Method:</strong> Cash</p>";
            echo "<p class='footer'>Thank you for your order!</p>";
            echo "<div class='line'></div>";
            echo "<p class='footer'>Cafe Haven - " . date("Y-m-d H:i:s") . "</p>";
        } else {
            echo "<h2>Error</h2><p>" . htmlspecialchars($stmt->error) . "</p>";
        }

        $stmt->close();
        $conn->close();
        ?>
    </div>

    <!-- Button placed outside the receipt box -->
     <a class="back-link" href="menu.php">⬅️ Back to Menu</a>


</body>
</html>
