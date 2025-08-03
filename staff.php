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
                        INSERT INTO staff (name, position, phone, email, address, 
                                         salary, hire_date, department) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        sanitizeInput($_POST['name']),
                        sanitizeInput($_POST['position']),
                        sanitizeInput($_POST['phone']),
                        sanitizeInput($_POST['email']),
                        sanitizeInput($_POST['address']),
                        (float)$_POST['salary'],
                        sanitizeInput($_POST['hire_date']),
                        sanitizeInput($_POST['department'])
                    ]);
                    $success = "Staff member added successfully!";
                    break;
                    
                case 'edit':
                    $stmt = $pdo->prepare("
                        UPDATE staff SET 
                            name = ?, position = ?, phone = ?, email = ?, address = ?,
                            salary = ?, hire_date = ?, department = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        sanitizeInput($_POST['name']),
                        sanitizeInput($_POST['position']),
                        sanitizeInput($_POST['phone']),
                        sanitizeInput($_POST['email']),
                        sanitizeInput($_POST['address']),
                        (float)$_POST['salary'],
                        sanitizeInput($_POST['hire_date']),
                        sanitizeInput($_POST['department']),
                        (int)$_POST['id']
                    ]);
                    $success = "Staff member updated successfully!";
                    break;
                    
                case 'delete':
                    $stmt = $pdo->prepare("DELETE FROM staff WHERE id = ?");
                    $stmt->execute([(int)$_POST['id']]);
                    $success = "Staff member deleted successfully!";
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Fetch all staff members
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("
        SELECT *, 
               DATEDIFF(CURDATE(), hire_date) as days_employed,
               FLOOR(DATEDIFF(CURDATE(), hire_date) / 365) as years_employed
        FROM staff 
        ORDER BY name
    ");
    $staff = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching staff: " . $e->getMessage();
    $staff = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Pro - Staff Management</title>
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
                <a href="appointments.php" class="nav-link">
                    <i class="fas fa-calendar-check"></i>
                    Appointments
                </a>
                <a href="staff.php" class="nav-link active">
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
            <div class="page-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);">
                <div class="page-header-content">
                    <div class="page-title">
                        <h1><i class="fas fa-user-friends"></i> Staff Management</h1>
                        <p>Manage hospital workforce and human resources</p>
                    </div>
                    <button class="btn btn-white hover-lift" onclick="openModal('addStaffModal')">
                        <i class="fas fa-user-plus"></i>
                        Add Staff Member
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

            <!-- Staff Statistics -->
            <div class="stats-grid card-enter stagger-2">
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count($staff); ?></div>
                        <div class="stat-label">Total Staff</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count(array_unique(array_column($staff, 'department'))); ?></div>
                        <div class="stat-label">Departments</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number">$<?php echo number_format(array_sum(array_column($staff, 'salary'))); ?></div>
                        <div class="stat-label">Total Payroll</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                
                <div class="stat-card hover-lift">
                    <div class="stat-content">
                        <div class="stat-number"><?php echo count($staff) > 0 ? round(array_sum(array_column($staff, 'years_employed')) / count($staff), 1) : 0; ?></div>
                        <div class="stat-label">Avg. Experience (Years)</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>

            <!-- Staff Table -->
            <div class="professional-card card-enter stagger-3">
                <div class="card-header">
                    <h2><i class="fas fa-id-badge"></i> Employee Directory</h2>
                    <div class="card-actions">
                        <input type="text" id="searchInput" placeholder="Search staff..." class="search-input">
                        <select id="departmentFilter" class="form-control" style="width: auto; display: inline-block;">
                            <option value="">All Departments</option>
                            <?php 
                            $departments = array_unique(array_column($staff, 'department'));
                            foreach ($departments as $department): 
                            ?>
                                <option value="<?php echo htmlspecialchars($department); ?>"><?php echo htmlspecialchars($department); ?></option>
                            <?php endforeach; ?>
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
                                <th>Employee Details</th>
                                <th>Position & Department</th>
                                <th>Contact Information</th>
                                <th>Employment</th>
                                <th>Salary</th>
                                <th>Experience</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="staffTableBody">
                            <?php foreach ($staff as $index => $member): ?>
                            <tr class="table-row zoom-enter stagger-<?php echo ($index % 5) + 1; ?>">
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <i class="fas fa-user-tie"></i>
                                        </div>
                                        <div class="user-details">
                                            <div class="user-name"><?php echo htmlspecialchars($member['name']); ?></div>
                                            <div class="user-email"><?php echo htmlspecialchars($member['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="position-info">
                                        <span class="position-title"><?php echo htmlspecialchars($member['position']); ?></span>
                                        <span class="badge badge-outline"><?php echo htmlspecialchars($member['department']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div><i class="fas fa-phone"></i> <?php echo htmlspecialchars($member['phone']); ?></div>
                                        <div class="text-muted"><?php echo htmlspecialchars($member['address']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="employment-info">
                                        <div class="hire-date">Hired: <?php echo date('M j, Y', strtotime($member['hire_date'])); ?></div>
                                        <div class="employment-status">
                                            <span class="badge badge-success">Active</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="salary-info">
                                        <span class="salary-amount">$<?php echo number_format($member['salary']); ?></span>
                                        <div class="salary-period">per year</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="experience-info">
                                        <span class="experience-years"><?php echo $member['years_employed']; ?> years</span>
                                        <div class="experience-days"><?php echo $member['days_employed']; ?> days</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary hover-scale" 
                                                onclick="editStaff(<?php echo htmlspecialchars(json_encode($member)); ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info hover-scale" 
                                                onclick="viewProfile(<?php echo $member['id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger hover-scale" 
                                                onclick="deleteStaff(<?php echo $member['id']; ?>, '<?php echo htmlspecialchars($member['name']); ?>')">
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

    <!-- Add Staff Modal -->
    <div id="addStaffModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-plus"></i> Add New Staff Member</h2>
                <button class="modal-close" onclick="closeModal('addStaffModal')">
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
                        <label for="position">Position</label>
                        <input type="text" id="position" name="position" required class="form-control" placeholder="e.g., Nurse, Technician, Administrator">
                    </div>
                    
                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" required class="form-control">
                            <option value="">Select Department</option>
                            <option value="Administration">Administration</option>
                            <option value="Emergency">Emergency</option>
                            <option value="Surgery">Surgery</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Laboratory">Laboratory</option>
                            <option value="Radiology">Radiology</option>
                            <option value="Pharmacy">Pharmacy</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="Security">Security</option>
                            <option value="IT Support">IT Support</option>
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
                        <label for="salary">Annual Salary ($)</label>
                        <input type="number" id="salary" name="salary" min="0" step="1000" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="hire_date">Hire Date</label>
                        <input type="date" id="hire_date" name="hire_date" required class="form-control" max="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addStaffModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary hover-lift">
                        <i class="fas fa-user-plus"></i>
                        Add Staff Member
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Staff Modal -->
    <div id="editStaffModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Edit Staff Member</h2>
                <button class="modal-close" onclick="closeModal('editStaffModal')">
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
                        <label for="edit_position">Position</label>
                        <input type="text" id="edit_position" name="position" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_department">Department</label>
                        <select id="edit_department" name="department" required class="form-control">
                            <option value="">Select Department</option>
                            <option value="Administration">Administration</option>
                            <option value="Emergency">Emergency</option>
                            <option value="Surgery">Surgery</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Laboratory">Laboratory</option>
                            <option value="Radiology">Radiology</option>
                            <option value="Pharmacy">Pharmacy</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="Security">Security</option>
                            <option value="IT Support">IT Support</option>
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
                        <label for="edit_salary">Annual Salary ($)</label>
                        <input type="number" id="edit_salary" name="salary" min="0" step="1000" required class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_hire_date">Hire Date</label>
                        <input type="date" id="edit_hire_date" name="hire_date" required class="form-control">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editStaffModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary hover-lift">
                        <i class="fas fa-save"></i>
                        Update Staff Member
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
                <p class="text-danger">This action will permanently remove the staff member from the system.</p>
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

        // Edit Staff Function
        function editStaff(member) {
            document.getElementById('edit_id').value = member.id;
            document.getElementById('edit_name').value = member.name;
            document.getElementById('edit_position').value = member.position;
            document.getElementById('edit_department').value = member.department;
            document.getElementById('edit_phone').value = member.phone;
            document.getElementById('edit_email').value = member.email;
            document.getElementById('edit_address').value = member.address;
            document.getElementById('edit_salary').value = member.salary;
            document.getElementById('edit_hire_date').value = member.hire_date;
            
            openModal('editStaffModal');
        }

        // Delete Staff Function
        function deleteStaff(id, name) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteItemName').textContent = name;
            openModal('deleteModal');
        }

        // View Profile Function
        function viewProfile(staffId) {
            alert('Profile view feature coming soon!');
        }

        // Search and Filter Functions
        document.getElementById('searchInput').addEventListener('input', function() {
            filterTable();
        });

        document.getElementById('departmentFilter').addEventListener('change', function() {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const departmentFilter = document.getElementById('departmentFilter').value;
            const rows = document.querySelectorAll('#staffTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const matchesSearch = text.includes(searchTerm);
                const matchesDepartment = !departmentFilter || text.includes(departmentFilter.toLowerCase());
                
                row.style.display = matchesSearch && matchesDepartment ? '' : 'none';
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
            downloadLink.download = 'staff_' + new Date().toISOString().slice(0,10) + '.csv';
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
