<?php
session_start();
include 'db.php'; // Ensure correct database connection

// Ensure uploads directory exists
$target_directory = "uploads/";
if (!is_dir($target_directory)) {
    mkdir($target_directory, 0777, true); // Create directory with full permissions
}

// Handle item insertion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_item"])) {
    $name = trim($_POST["name"]);
    $price = floatval($_POST["price"]);
    $description = trim($_POST["description"]);
    $category = $_POST["category"];
    $currency = "LKR";
    $image = $_FILES["image"]["name"];
    $target_file = $target_directory . basename($image);

    // Check for upload errors
    if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        $message = "<p class='error'>Image upload error. Please try again.</p>";
    } elseif (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $message = "<p class='error'>Failed to save image. Ensure the uploads folder has write permissions.</p>";
    } else {
        // Check for duplicates before inserting
        $check_sql = "SELECT * FROM menu_items WHERE name = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            $insert_sql = "INSERT INTO menu_items (category, name, description, price, currency, image) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("ssssss", $category, $name, $description, $price, $currency, $target_file);

            if ($stmt->execute()) {
                $message = "<p class='success'>New menu item added successfully.</p>";
            } else {
                $message = "<p class='error'>Database error: " . $conn->error . "</p>";
            }
        } else {
            $message = "<p class='error'>Item already exists!</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insert Menu Item</title>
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
    <h1>Insert Menu Item</h1>
    <a href="manage_menu.php" class="back-button">← Back to Menu Management</a>
</header>

<main>
    <?= isset($message) ? $message : '' ?>

    <div class="container">
        <h2>Add New Item</h2>
        <form action="insert_item.php" method="post" enctype="multipart/form-data">
            <label for="name">Item Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="price">Item Price:</label>
            <input type="number" id="price" name="price" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" required></textarea>

            <label for="category">Category:</label>
            <select id="category" name="category">
                <option value="hot">Hot Beverages</option>
                <option value="cold">Cold Beverages</option>
                <option value="breakfast">Breakfast</option>
                <option value="mains">Mains</option>
                <option value="snacks">Snacks</option>
                <option value="bakery">Bakery</option>
                <option value="dessert">Desserts</option>
                <option value="packages">Packages</Main></option>
            </select>

            <label for="image">Upload Image:</label>
            <input type="file" id="image" name="image" accept="image/*" required>

            <button type="submit" name="add_item">Add Item</button>
        </form>
    </div>
</main>

</body>
</html>