<style>
    /* Footer Styles */

    .footer {
        background: #ffffff;
        color: #0f172a;
        padding: 60px 20px 20px;
        font-family: 'Poppins', sans-serif;
    }

    .footer-container {
        max-width: 1200px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 30px;
    }

    .footer-brand h2 {
        font-size: 2rem;
        color: #a5c422;
    }

    .footer-brand h2 span {
        color: #525252ff;
    }

    .footer-brand p {
        margin-top: 10px;
        font-size: 0.95rem;
        color: #475569;
    }

    .footer-links h3,
    .footer-contact h3 {
        font-size: 2.1rem;
        margin-bottom: 18px;
        color: #a5c422;
        font-weight: 700;
    }

    .footer-links ul {
        list-style: none;
        padding: 0;
    }

    .footer-links ul li {
        margin-bottom: 8px;
        color:#4d4d4dff;
    }

    .footer-links ul li a {
        text-decoration: none;
        color: #4d4d4dff;
        transition: color 0.3s ease;
    }

    .footer-links ul li a:hover {
        color: #a5c422;
    }

    .footer-contact p {
        margin: 8px 0;
        font-size: 0.95rem;
        color: #4d4d4dff;
    }

    .footer-contact i {
        margin-right: 8px;
        color: #a5c422;
    }

    .footer-social a {
        margin-right: 12px;
        color: #0f172a;
        font-size: 1.2rem;
        transition: color 0.3s ease;
    }

    .footer-social a:hover {
        color: #a5c422;
    }

    .footer-bottom {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        margin-top: 30px;
        font-size: 0.85rem;
        color: #64748b;
    }
</style>

<!-- Footer -->

<footer class="footer container">

    <div class="footer-container">
        <!-- Logo / Brand -->
        <div class="footer-brand">
            <h2><i class="fa fa-h-square"></i><span>ealth Care</span></h2>
            <p>Your trusted health partner, anytime, anywhere.</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search_doctors.php">Find a Doctor</a></li>
                <li><a href="view_appointments.php">Appointments</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <!-- Services -->
        <div class="footer-links">
            <h3>Services</h3>
            <ul>
                <!-- <li><a href="#">Cardiology</a></li>
                <li><a href="#">Dermatology</a></li>
                <li><a href="#">Neurology</a></li>
                <li><a href="#">More...</a></li> -->
                <li>Cardiology</li>
                <li>Dermatology</li>
                <li>Neurology</li>
                <li>More...</li>
            </ul>
        </div>

        <!-- Contact Info -->
        <div class="footer-contact">
            <h3>Contact Us</h3>
            <p><i class="fas fa-map-marker-alt"></i> Nazimabad, Karachi</p>
            <p><i class="fas fa-phone-alt"></i> +92 331 7402124</p>
            <p><i class="fas fa-envelope"></i> support@healthcare.com</p>

            <!-- Social Icons -->
            <div class="footer-social">
                <a href="https://www.facebook.com/"><i class="fab fa-facebook"></i></a>
                <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                <a href="https://www.linkedin.com/"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
        <p>&copy; 2025 HealthCare - All rights reserved.</p>
    </div>

</footer>

<!-- FontAwesome CDN for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<!-- SCRIPTS -->
<script src="assests/js/jquery.js"></script>
<script src="assests/js/bootstrap.min.js"></script>
<script src="assests/js/jquery.sticky.js"></script>
<script src="assests/js/jquery.stellar.min.js"></script>
<script src="assests/js/wow.min.js"></script>
<script src="assests/js/smoothscroll.js"></script>
<script src="assests/js/owl.carousel.min.js"></script>
<script src="assests/js/custom.js"></script>

</body>

</html>