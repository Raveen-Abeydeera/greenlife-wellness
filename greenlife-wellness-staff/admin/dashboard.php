<?php 
// Include config first
include_once '../php/config.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

// Include the sidebar
include __DIR__ . '/includes/sidebar.php'; 
?>

<h1>Overview Metrics</h1>

<div class="row">
    <!-- Total Appointments -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Total Appointments</h5>
                <h3><?php
                $q = $conn->query('SELECT COUNT(*) as total FROM appointments');
                echo $q->fetch_assoc()['total'];
                ?></h3>
            </div>
        </div>
    </div>

    <!-- Active Clients -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Active Clients</h5>
                <h3><?php
                $q = $conn->query('SELECT COUNT(DISTINCT client_id) as total FROM appointments WHERE date >= NOW() - INTERVAL 90 DAY');
                echo $q->fetch_assoc()['total'];
                ?></h3>
            </div>
        </div>
    </div>

    <!-- Revenue -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Total Revenue</h5>
                <h3>LKR <?php
                $q = $conn->query("SELECT COALESCE(SUM(s.price), 0) as total FROM appointments a JOIN services s ON a.service_id = s.id WHERE a.status = 'completed'");
                echo number_format($q->fetch_assoc()['total'], 2);
                ?></h3>
            </div>
        </div>
    </div>

    <!-- Therapist Sessions -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Therapist Sessions</h5>
                <h3><?php
                $q = $conn->query('SELECT COUNT(*) as total FROM appointments WHERE date >= CURDATE() - INTERVAL 30 DAY');
                echo $q->fetch_assoc()['total'];
                ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Program Participation -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Program Enrollment</h5>
                <?php
                // Check if programs table exists
                $programsExist = $conn->query("SHOW TABLES LIKE 'programs'")->num_rows > 0;
                
                if ($programsExist) {
                    $q = $conn->query("SELECT p.name, COUNT(pe.id) as enrollments 
                                      FROM programs p 
                                      LEFT JOIN program_enrollments pe ON p.id = pe.program_id 
                                      GROUP BY p.id");
                    if ($q->num_rows > 0) {
                        while ($program = $q->fetch_assoc()):
                ?>
                <div class="d-flex justify-content-between mb-2">
                    <span><?= htmlspecialchars($program['name']) ?></span>
                    <span class="badge bg-primary"><?= $program['enrollments'] ?> enrolled</span>
                </div>
                <?php 
                        endwhile;
                    } else {
                        echo '<p>No programs found.</p>';
                    }
                } else {
                    echo '<p>Programs feature not setup yet.</p>';
                }
                ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Revenue by Service</h5>
                <canvas id="revenueChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Appointments -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Recent Appointments</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Therapist</th>
                                <th>Service</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = $conn->query("SELECT a.*, 
                                             uc.fullname as client_name, 
                                             ut.fullname as therapist_name,
                                             s.name as service_name
                                      FROM appointments a
                                      JOIN users uc ON a.client_id = uc.id
                                      JOIN users ut ON a.therapist_id = ut.id
                                      JOIN services s ON a.service_id = s.id
                                      ORDER BY a.date DESC
                                      LIMIT 5");
                            while ($appt = $q->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($appt['client_name']) ?></td>
                                <td><?= htmlspecialchars($appt['therapist_name']) ?></td>
                                <td><?= htmlspecialchars($appt['service_name']) ?></td>
                                <td><?= date('M j, Y g:i A', strtotime($appt['date'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $appt['status'] == 'completed' ? 'success' : 
                                        ($appt['status'] == 'cancelled' ? 'danger' : 'warning')
                                    ?>">
                                        <?= ucfirst($appt['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Revenue by Service Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'pie',
    data: {
        labels: ['Ayurvedic Therapy', 'Yoga & Meditation', 'Nutrition & Diet', 'Physiotherapy', 'Massage Therapy'],
        datasets: [{
            data: [5000, 3000, 4000, 4500, 3500],
            backgroundColor: ['#213448', '#547792', '#94B4C1', '#ECEFCA', '#a1c1b4']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
            }
        }
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>