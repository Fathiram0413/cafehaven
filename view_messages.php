<?php
require 'db.php'; // MySQLi connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Contact Messages - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
         body {
            font-family: Arial, sans-serif;
            background-color: #F5EBD6;
            margin: 0;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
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
        h1 {
            text-align: center;
            margin-top: 30px;
            color: #5c3d2e;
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

        .back-btn:hover {
            background-color: #606060; 
        }

        .no-data {
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>

<h1>Contact Messages</h1>

<table class="message-table">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Submitted At</th>
    </tr>


    <?php
    $query = "SELECT * FROM messages ORDER BY submitted_at DESC";
    $result = $conn->query($query);

    if ($result) {
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . nl2br(htmlspecialchars($row['message'])) . "</td>";
                echo "<td>" . htmlspecialchars($row['submitted_at']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No messages found.</td></tr>";
        }
    } else {
        echo "<tr><td colspan='5'>Error loading messages: " . htmlspecialchars($conn->error) . "</td></tr>";
    }

    $conn->close();
    ?>
</table>

<a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>


</body>
</html>
