<?php require __DIR__ . '/config/pdo.php'; require __DIR__ . '/lib/security.php'; ensure_csrf_token(); ?>
<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Therapists - GreenLife Wellness</title>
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

    <div class="container my-5">
        <h2 class="text-center mb-4"><i class="bi bi-person me-2"></i>Our Therapists</h2>
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="therapist-card text-center">
                    <div class="therapist-image-container">
                        <img src="images/Anika Sharma.jpg" alt="Dr. Anika Sharma Profile" class="therapist-circle-image">
                    </div>
                    <i class="bi bi-check-circle-fill icon"></i>
                    <h3>Dr. Anika Sharma</h3>
                    <p><strong>Specialization:</strong> Ayurvedic Therapy</p>
                    <p>With 12 years of experience, Dr. Sharma blends ancient Ayurvedic practices with modern wellness techniques to promote holistic healing.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="therapist-card text-center">
                    <div class="therapist-image-container">
                        <img src="images\Ravi Perera.jpg" alt="Dr. Ravi Perera Profile" class="therapist-circle-image">
                    </div>
                    <i class="bi bi-check-circle-fill icon"></i>
                    <h3>Dr. Ravi Perera</h3>
                    <p><strong>Specialization:</strong> Yoga & Meditation</p>
                    <p>A certified yoga instructor with 8 years of teaching, Dr. Perera specializes in mindfulness-based stress reduction and Vinyasa yoga.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="therapist-card text-center">
                    <div class="therapist-image-container">
                        <img src="images\Usman Yousaf.jpg" alt="Dr. Usman Yousaf Profile" class="therapist-circle-image">
                    </div>
                    <i class="bi bi-check-circle-fill icon"></i>
                    <h3>Dr. Usman Yousaf</h3>
                    <p><strong>Specialization:</strong> Naturopathy</p>
                    <p>Dr. Yousaf has 15 years of experience in naturopathic medicine, focusing on herbal remedies and nutritional counseling.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="therapist-card text-center">
                    <div class="therapist-image-container">
                        <img src="images\Sanjay Gupta.jpg" alt="Dr. Sanjay Gupta Profile" class="therapist-circle-image">
                    </div>
                    <i class="bi bi-check-circle-fill icon"></i>
                    <h3>Dr. Sanjay Gupta</h3>
                    <p><strong>Specialization:</strong> Reiki & Energy Healing</p>
                    <p>A Reiki master with 10 years of practice, Dr. Gupta helps clients achieve emotional and physical balance through energy work.</p>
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