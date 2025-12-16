<?php
session_start();
// Include your database connection file and header/footer
include_once 'includes/db_connect.php';

// Security Check: Make sure the user is an administrator
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
//     header("Location: ../UserPanel/login.php");
//     exit();
// }

$message = '';
$image_url = NULL;

// Handle form submission to add a new doctor
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $specialty = $_POST['specialty'];
    $city_id = $_POST['city_id'];
    $description = $_POST['description'];

    // Handle image upload
    if (isset($_FILES['doctor_image']) && $_FILES['doctor_image']['error'] == 0) {
        $target_dir = "uploads/doctors/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = uniqid() . '_' . basename($_FILES['doctor_image']['name']);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $uploadOk = 1;

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES['doctor_image']['tmp_name']);
        if ($check === false) {
            $message = "Error: File is not an image.";
            $uploadOk = 0;
        }

        // Check file size
        if ($_FILES['doctor_image']['size'] > 5000000) { // 5MB
            $message = "Error: Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $message = "Error: Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            $message = "Error: Your file was not uploaded.";
        } else {
            if (move_uploaded_file($_FILES['doctor_image']['tmp_name'], $target_file)) {
                // Set the URL for the image
                $image_url = $target_file;
            } else {
                $message = "Error: There was an error uploading your file.";
            }
        }
    }

    // For login: generate a simple username and a temporary password
    // You can use a more robust method later
    $username = strtolower($first_name . $last_name);
    $password = 'doctor123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Start a transaction to ensure both tables are updated together
    $conn->begin_transaction();

    try {
        // Step 1: Insert into the users table
        $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'doctor')");
        $stmt_user->bind_param("ss", $username, $hashed_password);
        $stmt_user->execute();
        $user_id = $conn->insert_id; // Get the ID of the newly created user

        // Step 2: Insert into the doctors table
        $stmt_doctor = $conn->prepare("INSERT INTO doctors (user_id, first_name, last_name, email, phone, address, specialty, city_id, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt_doctor->bind_param("issssssiss", $user_id, $first_name, $last_name, $email, $phone, $address, $specialty, $city_id, $description, $image_url);
        $stmt_doctor->execute();

        // Commit the transaction if both queries were successful
        $conn->commit();
        $message = "Doctor added successfully! Username: **" . htmlspecialchars($username) . "**, Password: **" . htmlspecialchars($password) . "**";

    } catch (mysqli_sql_exception $exception) {
        $conn->rollback(); // Rollback the transaction on error
        $message = "Error: " . $exception->getMessage();
        // Check for duplicate username or email errors
        if ($conn->errno == 1062) {
            $message = "Error: A user with this username or email already exists.";
        }
    }

    $stmt_user->close();
    $stmt_doctor->close();
}

// Fetch all cities from the database to populate the dropdown menu
$cities_result = $conn->query("SELECT id, name FROM cities ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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

        /* Existing table styles */
        td {
            border: 4px solid black;
            text-align: center;
            color: white;
            padding: 8px;
            /* Added some padding for better spacing */
        }

        th {
            border: 4px solid black;
            text-align: center;
            background-color: red;
            color: black;
            padding: .5rem 0rem;
        }

        /* Responsive styles for the table */
        @media screen and (max-width: 768px) {
            .table-responsive table {
                width: 100%;
                border-collapse: collapse;
            }

            .table-responsive thead {
                display: none;
                /* Hide table headers on mobile */
            }

            .table-responsive tr {
                display: block;
                /* Each row becomes a block element */
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 5px;
                background-color: #2c2f33;
                /* Darker background for the row block */
            }

            /* Updated the td styles for better mobile layout */
            .table-responsive td {
                display: flex;
                flex-direction: row;
                /* Make the content and label align horizontally */
                justify-content: space-between;
                align-items: center;
                text-align: left;
                border-bottom: 1px solid #ddd;
                padding: 10px;
                word-break: break-word;
            }

            .table-responsive td:last-child {
                border-bottom: none;
            }

            .table-responsive td::before {
                content: attr(data-label);
                font-weight: bold;
                color: white;
                flex-basis: 30%;
                /* Give the label a fixed width */
                min-width: 100px;
                /* Ensure labels don't get too small */
            }

            /* New style to group and space the action buttons */
            .table-responsive td .button-group {
                display: flex;
                gap: 1rem;
            }

            /* Added a class to the td with email to ensure it can wrap */
            .table-responsive td.email-cell {
                word-break: break-all;
            }
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <?php if (!empty($message)): ?>
    <p><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="manage_doctors.php" method="post" enctype="multipart/form-data">
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">
                <div class="col-sm-12 col-xl-12">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h4 class="mb-4">Add new doctor</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        placeholder="" required>
                                    <label for="first_name">First Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        placeholder="" required>
                                    <label for="last_name">Last Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control" id="email" name="email" placeholder=""
                                        required>
                                    <label for="email">Email</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder=""
                                        required>
                                    <label for="phone">Phone</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="address" name="address" placeholder=""
                                        required>
                                    <label for="address">Address</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="specialty" name="specialty"
                                        placeholder="" required>
                                    <label for="specialty">Specialty</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select placeholder="" id="city_id" class="form-control bg-dark" name="city_id"
                                        required>
                                        <?php
                                        // Populate the dropdown with cities from the database
                                        if ($cities_result && $cities_result->num_rows > 0) {
                                            while ($city_row = $cities_result->fetch_assoc()) {
                                                echo "<option value=\"" . htmlspecialchars($city_row['id']) . "\">" . htmlspecialchars($city_row['name']) . "</option>";
                                            }
                                        } else {
                                            echo "<option value=\"\">No cities found</option>";
                                        }
                                        ?>
                                    </select>
                                    <label for="city_id">City</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="description" name="description"
                                        placeholder="" required>
                                    <label for="description">Description</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="file" class="form-control" id="doctor_image" name="doctor_image">
                                    <label for="doctor_image">Doctor Image</label>
                                </div>
                            </div>
                            <div class="mt-4 text-center">
                                <input class="btn btn-primary btn-stylish" type="submit" value="Add Doctor">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-xl-12">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h3>Existing Doctors</h3>
                        <?php
                        // Fetch all doctors along with their city names
                        $sql_doctors = "SELECT d.id, d.first_name, d.last_name, d.email, d.phone, d.specialty, d.image_url, c.name AS city_name
                                 FROM doctors AS d
                                 JOIN cities AS c ON d.city_id = c.id
                                 ORDER BY d.first_name, d.last_name";
                        $result_doctors = $conn->query($sql_doctors);

                        if ($result_doctors->num_rows > 0) {
                            echo "<div class='table-responsive'>"; // Added responsive wrapper
                            echo "<table class='col-xl-12 mb-5 mt-5' border='1' cellpadding='5' cellspacing='0'>";
                            echo "<thead><tr><th>Image</th><th>Name</th><th>Specialty</th><th>City</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>";
                            echo "<tbody>";

                            while ($row = $result_doctors->fetch_assoc()) {
                                echo "<tr>";
                                // New table cell to display the image
                                echo "<td data-label='Image'>";
                                if ($row['image_url']) {
                                    echo "<img src='" . htmlspecialchars($row['image_url']) . "' alt='Doctor Image' style='width: 75px; height: 75px; border-radius: 50%; object-fit: cover;'>";
                                } else {
                                    echo "No Image";
                                }
                                echo "</td>";

                                // Added data-label attribute to each td
                                echo "<td data-label='Name'>" . htmlspecialchars($row['first_name']) . " " . htmlspecialchars($row['last_name']) . "</td>";
                                echo "<td data-label='Specialty'>" . htmlspecialchars($row['specialty']) . "</td>";
                                echo "<td data-label='City'>" . htmlspecialchars($row['city_name']) . "</td>";
                                echo "<td data-label='Email' class='email-cell'>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td data-label='Phone'>" . htmlspecialchars($row['phone']) . "</td>";
                                // Updated the 'Actions' td to use a button group for better mobile alignment
                                echo "<td data-label='Actions'>";
                                echo "<div class='button-group'>";
                                echo "<a href='edit_doctor.php?id=" . htmlspecialchars($row['id']) . "' class='btn-action btn-edit' title='Edit Patient'><i class='fa-solid fa-pen-to-square'></i></a>";
                                // Replaced alert() with a simple confirm for now, but a custom modal is recommended
                                echo "<a href='delete_doctor.php?id=" . htmlspecialchars($row['id']) . "' onclick='return confirm(\"Are you sure you want to delete this doctor?\");' class='btn-action btn-delete'><i class='fa-solid fa-trash'></i></a>";
                                echo "</div>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            echo "</tbody>";
                            echo "</table>";
                            echo "</div>"; // End of responsive wrapper
                        } else {
                            echo "<p>No doctors found.</p>";
                        }
                        ?>

                        <p><a href="dashboard.php">Go back to Dashboard</a></p>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <?php include_once 'includes/footer.php'; ?>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

</html>