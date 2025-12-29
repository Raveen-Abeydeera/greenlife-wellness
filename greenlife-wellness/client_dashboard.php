<?php require __DIR__ . '/config/pdo.php'; require __DIR__ . '/lib/security.php'; ensure_csrf_token(); ?> 
<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); 
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
} ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - GreenLife Wellness</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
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
    <div class="container-custom py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-4 mb-4">
            <div class="d-flex align-items-center gap-4">
                <div>
                    <h1 class="text-3xl font-headline mb-1">Welcome back, <span id="client-name-display"><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['fullname'] ?? $_SESSION['fullName'] ?? ''); ?></span>!</h1>
                    <p class="text-muted-foreground mb-0">Here's your personal wellness dashboard.</p>
                </div>
            </div>
            <a href="booking.php" class="btn-custom btn-primary-custom text-decoration-none">
                <i class="bi bi-plus-circle"></i> Book New Appointment
            </a>
        </div>

        <div class="separator my-4"></div>

        <div class="tabs-container">
            <div class="tabs-list">
                <button class="tab-trigger active" data-tab="dashboard">
                    <i class="bi bi-clipboard"></i> Dashboard
                </button>
                <button class="tab-trigger" data-tab="appointments">
                    <i class="bi bi-calendar"></i> Appointments
                </button>
                <button class="tab-trigger" data-tab="inbox">
                    <i class="bi bi-chat"></i> Inbox
                </button>
                <button class="tab-trigger" data-tab="settings">
                    <i class="bi bi-gear"></i> Settings
                </button>
            </div>

            <!-- Dashboard Tab -->
            <div class="tab-content active" id="dashboard-tab">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <h2 class="mb-4 text-2xl font-headline">Upcoming Appointment Reminders</h2>
                        <div class="card-custom">
                            <div class="card-content-custom p-0">
                                <ul id="appointments-list" class="list-unstyled divide-y mb-0">
                                    <!-- Appointments will be loaded here by JS -->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <h2 class="mb-4 text-2xl font-headline">Announcements</h2>
                        <div class="card-custom">
                            <div class="card-content-custom">
                                <div id="announcements-container">
                                    <!-- Announcements injected by JS -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointments Tab -->
            <div class="tab-content" id="appointments-tab">
                <div class="card-custom">
                    <div class="card-header-custom d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="card-title-custom">Appointment Management</h3>
                            <p class="card-description-custom">View, reschedule, or cancel your upcoming appointments.</p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <select id="appointmentFilter" class="form-control-custom me-2" aria-label="Filter appointments">
                                <option value="all">All</option>
                                <option value="upcoming">Upcoming</option>
                                <option value="past">Past</option>
                            </select>
                            <button id="refreshAppointments" class="btn-custom btn-outline-custom">Refresh</button>
                        </div>
                    </div>
                    <div class="card-content-custom">
                        <ul class="list-unstyled divide-y mb-0" id="appointments-management-list">
                            <!-- Appointment items loaded by JS -->
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Inbox Tab -->
            <div class="tab-content" id="inbox-tab">
                <div class="card-custom">
                    <div class="card-header-custom">
                        <h3 class="card-title-custom">Inquiry Responses</h3>
                        <p class="card-description-custom">View responses to your questions from our team.</p>
                    </div>
                    <div class="card-content-custom" id="inbox-list">
                        <!-- Inbox messages loaded by JS -->
                    </div>
                </div>
            </div>

            <!-- Settings Tab -->
            <div class="tab-content" id="settings-tab">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card-custom">
                            <div class="card-header-custom d-flex align-items-center justify-content-between">
                                <div>
                                    <h3 class="card-title-custom">Profile Details</h3>
                                    <p class="card-description-custom">View and update your personal information.</p>
                                </div>
                                <div>
                                    <button id="edit-profile-btn" class="btn-custom btn-outline-custom">Edit Profile</button>
                                </div>
                            </div>
                            <div class="card-content-custom">
                                <div id="profile-info">
                                    <!-- non-editable profile display -->
                                    <p class="mb-1"><strong>Full Name:</strong> <span id="profile-detail-fullname"></span></p>
                                    <p class="mb-1"><strong>Email:</strong> <span id="profile-detail-email"></span></p>
                                    <p class="mb-1"><strong>Phone:</strong> <span id="profile-detail-phone"></span></p>
                                    <p class="mb-1"><strong>Address:</strong> <span id="profile-detail-address"></span></p>
                                    <p class="mb-1"><strong>Date of Birth:</strong> <span id="profile-detail-dob"></span></p>
                                    <p class="mb-1"><strong>Gender:</strong> <span id="profile-detail-gender"></span></p>
                                    <p class="mb-0"><strong>Medical Conditions:</strong> <span id="profile-detail-conditions"></span></p>
                                </div>

                                <form id="profile-form" class="needs-validation d-none" novalidate>
                                    <?php echo csrf_input(); ?>
                                    <div class="mb-3">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="input-fullname" name="fullname" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email (read-only)</label>
                                        <input type="email" class="form-control" id="input-email" name="email" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="tel" class="form-control" id="input-phone" name="phone">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" id="input-address" name="address"></textarea>
                                    </div>
                                     <div class="mb-3">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" id="input-date_of_birth" name="date_of_birth">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select" id="input-gender" name="gender">
                                            <option value="">Select</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Health Conditions</label>
                                        <textarea class="form-control" id="input-conditions" name="health_conditions"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                    <button type="button" id="cancel-edit-btn" class="btn btn-secondary">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card-custom">
                            <div class="card-header-custom">
                                <h3 class="card-title-custom">Change Password</h3>
                                <p class="card-description-custom">Update your account password.</p>
                            </div>
                            <div class="card-content-custom">
                                <form id="password-form" class="needs-validation" novalidate>
                                <?php echo csrf_input(); ?>
                                    <div class="mb-3">
                                        <label class="form-label">Current Password</label>
                                        <input type="password" class="form-control-custom" name="current_password" required id="input-current-password">
                                        <div class="form-message"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">New Password</label>
                                        <input type="password" class="form-control-custom" name="new_password" required minlength="8" id="input-new-password">
                                        <div id="password-validation-message" class="form-message"></div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control-custom" name="confirm_password" required id="input-confirm-password">
                                        <div class="form-message"></div>
                                    </div>
                                    <button type="submit" class="btn-custom btn-secondary-custom">
                                        <i class="bi bi-shield"></i> Update Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="js/client-dashboard.js"></script>

    <footer class="footer py-5">
    <div class="container">
        <div class="row gy-4">
            <!-- Brand and Description -->
            <div class="col-md-4">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-hourglass-split fa-lg me-2 icon"></i>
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


<!-- Booking Modal (added to support JS booking features) -->
<div class="modal fade" id="bookAppointmentModal" tabindex="-1" aria-labelledby="bookAppointmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bookAppointmentModalLabel"><i class="bi bi-calendar-plus me-2"></i> Book Appointment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="book-appointment-form" class="needs-validation" novalidate>
          <?php echo csrf_input(); ?>
          <div class="mb-3">
            <label class="form-label">Service</label>
            <input id="modalService" class="form-control-custom" name="service" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Therapist</label>
            <input id="modalTherapist" class="form-control-custom" name="therapist">
          </div>
          <div class="mb-3">
            <label class="form-label">Date & Time</label>
            <input id="modalDate" type="datetime-local" class="form-control-custom" name="datetime" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea id="modalNotes" class="form-control-custom" name="notes"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" id="submitAppointment" class="btn-custom btn-primary-custom">Book Appointment</button>
        <button type="button" class="btn-custom btn-outline-custom" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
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

// Simple tab switching (also appended/enhanced in client-dashboard.js)
(function() {
    function activateTab(name) {
        document.querySelectorAll('.tab-trigger').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.tab === name);
        });
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.toggle('active', tab.id === name + '-tab');
        });
    }
    document.querySelectorAll('.tab-trigger').forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.tab));
    });
})();
</script>
</body>
</html>

