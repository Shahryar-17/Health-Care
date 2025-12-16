<?php
session_start();
include_once 'includes/db_connect.php';


$message = ''; // Variable to store success or error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password']; // New line for confirmation
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Basic form validation
    if (empty($username) || empty($password) || empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($address)) {
        $message = "All fields are mandatory.";
    } elseif ($password !== $confirm_password) {
        $message = "Error: Passwords do not match.";
    } else {
        // Hash the password for security before storing it in the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Start a transaction for atomicity
        $conn->begin_transaction();

        try {
            // Step 1: Check if username or email already exists
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $check_stmt->bind_param("s", $username);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->num_rows > 0) {
                $message = "The username or email is already in use.";
                $conn->rollback();
            } else {
                $check_stmt = $conn->prepare("SELECT id FROM patients WHERE email = ?");
                $check_stmt->bind_param("s", $email);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();

                if ($check_result->num_rows > 0) {
                    $message = "The username or email is already in use.";
                    $conn->rollback();
                } else {
                    // Step 2: Insert into the users table
                    $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'patient')");
                    $stmt_user->bind_param("ss", $username, $hashed_password);
                    $stmt_user->execute();
                    $user_id = $conn->insert_id; // Get the ID of the newly created user

                    // Step 3: Insert into the patients table
                    $stmt_patient = $conn->prepare("INSERT INTO patients (user_id, first_name, last_name, email, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt_patient->bind_param("isssss", $user_id, $first_name, $last_name, $email, $phone, $address);
                    $stmt_patient->execute();

                    // Commit the transaction if both queries were successful
                    $conn->commit();

                    $message = "Registration successful! You can now log in.";
                    header("Location: login.php?message=" . urlencode($message));
                    exit();
                }
            }
            if (isset($check_stmt))
                $check_stmt->close();
            if (isset($stmt_user))
                $stmt_user->close();
            if (isset($stmt_patient))
                $stmt_patient->close();

        } catch (mysqli_sql_exception $exception) {
            $conn->rollback(); // Rollback the transaction on error
            $message = "Error: " . $exception->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>


    <meta charset="UTF-8">
    <title>Patient Registration</title>
    <style>
        h1.main-heading {
            text-align: center;
            font-size: 4rem;
            font-weight: 600;
            color: #546606ff;
            letter-spacing: 0.5px;
        }

        h1.main-heading span {
            /* Vibrant green gradient text */
            background: linear-gradient(90deg, #a5c422, #d4e157, #7da22f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

            /* 3D shadow for depth */
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.25);

            /* Shimmer animation across the text */
            background-size: 200% 100%;
            animation: shine 3s linear infinite;
        }

        /* Shimmer animation keyframes */
        @keyframes shine {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 200% 50%;
            }
        }
    </style>
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <section id="appointment" data-stellar-background-ratio="3">
        <div class="container">
            <div class="row">

                <div class="col-md-5 col-sm-6">
                    <img src="assests/images/team-image3.jpg" class="img-responsive" alt="">
                </div>

                <div class="col-md-7 col-sm-6">
                    <!-- CONTACT FORM HERE -->
                    <?php if (!empty($message)): ?>
                        <p><?php echo $message; ?></p>
                    <?php endif; ?>
                    <form id="appointment-form" role="form" method="post" action="register.php">

                        <!-- SECTION TITLE -->
                        <div class="section-title wow fadeInUp" data-wow-delay="0.4s">
                            <h1 class="main-heading"><span>Register</span></h1>
                        </div>

                        <div class="col-md-12 col-sm-12">
                            <label for="first_name">First Name:</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required
                                value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">

                            <label for="last_name">Last Name:</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required
                                value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">

                            <label for="username">Username:</label>
                            <input type="text" class="form-control" id="username" name="username" required
                                value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">

                            <label for="email">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

                            <label for="phone">Phone:</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required
                                value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">

                            <label for="address">Address:</label>
                            <textarea id="address" class="form-control" name="address"
                                required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>

                            <label for="password">Password:</label>
                            <input type="password" class="form-control" id="password" name="password" required>

                            <label for="confirm_password">Confirm Password:</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                required>

                            <button type="submit" class="form-control" id="cf-submit" value="Register">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>

</html>

<?php
include 'includes/footer.php';
?>