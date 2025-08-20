<?php
// Start the session to retain user data
session_start();

// Ensure order details exist, otherwise redirect to checkout
if (!isset($_SESSION['order_info'])) {
    header('Location: checkout.php');
    exit();
}

$order = $_SESSION['order_info']; // Retrieve order details

// Array to store validation errors
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $order['payment_method'];

    if ($payment_method === 'card') {
        // Retrieve card details
        $cardType = $_POST["cardType"] ?? '';
        $card_number =($_POST['card_number'] ?? '');
        $expMonth = $_POST["expMonth"] ?? '';
        $expYear = $_POST["expYear"] ?? '';
        $cvn = $_POST['cvn'] ?? '';

        // If no errors, store details and proceed
        if (empty($errors)) {
            $_SESSION['payment_details'] = [
                'cardType' => $cardType,
                'card_number' => $card_number,
                'expMonth' => $expMonth,
                'cvn' => $cvn,
            ];
            header('Location: thankyou.php'); // Redirect to thank you page
            exit();
        }
    } elseif ($payment_method === 'online') {
        // Validate online payment email
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        if (empty($errors)) {
            $_SESSION['payment_details'] = ['email' => $email];
            header('Location: thankyou.php'); // Redirect to thank you page
            exit();
        }
    } else {
        // If payment method is cash on delivery, proceed without input
        header('Location: thankyou.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Your Payment</title>
    <style>
        body { 
            font-family: Arial, sans-serif;
            background-color: #F5EBD6;
            margin: 0;
        }
       
        h2 {
            color: #3e2723;
            font-size: 20px;
            margin-bottom: 20px;
        }
        .payment_container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #5a3e36;
        }

        form input[type="text"],form input[type="email"],form select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .card-types {
            display: flex;
            gap: 15px;
            margin-top: 8px;
        }

        .card-types label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .card-types img {
            width: 40px;
            height: auto;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button[type="submit"] {
            background-color: #6d4c41;
            color: white;
        }

        button[type="reset"] {
            background-color: #6d4c41;
            color: white;
            margin-right: 10px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="payment_container">
        <h2>Payment Details <span class="lock">🔒</span></h2>

        <!-- Display errors, if any -->
        <?php if (!empty($errors)): ?>
            <div class="error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <?php if ($order['payment_method'] === 'card'): ?>
                <!-- Card payment section -->
                <label>Card Type *</label>
                <div class="card-types">
                    <label>
                        <input type="radio" name="cardType" value="Visa" required>
                        <img src="cafe images/visa.jpeg" alt="Visa"> Visa
                    </label>

                    <label>
                        <input type="radio" name="cardType" value="Mastercard" required>
                        <img src="cafe images/master.jpeg" alt="Mastercard"> Mastercard                       
                    </label>
                </div>

                <label>Card Number *</label>
                <input type="text" name="card_number" required maxlength="16" placeholder="Enter card number">

                <label>Expiration Month *</label>
                <select name="expMonth" required>
                    <option value="">Month</option>
                    <?php for ($m = 1; $m <= 12; $m++) { printf('<option value="%02d">%02d</option>', $m, $m); } ?>
                </select>

                <label>Expiration Year *</label>
                <select name="expYear" required>
                    <option value="">Year</option>
                    <?php $year = date("Y"); for ($i = 0; $i < 10; $i++) { echo "<option value='" . ($year + $i) . "'>" . ($year + $i) . "</option>"; } ?>
                </select>

                <label>CVN *</label>
                <input type="text" name="cvn" required maxlength="4" placeholder="CVN">

            <?php elseif ($order['payment_method'] === 'online'): ?>
                <!-- Online payment section -->
                <label for="email">Email for Online Payment *</label>
                <input type="email" id="email" name="email" placeholder="your@example.com" required>
            <?php else: ?>
                <p>No additional information required for Cash on Delivery.</p>
            <?php endif; ?>

            <button type="reset">Cancel</button>
            <button type="submit">Pay</button>
        </form>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>