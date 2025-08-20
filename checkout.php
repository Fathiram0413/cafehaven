<?php
session_start();
include 'db.php'; // Include the database connection

// Redirect user to login if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: user_login.php");
    exit();
}

// Redirect user to cart if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

// Fetch cart and calculate total
$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $name = trim($_POST['name']);
    $telephone = trim($_POST['telephone']);
    $payment_method = $_POST['payment_method'] ?? '';
    $delivery_option = $_POST['delivery_option'] ?? 'pickup';
    $order_notes = trim($_POST['order_notes']);
    $address = trim($_POST['address'] ?? '');

    // Validate required fields
    if (!$name) $errors[] = 'Please enter your name.';
    if (!$telephone) $errors[] = 'Please enter your telephone number.';
    if (!$payment_method) $errors[] = 'Please select a payment method.';
    if ($delivery_option === 'delivery' && !$address) $errors[] = 'Please enter your delivery address.';

    if (empty($errors)) {
        $order_id = uniqid('order_'); // Generate unique order ID
        $date = date('Y-m-d H:i:s');

        // Insert order details into 'orders' table
        $stmt = $conn->prepare("INSERT INTO orders (order_id, name, telephone, payment_method, delivery_option, order_notes, address, total, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed (orders): " . $conn->error);
        }
        $stmt->bind_param("sssssssds", $order_id, $name, $telephone, $payment_method, $delivery_option, $order_notes, $address, $total, $date);
        $stmt->execute();
        $stmt->close();

        // Insert each cart item into 'order_items' table
        foreach ($cart as $item) {
            $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, item_name, price, quantity) VALUES (?, ?, ?, ?)");
            if (!$stmt_item) {
                die("Prepare failed (order_items): " . $conn->error);
            }
            $stmt_item->bind_param("ssdi", $order_id, $item['name'], $item['price'], $item['quantity']);
            $stmt_item->execute();
            $stmt_item->close();
        }

        // Clear the cart and store order info in session
        $_SESSION['cart'] = [];
        setcookie('cart', '', time() - 3600, "/"); // Clear cart cookie

        $_SESSION['order_info'] = [
            'id' => $order_id,
            'name' => $name,
            'telephone' => $telephone,
            'payment_method' => $payment_method,
            'delivery_option' => $delivery_option,
            'order_notes' => $order_notes,
            'address' => $address,
            'total' => $total,
            'items' => $cart,
            'date' => $date,
        ];

        // Redirect to payment page
        header('Location: payment.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Checkout</title>
    <style>
        /* Styling for the page layout and elements */
        body { font-family: Arial, sans-serif; background-color: #F5EBD6; margin: 0; }
        h1 { text-align: center; color: #3e2723; padding: 20px; }
        .checkout-container {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .form-section, .summary-section {
            flex: 1 1 300px;
        }
        label { display: block; margin-top: 15px; font-weight: bold; color: #3e2723; }
        input[type="text"], input[type="tel"], select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        textarea { resize: vertical; height: 100px; }
        .submit-btn {
            background-color: #3e2723;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
            width: 100%;
        }
        .submit-btn:hover {
            background-color: #5e3c33;
        }
        .error-message {
            background-color: #f8d7da;
            color: #842029;
            padding: 15px;
            margin-top: 20px;
            border: 1px solid #f5c2c7;
            border-radius: 5px;
        }
        .summary-box {
            background-color: #f0e0d6;
            padding: 15px;
            border-radius: 8px;
            color: #3e2723;
        }
        .summary-box h3 {
            margin-top: 0;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #3e2723;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .payment-options label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            cursor: pointer;
            font-weight: normal;
        }
        .payment-options input[type="radio"] {
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .checkout-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<?php include 'nav.php'; ?>

<h1>Checkout</h1>

<div class="checkout-container">
    <div class="form-section">
        <!-- Display validation errors -->
        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Checkout form -->
        <form method="post" novalidate>
            <label for="name">Customer Name</label>
            <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

            <label for="telephone">Telephone Number</label>
            <input type="tel" id="telephone" name="telephone" required pattern="\d{10}" placeholder="e.g. 0771234567" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">

            <label for="delivery_option">Delivery Option</label>
            <select id="delivery_option" name="delivery_option" required>
                <option value="pickup" <?= (($_POST['delivery_option'] ?? '') === 'pickup') ? 'selected' : '' ?>>Pickup at Cafe</option>
                <option value="delivery" <?= (($_POST['delivery_option'] ?? '') === 'delivery') ? 'selected' : '' ?>>Delivery</option>
            </select>

            <!-- Address field only shown if "Delivery" selected -->
            <label for="address" id="address-label" style="display:none;">Delivery Address</label>
            <textarea id="address" name="address" style="display:none;" placeholder="Enter your delivery address"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>

            <label>Payment Method</label>
            <div class="payment-options">
                <label>
                    <input type="radio" name="payment_method" value="cash" required <?= (($_POST['payment_method'] ?? '') === 'cash') ? 'checked' : '' ?>>
                    <span>💵 Cash on Delivery</span>
                </label>
                <label>
                    <input type="radio" name="payment_method" value="card" <?= (($_POST['payment_method'] ?? '') === 'card') ? 'checked' : '' ?>>
                    <span>💳 Card Payment</span>
                </label>
                <label>
                    <input type="radio" name="payment_method" value="online" <?= (($_POST['payment_method'] ?? '') === 'online') ? 'checked' : '' ?>>
                    <span>🌐 Online Payment</span>
                </label>
            </div>

            <label for="order_notes">Order Notes (optional)</label>
            <textarea id="order_notes" name="order_notes" placeholder="e.g. No sugar, add ketchup..."><?= htmlspecialchars($_POST['order_notes'] ?? '') ?></textarea>

            <button type="submit" class="submit-btn">Place Order</button>
        </form>
    </div>

    <div class="summary-section">
        <div class="summary-box">
            <h3>🛒 Your Order</h3>
            <ul>
                <?php foreach ($cart as $item): ?>
                    <li><?= htmlspecialchars($item['name']) ?> x<?= $item['quantity'] ?> - LKR <?= number_format($item['price'] * $item['quantity'], 2) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total:</strong> LKR <?= number_format($total, 2) ?></p>
            <p><em>Estimated preparation: 15–20 mins</em></p>
            <a href="cart.php" class="back-link">← Back to Cart</a>
        </div>
    </div>
</div>

<!-- JavaScript to toggle address input -->
<script>
    const deliverySelect = document.getElementById('delivery_option');
    const addressField = document.getElementById('address');
    const addressLabel = document.getElementById('address-label');

    function toggleAddressField() {
        if (deliverySelect.value === 'delivery') {
            addressField.style.display = 'block';
            addressLabel.style.display = 'block';
            addressField.required = true;
        } else {
            addressField.style.display = 'none';
            addressLabel.style.display = 'none';
            addressField.required = false;
        }
    }

    // Initial state on page load
    toggleAddressField();

    // Listen to delivery option change
    deliverySelect.addEventListener('change', toggleAddressField);
</script>

<?php include 'footer.php'; ?>
</body>
</html>
