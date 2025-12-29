<?php
session_start();
require_once '../php/config.php';
require_once '../php/therapist_migrations.php';

// Check if user is logged in as therapist
if (!isset($_SESSION['therapist_id']) || ($_SESSION['role'] ?? '') !== 'therapist') {
    header('Location: login.php');
    exit;
}

glw_run_therapist_migrations($conn);
$THERAPIST_ID = (int)$_SESSION['therapist_id'];

// Get therapist profile
$stmt = $conn->prepare("SELECT id FROM therapists WHERE user_id = ?");
$stmt->bind_param("i", $THERAPIST_ID);
$stmt->execute();
$result = $stmt->get_result();
$therapist = $result->fetch_assoc();

// If therapist profile doesn't exist, create a default one
if (!$therapist) {
    $defaultSpecialization = "Wellness Therapy";
    $defaultBio = "Certified wellness therapist at GreenLife Wellness";
    
    $stmt2 = $conn->prepare("INSERT INTO therapists (user_id, specialization, bio) VALUES (?, ?, ?)");
    $stmt2->bind_param("iss", $THERAPIST_ID, $defaultSpecialization, $defaultBio);
    
    if (!$stmt2->execute()) {
        die("Error creating therapist profile. Please contact administrator.");
    }
}


// Include therapist sidebar
include __DIR__ . '/includes/sidebar.php';
?>

<h1>Therapist Dashboard - Welcome <?= htmlspecialchars($_SESSION['fullname'] ?? 'Therapist') ?></h1>

<div class="row">
    <!-- Today's Sessions -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Today's Sessions</h5>
                <h3><?php
                $stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE therapist_id = ? AND DATE(date) = CURDATE()");
                $stmt->bind_param("i", $THERAPIST_ID);
                $stmt->execute();
                $result = $stmt->get_result();
                $row = $result->fetch_assoc();
                echo $row['total'] ?? 0;
                ?></h3>
            </div>
        </div>
    </div>

    <!-- Weekly Sessions -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">This Week</h5>
                <h3><?php
                $stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE therapist_id = ? AND YEARWEEK(date, 1) = YEARWEEK(CURDATE(), 1)");
                $stmt->bind_param("i", $THERAPIST_ID);
                $stmt->execute();
                $result = $stmt->get_result();
                $row = $result->fetch_assoc();
                echo $row['total'] ?? 0;
                ?></h3>
            </div>
        </div>
    </div>

    <!-- Client Retention -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Client Retention</h5>
                <h3><?php
                // First get total distinct clients
                $stmt = $conn->prepare("SELECT COUNT(DISTINCT client_id) as total_clients FROM appointments WHERE therapist_id = ?");
                $stmt->bind_param("i", $THERAPIST_ID);
                $stmt->execute();
                $totalResult = $stmt->get_result();
                $totalClients = $totalResult->fetch_assoc()['total_clients'] ?? 0;
                
                if ($totalClients > 0) {
                    $stmt = $conn->prepare("
                        SELECT COUNT(DISTINCT client_id) as returning_clients
                        FROM appointments 
                        WHERE therapist_id = ?
                        AND client_id IN (
                            SELECT client_id FROM appointments
                            WHERE therapist_id = ?
                            GROUP BY client_id
                            HAVING COUNT(*) > 1
                        )
                    ");
                    $stmt->bind_param("ii", $THERAPIST_ID, $THERAPIST_ID);
                    $stmt->execute();
                    $returningResult = $stmt->get_result();
                    $returningClients = $returningResult->fetch_assoc()['returning_clients'] ?? 0;
                    
                    $retentionRate = round(($returningClients / $totalClients) * 100);
                } else {
                    $retentionRate = 0;
                }
                echo $retentionRate . '%';
                ?></h3>
            </div>
        </div>
    </div>

    <!-- Average Rating -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Average Rating</h5>
                <h3>4.8/5</h3>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Upcoming Appointments</h5>
                <div class="list-group">
                    <?php
                    $stmt = $conn->prepare("
                        SELECT a.*, u.fullname as client_name, s.name as service_name
                        FROM appointments a
                        JOIN users u ON a.client_id = u.id
                        JOIN services s ON a.service_id = s.id
                        WHERE a.therapist_id = ?
                        AND a.date >= NOW()
                        ORDER BY a.date
                        LIMIT 5
                    ");
                    $stmt->bind_param("i", $THERAPIST_ID);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        while ($appt = $result->fetch_assoc()):
                    ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><?= htmlspecialchars($appt['client_name']) ?></h5>
                            <small><?= date('M j, g:i A', strtotime($appt['date'])) ?></small>
                        </div>
                        <p class="mb-1"><?= htmlspecialchars($appt['service_name']) ?></p>
                        <small class="text-<?= 
                            $appt['status'] == 'completed' ? 'success' : 
                            ($appt['status'] == 'cancelled' ? 'danger' : 'warning')
                        ?>"><?= ucfirst($appt['status']) ?></small>
                    </div>
                    <?php 
                        endwhile;
                    } else {
                        echo '<div class="list-group-item text-center text-muted">No upcoming appointments</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Client Progress</h5>
                <canvas id="progressChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Client Progress Chart
const progressCtx = document.getElementById('progressChart').getContext('2d');
new Chart(progressCtx, {
    type: 'bar',
    data: {
        labels: ['Client A', 'Client B', 'Client C', 'Client D'],
        datasets: [{
            label: 'Stress Level (1-10)',
            data: [7, 5, 4, 3],
            backgroundColor: '#213448'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                max: 10
            }
        }
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

