<?php
session_start();
include 'db.php'; // Ensure correct database connection

// Handle item deletion
if (isset($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    $delete_sql = "DELETE FROM menu_items WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
}

// Fetch menu items securely
$sql = "SELECT * FROM menu_items ORDER BY category";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu - Cafe Haven</title>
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

/* Add item button */
.add-button {
    display: inline-block;
    background: #2E8B57;
    color: white;
    padding: 10px;
    text-decoration: none;
    border-radius: 5px;
}

.add-button:hover {
    background: #1E6540;
}

/* Table styling */
table {
    width: 90%;
    margin: auto;
    background: white;
    border-collapse: collapse;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 10px;
    border: 1px solid #ccc;
}

/* Image styling */
img {
    border-radius: 5px;
}

/* Edit and delete buttons styling */
.edit-button, .delete-button {
    display: inline-block;
    padding: 8px 12px;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    transition: background 0.3s ease, color 0.3s ease;
}

/* Edit Button */
.edit-button {
    background-color: #2E8B57; /* Green */
    color: white;
    border: 1px solid #1E6540;
}

.edit-button:hover {
    background-color: #1E6540; /* Darker green */
    color: #fff;
}

/* Delete Button */
.delete-button {
    background-color: #D32F2F; /* Red */
    color: white;
    border: 1px solid #B71C1C;
}

.delete-button:hover {
    background-color: #B71C1C; /* Darker red */
    color: #fff;
}
    </style>
</head>
<body>

<header>
    <h1>Manage Cafe Menu</h1>
    <a href="insert_item.php" class="add-button">+ Add New Item</a>
</header>

<main>
    <h2>Current Menu Items</h2>
    <table>
        <tr>
            <th>Category</th>
            <th>Name</th>
            <th>Price</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row["category"]) ?></td>
                <td><?= htmlspecialchars($row["name"]) ?></td>
                <td><?= htmlspecialchars($row["price"]) ?> LKR</td>
                <td><img src="<?= htmlspecialchars($row["image"]) ?>" width="50px"></td>
                <td>
                    <a href="edit_item.php?id=<?= htmlspecialchars($row['id']) ?>" class="edit-button">Edit</a>
                    <a href="manage_menu.php?delete_id=<?= htmlspecialchars($row['id']) ?>" class="delete-button">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</main>

</body>
</html>

<?php
$conn->close();
?>