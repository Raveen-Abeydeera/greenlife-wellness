// Confirmation for delete/cancel actions
function confirmDelete() {
    return confirm("Are you sure you want to delete this record?");
}

function confirmCancel() {
    return confirm("Do you really want to cancel this session?");
}

// Initialize FullCalendar
function initCalendar(calendarEl, eventsUrl) {
    if (typeof FullCalendar === 'undefined' || typeof FullCalendar.Calendar === 'undefined') {
        console.warn('FullCalendar not loaded — calendar initialization skipped.');
        return null;
    }

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: eventsUrl,
        eventClick: function(info) {
            alert('Event: ' + info.event.title + '\nStatus: ' + info.event.extendedProps.status);
        }
    });
    calendar.render();
    return calendar;
}

// Initialize Charts
function initRevenueChart(ctx, data) {
    return new Chart(ctx, {
        type: 'pie',
        data: {
            labels: data.labels,
            datasets: [{
                data: data.values,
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
}

function initProgressChart(ctx, labels, data) {
    return new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Progress',
                data: data,
                backgroundColor: '#213448'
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
}

// AJAX helper functions
function ajaxRequest(url, method, data, successCallback, errorCallback) {
    const xhr = new XMLHttpRequest();
    xhr.open(method, url, true);

    let payload;

    if (data instanceof FormData) {
        payload = data;
    } else if (typeof data === 'object') {
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        payload = new URLSearchParams(data).toString();
    } else {
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        payload = data;
    }

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    successCallback && successCallback(JSON.parse(xhr.responseText));
                } catch (e) {
                    errorCallback && errorCallback(xhr.status, "Invalid JSON");
                }
            } else {
                errorCallback && errorCallback(xhr.status, xhr.statusText);
            }
        }
    };

    xhr.send(payload);
}


// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let valid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            valid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return valid;
}

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show`;
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Mobile menu toggle
function initMobileMenu() {
    const sidebar = document.querySelector('.sidebar');
    const content = document.querySelector('.content');
    
    // Create mobile menu button
    const mobileMenuBtn = document.createElement('button');
    mobileMenuBtn.className = 'mobile-menu-btn d-md-none';
    mobileMenuBtn.innerHTML = '☰';
    mobileMenuBtn.onclick = function() {
        sidebar.classList.toggle('active');
    };
    
    document.body.appendChild(mobileMenuBtn);
    
    // Close menu when clicking outside
    content.addEventListener('click', function() {
        if (sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    });
}

// Initialize mobile menu when document is loaded
document.addEventListener('DOMContentLoaded', function() {
    initMobileMenu();
});


// Bind appointment cancel buttons
function bindCancelButtons(){
  document.querySelectorAll('.btn-cancel-appointment').forEach(function(btn){
    btn.addEventListener('click', function(e){
      var id = this.getAttribute('data-id');
      if(!confirm('Are you sure you want to cancel this appointment?')) return;

      // ✅ Use FormData so PHP receives it correctly
      var formData = new FormData();
      formData.append('id', id);
      if (window.csrfToken) formData.append('csrf_token', window.csrfToken);

      fetch('../php/cancel_appointment.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(resp => {
        if(resp && resp.success){
          showNotification('Appointment cancelled', 'success');

          // update badge + disable button
          var row = btn.closest('tr');
          if(row){
            var badge = row.querySelector('span.badge');
            if(badge){
              badge.className = 'badge bg-danger';
              badge.textContent = 'Cancelled';
            }
            btn.disabled = true;
            btn.textContent = 'Cancelled';
          }
        } else {
          showNotification('Cancel failed: ' + (resp && resp.error ? resp.error : 'Unknown'), 'danger');
        }
      })
      .catch(() => showNotification('Server error while cancelling', 'danger'));
    });
  });
}

document.addEventListener('DOMContentLoaded', function() {
    const filter = document.getElementById('statusFilter');
    if (!filter) return;

    filter.addEventListener('change', function() {
        const value = this.value.toLowerCase();
        document.querySelectorAll('table tbody tr').forEach(row => {
            const statusCell = row.querySelector('td:nth-child(5) span');
            if (!statusCell) return;

            const status = statusCell.textContent.trim().toLowerCase();

            if (value === '' || status === value) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});


// ensure binding runs on DOMContentLoaded
document.addEventListener('DOMContentLoaded', function(){
  try { bindCancelButtons(); } catch(e) { /* ignore */ }
});
