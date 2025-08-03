<?php
require_once 'config/config.php';
requireAdminLogin();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo = getDBConnection();
        
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'add':
                    $stmt = $pdo->prepare("
                        INSERT INTO doctors (name, specialization, phone, email, address, 
                                           experience_years, qualification, consultation_fee, 
                                           available_days, available_time) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        sanitizeInput($_POST['name']),
                        sanitizeInput($_POST['specialization']),
                        sanitizeInput($_POST['phone']),
                        sanitizeInput($_POST['email']),
                        sanitizeInput($_POST['address']),
                        (int)$_POST['experience_years'],
                        sanitizeInput($_POST['qualification']),
                        (float)$_POST['consultation_fee'],
                        sanitizeInput($_POST['available_days']),
                        sanitizeInput($_POST['available_time'])
                    ]);
                    $success = "Doctor added successfully!";
                    break;
                    
                case 'edit':
                    $stmt = $pdo->prepare("
                        UPDATE doctors SET 
                            name = ?, specialization = ?, phone = ?, email = ?, address = ?,
                            experience_years = ?, qualification = ?, consultation_fee = ?,
                            available_days = ?, available_time = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        sanitizeInput($_POST['name']),
                        sanitizeInput($_POST['specialization']),
                        sanitizeInput($_POST['phone']),
                        sanitizeInput($_POST['email']),
                        sanitizeInput($_POST['address']),
                        (int)$_POST['experience_years'],
                        sanitizeInput($_POST['qualification']),
                        (float)$_POST['consultation_fee'],
                        sanitizeInput($_POST['available_days']),
                        sanitizeInput($_POST['available_time']),
                        (int)$_POST['id']
                    ]);
                    $success = "Doctor updated successfully!";
                    break;
                    
                case 'delete':
                    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id = ?");
                    $stmt->execute([(int)$_POST['id']]);
                    $success = "Doctor deleted successfully!";
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Fetch all doctors
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM doctors ORDER BY name");
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching doctors: " . $e->getMessage();
    $doctors = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Pro - Doctor Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="executive-dashboard">
    <!-- Executive Header -->
    <header class="header">
        <div class="header-container">
            <div class="header-brand">
                <div class="brand-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="brand-text">
                    <h1>MediCare Pro</h1>
                    <span>Healthcare Excellence</span>
                </div>
            </div>
            
            <nav class="header-nav">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-chart-pie"></i>
                    Dashboard
                </a>
                <a href="doctors.php" class="nav-link active">
                    <i class="fas fa-user-md"></i>
                    Doctors
                </a>
                <a href="patients.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    Patients
                </a>
                <a href="appointments.php" class="nav-link">
                    <i class="fas fa-calendar-check"></i>
                    Appointments
                </a>
                <a href="staff.php" class="nav-link">
                    <i class="fas fa-user-friends"></i>
                    Staff
                </a>
            </nav>
            
            <div class="header-actions">
                <div class="admin-profile">
                    <i class="fas fa-user-shield"></i>
                    <span>Admin Panel</span>
                </div>
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-layout">
        <div class="content-container page-enter">
            <!-- Page Header -->
            <div class="page-header gradient-primary">
                <div class="page-header-content">
                    <div class="page-title">
                        <h1><i class="fas fa-user-md"></i> Doctor Management</h1>
                        <p>Manage healthcare professionals and their specializations</p>
                    </div>
                    <button class="btn btn-white hover-lift" onclick="openModal('addDoctorModal')">
                        <i class="fas fa-plus"></i>
                        Add New Doctor
                    </button>
                </div>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($success)): ?>
            <div class="alert alert-success card-enter stagger-1">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-error card-enter stagger-1">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <!-- Doctors Statistics -->
            <div class="stats-grid card-enter stagger-2">
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count($doctors); ?></div>
                        <div class="stat-label">Total Doctors</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count(array_unique(array_column($doctors, 'specialization'))); ?></div>
                        <div class="stat-label">Specializations</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo array_sum(array_column($doctors, 'experience_years')); ?></div>
                        <div class="stat-label">Combined Experience</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-award"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number">$<?php echo number_format(array_sum(array_column($doctors, 'consultation_fee'))); ?></div>
                        <div class="stat-label">Total Consultation Fees</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>

            <!-- Doctors Table -->
            <div class="professional-card card-enter stagger-3">
                <div class="card-header">
                    <h2><i class="fas fa-list"></i> Medical Staff Directory</h2>
                    <div class="card-actions">
                        <input type="text" id="searchInput" placeholder="Search doctors..." class="search-input">
                        <button class="btn btn-outline btn-sm" onclick="exportData()">
                            <i class="fas fa-download"></i>
                            Export
                        </button>
                    </div>
                </div>
                
                <div class="table-container">
                    <table class="professional-table">
                        <thead>
                            <tr>
                                <th>Doctor Details</th>
                                <th>Specialization</th>
                                <th>Contact</th>
                                <th>Experience</th>
                                <th>Consultation Fee</th>
                                <th>Availability</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="doctorsTableBody">
                            <?php foreach ($doctors as $index => $doctor): ?>
                            <tr class="table-row zoom-enter stagger-<?php echo ($index % 5) + 1; ?>">
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <i class="fas fa-user-md"></i>
                                        </div>
                                        <div class="user-details">
                                            <div class="user-name"><?php echo htmlspecialchars($doctor['name']); ?></div>
                                            <div class="user-email"><?php echo htmlspecialchars($doctor['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-primary"><?php echo htmlspecialchars($doctor['specialization']); ?></span>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div><i class="fas fa-phone"></i> <?php echo htmlspecialchars($doctor['phone']); ?></div>
                                        <div class="text-muted"><?php echo htmlspecialchars($doctor['address']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="experience-info">
                                        <span class="experience-years"><?php echo $doctor['experience_years']; ?> years</span>
                                        <div class="qualification"><?php echo htmlspecialchars($doctor['qualification']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fee-amount">$<?php echo number_format($doctor['consultation_fee']); ?></span>
                                </td>
                                <td>
                                    <div class="availability-info">
                                        <div class="available-days"><?php echo htmlspecialchars($doctor['available_days']); ?></div>
                                        <div class="available-time"><?php echo htmlspecialchars($doctor['available_time']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary hover-scale" 
                                                onclick="editDoctor(<?php echo htmlspecialchars(json_encode($doctor)); ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger hover-scale" 
                                                onclick="deleteDoctor(<?php echo $doctor['id']; ?>, '<?php echo htmlspecialchars($doctor['name']); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Doctor Modal -->
    <div id="addDoctorModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-md"></i> Add New Doctor</h2>
                <button class="modal-close" onclick="closeModal('addDoctorModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form method="POST" class="professional-form">
                <input type="hidden" name="action" value="add">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <select id="specialization" name="specialization" required class="form-control">
                            <option value="">Select Specialization</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Orthopedics">Orthopedics</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="Dermatology">Dermatology</option>
                            <option value="General Medicine">General Medicine</option>
                            <option value="Surgery">Surgery</option>
                            <option value="Gynecology">Gynecology</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required class="form-control">
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" required class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="experience_years">Experience (Years)</label>
                        <input type="number" id="experience_years" name="experience_years" min="0" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="qualification">Qualification</label>
                        <input type="text" id="qualification" name="qualification" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="consultation_fee">Consultation Fee ($)</label>
                        <input type="number" id="consultation_fee" name="consultation_fee" min="0" step="0.01" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="available_days">Available Days</label>
                        <input type="text" id="available_days" name="available_days" placeholder="e.g., Mon-Fri" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="available_time">Available Time</label>
                        <input type="text" id="available_time" name="available_time" placeholder="e.g., 9:00 AM - 5:00 PM" required class="form-control">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addDoctorModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary hover-lift">
                        <i class="fas fa-plus"></i>
                        Add Doctor
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Doctor Modal -->
    <div id="editDoctorModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Edit Doctor</h2>
                <button class="modal-close" onclick="closeModal('editDoctorModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form method="POST" class="professional-form">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_id" name="id">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="edit_name">Full Name</label>
                        <input type="text" id="edit_name" name="name" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_specialization">Specialization</label>
                        <select id="edit_specialization" name="specialization" required class="form-control">
                            <option value="">Select Specialization</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Orthopedics">Orthopedics</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="Dermatology">Dermatology</option>
                            <option value="General Medicine">General Medicine</option>
                            <option value="Surgery">Surgery</option>
                            <option value="Gynecology">Gynecology</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_phone">Phone Number</label>
                        <input type="tel" id="edit_phone" name="phone" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_email">Email Address</label>
                        <input type="email" id="edit_email" name="email" required class="form-control">
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="edit_address">Address</label>
                        <textarea id="edit_address" name="address" required class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_experience_years">Experience (Years)</label>
                        <input type="number" id="edit_experience_years" name="experience_years" min="0" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_qualification">Qualification</label>
                        <input type="text" id="edit_qualification" name="qualification" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_consultation_fee">Consultation Fee ($)</label>
                        <input type="number" id="edit_consultation_fee" name="consultation_fee" min="0" step="0.01" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_available_days">Available Days</label>
                        <input type="text" id="edit_available_days" name="available_days" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_available_time">Available Time</label>
                        <input type="text" id="edit_available_time" name="available_time" required class="form-control">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editDoctorModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary hover-lift">
                        <i class="fas fa-save"></i>
                        Update Doctor
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content modal-sm">
            <div class="modal-header">
                <h2><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Delete</h2>
                <button class="modal-close" onclick="closeModal('deleteModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteItemName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            
            <form method="POST" class="modal-actions">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" id="delete_id" name="id">
                
                <button type="button" class="btn btn-outline" onclick="closeModal('deleteModal')">Cancel</button>
                <button type="submit" class="btn btn-danger hover-lift">
                    <i class="fas fa-trash"></i>
                    Delete
                </button>
            </form>
        </div>
    </div>

    <script>
        // Modal Functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Edit Doctor Function
        function editDoctor(doctor) {
            document.getElementById('edit_id').value = doctor.id;
            document.getElementById('edit_name').value = doctor.name;
            document.getElementById('edit_specialization').value = doctor.specialization;
            document.getElementById('edit_phone').value = doctor.phone;
            document.getElementById('edit_email').value = doctor.email;
            document.getElementById('edit_address').value = doctor.address;
            document.getElementById('edit_experience_years').value = doctor.experience_years;
            document.getElementById('edit_qualification').value = doctor.qualification;
            document.getElementById('edit_consultation_fee').value = doctor.consultation_fee;
            document.getElementById('edit_available_days').value = doctor.available_days;
            document.getElementById('edit_available_time').value = doctor.available_time;
            
            openModal('editDoctorModal');
        }

        // Delete Doctor Function
        function deleteDoctor(id, name) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteItemName').textContent = name;
            openModal('deleteModal');
        }

        // Search Function
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#doctorsTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Export Function
        function exportData() {
            // Simple CSV export
            const table = document.querySelector('.professional-table');
            let csv = [];
            const rows = table.querySelectorAll('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const row = [], cols = rows[i].querySelectorAll('td, th');
                
                for (let j = 0; j < cols.length - 1; j++) { // Exclude actions column
                    row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
                }
                csv.push(row.join(','));
            }
            
            const csvFile = new Blob([csv.join('\n')], {type: 'text/csv'});
            const downloadLink = document.createElement('a');
            downloadLink.download = 'doctors_' + new Date().toISOString().slice(0,10) + '.csv';
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = 'none';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }

        // Close modals when clicking outside
        window.addEventListener('click', function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        });

        // Initialize animations on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Trigger animations for elements
            const elements = document.querySelectorAll('.card-enter, .page-enter, .zoom-enter');
            elements.forEach((element, index) => {
                element.style.animationDelay = (index * 0.1) + 's';
            });
        });
    </script>
</body>
</html>
