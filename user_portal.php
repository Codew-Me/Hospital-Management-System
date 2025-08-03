<?php
require_once 'config/config.php';

// Start session for user (patients)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle user registration/login
$message = '';
$error = '';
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
                        $error = 'Invalid email or phone number';
                    }
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = 'Database error occurred. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Portal - MediCare Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--white) 50%, var(--gray-100) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(15,118,110,0.03)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            z-index: 1;
        }

        .portal-container {
            width: 100%;
            max-width: 900px;
            position: relative;
            z-index: 2;
        }

        .portal-header {
            text-align: center;
            margin-bottom: 2rem;
            animation: fadeInDown 0.8s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        .portal-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-light) 100%);
            border-radius: var(--radius-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            color: var(--white);
            font-weight: 700;
            box-shadow: var(--shadow-lg);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .portal-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .portal-subtitle {
            font-size: 1.125rem;
            color: var(--gray-600);
            margin-bottom: 2rem;
        }

        .portal-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .tab-navigation {
            display: flex;
            background: var(--gray-25);
            border-bottom: 1px solid var(--gray-200);
        }

        .tab-btn {
            flex: 1;
            padding: 1.5rem 2rem;
            background: none;
            border: none;
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-600);
            cursor: pointer;
            transition: var(--transition-smooth);
            position: relative;
        }

        .tab-btn.active {
            color: var(--secondary-color);
            background: var(--white);
        }

        .tab-btn::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--secondary-color);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .tab-btn.active::after {
            transform: scaleX(1);
        }

        .tab-btn:hover {
            color: var(--secondary-color);
            background: var(--gray-50);
        }

        .tab-content {
            display: none;
            padding: 2.5rem;
            animation: fadeInUp 0.5s ease-out;
        }

        .tab-content.active {
            display: block;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .welcome-section h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .welcome-section p {
            color: var(--gray-600);
            font-size: 1rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-grid-full {
            grid-column: 1 / -1;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--gray-300);
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-family: inherit;
            color: var(--gray-900);
            background: var(--white);
            transition: var(--transition-smooth);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
            transform: translateY(-1px);
        }

        .form-input::placeholder {
            color: var(--gray-400);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .portal-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-light) 100%);
            color: var(--white);
            border: none;
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-smooth);
            box-shadow: var(--shadow-sm);
        }

        .portal-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .portal-btn:active {
            transform: translateY(0);
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: var(--radius-md);
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .alert-success {
            background: #dcfce7;
            color: var(--success-color);
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fef2f2;
            color: var(--danger-color);
            border: 1px solid #fecaca;
        }

        .feature-highlights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-200);
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: var(--gray-25);
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
        }

        .feature-icon {
            width: 32px;
            height: 32px;
            background: var(--secondary-color);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .feature-text {
            font-size: 0.875rem;
            color: var(--gray-700);
            font-weight: 500;
        }

        .back-to-home {
            text-align: center;
            margin-top: 2rem;
        }

        .back-to-home a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
        }

        .back-to-home a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .portal-container {
                padding: 1rem;
            }
            
            .portal-title {
                font-size: 2rem;
            }
            
            .tab-content {
                padding: 1.5rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .feature-highlights {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="portal-container">
        <div class="portal-header">
            <div class="portal-logo">👩‍⚕️</div>
            <h1 class="portal-title">Patient Portal</h1>
            <p class="portal-subtitle">Access your healthcare services with MediCare Pro</p>
        </div>

        <div class="portal-card">
            <div class="tab-navigation">
                <button class="tab-btn active" onclick="switchTab('login')">Sign In</button>
                <button class="tab-btn" onclick="switchTab('register')">Register</button>
            </div>

            <!-- Login Tab -->
            <div id="login" class="tab-content active">
                <div class="welcome-section">
                    <h3>Welcome Back</h3>
                    <p>Sign in to access your health records and schedule appointments</p>
                </div>

                <?php if ($error && !isset($_POST['action']) || (isset($_POST['action']) && $_POST['action'] == 'login')): ?>
                    <div class="alert alert-danger">
                        <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="form-group">
                        <label for="login_email" class="form-label">Email Address</label>
                        <input type="email" id="login_email" name="email" class="form-input" 
                               placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="login_phone" class="form-label">Phone Number</label>
                        <input type="tel" id="login_phone" name="phone" class="form-input" 
                               placeholder="Enter your phone number" required>
                    </div>
                    
                    <button type="submit" class="portal-btn">Access My Health Portal</button>
                </form>

                <div class="feature-highlights">
                    <div class="feature-item">
                        <div class="feature-icon">📅</div>
                        <div class="feature-text">Schedule Appointments</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">📋</div>
                        <div class="feature-text">View Medical Records</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">👨‍⚕️</div>
                        <div class="feature-text">Find Specialists</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">🔔</div>
                        <div class="feature-text">Appointment Reminders</div>
                    </div>
                </div>
            </div>

            <!-- Registration Tab -->
            <div id="register" class="tab-content">
                <div class="welcome-section">
                    <h3>Join MediCare Pro</h3>
                    <p>Create your account to start managing your healthcare journey</p>
                </div>

                <?php if ($error && isset($_POST['action']) && $_POST['action'] == 'register'): ?>
                    <div class="alert alert-danger">
                        <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" id="name" name="name" class="form-input" 
                                   placeholder="Enter your full name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-input" 
                                   placeholder="Enter your phone number" required>
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-input" 
                                   placeholder="Enter your email address" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" id="age" name="age" class="form-input" min="1" max="120" 
                                   placeholder="Enter your age" required>
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="gender" class="form-label">Gender</label>
                            <select id="gender" name="gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="blood_group" class="form-label">Blood Group</label>
                            <select id="blood_group" name="blood_group" class="form-select" required>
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
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" name="address" class="form-textarea" 
                                  placeholder="Enter your complete address" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="emergency_contact" class="form-label">Emergency Contact</label>
                        <input type="tel" id="emergency_contact" name="emergency_contact" class="form-input" 
                               placeholder="Emergency contact number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="medical_history" class="form-label">Medical History (Optional)</label>
                        <textarea id="medical_history" name="medical_history" class="form-textarea" 
                                  placeholder="Any allergies, chronic conditions, current medications..."></textarea>
                    </div>
                    
                    <button type="submit" class="portal-btn">Create Account & Access Portal</button>
                </form>
            </div>
        </div>

        <div class="back-to-home">
            <a href="index.php">← Back to MediCare Pro Home</a>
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

        // Add smooth animations on page load
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.form-group, .feature-item');
            elements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1}s`;
                el.style.animation = 'fadeInUp 0.6s ease-out both';
            });
        });
    </script>
</body>
</html>
