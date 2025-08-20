<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require 'db.php'; // MySQLi connection

    // Sanitize input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Basic email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?status=error&message=Invalid+email+format.");
        exit();
    }

    // Prepare statement
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");

    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        header("Location: contact.php?status=error&message=Server+error.+Please+try+again+later.");
        exit();
    }

    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        header("Location: contact.php?status=success&message=Thank+you,+$name!+Your+message+has+been+received.");
    } else {
        error_log("Execute failed: " . $stmt->error);
        header("Location: contact.php?status=error&message=Something+went+wrong.+Please+try+again+later.");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: contact.php");
    exit();
}
?>
