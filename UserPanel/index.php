<?php
session_start();
// Include the database connection file
include_once 'includes/db_connect.php';
// Include the header file
include 'includes/header.php';
?>
<style>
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
        padding: 3rem 2rem 3rem;
        max-width: 1200px;
        margin: auto;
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
    }

    .doctor-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .doctor-card .doctor-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 1rem;
    }

    .doctor-card h3 {
        text-align: center;
        color: #546606;
        font-size: 1.7rem;
        margin: 0.5rem 0 1rem;
    }

    .doctor-card p {
        font-size: 1rem;
        line-height: 1.6;
        color: #4b5563;
        margin: 0.5rem 0;
    }

    /* New CSS for description without "show more" button */
    .doctor-card .description {
        margin: 1.1rem 0;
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
        margin-top: 1rem;
        padding: 0.6rem 1.2rem;
        background: #a5c422;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        border-radius: 8px;
        transition: background 0.3s;
        text-align: center;
    }

    .book-btn:hover {
        background: #546606;
        color: white;
    }

    /* SVG styling */
    .svg-container {
        position: relative;
        padding: 50px 0;
        overflow: hidden;
        background-color: #f9fafb;
    }

    .svg-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
    }

    .svg-background path {
        fill: #a5c422;
        opacity: 0.1;
        transform: rotate(-5deg);
        transform-origin: center center;
    }

    .content-container {
        position: relative;
        z-index: 1;
    }

    /* Patient Testimonials Section */
    #testimonials {
        background-color: rgba(246, 255, 230, 1);
        padding-bottom: 4rem;
    }

    .testimonials-slider {
        display: flex;
        justify-content: center;
        gap: 2rem;
        flex-wrap: wrap;
        padding: 0 15px;
    }

    .testimonial-card {
        background: #fff;
        border-radius: 12px;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 2px solid #a5c422;
        margin: 1rem;
        flex-basis: 300px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .testimonial-card .review-text {
        position: relative;
        z-index: 2;
        font-size: 1.3rem;
        line-height: 1.6;
        color: #4b5563;
        margin-bottom: 2rem;
        text-align: center;
    }

    .testimonial-card .review-meta {
        position: relative;
        z-index: 2;
        text-align: center;
        /* Center-aligns the content */
        margin-top: auto;
        padding-top: 1rem;
        /* Space above the horizontal line */
        border-top: 1px solid #e5e7eb;
        /* The horizontal line */
    }

    .testimonial-card .patient-name {
        font-size: 1.7rem;
        color: #546606;
        font-weight: 600;
        margin: 0;
    }

    .testimonial-card .rating {
        font-size: 1.1em;
        margin: 0.5rem 0 0;
        color: #546606;
    }

    /* Add a media query for smaller screens to make cards stack */
    @media (max-width: 768px) {
        .testimonial-card {
            flex-basis: 100%;
            max-width: 100%;
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        h1.main-heading {
            font-size: 2.5rem;
            margin: 4rem 0 3rem;
            line-height: 1.3;
        }
    }

    @media (max-width: 480px) {
        h1.main-heading {
            font-size: 2.5rem;
            margin: 0rem 0rem;
            margin-bottom: 3rem;
            line-height: 1.3;
        }
    }

    /* CSS for the new 'About Us' section */
    .about-us-section {
        background-color: #f9fafb;
        font-family: 'Poppins', sans-serif;
        margin-top: 5rem;
    }

    .about-container {
        margin: auto;
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 4rem;
        padding: 0 1rem;
    }

    .about-content p span {
        color: #546606;
        font-weight: 700;
    }

    .about-content {
        flex: 1;
    }

    .about-heading {
        font-size: 3.5rem;
        font-weight: 700;
        color: #546606ff;
        margin-bottom: 2rem;
        position: relative;
    }

    .about-heading::after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background-color: #a5c422;
        margin-top: 10px;
    }

    .about-content p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4b5563;
        margin-bottom: 1.5rem;
    }

    .about-image {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .about-image img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .about-container {
            flex-direction: column;
            text-align: center;
        }

        .about-image {
            order: -1;
            /* Puts the image at the top on smaller screens */
            margin-bottom: 2rem;
        }

        .about-heading::after {
            margin: 10px auto 0;
            /* Center the underline */
        }
    }

    @media (max-width: 576px) {
        .about-us-section {
            padding: 4rem 1rem;
        }

        .about-heading {
            font-size: 2.5rem;
        }

        .about-content p {
            font-size: 1rem;
        }
    }

    /* Additional CSS for the "Why Choose Us" Section */
    .why-choose-us-section {
        background-color: #f6ffe6;
        padding: 6rem 2rem;
        font-family: 'Poppins', sans-serif;
        text-align: center;
    }

    .choose-us-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2.5rem;
        max-width: 1200px;
        margin: 4rem auto 0;
    }

    .choose-us-card {
        background: #fff;
        border-radius: 16px;
        padding: 2.5rem 1.5rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
        transition: transform 0.3s, box-shadow 0.3s;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .choose-us-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .choose-us-card .icon-wrapper {
        background: #a5c422;
        color: #fff;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 15px rgba(165, 196, 34, 0.4);
        transition: background-color 0.3s;
    }

    .choose-us-card:hover .icon-wrapper {
        background-color: #546606;
    }

    .choose-us-card .icon-wrapper .fa {
        font-size: 2.5rem;
    }

    .choose-us-card h3 {
        font-size: 1.8rem;
        color: #546606;
        margin-bottom: 1rem;
    }

    .choose-us-card p {
        font-size: 1rem;
        line-height: 1.7;
        color: #4b5563;
    }

    /* Ensure existing main-heading styles are applied correctly */
    .main-heading {
        text-align: center;
        font-size: 4rem;
        font-weight: 600;
        color: #546606ff;
        margin: 5rem 0;
        letter-spacing: 0.5px;
    }

    .main-heading span {
        background: linear-gradient(90deg, #a5c422, #d4e157, #7da22f);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.25);
        background-size: 200% 100%;
        animation: shine 3s linear infinite;
    }

    /* Footer */

    footer h4 {
        font-weight: 600;
        color: #546606ff;
        margin: 5rem 0;
        letter-spacing: 0.5px;
    }

    footer h4 {
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.25);
        background-size: 200% 100%;
    }
</style>
<section id="about">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6">
                <div class="about-info">
                    <h2 class="wow fadeInUp" data-wow-delay="0.6s">Welcome to <i class="fa fa-h-square"></i>ealth
                        Care</h2>
                    <div class="wow fadeInUp" data-wow-delay="0.8s">
                        <p>A place where compassionate care and medical excellence come together. We are dedicated to
                            serving our community with a commitment to your health and well-being. Our team of
                            experienced and caring professionals works tirelessly to provide personalized and effective
                            healthcare solutions for every stage of life.</p>
                    </div>
                    <figure class="profile wow fadeInUp" data-wow-delay="1s">
                        <img src="assests/images/author-image.jpg" class="img-responsive" alt="">
                        <figcaption>
                            <h3>Shahryar Jawwad</h3>
                            <p>Administration</p>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </div>
</section>
<section data-stellar-background-ratio="1" class="svg-container">
    <svg class="svg-background" viewBox="0 0 1440 320">
        <path fill="#a5c422" fill-opacity="1"
            d="M0,160L48,165.3C96,171,192,181,288,170.7C384,160,480,128,576,133.3C672,139,768,181,864,197.3C960,213,1056,203,1152,181.3C1248,160,1344,128,1392,112L1440,96L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z">
        </path>
    </svg>
    <section id="top-doctors">
        <div class="container content-container">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <h1 class="main-heading"><span>Our Top Doctors</span></h1>
                </div>
                <div class="card-container">
                    <?php
                    // Query to fetch top 9 doctors with city and appointment count
                    $sql = "SELECT d.id, d.first_name, d.last_name, d.specialty, d.description, d.image_url, c.name AS city_name, COUNT(a.id) AS appointment_count
                        FROM doctors AS d
                        LEFT JOIN appointments AS a ON d.id = a.doctor_id
                        JOIN cities AS c ON d.city_id = c.id
                        GROUP BY d.id
                        ORDER BY appointment_count DESC
                        LIMIT 9";

                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        $delay = 0;
                        while ($doctor = $result->fetch_assoc()) {
                            // Determine the image source based on the stored URL
                            $image_src = !empty($doctor['image_url']) ? '../AdminPanel/' . htmlspecialchars($doctor['image_url']) : 'assets/default_doctor_img.png';
                            ?>
                            <div class="doctor-card" data-aos="zoom-in" data-aos-delay="<?= $delay ?>">
                                <img src="<?= $image_src ?>" alt="Dr. <?= htmlspecialchars($doctor['last_name']); ?>"
                                    class="doctor-image">
                                <h3>Dr.
                                    <?= htmlspecialchars($doctor['first_name']) . " " . htmlspecialchars($doctor['last_name']); ?>
                                </h3>
                                <p><strong>Specialty:</strong> <?= htmlspecialchars($doctor['specialty']); ?></p>
                                <p><strong>City:</strong> <?= htmlspecialchars($doctor['city_name']); ?></p>
                                <p class="description"><?= htmlspecialchars($doctor['description']); ?></p>
                                <div class="doctor-meta">
                                    <p><strong>Appointments:</strong> <?= $doctor['appointment_count']; ?></p>
                                    <a class="book-btn"
                                        href="book_appointment.php?doctor_id=<?= htmlspecialchars($doctor['id']); ?>">Book
                                        Appointment</a>
                                </div>
                            </div>
                            <?php
                            $delay += 100;
                        }
                    } else {
                        echo "<p style='text-align:center;'>No doctors with appointments found.</p>";
                    }

                    if ($result) {
                        $result->free();
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
    <section id="about-us" class="about-us-section container">
        <div class="about-container">
            <div class="about-content">
                <h2 class="about-heading">Our Story</h2>
                <p>We believe in providing more than just medical treatment; we offer a partnership in your well-being.
                    Founded on the principles of <span>compassionate care and clinical excellence</span>, our mission is
                    to create a welcoming and supportive environment for every patient who walks through our doors.</p>
                <p>We're a dedicated team of professionals committed to serving our community with personalized,
                    high-quality healthcare. We take the time to listen, understand your needs, and work with you to
                    find the best solutions for your health. Whether it's a routine check-up or a complex procedure,
                    <span>your health is our top priority</span>.
                </p>
                <p>We're constantly growing and innovating to bring you the best in modern medicine. Our approach
                    combines the latest advancements with a human touch, ensuring you receive care that is both
                    effective and empathetic. We're honored to be a part of your health journey and are here to support
                    you every step of the way.</p>
            </div>
            <div class="about-image">
                <img src="assests/images/download.png" alt="A doctor smiling with a patient">
            </div>
        </div>
    </section>
</section>
<section id="testimonials" class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="section-title wow fadeInUp" data-wow-delay="0.1s">
                    <h1 class="main-heading"><span>Patient Testimonials</span></h1>
                </div>
            </div>
            <div class="testimonials-slider">
                <?php
                $sql_testimonials = "SELECT patient_name, review_text, rating FROM testimonials ORDER BY rating DESC, submission_date DESC LIMIT 6";
                $result_testimonials = $conn->query($sql_testimonials);

                if ($result_testimonials && $result_testimonials->num_rows > 0) {
                    while ($testimonial = $result_testimonials->fetch_assoc()) {
                        $stars = str_repeat('⭐️', $testimonial['rating']);
                        ?>
                        <div class="testimonial-card">
                            <p class="review-text">“<?= htmlspecialchars($testimonial['review_text']); ?>”</p>
                            <div class="review-meta">
                                <h4 class="patient-name"><?= htmlspecialchars($testimonial['patient_name']); ?></h4>
                                <p class="rating"><?= $stars ?></p>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p class='text-center'>No testimonials yet. Be the first to leave a review!</p>";
                }
                ?>
            </div>
        </div>
    </div>
</section>
<section id="why-choose-us" class="why-choose-us-section">
    <div class="container content-container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <h1 class="main-heading"><span>Why Choose Us?</span></h1>
            </div>
        </div>
        <div class="choose-us-grid">
            <div class="choose-us-card wow fadeInUp" data-wow-delay="0.2s">
                <div class="icon-wrapper">
                    <i class="fa fa-heartbeat"></i>
                </div>
                <h3>Compassionate Care</h3>
                <p>We treat every patient like family, providing personalized care that addresses both your medical
                    needs and emotional well-being.</p>
            </div>
            <div class="choose-us-card wow fadeInUp" data-wow-delay="0.4s">
                <div class="icon-wrapper">
                    <i class="fa fa-user-md"></i>
                </div>
                <h3>Expert Professionals</h3>
                <p>Our team of board-certified doctors and medical staff are leaders in their fields, committed to
                    staying updated with the latest advancements.</p>
            </div>
            <div class="choose-us-card wow fadeInUp" data-wow-delay="0.6s">
                <div class="icon-wrapper">
                    <i class="fa fa-medkit"></i>
                </div>
                <h3>Advanced Technology</h3>
                <p>We utilize state-of-the-art medical equipment and technology to ensure accurate diagnoses and
                    effective treatment plans.</p>
            </div>
            <div class="choose-us-card wow fadeInUp" data-wow-delay="0.8s">
                <div class="icon-wrapper">
                    <i class="fa fa-comments"></i>
                </div>
                <h3>Patient-First Approach</h3>
                <p>We listen to you. We believe in open communication and involving you in every decision about your
                    health journey.</p>
            </div>
            <div class="choose-us-card wow fadeInUp" data-wow-delay="1.0s">
                <div class="icon-wrapper">
                    <i class="fa fa-clock-o"></i>
                </div>
                <h3>Convenient Appointments</h3>
                <p>Your time is valuable. Our flexible scheduling and easy online booking system make it simple to get
                    the care you need, when you need it.</p>
            </div>
            <div class="choose-us-card wow fadeInUp" data-wow-delay="1.2s">
                <div class="icon-wrapper">
                    <i class="fa fa-money"></i>
                </div>
                <h3>Affordable & Transparent Pricing</h3>
                <p>We believe quality healthcare should be accessible. We offer transparent pricing and work with most
                    insurance providers to ease your financial concerns.</p>
            </div>
        </div>
    </div>
</section>
<?php
include 'includes/footer.php';
$conn->close();
?>