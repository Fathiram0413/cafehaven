<?php
include "db.php"; // Connect to DB

$query = "SELECT users.name, users.email, login_history.login_time 
          FROM login_history 
          JOIN users ON login_history.user_id = users.id 
          ORDER BY login_time DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered User Details</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #F5EBD6; 
            text-align: center;
            display: flex;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }



        .container {
            width: 80%;
            max-width: 900px;
            padding: 30px;
            border-radius: 12px;
           
        }

        h2 {
            color: #3e2723; 
            margin-bottom: 20px;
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
    <div class="container">
        <h2>Registered User Details</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <tr>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Login Time</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['login_time']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p class="no-data">No login records found.</p>
        <?php endif; ?>

        <a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</body>
</html>
