// client-dashboard.js
document.addEventListener('DOMContentLoaded', function() {

// Get CSRF token from hidden input (inserted server-side via csrf_input())
function getCsrfToken() {
    var el = document.querySelector('input[name="csrf_token"]');
    return el ? el.value : '';
}

    checkLoginStatus();

    loadUserProfile();
    loadAppointments();
    loadMessages();
    loadUpcomingAppointments();


    document.getElementById('edit-profile-btn').addEventListener('click', toggleProfileEdit);
    document.getElementById('cancel-edit-btn').addEventListener('click', toggleProfileEdit);
    document.getElementById('refreshAppointments').addEventListener('click', loadAppointments);
    document.getElementById('appointmentFilter').addEventListener('change', loadAppointments);
    const submitApptBtn = document.getElementById('submitAppointment');
    if (submitApptBtn) submitApptBtn.addEventListener('click', bookAppointmentFromModal);

    // Profile form submit handler (moved inside DOMContentLoaded for safety)
    const profileForm = document.getElementById("profile-form");
    if (profileForm) {
        profileForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            const formData = new FormData(profileForm);
            
            const response = await fetch("php/update_profile.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (result.status === "success") {
                alert("Profile updated successfully!");
                loadUserProfile(); // Re-fetch and display the updated profile data
                toggleProfileEdit(); // Switch back to the display view
            } else {
                alert("Error updating profile: " + (result.message || result.error));
            }
        });
    }
});

function checkLoginStatus() {
    fetch('php/check_session.php')
        .then(response => response.json())
        .then(data => {
            if (data.status !== 'logged_in' || data.user_role !== 'client') {
                window.location.href = 'login.php';
            }
        })
        .catch(error => {
            console.error('Error checking session:', error);
            window.location.href = 'login.php';
        });
}

function loadUserProfile() {
  fetch('php/get_profile.php')
    .then(r => r.json())
    .then(data => {
      if (data.status === 'success' && data.user) {
        const user = data.user;
        
        // Update the main welcome message
        document.getElementById('client-name-display').textContent = user.fullname || '';

        // Update the non-editable profile display section with corrected IDs
        document.getElementById('profile-detail-fullname').textContent = user.fullname || '';
        document.getElementById('profile-detail-email').textContent = user.email || '';
        document.getElementById('profile-detail-phone').textContent = user.phone || '';
        document.getElementById('profile-detail-address').textContent = user.address || '';
        document.getElementById('profile-detail-dob').textContent = user.date_of_birth || '';
        document.getElementById('profile-detail-gender').textContent = user.gender || '';
        document.getElementById('profile-detail-conditions').textContent = user.health_conditions || '';
        
        // Pre-fill the editable form fields for a better UX
        document.getElementById('input-fullname').value = user.fullname || '';
        document.getElementById('input-email').value = user.email || '';
        document.getElementById('input-phone').value = user.phone || '';
        document.getElementById('input-address').value = user.address || '';
        document.getElementById('input-date_of_birth').value = user.date_of_birth || '';
        document.getElementById('input-gender').value = user.gender || '';
        document.getElementById('input-conditions').value = user.health_conditions || '';

      }
    });
}

function loadAppointments() {
    const filter = document.getElementById('appointmentFilter').value;
    const appointmentsList = document.getElementById('appointments-management-list');
    if (!appointmentsList) return;

    fetch(`php/get_appointments.php?filter=${filter}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success' && data.appointments.length > 0) {
                let html = '';

                data.appointments.forEach(appointment => {
                    const appointmentDate = new Date(appointment.date);
                    const now = new Date();
                    const isPast = appointmentDate < now;
                    const isCancelled = appointment.status === 'cancelled';

                    html += `
                    <li class="p-3 d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="fw-bold mb-1">${appointment.service_name}</h6>
                            <p class="text-muted-foreground mb-1 small">with ${appointment.therapist_name}</p>
                            <p class="text-muted-foreground mb-2 small">${formatDateTime(appointment.date)}</p>
                            <span class="badge-custom" style="background-color: ${getStatusColor(appointment.status)}; color: white;">
                                ${appointment.status}
                            </span>
                        </div>
                        ${!isPast && !isCancelled ? `
                        <button class="btn-custom btn-destructive-custom cancel-appointment" data-id="${appointment.id}">
                           Cancel
                        </button>
                        ` : ''}
                    </li>
                    `;
                });

                appointmentsList.innerHTML = html;

                // Add event listeners to cancel buttons
                document.querySelectorAll('.cancel-appointment').forEach(button => {
                    button.addEventListener('click', function() {
                        const appointmentId = this.getAttribute('data-id');
                        cancelAppointment(appointmentId);
                    });
                });
            } else {
                appointmentsList.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x" style="font-size: 3rem; color: #6c757d;"></i>
                    <p class="mt-3">No appointments found.</p>
                </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading appointments:', error);
            appointmentsList.innerHTML = `<li class="p-3 text-danger">Could not load appointments.</li>`;
        });
}

function loadUpcomingAppointments() {
    fetch('php/get_appointments.php?filter=upcoming')
        .then(response => response.json())
        .then(data => {
            const appointmentsList = document.getElementById('appointments-list');
            if (!appointmentsList) return;
            appointmentsList.innerHTML = '';
            if (data.status === 'success' && Array.isArray(data.appointments) && data.appointments.length > 0) {
                data.appointments.forEach(appointment => {
                    const appointmentElement = document.createElement('li');
                    appointmentElement.className = 'p-3 d-flex justify-content-between align-items-start';
                    appointmentElement.innerHTML = `
                        <div>
                           <h6 class="fw-bold mb-1">${appointment.service_name}</h6>
                           <p class="text-muted-foreground small mb-0">with ${appointment.therapist_name} on ${formatDateTime(appointment.date)}</p>
                        </div>
                        <span class="badge-custom">${appointment.status}</span>
                    `;
                    appointmentsList.appendChild(appointmentElement);
                });
            } else {
                appointmentsList.innerHTML = '<li class="p-3 text-muted">No upcoming appointments found.</li>';
            }
        })
        .catch(error => console.error('Error loading appointments:', error));
}

function loadMessages() {
    fetch('php/get_messages.php')
        .then(response => response.json())
        .then(data => {
            const inboxList = document.getElementById('inbox-list');
            if (!inboxList) return;
            inboxList.innerHTML = '';
            if (data.status === 'success' && Array.isArray(data.messages) && data.messages.length > 0) {
                data.messages.forEach(message => {
                    const messageElement = document.createElement('div');
                    messageElement.className = 'p-3 border-bottom';
                    messageElement.innerHTML = `
                        <div class="d-flex justify-content-between">
                           <strong class="fw-semibold">${message.sender_name}</strong>
                           <small class="text-muted">${new Date(message.created_at).toLocaleString()}</small>
                        </div>
                        <p class="mt-1 mb-0">${message.message}</p>
                    `;
                    inboxList.appendChild(messageElement);
                });
            } else {
                inboxList.innerHTML = '<p class="p-3 text-muted">No messages found.</p>';
            }
        })
        .catch(error => console.error('Error loading messages:', error));
}

// Check for new messages every 30 seconds
setInterval(loadMessages, 30000);

function toggleProfileEdit() {
    const profileInfo = document.getElementById('profile-info');
    const profileForm = document.getElementById('profile-form');

    if (profileInfo.classList.contains('d-none')) {
        profileInfo.classList.remove('d-none');
        profileForm.classList.add('d-none');
    } else {
        profileInfo.classList.add('d-none');
        profileForm.classList.remove('d-none');
    }
}

function bookAppointmentFromModal() {
    const serviceId = document.getElementById('modalService').value;
    const therapistId = document.getElementById('modalTherapist').value;
    const dateTime = document.getElementById('modalDate').value;
    const notes = document.getElementById('modalNotes').value;

    if (!serviceId || !therapistId || !dateTime) {
        alert('Please fill in all required fields.');
        return;
    }

    const formData = new FormData();
    formData.append('service_id', serviceId);
    formData.append('therapist_id', therapistId);
    formData.append('date', dateTime);
    formData.append('notes', notes);
    formData.append('book', '1');
    formData.append('csrf_token', getCsrfToken());


    fetch('php/book.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Appointment booked successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('bookAppointmentModal'));
            if(modal) modal.hide();
            loadAppointments();
        } else {
            alert('Error booking appointment: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error booking appointment:', error);
        alert('Error booking appointment. Please try again.');
    });
}

function cancelAppointment(appointmentId) {
    if (!confirm('Are you sure you want to cancel this appointment?')) {
        return;
    }

    const formData = new FormData();
    formData.append('appointment_id', appointmentId);
    formData.append('csrf_token', getCsrfToken());


    fetch('php/cancel_appointment.php', {
        method: 'POST',
        body: formData,
        credentials: 'include'
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Appointment cancelled successfully.');
            loadAppointments();
        } else {
            alert('Error cancelling appointment: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error cancelling appointment:', error);
        alert('Error cancelling appointment. Please try again.');
    });
}

function formatDateTime(dateTimeString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return new Date(dateTimeString).toLocaleString(undefined, options);
}


function getStatusColor(status) {
    switch (status) {
        case 'scheduled': return '#0d6efd'; // Bootstrap Primary
        case 'completed': return '#198754'; // Bootstrap Success
        case 'cancelled': return '#dc3545'; // Bootstrap Danger
        default: return '#6c757d'; // Bootstrap Secondary
    }
}

// --- small UI helpers appended by assistant: safe tab handling and announcements ---
(function(){
    // Tab handling
    document.querySelectorAll('.tab-trigger').forEach(btn => {
        btn.addEventListener('click', function(){
            document.querySelectorAll('.tab-trigger').forEach(b=>b.classList.remove('active'));
            btn.classList.add('active');
            const name = btn.dataset.tab;
            document.querySelectorAll('.tab-content').forEach(tc=>tc.classList.remove('active'));
            const target = document.getElementById(name + '-tab');
            if (target) target.classList.add('active');
        });
    });

    // Announcements loader
    function loadAnnouncements(){
        fetch('php/get_announcements.php')
            .then(r=>r.json())
            .then(data=>{
                const container = document.getElementById('announcements-container');
                if(!container) return;
                if(!data || !Array.isArray(data.announcements) || data.announcements.length === 0) { 
                    container.innerHTML = '<p class="small text-muted">No new announcements.</p>'; 
                    return; 
                }
                container.innerHTML = data.announcements.map(a=>`
                    <div class="mb-3 border-bottom pb-2">
                        <p class="fw-semibold mb-1">${a.title}</p>
                        <p class="small mb-1">${a.message}</p>
                        <p class="text-muted small mb-0">Posted on: ${a.created_at}</p>
                    </div>`).join('');
            }).catch(err=>{
                const container = document.getElementById('announcements-container');
                if(container) container.innerHTML = '<p class="small text-danger">Could not load announcements.</p>';
            });
    };
    loadAnnouncements();
})();

// Password form submit handler
const passwordForm = document.getElementById('password-form');
if (passwordForm) {
  passwordForm.addEventListener('submit', function(e){
    e.preventDefault();
    const current = passwordForm.querySelector('input[name="current_password"]').value;
    const newp = passwordForm.querySelector('input[name="new_password"]').value;
    const conf = passwordForm.querySelector('input[name="confirm_password"]').value;
    if (newp !== conf) { 
        alert('New password and confirmation do not match.');
        return; 
    }
    
    const fd = new FormData(passwordForm);

    fetch('php/change_password.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(r => r.json()).then(data => {
        if (data.status === 'success') { 
            alert('Password updated successfully'); 
            passwordForm.reset(); 
        }
        else {
            alert('Password change failed: ' + (data.message||'Unknown error'));
        }
      }).catch(err => { 
          console.error('Password update error', err); 
          alert('A network error occurred while changing the password.'); 
      });
  });
}

// Add password validation on input
document.addEventListener('DOMContentLoaded', function() {
    const newPasswordInput = document.getElementById('input-new-password');
    const confirmPasswordInput = document.getElementById('input-confirm-password');
    const messageDiv = document.getElementById('password-validation-message');

    function validatePassword() {
        if (!newPasswordInput || !messageDiv) return;
        const newPassword = newPasswordInput.value;
        const confirmPassword = confirmPasswordInput ? confirmPasswordInput.value : '';

        // Check complexity
        const hasUpperCase = /[A-Z]/.test(newPassword);
        const hasLowerCase = /[a-z]/.test(newPassword);
        const hasNumbers = /\d/.test(newPassword);
        const hasSpecialChar = /[^A-Za-z0-9]/.test(newPassword);
        const isLongEnough = newPassword.length >= 8;

        // Check if passwords match
        const passwordsMatch = newPassword === confirmPassword;

        if (newPassword && !isLongEnough) {
            messageDiv.textContent = 'Password must be at least 8 characters long';
            messageDiv.className = 'text-danger form-message';
            return false;
        }
        if (newPassword && (!hasUpperCase || !hasLowerCase || !hasNumbers || !hasSpecialChar)) {
            messageDiv.textContent = 'Must contain uppercase, lowercase, number, and special character.';
            messageDiv.className = 'text-danger form-message';
            return false;
        }
        if (newPassword && confirmPasswordInput && confirmPassword && !passwordsMatch) {
            messageDiv.textContent = 'Passwords do not match';
            messageDiv.className = 'text-danger form-message';
            return false;
        }
        if (newPassword && isLongEnough && hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChar && (!confirmPasswordInput || !confirmPassword || passwordsMatch)) {
            messageDiv.textContent = 'Password strength is good!';
            messageDiv.className = 'text-success form-message';
            return true;
        }
        messageDiv.textContent = '';
        messageDiv.className = 'form-message';
        return false;
    }

    if (newPasswordInput) newPasswordInput.addEventListener('input', validatePassword);
    if (confirmPasswordInput) confirmPasswordInput.addEventListener('input', validatePassword);
});

