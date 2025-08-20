<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Reservations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:  #F5EBD6;
            text-align: center;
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

<header>
    <h1>Reservations</h1>
</header>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Guests</th>
        <th>Date</th>
        <th>Time</th>
        <th>Table Type</th>
        <th>Special Requests</th>
    </tr>

        


    <?php
    $sql = "SELECT * FROM reservations ORDER BY date, time";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['guests']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['time']}</td>
                    <td>{$row['table_type']}</td>
                    <td>{$row['special_requests']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No reservations found.</td></tr>";
    }

    $conn->close();
    ?>

</table>
<a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html>