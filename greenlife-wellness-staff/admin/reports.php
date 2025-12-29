<?php
session_start();
include_once '../php/config.php';


// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

include 'includes/sidebar.php'; 
?>

<h1>Analytics & Reporting</h1>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Revenue Report</h5>
                <canvas id="revenueChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Appointment Trends</h5>
                <canvas id="appointmentsChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Program Performance</h5>
                <canvas id="programsChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Therapist Performance</h5>
                <canvas id="therapistsChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h5 class="card-title">Export Reports</h5>
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>Appointment Report</h6>
                        <button class="btn btn-primary mt-2" onclick="exportReport('appointments')">
                            Export CSV
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>Revenue Report</h6>
                        <button class="btn btn-primary mt-2" onclick="exportReport('revenue')">
                            Export CSV
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>Client Report</h6>
                        <button class="btn btn-primary mt-2" onclick="exportReport('clients')">
                            Export CSV
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>Therapist Report</h6>
                        <button class="btn btn-primary mt-2" onclick="exportReport('therapists')">
                            Export CSV
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fetch and display analytics data
document.addEventListener('DOMContentLoaded', function() {
    ajaxRequest('../php/get_metrics.php', 'GET', {}, function(response) {
        // Revenue by Service Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueLabels = response.revenue_by_service.map(item => item.service);
        const revenueData = response.revenue_by_service.map(item => item.total);
        
        new Chart(revenueCtx, {
            type: 'pie',
            data: {
                labels: revenueLabels,
                datasets: [{
                    data: revenueData,
                    backgroundColor: ['#213448', '#547792', '#94B4C1', '#ECEFCA', '#a1c1b4']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    title: {
                        display: true,
                        text: 'Revenue by Service'
                    }
                }
            }
        });

        // Appointments Trend Chart
        const appointmentsCtx = document.getElementById('appointmentsChart').getContext('2d');
        const appointmentsLabels = response.appointments_trend.map(item => item.date);
        const appointmentsData = response.appointments_trend.map(item => item.count);
        
        new Chart(appointmentsCtx, {
            type: 'line',
            data: {
                labels: appointmentsLabels,
                datasets: [{
                    label: 'Appointments',
                    data: appointmentsData,
                    borderColor: '#213448',
                    tension: 0.1,
                    fill: true,
                    backgroundColor: 'rgba(33, 52, 72, 0.1)'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Appointments Trend (Last 30 Days)'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
});

function exportReport(type) {
    window.location.href = `../php/export_report.php?type=${type}`;
}
</script>

<?php include 'includes/footer.php'; ?>