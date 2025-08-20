<?php
session_start(); // Start the session for user authentication
include "db.php"; // Include database file

// Check if the request is a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        // LOGIN PROCESS
        $email = $_POST["email"]; // Get the email input from the form
        $password = $_POST["password"]; // Get the password input from the form

        // Query to retrieve the user from the database
        $query = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $query);
        $user = mysqli_fetch_assoc($result);

        // Verify the password using password hashing
        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"]; // Store user ID in session
            $_SESSION["user_name"] = $user["name"]; // Store user name in session

            // Save login history for tracking user activity
            $log_query = "INSERT INTO login_history (user_id) VALUES ('{$user['id']}')";
            mysqli_query($conn, $log_query);

            echo "Login successful!";
            header("Location: checkout.php"); // Redirect user to checkout page
            exit();
        } else {
            echo "Invalid email or password."; // Display error if credentials are incorrect
        }

    } elseif (isset($_POST['logout'])) {
        // LOGOUT PROCESS
        session_unset(); // Clear session variables
        session_destroy(); // Destroy session completely
        header("Location: index.php"); // Redirect user to homepage
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> User Login</title>


    <style>
        /* General page styling */
        body {
            background-color: #F5E8C7; 
            font-family: Arial, sans-serif;
            color: #5C4033; 
        }

        /* Login form container */
        .login-container {
            width: 350px;
            padding: 55px;
            margin: 100px auto;
            background: #FFFFFF; 
            border: 2px solid #5C4033;
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 0 10px rgba(92, 64, 51, 0.3); 
            text-align: center;
        }

        /* Input field styling */
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #8B5A2B;
            background: #EEE0C9;
            color: #5C4033;
            font-size: 16px;
        }

        /* Button styling */
        button {
            width: 100%;
            padding: 10px;
            background: #5C4033; 
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        /* Hover effect for buttons */
        button:hover {
            background: rgb(138, 103, 86);
        }

        /* Styling for links */
        a {
            color: #8B1A1A;
            text-decoration: none;
        }

        /* Logout button styling */
        .logout-btn {
            background-color: #5C4033;
            color: white;
            padding: 12px;
            border: none;
            cursor: pointer;
            margin-top: 15px;
            font-size: 16px;
            display: inline-block;
        }

        /* Hover effect for logout button */
        .logout-btn:hover {
            background-color: rgb(138, 103, 86);
        }
    </style>
</head>

<body>

    <!-- Login form container -->
    <div class="login-container">
        <form id="loginform" action="user_login.php" method="POST">
            <h2>Login</h2>

            
            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <!-- Login button -->
            <button type="submit" name="login">Login</button>

            <!-- Logout button -->
            <button type="submit" name="logout" class="logout-btn">Logout</button>

            <p>Don't have an account? <a href="register.php">Sign up here</a></p>
        </form>
    </div>

    <script>
        /**
         * Adds validation for login inputs.
         */
        document.getElementById('loginform').addEventListener('submit', function(event) {
            // Get which button was clicked
            const submitter = event.submitter;

            // If the logout button was clicked, skip validation
            if (submitter && submitter.name === "logout") {
                return; // Allow logout without validation
            }

            // Login validation
            let email = document.querySelector('input[name="email"]').value;
            let password = document.querySelector('input[name="password"]').value;

            if (email.trim() === "" || password.trim() === "") {
                alert("Please fill in all fields.");
                event.preventDefault(); // Stop form submission if validation fails
            }
        });
    </script>

</body>
</html>