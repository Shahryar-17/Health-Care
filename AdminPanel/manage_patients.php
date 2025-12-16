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
// Check for a session message set by the delete_patient.php file
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); // Clear the message so it doesn't show again
}

// ================= UNIQUE USERNAME FUNCTION =================
/**
 * Generates a unique username by checking the database and
 * appending an incrementing number if the username already exists.
 * @param mysqli $conn The database connection.
 * @param string $base_username The initial username to check.
 * @return string The unique username.
 */
function getUniqueUsername($conn, $base_username) {
    $username = $base_username;
    $counter = 1;

    // Prepare and execute a query to check for username existence
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");

    while (true) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->free_result(); // Release the result set

        if ($count == 0) {
            // Username is unique, we can use it.
            return $username;
        }

        // Username already exists, try again with a number suffix
        $username = $base_username . $counter;
        $counter++;
    }
}


// ================= ADD PATIENT =================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['first_name'])) {
    // Collect form data
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // For login: generate a simple username and a temporary password
    $base_username = strtolower($first_name . $last_name);
    
    // NEW: Use the function to generate a guaranteed unique username
    $username = getUniqueUsername($conn, $base_username);

    $password = 'temp_pass' . rand(100, 999);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Start a transaction to ensure both tables are updated together
    $conn->begin_transaction();

    try {
        // Step 1: Insert into the users table
        $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'patient')");
        $stmt_user->bind_param("ss", $username, $hashed_password);
        $stmt_user->execute();
        $user_id = $conn->insert_id;

        // Step 2: Insert into the patients table
        $stmt_patient = $conn->prepare("INSERT INTO patients (user_id, first_name, last_name, email, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_patient->bind_param("isssss", $user_id, $first_name, $last_name, $email, $phone, $address);
        $stmt_patient->execute();

        // Commit the transaction
        $conn->commit();
        $message = "✅ Patient added successfully! Username: <strong>" . htmlspecialchars($username) . "</strong>, Password: <strong>" . htmlspecialchars($password) . "</strong>";

    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        if ($conn->errno == 1062) {
            // This error is less likely now due to the unique username function,
            // but kept here for potential duplicate emails.
            $message = "⚠️ Error: A user with this username or email already exists.";
        } else {
            $message = "❌ Error: " . $exception->getMessage();
        }
    } finally {
        if (isset($stmt_user)) {
            $stmt_user->close();
        }
        if (isset($stmt_patient)) {
            $stmt_patient->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /*
         * A sleek and professional design with a dark blue-grey color palette.
         * The design is clean and minimalist, preserving the original layout.
         */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0d1117; /* GitHub-style deep background */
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

        /* Table Styling - REVISED */
        .table-custom {
            --bs-table-bg: transparent;
            --bs-table-color: #c9d1d9;
            --bs-table-striped-bg: #1c2128;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #30363d; /* Add border to the whole table */
            border-radius: 0.5rem; /* Rounded corners for the table */
            overflow: hidden; /* Hide overflow to make rounded corners work */
        }

        .table-custom thead th {
            font-weight: 600;
            padding: 1rem 1.5rem;
            background-color: #21262d; /* Slightly different header color */
            border-bottom: 2px solid #30363d;
        }

        .table-custom tbody tr {
            transition: background-color 0.2s ease-in-out;
        }

        .table-custom tbody td {
            padding: 0.75rem 1.5rem;
            border-bottom: 1px solid #2a3036;
        }

        .table-custom tbody tr:hover {
            background-color: #21262d;
            cursor: pointer;
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        /* Form & Button Styling */
        .input-group {
            --bs-input-bg: #0d1117;
            --bs-input-color: #c9d1d9;
            --bs-input-border-color: #30363d;
        }

        .form-control {
            background-color: var(--bs-input-bg);
            color: var(--bs-input-color);
            border: 1px solid var(--bs-input-border-color);
            border-radius: 0.5rem;
            padding: 0.75rem 1.25rem;
            transition: border-color 0.3s;
        }

        .form-select {
            background-color: var(--bs-input-bg);
            color: var(--bs-input-color);
            border: 1px solid var(--bs-input-border-color);
            border-radius: 0.5rem;
            padding: 0.75rem 1.25rem;
            transition: border-color 0.3s;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%238b949e' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        }

        .form-floating>label {
            color: #8b949e;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--bs-input-bg);
            color: var(--bs-input-color);
            border-color: #58a6ff;
            box-shadow: 0 0 0 0.25rem rgba(56, 139, 253, 0.25);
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

        .btn-action {
            font-weight: 600;
            transition: color 0.3s ease;
            background: none;
            border: none;
            padding: 0.25rem 0.5rem;
        }
        .btn-edit {
            color: #58a6ff;
        }
        .btn-edit:hover {
            color: #79c0ff;
        }
        .btn-delete {
            color: #f85149;
        }
        .btn-delete:hover {
            color: #ffa198;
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

        .d-inline {
            display: inline;
        }

        /* Message box style */
        .alert {
            background-color: #1e2d3b;
            color: #9ecbff;
            border-color: #304e6c;
        }

        .alert strong {
            font-weight: 700;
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
        <!-- Add Patient Form -->
        <div class="col-sm-12 col-xl-12">
            <div class="bg-secondary rounded h-100 p-4 card-stylish">
                <h4 class="mb-4">Add New Patient</h4>
                <form action="manage_patients.php" method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" required>
                                <label for="first_name">First Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" required>
                                <label for="last_name">Last Name</label>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                <label for="email">Email</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone" required>
                                <label for="phone">Phone</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="address" name="address" placeholder="Address" required>
                        <label for="address">Address</label>
                    </div>
                    <div class="mt-4 text-center">
                        <button type="submit" class="btn btn-primary btn-stylish">Add Patient</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Existing Patients -->
        <div class="col-sm-12 col-xl-12">
            <div class="bg-secondary rounded h-100 p-4">
                <h3 class="mb-3">Existing Patients</h3>
                <?php
                // Fetch all patients
                $sql_patients = "SELECT id, first_name, last_name, email, phone FROM patients ORDER BY first_name, last_name";
                $result_patients = $conn->query($sql_patients);

                if ($result_patients && $result_patients->num_rows > 0) {
                    echo "<div class='table-responsive'>";
                    echo "<table class='table table-custom table-striped table-hover mt-3'>";
                    echo "<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th class='text-end'>Actions</th></tr></thead>";
                    echo "<tbody>";

                    while ($row = $result_patients->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['first_name']) . " " . htmlspecialchars($row['last_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                        echo "<td class='text-end'>";
                        echo "<a href='edit_patient.php?id=" . htmlspecialchars($row['id']) . "' class='btn-action btn-edit me-3' title='Edit Patient'><i class='fa-solid fa-pen-to-square'></i></a>";

                        // CHANGE: The form action now points to the new delete_patient.php file
                        echo "<form action='delete_patient.php' method='post' class='d-inline' onsubmit='return confirm(\"Are you sure you want to delete this patient?\")'>";
                        echo "<input type='hidden' name='delete_id' value='" . htmlspecialchars($row['id']) . "'>";
                        echo "<button type='submit' class='btn-action btn-delete' title='Delete Patient'><i class='fa-solid fa-trash'></i></button>";
                        echo "</form>";

                        echo "</td>";
                        echo "</tr>";
                    }

                    echo "</tbody>";
                    echo "</table>";
                    echo "</div>";
                } else {
                    echo "<p>No patients found. Add a new patient using the form above.</p>";
                }
                $conn->close();
                ?>

                <div class="btn-back-container">
                    <a href="dashboard.php" class="btn btn-outline-light btn-stylish">⬅ Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
<!-- Font Awesome script to ensure icons load correctly -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
