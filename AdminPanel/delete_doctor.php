<?php
session_start();
include_once 'includes/db_connect.php';

// Security check
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
//     header("Location: ../UserPanel/login.php");
//     exit();
// }

$message = '';
$doctor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($doctor_id > 0) {
    // We need to delete from the doctors table first
    $stmt_doctor = $conn->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt_doctor->bind_param("i", $doctor_id);
    $stmt_doctor->execute();
    $stmt_doctor->close();
    
    // Now delete the corresponding user from the users table
    // We need to get the user_id first
    $stmt_user_id = $conn->prepare("SELECT user_id FROM doctors WHERE id = ?");
    $stmt_user_id->bind_param("i", $doctor_id);
    $stmt_user_id->execute();
    $result = $stmt_user_id->get_result();
    $user_id = $result->fetch_assoc()['user_id'];
    $stmt_user_id->close();

    $stmt_user = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    $stmt_user->close();

    $message = "Doctor and corresponding user account deleted successfully.";
} else {
    $message = "Invalid doctor ID.";
}

$conn->close();

// Redirect back to the manage doctors page with a message
header("Location: manage_doctors.php?message=" . urlencode($message));
exit();
?>