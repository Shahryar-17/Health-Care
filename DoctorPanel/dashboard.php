<?php
session_start();
include_once 'includes/db_connect.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../UserPanel/login.php");
    exit();
}

// Fetch Doctor's Name
$user_id = $_SESSION['user_id'];
$doctor_name = 'Doctor';
$stmt = $conn->prepare("SELECT first_name FROM doctors WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $doctor_data = $result->fetch_assoc();
    $doctor_name = htmlspecialchars($doctor_data['first_name']);
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- AOS Library -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1f1f47, #121223);
            margin: 0;
            padding: 0;
            color: #f5f5f5;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 1.5rem;
        }

        h2.dashboard-title {
            text-align: center;
            font-size: 2.8rem;
            font-weight: 700;
            color: #a5c422;
            -webkit-background-clip: text;
            margin-bottom: 0.6rem;
            text-shadow: 0 3px 10px rgba(127, 90, 240, 0.2);
        }

        h2.dashboard-title span{
            color: #546606ff;
        }

        p.dashboard-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: #000000ff;
            margin-bottom: 3rem;
        }

        /* Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        /* Card */
        .dashboard-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color: white;
            border-radius: 15px;
            padding: 1.8rem 1.5rem;
            gap: 1rem;
            box-shadow: 8px 8px 20px rgba(0, 0, 0, 0.3),
                -6px -6px 15px rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
            height: 100%;
        }

        .dashboard-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 10px 10px 25px rgba(0, 0, 0, 0.3),
                -8px -8px 20px rgba(255, 255, 255, 0.07);
        }

        /* Card Header (for icon and heading) */
        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.6rem;
        }

        /* Icon */
        .dashboard-card i {
            display: block;
            font-size: 2rem;
            background-color: #546606ff;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Title */
        .dashboard-card h3 {
            display: block;
            font-size: 1.4rem;
            font-weight: 600;
            color: #000000ff;
            margin: 0;
        }

        /* Description */
        .dashboard-card p {
            font-size: 1rem;
            line-height: 1.6;
            color: #000000ff;
            flex-grow: 1;
            margin-bottom: 1rem;
        }

        /* Button */
        .dashboard-card a {
            display: inline-block;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(90deg, #a5c422, #a5c422);
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(127, 90, 240, 0.4);
        }

        .dashboard-card a:hover {
            background: linear-gradient(90deg, #546606ff, #546606ff);
            box-shadow: 0 6px 16px rgba(127, 90, 240, 0.6);
            color: white;
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <div class="dashboard-container">
        <h2 class="dashboard-title" data-aos="fade-up"><span>Welcome, Dr.</span> <?php echo $doctor_name; ?>!</h2>
        <p class="dashboard-subtitle" data-aos="fade-up" data-aos-delay="100">
            Manage your profile, appointments, and availability with ease.
        </p>

        <div class="dashboard-grid">
            <div class="dashboard-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="card-header">
                    <i class="fas fa-user"></i>
                    <h3>Check Profile</h3>
                </div>
                <p>View your personal details and profile information.</p>
                <a href="details.php">Review</a>
            </div>
            <div class="dashboard-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="card-header">
                    <i class="fas fa-user-edit"></i>
                    <h3>Edit Profile</h3>
                </div>
                <p>Update your personal details and profile information.</p>
                <a href="edit_profile.php">Manage</a>
            </div>

            <div class="dashboard-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="card-header">
                    <i class="fas fa-lock"></i>
                    <h3>Change Password</h3>
                </div>
                <p>Secure your account by updating your password regularly.</p>
                <a href="change_password.php">Update</a>
            </div>

            <div class="dashboard-card" data-aos="zoom-in" data-aos-delay="400">
                <div class="card-header">
                    <i class="fas fa-calendar-check"></i>
                    <h3>Appointments</h3>
                </div>
                <p>View and manage your scheduled appointments.</p>
                <a href="view_appointments.php">View</a>
            </div>

            <div class="dashboard-card" data-aos="zoom-in" data-aos-delay="500">
                <div class="card-header">
                    <i class="fas fa-clock"></i>
                    <h3>Block Availability</h3>
                </div>
                <p>Define the time slots when patients can book you.</p>
                <a href="set_availability.php">Set</a>
            </div>

            <div class="dashboard-card" data-aos="zoom-in" data-aos-delay="600">
                <div class="card-header">
                    <i class="fas fa-edit"></i>
                    <h3>Update Availability</h3>
                </div>
                <p>Modify or remove previously set availability slots.</p>
                <a href="update_availability.php">Update</a>
            </div>
        </div>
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