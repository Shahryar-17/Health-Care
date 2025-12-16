<?php
session_start();
// Include the database connection file
include_once 'includes/db_connect.php';

// Security Check: Make sure the user is a logged-in doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../UserPanel/login.php");
    exit();
}

// Correctly fetch the doctor_id from the database using the user_id from the session
// This resolves the "Undefined array key" warning
$user_id = $_SESSION['user_id'];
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

$appointments = [];
$message = '';

// Check if doctor_id was successfully retrieved
if ($doctor_id) {
    // Fetch all appointments for the logged-in doctor
    $stmt = $conn->prepare("SELECT a.id, a.appointment_date, a.appointment_time, a.status, 
                            p.first_name, p.last_name
                            FROM appointments AS a
                            JOIN patients AS p ON a.patient_id = p.id
                            WHERE a.doctor_id = ?
                            ORDER BY a.appointment_date DESC, a.appointment_time DESC");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
    } else {
        $message = "You have no appointments scheduled.";
    }
    $stmt->close();
} else {
    $message = "Doctor profile not found.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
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

        .appointments-container {
            max-width: 900px;
            margin: 20px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            /* box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            text-align: left;
            padding: 12px 15px !important;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #a5c422;
            color: #fff;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: #e9eff2;
            transition: background-color 0.3s ease;
        }

        p {
            text-align: center;
            color: #6c757d;
            font-size: 1.1rem;
        }

        a {
            color: #3498db;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (min-width: 600px) {

            th,
            td {
                text-align: center !important;
            }
        }

        /* Responsive Styles for Mobile */
        @media (max-width: 600px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            tr {
                border: 1px solid #e9ecef;
                margin-bottom: 15px;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            td {
                border: none;
                position: relative;
                padding: 15px 10px 15px 50%;
                text-align: right;
                white-space: nowrap;
                border-bottom: 1px solid #e9ecef;
            }

            td:last-child {
                border-bottom: none;
            }

            td:before {
                content: attr(data-label);
                position: absolute;
                top: 0;
                left: 0;
                width: 50%;
                height: 100%;
                padding: 15px 10px;
                white-space: normal;
                text-align: left;
                font-weight: bold;
                color: #fff;
                background-color: #34495e;
                display: flex;
                align-items: center;
                box-sizing: border-box;
            }
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <div class="appointments-container">
        <h2 class="title"><span>My</span> Appointments</h2>

        <?php if (!empty($message)): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if (!empty($appointments)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td data-label="Patient Name">
                                <?php echo htmlspecialchars($appointment['first_name']) . " " . htmlspecialchars($appointment['last_name']); ?>
                            </td>
                            <td data-label="Date"><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td data-label="Time"><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td data-label="Status"><?php echo htmlspecialchars(ucfirst($appointment['status'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>

    <?php include_once 'includes/footer.php'; ?>
</body>

</html>