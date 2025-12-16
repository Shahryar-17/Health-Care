<?php
// Include your database connection file
include_once 'includes/db_connect.php';

// Fetch all news articles to display
$news_result = $conn->query("SELECT * FROM medical_news ORDER BY publication_date DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Latest Medical News</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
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
            background: linear-gradient(90deg, #a5c422, #d4e157, #7da22f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.25);
            background-size: 200% 100%;
            animation: shine 3s linear infinite;
        }

        @keyframes shine {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 200% 50%;
            }
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            padding: 2rem;
            max-width: 1200px;
            margin: auto;
        }

        .news-card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform .3s ease, box-shadow .3s ease;
            text-align: left;
        }

        .news-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .news-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .news-card h2 {
            font-size: 1.4rem;
            color: #546606ff;
            margin: 0.5rem 0 1rem 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: center;
            min-height: 3em;
        }

        .news-card .summary-container {
            flex-grow: 1;
        }

        .news-card p {
            font-size: 1rem;
            line-height: 1.6;
            color: #4b5563;
            margin: 0 0 1rem 0;
            /* Default: truncated summary */
            display: -webkit-box;
            -webkit-line-clamp: 5;
            /* Initial number of lines to show */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: all 0.5s ease-in-out;
        }

        .news-card p.expanded {
            -webkit-line-clamp: unset;
            display: block;
        }

        .news-card .toggle-summary {
            background: none;
            border: none;
            color: #8cab1d;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 0.5rem;
            padding: 0;
            text-align: left;
            transition: color 0.3s ease;
        }

        .news-card .toggle-summary:hover {
            color: #546606;
        }

        .news-card .news-meta {
            font-size: 0.9rem;
            color: #6b7280;
            margin-top: 1rem;
            border-top: 1px solid #e5e7eb;
            padding-top: 0.5rem;
            text-align: center;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            h1.main-heading {
                font-size: 2.5rem;
                margin: 4rem 0 3rem;
                line-height: 1.3;
            }

            .news-card p {
                -webkit-line-clamp: 4;
            }
        }

        @media (max-width: 480px) {
            h1.main-heading {
                font-size: 2rem;
                margin: 4rem 0 2rem;
                line-height: 1.3;
            }

            .news-card p {
                -webkit-line-clamp: 3;
            }
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>

    <h1 class="main-heading"><span>Latest Medical News</span></h1>

    <div class="card-container">
        <?php
        if ($news_result && $news_result->num_rows > 0) {
            $delay = 0;
            while ($row = $news_result->fetch_assoc()) {
                $image_url = !empty($row['image_url'])
                    ? '../AdminPanel/uploads/news/' . htmlspecialchars($row['image_url'])
                    : 'https://placehold.co/280x180/f9fafb/a5c422?text=' . urlencode('News');
                ?>
                <div class='news-card' data-aos='zoom-in'>
                    <img src='<?php echo $image_url; ?>' alt='Image for <?php echo htmlspecialchars($row['title']); ?>'>
                    <h2><?php echo htmlspecialchars($row['title']); ?></h2>
                    <div class="summary-container">
                        <p><?php echo htmlspecialchars($row['summary']); ?></p>
                        <button class="toggle-summary">Show more</button>
                    </div>
                    <div class="news-meta">
                        <p><strong>Source:</strong> <?php echo htmlspecialchars($row['source']); ?></p>
                        <p><strong>Published:</strong>
                            <?php echo date('F j, Y', strtotime(htmlspecialchars($row['publication_date']))); ?></p>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='text-align:center;'>No news articles found. Please check back later.</p>";
        }
        ?>
    </div>

    <?php include_once 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({
                duration: 700,
                offset: 100,
                easing: 'ease-in-out',
                once: true
            });

            document.querySelectorAll('.toggle-summary').forEach(button => {
                const summaryText = button.previousElementSibling;

                // Initially hide the button if the content isn't long enough
                if (summaryText.scrollHeight <= summaryText.clientHeight) {
                    button.style.display = 'none';
                }

                button.addEventListener('click', function () {
                    const isExpanded = summaryText.classList.toggle('expanded');
                    this.textContent = isExpanded ? 'Show less' : 'Show more';
                });
            });
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>