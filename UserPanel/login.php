<?php
// Set the session cookie path to the root directory before starting the session.
// This is crucial for making the session work across all directories.
session_set_cookie_params(['path' => '/']);
session_start();

// Check for a logged-in user to prevent redirecting to the login page again.
if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['role']) {
        case 'administrator':
            header("Location: ../AdminPanel/dashboard.php");
            break;
        case 'doctor':
            header("Location: ../DoctorPanel/dashboard.php");
            break;
        case 'patient':
            header("Location: index.php");
            break;
    }
    exit();
}

include_once 'includes/db_connect.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use a prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $hashed_password = $user['password'];

        // Verify the password
        if (password_verify($password, $hashed_password)) {
            // Password is correct, set the session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $username;

            // Get the correct patient ID from the patients table
            if ($_SESSION['role'] === 'patient') {
                $patient_id_stmt = $conn->prepare("SELECT id FROM patients WHERE user_id = ?");
                $patient_id_stmt->bind_param("i", $_SESSION['user_id']);
                $patient_id_stmt->execute();
                $patient_id_result = $patient_id_stmt->get_result();
                if ($patient_id_result->num_rows > 0) {
                    $patient_data = $patient_id_result->fetch_assoc();
                    $_SESSION['patient_id'] = $patient_data['id'];
                }
                $patient_id_stmt->close();
            }

            // Redirect based on user role
            switch ($user['role']) {
                case 'administrator':
                    header("Location: ../AdminPanel/dashboard.php");
                    break;
                case 'doctor':
                    header("Location: ../DoctorPanel/dashboard.php");
                    break;
                case 'patient':
                    header("Location: index.php");
                    break;
            }
            exit();
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "No user found with that username.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <section id="appointment" data-stellar-background-ratio="3">
        <div class="container">
            <div class="row">
                <div class="col-md-5 col-sm-6">
                    <img src="assests/images/news-image1.jpg" class="img-responsive" alt="">
                </div>
                <div class="col-md-7 col-sm-6">
                    <?php if (!empty($message)): ?>
                        <p style="color: red;"><?php echo $message; ?></p>
                    <?php endif; ?>
                    <form id="appointment-form" role="form" method="post" action="login.php">
                        <div class="section-title wow fadeInUp" data-wow-delay="0.4s">
                            <h2 class="text-center">Login</h2>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <label for="username">Username:</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                            <label for="password">Password:</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button type="submit" class="form-control" id="cf-submit" value="Login">Login</button>
                            <p>Don't have an account? <a href="register.php">Register here</a></p>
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
