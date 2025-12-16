<?php
// Start a new session or resume the existing one
session_start();

// Include the database connection file
include_once 'includes/db_connect.php';

// Security Check: Make sure the user is a logged-in doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../UserPanel/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = ''; // success or error

// Fetch the doctor's ID from the database using the user_id
$doctor_id = null;
$stmt_doctor = $conn->prepare("SELECT id FROM doctors WHERE user_id = ?");
$stmt_doctor->bind_param("i", $user_id);
$stmt_doctor->execute();
$result_doctor = $stmt_doctor->get_result();
if ($result_doctor->num_rows > 0) {
    $doctor_data = $result_doctor->fetch_assoc();
    $doctor_id = $doctor_data['id'];
}
$stmt_doctor->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && $doctor_id) {
    // We now expect only a single date to be submitted to be marked as unavailable
    $unavailable_date = $_POST['unavailable_date'];
    
    // Optional: Get a reason for unavailability from the form
    $reason = isset($_POST['reason']) ? $_POST['reason'] : null;

    // Validate inputs
    if (empty($unavailable_date)) {
        $message = "Please select a date to block.";
        $message_type = 'error';
    } elseif (strtotime($unavailable_date) < strtotime(date('Y-m-d'))) {
        $message = "You cannot block a past date.";
        $message_type = 'error';
    } else {
        // Prepare the INSERT statement to save the unavailable date
        // Note: We are using 'doctor_availability' table but will use it to store unavailable dates.
        // You might consider adding a 'status' column (e.g., 'available' or 'unavailable') to distinguish.
        // For this example, we will simply insert the date, assuming a record means 'unavailable'.
        
        // Let's first check if this date is already blocked to avoid duplicates
        $stmt_check = $conn->prepare("SELECT id FROM doctor_availability WHERE doctor_id = ? AND availability_date = ?");
        $stmt_check->bind_param("is", $doctor_id, $unavailable_date);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $message = "This date is already marked as unavailable.";
            $message_type = 'error';
            $stmt_check->close();
        } else {
            $stmt_check->close();
            
            // Insert the new unavailable date. Setting day_of_week, start_time, and end_time to defaults
            // as the entire day is being blocked. You could also save the reason if needed.
            $day_of_week = date('l', strtotime($unavailable_date));
            $start_time = '00:00:00';
            $end_time = '23:59:59';
            $stmt_insert = $conn->prepare("INSERT INTO doctor_availability (doctor_id, availability_date, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("issss", $doctor_id, $unavailable_date, $day_of_week, $start_time, $end_time);

            if ($stmt_insert->execute()) {
                $message = "Date " . htmlspecialchars($unavailable_date) . " has been successfully blocked.";
                $message_type = 'success';
            } else {
                $message = "Error blocking date: " . $conn->error;
                $message_type = 'error';
            }
            $stmt_insert->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Block a Day</title>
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
            max-width: 600px; /* Reduced width for simpler form */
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
            color: #a5c422; /* Changed color to signify 'blocking' */
            margin-bottom: 3.5rem;
            text-shadow: 0 3px 10px rgba(229, 62, 62, 0.2);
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

        .form-group input[type="date"] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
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
            background-color: #a5c422;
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
            background-color: #a5c422;
            padding: 0.9rem 1.5rem;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .form-button:hover {
            background-color: #546606ff;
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
        <h2 class="title"><span>Block</span> a Day</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="set_availability.php" method="post">
            <div class="form-group">
                <label for="unavailable_date">Select a day to block:</label>
                <input type="date" id="unavailable_date" name="unavailable_date" required>
            </div>
            
            <button type="submit" class="form-button">Block Day</button>
        </form>

        <a href="dashboard.php" class="back-link">Back to Dashboard</a>
    </div>

    <?php include_once 'includes/footer.php'; ?>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });
    </script>
</body>
</html>
