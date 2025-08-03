<?php
require_once 'config/config.php';

header('Content-Type: application/json');

if (!isset($_GET['doctor_id']) || !isset($_GET['date'])) {
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$doctor_id = (int)$_GET['doctor_id'];
$date = $_GET['date'];

try {
    $pdo = getDBConnection();
    
    // Get doctor's availability
    $stmt = $pdo->prepare("SELECT available_time FROM doctors WHERE id = ?");
    $stmt->execute([$doctor_id]);
    $doctor = $stmt->fetch();
    
    if (!$doctor) {
        echo json_encode(['error' => 'Doctor not found']);
        exit;
    }
    
    // Parse doctor's available time (e.g., "09:00-17:00")
    $available_time = $doctor['available_time'];
    $time_parts = explode('-', $available_time);
    $start_time = $time_parts[0];
    $end_time = $time_parts[1];
    
    // Get existing appointments for this doctor on this date
    $stmt = $pdo->prepare("
        SELECT appointment_time 
        FROM appointments 
        WHERE doctor_id = ? AND appointment_date = ? AND status != 'Cancelled'
    ");
    $stmt->execute([$doctor_id, $date]);
    $booked_times = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Generate available time slots (30-minute intervals)
    $available_slots = [];
    $current_time = strtotime($start_time);
    $end_time_stamp = strtotime($end_time);
    
    while ($current_time < $end_time_stamp) {
        $time_slot = date('H:i', $current_time);
        
        // Skip lunch break (12:00-14:00)
        if ($time_slot >= '12:00' && $time_slot < '14:00') {
            $current_time += 30 * 60; // 30 minutes
            continue;
        }
        
        // Check if this time slot is already booked
        if (!in_array($time_slot, $booked_times)) {
            $available_slots[] = [
                'value' => $time_slot,
                'label' => date('h:i A', $current_time)
            ];
        }
        
        $current_time += 30 * 60; // 30 minutes
    }
    
    echo json_encode(['slots' => $available_slots]);
    
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
