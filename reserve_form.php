<?php
session_start();
include 'db.php'; // Your DB connection file

$table_type = $_GET['table_type'] ?? '';
$confirmation = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $phone = preg_replace('/[^0-9]/', '', $_POST['phone']);
    $guests = intval($_POST['guests']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $table_type_post = $_POST['table_type'];
    $special_requests = htmlspecialchars($_POST['special_requests']);

    if ($name && $email && $phone && $guests > 0 && $date && $time && $table_type_post) {
        $stmt = $conn->prepare("INSERT INTO reservations (name, email, phone, guests, date, time, table_type, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssissss", $name, $email, $phone, $guests, $date, $time, $table_type_post, $special_requests);
        if ($stmt->execute()) {
            $_SESSION['reservation'] = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'guests' => $guests,
                'date' => $date,
                'time' => $time,
                'table_type' => $table_type_post,
                'special_requests' => $special_requests,
            ];
            $confirmation = "✅ Thank you, <strong>" . htmlspecialchars($name) . "</strong>! Your reservation for <strong>" . htmlspecialchars($date) . "</strong> at <strong>" . htmlspecialchars($time) . "</strong> has been received.";
            $stmt->close();
            $conn->close();
        } else {
            $error = "Error saving reservation: " . $stmt->error;
        }
    } else {
        $error = "Please fill all required fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reserve Your Table</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #F5EBD6;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #5D3A00;
            font-size: 2rem;
            margin-bottom: 30px;
        }

        form {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: black;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
            margin-bottom: 20px;
        }

        button {
            background-color: rgb(59, 37, 16);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #6E471F;
        }

        .error {
            color: red;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .confirmation {
            text-align: center;
            font-weight: bold;
            color: green;
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 10px;
            max-width: 600px;
            margin: 20px auto;
        }

        .btn-home-container {
            text-align: center;
            margin-top: 20px;
        }

        .btn-home {
            display: inline-block;
            padding: 12px 25px;
            background-color: #3e2723;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s ease;
        }

        .btn-home:hover {
            background-color: #5e3c33;
        }

        @media (max-width: 600px) {
            form {
                padding: 20px;
            }

            h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<h1>Reserve Your Table: <?= htmlspecialchars($table_type) ?></h1>

<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php elseif (!empty($confirmation)): ?>
    <p class="confirmation"><?= $confirmation ?></p>
    <div class="btn-home-container">
        <a href="index.php" class="btn-home">Back to Home</a>
    </div>
<?php else: ?>

<form method="POST" action="">
    <input type="hidden" name="table_type" value="<?= htmlspecialchars($table_type) ?>">

    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Phone:</label>
    <input type="tel" name="phone" required>

    <label>Number of Guests:</label>
    <input type="number" name="guests" min="1" required>

    <label>Date:</label>
    <input type="date" name="date" required>

    <label>Time:</label>
    <input type="time" name="time" required>

    <label>Special Requests:</label>
    <textarea name="special_requests" rows="4" placeholder="Any preferences or comments..."></textarea>

    <button type="submit">Submit Reservation</button>
</form>

<?php endif; ?>
</body>
</html>
