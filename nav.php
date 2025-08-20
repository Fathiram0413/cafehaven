<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* General page styling */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Navigation bar styling */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #3e2723;
            padding: 15px;
        }

        /* Styling for navigation links */
        .navbar a {
            color: #F5EBD6;
            text-decoration: none;
            padding: 8px 16px;
            transition: background-color 0.3s;
            font-size: 20px;
        }

        .navbar a:hover {
            background-color: rgb(95, 79, 44);
        }

        /* Logo styling */
        .navbar-logo img {
            width: 60px;
            height: auto;
            margin-right: 10px;
            border-radius: 50%;
        }

        /* Flexbox layout for navigation links */
        .navbar-list {
            display: flex;
            align-items: center;
        }

        /* Admin and user login buttons */
        .admin-login, .user-login {
            color: #fff;
            text-decoration: none;
            padding: 8px 16px;
            transition: background-color 0.3s;
            margin-right: 15px;
        }

        .admin-login:hover, .user-login:hover {
            background-color: #575757;
        }

        /* Mobile navigation toggle */
        .navbar-toggle {
            display: none;
            font-size: 1.5rem;
            color: #fff;
            cursor: pointer;
        }

        /* Shopping cart button */
        .add-to-cart {
            color: #fff;
            text-decoration: none;
            padding: 8px 16px;
            transition: background-color 0.3s;
        }

        .add-to-cart:hover {
            background-color: #575757;
        }

        /* Responsive navigation styling */
        @media (max-width: 768px) {
            .navbar-list {
                display: none;
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
            }

            .navbar-list.active {
                display: flex;
            }

            .navbar a {
                width: 100%;
                text-align: center;
                padding: 1rem 0;
            }

            .admin-login, .user-login {
                width: 100%;
                text-align: center;
                padding: 1rem 0;
            }

            .navbar-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-logo">
            <img src="cafe images/logo.jpg" alt="Cafe Logo">
        </div>
        
        <!-- Toggle button for mobile navigation -->
        <div class="navbar-toggle">
            <i class="fas fa-bars"></i>
            <i class="fas fa-times" style="display: none;"></i>
        </div>
        
        <!-- Navigation links -->
        <div class="navbar-list">
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="menu.php">Menu</a>
            <a href="reserve_table.php">Reserve</a>
            <a href="contact.php">Contact Us</a>

            <!-- Shopping Cart Icon -->
            <a href="cart.php" class="add-to-cart">
                <i class="fas fa-shopping-cart"></i>
            </a>

            <!-- Admin Login -->
            <a href="admin_login.php" class="admin-login">
                <i class="fas fa-user-shield"></i>
            </a>
        </div>
    </nav>

    <!-- JavaScript for mobile menu toggle -->
    <script>
        const toggleButton = document.querySelector('.navbar-toggle');
        const navbarLinks = document.querySelector('.navbar-list');
        const barsIcon = document.querySelector('.fa-bars');
        const timesIcon = document.querySelector('.fa-times');

        toggleButton.addEventListener('click', () => {
            navbarLinks.classList.toggle("active");

            // Swap icons based on menu state
            if (navbarLinks.classList.contains("active")) {
                barsIcon.style.display = "none";  // Hide bars icon when menu is active
                timesIcon.style.display = "block"; // Show times icon when menu is active
            } else {
                barsIcon.style.display = "block"; // Show bars icon when menu is inactive
                timesIcon.style.display = "none"; // Hide times icon when menu is inactive
            }
        });
    </script>
    
</body>
</html>