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

<h2>Admin Announcements</h2>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($conn->query("SHOW TABLES LIKE 'announcements'")->num_rows) {
                        // FIXED: Removed the target_audience filter since the column doesn't exist
                        $res = $conn->query("SELECT created_at, title, message 
                                           FROM announcements 
                                           ORDER BY id DESC 
                                           LIMIT 10");
                        while ($r = $res->fetch_assoc()) {
                            echo '<tr>
                                    <td>'.htmlspecialchars($r['created_at']).'</td>
                                    <td>'.htmlspecialchars($r['title']).'</td>
                                    <td>'.htmlspecialchars($r['message']).'</td>
                                  </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="3">No announcements.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>