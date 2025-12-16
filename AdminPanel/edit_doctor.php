<?php
session_start();
include_once 'includes/db_connect.php';

// Security check
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
//     header("Location: ../UserPanel/login.php");
//     exit();
// }

$message = '';
$doctor_data = null;
$doctor_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Handle form submission for updating the doctor's details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_doctor'])) {

    // Make sure we have the doctor's ID and user ID from the form
    $doctor_id_from_form = isset($_POST['doctor_id']) ? (int) $_POST['doctor_id'] : 0;
    $user_id_from_form = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;

    if ($doctor_id_from_form > 0 && $user_id_from_form > 0) {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $specialty = $_POST['specialty'];
        $city_id = $_POST['city_id'];
        $description = $_POST['description'];
        $current_image_url = $_POST['current_image_url'] ?? null;
        $remove_image = isset($_POST['remove_image']);

        $image_url = $current_image_url;

        // Start a transaction to ensure both updates succeed or fail together
        $conn->begin_transaction();

        try {
            // Handle image upload or removal
            if ($remove_image) {
                if ($current_image_url && file_exists($current_image_url)) {
                    unlink($current_image_url);
                }
                $image_url = NULL;
            } elseif (isset($_FILES['doctor_image']) && $_FILES['doctor_image']['error'] == 0) {
                // If a new image is uploaded, delete the old one first
                if ($current_image_url && file_exists($current_image_url)) {
                    unlink($current_image_url);
                }

                $target_dir = "uploads/doctors/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                $file_name = uniqid() . '_' . basename($_FILES['doctor_image']['name']);
                $target_file = $target_dir . $file_name;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                $uploadOk = 1;

                // Check file type and size
                $check = getimagesize($_FILES['doctor_image']['tmp_name']);
                if ($check === false) {
                    $uploadOk = 0;
                }
                if ($_FILES['doctor_image']['size'] > 5000000) {
                    $uploadOk = 0;
                } // 5MB
                if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                    $uploadOk = 0;
                }

                if ($uploadOk == 1) {
                    if (move_uploaded_file($_FILES['doctor_image']['tmp_name'], $target_file)) {
                        $image_url = $target_file;
                    } else {
                        throw new Exception("Error uploading new image.");
                    }
                } else {
                    throw new Exception("Image upload failed due to file type or size error.");
                }
            }

            // Step 1: Update the doctors table
            $sql_doctor_update = "UPDATE doctors SET first_name=?, last_name=?, email=?, phone=?, address=?, specialty=?, city_id=?, description=?, image_url=? WHERE id = ?";
            $stmt_doctor = $conn->prepare($sql_doctor_update);

            if ($stmt_doctor === false) {
                throw new mysqli_sql_exception("Prepare statement for doctors table failed: " . $conn->error);
            }

            $stmt_doctor->bind_param("ssssssissi", $first_name, $last_name, $email, $phone, $address, $specialty, $city_id, $description, $image_url, $doctor_id_from_form);
            $stmt_doctor->execute();
            $stmt_doctor->close();

            // Step 2: Update the users table with the new username only
            $new_username = strtolower($first_name . $last_name);
            $sql_user_update = "UPDATE users SET username=? WHERE id = ?";
            $stmt_user = $conn->prepare($sql_user_update);

            if ($stmt_user === false) {
                throw new mysqli_sql_exception("Prepare statement for users table failed: " . $conn->error);
            }

            $stmt_user->bind_param("si", $new_username, $user_id_from_form);
            $stmt_user->execute();
            $stmt_user->close();

            // Commit the transaction
            $conn->commit();

            $message = "Doctor details and image updated successfully!";
            // Refresh the page to show the new data
            header("Location: edit_doctor.php?id=" . $doctor_id_from_form . "&status=success");
            exit();

        } catch (Exception $exception) {
            // Rollback the transaction on error
            $conn->rollback();
            $message = "Error updating doctor details: " . $exception->getMessage();
        }
    } else {
        $message = "Error: Invalid doctor ID or user ID.";
    }
}

// Fetch the doctor's data if a valid ID is provided
if ($doctor_id > 0) {
    // Fetch the doctor's data AND the user_id from the doctors table
    $stmt = $conn->prepare("SELECT id, user_id, first_name, last_name, email, phone, address, specialty, city_id, description, image_url FROM doctors WHERE id = ?");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $doctor_data = $result->fetch_assoc();
    $stmt->close();
}

// Fetch all cities for the dropdown
$cities_result = $conn->query("SELECT id, name FROM cities ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Doctor</title>
    <style>
        .container-fluid {
            margin: auto;
            padding: 1.5rem;
        }

        .rounded {
            border-radius: 0.5rem;
        }

        .p-4 {
            padding: 1.5rem;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .mb-4 {
            margin-bottom: 1.5rem;
        }

        .form-floating {
            position: relative;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            appearance: none;
            border-radius: 0.25rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .form-floating>label {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            padding: 1rem .75rem;
            pointer-events: none;
            border: 1px solid transparent;
            transform-origin: 0 0;
            transition: opacity .1s ease-in-out, transform .1s ease-in-out;
        }

        .form-floating>.form-control:focus,
        .form-floating>.form-control:not(:placeholder-shown) {
            padding-top: 1.625rem;
            padding-bottom: .625rem;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            transform: scale(.85) translateY(-.5rem) translateX(.15rem);
            opacity: .65;
        }

        .bg-secondary {
            background-color: #f8f9fa;
        }

        .bg-dark {
            background-color: #343a40 !important;
        }

        .text-white {
            color: #fff !important;
        }

        .border-0 {
            border: 0 !important;
        }

        .ps-4 {
            padding-left: 1.5rem !important;
        }

        .pe-4 {
            padding-right: 1.5rem !important;
        }

        .p-3 {
            padding: 1rem !important;
        }

        /* Image styling */
        .image-preview {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .image-preview img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-secondary rounded h-100 p-4">
                    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                        <p style="color: green;">Doctor details and image updated successfully!</p>
                    <?php endif; ?>
                    <?php if (!empty($message)): ?>
                        <p style="color: red;"><?php echo $message; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($doctor_data): ?>
        <form action="edit_doctor.php?id=<?php echo htmlspecialchars($doctor_data['id']); ?>" method="post"
            enctype="multipart/form-data">
            <input type="hidden" name="doctor_id" value="<?php echo htmlspecialchars($doctor_data['id']); ?>">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($doctor_data['user_id']); ?>">
            <input type="hidden" name="current_image_url"
                value="<?php echo htmlspecialchars($doctor_data['image_url']); ?>">

            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h4 class="mb-4">Edit Doctor Details</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="first_name" name="first_name"
                                            placeholder=""
                                            value="<?php echo htmlspecialchars($doctor_data['first_name']); ?>" required>
                                        <label for="first_name">First Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="last_name" name="last_name"
                                            value="<?php echo htmlspecialchars($doctor_data['last_name']); ?>" required>
                                        <label for="last_name">Last Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="<?php echo htmlspecialchars($doctor_data['email']); ?>" required>
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="tel" class="form-control" id="phone" name="phone"
                                            value="<?php echo htmlspecialchars($doctor_data['phone']); ?>" required>
                                        <label for="phone">Phone</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="address" name="address"
                                            value="<?php echo htmlspecialchars($doctor_data['address']); ?>" required>
                                        <label for="address">Address</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="specialty" name="specialty"
                                            value="<?php echo htmlspecialchars($doctor_data['specialty']); ?>" required>
                                        <label for="specialty">Specialty</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select class="form-control bg-dark text-white" id="city_id" name="city_id"
                                            required>
                                            <?php
                                            if ($cities_result && $cities_result->num_rows > 0) {
                                                while ($city_row = $cities_result->fetch_assoc()) {
                                                    $selected = ($city_row['id'] == $doctor_data['city_id']) ? 'selected' : '';
                                                    echo "<option value=\"" . htmlspecialchars($city_row['id']) . "\" $selected>" . htmlspecialchars($city_row['name']) . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <label for="city_id">City</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="description" name="description"
                                            value="<?php echo htmlspecialchars($doctor_data['description']); ?>" required>
                                        <label for="description">Description</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Current Image</label>
                                    <div class="image-preview">
                                        <?php if (!empty($doctor_data['image_url'])): ?>
                                            <img src="<?php echo htmlspecialchars($doctor_data['image_url']); ?>"
                                                alt="Current Doctor Image">
                                        <?php else: ?>
                                            <p>No image uploaded.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="doctor_image" class="form-label">Upload New Image</label>
                                        <input class="form-control bg-dark text-white" type="file" id="doctor_image"
                                            name="doctor_image">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <?php if (!empty($doctor_data['image_url'])): ?>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="remove_image"
                                                id="remove_image">
                                            <label class="form-check-label" for="remove_image">
                                                Remove Current Image
                                            </label>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-12 mt-4 text-center">
                                    <input type="hidden" name="update_doctor" value="1">
                                    <button class="btn btn-primary btn-stylish" type="submit">Update Doctor</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">
                <div class="col-sm-12 col-xl-12">
                    <div class="bg-secondary rounded h-100 p-4">
                        <p>No doctor found with that ID.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-secondary rounded h-100 p-4">
                    <p><a href="manage_doctors.php">Back to Manage Doctors</a></p>
                </div>
            </div>
        </div>
    </div>

    <?php include_once 'includes/footer.php'; ?>
</body>

</html>