<?php
// Include your database connection file
include_once 'includes/db_connect.php';

// Fetch all diseases to display
$diseases_result = $conn->query("SELECT * FROM diseases ORDER BY disease_name");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Common Diseases</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
            /* light neutral background */
            color: #374151;
            margin: 0;
        }

        h1.main-heading {
            text-align: center;
            font-size: 4rem;
            font-weight: 600;
            color: #546606ff;
            margin: 5rem 0;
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

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            padding: 2rem;
            max-width: 1200px;
            margin: auto;
        }

        .disease-card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform .3s ease, box-shadow .3s ease;
            text-align: center;
        }

        .disease-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .disease-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .disease-card h2 {
            font-size: 1.4rem;
            color: #546606ff;
            margin: 0.5rem 0 1rem 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            height: 8vh;
            justify-content: center;
        }

        .toggle-btn {
            background: linear-gradient(135deg, #a5c422, #8cab1d);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            margin-top: auto;
            transition: all .3s ease;
        }

        .toggle-btn:hover {
            background: linear-gradient(135deg, #8cab1d, #6e8816);
            transform: scale(1.05);
        }

        /* --- Modal Styling --- */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }

        .modal-content {
            background: #fff;
            color: #374151;
            border-radius: 16px;
            max-width: 650px;
            width: 100%;
            padding: 2rem 2.5rem;
            position: relative;
            overflow-y: auto;
            max-height: 85vh;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 0.35s ease;
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-content h2 {
            margin: 0 0 1.5rem 0;
            font-size: 2.5rem;
            /* slightly bigger */
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            position: relative;

            /* Vibrant green gradient text */
            background: linear-gradient(90deg, #769100ff, #beca51ff, #6d9c06ff);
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

        .modal-content h3 {
            margin-top: 2rem;
            font-size: 1.8rem;
            /* slightly bigger */
            font-weight: 700;
            letter-spacing: 1px;

            /* Gradient text effect */
            background: linear-gradient(90deg, #546606, #a5c422);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

            /* Animated underline */
            border-bottom: 3px solid #a5c422;
            padding-bottom: 8px;
            display: inline-block;
            position: relative;

            /* Subtle shadow for depth */
            text-shadow: 0px 2px 4px rgba(0, 0, 0, 0.15);

            /* Smooth transition for hover effects */
            transition: all 0.3s ease-in-out;
        }

        /* Hover effect for interactivity */
        .modal-content h3:hover {
            color: #a5c422;
            letter-spacing: 2px;
            border-bottom-color: #546606;
            text-shadow: 0px 4px 8px rgba(84, 102, 6, 0.4);
        }

        .modal-content p {
            line-height: 1.9;
            /* relaxed for readability */
            font-size: 1.2rem;
            /* large enough for reading */
            margin-top: 1rem;
            color: #333;
        }

        .close-btn {
            position: absolute;
            right: 1rem;
            top: 1rem;
            background: none;
            border: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: #6b7280;
        }

        .close-btn:hover {
            color: #a5c422;
        }

        /* Responsive adjustments for heading */
        @media (max-width: 768px) {
            h1.main-heading {
                font-size: 2.5rem;
                /* medium tablets */
                margin: 4rem 0 3rem;
                line-height: 1.3;
                /* helps readability */
            }
        }

        @media (max-width: 480px) {
            h1.main-heading {
                font-size: 2rem;
                /* small mobile */
                margin: 4rem 0 2rem;
                line-height: 1.3;
            }
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <h1 class="main-heading"><span>Diseases</span></h1>

    <div class="card-container">
        <?php
        if ($diseases_result && $diseases_result->num_rows > 0) {
            $delay = 0;
            while ($row = $diseases_result->fetch_assoc()) {
                $image_url = !empty($row['image_url'])
                    ? '../AdminPanel/uploads/diseases/' . htmlspecialchars($row['image_url'])
                    : 'https://placehold.co/280x180/f9fafb/a5c422?text=' . urlencode(htmlspecialchars($row['disease_name']));

                echo "<div class='disease-card' data-aos='zoom-in'>
                  <img src='{$image_url}' alt='Image for " . htmlspecialchars($row['disease_name']) . "'>
                  <h2>" . htmlspecialchars($row['disease_name']) . "</h2>
                  <button class='toggle-btn'
    data-name='" . htmlspecialchars($row['disease_name'], ENT_QUOTES) . "'
    data-description='" . htmlspecialchars($row['description'], ENT_QUOTES) . "'
    data-prevention='" . htmlspecialchars($row['prevention_tips'], ENT_QUOTES) . "'
    data-treatment='" . htmlspecialchars($row['treatment_cures'], ENT_QUOTES) . "'>
    Read More
</button>
                </div>";
            }
        } else {
            echo "<p>No diseases found. Please check back later.</p>";
        }
        ?>
    </div>


    <!-- Modal -->
    <div id="diseaseModal" class="modal" style="display:none;">
        <div class="modal-content">
            <button class="close-btn">&times;</button>
            <h2 id="modalTitle"></h2>
            <h3>Description</h3>
            <p id="modalDescription"></p>
            <h3>Prevention Tips</h3>
            <p id="modalPrevention"></p>
            <h3>Treatment & Cures</h3>
            <p id="modalTreatment"></p>
        </div>
    </div>

    <?php include_once 'includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('diseaseModal');
            const closeBtn = modal.querySelector('.close-btn');

            document.querySelectorAll('.toggle-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.getElementById('modalTitle').textContent = this.dataset.name;
                    document.getElementById('modalDescription').textContent = this.dataset.description;
                    document.getElementById('modalPrevention').textContent = this.dataset.prevention;
                    document.getElementById('modalTreatment').textContent = this.dataset.treatment;
                    modal.style.display = 'flex';
                });
            });

            closeBtn.addEventListener('click', () => modal.style.display = 'none');
            window.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });
        });
    </script>

    <!-- AOS JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 700,   // animation duration
            offset: 100,      // offset (in px) from the original trigger point
            easing: 'ease-in-out',
            once: true        // whether animation should happen only once
        });
    </script>

</body>

</html>
<?php $conn->close(); ?>