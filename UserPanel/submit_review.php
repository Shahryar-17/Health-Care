<?php
session_start();
// Include the database connection file first
include_once 'includes/db_connect.php';

// The security check and redirection must be done before including the header file,
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit();
}

$message = '';
$patient_name = 'Anonymous'; // Default fallback name

// Fetch the patient's name from the database using their session user_id
// This logic should be placed after the security check but before any HTML output.
if (isset($_SESSION['user_id'])) {
    $patient_id = $_SESSION['user_id'];
    $sql_patient = "SELECT first_name, last_name FROM patients WHERE user_id = ?";
    $stmt_patient = $conn->prepare($sql_patient);
    $stmt_patient->bind_param("i", $patient_id);
    $stmt_patient->execute();
    $result_patient = $stmt_patient->get_result();

    if ($result_patient->num_rows > 0) {
        $patient_data = $result_patient->fetch_assoc();
        $patient_name = $patient_data['first_name'] . ' ' . $patient_data['last_name'];
    } else {
        $message = "Error: Patient data not found.";
    }
    $stmt_patient->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // The 'city' variable is no longer needed
    $review_text = $_POST['review_text'];
    $rating = $_POST['rating'];

    // Update the prepared statement to remove the 'city' column
    $stmt = $conn->prepare("INSERT INTO testimonials (patient_name, review_text, rating) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $patient_name, $review_text, $rating);

    if ($stmt->execute()) {
        $message = "Thank you for your review! It has been submitted successfully.";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave a Review</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    
    <style>
        /* (The CSS remains the same as our previous version) */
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
        input[type="tel"],
        select,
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
        input[type="tel"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #a5c422;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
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
    <div class="contain">
        <h2 class="title"><span>Leave a</span> Review</h2>
        <?php if (!empty($message)): ?>
            <p class="message <?= strpos($message, 'Error') !== false ? 'error' : 'success' ?>"><?= $message ?></p>
        <?php endif; ?>
        <form action="submit_review.php" method="post">
            <p>Submitting review as: <strong><?= htmlspecialchars($patient_name) ?></strong></p>
            <div class="form-group">
                <label for="rating">Rating:</label>
                <select id="rating" name="rating" required>
                    <option value="5">⭐️⭐️⭐️⭐️⭐️</option>
                    <option value="4">⭐️⭐️⭐️⭐️</option>
                    <option value="3">⭐️⭐️⭐️</option>
                    <option value="2">⭐️⭐️</option>
                    <option value="1">⭐️</option>
                </select>
            </div>
            <div class="form-group">
                <label for="review_text">Your Review:</label>
                <textarea id="review_text" name="review_text" rows="5" required></textarea>
            </div>
            <input type="submit" value="Submit Review" class="submit-button">
        </form>
    </div>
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