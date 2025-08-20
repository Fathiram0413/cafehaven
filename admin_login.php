<?php
session_start(); // Start the session to track admin login

$error = ""; // Initialize an error message variable

// Check if the form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"]; // Get the entered username
    $password = $_POST["password"]; // Get the entered password

    // Dummy credentials (Replace with database validation)
    $admin_username = "admin";
    $admin_password = "password123";

    // Validate username and password
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION["admin_logged_in"] = true; // Set session variable for authentication
        header("Location: admin_dashboard.php"); // Redirect to admin dashboard
        exit;
    } else {
        $error = "Invalid username or password!"; // Display error if credentials don't match
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>
        /* General page styling */
        body {
            background-color: #f5ebd6; 
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Container for the login form */
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            border: 1px solid #ccc; 
            background-color: #fff; 
            border-radius: 8px; 
        }

        /* Login heading styling */
        h2 {
            text-align: center;
            color: #3e2723; 
        }

        /* Input field styling */
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box; 
            border: 1px solid #ccc; 
            border-radius: 5px;
        }

        /* Login button styling */
        .button {
            width: 100%;
            padding: 12px;
            background-color: #5c3d2e; 
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        /* Button hover effect */
        .button:hover {
            background-color: #7b4c3a;
        }

        /* Error message styling */
        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

    
    <?php include 'nav.php'; //Include navigation bar
    ?>

    <!-- Login form container -->
    <div class="login-container">
        <h2>Admin Login</h2>

        <!-- Display error message if login fails -->
        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="post">
            <label>Username:</label>
            <input type="text" name="username" required>

            <label>Password:</label>
            <input type="password" name="password" required> 

            <button type="submit" class="button">Login</button> 
        </form>
    </div>


    <?php include 'footer.php';  //Include footer 
    ?>

</body>
</html>