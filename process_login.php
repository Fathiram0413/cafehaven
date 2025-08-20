<?php
session_start();
include 'db.php';

// Handle login request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: user_login.php?error=Invalid email format.");
        exit();
    }

    // Prepare and execute the query to fetch user details
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Handle authentication errors
    if (!$user) {
        header("Location: user_login.php?error=No account found. Please register.");
    } elseif (!password_verify($password, $user["password"])) {
        header("Location: user_login.php?error=Incorrect password. Try again.");
    } else {
        // Store session variables for logged-in users
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: index.php");
        exit();
    }
}
?>