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
$THERAPIST_ID = (int)$_SESSION['therapist_id'];  // This is users.id — use directly!

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dow = (int)($_POST['day_of_week'] ?? -1);
    $start = $_POST['start_time'] ?? '';
    $end = $_POST['end_time'] ?? '';
    
    if ($dow >= 0 && $dow <= 6 && $start && $end) {
        // Fixed: Use 'therapist_id' and prepared statement
        $stmt = $conn->prepare("INSERT INTO therapist_availability (therapist_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $THERAPIST_ID, $dow, $start, $end);  // iiss: int for therapist_id
        $stmt->execute();
        $msg = 'Availability added.';
    }
}

if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    // Fixed: Use prepared statement with 'therapist_id'
    $stmt = $conn->prepare("DELETE FROM therapist_availability WHERE id = ? AND therapist_id = ?");
    $stmt->bind_param("ii", $id, $THERAPIST_ID);
    $stmt->execute();
    $msg = 'Availability removed.';
}

include 'includes/sidebar.php';
?>

<h2>Availability</h2>

<?php if ($msg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form class="row g-2 mb-3" method="post">
    <div class="col-md-3">
        <label class="form-label">Day</label>
        <select name="day_of_week" class="form-select">
            <option value="0">Sunday</option>
            <option value="1">Monday</option>
            <option value="2">Tuesday</option>
            <option value="3">Wednesday</option>
            <option value="4">Thursday</option>
            <option value="5">Friday</option>
            <option value="6">Saturday</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Start</label>
        <input type="time" name="start_time" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label">End</label>
        <input type="time" name="end_time" class="form-control">
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary w-100">Add</button>
    </div>
</form>

<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>Day</th>
            <th>Start</th>
            <th>End</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Fixed: Use 'therapist_id = ?' with prepared statement (line ~81)
        $stmt = $conn->prepare("SELECT * FROM therapist_availability WHERE therapist_id = ? ORDER BY day_of_week, start_time");
        $stmt->bind_param("i", $THERAPIST_ID);
        $stmt->execute();
        $res = $stmt->get_result();
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        while ($r = $res->fetch_assoc()): 
        ?>
        <tr>
            <td><?= $days[(int)$r['day_of_week']] ?></td>
            <td><?= htmlspecialchars($r['start_time']) ?></td>
            <td><?= htmlspecialchars($r['end_time']) ?></td>
            <td>
                <a class="btn btn-sm btn-danger" href='?del=<?= (int)$r['id'] ?>' onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>