<?php
session_start();
include_once '../php/config.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

$statusFilter = $_GET['status'] ?? '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10; // records per page
$offset = ($page - 1) * $limit;

$where = '';
if ($statusFilter && in_array($statusFilter, ['scheduled','completed','cancelled'])) {
    $where = "WHERE a.status = '".$conn->real_escape_string($statusFilter)."'";
}

$countSql = "SELECT COUNT(*) as total FROM appointments a $where";
$totalResult = $conn->query($countSql);
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);


include 'includes/sidebar.php'; 
?>

<h1>Appointment Management</h1>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title">Calendar View</h5>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAppointmentModal">
                Add New Appointment
            </button>
        </div>
        <div id='calendar'></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Appointments List</h5>
        <div class="d-flex justify-content-end mb-3">
            <form method="get" id="filterForm">
                <select name="status" id="statusFilter" class="form-select" style="width:200px;" onchange="document.getElementById('filterForm').submit()">
                    <option value="">All Appointments</option>
                    <option value="scheduled" <?= (($_GET['status'] ?? '') === 'scheduled') ? 'selected' : '' ?>>Scheduled</option>
                    <option value="completed" <?= (($_GET['status'] ?? '') === 'completed') ? 'selected' : '' ?>>Completed</option>
                    <option value="cancelled" <?= (($_GET['status'] ?? '') === 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <thead>
                        <tr>
                          <th>Client</th>
                          <th>Therapist</th>
                          <th>Service</th>
                          <th>Date & Time</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                    </thead>
                </thead>
                <tbody>
                    <?php
                    $statusFilter = $_GET['status'] ?? '';
                    $sql = "SELECT a.*, 
                          uc.fullname as client_name, 
                          ut.fullname as therapist_name,
                          s.name as service_name
                           FROM appointments a
                           JOIN users uc ON a.client_id = uc.id
                           JOIN users ut ON a.therapist_id = ut.id
                           JOIN services s ON a.service_id = s.id
                           $where
                           ORDER BY a.date DESC
                           LIMIT $limit OFFSET $offset";
                          $q = $conn->query($sql);
                        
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
                        <td>
                            <?php if ($appt['status'] === 'scheduled'): ?>
                            <button type="button" class="btn btn-sm btn-danger btn-cancel-appointment" data-id="<?= (int)$appt['id'] ?>">Cancel</button>
                            <?php else: ?>
                            <button type="button" class="btn btn-sm btn-secondary" disabled>
                                <?= ucfirst($appt['status']) ?>
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                
            </table>
            <?php if ($totalPages > 1): ?>
            <nav>
               <ul class="pagination justify-content-center">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                     <a class="page-link" href="?status=<?= urlencode($statusFilter) ?>&page=<?= $page-1 ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                     <a class="page-link" href="?status=<?= urlencode($statusFilter) ?>&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                  <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?status=<?= urlencode($statusFilter) ?>&page=<?= $page+1 ?>">Next</a>
              </li>
             </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Appointment Modal -->
<div class="modal fade" id="addAppointmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addAppointmentForm">
                    <div class="mb-3">
                        <label class="form-label">Client</label>
                        <select class="form-select" name="client_id" required>
                            <option value="">Select Client</option>
                            <?php
                            $q = $conn->query("SELECT id, fullname FROM users WHERE role = 'client'");
                            while ($client = $q->fetch_assoc()):
                            ?>
                            <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['fullname']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Therapist</label>
                        <select class="form-select" name="therapist_id" required>
                            <option value="">Select Therapist</option>
                            <?php
                            $q = $conn->query("SELECT u.id, u.fullname FROM users u JOIN therapists t ON u.id = t.user_id WHERE u.role = 'therapist'");
                            while ($therapist = $q->fetch_assoc()):
                            ?>
                            <option value="<?= $therapist['id'] ?>"><?= htmlspecialchars($therapist['fullname']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service</label>
                        <select class="form-select" name="service_id" required>
                            <option value="">Select Service</option>
                            <?php
                            $q = $conn->query("SELECT id, name FROM services WHERE is_active = 1");
                            while ($service = $q->fetch_assoc()):
                            ?>
                            <option value="<?= $service['id'] ?>"><?= htmlspecialchars($service['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date & Time</label>
                        <input type="datetime-local" class="form-control" name="date" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="addAppointment()">Save Appointment</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    initCalendar(calendarEl, '../php/get_appointments.php');
});

function addAppointment() {
    if (validateForm('addAppointmentForm')) {
        const formData = new FormData(document.getElementById('addAppointmentForm'));
        
        ajaxRequest('../php/add_appointment.php', 'POST', formData, function(response) {
            if (response.success) {
                showNotification('Appointment added successfully', 'success');
                $('#addAppointmentModal').modal('hide');
                location.reload();
            } else {
                showNotification('Error: ' + response.error, 'danger');
            }
        }, function(status, error) {
            showNotification('Error: ' + error, 'danger');
        });
    }
}

document.addEventListener("DOMContentLoaded", function () {
    // Bind cancel buttons
    document.querySelectorAll(".btn-cancel-appointment").forEach(btn => {
        btn.addEventListener("click", function () {
            const id = this.getAttribute("data-id");
            if (!id) return;

            if (!confirm("Are you sure you want to cancel this appointment?")) return;

            const formData = new FormData();
            formData.append("id", id);
            if (window.csrfToken) {
                formData.append("csrf_token", window.csrfToken);
            }

            fetch("../php/cancel_appointment.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification("Appointment cancelled successfully", "success");
                    // Update row in table
                    const row = document.querySelector(`.btn-cancel-appointment[data-id="${id}"]`).closest("tr");
                    if (row) {
                        row.querySelector("td:nth-child(5)").innerHTML = '<span class="badge bg-danger">Cancelled</span>';
                        this.disabled = true;
                        this.textContent = "Cancelled";
                    }
                } else {
                    showNotification("Error: " + (data.error || "Unable to cancel appointment"), "danger");
                }
            })
            .catch(err => {
                console.error("Cancel failed", err);
                showNotification("Cancel request failed", "danger");
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>