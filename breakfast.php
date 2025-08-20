<?php
session_start();
include 'db.php'; // Ensure this path to your database connection file is correct

$category = 'breakfast';

// Prepare query and handle potential errors
if ($stmt = $conn->prepare("SELECT id, name, description, price, currency, image FROM menu_items WHERE category = ?")) {
    $stmt->bind_param("s", $category);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
    } else {
        die("Error executing query: " . $stmt->error);
    }

    $stmt->close();
} else {
    die("Error preparing statement: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hot Beverages</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f4f0;
            margin: 0;
            padding: 0;
        }

        header {
            text-align: center;
            background-color: #6e4b3a;
            padding: 10px;
            color: white;
        }

        .menu-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 30px;
            gap: 25px;
        }

        .menu-item {
            background-color: #fff;
            border-radius: 10px;
            width: 260px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            padding: 15px;
        }

        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .menu-item h2 {
            color: #5a382a;
            margin: 10px 0 5px;
        }

        .menu-item p {
            color: #444;
            margin: 5px 0;
        }

        .menu-item .buttons {
            margin-top: 10px;
            display: flex; /* Make buttons container a flex container */
            justify-content: center; /* Center buttons horizontally */
            gap: 10px; /* Add some space between buttons */
        }

        .menu-item .button {
            display: inline-block;
            background-color: #6e4b3a;
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
            border: none; /* To make it look like a button */
            cursor: pointer; /* Add a pointer on hover */
        }

        .menu-item .button:hover {
            background-color: #4e342e;
        }
    </style>
</head>
<body>

<header>
    <h1>breakfast</h1>
</header>

<main>
    <?php if (isset($result) && $result->num_rows > 0): ?>
        <div class="menu-container">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="menu-item">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <h2><?php echo htmlspecialchars($row['name']); ?></h2>
                    <p><?php echo htmlspecialchars($row['currency']) . ' ' . number_format($row['price'], 2); ?></p>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="buttons">
                        <!--cart button------->
                        <form action="cart.php" method="post">
                            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['name']); ?>">
                            <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($row['price']); ?>">
                            <button type="submit" class="button" name="add_to_cart">Add to Cart</button>
                        </form>
                        <!--buy now button------->
                        <form action="buynow.php" method="get">
                            <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                            <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($row['name']); ?>">
                            <input type="hidden" name="item_price" value="<?php echo htmlspecialchars($row['price']); ?>">
                            <input type="hidden" name="item_image" value="<?php echo htmlspecialchars($row['image']); ?>">
                            <button type="submit" class="button">Buy Now</button>
                        </form>

                        
                        
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p style="text-align:center;">No Breakfast found.</p>
    <?php endif; ?>
</main>

</body>
</html>

<?php $conn->close(); ?>