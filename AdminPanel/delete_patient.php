<?php
session_start();
include_once 'includes/db_connect.php';

// Optional: Restrict to admins only
/*
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    header("Location: ../UserPanel/login.php");
    exit();
}
*/

$message = '';

// Check if the request method is POST and a patient ID is provided
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    // Start a transaction to ensure both user and patient records are deleted atomically.
    $conn->begin_transaction();

    try {
        // Step 1: First, get the user_id associated with the patient.
        $stmt_get_user_id = $conn->prepare("SELECT user_id FROM patients WHERE id = ?");
        $stmt_get_user_id->bind_param("i", $delete_id);
        $stmt_get_user_id->execute();
        $result = $stmt_get_user_id->get_result();
        $patient_data = $result->fetch_assoc();

        if ($patient_data) {
            $user_id_to_delete = $patient_data['user_id'];

            // Step 2: Delete from the patients table.
            $stmt_patient_delete = $conn->prepare("DELETE FROM patients WHERE id = ?");
            $stmt_patient_delete->bind_param("i", $delete_id);
            $stmt_patient_delete->execute();

            // Step 3: Delete from the users table.
            $stmt_user_delete = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt_user_delete->bind_param("i", $user_id_to_delete);
            $stmt_user_delete->execute();

            // Commit the transaction if all queries were successful.
            $conn->commit();
            $message = "✅ Patient deleted successfully.";
        } else {
            // Rollback if the patient was not found.
            $conn->rollback();
            $message = "⚠️ Error: Patient not found.";
        }

    } catch (mysqli_sql_exception $exception) {
        // Rollback on any error.
        $conn->rollback();
        $message = "❌ Error: " . $exception->getMessage();
    } finally {
        if (isset($stmt_get_user_id)) {
            $stmt_get_user_id->close();
        }
        if (isset($stmt_patient_delete)) {
            $stmt_patient_delete->close();
        }
        if (isset($stmt_user_delete)) {
            $stmt_user_delete->close();
        }
        $conn->close();
    }
} else {
    $message = "⚠️ Error: Invalid request.";
}

// Store the message in the session to display on the next page
$_SESSION['message'] = $message;

// Redirect back to the manage_patients page
header("Location: manage_patients.php");
exit();
?>
