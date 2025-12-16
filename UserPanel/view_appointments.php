<?php
session_start();
// Include the database connection file
include_once 'includes/db_connect.php';

// Security Check: Make sure the user is a logged-in patient and the necessary session variables are set.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient' || !isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];
$appointments = [];
$message = '';

// Fetch all appointments for the logged-in patient
$stmt = $conn->prepare("SELECT a.id, a.appointment_date, a.appointment_time, a.status, 
                        d.first_name, d.last_name, d.specialty
                        FROM appointments AS a
                        JOIN doctors AS d ON a.doctor_id = d.id
                        WHERE a.patient_id = ?
                        ORDER BY a.appointment_date DESC, a.appointment_time DESC");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
} else {
    $message = "You have no upcoming appointments.";
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Appointments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
        }

        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 5rem !important;
        }

        .appointments-container {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            /* box-shadow: 0 2px 4px rgba(0,0,0,0.1); */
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
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e9e9e9;
        }

        p {
            text-align: center;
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

            /* Hide the table headers on small screens */
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            /* Add some spacing between rows */
            tr {
                border: 1px solid #ccc;
                margin-bottom: 10px;
            }

            /* Format each data cell */
            td {
                border: none;
                border-bottom: 1px solid #eee;
                position: relative;
                padding-left: 50%;
                text-align: right;
                /* Align data to the right */
                white-space: nowrap;
            }

            /* Use pseudo-elements to show the header label on the left */
            td:before {
                content: attr(data-label);
                position: absolute;
                top: 0;
                left: 0;
                width: 50%;
                height: 100%;
                padding-left: 10px;
                white-space: normal;
                text-align: left;
                /* Align label to the left */
                font-weight: bold;
                color: #fff;
                background-color: #a5c422;
                /* This is the background color for the mobile header */
                display: flex;
                align-items: center;
            }
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <div class="appointments-container">
        <h2>My Appointments</h2>

        <?php if (!empty($message)): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if (!empty($appointments)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Doctor Name</th>
                        <th>Specialty</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td data-label="Doctor Name">Dr.
                                <?php echo htmlspecialchars($appointment['first_name']) . " " . htmlspecialchars($appointment['last_name']); ?>
                            </td>
                            <td data-label="Specialty"><?php echo htmlspecialchars($appointment['specialty']); ?></td>
                            <td data-label="Date"><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td data-label="Time"><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td data-label="Status"><?php echo htmlspecialchars(ucfirst($appointment['status'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php include_once 'includes/footer.php'; ?>
</body>

</html>