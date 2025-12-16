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

// ================= DELETE CITY =================
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("DELETE FROM cities WHERE id = ?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        $message = "✅ City deleted successfully!";
    } else {
        $message = "❌ Error deleting city: " . $stmt->error;
    }
    $stmt->close();
}

// ================= ADD CITY =================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['city_name'])) {
    $city_name = trim($_POST['city_name']);

    if (!empty($city_name)) {
        $stmt = $conn->prepare("INSERT INTO cities (name) VALUES (?)");
        $stmt->bind_param("s", $city_name);

        if ($stmt->execute()) {
            $message = "✅ City added successfully!";
        } else {
            if ($conn->errno == 1062) {
                $message = "⚠️ Error: City already exists.";
            } else {
                $message = "❌ Error: " . $stmt->error;
            }
        }
        $stmt->close();
    } else {
        $message = "⚠️ City name cannot be empty.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Cities</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #2c2f33;
        }
        
        .card-stylish {
            background-color: #212529 !important;
            border-radius: 1.5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            padding: 2rem;
            transition: box-shadow 0.3s ease;
        }

        .card-stylish:hover {
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.5);
        }

        .table-container-stylish thead {
            background-color: #1a1e21;
            color: white;
        }

        .table-container-stylish th {
            font-weight: 700;
            padding: 1.5rem 1rem;
        }

        /* Fixed hover style without causing layout shift */
        .table-container-stylish tbody tr {
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }

        .table-container-stylish tbody tr:hover {
            background-color: #50555c;
        }

        .btn-stylish {
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
            padding: 0.5rem 1.5rem;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary.btn-stylish:hover {
            transform: translateY(-2px);
        }

        .btn-outline-light.btn-stylish {
            background-color: transparent;
            color: #fff;
            border: 2px solid #fff;
        }

        .btn-outline-light.btn-stylish:hover {
            background-color: #fff;
            color: #2c2f33;
            transform: translateY(-2px);
        }

        .input-group .form-control {
            border-top-left-radius: 50px;
            border-bottom-left-radius: 50px;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .input-group .btn-stylish {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
    </style>
</head>
<body>

<?php include_once 'includes/header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Add City Form -->
        <div class="col-sm-12 col-xl-12">
            <div class="bg-secondary rounded h-100 p-4 card-stylish">
                <h4 class="mb-4 text-white">Manage Cities</h4>
                <form action="manage_cities.php" method="post">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="city_name" name="city_name" placeholder="Enter city name" required>
                        <button type="submit" class="btn btn-primary btn-stylish">Add City</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Existing Cities -->
        <div class="col-sm-12 col-xl-12">
            <div class="bg-secondary rounded h-100 p-4 card-stylish">
                <h3 class="text-white">Existing Cities</h3>
                <?php
                $sql = "SELECT id, name FROM cities ORDER BY name";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    echo "<div class='table-responsive table-container-stylish'>";
                    echo "<table class='table table-dark table-striped table-hover mt-3'>";
                    echo "<thead><tr><th>City Name</th><th class='text-center'>Actions</th></tr></thead><tbody>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                        echo "<td class='text-end'>
                                <a href='manage_cities.php?delete_id=" . $row["id"] . "' 
                                   class='btn btn-sm btn-primary btn-stylish' 
                                   onclick=\"return confirm('Are you sure you want to delete this city?');\">
                                   <i class='bi bi-trash'></i> Delete
                                </a>
                              </td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                    echo "</div>";
                } else {
                    echo "<p class='text-light'>No cities found.</p>";
                }
                $conn->close();
                ?>
                <p><a href="dashboard.php" class="btn btn-outline-light mt-3 btn-stylish">⬅ Back to Dashboard</a></p>
            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.js"></script>
</body>
</html>
