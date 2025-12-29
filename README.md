🌿 Greenlife Wellness Center
A comprehensive web-based management system for a holistic wellness center. This application handles user appointments, therapist management, and administrative tasks through two separate portals (Client & Admin).

🚀 Features
Client Portal
User Authentication: Secure login and registration system.

Online Booking: Real-time appointment scheduling with specific therapists.

Wellness Dashboard: Clients can view their booking history and upcoming sessions.

Service Browsing: Detailed pages for wellness programs, therapists, and services.

Interactive Chatbot: Simple JS-based assistant for common queries.

Admin & Staff Portal
Dashboard: Overview of daily appointments and center metrics.

Appointment Management: View, approve, or cancel client bookings.

Content Management: Update services, therapist profiles, and wellness programs.

User Management: Manage client accounts and staff access.

🛠️ Tech Stack
Frontend: HTML5, CSS3, JavaScript, Bootstrap 5

Backend: PHP (Native/Vanilla)

Database: MySQL

Icons: Bootstrap Icons

⚙️ Installation & Setup
To run this project locally, you will need a local server environment like XAMPP, WAMP, or MAMP.

Clone the Repository

Bash

git clone https://github.com/Raveen-Abeydeera/greenlife-wellness.git
Move Files

Copy the project folder into your server's root directory (e.g., htdocs for XAMPP or www for WAMP).

Database Setup

Open phpMyAdmin (usually http://localhost/phpmyadmin).

Create a new database named greenlife_wellness.

Import the SQL file located at: greenlife-wellness/database/greenlife_wellness.sql.

Configure Connection

Open greenlife-wellness/config/pdo.php.

Ensure the database credentials match your local setup:

PHP

$host = 'localhost';
$dbname = 'greenlife_wellness';
$username = 'root'; // Default for XAMPP
$password = '';     // Default for XAMPP
Run the Project

Open your browser and visit: http://localhost/greenlife-wellness/

📂 Project Structure
/greenlife-wellness - Main client-facing website.

/greenlife-wellness-staff - Admin and Therapist dashboard panels.

👤 Author
Raveen Abeydeera

Portfolio: raveenabeydeera.me

GitHub: @Raveen-Abeydeera
