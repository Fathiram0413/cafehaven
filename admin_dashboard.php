<?php
session_start();
if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Cafe Haven</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
            background: linear-gradient(135deg, #f7ede2, #f8dccd);
        }

        /* Sidebar Style */
        .sidebar {
            width: 260px;
            background-color: #4a3b31;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            padding-top: 20px;
            padding-left: 20px;
            transition: width 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar h2 {
            font-size: 26px;
            text-align: center;
            margin-bottom: 40px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 20px 0;
        }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            text-decoration: none;
            color: #fff;
            padding: 12px 18px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s;
        }

        .sidebar ul li a:hover {
            background-color: #795548;
            transform: translateX(5px);
        }

        .sidebar i {
            font-size: 20px;
        }

        /* Main Content Style */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px); /* Adjust width based on sidebar width */
            transition: margin-left 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .main-content h1 {
            font-size: 38px;
            color: #4a3b31;
            margin-bottom: 30px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Dashboard Cards Layout */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .card {
            background-color:rgb(255, 255, 255);
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card i {
            font-size: 48px;
            color: #795548;
            margin-bottom: 15px;
           
        }

        .card h3 {
            font-size: 24px;
            color: #5d4037;
            margin-bottom: 10px;
            text-transform: capitalize;
        }

        .card p {
            color: #777;
            font-size: 16px;
        }

        a{
            text-decoration: none;
            color: black;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 240px;
                padding: 20px;
                width: calc(100% - 240px);
            }

            .main-content h1 {
                font-size: 32px;
            }

            .dashboard-cards {
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 20px;
            }

            .card {
                padding: 20px;
            }

            .card i {
                font-size: 36px;
                margin-bottom: 10px;
            }

            .card h3 {
                font-size: 20px;
            }

            .sidebar ul li a {
                font-size: 16px;
                padding: 10px 15px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px 20px;
                display: flex;
                overflow-x: auto;
                white-space: nowrap;
                justify-content: space-around;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                z-index: 10; /* Ensure it's above the main content */
            }

            .sidebar h2 {
                display: none;
            }

            .sidebar ul {
                display: flex;
                padding: 0;
                margin: 0;
            }

            .sidebar ul li {
                margin: 0;
            }

            .sidebar ul li a {
                font-size: 15px;
                padding: 10px 12px;
                border-radius: 5px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
                width: 100%;
            }

            .main-content h1 {
                font-size: 28px;
                margin-bottom: 20px;
            }

            .dashboard-cards {
                grid-template-columns: 1fr; /* Stack cards on smaller screens */
                gap: 20px;
            }

            .card {
                padding: 25px;
            }

            .card i {
                font-size: 40px;
            }

            .card h3 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Cafe Haven Admin</h2>
        <ul>
             <li><a href="view_user.php"><i class="fa-solid fa-user"></i> User Details</a></li>
            <li><a href="insert_item.php"><i class="fas fa-utensils"></i> Manage Menu</a></li>            
            <li><a href="view_order.php"><i class="fas fa-receipt"></i> Order History</a></li>
            <li><a href="view_buy_now.php"><i class="fas fa-shopping-bag"></i>Instant Buy</a></li>
            <li><a href="view_reservations.php"><i class="fa fa-list-alt"></i> View Reservation</a></li> 
            <li><a href="view_messages.php"><i class="fas fa-envelope-open-text"></i> View Contact Messages</a></li>         
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Admin Dashboard</h1>
        <div class="dashboard-cards">
            <div class="card">
                <i class="fa-solid fa-user"></i>
                <h3>User Details</h3>
                <p>Secure admin panels manage user data and system functions.</p>
                <a href="view_user.php" class="button"> User Details</a>
            </div>
            <div class="card">
                <i class="fas fa-utensils"></i>
                <h3>Manage Menu</h3>
                <p>Add, edit, and delete menu items.</p>
                <a href="insert_item.php" class="button">Go to Menu</a>
            </div>
            
            <div class="card">
                <i class="fas fa-receipt"></i>
                <h3>Order History</h3>
                <p>Track sales, customer data, and more.</p>
                <a href="view_order.php" class="button">Order history</a>
            </div>
            <div class="card">
                <i class="fas fa-shopping-bag"></i>
                <h3>Instant Buy</h3>
                <p>Complete cash purchases instantly—quick, simple, and hassle-free!</p>
                <a href="view_buy_now.php" class="button">Instant Buy</a>
            </div>
            <div class="card">
                <i class="fa fa-list-alt" ></i>
                <h3>View Reservations</h3>
                <p>View all reservations, guest details, and table preferences.</p>
                <a href="view_reservations.php" class="button">View Reservations</a>
            </div>
            <div class="card">
                <i class="fas fa-envelope-open-text"></i>
                <h3>View Contact Messages</h3>
                <p>Read and respond to customer inquiries.</p>
                <a href="view_messages.php" class="button">View Messages</a>
            </div>
            <div class="card">
                <i class="fas fa-sign-out-alt"></i>
                <h3>Logout</h3>
                <p>Securely log out of the admin panel.</p>
                <a href="logout.php" class="button">Logout</a>
            </div>


            </div>
    </div>
</body>
</html>