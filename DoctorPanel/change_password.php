<?php
// Start a new session or resume the existing one
session_start();

// Include the database connection file
include_once 'includes/db_connect.php';

// Security Check: Make sure the user is logged in AND is a doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../UserPanel/login.php");
    exit();
}

// Initialize message variable
$message = '';
$user_id = $_SESSION['user_id'];

// Handle form submission for password change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch the user's current hashed password from the database
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Verify the current password and check for password match
    if (!password_verify($current_password, $user['password'])) {
        $message = "Error: Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $message = "Error: New password and confirm password do not match.";
    } else {
        // Hash the new password and update the database
        $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update_stmt->bind_param("si", $hashed_new_password, $user_id);

        if ($update_stmt->execute()) {
            $message = "Password changed successfully!";
        } else {
            $message = "Error changing password: " . $update_stmt->error;
        }
        $update_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- AOS Library for animations -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <style>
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
            margin-bottom: 3.5rem;
            text-shadow: 0 3px 10px rgba(127, 90, 240, 0.2);
        }

        h2.title span {
            color: #546606ff;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box; /* Ensures padding doesn't affect total width */
        }

        .message {
            text-align: center;
            margin-bottom: 1.5rem;
            padding: 0.75rem;
            border-radius: 8px;
            font-weight: 600;
            color: white;
        }

        .message.success {
            color: #a5c422;
        }

        .message.error {
            background-color: #e53e3e;
        }

        .form-button {
            display: block;
            width: 100%;
            margin: 2rem auto 1rem;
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

        .form-button:hover {
            background: linear-gradient(90deg, #546606ff, #546606ff);
            box-shadow: 0 6px 16px rgba(127, 90, 240, 0.6);
            color: white;
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: #546606ff;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #a5c422;
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>
    <div class="contain" data-aos="fade-up">
        <h2 class="title"><span>Change</span> Your Password</h2>

        <?php if (!empty($message)): ?>
            <p class="message <?php echo strpos($message, 'Error') !== false ? 'error' : 'success'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form action="change_password.php" method="post">
            <div class="form-group">
                <label for="current_password">Current Password:</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>

            <div class="form-group">
                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <input type="hidden" name="change_password" value="1">
            <button type="submit" class="form-button">Change Password</button>
        </form>
        
        <a href="dashboard.php" class="back-link">Back to Dashboard</a>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });
    </script>
</body>

</html>
