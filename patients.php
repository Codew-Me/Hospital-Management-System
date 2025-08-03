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
                        INSERT INTO patients (name, phone, email, address, age, gender, 
                                            medical_history, emergency_contact) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        sanitizeInput($_POST['name']),
                        sanitizeInput($_POST['phone']),
                        sanitizeInput($_POST['email']),
                        sanitizeInput($_POST['address']),
                        (int)$_POST['age'],
                        sanitizeInput($_POST['gender']),
                        sanitizeInput($_POST['medical_history']),
                        sanitizeInput($_POST['emergency_contact'])
                    ]);
                    $success = "Patient registered successfully!";
                    break;
                    
                case 'edit':
                    $stmt = $pdo->prepare("
                        UPDATE patients SET 
                            name = ?, phone = ?, email = ?, address = ?, age = ?,
                            gender = ?, medical_history = ?, emergency_contact = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        sanitizeInput($_POST['name']),
                        sanitizeInput($_POST['phone']),
                        sanitizeInput($_POST['email']),
                        sanitizeInput($_POST['address']),
                        (int)$_POST['age'],
                        sanitizeInput($_POST['gender']),
                        sanitizeInput($_POST['medical_history']),
                        sanitizeInput($_POST['emergency_contact']),
                        (int)$_POST['id']
                    ]);
                    $success = "Patient updated successfully!";
                    break;
                    
                case 'delete':
                    $stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
                    $stmt->execute([(int)$_POST['id']]);
                    $success = "Patient record deleted successfully!";
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Fetch all patients with appointment count
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("
        SELECT p.*, 
               COUNT(a.id) as appointment_count,
               MAX(a.appointment_date) as last_appointment
        FROM patients p
        LEFT JOIN appointments a ON p.id = a.patient_id
        GROUP BY p.id
        ORDER BY p.name
    ");
    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching patients: " . $e->getMessage();
    $patients = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Pro - Patient Management</title>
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
                <a href="doctors.php" class="nav-link">
                    <i class="fas fa-user-md"></i>
                    Doctors
                </a>
                <a href="patients.php" class="nav-link active">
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
            <div class="page-header gradient-secondary">
                <div class="page-header-content">
                    <div class="page-title">
                        <h1><i class="fas fa-users"></i> Patient Management</h1>
                        <p>Comprehensive patient records and healthcare history</p>
                    </div>
                    <button class="btn btn-white hover-lift" onclick="openModal('addPatientModal')">
                        <i class="fas fa-user-plus"></i>
                        Register New Patient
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

            <!-- Patient Statistics -->
            <div class="stats-grid card-enter stagger-2">
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count($patients); ?></div>
                        <div class="stat-label">Total Patients</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count(array_filter($patients, function($p) { return $p['gender'] === 'Male'; })); ?></div>
                        <div class="stat-label">Male Patients</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-mars"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count(array_filter($patients, function($p) { return $p['gender'] === 'Female'; })); ?></div>
                        <div class="stat-label">Female Patients</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-venus"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo array_sum(array_column($patients, 'appointment_count')); ?></div>
                        <div class="stat-label">Total Appointments</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
            </div>

            <!-- Patients Table -->
            <div class="professional-card card-enter stagger-3">
                <div class="card-header">
                    <h2><i class="fas fa-clipboard-list"></i> Patient Registry</h2>
                    <div class="card-actions">
                        <input type="text" id="searchInput" placeholder="Search patients..." class="search-input">
                        <select id="genderFilter" class="form-control" style="width: auto; display: inline-block;">
                            <option value="">All Genders</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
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
                                <th>Patient Details</th>
                                <th>Demographics</th>
                                <th>Contact Information</th>
                                <th>Medical History</th>
                                <th>Appointments</th>
                                <th>Emergency Contact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="patientsTableBody">
                            <?php foreach ($patients as $index => $patient): ?>
                            <tr class="table-row zoom-enter stagger-<?php echo ($index % 5) + 1; ?>">
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="user-details">
                                            <div class="user-name"><?php echo htmlspecialchars($patient['name']); ?></div>
                                            <div class="user-email"><?php echo htmlspecialchars($patient['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="demographics-info">
                                        <span class="age">Age: <?php echo $patient['age']; ?></span>
                                        <span class="badge <?php echo $patient['gender'] === 'Male' ? 'badge-primary' : ($patient['gender'] === 'Female' ? 'badge-secondary' : 'badge-outline'); ?>">
                                            <?php echo htmlspecialchars($patient['gender']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div><i class="fas fa-phone"></i> <?php echo htmlspecialchars($patient['phone']); ?></div>
                                        <div class="text-muted"><?php echo htmlspecialchars($patient['address']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="medical-history">
                                        <?php if (!empty($patient['medical_history'])): ?>
                                            <span class="history-text"><?php echo htmlspecialchars(substr($patient['medical_history'], 0, 50)) . (strlen($patient['medical_history']) > 50 ? '...' : ''); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">No history recorded</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="appointment-stats">
                                        <span class="appointment-count"><?php echo $patient['appointment_count']; ?> appointments</span>
                                        <?php if ($patient['last_appointment']): ?>
                                            <div class="last-appointment">Last: <?php echo date('M j, Y', strtotime($patient['last_appointment'])); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="emergency-contact">
                                        <?php echo htmlspecialchars($patient['emergency_contact']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary hover-scale" 
                                                onclick="editPatient(<?php echo htmlspecialchars(json_encode($patient)); ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success hover-scale" 
                                                onclick="viewHistory(<?php echo $patient['id']; ?>)">
                                            <i class="fas fa-file-medical"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger hover-scale" 
                                                onclick="deletePatient(<?php echo $patient['id']; ?>, '<?php echo htmlspecialchars($patient['name']); ?>')">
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

    <!-- Add Patient Modal -->
    <div id="addPatientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-plus"></i> Register New Patient</h2>
                <button class="modal-close" onclick="closeModal('addPatientModal')">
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
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="number" id="age" name="age" min="0" max="150" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required class="form-control">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" required class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="medical_history">Medical History</label>
                        <textarea id="medical_history" name="medical_history" class="form-control" rows="3" placeholder="Any chronic conditions, allergies, previous surgeries, etc."></textarea>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="emergency_contact">Emergency Contact</label>
                        <input type="text" id="emergency_contact" name="emergency_contact" required class="form-control" placeholder="Name and phone number">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addPatientModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary hover-lift">
                        <i class="fas fa-user-plus"></i>
                        Register Patient
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Patient Modal -->
    <div id="editPatientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Edit Patient</h2>
                <button class="modal-close" onclick="closeModal('editPatientModal')">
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
                        <label for="edit_phone">Phone Number</label>
                        <input type="tel" id="edit_phone" name="phone" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_email">Email Address</label>
                        <input type="email" id="edit_email" name="email" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_age">Age</label>
                        <input type="number" id="edit_age" name="age" min="0" max="150" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_gender">Gender</label>
                        <select id="edit_gender" name="gender" required class="form-control">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="edit_address">Address</label>
                        <textarea id="edit_address" name="address" required class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="edit_medical_history">Medical History</label>
                        <textarea id="edit_medical_history" name="medical_history" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="edit_emergency_contact">Emergency Contact</label>
                        <input type="text" id="edit_emergency_contact" name="emergency_contact" required class="form-control">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editPatientModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary hover-lift">
                        <i class="fas fa-save"></i>
                        Update Patient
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
                <p class="text-danger">This will also delete all associated appointment records.</p>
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

        // Edit Patient Function
        function editPatient(patient) {
            document.getElementById('edit_id').value = patient.id;
            document.getElementById('edit_name').value = patient.name;
            document.getElementById('edit_phone').value = patient.phone;
            document.getElementById('edit_email').value = patient.email;
            document.getElementById('edit_address').value = patient.address;
            document.getElementById('edit_age').value = patient.age;
            document.getElementById('edit_gender').value = patient.gender;
            document.getElementById('edit_medical_history').value = patient.medical_history || '';
            document.getElementById('edit_emergency_contact').value = patient.emergency_contact;
            
            openModal('editPatientModal');
        }

        // Delete Patient Function
        function deletePatient(id, name) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteItemName').textContent = name;
            openModal('deleteModal');
        }

        // View History Function
        function viewHistory(patientId) {
            // Redirect to appointments page with patient filter
            window.location.href = 'appointments.php?patient_id=' + patientId;
        }

        // Search Function
        document.getElementById('searchInput').addEventListener('input', function() {
            filterTable();
        });

        document.getElementById('genderFilter').addEventListener('change', function() {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const genderFilter = document.getElementById('genderFilter').value;
            const rows = document.querySelectorAll('#patientsTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const matchesSearch = text.includes(searchTerm);
                const matchesGender = !genderFilter || text.includes(genderFilter.toLowerCase());
                
                row.style.display = matchesSearch && matchesGender ? '' : 'none';
            });
        }

        // Export Function
        function exportData() {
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
            downloadLink.download = 'patients_' + new Date().toISOString().slice(0,10) + '.csv';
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
            const elements = document.querySelectorAll('.card-enter, .page-enter, .zoom-enter');
            elements.forEach((element, index) => {
                element.style.animationDelay = (index * 0.1) + 's';
            });
        });
    </script>
</body>
</html>
