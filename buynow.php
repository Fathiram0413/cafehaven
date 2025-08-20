<?php
// Retrieve values from GET parameters, using defaults if not provided
$item_id = $_GET['item_id'] ?? ''; 
$item_name = $_GET['item_name'] ?? 'Unknown Item'; 
$item_price = $_GET['item_price'] ?? '0.00'; 
$item_image = $_GET['item_image'] ?? 'cafe images/default.jpg'; 

// Validate the existence of the image file; use a default if missing
if (!file_exists($item_image)) { 
    $item_image = 'cafe images/default.jpg'; // Ensure the default image exists
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buy Now</title>
    <style>
        /* Basic styles for the page layout */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8eee4;
            margin: 0;
            padding: 0;
        }

        /* Centered container for displaying item details */
        .container {
            max-width: 500px;
            margin: 50px auto;
            background-color: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        /* Styles for headings */
        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        /* Styling for item image */
        img {
            max-width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        /* Notice about accepted payment methods */
        .note {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-bottom: 15px;
        }

        /* Label styling for form elements */
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        /* Input field styling */
        input[type="text"], input[type="tel"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #aaa;
            border-radius: 6px;
            font-size: 16px;
        }

        /* Button styles */
        .btn {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            font-size: 16px;
            background-color: #3e2723;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        /* Hover effect for button */
        .btn:hover {
            background-color: rgb(109, 71, 64);
        }

        /* Display price information */
        .price {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* Align text elements */
        .info {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Display item details -->
    <h2>Buy Now: <?= htmlspecialchars($item_name) ?></h2>

    <div class="info">
        <!-- Item image, ensuring safe HTML encoding -->
        <img src="<?= htmlspecialchars($item_image) ?>" alt="<?= htmlspecialchars($item_name) ?>">
        <p class="price">Price: LKR <?= htmlspecialchars($item_price) ?></p>
        <p class="note">Note: Only cash payment is accepted. No card payments available.</p>
    </div>

    <!-- Form to process the order -->
    <form action="process_buy_now.php" method="post">
        <!-- Hidden fields to pass item data securely -->
        <input type="hidden" name="item_id" value="<?= htmlspecialchars($item_id) ?>">
        <input type="hidden" name="item_name" value="<?= htmlspecialchars($item_name) ?>">
        <input type="hidden" name="item_price" value="<?= htmlspecialchars($item_price) ?>">

        <!-- User input for customer name -->
        <label for="customer_name">Customer Name</label>
        <input type="text" id="customer_name" name="customer_name" required>

        <!-- User input for telephone number  -->
        <label for="telephone">Telephone Number</label>
        <input type="tel" id="telephone" name="telephone" required pattern="[0-9]{10}">

        <!-- Submit button -->
        <button type="submit" class="btn">Confirm Order (Cash)</button>
    </form>
</div>

</body>
</html>