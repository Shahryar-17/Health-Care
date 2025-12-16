<?php
session_start();
include_once 'includes/db_connect.php';

// Security Check
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
//     header("Location: login.php");
//     exit();
// }

$search_specialty = isset($_GET['specialty']) ? $_GET['specialty'] : '';
$search_city_id = isset($_GET['city_id']) ? (int) $_GET['city_id'] : 0;

// Fetch dropdown data
$cities_result = $conn->query("SELECT id, name FROM cities ORDER BY name");
$specialties_result = $conn->query("SELECT DISTINCT specialty FROM doctors ORDER BY specialty");

// Build query
$sql = "SELECT d.id, d.first_name, d.last_name, d.specialty, d.description, d.image_url, c.name AS city_name
        FROM doctors AS d
        JOIN cities AS c ON d.city_id = c.id";

$where_clauses = [];
$params = [];
$param_types = '';

if (!empty($search_specialty)) {
    $where_clauses[] = "d.specialty = ?";
    $params[] = $search_specialty;
    $param_types .= 's';
}

if ($search_city_id > 0) {
    $where_clauses[] = "d.city_id = ?";
    $params[] = $search_city_id;
    $param_types .= 'i';
}

if (count($where_clauses) > 0) {
    $sql .= " WHERE " . implode(' AND ', $where_clauses);
}

$sql .= " ORDER BY d.first_name, d.last_name";

$doctors_result = null;

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($param_types, ...$params);
    $stmt->execute();
    $doctors_result = $stmt->get_result();
} else {
    $doctors_result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Find a Doctor</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
            margin: 0;
            color: #374151;
        }

        h1.main-heading {
            text-align: center;
            font-size: 3.5rem;
            font-weight: 600;
            color: #546606;
            margin: 3rem 0;
        }

        h1.main-heading span {
            background: linear-gradient(90deg, #a5c422, #d4e157, #7da22f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.25);
            animation: shine 3s linear infinite;
            background-size: 200% 100%;
        }

        @keyframes shine {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 200% 50%;
            }
        }

        /* Search Form */
        .search-form {
            max-width: 900px;
            margin: 0 auto 3rem;
            background: #fff;
            padding: 2rem;
            border-radius: 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }

        .search-form label {
            font-weight: 600;
            margin-right: 0.5rem;
        }

        .search-form select {
            padding: 0.6rem 1rem;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }

        .search-form button {
            padding: 0rem 1.5rem;
            background: #a5c422;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .search-form button:hover {
            background: #546606;
        }

        /* Cards */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            padding: 0 2rem 3rem;
            max-width: 1200px;
            margin: auto;
            justify-content:center;
        }

        .doctor-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            text-align: center; /* Center align content */
        }

        .doctor-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .doctor-card .doctor-image {
            width: 150px;
            height: 12=50px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1rem;
        }

        .doctor-card h3 {
            color: #546606;
            font-size: 1.5rem;
            margin: 0.5rem 0 1rem;
        }

        .doctor-card p {
            font-size: 1rem;
            line-height: 1.6;
            color: #4b5563;
            margin: 0.5rem 0;
        }

        .doctor-card .description {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: all 0.5s ease-in-out;
            margin:1.1rem;
        }

        .doctor-card .description.expanded {
            -webkit-line-clamp: unset;
            display: block;
        }

        .toggle-summary {
            background: none;
            border: none;
            color: #8cab1d;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            text-align: center;
        }

        .toggle-summary:hover {
            color: #546606;
        }

        .doctor-meta {
            font-size: 0.9rem;
            color: #6b7280;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        }

        .book-btn {
            display: inline-block;
            margin-top: .5rem;
            padding: 0.6rem 1.2rem;
            background: #a5c422;
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .book-btn:hover {
            background: #546606;
            color:white;
        }

        @media (max-width: 768px) {
            h1.main-heading {
                font-size: 2.5rem;
            }

            .search-form button {
                padding: .5rem 2rem;
                margin-top: .5rem;
            }
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <h1 class="main-heading"><span>Find a Doctor</span></h1>

    <form class="search-form" action="search_doctors.php" method="get" data-aos="fade-up">
        <div>
            <label for="specialty">Specialty:</label>
            <select id="specialty" name="specialty">
                <option value="">All Specialties</option>
                <?php if ($specialties_result && $specialties_result->num_rows > 0):
                    while ($row = $specialties_result->fetch_assoc()):
                        $selected = ($row['specialty'] == $search_specialty) ? 'selected' : ''; ?>
                        <option value="<?= htmlspecialchars($row['specialty']) ?>" <?= $selected ?>>
                            <?= htmlspecialchars($row['specialty']) ?>
                        </option>
                    <?php endwhile; endif; ?>
            </select>
        </div>
        <div>
            <label for="city_id">City:</label>
            <select id="city_id" name="city_id">
                <option value="">All Cities</option>
                <?php if ($cities_result && $cities_result->num_rows > 0):
                    while ($row = $cities_result->fetch_assoc()):
                        $selected = ($row['id'] == $search_city_id) ? 'selected' : ''; ?>
                        <option value="<?= htmlspecialchars($row['id']) ?>" <?= $selected ?>>
                            <?= htmlspecialchars($row['name']) ?>
                        </option>
                    <?php endwhile; endif; ?>
            </select>
        </div>
        <button type="submit">Search</button>
    </form>

    <h1 class="main-heading"><span>Search Results</span></h1>

    <div class="card-container">
        <?php if ($doctors_result && $doctors_result->num_rows > 0):
            $delay = 0;
            while ($doctor = $doctors_result->fetch_assoc()):
                // Determine the image source
                $image_src = !empty($doctor['image_url']) ? '../AdminPanel/' . htmlspecialchars($doctor['image_url']) : 'assets/default_doctor_img.png'; // Use a default image if none is set
                ?>
                <div class="doctor-card" data-aos="zoom-in">
                    <img src="<?= $image_src ?>" alt="Dr. <?= htmlspecialchars($doctor['last_name']); ?>" class="doctor-image">
                    <h3>Dr. <?= htmlspecialchars($doctor['first_name']) . " " . htmlspecialchars($doctor['last_name']); ?></h3>
                    <p><strong>Specialty:</strong> <?= htmlspecialchars($doctor['specialty']); ?></p>
                    <p><strong>City:</strong> <?= htmlspecialchars($doctor['city_name']); ?></p>
                    <p class="description"><?= htmlspecialchars($doctor['description']); ?></p>
                    <button class="toggle-summary">Show more</button>
                    <div class="doctor-meta">
                        <a class="book-btn" href="book_appointment.php?doctor_id=<?= htmlspecialchars($doctor['id']); ?>">Book
                            Appointment</a>
                    </div>
                </div>
                <?php
            endwhile;
        else: ?>
            <p style="text-align:center;">No doctors found matching your search criteria.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ duration: 700, offset: 100, easing: 'ease-in-out', once: true });

            document.querySelectorAll('.toggle-summary').forEach(button => {
                const summary = button.previousElementSibling;
                if (summary.scrollHeight <= summary.clientHeight) {
                    button.style.display = 'none';
                }
                button.addEventListener('click', function () {
                    const expanded = summary.classList.toggle('expanded');
                    this.textContent = expanded ? 'Show less' : 'Show more';
                });
            });
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>