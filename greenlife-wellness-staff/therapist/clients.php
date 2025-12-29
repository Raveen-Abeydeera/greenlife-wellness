<?php
session_start();
include_once '../php/config.php';
include '../php/therapist_migrations.php';

// Check if user is logged in as therapist
if (!isset($_SESSION['therapist_id']) || ($_SESSION['role'] ?? '') !== 'therapist') {
    header('Location: login.php');
    exit;
}

glw_run_therapist_migrations($conn);
$THERAPIST_ID = (int)$_SESSION['therapist_id'];


include 'includes/sidebar.php';
?>

<h1>Client Management</h1>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">My Clients</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Client Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Last Session</th>
                        <th>Sessions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_stmt = $conn->prepare("SELECT u.*, MAX(a.date) as last_session, COUNT(a.id) as session_count
                                      FROM users u
                                      JOIN appointments a ON u.id = a.client_id
                                      WHERE a.therapist_id = ?
                                      GROUP BY u.id
                                      ORDER BY last_session DESC");
                    $q_stmt->bind_param("i", $THERAPIST_ID);
                    $q_stmt->execute();
                    $q = $q_stmt->get_result();
                    while ($client = $q->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($client['fullname']) ?></td>
                        <td><?= htmlspecialchars($client['email']) ?></td>
                        <td><?= htmlspecialchars($client['phone'] ?? 'N/A') ?></td>
                        <td><?= $client['last_session'] ? date('M j, Y', strtotime($client['last_session'])) : 'Never' ?></td>
                        <td><?= $client['session_count'] ?></td>
                        <td>
                            <button class="btn btn-sm btn-info">View Profile</button>
                            <button class="btn btn-sm btn-primary">View Notes</button>
                            <button class="btn btn-sm btn-success">Message</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h5 class="card-title">Client Progress Overview</h5>
        <canvas id="clientProgressChart" height="200"></canvas>
    </div>
</div>

<script>
// Client Progress Chart
const clientProgressCtx = document.getElementById('clientProgressChart').getContext('2d');
new Chart(clientProgressCtx, {
    type: 'bar',
    data: {
        labels: ['Client A', 'Client B', 'Client C', 'Client D', 'Client E'],
        datasets: [{
            label: 'Session Attendance',
            data: [12, 8, 6, 10, 7],
            backgroundColor: '#213448'
        }, {
            label: 'Wellness Score',
            data: [7, 8, 6, 9, 8],
            backgroundColor: '#547792'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>

