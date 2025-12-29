document.addEventListener('DOMContentLoaded', () => {

// Compute a safe base path like '/greenlife-wellness/'
function getBasePath() {
    try {
        const url = new URL('.', window.location.href);
        return url.pathname;
    } catch (e) {
        // Fallback: strip filename from pathname
        return window.location.pathname.replace(/[^\/]+$/, '');
    }
}

    // Helper function to POST and get JSON
    async function postData(url, data) {
        try {
            console.log('Sending POST to:', url, 'with data:', data);
            const response = await fetch(url, {
                method: 'POST',
                body: new URLSearchParams(data, { credentials: 'include' })
            });
            const result = await response.json();
            console.log('Response from server:', result);
            return result;
        } catch (error) {
            console.error('Fetch error:', error);
            return { status: 'error', message: 'Network error occurred.' };
        }
    }

    // LOGIN FORM HANDLER 
    const loginFormElement = document.getElementById('loginFormElement');
    if (loginFormElement) {
        loginFormElement.addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const rememberMe = document.getElementById('rememberMe').checked;
            const loginButton = document.getElementById('loginButton');
            const loginSpinner = document.getElementById('loginSpinner');
            const loginText = document.getElementById('loginText');

            // Remove previous alerts
            loginFormElement.querySelectorAll('.alert').forEach(alert => alert.remove());

            // Validate inputs
            let isValid = true;

            if (!email) {
                document.getElementById('emailError').classList.add('d-block');
                isValid = false;
            } else {
                document.getElementById('emailError').classList.remove('d-block');
            }

            if (!password) {
                document.getElementById('passwordError').classList.add('d-block');
                isValid = false;
            } else {
                document.getElementById('passwordError').classList.remove('d-block');
            }

            if (!isValid) return;

            // Show loading state
            loginSpinner.classList.remove('d-none');
            loginText.textContent = 'Signing in...';
            loginButton.disabled = true;

            const result = await postData('php/login.php', { 
                email, 
                password,
                remember_me: rememberMe ? '1' : '0'
            });

            // Reset button state
            loginSpinner.classList.add('d-none');
            loginText.textContent = 'Sign In';
            loginButton.disabled = false;

            if (result.status === 'success') {
                // Show success message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success mt-3';
                alertDiv.textContent = result.message;
                loginFormElement.appendChild(alertDiv);

                // Redirect after a brief delay
                setTimeout(() => {
                    window.location.href = getBasePath() + 'client_dashboard.php';
                }, 1500);
            } else {
                // Show error message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger mt-3';
                alertDiv.textContent = result.message;
                loginFormElement.appendChild(alertDiv);

                // Remove alert after 3 seconds
                setTimeout(() => {
                    alertDiv.remove();
                }, 3000);
            }
        });
    }

    // FORGOT PASSWORD FORM HANDLER
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('forgotEmail').value.trim();
            const resetCodeMessage = document.getElementById('resetCodeMessage');

            if (!email) {
                console.error('Email input is empty');
                resetCodeMessage.classList.remove('d-none');
                resetCodeMessage.classList.add('alert-danger');
                resetCodeMessage.textContent = 'Please enter an email address.';
                return;
            }

            // Store email in hidden input for reset password form
            document.getElementById('resetEmail').value = email;

            const result = await postData('php/forgot_password.php', { email });
            resetCodeMessage.classList.remove('d-none');
            resetCodeMessage.textContent = result.message;

            if (result.status === 'success') {
                resetCodeMessage.classList.add('alert-success');
                resetCodeMessage.classList.remove('alert-info', 'alert-danger');
                setTimeout(() => {
                    console.log('Hiding forgot password modal and showing reset password modal');
                    const forgotModal = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal'));
                    forgotModal.hide();
                    const resetModal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
                    resetModal.show();
                }, 2000);
            } else {
                resetCodeMessage.classList.add('alert-danger');
                resetCodeMessage.classList.remove('alert-info', 'alert-success');
            }
        });
    } else {
        console.error('Forgot password form not found');
    }

    // RESET PASSWORD FORM HANDLER
    const resetPasswordForm = document.getElementById('resetPasswordForm');
    if (resetPasswordForm) {
        const newPasswordInput = document.getElementById('newPassword');
        const confirmNewPasswordInput = document.getElementById('confirmNewPassword');
        const passwordMismatchError = document.getElementById('passwordMismatchError');
        const resetButton = resetPasswordForm.querySelector('button[type="submit"]');

        function validateNewPasswords() {
            if (
                newPasswordInput.value &&
                confirmNewPasswordInput.value &&
                newPasswordInput.value === confirmNewPasswordInput.value
            ) {
                passwordMismatchError.classList.add('d-none');
                resetButton.disabled = false;
            } else {
                passwordMismatchError.classList.remove('d-none');
                resetButton.disabled = true;
            }
        }

        newPasswordInput.addEventListener('input', validateNewPasswords);
        confirmNewPasswordInput.addEventListener('input', validateNewPasswords);

        resetPasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('resetEmail').value.trim();
            const resetCode = document.getElementById('resetCode').value.trim();
            const newPassword = document.getElementById('newPassword').value.trim();

            console.log('Submitting reset password with:', { email, resetCode, newPassword });

            if (!email || !resetCode || !newPassword) {
                console.error('Missing form data:', { email, resetCode, newPassword });
                alert('Please fill in all fields.');
                return;
            }

            const result = await postData('php/reset_password.php', {
                email,
                reset_code: resetCode,
                new_password: newPassword
            });

            alert(result.message);

            if (result.status === 'success') {
                console.log('Password reset successful, closing modal');
                const resetModal = bootstrap.Modal.getInstance(document.getElementById('resetPasswordModal'));
                resetModal.hide();
                window.location.href = getBasePath() + 'login.php';
            }
        });
    } else {
        console.error('Reset password form not found');
    }

    // REGISTER FORM HANDLER
    const registerForm = document.getElementById('registerFormElement');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fullname = document.getElementById('fullname').value.trim();
            const email = document.getElementById('regEmail').value.trim();
            const password = document.getElementById('regPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                document.getElementById('passwordError').classList.remove('d-none');
                return;
            }
            document.getElementById('passwordError').classList.add('d-none');

            const result = await postData('php/register.php', {
                fullname,
                email,
                password,
                confirm_password: confirmPassword
            });

            alert(result.message);

            if (result.status === 'success') {
                window.location.href = getBasePath() + 'login.php';
            }
        });
    }

    // Password Match Validation for Register Form
    const passwordInput = document.getElementById('regPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const passwordError = document.getElementById('passwordError');
    const registerButton = document.getElementById('registerButton');

    if (passwordInput && confirmPasswordInput && passwordError && registerButton) {
        function validatePasswords() {
            if (
                passwordInput.value &&
                confirmPasswordInput.value &&
                passwordInput.value === confirmPasswordInput.value
            ) {
                passwordError.classList.add('d-none');
                registerButton.disabled = false;
            } else {
                passwordError.classList.remove('d-none');
                registerButton.disabled = true;
            }
        }
        passwordInput.addEventListener('input', validatePasswords);
        confirmPasswordInput.addEventListener('input', validatePasswords);
    }

    // Service Search Functionality
    const searchInput = document.getElementById('service-search');
    const serviceCards = document.querySelectorAll('.service-card');
    if (searchInput && serviceCards.length > 0) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            serviceCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const description = card.querySelector('p').textContent.toLowerCase();
                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // Therapist Availability
    if (document.getElementById('therapist_id') && document.getElementById('date')) {
        document.getElementById('therapist_id').addEventListener('change', updateAvailability);
        document.getElementById('date').addEventListener('change', updateAvailability);
    }

    async function updateAvailability() {
        const therapistId = document.getElementById('therapist_id').value;
        const date = document.getElementById('date').value;
        if (!therapistId || !date) return;
        try {
            const response = await fetch(`php/get_availability.php?therapist_id=${therapistId}&date=${date}`, { credentials: 'include' });
            const slots = await response.json();
            const timeSlotContainer = document.getElementById('time-slots');
            timeSlotContainer.innerHTML = slots.length 
                ? slots.map(slot => `<button class="time-slot">${slot}</button>`).join('')
                : '<p>No available slots</p>';
        } catch (error) {
            console.error('Error fetching availability:', error);
        }
    }

    // Chatbot Logic
    const chatbotForm = document.getElementById('chatbotForm');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotMessages = document.getElementById('chatbotMessages');

    if (chatbotForm && chatbotInput && chatbotMessages) {
        chatbotForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const userMessage = chatbotInput.value.trim().toLowerCase();
            if (userMessage !== '') {
                const userMessageElement = document.createElement('p');
                userMessageElement.className = 'user-message';
                userMessageElement.textContent = userMessage;
                chatbotMessages.appendChild(userMessageElement);

                let botResponse = '';
                if (userMessage.includes('hello')) {
                    botResponse = 
                    'Hi! Welcome to GreenLife Wellness Center, your sanctuary for holistic wellness. Ask about our services, therapists, programs, booking, contact details, or anything else!';
                } else if (userMessage.includes('services') || userMessage.includes('what do you offer')) {
                    botResponse = 
                    'Our services include:\n- Ayurvedic Therapy: Traditional healing for mind and body (LKR 5000).\n- Yoga & Meditation: Guided sessions for balance and peace (LKR 3000).\n- Nutrition & Diet: Personalized plans for a healthier you (LKR 4000).\n- Physiotherapy: Restore movement and function (LKR 4500).\n- Massage Therapy: Relieve stress with expert massage (LKR 3500).\nVisit our Services page for more details!';
                } else if (userMessage.includes('therapists') || userMessage.includes('doctors')) {
                    botResponse = 
                    'Our expert therapists specialize in holistic wellness. Visit the Therapists page to meet our team, including professionals in Ayurveda, yoga, physiotherapy, and more. Would you like specific therapist details?';
                } else if (userMessage.includes('programs') || userMessage.includes('wellness programs')) {
                    botResponse = 
                    'We offer wellness programs like Detox, Stress Relief, and Holistic Fitness. Prices and durations vary. Check the Wellness Programs page for detailed descriptions and to choose a program that suits you!';
                } else if (userMessage.includes('booking') || userMessage.includes('appointment')) {
                    botResponse = 
                    'You can book an appointment via our Booking page. Select your preferred service, date, and time, and our team will confirm your slot. Registered users can manage bookings through the Client Dashboard.';
                } else if (userMessage.includes('contact') || userMessage.includes('reach you') || userMessage.includes('phone') || userMessage.includes('email')) {
                    botResponse = 
                    'Contact us at:\n- Address: 123 Wellness St., Colombo, Sri Lanka\n- Phone: +94 11 234 5678\n- Email: info@greenlifewellness.lk\nFill out the contact form on our Contact page or follow us on Twitter, Facebook, or Instagram!';
                } else if (userMessage.includes('about') || userMessage.includes('who are you')) {
                    botResponse = 
                    'GreenLife Wellness Center is your sanctuary for holistic wellness and rejuvenation, dedicated to helping you find balance and peace. Learn more about our mission and team on the About Us page!';
                } else if (userMessage.includes('inquiry') || userMessage.includes('faq') || userMessage.includes('questions')) {
                    botResponse = 
                    'Our Inquiry/FAQ page answers common questions like "What are your hours?" and "What should I expect in a session?" You can also submit an inquiry form for personalized assistance.';
                } else if (userMessage.includes('login') || userMessage.includes('register') || userMessage.includes('sign up')) {
                    botResponse = 
                    'Visit our Login/Register page to sign in or create an account. Registration requires your full name, email, and a matching password. Once registered, access the Client Dashboard to manage your bookings and profile!';
                } else if (userMessage.includes('forgot password') || userMessage.includes('reset password')) {
                    botResponse = 
                    'To reset your password, click the "Forgot Password?" link on the Login page. Enter your registered email to receive a 4-digit reset code, then use it to set a new password.';
                } else {
                    botResponse = 'I’m here to help! Try asking about our services, therapists, wellness programs, booking, contact details, or anything specific about GreenLife Wellness Center.';
                }

                const botMessageElement = document.createElement('p');
                botMessageElement.className = 'bot-message';
                botMessageElement.textContent = botResponse;
                chatbotMessages.appendChild(botMessageElement);

                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
                chatbotInput.value = '';
            }
        });
    }

    // Booking Functionality
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const service_id = document.getElementById('service_id').value;
            const therapist_id = document.getElementById('therapist_id').value;
            const date = document.getElementById('date').value;

            const result = await postData('php/book.php', {
                service_id,
                therapist_id,
                date,
                book: 1
            });

            if (result.status === 'success') {
                alert('Booking successful!');
            } else {
                alert('Booking failed: ' + result.message);
            }
        });
    }

    // Inquiry Form Handler
    const inquiryForm = document.getElementById('inquiryForm');
    if (inquiryForm) {
        inquiryForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            const result = await postData('php/inquiry.php', {
                name,
                email,
                message,
                inquiry: true
            });
            alert(result.message);
            if (result.status === 'success') {
                inquiryForm.reset();
            }
        });
    }

    // Improved Booking Logic with Time Slot Selection
    document.addEventListener('DOMContentLoaded', function() {
        const therapistSelect = document.getElementById('therapist_id');
        const dateInput = document.getElementById('appointment_date');
        const timeSlotsContainer = document.getElementById('timeSlots');
        let selectedTimeSlot = null;

        // Load available time slots when therapist or date changes
        therapistSelect.addEventListener('change', loadAvailableSlots);
        dateInput.addEventListener('change', loadAvailableSlots);

        async function loadAvailableSlots() {
            const therapistId = therapistSelect.value;
            const date = dateInput.value;

            if (!therapistId || !date) {
                timeSlotsContainer.innerHTML = '<p class="text-muted">Select a therapist and date to see available times</p>';
                return;
            }

            try {
                timeSlotsContainer.innerHTML = '<div class="text-center"><div class="spinner-border spinner-border-sm text-primary"></div> Loading available slots...</div>';
                
                const response = await fetch(`php/get_availability.php?therapist_id=${therapistId}&date=${date}`, { credentials: 'include' });
                const slots = await response.json();
                
                if (slots.length === 0) {
                    timeSlotsContainer.innerHTML = '<p class="text-danger">No available time slots for this date. Please choose another date.</p>';
                    return;
                }

                let html = '';
                slots.forEach(slot => {
                    html += `<div class="time-slot" data-time="${slot}">${slot}</div>`;
                });
                timeSlotsContainer.innerHTML = html;

                // Add click event to time slots
                document.querySelectorAll('.time-slot').forEach(slot => {
                    slot.addEventListener('click', function() {
                        // Remove previous selection
                        document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                        
                        // Add selection to clicked slot
                        this.classList.add('selected');
                        selectedTimeSlot = this.getAttribute('data-time');
                    });
                });
            } catch (error) {
                console.error('Error loading time slots:', error);
                timeSlotsContainer.innerHTML = '<p class="text-danger">Error loading available time slots. Please try again.</p>';
            }
        }

        // Update booking form submission
        const bookingForm = document.getElementById('bookingForm');
        if (bookingForm) {
            bookingForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                if (!selectedTimeSlot) {
                    alert('Please select a time slot');
                    return;
                }

                const therapistId = document.getElementById('therapist_id').value;
                const serviceId = document.getElementById('service_id').value;
                const date = document.getElementById('appointment_date').value;
                const notes = document.getElementById('notes') ? document.getElementById('notes').value : '';
                const dateTime = `${date} ${selectedTimeSlot}:00`;

                const submitBtn = bookingForm.querySelector('button[type="submit"]');
                const submitText = submitBtn.querySelector('.submit-text');
                const spinner = submitBtn.querySelector('.spinner-border');

                if (submitText && spinner) {
                    submitText.textContent = 'Booking...';
                    spinner.classList.remove('d-none');
                }
                submitBtn.disabled = true;

                try {
                    const formData = new FormData();
                    formData.append('service_id', serviceId);
                    formData.append('therapist_id', therapistId);
                    formData.append('date', dateTime);
                    formData.append('notes', notes);
                    formData.append('book', '1');

                    const response = await fetch('php/book.php', {
                        method: 'POST',
                        body: formData
                    }, { credentials: 'include' });
                    
                    const result = await response.json();

                    if (result.status === 'success') {
                        alert('Appointment booked successfully!');
                        bookingForm.reset();
                        if (timeSlotsContainer)
                            timeSlotsContainer.innerHTML = '<p class="text-muted">Select a therapist and date to see available times</p>';
                        selectedTimeSlot = null;
                    } else {
                        alert('Booking failed: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                } finally {
                    if (submitText && spinner) {
                        submitText.textContent = 'Book Appointment';
                        spinner.classList.add('d-none');
                    }
                    submitBtn.disabled = false;
                }
            });
        }
    });

/* ==== Global Logout + Booking Guards ==== */
(async function initAuthGuards() {
    // Uses getBasePath() defined above
    const base = (typeof getBasePath === 'function') ? getBasePath() : (window.location.pathname.replace(/[^\/]+$/, ''));

    async function checkLoggedIn() {
        try {
            const res = await fetch(base + 'php/check_session.php', { credentials: 'include' });
            const data = await res.json();
            return data && data.status === 'logged_in';
        } catch (e) {
            console.error('check_session failed', e);
            return false;
        }
    }

    // Bind logout
    const logoutEl = document.getElementById('logoutLink');
    if (logoutEl) {
        logoutEl.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                await fetch(base + 'php/logout.php', { credentials: 'include' });
            } catch (e) {
                // ignore
            }
            // Always go to login page after attempting logout
            window.location.href = base + 'login.php';
        });
    }

    // Protect "Book Appointment" links
    const bookingLinks = Array.from(document.querySelectorAll('a[href$="booking.php"]'));
    if (bookingLinks.length) {
        const loggedIn = await checkLoggedIn();
        bookingLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                if (!loggedIn) {
                    e.preventDefault();
                    window.location.href = base + 'login.php';
                }
            });
        });
    }
})(); 
/* ==== End Auth Guards ==== */

});



// Modal Book Appointment handler (added for modal UI)
document.addEventListener('DOMContentLoaded', () => {
    // Prefer the global postData if it exists; otherwise provide a local implementation that includes credentials.
    const postDataImpl = (typeof window.postData === 'function') ? window.postData : async function (url, data) {
        try {
            console.log('Fallback POST to:', url, 'with data:', data);
            const response = await fetch(url, {
                method: 'POST',
                body: new URLSearchParams(data),
                credentials: 'include' // ensure cookies/session are sent
            });
            const result = await response.json();
            console.log('Fallback response from server:', result);
            return result;
        } catch (error) {
            console.error('Fallback fetch error:', error);
            return { status: 'error', message: 'Network error occurred.' };
        }
    };

    const submitBtn = document.getElementById('submitAppointment');
    if (!submitBtn) return;

    submitBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        const service = document.getElementById('modalService') ? document.getElementById('modalService').value : '';
        const therapist = document.getElementById('modalTherapist') ? document.getElementById('modalTherapist').value : '';
        const date = document.getElementById('modalDate') ? document.getElementById('modalDate').value : '';
        const notes = document.getElementById('modalNotes') ? document.getElementById('modalNotes').value : '';

        if (!service || !therapist || !date) {
            alert('Please fill in service, therapist and date/time.');
            return;
        }

        try {
            const result = await postDataImpl('php/book.php', {
                service_id: service,
                therapist_id: therapist,
                date: date,
                notes: notes,
                book: 1
            });

            if (result && result.status === 'success') {
                // hide modal
                const modalEl = document.getElementById('bookAppointmentModal');
                if (modalEl) {
                    try {
                        const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        bsModal.hide();
                    } catch (err) {
                        // ignore if bootstrap not available
                    }
                }
                alert('Booking successful!');
                // Optionally refresh appointments or UI
                // location.reload();
            } else {
                alert('Booking failed: ' + (result && result.message ? result.message : 'Unknown error'));
            }
        } catch (err) {
            console.error('Error booking appointment:', err);
            alert('An error occurred while booking. Check console for details.');
        }
    });
});