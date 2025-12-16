<!DOCTYPE html>
<html lang="en">

<head>

    <title>Health Care</title>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Tooplate">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="stylesheet" href="assests/css/bootstrap.min.css">
    <link rel="stylesheet" href="assests/css/font-awesome.min.css">
    <link rel="stylesheet" href="assests/css/animate.css">
    <link rel="stylesheet" href="assests/css/owl.carousel.css">
    <link rel="stylesheet" href="assests/css/owl.theme.default.min.css">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="assests/css/tooplate-style.css">

    <style>
        .fa-user-plus,
        .fa-user {
            margin-right: .7rem;
        }

        /* Styles for the new back-to-top button */
        #back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            background: linear-gradient(135deg, #a5c422, #8cab1d);
            color: #fff;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: opacity 0.3s, transform 0.3s;
            text-decoration: none;
            opacity: 0;
            transform: scale(0.9);
        }

        #back-to-top:hover {
            background: linear-gradient(135deg, #8cab1d, #6e8816);
            transform: scale(1);
        }
    </style>

</head>

<body id="top" data-spy="scroll" data-target=".navbar-collapse" data-offset="50">

    <!-- PRE LOADER -->
    <!-- <section class="preloader">
        <div class="spinner">

            <span class="spinner-rotate"></span>

        </div>
    </section> -->

    <!-- Back to top button -->
    <a id="back-to-top" href="#top" style="display: none;">
        <i class="fa fa-angle-up"></i>
    </a>


    <!-- HEADER -->
    <!-- <header>
        <div class="container">
            <div class="row">

                <div class="col-md-4 col-sm-5">
                    <p>Welcome to a Professional Health Care</p>
                </div>

                <div class="col-md-8 col-sm-7 text-align-right">
                    <span class="phone-icon"><i class="fa fa-phone"></i>0331-7402124</span>
                    <span class="date-icon"><i class="fa fa-calendar-plus-o"></i> 24/7 Availability</span>
                    <span class="email-icon"><i class="fa fa-envelope-o"></i> <a
                            href="#">healthcare@gmail.com</a></span>
                </div>

            </div>
        </div>
    </header> -->


    <!-- MENU -->
    <section class="navbar navbar-default navbar-static-top" role="navigation">
        <div class="container">

            <div class="navbar-header">
                <button class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="icon icon-bar"></span>
                    <span class="icon icon-bar"></span>
                    <span class="icon icon-bar"></span>
                </button>

                <!-- lOGO TEXT HERE -->
                <a href="index.php" class="navbar-brand"><i class="fa fa-h-square"></i>ealth Care</a>
            </div>

            <!-- MENU LINKS -->
            <div class="collapse navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="index.php" class="smoothScroll">Home</a></li>
                    <li><a href="user_diseases.php" class="smoothScroll">Diseases</a></li>
                    <li><a href="medical_news.php" class="smoothScroll">News</a></li>
                    <li><a href="search_doctors.php" class="smoothScroll">Search Doctors</a></li>
                    <li><a href="view_appointments.php" class="smoothScroll">My Appointment</a></li>
                    <li><a href="submit_review.php" class="smoothScroll">Feedback</a></li>
                    <li><a href="login.php" class="smoothScroll"><i class="fa fa-user"></i>Login</a></li>
                    <li><a href="register.php" class="smoothScroll"><i class="fa fa-user-plus"></i>Register</a></li>
                    <li><a href="#" onclick="confirmLogout();" class="smoothScroll">Logout</a></li>
                </ul>
            </div>

        </div>
    </section>

    <script>
        function confirmLogout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = "logout.php";
            }
        }
        // --- NEW BACK TO TOP BUTTON LOGIC ---
        // Get the button element
        const backToTopBtn = document.getElementById('back-to-top');

        // Show/hide the button based on scroll position
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.style.display = 'flex';
                // Using a small timeout to apply the transition after display is set
                setTimeout(() => {
                    backToTopBtn.style.opacity = '1';
                    backToTopBtn.style.transform = 'scale(1)';
                }, 10);
            } else {
                backToTopBtn.style.opacity = '0';
                backToTopBtn.style.transform = 'scale(0.9)';
                // Using a small timeout to hide the button after the transition is complete
                setTimeout(() => {
                    if (backToTopBtn.style.opacity === '0') {
                        backToTopBtn.style.display = 'none';
                    }
                }, 300);
            }
        });
    </script>