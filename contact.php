<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>

    <style>
        /* General page styling */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #F5EBD6; 
        }   

        /* Main container for contact form */
        .contact-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Soft shadow for depth */
            border-radius: 8px; /* Rounded corners */
        }

        /* Page heading */
        h1 {
            text-align: center;
            font-weight: bold;
            color: #3e2723; 
            padding: 20px;
            margin: 20px auto;
        } 

        /* Styling for the form */
        form {
            display: flex;
            flex-direction: column;
        }

        /* Label styling */
        label {
            margin-top: 10px;
        }

        /* Input fields and button styling */
        input, textarea, button {
            margin-top: 5px;
            padding: 10px;
            border: 1px solid #ccc; 
            border-radius: 4px; /* Rounded edges */
            font-size: 16px;
            box-sizing: border-box; 
        }

        /* Hover effect for input fields */
        input:hover, textarea:hover, button:hover {
            background-color: rgba(248, 248, 248, 0.69);
        }

        /* Allow textarea resizing */
        textarea {
            resize: vertical;
        }

        /* Button styling */
        button {
            background-color: rgb(104, 81, 65); 
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 20px;
        }

        /* Button hover effect */
        button:hover {
            background-color: rgb(87, 73, 36);
        }

        /* Status message styling */
        #status-message {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
        }

        /* Success message styling */
        .success {
            color: green;
        }

        /* Error message styling */
        .error {
            color: red;
        }
    </style>
</head>
<body>

  
    <?php include 'nav.php'; //Include navigation bar
    ?>

    <h1>Contact Us</h1>

    <!-- Contact form container -->
    <div class="contact-container">
        <form id="contact-form" action="process.php" method="post">
            <!-- Name input field -->
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Your name" required>

            <!-- Email input field -->
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Your email" required>

            <!-- Message input field -->
            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="5" placeholder="Your message" required></textarea>

            <!-- Submit button -->
            <button type="submit">Submit</button>
        </form>

        <!-- Status message display -->
        <p id="status-message">
            <?php
            // Display success or error messages
            if (isset($_GET['status']) && isset($_GET['message'])) {
                $status = htmlspecialchars($_GET['status']);
                $message = htmlspecialchars($_GET['message']);
                echo "<span class='" . ($status == 'success' ? 'success' : 'error') . "'>$message</span>";
            }
            ?>
        </p>
    </div>

  
    <?php include 'footer.php'; //Include footer
    ?>

    <script>
        /**
         * Adds client-side validation for the contact form.
         */
        document.getElementById('contact-form').addEventListener('submit', function(event) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            const statusMessage = document.getElementById('status-message');

            if (!name || !email || !message) {
                event.preventDefault(); // Prevent form submission
                statusMessage.innerText = 'Please fill out all fields.';
                statusMessage.className = 'error'; // Apply error styling
            } else {
                statusMessage.innerText = 'Submitting...';
                statusMessage.className = ''; // Remove any previous error class
            }
        });
    </script>

</body>
</html>