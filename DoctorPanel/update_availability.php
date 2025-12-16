<?php
// Start the session to access user data
session_start();

// Include the database connection file
include_once 'includes/db_connect.php';

// --- Security Check: Ensure the user is a logged-in doctor ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    // If not a doctor, redirect them to the login page
    header("Location: ../UserPanel/login.php");
    exit();
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];
$message = '';
$message_type = ''; // Will be 'success' or 'error'

// Initialize a variable to hold the availability data if a slot is being edited
$availability_to_edit = null;

// Fetch the doctor's ID from the database using the user's ID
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

// --- Handle Form Submissions ---

// Handle the deletion of an availability slot
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_availability']) && $doctor_id) {
    // Get the ID of the availability slot to be deleted
    $availability_id_to_delete = (int)$_POST['availability_id'];
    
    // Security check: Verify that the availability slot belongs to the logged-in doctor
    $stmt_check = $conn->prepare("SELECT id FROM doctor_availability WHERE id = ? AND doctor_id = ?");
    $stmt_check->bind_param("ii", $availability_id_to_delete, $doctor_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // If the slot belongs to the doctor, proceed with deletion
        $stmt_delete = $conn->prepare("DELETE FROM doctor_availability WHERE id = ?");
        $stmt_delete->bind_param("i", $availability_id_to_delete);
        if ($stmt_delete->execute()) {
            $message = "Availability slot deleted successfully!";
            $message_type = 'success';
        } else {
            $message = "Error deleting availability slot: " . $conn->error;
            $message_type = 'error';
        }
        $stmt_delete->close();
    } else {
        $message = "Error: You do not have permission to delete this availability slot.";
        $message_type = 'error';
    }
    $stmt_check->close();
}

// Handle the update of an availability slot
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_availability']) && $doctor_id) {
    // Get the updated data from the form
    $availability_id_to_update = (int)$_POST['availability_id'];
    $availability_date = $_POST['availability_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    // Calculate the day of the week based on the new date
    $day_of_week = date('l', strtotime($availability_date));

    // Validate inputs
    if (empty($availability_date) || empty($start_time) || empty($end_time)) {
        $message = "Please fill in all the required fields.";
        $message_type = 'error';
    } elseif ($start_time >= $end_time) {
        $message = "End time must be after start time.";
        $message_type = 'error';
    } else {
        // Security check before updating: Ensure the slot belongs to the doctor
        $stmt_check = $conn->prepare("SELECT id FROM doctor_availability WHERE id = ? AND doctor_id = ?");
        $stmt_check->bind_param("ii", $availability_id_to_update, $doctor_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            // If authorized, update the availability slot in the database
            $stmt_update = $conn->prepare("UPDATE doctor_availability SET availability_date = ?, day_of_week = ?, start_time = ?, end_time = ? WHERE id = ?");
            $stmt_update->bind_param("ssssi", $availability_date, $day_of_week, $start_time, $end_time, $availability_id_to_update);
            
            if ($stmt_update->execute()) {
                $message = "Availability slot updated successfully!";
                $message_type = 'success';
            } else {
                $message = "Error updating availability: " . $conn->error;
                $message_type = 'error';
            }
            $stmt_update->close();
        } else {
            $message = "Error: You do not have permission to edit this availability slot.";
            $message_type = 'error';
        }
        $stmt_check->close();
    }
}

// --- Fetch Data for Display ---

// If an 'id' is passed in the URL, fetch that specific slot for editing
if (isset($_GET['id']) && $doctor_id) {
    $id_to_edit = (int)$_GET['id'];
    $stmt_edit = $conn->prepare("SELECT id, availability_date, start_time, end_time FROM doctor_availability WHERE id = ? AND doctor_id = ?");
    $stmt_edit->bind_param("ii", $id_to_edit, $doctor_id);
    $stmt_edit->execute();
    $result_edit = $stmt_edit->get_result();
    if ($result_edit->num_rows > 0) {
        $availability_to_edit = $result_edit->fetch_assoc();
    }
    $stmt_edit->close();
}

// Fetch all existing availability for the current doctor to display in a list
$existing_availabilities = [];
if ($doctor_id) {
    $stmt_fetch = $conn->prepare("SELECT id, availability_date, day_of_week, start_time, end_time FROM doctor_availability WHERE doctor_id = ? ORDER BY availability_date, start_time");
    $stmt_fetch->bind_param("i", $doctor_id);
    $stmt_fetch->execute();
    $result_fetch = $stmt_fetch->get_result();
    while ($row = $result_fetch->fetch_assoc()) {
        $existing_availabilities[] = $row;
    }
    $stmt_fetch->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Your Availability</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f9;
            color: #333;
            margin: 0;
        }
        .contain {
            max-width: 1000px;
            margin: 20px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
        }
        .contain h3{
            font-size: 2rem;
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
        .message {
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .availability-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .availability-table th, .availability-table td {
            text-align: left;
            padding: 12px 15px !important;
            border-bottom: 1px solid #ddd;
        }
        .availability-table th {
            background-color: #a5c422;
            color: #fff;
            text-transform: uppercase;
        }
        .availability-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .availability-table tr:hover {
            background-color: #ddd;
        }
        .btn-group {
            display: flex;
            gap: 5px;
            justify-content: center;
            align-items: center;
        }
        .btn-group form {
            display: inline-block;
        }
        .edit-btn, .delete-btn {
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            min-width: 80px;
            text-align: center;
            box-sizing: border-box;
        }
        .edit-btn {
            background-color: #a5c422;
            display: inline-block; /* Added this to ensure min-width works on the anchor tag */
        }
        .edit-btn:hover {
            background-color: #546606ff;
            color: white;
        }
        .delete-btn {
            background-color: #e74c3c;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }
        .edit-form {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .edit-form label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        .edit-form input[type="date"],
        .edit-form input[type="time"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .edit-form button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #a5c422;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .edit-form button:hover {
            background-color: #546606ff;
        }
        @media (min-width: 600px) {
            th,
            td {
                text-align: center !important;
            }
        }
    </style>
</head>
<body>
    <?php include_once 'includes/header.php'; ?>

    <div class="contain">
        <h2 class="title"><span>Manage</span> Your Availability</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($availability_to_edit): ?>
            <div class="edit-form">
                <h3>Edit Availability for <?php echo htmlspecialchars($availability_to_edit['availability_date']); ?></h3>
                <form action="update_availability.php" method="post">
                    <input type="hidden" name="availability_id" value="<?php echo htmlspecialchars($availability_to_edit['id']); ?>">
                    
                    <label for="availability_date">Date:</label>
                    <input type="date" id="availability_date" name="availability_date" value="<?php echo htmlspecialchars($availability_to_edit['availability_date']); ?>" required>

                    <label for="start_time">Start Time:</label>
                    <input type="time" id="start_time" name="start_time" value="<?php echo htmlspecialchars($availability_to_edit['start_time']); ?>" required>

                    <label for="end_time">End Time:</label>
                    <input type="time" id="end_time" name="end_time" value="<?php echo htmlspecialchars($availability_to_edit['end_time']); ?>" required>
                    
                    <button type="submit" name="update_availability">Update Availability</button>
                    <p style="text-align: center; margin-top: 10px;"><a href="update_availability.php">Cancel Edit</a></p>
                </form>
            </div>
            <hr>
        <?php endif; ?>

        <h3>Your Existing Blocked Days</h3>
        <?php if (count($existing_availabilities) > 0): ?>
            <table class="availability-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($existing_availabilities as $availability): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($availability['availability_date']); ?></td>
                            <td><?php echo htmlspecialchars($availability['day_of_week']); ?></td>
                            <td><?php echo htmlspecialchars(date('h:i A', strtotime($availability['start_time']))) . ' - ' . htmlspecialchars(date('h:i A', strtotime($availability['end_time']))); ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="update_availability.php?id=<?php echo htmlspecialchars($availability['id']); ?>" class="edit-btn">Edit</a>
                                    <form action="update_availability.php" method="post" onsubmit="return confirm('Are you sure you want to delete this availability? This cannot be undone.');">
                                        <input type="hidden" name="availability_id" value="<?php echo htmlspecialchars($availability['id']); ?>">
                                        <button type="submit" name="delete_availability" class="delete-btn">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center;">No blocked days</p>
        <?php endif; ?>

        <p style="text-align: center; margin-top: 20px;"><a href="set_availability.php">Block Availability</a> | <a href="dashboard.php">Back to Dashboard</a></p>
    </div>

    <?php include_once 'includes/footer.php'; ?>
</body>
</html>
