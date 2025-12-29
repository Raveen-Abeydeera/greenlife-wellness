<?php
session_start();
include_once '../php/config.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle settings update
    $setting_name = $_POST['setting_name'] ?? '';
    $setting_value = $_POST['setting_value'] ?? '';
    
    // In a real application, you would save these to a settings table
    $success = 'Settings updated successfully.';
    logAction('update_settings', "Updated setting: $setting_name");
}

include 'includes/sidebar.php'; 
?>

<h1>Customizations</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Dashboard Widgets</h5>
                <form method="POST">
                    <input type="hidden" name="setting_name" value="dashboard_widgets">
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="setting_value[]" value="revenue" checked>
                        <label class="form-check-label">Revenue Widget</label>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="setting_value[]" value="appointments" checked>
                        <label class="form-check-label">Appointments Widget</label>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="setting_value[]" value="clients" checked>
                        <label class="form-check-label">Clients Widget</label>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="setting_value[]" value="therapists" checked>
                        <label class="form-check-label">Therapists Widget</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Save Widget Settings</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">System Settings</h5>
                <form method="POST">
                    <input type="hidden" name="setting_name" value="system_settings">
                    
                    <div class="mb-3">
                        <label class="form-label">Clinic Name</label>
                        <input type="text" class="form-control" name="setting_value[clinic_name]" value="GreenLife Wellness">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Clinic Address</label>
                        <textarea class="form-control" name="setting_value[clinic_address]" rows="2">123 Wellness Street, Health City</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Contact Email</label>
                        <input type="email" class="form-control" name="setting_value[contact_email]" value="info@greenlifewellness.com">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Contact Phone</label>
                        <input type="tel" class="form-control" name="setting_value[contact_phone]" value="+1 (555) 123-4567">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Save System Settings</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h5 class="card-title">Theme Customization</h5>
        <form method="POST">
            <input type="hidden" name="setting_name" value="theme_settings">
            
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Primary Color</label>
                        <input type="color" class="form-control" name="setting_value[primary_color]" value="#213448">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Secondary Color</label>
                        <input type="color" class="form-control" name="setting_value[secondary_color]" value="#547792">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Accent Color</label>
                        <input type="color" class="form-control" name="setting_value[accent_color]" value="#ECEFCA">
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Theme Settings</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>