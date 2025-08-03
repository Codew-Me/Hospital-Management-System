<?php
require_once 'config/config.php';

// Start session for user (patients)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle user registration/login
$message = '';
$user = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo = getDBConnection();
        
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'register':
                    // Register new patient
                    $stmt = $pdo->prepare("
                        INSERT INTO patients (name, phone, email, age, gender, address, 
                                            blood_group, emergency_contact, medical_history) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        sanitizeInput($_POST['name']),
                        sanitizeInput($_POST['phone']),
                        sanitizeInput($_POST['email']),
                        (int)$_POST['age'],
                        sanitizeInput($_POST['gender']),
                        sanitizeInput($_POST['address']),
                        sanitizeInput($_POST['blood_group']),
                        sanitizeInput($_POST['emergency_contact']),
                        sanitizeInput($_POST['medical_history'])
                    ]);
                    
                    $user_id = $pdo->lastInsertId();
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_name'] = $_POST['name'];
                    $_SESSION['user_email'] = $_POST['email'];
                    header('Location: user_dashboard.php');
                    exit();
                    break;
                    
                case 'login':
                    // Login existing patient
                    $stmt = $pdo->prepare("SELECT * FROM patients WHERE email = ? AND phone = ?");
                    $stmt->execute([sanitizeInput($_POST['email']), sanitizeInput($_POST['phone'])]);
                    $patient = $stmt->fetch();
                    
                    if ($patient) {
                        $_SESSION['user_id'] = $patient['id'];
                        $_SESSION['user_name'] = $patient['name'];
                        $_SESSION['user_email'] = $patient['email'];
                        header('Location: user_dashboard.php');
                        exit();
                    } else {
                        $message = 'Invalid email or phone number. Please check your credentials.';
                    }
                    break;
            }
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Portal - Hospital Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .user-portal {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .portal-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            display: flex;
            min-height: 600px;
        }
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-section {
            padding: 3rem;
            flex: 1;
        }
        .form-tabs {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 1px solid #eee;
        }
        .tab-btn {
            background: none;
            border: none;
            padding: 1rem 2rem;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
        }
        .tab-btn.active {
            border-bottom-color: #667eea;
            color: #667eea;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        @media (max-width: 768px) {
            .portal-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="user-portal">
        <div class="portal-container">
            <div class="welcome-section">
                <h1>🏥 Welcome to Our Hospital</h1>
                <h2>Patient Portal</h2>
                <div style="margin: 2rem 0;">
                    <h3>✨ What you can do:</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li>📅 Schedule appointments with doctors</li>
                        <li>👨‍⚕️ View available doctors and specializations</li>
                        <li>📋 Manage your medical information</li>
                        <li>🔍 View your appointment history</li>
                        <li>💊 Access prescriptions and reports</li>
                    </ul>
                </div>
                <p><strong>Quality healthcare at your fingertips!</strong></p>
            </div>
            
            <div class="form-section">
                <?php if ($message): ?>
                    <div class="alert alert-danger"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <div class="form-tabs">
                    <button class="tab-btn active" onclick="switchTab('login')">Login</button>
                    <button class="tab-btn" onclick="switchTab('register')">Register</button>
                </div>
                
                <!-- Login Form -->
                <div id="login" class="tab-content active">
                    <h3>Patient Login</h3>
                    <p style="color: #666; margin-bottom: 2rem;">Enter your registered email and phone number</p>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="login">
                        
                        <div class="form-group">
                            <label for="login_email">Email Address</label>
                            <input type="email" id="login_email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="login_phone">Phone Number</label>
                            <input type="tel" id="login_phone" name="phone" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn btn-success" style="width: 100%;">Login to Dashboard</button>
                    </form>
                    
                    <div style="margin-top: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 4px;">
                        <small><strong>Test Login:</strong><br>
                        Email: alice.wilson@email.com<br>
                        Phone: 555-0101</small>
                    </div>
                </div>
                
                <!-- Registration Form -->
                <div id="register" class="tab-content">
                    <h3>New Patient Registration</h3>
                    <p style="color: #666; margin-bottom: 2rem;">Create your patient account</p>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="register">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="age">Age</label>
                                <input type="number" id="age" name="age" class="form-control" min="1" max="150" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="tel" id="phone" name="phone" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender" class="form-control" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="blood_group">Blood Group</label>
                                <select id="blood_group" name="blood_group" class="form-control">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" class="form-control" rows="3" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="emergency_contact">Emergency Contact</label>
                            <input type="tel" id="emergency_contact" name="emergency_contact" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="medical_history">Medical History (Optional)</label>
                            <textarea id="medical_history" name="medical_history" class="form-control" rows="3" 
                                      placeholder="Any allergies, chronic conditions, current medications..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success" style="width: 100%;">Create Account & Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
