<?php
require_once 'config/config.php';
requireAdminLogin();

try {
    $pdo = getDBConnection();
    
    // Get statistics
    $stats = [];
    
    // Total doctors
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM doctors");
    $stats['doctors'] = $stmt->fetch()['count'];
    
    // Total patients
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM patients");
    $stats['patients'] = $stmt->fetch()['count'];
    
    // Total appointments
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments");
    $stats['appointments'] = $stmt->fetch()['count'];
    
    // Total staff
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM staff");
    $stats['staff'] = $stmt->fetch()['count'];
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Dashboard - MediCare Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, var(--white) 0%, var(--gray-25) 100%);
            border-bottom: 1px solid var(--gray-200);
            padding: 2rem 0;
            margin-bottom: 2rem;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .dashboard-subtitle {
            color: var(--gray-600);
            font-size: 1rem;
        }

        .dashboard-content {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .quick-actions {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-xs);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .quick-actions h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 1rem;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            background: var(--gray-25);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            text-decoration: none;
            color: var(--gray-700);
            transition: var(--transition-smooth);
            font-weight: 500;
        }

        .action-btn:hover {
            background: var(--secondary-color);
            color: var(--white);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .action-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .recent-activities {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-xs);
            overflow: hidden;
        }

        .recent-activities-header {
            background: var(--gray-25);
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .recent-activities-header h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--gray-900);
            margin: 0;
        }

        .activity-list {
            padding: 1.5rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-100);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 32px;
            height: 32px;
            background: var(--secondary-color);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
            color: var(--gray-900);
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.75rem;
            color: var(--gray-500);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="dashboard-header">
        <div class="container">
            <h1 class="dashboard-title">Executive Dashboard</h1>
            <p class="dashboard-subtitle">Healthcare Management Overview & Analytics</p>
        </div>
    </div>
    
    <div class="container dashboard-content">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Executive Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon primary">⚕️</div>
                <div class="stat-value"><?php echo $stats['doctors']; ?></div>
                <div class="stat-label">Medical Professionals</div>
                <div class="stat-change positive">↗ +2 this month</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon success">👥</div>
                <div class="stat-value"><?php echo $stats['patients']; ?></div>
                <div class="stat-label">Registered Patients</div>
                <div class="stat-change positive">↗ +15 this week</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon warning">📅</div>
                <div class="stat-value"><?php echo $stats['appointments']; ?></div>
                <div class="stat-label">Total Appointments</div>
                <div class="stat-change positive">↗ +8 today</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon danger">👨‍💼</div>
                <div class="stat-value"><?php echo $stats['staff']; ?></div>
                <div class="stat-label">Staff Members</div>
                <div class="stat-change positive">↗ +1 this month</div>
            </div>
        </div>
        
        <!-- Executive Quick Actions -->
        <div class="quick-actions">
            <h3>Quick Management Actions</h3>
            <div class="action-buttons">
                <a href="doctors.php" class="action-btn">
                    <div class="action-icon">⚕️</div>
                    <span>Manage Doctors</span>
                </a>
                <a href="patients.php" class="action-btn">
                    <div class="action-icon">👥</div>
                    <span>Patient Records</span>
                </a>
                <a href="appointments.php" class="action-btn">
                    <div class="action-icon">📅</div>
                    <span>Appointments</span>
                </a>
                <a href="staff.php" class="action-btn">
                    <div class="action-icon">👨‍💼</div>
                    <span>Staff Management</span>
                </a>
                <a href="schedule.php" class="action-btn">
                    <div class="action-icon">🗓️</div>
                    <span>Schedule Overview</span>
                </a>
            </div>
        </div>

        <!-- Recent System Activities -->
        <div class="recent-activities">
            <div class="recent-activities-header">
                <h3>Recent System Activities</h3>
            </div>
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-icon">👨‍⚕️</div>
                    <div class="activity-content">
                        <div class="activity-title">New doctor Dr. Sarah Johnson registered</div>
                        <div class="activity-time">2 hours ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">📅</div>
                    <div class="activity-content">
                        <div class="activity-title">15 new appointments scheduled today</div>
                        <div class="activity-time">4 hours ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">👥</div>
                    <div class="activity-content">
                        <div class="activity-title">New patient John Smith registered</div>
                        <div class="activity-time">6 hours ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">🔄</div>
                    <div class="activity-content">
                        <div class="activity-title">System backup completed successfully</div>
                        <div class="activity-time">12 hours ago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
