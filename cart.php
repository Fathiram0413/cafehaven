<?php
session_start(); // Start the session to track cart data

// Load cart data from cookies if session cart is empty
if (!isset($_SESSION['cart']) && isset($_COOKIE['cart'])) {
    $_SESSION['cart'] = json_decode($_COOKIE['cart'], true) ?: [];
}

// Remove item from cart when "Remove" button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $product_id = $_POST['product_id'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            unset($_SESSION['cart'][$key]); // Remove item from cart
            break;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
    setcookie('cart', json_encode($_SESSION['cart']), time() + (86400 * 30), "/"); // Update cookie data
}

// Add items to the cart when "Add to Cart" button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = floatval($_POST['product_price']);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if the item already exists in the cart, if so, increase quantity
    $item_exists = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            $_SESSION['cart'][$key]['quantity'] += 1;
            $item_exists = true;
            break;
        }
    }

    // If the item is new, add it to the cart
    if (!$item_exists) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'quantity' => 1
        ];
    }
    setcookie('cart', json_encode($_SESSION['cart']), time() + (86400 * 30), "/"); // Save cart data in cookies
}

// Retrieve the cart from session
$cart = $_SESSION['cart'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <style>
        /* General styling for the page */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #F5EBD6; 
        }

        /* Page Title */
        h1 {
            text-align: center;
            font-weight: bold;
            color: #3e2723; 
            padding: 10px;
            margin: 10px auto;
        }

        /* Container for the cart */
        .cart-container {
            max-width: 900px;
            margin: 40px auto;
            border-radius: 10px;
            padding: 25px;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        /* Table Headers */
        th {
            background-color: #3e2723; 
            color: #F5EBD6; 
            padding: 15px;
            font-size: 18px;
        }

        /* Alternating Row Colors */
        tr:nth-child(even) {
            background-color: #d7b49e;
        }

        tr:nth-child(odd) {
            background-color: #e6c4aa;
        }

        /* Table Data */
        td {
            padding: 12px;
            font-size: 16px;
            border-bottom: 1px solid #3e2723;
        }

        /* Styled Item Name */
        td:first-child {
            font-weight: bold;
            color: #3e2723;
            font-size: 18px;
        }

        /* Remove Button */
        .remove-btn {
            background-color: #ff5757;
            color: white;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
        }

        .remove-btn:hover {
            background-color: #cc0000;
        }

        /* Cart Summary */
        .cart-summary {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #3e2723;
            margin-top: 20px;
        }

        
       .cart-buttons {
        display: flex;
        justify-content: center;
        gap: 100px;
        margin-top: 20px;
        }

        /* Add More Button */
        .add-more-btn {
        background-color: #3e2723;
        color: white;
        font-size: 18px;
        text-align: center;
        padding: 12px 20px;
        border-radius: 5px;
        text-decoration: none;
        transition: 0.3s;
        }

      .add-more-btn:hover {
       background-color: #6d4c41;
       }

         /*  Checkout Button */
        .checkout-btn {
        background-color: #3e2723;
        color: white;
        font-size: 18px;
        text-align: center;
        padding: 12px 20px;
        border-radius: 5px;
        text-decoration: none;
        transition: 0.3s;
        }

       .checkout-btn:hover {
        background-color: #5e3c33;
        }


        /* Empty Cart Message */
        .empty-cart {
            text-align: center;
            color: #777;
            font-style: italic;
            padding: 20px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .cart-container {
                width: 90%;
            }

            th, td {
                font-size: 14px;
                padding: 10px;
            }

            .remove-btn {
                padding: 6px 12px;
            }
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; //Include the navigation bar
    ?>

    <h1>Your Cart</h1>

    <!-- Cart container -->
    <div class="cart-container">
        <table>
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($cart)) {
                    $total = 0;
                    foreach ($cart as $item) {
                        $formattedPrice = number_format($item['price'], 2);
                        $itemTotal = number_format($item['price'] * $item['quantity'], 2);
                        echo "<tr>
                            <td>{$item['name']}</td>
                            <td>LKR {$formattedPrice}</td>
                            <td>{$item['quantity']}</td>
                            <td>LKR {$itemTotal}</td>
                            <td>
                                <form method='post'>
                                    <input type='hidden' name='product_id' value='{$item['id']}'>
                                    <button type='submit' name='remove_item' class='remove-btn'>Remove</button>
                                </form>
                            </td>
                        </tr>";
                        $total += $item['price'] * $item['quantity'];
                    }
                    echo "<tr><td colspan='4' class='cart-summary'>Total: LKR " . number_format($total, 2) . "</td></tr>";


                     echo "<tr> <td colspan='5' style='text-align:center;'>
                           <div class='cart-buttons'>
                        <a href='menu.php' class='add-more-btn'>➕ Add More</a>
                        <a href='checkout.php' class='checkout-btn'>Checkout</a>
                        </div>
                     </td>
                    </tr>";

                } else {
                    echo "<tr><td colspan='5' class='empty-cart'>Your cart is empty.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <?php include 'footer.php'; //Include the footer
    ?>

</body>
</html>