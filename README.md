# Hospital Management System

A simple yet functional hospital management system built with PHP and MySQL.

## System Overview

The system has three types of users:
1. Admin
2. Doctors
3. Patients

### Default Admin Credentials
- Mobile: 9999999999
- Password: admin123

## Core Files and Their Functions

### Database Configuration
- `config.php`: Database connection and installation check
- `installer.php`: Database and tables setup wizard

### Authentication
- `index.php`: Login/Register forms
- `login_register.php`: Handles login and registration logic
- `logout.php`: Handles session destruction and logout

### User Dashboards
1. **Admin Dashboard (`admin.php`)**
   - View all doctors
   - Add/Delete doctors
   - View all patients
   - Add/Delete patients

2. **Doctor Dashboard (`doctor.php`)**
   - View appointments
   - Accept/Reject appointments
   - Provide responses to patients
   - Manage patient queries

3. **Patient Dashboard (`patient.php`)**
   - Book appointments
   - View appointment status
   - Submit health queries
   - View doctor responses

### Appointment Management
- `book_appointment.php`: For patients to book appointments
- `view_appointments.php`: For doctors to view and manage appointments
- `view_patient_appointments.php`: For patients to view their appointments
- `update_query_status.php`: Updates appointment status (pending/accepted/rejected/completed)

### Doctor Management
- `add_doctor.php`: Admin function to add new doctors
- `delete_doctor.php`: Admin function to remove doctors
- `get_doctors.php`: API to fetch doctor list for patient appointment booking

### Patient Management
- `add_patient.php`: Admin function to add new patients
- `delete_patient.php`: Admin function to remove patients

### Common Components
- `header.php`: Common header with navigation
- `footer.php`: Common footer
- `style.css`: Global styles
- `script.js`: Global JavaScript functions

## Database Structure

### Tables

1. **users**
   ```sql
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       mobile VARCHAR(15) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       role ENUM('admin', 'doctor', 'patient') NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   )
   ```

2. **appointments**
   ```sql
   CREATE TABLE appointments (
       id INT AUTO_INCREMENT PRIMARY KEY,
       patient_id INT NOT NULL,
       doctor_id INT NOT NULL,
       health_issue TEXT NOT NULL,
       status ENUM('pending', 'accepted', 'rejected', 'completed') DEFAULT 'pending',
       appointment_date DATE NULL,
       appointment_time TIME NULL,
       doctor_response TEXT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
       FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE
   )
   ```

## System Flow

### Installation
1. Access system for the first time
2. Installer checks for database/tables
3. If missing, redirects to installer.php
4. Creates database, tables, and default admin account

### User Registration/Login
1. Users can register as patients
2. Only admin can create doctor accounts
3. Login validates credentials and redirects to appropriate dashboard

### Appointment Booking Process
1. Patient selects doctor
2. Submits health issue
3. System creates appointment with 'pending' status
4. Doctor reviews and updates status
5. Patient can view status in their dashboard

### Admin Management
1. Can view all system users
2. Manages doctor accounts
3. Can remove patient accounts if needed
4. Overall system oversight

### Doctor Functions
1. Views assigned appointments
2. Updates appointment status
3. Provides responses to patients
4. Manages patient queries

### Patient Functions
1. Books appointments
2. Views appointment status
3. Receives doctor responses
4. Tracks medical history

## Security Features
- Session-based authentication
- Role-based access control
- SQL injection prevention (prepared statements)
- Password storage (plain text for simplicity, can be enhanced with hashing)
- Input validation and sanitization

## Error Handling
- Database connection errors
- Installation checks
- User input validation
- Session validation
- Access control checks