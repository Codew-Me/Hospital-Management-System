<?php
require_once 'config/config.php';
requireAdminLogin();

// Get appointment statistics and conflicts
try {
    $pdo = getDBConnection();
    
    // Get today's appointments
    $stmt = $pdo->prepare("
        SELECT a.*, p.name as patient_name, d.name as doctor_name, d.specialization 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.appointment_date = CURDATE() 
        ORDER BY a.appointment_time ASC
    ");
    $stmt->execute();
    $today_appointments = $stmt->fetchAll();
    
    // Get appointment conflicts (same doctor, same date, same time)
    $stmt = $pdo->prepare("
        SELECT doctor_id, appointment_date, appointment_time, COUNT(*) as conflict_count
        FROM appointments 
        WHERE status != 'Cancelled' 
        GROUP BY doctor_id, appointment_date, appointment_time 
        HAVING COUNT(*) > 1
        ORDER BY appointment_date DESC, appointment_time ASC
    ");
    $stmt->execute();
    $conflicts = $stmt->fetchAll();
    
    // Get upcoming appointments (next 7 days)
    $stmt = $pdo->prepare("
        SELECT a.*, p.name as patient_name, d.name as doctor_name 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        AND a.status = 'Scheduled'
        ORDER BY a.appointment_date ASC, a.appointment_time ASC
    ");
    $stmt->execute();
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
    <title>Appointment Schedule - Hospital Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .schedule-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        .time-slot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: white;
            border-radius: 4px;
            margin-bottom: 0.5rem;
            border-left: 4px solid #28a745;
        }
        .conflict-slot {
            border-left-color: #dc3545;
            background: #fff5f5;
        }
        .conflict-badge {
            background: #dc3545;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.75rem;
        }
        @media (max-width: 768px) {
            .schedule-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>📅 Appointment Schedule</h1>
            <div>
                <a href="appointments.php" class="btn btn-success">Manage Appointments</a>
                <a href="dashboard.php" class="btn">Back to Dashboard</a>
            </div>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Conflicts Alert -->
        <?php if (!empty($conflicts)): ?>
            <div class="card" style="border-left: 4px solid #dc3545;">
                <div class="card-header" style="background: #dc3545;">
                    <h2>⚠️ Appointment Conflicts Detected</h2>
                </div>
                <div class="card-body">
                    <p style="color: #dc3545; margin-bottom: 1rem;">
                        <strong>Warning:</strong> The following time slots have conflicting appointments that need attention:
                    </p>
                    <?php foreach ($conflicts as $conflict): ?>
                        <div class="alert alert-danger">
                            <strong>Conflict:</strong> <?php echo $conflict['conflict_count']; ?> appointments scheduled for 
                            <?php echo formatDate($conflict['appointment_date']); ?> at 
                            <?php echo date('h:i A', strtotime($conflict['appointment_time'])); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="schedule-grid">
            <!-- Today's Schedule -->
            <div class="card">
                <div class="card-header">
                    <h2>📋 Today's Schedule</h2>
                    <span class="badge badge-scheduled"><?php echo count($today_appointments); ?> appointments</span>
                </div>
                <div class="card-body">
                    <?php if (empty($today_appointments)): ?>
                        <p style="text-align: center; color: #666; padding: 2rem;">
                            No appointments scheduled for today.
                        </p>
                    <?php else: ?>
                        <?php foreach ($today_appointments as $apt): ?>
                            <div class="time-slot">
                                <div>
                                    <div style="font-weight: 600; color: #667eea;">
                                        <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?>
                                    </div>
                                    <div><?php echo htmlspecialchars($apt['patient_name']); ?></div>
                                    <div style="font-size: 0.9rem; color: #666;">
                                        Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?> - <?php echo htmlspecialchars($apt['specialization']); ?>
                                    </div>
                                </div>
                                <div>
                                    <span class="badge badge-<?php echo strtolower($apt['status']); ?>">
                                        <?php echo $apt['status']; ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Upcoming Appointments -->
            <div class="card">
                <div class="card-header">
                    <h2>🔮 Next 7 Days</h2>
                    <span class="badge badge-scheduled"><?php echo count($upcoming_appointments); ?> appointments</span>
                </div>
                <div class="card-body">
                    <?php if (empty($upcoming_appointments)): ?>
                        <p style="text-align: center; color: #666; padding: 2rem;">
                            No upcoming appointments in the next 7 days.
                        </p>
                    <?php else: ?>
                        <?php 
                        $current_date = '';
                        foreach ($upcoming_appointments as $apt): 
                            $apt_date = $apt['appointment_date'];
                            if ($current_date != $apt_date):
                                if ($current_date != '') echo '</div>';
                                $current_date = $apt_date;
                                echo '<div style="margin-bottom: 1rem;">';
                                echo '<h4 style="color: #667eea; margin-bottom: 0.5rem;">' . formatDate($apt_date) . '</h4>';
                            endif;
                        ?>
                            <div class="time-slot" style="margin-left: 1rem; margin-bottom: 0.25rem;">
                                <div>
                                    <div style="font-weight: 600; color: #667eea;">
                                        <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?>
                                    </div>
                                    <div style="font-size: 0.9rem;">
                                        <?php echo htmlspecialchars($apt['patient_name']); ?> → Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php 
                        endforeach; 
                        if ($current_date != '') echo '</div>';
                        ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h2>📊 Quick Statistics</h2>
            </div>
            <div class="card-body">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo count($today_appointments); ?></div>
                        <div class="stat-label">Today's Appointments</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo count($upcoming_appointments); ?></div>
                        <div class="stat-label">Next 7 Days</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" style="color: <?php echo count($conflicts) > 0 ? '#dc3545' : '#28a745'; ?>">
                            <?php echo count($conflicts); ?>
                        </div>
                        <div class="stat-label">Conflicts</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo count(array_filter($today_appointments, function($apt) { return $apt['status'] == 'Completed'; })); ?></div>
                        <div class="stat-label">Completed Today</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>
