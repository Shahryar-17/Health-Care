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
$patient = null;
$patient_id = null;

// ================= FETCH PATIENT DATA FOR EDITING =================
if (isset($_GET['id'])) {
    $patient_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT id, user_id, first_name, last_name, email, phone, address FROM patients WHERE id = ?");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
    } else {
        $message = "❌ Error: Patient not found.";
        header("Location: manage_patients.php?message=" . urlencode($message));
        exit();
    }
    $stmt->close();
}

// ================= UPDATE PATIENT DATA =================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['patient_id'])) {
    $patient_id = intval($_POST['patient_id']);
    $user_id = intval($_POST['user_id']); // Assuming user_id is passed from the form
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Start a transaction for a robust update
    $conn->begin_transaction();

    try {
        // Step 1: Update the patients table
        $stmt_patient = $conn->prepare("UPDATE patients SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
        $stmt_patient->bind_param("sssssi", $first_name, $last_name, $email, $phone, $address, $patient_id);
        $stmt_patient->execute();

        // Step 2: Update the users table to keep the email in sync.
        $stmt_user = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
        $stmt_user->bind_param("si", $email, $user_id);
        $stmt_user->execute();
        
        $conn->commit();
        $message = "✅ Patient details updated successfully!";

        // Refetch the patient data to show the updated values on the form
        $stmt_refetch = $conn->prepare("SELECT id, user_id, first_name, last_name, email, phone, address FROM patients WHERE id = ?");
        $stmt_refetch->bind_param("i", $patient_id);
        $stmt_refetch->execute();
        $result_refetch = $stmt_refetch->get_result();
        $patient = $result_refetch->fetch_assoc();
        $stmt_refetch->close();
        
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        $message = "❌ Error: " . $exception->getMessage();
    } finally {
        if (isset($stmt_patient)) {
            $stmt_patient->close();
        }
        if (isset($stmt_user)) {
            $stmt_user->close();
        }
    }
}

// Check for messages from redirects
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}

// Redirect back if no ID is provided in GET or POST
if (!$patient && !isset($_POST['patient_id'])) {
    $message = "❌ Error: No patient ID provided.";
    header("Location: manage_patients.php?message=" . urlencode($message));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0d1117;
            color: #c9d1d9;
        }

        .card-stylish {
            background-color: #161b22 !important;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            padding: 2.5rem;
            transition: box-shadow 0.3s ease;
            border: 1px solid #30363d;
        }

        .card-stylish:hover {
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.5);
        }

        h3, h4 {
            color: #f0f6fc;
            font-weight: 500;
        }

        .btn-stylish {
            border-radius: 0.5rem;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary.btn-stylish {
            background-color: #238636;
            border-color: #238636;
        }

        .btn-primary.btn-stylish:hover {
            background-color: #2ea043;
            border-color: #2ea043;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(46, 160, 67, 0.2);
        }
        
        .btn-outline-light.btn-stylish {
            background-color: transparent;
            color: #f0f6fc;
            border: 1px solid #30363d;
        }
        .btn-outline-light.btn-stylish:hover {
            background-color: #30363d;
            border-color: #8b949e;
            color: #f0f6fc;
            transform: translateY(-2px);
        }
        .btn-back-container {
            margin-top: 1.5rem;
            text-align: center;
        }

        .alert {
            background-color: #1e2d3b;
            color: #9ecbff;
            border-color: #304e6c;
        }
    </style>
</head>
<body>

<?php include_once 'includes/header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-secondary rounded h-100 p-4 card-stylish">
                <h4 class="mb-4">Edit Patient: <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></h4>
                <form action="edit_patient.php" method="post">
                    <input type="hidden" name="patient_id" value="<?php echo htmlspecialchars($patient['id']); ?>">
                    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($patient['user_id']); ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" value="<?php echo htmlspecialchars($patient['first_name']); ?>" required>
                                <label for="first_name">First Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" value="<?php echo htmlspecialchars($patient['last_name']); ?>" required>
                                <label for="last_name">Last Name</label>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($patient['email']); ?>" required>
                                <label for="email">Email</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone" value="<?php echo htmlspecialchars($patient['phone']); ?>" required>
                                <label for="phone">Phone</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="address" name="address" placeholder="Address" value="<?php echo htmlspecialchars($patient['address']); ?>" required>
                        <label for="address">Address</label>
                    </div>

                    <div class="mt-4 text-center d-flex justify-content-between">
                        <a href="manage_patients.php" class="btn btn-outline-light btn-stylish">Back to Patient List</a>
                        <button type="submit" class="btn btn-primary btn-stylish">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
