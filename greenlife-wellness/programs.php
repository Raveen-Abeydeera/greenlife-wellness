<?php require __DIR__ . '/config/pdo.php'; require __DIR__ . '/lib/security.php'; ensure_csrf_token(); ?>
<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wellness Programs - GreenLife Wellness</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-hourglass-split fa-lg me-2"></i>GreenLife Wellness</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house me-1"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php"><i class="bi bi-info-circle me-1"></i>About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php"><i class="bi bi-heart-pulse me-1"></i>Services</a></li>
                <li class="nav-item"><a class="nav-link" href="therapists.php"><i class="bi bi-person me-1"></i>Therapists</a></li>
                <li class="nav-item"><a class="nav-link" href="programs.php"><i class="bi bi-sun me-1"></i>Wellness Programs</a></li>
                <li class="nav-item"><a class="nav-link" href="booking.php"><i class="bi bi-calendar-check me-1"></i>Book Appointment</a></li>
                
                <!-- Dynamic login/logout based on session -->
                <li class="nav-item" id="loginNavItem">
                    <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Login/Register</a>
                </li>
                <li class="nav-item d-none" id="dashboardNavItem">
                    <a class="nav-link" href="client_dashboard.php"><i class="bi bi-person-circle me-1"></i>Dashboard</a>
                </li>
                <li class="nav-item d-none" id="logoutNavItem">
                    <a class="nav-link" href="#" id="logoutLink"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                </li>
                
                <li class="nav-item"><a class="nav-link" href="contact.php"><i class="bi bi-envelope me-1"></i>Contact Us</a></li>
            </ul>
        </div>
    </div>
</nav>

    <div class="hero-section">
        <img src="images\4c620311-3b7d-4341-891c-01fb84f7f08a.jpg" alt="Wellness Programs background" class="hero-image">
        <div class="hero-content">
            <h1><i class="bi bi-sun me-2"></i>Wellness Programs</h1>
            <p>Explore our holistic programs for a healthier you.</p>
        </div>
    </div>

    <div class="container my-5">
        <h2 class="text-center"><i class="bi bi-sun me-2"></i>Our Wellness Programs</h2>
        <div class="accordion" id="programsAccordion">
            <!-- Program 1: 30-Day Detox & Rejuvenation -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        30-Day Detox & Rejuvenation Program
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#programsAccordion">
                    <div class="accordion-body d-flex flex-wrap">
                        <div class="col-md-8 pe-4">
                            <p>A comprehensive program designed to cleanse your body of toxins, reset your digestive system, and boost your energy levels through a guided diet, herbal supplements, and wellness practices.</p>
                            <p><i class="bi bi-leaf icon"></i><strong>Benefits:</strong> Improved digestion, increased energy, weight loss, mental clarity.</p>
                            <p><i class="bi bi-calendar-event icon"></i><strong>Duration:</strong> 30 days, monthly intake with daily guidance.</p>
                            <p><strong>Price:</strong> LKR 150,000</p>
                        </div>
                        <div class="col-md-4">
                            <img src="images\DETOX.jpg" alt="30-Day Detox Program" class="program-image">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Program 2: Mindfulness Program -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        Mindfulness Program
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#programsAccordion">
                    <div class="accordion-body d-flex flex-wrap">
                        <div class="col-md-8 pe-4">
                            <p>A program focused on stress reduction and mental clarity through guided yoga and meditation sessions, fostering inner peace and balance.</p>
                            <p><i class="bi bi-sun icon"></i><strong>Benefits:</strong> Stress reduction, mental clarity, emotional balance.</p>
                            <p><i class="bi bi-calendar-event icon"></i><strong>Duration:</strong> 4 weeks, weekly sessions.</p>
                            <p><strong>Price:</strong> LKR 12,000</p>
                        </div>
                        <div class="col-md-4">
                            <img src="images\Mindfulness Program.jpg" alt="Mindfulness Program" class="program-image">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Program 3: Nutrition Program -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        Nutrition Program
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#programsAccordion">
                    <div class="accordion-body d-flex flex-wrap">
                        <div class="col-md-8 pe-4">
                            <p>Personalized diet plans tailored to your health goals, promoting sustainable wellness through balanced nutrition.</p>
                            <p><i class="bi bi-egg-fried"></i><strong>Benefits:</strong> Weight management, improved energy, better overall health.</p>
                            <p><i class="bi bi-calendar-event icon"></i><strong>Duration:</strong> 6 weeks, bi-weekly consultations.</p>
                            <p><strong>Price:</strong> LKR 18,000</p>
                        </div>
                        <div class="col-md-4">
                            <img src="images\Nutrition Program.jpg" alt="Nutrition Program" class="program-image">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Program 4: Yoga for Beginners Immersion -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFour">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        Yoga for Beginners Immersion
                    </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#programsAccordion">
                    <div class="accordion-body">
                        <p>Details coming soon...</p>
                    </div>
                </div>
            </div>
            <!-- Program 5: Post-Injury Rehabilitation Program -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFive">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                        Post-Injury Rehabilitation Program
                    </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#programsAccordion">
                    <div class="accordion-body">
                        <p>Details coming soon...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer py-5">
        <div class="container">
            <div class="row gy-4">
                <!-- Brand and Description -->
                <div class="col-md-4">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-hourglass-split fa-lg me-2"></i>
                        <h5 class="mb-0 fw-bold">GreenLife Wellness Center</h5>
                    </div>
                    <p class="text-muted">Your sanctuary for holistic wellness and rejuvenation. <br>
                    We are dedicated to helping you find balance and peace in your life.</p>
                </div>
                <!-- Quick Links -->
                <div class="col-md-4">
                    <h6 class="fw-bold">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="about.php" class="text-decoration-none text-muted">About Us</a></li>
                        <li><a href="services.php" class="text-decoration-none text-muted">Services</a></li>
                        <li><a href="therapists.php" class="text-decoration-none text-muted">Our Therapists</a></li>
                        <li><a href="contact.php" class="text-decoration-none text-muted">Contact</a></li>
                    </ul>
                </div>
                <!-- Social Links -->
                <div class="col-md-4">
                    <h6 class="fw-bold">Follow Us</h6>
                    <a href="#" class="text-muted me-3"><i class="bi bi-twitter-x fa-lg"></i></a>
                    <a href="#" class="text-muted me-3"><i class="bi bi-facebook fa-lg"></i></a>
                    <a href="#" class="text-muted"><i class="bi bi-instagram fa-lg"></i></a>
                </div>
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <p class="copyright">&copy; 2025 GreenLife Wellbeing Center. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
   <!-- Chatbot Icon -->
    <div class="chatbot-icon position-fixed bottom-0 end-0 m-4" style="z-index:1050; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#chatbotModal">
    <i class="bi bi-chat-dots" style="font-size:2.5rem; color:#52796F;"></i>
    </div>

    <!-- Chatbot Modal -->
    <div class="modal fade" id="chatbotModal" tabindex="-1" aria-labelledby="chatbotModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="chatbotModalLabel"><i class="bi bi-chat-dots me-2"></i>GreenLife Wellness Chatbot</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="chatbotMessages" class="chatbot-messages mb-3">
                    <p class="bot-message">Hello! How can I assist you today?</p>
                </div>
                <form id="chatbotForm">
                    <div class="input-group">
                        <input type="text" id="chatbotInput" class="form-control" placeholder="Type your message..." aria-label="Chatbot input">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    // Check if user is logged in
    fetch('php/check_session.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'logged_in') {
                document.getElementById('loginNavItem').classList.add('d-none');
                document.getElementById('dashboardNavItem').classList.remove('d-none');
                document.getElementById('logoutNavItem').classList.remove('d-none');
                
                // Add logout functionality
                document.getElementById('logoutLink').addEventListener('click', function(e) {
                    e.preventDefault();
                    fetch('php/logout.php')
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                window.location.href = getBasePath() + 'index.php';
                            }
                        });
                });
            }
        });
});
</script>
</body>
</html>