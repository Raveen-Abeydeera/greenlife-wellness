<?php require __DIR__ . '/config/pdo.php'; require __DIR__ . '/lib/security.php'; ensure_csrf_token(); ?>
<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - GreenLife Wellness</title>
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
        <img src="images\contact.jpg" alt="Contact background" class="hero-image">
        <div class="hero-content">
            <h1><i class="bi bi-envelope me-2"></i>Contact Us</h1>
            <p>Reach out to our team for any inquiries.</p>
        </div>
    </div>

    <div class="container my-5">
        <h2 class="text-center"><i class="bi bi-telephone me-2"></i>Get in Touch</h2>
        <div class="row gx-3 justify-content-center">
            <div class="col-md-6">
                <div class="card p-3">
                    <i class="bi bi-geo-alt icon"></i>
                    <h3>Address</h3>
                    <p>123 Wellness Road, Colombo, Sri Lanka</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3">
                    <i class="bi bi-envelope icon"></i>
                    <h3>Email</h3>
                    <p>info@greenlifewellness.lk</p>
                </div>
            </div>
        </div>
        <h2 class="text-center mt-5"><i class="bi bi-envelope me-2"></i>inquiryForm</h2>
        <form id="inquiryForm" class="w-50 mx-auto">
            <div class="mb-3">
                <label for="name" class="form-label"><i class="bi bi-person me-2"></i>Name</label>
                <input type="text" class="form-control" id="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label"><i class="bi bi-envelope me-2"></i>Email</label>
                <input type="email" class="form-control" id="email" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label"><i class="bi bi-chat-text me-2"></i>Message</label>
                <textarea class="form-control" id="message" required></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100"><i class="bi bi-send me-2"></i>Submit</button>
        </form>

        <h2 class="text-center mt-5">FAQ</h2>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        How do I book an appointment?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Visit the Book Appointment page and select your preferred service and time.
                    </div>
                </div>
            </div>
            <!-- New FAQ 2 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        What payment methods do you accept?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        We accept cash, credit/debit cards, and online bank transfers.
                    </div>
                </div>
            </div>
            <!-- New FAQ 3 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Can I reschedule or cancel my appointment?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        Yes, you can reschedule or cancel your appointment up to 24 hours in advance via your account or by contacting us.
                    </div>
                </div>
            </div>
            <!-- New FAQ 4 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                        Do you offer wellness programs for groups?
                    </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        Yes, we offer customized wellness programs for corporate groups and families. Please contact us for details.
                    </div>
                </div>
            </div>
            <!-- New FAQ 5 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                        Are your therapists certified?
                    </button>
                </h2>
                <div id="faq5" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        All our therapists are certified professionals with extensive experience in their respective fields.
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