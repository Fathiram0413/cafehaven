<?php
include "db.php"; // Ensure proper database connection

// Initialize messages for success or error handling
$successMessage = "";
$errorMessage = "";

// Handle form submission via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"]; // Retrieve name input
    $email = $_POST["email"]; // Retrieve email input
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Hash password for security

    // Insert user information into the database
    $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    // Execute query and handle errors
    if (mysqli_query($conn, $query)) {
        $successMessage = "Registration successful!";
        // Optional: Redirect to login page after 3 seconds
        header("refresh:3;url=user_login.php");
    } else {
        $errorMessage = "Error: " . mysqli_error($conn); // Capture and display database error
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>

    <style>
        /* General page styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #F5E8C7; 
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #5C4033; 
        }

        /* Registration form container */
        .container {
            width: 350px;
            background: white;
            padding: 55px;
            border-radius: 10px; 
            border: 2px solid #5C4033; 
            box-shadow: 0 0 20px rgba(92, 64, 51, 0.3); 
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Page title */
        h2 {
            margin-bottom: 15px;
        }

        /* Form styling */
        form {
            width: 100%;
        }

        /* Input fields */
        input {
            width: 100%;
            padding: 12px;
            margin: 10px;
            border: 1px solid #8B5A2B; 
            background: #EEE0C9; 
            color: #5C4033;
            font-size: 16px;
        }

        /* Button styling */
        button {
            width: 100%;
            padding: 12px;
            background: #5C4033; 
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        /* Button hover effect */
        button:hover {
            background: rgb(138, 103, 86); 
        }

        /* Link styling */
        a {
            color: #8B1A1A; 
            text-decoration: none;
        }

        /* Hover effect for links */
        a:hover {
            text-decoration: underline;
        }

        /* Success and error message styling */
        .success, .error {
            width: 100%;
            padding: 10px;
            font-weight: bold;
            border-radius: 5px;
            margin-bottom: 15px;
            box-sizing: border-box;
            text-align: center;
        }

        /* Success message */
        .success {
            background-color: #D4EDDA;
            color: #155724;
            border: 1px solid #C3E6CB;
        }

        /* Error message */
        .error {
            background-color: #F8D7DA;
            color: #721C24;
            border: 1px solid #F5C6CB;
        }
    </style>
</head>
<body>

    <!-- Registration Form Container -->
    <div class="container">
        <h2>Register</h2>

        <!-- Display success message if registration is successful -->
        <?php if (!empty($successMessage)): ?>
            <div class="success"><?php echo $successMessage; ?></div>
        <?php endif; ?>

        <!-- Display error message if registration fails -->
        <?php if (!empty($errorMessage)): ?>
            <div class="error"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <!-- Registration Form -->
        <form action="register.php" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Sign Up</button>
        </form>

        <!-- Link to login page for existing users -->
        <p>Already have an account? <a href="user_login.php">Login here</a></p>
    </div>

</body>
</html>