<?php
require_once 'config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: user_portal.php');
    exit();
}

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appointment'])) {
    try {
        $pdo = getDBConnection();
        
        // Check if the time slot is still available
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM appointments 
            WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'Cancelled'
        ");
        $stmt->execute([
            (int)$_POST['doctor_id'],
            $_POST['appointment_date'],
            $_POST['appointment_time']
        ]);
        $existing_appointments = $stmt->fetchColumn();
        
        if ($existing_appointments > 0) {
            $error = "Sorry, this time slot is no longer available. Please select another time.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO appointments (patient_id, doctor_id, appointment_date, 
                                        appointment_time, symptoms, status) 
                VALUES (?, ?, ?, ?, ?, 'Scheduled')
            ");
            $stmt->execute([
                $_SESSION['user_id'],
                (int)$_POST['doctor_id'],
                $_POST['appointment_date'],
                $_POST['appointment_time'],
                sanitizeInput($_POST['symptoms'])
            ]);
            $success = "Appointment booked successfully! We'll contact you for confirmation.";
        }
    } catch (PDOException $e) {
        $error = "Error booking appointment: " . $e->getMessage();
    }
}

try {
    $pdo = getDBConnection();
    
    // Get user information
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    // Get available doctors
    $stmt = $pdo->query("SELECT * FROM doctors ORDER BY specialization, name");
    $doctors = $stmt->fetchAll();
    
    // Get user's appointments
    $stmt = $pdo->prepare("
        SELECT a.*, d.name as doctor_name, d.specialization 
        FROM appointments a 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.patient_id = ? 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $appointments = $stmt->fetchAll();
    
    // Get upcoming appointments
    $stmt = $pdo->prepare("
        SELECT a.*, d.name as doctor_name, d.specialization 
        FROM appointments a 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.patient_id = ? AND a.appointment_date >= CURDATE() AND a.status = 'Scheduled'
        ORDER BY a.appointment_date ASC, a.appointment_time ASC
        LIMIT 3
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $upcoming_appointments = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Hospital Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .user-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
        }
        .user-header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }
        .user-welcome {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-avatar {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .action-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 4px solid #667eea;
        }
        .action-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        .action-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .doctor-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #28a745;
        }
        .doctor-specialization {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .doctor-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .tab-navigation {
            display: flex;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        .tab-nav-btn {
            flex: 1;
            padding: 1rem;
            background: white;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
        }
        .tab-nav-btn.active {
            background: #667eea;
            color: white;
        }
        .tab-panel {
            display: none;
        }
        .tab-panel.active {
            display: block;
        }
    </style>
</head>
<body>
    <header class="user-header">
        <div class="user-header-content">
            <div class="user-welcome">
                <div class="user-avatar">
                    👤
                </div>
                <div>
                    <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
                    <p>Patient ID: #<?php echo str_pad($user['id'], 4, '0', STR_PAD_LEFT); ?></p>
                </div>
            </div>
            <div>
                <a href="user_portal.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="action-card" onclick="showTab('book-appointment')">
                <div class="action-icon">📅</div>
                <h3>Book Appointment</h3>
                <p>Schedule an appointment with our doctors</p>
            </div>
            <div class="action-card" onclick="showTab('doctors')">
                <div class="action-icon">👨‍⚕️</div>
                <h3>View Doctors</h3>
                <p>Browse available doctors and specializations</p>
            </div>
            <div class="action-card" onclick="showTab('appointments')">
                <div class="action-icon">📋</div>
                <h3>My Appointments</h3>
                <p>View your appointment history and status</p>
            </div>
            <div class="action-card" onclick="showTab('profile')">
                <div class="action-icon">👤</div>
                <h3>My Profile</h3>
                <p>Update your personal information</p>
            </div>
        </div>
        
        <!-- Upcoming Appointments Card -->
        <?php if (!empty($upcoming_appointments)): ?>
            <div class="card">
                <div class="card-header">
                    <h2>🕒 Upcoming Appointments</h2>
                </div>
                <div class="card-body">
                    <?php foreach ($upcoming_appointments as $apt): ?>
                        <div style="background: #f8f9fa; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; border-left: 4px solid #28a745;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong><?php echo htmlspecialchars($apt['doctor_name']); ?></strong>
                                    <span style="color: #666;">- <?php echo htmlspecialchars($apt['specialization']); ?></span>
                                </div>
                                <div style="text-align: right;">
                                    <div><?php echo formatDate($apt['appointment_date']); ?></div>
                                    <div style="color: #667eea; font-weight: 600;"><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Tab Navigation -->
        <div class="tab-navigation">
            <button class="tab-nav-btn active" onclick="showTab('book-appointment')">📅 Book Appointment</button>
            <button class="tab-nav-btn" onclick="showTab('doctors')">👨‍⚕️ Our Doctors</button>
            <button class="tab-nav-btn" onclick="showTab('appointments')">📋 My Appointments</button>
            <button class="tab-nav-btn" onclick="showTab('profile')">👤 My Profile</button>
        </div>
        
        <!-- Book Appointment Tab -->
        <div id="book-appointment" class="tab-panel active">
            <div class="card">
                <div class="card-header">
                    <h2>📅 Book New Appointment</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="book_appointment" value="1">
                        
                        <div class="form-group">
                            <label for="doctor_id">Select Doctor</label>
                            <select id="doctor_id" name="doctor_id" class="form-control" required onchange="updateDoctorInfo(this.value)">
                                <option value="">Choose a doctor...</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?php echo $doctor['id']; ?>" 
                                            data-specialization="<?php echo htmlspecialchars($doctor['specialization']); ?>"
                                            data-fee="<?php echo $doctor['consultation_fee']; ?>"
                                            data-days="<?php echo htmlspecialchars($doctor['available_days']); ?>"
                                            data-time="<?php echo htmlspecialchars($doctor['available_time']); ?>">
                                        Dr. <?php echo htmlspecialchars($doctor['name']); ?> - <?php echo htmlspecialchars($doctor['specialization']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div id="doctor-info" style="display: none; background: #f8f9fa; padding: 1rem; border-radius: 4px; margin: 1rem 0;">
                            <h4>Doctor Information</h4>
                            <div id="doctor-details"></div>
                            <div style="margin-top: 1rem; padding: 0.75rem; background: #e3f2fd; border-radius: 4px; border-left: 4px solid #2196f3;">
                                <small style="color: #1976d2;">
                                    <strong>📅 Booking Info:</strong> Time slots are automatically filtered to show only available times. 
                                    Lunch break (12:00 PM - 2:00 PM) is not available for appointments.
                                </small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="appointment_date">Preferred Date</label>
                                <input type="date" id="appointment_date" name="appointment_date" class="form-control" 
                                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required 
                                       onchange="loadAvailableSlots()">
                            </div>
                            <div class="form-group">
                                <label for="appointment_time">Available Time Slots</label>
                                <select id="appointment_time" name="appointment_time" class="form-control" required disabled>
                                    <option value="">Select date and doctor first...</option>
                                </select>
                                <div id="loading-slots" style="display: none; color: #666; margin-top: 0.5rem;">
                                    🔄 Loading available time slots...
                                </div>
                                <div id="no-slots" style="display: none; color: #dc3545; margin-top: 0.5rem;">
                                    ❌ No available slots for this date. Please choose another date.
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="symptoms">Reason for Visit / Symptoms</label>
                            <textarea id="symptoms" name="symptoms" class="form-control" rows="4" 
                                      placeholder="Please describe your symptoms or reason for the appointment..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success">📅 Book Appointment</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Doctors Tab -->
        <div id="doctors" class="tab-panel">
            <div class="card">
                <div class="card-header">
                    <h2>👨‍⚕️ Our Doctors</h2>
                </div>
                <div class="card-body">
                    <?php foreach ($doctors as $doctor): ?>
                        <div class="doctor-card">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div style="flex: 1;">
                                    <h3>Dr. <?php echo htmlspecialchars($doctor['name']); ?></h3>
                                    <div class="doctor-specialization"><?php echo htmlspecialchars($doctor['specialization']); ?></div>
                                    
                                    <div class="doctor-info">
                                        <div class="info-item">
                                            <span>🎓</span>
                                            <span><?php echo htmlspecialchars($doctor['qualification']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span>⭐</span>
                                            <span><?php echo $doctor['experience_years']; ?> years experience</span>
                                        </div>
                                        <div class="info-item">
                                            <span>💰</span>
                                            <span>Consultation: $<?php echo number_format($doctor['consultation_fee'], 2); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span>📅</span>
                                            <span><?php echo htmlspecialchars($doctor['available_days']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span>🕒</span>
                                            <span><?php echo htmlspecialchars($doctor['available_time']); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-success" onclick="bookWithDoctor(<?php echo $doctor['id']; ?>)">
                                    Book Appointment
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Appointments Tab -->
        <div id="appointments" class="tab-panel">
            <div class="card">
                <div class="card-header">
                    <h2>📋 My Appointments</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($appointments)): ?>
                        <p style="text-align: center; color: #666; padding: 2rem;">
                            No appointments found. <a href="#" onclick="showTab('book-appointment')">Book your first appointment</a>
                        </p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Doctor</th>
                                        <th>Specialization</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>Symptoms</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($appointments as $appointment): ?>
                                        <tr>
                                            <td>Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                                            <td><?php echo htmlspecialchars($appointment['specialization']); ?></td>
                                            <td><?php echo formatDate($appointment['appointment_date']); ?></td>
                                            <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo strtolower($appointment['status']); ?>">
                                                    <?php echo $appointment['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars(substr($appointment['symptoms'], 0, 100)) . (strlen($appointment['symptoms']) > 100 ? '...' : ''); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Profile Tab -->
        <div id="profile" class="tab-panel">
            <div class="card">
                <div class="card-header">
                    <h2>👤 My Profile</h2>
                </div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                        <div>
                            <h4>Personal Information</h4>
                            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 4px;">
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                                <p><strong>Age:</strong> <?php echo $user['age']; ?> years</p>
                                <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
                                <p><strong>Blood Group:</strong> <?php echo htmlspecialchars($user['blood_group'] ?: 'Not specified'); ?></p>
                            </div>
                        </div>
                        <div>
                            <h4>Contact Information</h4>
                            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 4px;">
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                                <p><strong>Emergency Contact:</strong> <?php echo htmlspecialchars($user['emergency_contact']); ?></p>
                                <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($user['medical_history']): ?>
                        <div style="margin-top: 2rem;">
                            <h4>Medical History</h4>
                            <div style="background: #fff3cd; padding: 1.5rem; border-radius: 4px; border-left: 4px solid #ffc107;">
                                <p><?php echo nl2br(htmlspecialchars($user['medical_history'])); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
    <script>
        function showTab(tabName) {
            // Hide all tab panels
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-nav-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab panel
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to corresponding button
            const buttons = document.querySelectorAll('.tab-nav-btn');
            const buttonIndex = ['book-appointment', 'doctors', 'appointments', 'profile'].indexOf(tabName);
            if (buttonIndex !== -1 && buttons[buttonIndex]) {
                buttons[buttonIndex].classList.add('active');
            }
        }
        
        function updateDoctorInfo(doctorId) {
            const select = document.getElementById('doctor_id');
            const option = select.options[select.selectedIndex];
            const infoDiv = document.getElementById('doctor-info');
            const detailsDiv = document.getElementById('doctor-details');
            
            if (doctorId) {
                const specialization = option.getAttribute('data-specialization');
                const fee = option.getAttribute('data-fee');
                const days = option.getAttribute('data-days');
                const time = option.getAttribute('data-time');
                
                detailsDiv.innerHTML = `
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div><strong>Specialization:</strong> ${specialization}</div>
                        <div><strong>Consultation Fee:</strong> $${parseFloat(fee).toFixed(2)}</div>
                        <div><strong>Available Days:</strong> ${days}</div>
                        <div><strong>Available Time:</strong> ${time}</div>
                    </div>
                `;
                infoDiv.style.display = 'block';
                
                // Reset time slots when doctor changes
                resetTimeSlots();
                loadAvailableSlots();
            } else {
                infoDiv.style.display = 'none';
                resetTimeSlots();
            }
        }
        
        function resetTimeSlots() {
            const timeSelect = document.getElementById('appointment_time');
            timeSelect.innerHTML = '<option value="">Select date and doctor first...</option>';
            timeSelect.disabled = true;
            hideSlotMessages();
        }
        
        function hideSlotMessages() {
            document.getElementById('loading-slots').style.display = 'none';
            document.getElementById('no-slots').style.display = 'none';
        }
        
        function loadAvailableSlots() {
            const doctorId = document.getElementById('doctor_id').value;
            const date = document.getElementById('appointment_date').value;
            const timeSelect = document.getElementById('appointment_time');
            const loadingDiv = document.getElementById('loading-slots');
            const noSlotsDiv = document.getElementById('no-slots');
            
            hideSlotMessages();
            
            if (!doctorId || !date) {
                resetTimeSlots();
                return;
            }
            
            // Show loading
            loadingDiv.style.display = 'block';
            timeSelect.disabled = true;
            
            // Fetch available slots
            fetch(`get_available_slots.php?doctor_id=${doctorId}&date=${date}`)
                .then(response => response.json())
                .then(data => {
                    loadingDiv.style.display = 'none';
                    
                    if (data.error) {
                        console.error('Error:', data.error);
                        timeSelect.innerHTML = '<option value="">Error loading slots</option>';
                        return;
                    }
                    
                    if (data.slots && data.slots.length > 0) {
                        timeSelect.innerHTML = '<option value="">Select available time...</option>';
                        data.slots.forEach(slot => {
                            const option = document.createElement('option');
                            option.value = slot.value;
                            option.textContent = slot.label;
                            timeSelect.appendChild(option);
                        });
                        timeSelect.disabled = false;
                    } else {
                        timeSelect.innerHTML = '<option value="">No slots available</option>';
                        noSlotsDiv.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    loadingDiv.style.display = 'none';
                    timeSelect.innerHTML = '<option value="">Error loading slots</option>';
                });
        }
        
        function bookWithDoctor(doctorId) {
            showTab('book-appointment');
            document.getElementById('doctor_id').value = doctorId;
            updateDoctorInfo(doctorId);
            
            // Reset and reload time slots for selected doctor
            const dateInput = document.getElementById('appointment_date');
            if (dateInput.value) {
                loadAvailableSlots();
            }
        }
    </script>
</body>
</html>
