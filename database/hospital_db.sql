-- Hospital Management System Database
-- Create database
CREATE DATABASE IF NOT EXISTS hospital_management;
USE hospital_management;

-- Admin table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Doctors table
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    experience_years INT NOT NULL,
    qualification VARCHAR(200) NOT NULL,
    consultation_fee DECIMAL(10,2) NOT NULL,
    available_days VARCHAR(100) NOT NULL,
    available_time VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Patients table
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    age INT NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    address TEXT NOT NULL,
    blood_group VARCHAR(5),
    emergency_contact VARCHAR(15) NOT NULL,
    medical_history TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    symptoms TEXT,
    diagnosis TEXT,
    prescription TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- Staff table
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(50) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    salary DECIMAL(10,2) NOT NULL,
    hire_date DATE NOT NULL,
    department VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
-- If this doesn't work, run setup_admin.php to create the admin user
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@hospital.com');

-- Insert sample doctors
INSERT INTO doctors (name, specialization, phone, email, address, experience_years, qualification, consultation_fee, available_days, available_time) VALUES
('Dr. John Smith', 'Cardiology', '123-456-7890', 'john.smith@hospital.com', '123 Medical St, City', 10, 'MD Cardiology', 150.00, 'Monday,Tuesday,Wednesday,Thursday,Friday', '09:00-17:00'),
('Dr. Sarah Johnson', 'Pediatrics', '123-456-7891', 'sarah.johnson@hospital.com', '124 Medical St, City', 8, 'MD Pediatrics', 120.00, 'Monday,Tuesday,Wednesday,Thursday,Friday', '10:00-18:00'),
('Dr. Michael Brown', 'Orthopedics', '123-456-7892', 'michael.brown@hospital.com', '125 Medical St, City', 12, 'MD Orthopedics', 180.00, 'Tuesday,Wednesday,Thursday,Friday,Saturday', '08:00-16:00');

-- Insert sample patients
INSERT INTO patients (name, phone, email, age, gender, address, blood_group, emergency_contact, medical_history) VALUES
('Alice Wilson', '555-0101', 'alice.wilson@email.com', 28, 'Female', '456 Patient Ave, City', 'A+', '555-0102', 'No significant medical history'),
('Bob Martinez', '555-0103', 'bob.martinez@email.com', 45, 'Male', '789 Health Blvd, City', 'O-', '555-0104', 'Hypertension, Diabetes Type 2'),
('Carol Davis', '555-0105', 'carol.davis@email.com', 33, 'Female', '321 Wellness Way, City', 'B+', '555-0106', 'Allergic to penicillin');

-- Insert sample staff
INSERT INTO staff (name, position, phone, email, address, salary, hire_date, department) VALUES
('Emma Thompson', 'Head Nurse', '555-0201', 'emma.thompson@hospital.com', '111 Staff St, City', 55000.00, '2020-03-15', 'Nursing'),
('James Wilson', 'Lab Technician', '555-0202', 'james.wilson@hospital.com', '222 Staff Ave, City', 40000.00, '2021-06-10', 'Laboratory'),
('Lisa Garcia', 'Receptionist', '555-0203', 'lisa.garcia@hospital.com', '333 Staff Blvd, City', 35000.00, '2022-01-20', 'Administration');
