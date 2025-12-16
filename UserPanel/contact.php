<?php
// Start a new session or resume the existing one.
session_start();

// Include the database connection file.
// IMPORTANT: Ensure this file contains the necessary database connection logic.
include_once 'includes/db_connect.php';

// The security check and redirection must be done before including the header file,
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit();
}

$message = '';
$user_name = 'Anonymous'; // Default fallback name

// Fetch the user's name from the database using their session user_id
// This assumes the users table is named 'users' and has 'first_name' and 'last_name' columns.
// Adjust the query if your table structure is different.
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql_user = "SELECT first_name, last_name FROM patients WHERE user_id = ?";
    $stmt_user = $conn->prepare($sql_user);
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();

    if ($result_user->num_rows > 0) {
        $user_data = $result_user->fetch_assoc();
        $user_name = $user_data['first_name'] . ' ' . $user_data['last_name'];
    }
    $stmt_user->close();
}

// Check if the form has been submitted using the POST method.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve form data.
    // htmlspecialchars is used to prevent XSS attacks when displaying the data.
    // The name is now taken directly from the database, not the form post.
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message_text = htmlspecialchars(trim($_POST['message_text']));

    // Check if any of the required fields are empty.
    if (empty($email) || empty($subject) || empty($message_text)) {
        $message = "Error: All fields are required.";
    } else {
        // Use a prepared statement to prevent SQL injection.
        // The table name 'contact_messages' should match the table you create in your database.
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message, submission_date) VALUES (?, ?, ?, ?, NOW())");
        // Bind the user_name from the session, not the form post
        $stmt->bind_param("ssss", $user_name, $email, $subject, $message_text);

        if ($stmt->execute()) {
            $message = "Thank you for your message! We will get back to you shortly.";
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <!-- Include the same fonts and CSS libraries to maintain the theme -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    
    <style>
        /* Reusing the same CSS from your provided file */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1f1f47, #121223);
            margin: 0;
            padding: 0;
            color: #f5f5f5;
        }

        .contain {
            max-width: 800px;
            margin: 3rem auto;
            padding: 2rem;
            background-color: white;
            border-radius: 15px;
            color: #1f1f47;
        }

        h2.title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: #a5c422;
            margin: 0;
            margin-bottom: 3rem;
            text-shadow: 0 3px 10px rgba(127, 90, 240, 0.2);
        }
        
        h2.title span {
            color: #546606ff;
        }

        .message {
            text-align: center;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 0.75rem;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1.3rem;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: #a5c422;
        }

        textarea {
            resize: vertical;
            min-height: 150px;
        }

        .submit-button {
            display: block;
            width: 100%;
            font-size: 1.1rem;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(90deg, #a5c422, #a5c422);
            padding: 0.9rem 1.5rem;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(127, 90, 240, 0.4);
            cursor: pointer;
        }

        .submit-button:hover {
            background: linear-gradient(90deg, #546606ff, #546606ff);
            box-shadow: 0 6px 16px rgba(127, 90, 240, 0.6);
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="contain" data-aos="fade-up">
        <h2 class="title"><span>Contact</span> Us</h2>
        <?php if (!empty($message)): ?>
            <p class="message <?= strpos($message, 'Error') !== false ? 'error' : 'success' ?>"><?= $message ?></p>
        <?php endif; ?>
        <form action="contact.php" method="post">
            <div class="form-group">
                <label for="name">Your Name:</label>
                <!-- Pre-fill the name field with the user's name if available, and make it read-only -->
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($user_name) ?>" required readonly>
            </div>
            <div class="form-group">
                <label for="email">Your Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" required>
            </div>
            <div class="form-group">
                <label for="message_text">Your Message:</label>
                <textarea id="message_text" name="message_text" rows="8" required></textarea>
            </div>
            <input type="submit" value="Send Message" class="submit-button">
        </form>
    </div>
    <!-- Include the same JS libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });
    </script>
    <?php include 'includes/footer.php'; ?>
</body>
</html>
