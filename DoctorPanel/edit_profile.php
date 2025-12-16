<?php
session_start();
include_once 'includes/db_connect.php';

// Security Check: Make sure the user is logged in AND is a doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../UserPanel/login.php");
    exit();
}

$message = '';
$user_id = $_SESSION['user_id'];
$doctor_data = null;

// Fetch the doctor's data using the user_id from the session
$stmt = $conn->prepare("SELECT * FROM doctors WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$doctor_data = $result->fetch_assoc();
$stmt->close();

// Handle form submission for updating the doctor's details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $specialty = $_POST['specialty'];
    $city_id = $_POST['city_id'];
    $description = $_POST['description'];

    // We update the doctor's profile using their user_id from the session
    $stmt = $conn->prepare("UPDATE doctors SET first_name=?, last_name=?, email=?, phone=?, address=?, specialty=?, city_id=?, description=? WHERE user_id = ?");
    $stmt->bind_param("ssssssisi", $first_name, $last_name, $email, $phone, $address, $specialty, $city_id, $description, $user_id);

    if ($stmt->execute()) {
        $message = "Profile updated successfully!";
        // Redirect to prevent form resubmission
        header("Location: edit_profile.php?status=success");
        exit();
    } else {
        $message = "Error updating profile: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all cities for the dropdown
$cities_result = $conn->query("SELECT id, name FROM cities ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Doctor Profile</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- AOS Library -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <style>
    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #1f1f47, #121223);
        margin: 0;
        padding: 0;
        color: #f5f5f5;
    }

    .contain {
        max-width: 800px;
        margin: 3rem auto;
        padding: 2rem;
        background-color: white;
        border-radius: 15px;
        color: #1f1f47;
    }

    h2.title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: #a5c422;
        margin-bottom: 0.6rem;
        text-shadow: 0 3px 10px rgba(127, 90, 240, 0.2);
    }
    
    h2.title span{
        color: #546606ff;
    }

    .message {
        text-align: center;
        font-size: 1rem;
        margin-bottom: 1rem;
    }

    .success {
        color: green;
    }

    .error {
        color: red;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #333;
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"],
    select,
    textarea {
        width: 100%;
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 1.3rem; /* Increased font size again */
        font-family: 'Inter', sans-serif;
        transition: border-color 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="tel"]:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #a5c422;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .submit-button {
        display: block;
        width: 100%;
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(90deg, #a5c422, #a5c422);
        padding: 0.9rem 1.5rem;
        border: none;
        border-radius: 10px;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(127, 90, 240, 0.4);
        cursor: pointer;
    }

    .submit-button:hover {
        background: linear-gradient(90deg, #546606ff, #546606ff);
        box-shadow: 0 6px 16px rgba(127, 90, 240, 0.6);
        color: white;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 1.5rem;
        color: #546606ff;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .back-link:hover {
        color: #a5c422;
    }
</style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <div class="contain" data-aos="fade-up">
        <h2 class="title"><span>Edit</span> Your Profile</h2>
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <p class="message success">Profile updated successfully!</p>
        <?php endif; ?>
        <?php if (!empty($message)): ?>
            <p class="message error"><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if ($doctor_data): ?>
        <form action="edit_profile.php" method="post">
            <div class="form-group">
                <label for="first_name">First Name:</label>
                <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($doctor_data['first_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="last_name">Last Name:</label>
                <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($doctor_data['last_name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($doctor_data['email']); ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($doctor_data['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" required><?php echo htmlspecialchars($doctor_data['address']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="specialty">Specialty:</label>
                <input type="text" id="specialty" name="specialty" value="<?php echo htmlspecialchars($doctor_data['specialty']); ?>" required>
            </div>

            <div class="form-group">
                <label for="city_id">City:</label>
                <select id="city_id" name="city_id" required>
                    <?php
                    if ($cities_result && $cities_result->num_rows > 0) {
                        while ($city_row = $cities_result->fetch_assoc()) {
                            $selected = ($city_row['id'] == $doctor_data['city_id']) ? 'selected' : '';
                            echo "<option value=\"" . htmlspecialchars($city_row['id']) . "\" $selected>" . htmlspecialchars($city_row['name']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($doctor_data['description']); ?></textarea>
            </div>

            <input type="hidden" name="update_profile" value="1">
            <input type="submit" value="Update Profile" class="submit-button">
        </form>
        <?php else: ?>
            <p>Your profile could not be found.</p>
        <?php endif; ?>

        <a href="dashboard.php" class="back-link">Back to Dashboard</a>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });
    </script>
</body>
</html>
