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
$disease_to_edit = null;

// Handle GET request to fetch a disease for editing
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM diseases WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $disease_to_edit = $result->fetch_assoc();
    }
    $stmt->close();
}

// Handle form submission to add or update a disease
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_disease'])) {
    // Collect form data
    $id = $_POST['id'] ?? null;
    $disease_name = $_POST['disease_name'];
    $description = $_POST['description'];
    $prevention_tips = $_POST['prevention_tips'];
    $treatment_cures = $_POST['treatment_cures'];
    
    // Initialize image_url variable.
    // For an update, we first assume the old image will be kept.
    // If a new image is uploaded, this will be overwritten later.
    $image_url = null;
    
    if ($id) {
        // For an update, we must fetch the existing image URL from the database
        // so it doesn't get set to NULL if no new image is uploaded.
        $stmt_fetch_img = $conn->prepare("SELECT image_url FROM diseases WHERE id = ?");
        $stmt_fetch_img->bind_param("i", $id);
        $stmt_fetch_img->execute();
        $result_fetch_img = $stmt_fetch_img->get_result();
        if ($result_fetch_img->num_rows > 0) {
            $row_fetch_img = $result_fetch_img->fetch_assoc();
            $image_url = $row_fetch_img['image_url'];
        }
        $stmt_fetch_img->close();
    }

    // Handle image upload. This section will only run if a new file is selected.
    if (isset($_FILES['disease_image']) && $_FILES['disease_image']['error'] == 0) {
        $uploadDir = 'uploads/diseases/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileExt = pathinfo($_FILES['disease_image']['name'], PATHINFO_EXTENSION);
        $newFileName = uniqid('disease_', true) . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;

        if (move_uploaded_file($_FILES['disease_image']['tmp_name'], $uploadPath)) {
            // Delete the old image file if it exists and a new one is uploaded
            if ($id && !empty($image_url) && file_exists($uploadDir . $image_url)) {
                unlink($uploadDir . $image_url);
            }
            // Update the image_url to the new file name
            $image_url = $newFileName;
        } else {
            $message = "Error uploading image.";
        }
    }

    // Start a transaction
    $conn->begin_transaction();

    try {
        if ($id) {
            // Update an existing disease
            $stmt = $conn->prepare("UPDATE diseases SET disease_name=?, description=?, prevention_tips=?, treatment_cures=?, image_url=? WHERE id=?");
            $stmt->bind_param("sssssi", $disease_name, $description, $prevention_tips, $treatment_cures, $image_url, $id);
        } else {
            // Add a new disease
            $stmt = $conn->prepare("INSERT INTO diseases (disease_name, description, prevention_tips, treatment_cures, image_url) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $disease_name, $description, $prevention_tips, $treatment_cures, $image_url);
        }
        $stmt->execute();

        // Commit the transaction
        $conn->commit();
        $message = "Disease saved successfully!";
        // Reset edit form after saving
        $disease_to_edit = null;
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback(); // Rollback on error
        $message = "Error: " . $exception->getMessage();
    }
    if (isset($stmt)) $stmt->close();
}

// Handle GET request to delete a disease
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // First, get the image URL to delete the file
    $stmt = $conn->prepare("SELECT image_url FROM diseases WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $image_url_to_delete = $row['image_url'];
    $stmt->close();

    // Now delete the database entry
    $stmt = $conn->prepare("DELETE FROM diseases WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        // Delete the image file from the server
        if ($image_url_to_delete && file_exists('uploads/diseases/' . $image_url_to_delete)) {
            unlink('uploads/diseases/' . $image_url_to_delete);
        }
        $message = "Disease deleted successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all diseases to display in the table
$diseases_result = $conn->query("SELECT id, disease_name, image_url FROM diseases ORDER BY disease_name");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Manage Diseases</title>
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
            }

            .table-responsive tr {
                display: block;
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 5px;
                background-color: #2c2f33;
            }

            .table-responsive td {
                display: flex;
                flex-direction: row;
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
                min-width: 100px;
            }

            /* New style to group and space the action buttons */
            .table-responsive td .button-group {
                display: flex;
                gap: 1rem;
            }
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 10;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color: #2c2f33;
            margin: auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 400px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
        }
        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        .modal-content button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .modal-content #confirmDeleteBtn {
            background-color: #f85149;
            color: white;
        }
        .modal-content #confirmDeleteBtn:hover {
            background-color: #ffa198;
        }
        .modal-content #cancelDeleteBtn {
            background-color: #555;
            color: white;
        }
        .modal-content #cancelDeleteBtn:hover {
            background-color: #777;
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-secondary rounded h-100 p-4">
                    <h4 class="mb-4"><?php echo $disease_to_edit ? 'Edit Existing Disease' : 'Add New Disease'; ?></h4>
                    <?php if (!empty($message)): ?>
                        <p><?php echo $message; ?></p>
                    <?php endif; ?>
                    <form action="diseases.php" method="post" enctype="multipart/form-data">
                        <?php if ($disease_to_edit): ?>
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($disease_to_edit['id']); ?>">
                        <?php endif; ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="disease_name" name="disease_name"
                                        placeholder="" value="<?php echo htmlspecialchars($disease_to_edit['disease_name'] ?? ''); ?>" required>
                                    <label for="disease_name">Disease Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" id="description" name="description"
                                        placeholder="" rows="4" style="height: auto;" required><?php echo htmlspecialchars($disease_to_edit['description'] ?? ''); ?></textarea>
                                    <label for="description">Description</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" id="prevention_tips" name="prevention_tips"
                                        placeholder="" rows="4" style="height: auto;" required><?php echo htmlspecialchars($disease_to_edit['prevention_tips'] ?? ''); ?></textarea>
                                    <label for="prevention_tips">Prevention Tips</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" id="treatment_cures" name="treatment_cures"
                                        placeholder="" rows="4" style="height: auto;" required><?php echo htmlspecialchars($disease_to_edit['treatment_cures'] ?? ''); ?></textarea>
                                    <label for="treatment_cures">Treatment & Cures</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="disease_image" class="form-label">Disease Image (optional)</label>
                                    <input type="file" class="form-control bg-dark" id="disease_image" name="disease_image" accept="image/*">
                                    <?php if ($disease_to_edit && !empty($disease_to_edit['image_url'])): ?>
                                        <p class="mt-2">Current Image:</p>
                                        <img src="uploads/diseases/<?php echo htmlspecialchars($disease_to_edit['image_url']); ?>" alt="Current disease image" style="max-width: 200px; height: auto;">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="mt-4 text-center">
                                <input class="btn btn-primary btn-stylish" type="submit" name="submit_disease" value="<?php echo $disease_to_edit ? 'Update Disease' : 'Add Disease'; ?>">
                                <?php if ($disease_to_edit): ?>
                                    <a href="diseases.php" class="btn btn-secondary btn-stylish">Cancel Edit</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-sm-12 col-xl-12">
                <div class="bg-secondary rounded h-100 p-4">
                    <h3>Existing Diseases</h3>
                    <?php
                    if ($diseases_result && $diseases_result->num_rows > 0) {
                        echo "<div class='table-responsive'>";
                        echo "<table class='col-xl-12 mb-5 mt-5' border='1' cellpadding='5' cellspacing='0'>";
                        echo "<thead><tr><th>Image</th><th>Name</th><th>Actions</th></tr></thead>";
                        echo "<tbody>";

                        while ($row = $diseases_result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td data-label='Image'>";
                            if (!empty($row['image_url'])) {
                                echo "<img src='uploads/diseases/" . htmlspecialchars($row['image_url']) . "' alt='Disease Image' style='width: 50px; height: auto;'>";
                            } else {
                                echo "No Image";
                            }
                            echo "</td>";
                            echo "<td data-label='Name'>" . htmlspecialchars($row['disease_name']) . "</td>";
                            echo "<td data-label='Actions'>";
                            echo "<div class='button-group'>";
                            echo "<a href='diseases.php?edit=" . htmlspecialchars($row['id']) . "' class='btn-action btn-edit' title='Edit Disease'><i class='fa-solid fa-pen-to-square'></i></a>";
                            // The onclick is replaced with a custom function to handle the delete confirmation
                            echo "<a href='#' class='btn-action btn-delete' onclick='showDeleteModal(" . htmlspecialchars($row['id']) . "); return false;'><i class='fa-solid fa-trash'></i></a>";
                            echo "</div>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        echo "</tbody>";
                        echo "</table>";
                        echo "</div>";
                    } else {
                        echo "<p>No diseases found.</p>";
                    }
                    ?>
                    <p><a href="dashboard.php">Go back to Dashboard</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Custom Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <p>Are you sure you want to delete this disease and its image?</p>
            <div class="modal-buttons">
                <button id="confirmDeleteBtn">Delete</button>
                <button id="cancelDeleteBtn">Cancel</button>
            </div>
        </div>
    </div>

    <?php include_once 'includes/footer.php'; ?>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script>
        // JavaScript for the custom delete confirmation modal
        const deleteModal = document.getElementById('deleteModal');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
        let diseaseIdToDelete = null;

        function showDeleteModal(id) {
            diseaseIdToDelete = id;
            deleteModal.style.display = 'flex';
        }

        confirmDeleteBtn.onclick = function() {
            window.location.href = `diseases.php?delete=${diseaseIdToDelete}`;
        }

        cancelDeleteBtn.onclick = function() {
            deleteModal.style.display = 'none';
        }

        // Close the modal if the user clicks outside of it
        window.onclick = function(event) {
            if (event.target == deleteModal) {
                deleteModal.style.display = 'none';
            }
        }
    </script>
</body>

</html>
<?php $conn->close(); ?>
