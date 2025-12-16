<?php
// Start a new session or resume the existing one
session_start();

// Include the database connection file
include_once 'includes/db_connect.php';

// Security Check: Ensure the user is logged in and has a 'doctor' role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../UserPanel/login.php");
    exit();
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];
$doctor_data = null;

// Prepare and execute a query to fetch the doctor's data using the user_id
$stmt = $conn->prepare("SELECT * FROM doctors WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$doctor_data = $result->fetch_assoc();
$stmt->close();

// Initialize city name as 'N/A'
$city_name = 'N/A';
// Fetch the city name if the doctor data and city ID are available
if ($doctor_data && isset($doctor_data['city_id'])) {
    $city_stmt = $conn->prepare("SELECT name FROM cities WHERE id = ?");
    $city_stmt->bind_param("i", $doctor_data['city_id']);
    $city_stmt->execute();
    $city_result = $city_stmt->get_result();
    if ($city_result->num_rows > 0) {
        $city_row = $city_result->fetch_assoc();
        $city_name = $city_row['name'];
    }
    $city_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Profile Details</title>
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
        
        h2.title span{
            color: #546606ff;
        }

        .profile-info {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .profile-item {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
            padding: 1rem 0;
            font-weight: 600;
        }

        .profile-item span:first-child {
            color: #333;
            flex-basis: 30%;
        }

        .profile-item span:last-child {
            color: #546606ff;
            text-align: right;
            flex-basis: 65%;
        }

        .profile-item.description {
            flex-direction: column;
        }
        
        .profile-item.description span:first-child {
            flex-basis: 100%;
        }

        .profile-item.description span:last-child {
            margin-top: 0.5rem;
            text-align: left;
            font-weight: 400;
            color: #444;
        }

        .edit-button {
            display: block;
            width: 100%; /* Changed to 100% for full width */
            margin: 2rem auto;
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
        
        .edit-button:hover {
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
        <h2 class="title"><span>Your</span> Profile</h2>

        <?php if ($doctor_data): ?>
            <div class="profile-info">
                <div class="profile-item">
                    <span>First Name:</span>
                    <span><?php echo htmlspecialchars($doctor_data['first_name']); ?></span>
                </div>
                <div class="profile-item">
                    <span>Last Name:</span>
                    <span><?php echo htmlspecialchars($doctor_data['last_name']); ?></span>
                </div>
                <div class="profile-item">
                    <span>Email:</span>
                    <span><?php echo htmlspecialchars($doctor_data['email']); ?></span>
                </div>
                <div class="profile-item">
                    <span>Phone:</span>
                    <span><?php echo htmlspecialchars($doctor_data['phone']); ?></span>
                </div>
                <div class="profile-item">
                    <span>Address:</span>
                    <span><?php echo htmlspecialchars($doctor_data['address']); ?></span>
                </div>
                <div class="profile-item">
                    <span>Specialty:</span>
                    <span><?php echo htmlspecialchars($doctor_data['specialty']); ?></span>
                </div>
                <div class="profile-item">
                    <span>City:</span>
                    <span><?php echo htmlspecialchars($city_name); ?></span>
                </div>
                <div class="profile-item description">
                    <span>Description:</span>
                    <span><?php echo nl2br(htmlspecialchars($doctor_data['description'])); ?></span>
                </div>
            </div>
            
            <a href="edit_profile.php" class="edit-button">Edit Profile</a>
        <?php else: ?>
            <p style="text-align: center; color: red;">Your profile could not be found.</p>
        <?php endif; ?>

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
