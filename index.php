<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Pro - Executive Healthcare Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--white) 50%, var(--gray-100) 100%);
            min-height: 100vh;
            font-family: var(--font-primary);
        }

        .landing-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .landing-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(15,118,110,0.03)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            z-index: 1;
        }

        .landing-content {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--gray-200);
            padding: 3rem;
            text-align: center;
            max-width: 600px;
            width: 100%;
            position: relative;
            z-index: 2;
            animation: fadeInUp 0.8s ease-out;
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

        .company-logo {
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

        .company-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--gray-900) 0%, var(--gray-700) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .company-subtitle {
            font-size: 1.125rem;
            color: var(--gray-600);
            margin-bottom: 2rem;
            font-weight: 400;
        }

        .features-list {
            text-align: left;
            margin-bottom: 2.5rem;
            padding: 1.5rem;
            background: var(--gray-25);
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-200);
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
            color: var(--gray-700);
        }

        .feature-item:last-child {
            margin-bottom: 0;
        }

        .feature-icon {
            width: 20px;
            height: 20px;
            background: var(--secondary-color);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .portal-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .portal-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            padding: 2rem 1.5rem;
            background: var(--white);
            border: 2px solid var(--gray-300);
            border-radius: var(--radius-lg);
            text-decoration: none;
            color: var(--gray-700);
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .portal-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(15, 118, 110, 0.1), transparent);
            transition: left 0.5s;
        }

        .portal-btn:hover::before {
            left: 100%;
        }

        .portal-btn:hover {
            border-color: var(--secondary-color);
            color: var(--gray-900);
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .portal-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-light) 100%);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .portal-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin: 0;
        }

        .portal-description {
            font-size: 0.875rem;
            color: var(--gray-500);
            margin: 0;
            text-align: center;
        }

        .footer-note {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--gray-200);
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        @media (max-width: 768px) {
            .landing-content {
                padding: 2rem;
            }
            
            .company-title {
                font-size: 2rem;
            }
            
            .portal-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <div class="landing-content">
            <div class="company-logo">MC</div>
            <h1 class="company-title">MediCare Pro</h1>
            <p class="company-subtitle">Executive Healthcare Management System</p>
            
            <div class="features-list">
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <span>Advanced Patient Management</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <span>Real-time Appointment Scheduling</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <span>Doctor & Staff Administration</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <span>Executive Dashboard & Analytics</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <span>Enterprise-Grade Security</span>
                </div>
            </div>

            <div class="portal-buttons">
                <a href="login.php" class="portal-btn">
                    <div class="portal-icon">👨‍💼</div>
                    <h3 class="portal-title">Admin Portal</h3>
                    <p class="portal-description">Executive management access for administrators</p>
                </a>
                
                <a href="user_portal.php" class="portal-btn">
                    <div class="portal-icon">👩‍⚕️</div>
                    <h3 class="portal-title">Patient Portal</h3>
                    <p class="portal-description">Schedule appointments and manage health records</p>
                </a>
            </div>
            
            <div class="footer-note">
                &copy; 2025 MediCare Pro. Professional Healthcare Management Solutions.
            </div>
        </div>
    </div>
</body>
</html>
        .portal-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .features {
            margin: 2rem 0;
            text-align: left;
        }
        .feature-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 1rem;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        @media (max-width: 768px) {
            .portal-buttons {
                grid-template-columns: 1fr;
            }
            .feature-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="home-container">
        <div class="home-content">
            <div class="logo">🏥</div>
            <h1>Hospital Management System</h1>
            <p style="color: #666; font-size: 1.1rem;">Modern healthcare management solution</p>
            
            <div class="features">
                <h3>System Features:</h3>
                <div class="feature-list">
                    <div class="feature-item">
                        <span>✅</span>
                        <span>Online Appointment Booking</span>
                    </div>
                    <div class="feature-item">
                        <span>✅</span>
                        <span>Doctor Management</span>
                    </div>
                    <div class="feature-item">
                        <span>✅</span>
                        <span>Patient Records</span>
                    </div>
                    <div class="feature-item">
                        <span>✅</span>
                        <span>Staff Management</span>
                    </div>
                    <div class="feature-item">
                        <span>✅</span>
                        <span>Medical History Tracking</span>
                    </div>
                    <div class="feature-item">
                        <span>✅</span>
                        <span>Appointment History</span>
                    </div>
                </div>
            </div>
            
            <div class="portal-buttons">
                <a href="user_portal.php" class="portal-btn">
                    <div class="portal-icon">👥</div>
                    <h3>Patient Portal</h3>
                    <p>Book appointments, view doctors, manage your health records</p>
                </a>
                
                <a href="login.php" class="portal-btn">
                    <div class="portal-icon">👨‍💼</div>
                    <h3>Admin Portal</h3>
                    <p>Manage doctors, patients, appointments, and hospital staff</p>
                </a>
            </div>
            
            <div style="margin-top: 2rem; padding: 1rem; background: #f0f8ff; border-radius: 4px; font-size: 0.9rem;">
                <strong>Quick Test Access:</strong><br>
                <strong>Patient:</strong> alice.wilson@email.com / 555-0101<br>
                <strong>Admin:</strong> admin / admin123
            </div>
        </div>
    </div>
</body>
</html>
