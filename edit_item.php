<?php
session_start();
include 'db.php'; // Ensure correct database connection

// Check if an ID is provided
if (!isset($_GET["id"])) {
    die("<p class='error'>Invalid item ID.</p>");
}

$item_id = $_GET["id"];

// Fetch item details
$sql = "SELECT * FROM menu_items WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("<p class='error'>Item not found.</p>");
}

$item = $result->fetch_assoc();

// Handle item update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_item"])) {
    $name = trim($_POST["name"]);
    $price = floatval($_POST["price"]);
    $description = trim($_POST["description"]);
    $category = $_POST["category"];
    $currency = "LKR";
    $image = $_FILES["image"]["name"];
    $target_directory = "uploads/";

    // If a new image is uploaded, update it
    if (!empty($image)) {
        $target_file = $target_directory . basename($image);
        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $message = "<p class='error'>Image upload failed.</p>";
        } else {
            $update_sql = "UPDATE menu_items SET category=?, name=?, description=?, price=?, currency=?, image=? WHERE id=?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("ssssssi", $category, $name, $description, $price, $currency, $target_file, $item_id);
        }
    } else {
        // If no new image, update other details only
        $update_sql = "UPDATE menu_items SET category=?, name=?, description=?, price=?, currency=? WHERE id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sssssi", $category, $name, $description, $price, $currency, $item_id);
    }

    if ($stmt->execute()) {
        $message = "<p class='success'>Menu item updated successfully.</p>";
        // Refresh data after update
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $item = $result->fetch_assoc();
    } else {
        $message = "<p class='error'>Update failed: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu Item</title>
    <style>
        /* General body styling */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f4f0;
    margin: 0;
    padding: 20px;
    text-align: center;
}

/* Header styling */
header {
    background: #5a3d2b;
    color: white;
    padding: 15px;
}

h1 {
    font-size: 24px;
}

/* Back button styling */
.back-button {
    display: inline-block;
    background: #2E8B57;
    color: white;
    padding: 10px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 10px;
}

.back-button:hover {
    background: #1E6540;
}

/* Container styling */
.container {
    background: white;
    padding: 20px;
    margin: 20px auto;
    max-width: 400px;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

/* Form styling */
input, select, textarea, button {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

/* Button styling */
button {
    background: #5a3d2b;
    color: white;
    padding: 10px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

button:hover {
    background: #3d281a;
}

/* Success & Error message styling */
.success {
    color: #2E8B57;
    font-weight: bold;
}

.error {
    color: #D32F2F;
    font-weight: bold;
}

    </style>

</head>
<body>

<header>
    <h1>Edit Menu Item</h1>
    <a href="manage_menu.php" class="back-button">← Back to Menu Management</a>
</header>

<main>
    <?= isset($message) ? $message : '' ?>

    <div class="container">
        <h2>Update Item</h2>
        <form action="edit_item.php?id=<?= $item_id ?>" method="post" enctype="multipart/form-data">
            <label for="name">Item Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($item["name"]) ?>" required>

            <label for="price">Item Price:</label>
            <input type="number" id="price" name="price" value="<?= htmlspecialchars($item["price"]) ?>" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" required><?= htmlspecialchars($item["description"]) ?></textarea>

            <label for="category">Category:</label>
            <select id="category" name="category">
                <option value="hot" <?= ($item["category"] == "hot") ? "selected" : "" ?>>Hot Beverages</option>
                <option value="cold" <?= ($item["category"] == "cold") ? "selected" : "" ?>>Cold Beverages</option>
                <option value="breakfast" <?= ($item["category"] == "breakfast") ? "selected" : "" ?>>Breakfast</option>
                <option value="dessert" <?= ($item["category"] == "dessert") ? "selected" : "" ?>>Desserts</option>
            </select>

            <label for="image">Upload New Image (Optional):</label>
            <input type="file" id="image" name="image" accept="image/*">

            <button type="submit" name="update_item">Update Item</button>
        </form>
    </div>
</main>

</body>
</html>

<?php
$conn->close();
?>