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
                        INSERT INTO appointments (patient_id, doctor_id, appointment_date, 
                                                appointment_time, status, notes) 
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        (int)$_POST['patient_id'],
                        (int)$_POST['doctor_id'],
                        sanitizeInput($_POST['appointment_date']),
                        sanitizeInput($_POST['appointment_time']),
                        sanitizeInput($_POST['status']),
                        sanitizeInput($_POST['notes'])
                    ]);
                    $success = "Appointment scheduled successfully!";
                    break;
                    
                case 'edit':
                    $stmt = $pdo->prepare("
                        UPDATE appointments SET 
                            patient_id = ?, doctor_id = ?, appointment_date = ?, 
                            appointment_time = ?, status = ?, notes = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        (int)$_POST['patient_id'],
                        (int)$_POST['doctor_id'],
                        sanitizeInput($_POST['appointment_date']),
                        sanitizeInput($_POST['appointment_time']),
                        sanitizeInput($_POST['status']),
                        sanitizeInput($_POST['notes']),
                        (int)$_POST['id']
                    ]);
                    $success = "Appointment updated successfully!";
                    break;
                    
                case 'delete':
                    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
                    $stmt->execute([(int)$_POST['id']]);
                    $success = "Appointment deleted successfully!";
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Filter by patient ID if provided
$patient_filter = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : null;

// Fetch all appointments with patient and doctor details
try {
    $pdo = getDBConnection();
    $sql = "
        SELECT a.*, 
               p.name as patient_name, p.phone as patient_phone,
               d.name as doctor_name, d.specialization
        FROM appointments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN doctors d ON a.doctor_id = d.id
    ";
    
    if ($patient_filter) {
        $sql .= " WHERE a.patient_id = ?";
        $stmt = $pdo->prepare($sql . " ORDER BY a.appointment_date DESC, a.appointment_time");
        $stmt->execute([$patient_filter]);
    } else {
        $stmt = $pdo->query($sql . " ORDER BY a.appointment_date DESC, a.appointment_time");
    }
    
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get patients and doctors for dropdowns
    $patients = $pdo->query("SELECT id, name FROM patients ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    $doctors = $pdo->query("SELECT id, name, specialization FROM doctors ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $error = "Error fetching appointments: " . $e->getMessage();
    $appointments = [];
    $patients = [];
    $doctors = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Pro - Appointment Management</title>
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
                <a href="patients.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    Patients
                </a>
                <a href="appointments.php" class="nav-link active">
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
            <div class="page-header gradient-success">
                <div class="page-header-content">
                    <div class="page-title">
                        <h1><i class="fas fa-calendar-check"></i> Appointment Management</h1>
                        <p>Schedule and manage patient appointments efficiently</p>
                        <?php if ($patient_filter): ?>
                            <div class="filter-badge">
                                <i class="fas fa-filter"></i>
                                Filtered by patient ID: <?php echo $patient_filter; ?>
                                <a href="appointments.php" class="remove-filter">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button class="btn btn-white hover-lift" onclick="openModal('addAppointmentModal')">
                        <i class="fas fa-calendar-plus"></i>
                        Schedule Appointment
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

            <!-- Appointment Statistics -->
            <div class="stats-grid card-enter stagger-2">
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count($appointments); ?></div>
                        <div class="stat-label">Total Appointments</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count(array_filter($appointments, function($a) { return $a['status'] === 'Scheduled'; })); ?></div>
                        <div class="stat-label">Scheduled</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count(array_filter($appointments, function($a) { return $a['status'] === 'Completed'; })); ?></div>
                        <div class="stat-label">Completed</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count(array_filter($appointments, function($a) { return $a['status'] === 'Cancelled'; })); ?></div>
                        <div class="stat-label">Cancelled</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>

            <!-- Appointments Table -->
            <div class="professional-card card-enter stagger-3">
                <div class="card-header">
                    <h2><i class="fas fa-calendar-alt"></i> Appointment Schedule</h2>
                    <div class="card-actions">
                        <input type="text" id="searchInput" placeholder="Search appointments..." class="search-input">
                        <select id="statusFilter" class="form-control" style="width: auto; display: inline-block;">
                            <option value="">All Status</option>
                            <option value="Scheduled">Scheduled</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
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
                                <th>Appointment Details</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="appointmentsTableBody">
                            <?php foreach ($appointments as $index => $appointment): ?>
                            <tr class="table-row zoom-enter stagger-<?php echo ($index % 5) + 1; ?>">
                                <td>
                                    <div class="appointment-info">
                                        <div class="appointment-id">ID: #<?php echo $appointment['id']; ?></div>
                                        <div class="appointment-type">
                                            <i class="fas fa-stethoscope"></i>
                                            <?php echo htmlspecialchars($appointment['specialization']); ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="patient-info">
                                        <div class="patient-name"><?php echo htmlspecialchars($appointment['patient_name']); ?></div>
                                        <div class="patient-phone"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($appointment['patient_phone']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="doctor-info">
                                        <div class="doctor-name">Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></div>
                                        <div class="doctor-specialty"><?php echo htmlspecialchars($appointment['specialization']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="appointment-date">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?>
                                        </div>
                                        <div class="appointment-time">
                                            <i class="fas fa-clock"></i>
                                            <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    $statusIcon = '';
                                    switch($appointment['status']) {
                                        case 'Scheduled':
                                            $statusClass = 'badge-primary';
                                            $statusIcon = 'fa-clock';
                                            break;
                                        case 'Completed':
                                            $statusClass = 'badge-success';
                                            $statusIcon = 'fa-check-circle';
                                            break;
                                        case 'Cancelled':
                                            $statusClass = 'badge-danger';
                                            $statusIcon = 'fa-times-circle';
                                            break;
                                        default:
                                            $statusClass = 'badge-outline';
                                            $statusIcon = 'fa-question-circle';
                                    }
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>">
                                        <i class="fas <?php echo $statusIcon; ?>"></i>
                                        <?php echo htmlspecialchars($appointment['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="notes-info">
                                        <?php if (!empty($appointment['notes'])): ?>
                                            <span class="notes-text"><?php echo htmlspecialchars(substr($appointment['notes'], 0, 50)) . (strlen($appointment['notes']) > 50 ? '...' : ''); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">No notes</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary hover-scale" 
                                                onclick="editAppointment(<?php echo htmlspecialchars(json_encode($appointment)); ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success hover-scale" 
                                                onclick="updateStatus(<?php echo $appointment['id']; ?>, 'Completed')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger hover-scale" 
                                                onclick="deleteAppointment(<?php echo $appointment['id']; ?>, '#<?php echo $appointment['id']; ?>')">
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

    <!-- Add Appointment Modal -->
    <div id="addAppointmentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-calendar-plus"></i> Schedule New Appointment</h2>
                <button class="modal-close" onclick="closeModal('addAppointmentModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form method="POST" class="professional-form">
                <input type="hidden" name="action" value="add">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="patient_id">Patient</label>
                        <select id="patient_id" name="patient_id" required class="form-control">
                            <option value="">Select Patient</option>
                            <?php foreach ($patients as $patient): ?>
                                <option value="<?php echo $patient['id']; ?>"><?php echo htmlspecialchars($patient['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="doctor_id">Doctor</label>
                        <select id="doctor_id" name="doctor_id" required class="form-control">
                            <option value="">Select Doctor</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['id']; ?>">Dr. <?php echo htmlspecialchars($doctor['name']); ?> - <?php echo htmlspecialchars($doctor['specialization']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="appointment_date">Appointment Date</label>
                        <input type="date" id="appointment_date" name="appointment_date" required class="form-control" min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="appointment_time">Appointment Time</label>
                        <input type="time" id="appointment_time" name="appointment_time" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required class="form-control">
                            <option value="Scheduled">Scheduled</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Additional notes or instructions"></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addAppointmentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary hover-lift">
                        <i class="fas fa-calendar-plus"></i>
                        Schedule Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Appointment Modal -->
    <div id="editAppointmentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Edit Appointment</h2>
                <button class="modal-close" onclick="closeModal('editAppointmentModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form method="POST" class="professional-form">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_id" name="id">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="edit_patient_id">Patient</label>
                        <select id="edit_patient_id" name="patient_id" required class="form-control">
                            <option value="">Select Patient</option>
                            <?php foreach ($patients as $patient): ?>
                                <option value="<?php echo $patient['id']; ?>"><?php echo htmlspecialchars($patient['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_doctor_id">Doctor</label>
                        <select id="edit_doctor_id" name="doctor_id" required class="form-control">
                            <option value="">Select Doctor</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['id']; ?>">Dr. <?php echo htmlspecialchars($doctor['name']); ?> - <?php echo htmlspecialchars($doctor['specialization']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_appointment_date">Appointment Date</label>
                        <input type="date" id="edit_appointment_date" name="appointment_date" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_appointment_time">Appointment Time</label>
                        <input type="time" id="edit_appointment_time" name="appointment_time" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_status">Status</label>
                        <select id="edit_status" name="status" required class="form-control">
                            <option value="Scheduled">Scheduled</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label for="edit_notes">Notes</label>
                        <textarea id="edit_notes" name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editAppointmentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary hover-lift">
                        <i class="fas fa-save"></i>
                        Update Appointment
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
                <p>Are you sure you want to delete appointment <strong id="deleteItemName"></strong>?</p>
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

        // Edit Appointment Function
        function editAppointment(appointment) {
            document.getElementById('edit_id').value = appointment.id;
            document.getElementById('edit_patient_id').value = appointment.patient_id;
            document.getElementById('edit_doctor_id').value = appointment.doctor_id;
            document.getElementById('edit_appointment_date').value = appointment.appointment_date;
            document.getElementById('edit_appointment_time').value = appointment.appointment_time;
            document.getElementById('edit_status').value = appointment.status;
            document.getElementById('edit_notes').value = appointment.notes || '';
            
            openModal('editAppointmentModal');
        }

        // Delete Appointment Function
        function deleteAppointment(id, name) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteItemName').textContent = name;
            openModal('deleteModal');
        }

        // Update Status Function
        function updateStatus(id, status) {
            if (confirm('Are you sure you want to mark this appointment as ' + status + '?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                
                const fields = {
                    'action': 'edit',
                    'id': id,
                    'status': status
                };
                
                for (const [key, value] of Object.entries(fields)) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = value;
                    form.appendChild(input);
                }
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Search and Filter Functions
        document.getElementById('searchInput').addEventListener('input', function() {
            filterTable();
        });

        document.getElementById('statusFilter').addEventListener('change', function() {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const rows = document.querySelectorAll('#appointmentsTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const matchesSearch = text.includes(searchTerm);
                const matchesStatus = !statusFilter || text.includes(statusFilter.toLowerCase());
                
                row.style.display = matchesSearch && matchesStatus ? '' : 'none';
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
            downloadLink.download = 'appointments_' + new Date().toISOString().slice(0,10) + '.csv';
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
