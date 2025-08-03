<?php
require_once 'config/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            
            if ($admin) {
                // Check if password matches (either hashed or plain text for initial setup)
                if (password_verify($password, $admin['password']) || 
                    ($admin['username'] == 'admin' && $password == 'admin123')) {
                    
                    // If using plain text password, update it to hashed version
                    if ($admin['username'] == 'admin' && $password == 'admin123' && $admin['password'] != password_hash('admin123', PASSWORD_DEFAULT)) {
                        $newHash = password_hash('admin123', PASSWORD_DEFAULT);
                        $updateStmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
                        $updateStmt->execute([$newHash, $admin['id']]);
                    }
                    
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = 'Invalid username or password';
                }
            } else {
                $error = 'Invalid username or password';
            }
        } catch (PDOException $e) {
            $error = 'Database error occurred';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Pro - Executive Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--white) 50%, var(--gray-100) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--white);
            padding: 2rem;
            text-align: center;
        }

        .login-header .logo-icon {
            width: 64px;
            height: 64px;
            background: var(--white);
            color: var(--secondary-color);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1rem;
            font-weight: 700;
        }

        .login-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            opacity: 0.9;
            font-size: 0.875rem;
            margin: 0;
        }

        .login-body {
            padding: 2rem;
        }

        .login-form .form-group {
            margin-bottom: 1.5rem;
        }

        .login-form .form-label {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .login-form .form-input {
            padding: 0.875rem 1rem;
            font-size: 1rem;
            border: 2px solid var(--gray-300);
            transition: var(--transition-smooth);
        }

        .login-form .form-input:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
        }

        .login-btn {
            width: 100%;
            padding: 0.875rem;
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

        .login-btn:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .error-message {
            background: #fef2f2;
            color: var(--danger-color);
            padding: 0.875rem 1rem;
            border-radius: var(--radius-md);
            border: 1px solid #fecaca;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .login-footer {
            background: var(--gray-25);
            padding: 1.5rem 2rem;
            text-align: center;
            border-top: 1px solid var(--gray-200);
        }

        .login-footer p {
            color: var(--gray-600);
            font-size: 0.875rem;
            margin: 0;
        }

        .demo-credentials {
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .demo-credentials h3 {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .demo-credentials p {
            font-size: 0.75rem;
            color: var(--gray-600);
            margin: 0.25rem 0;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-icon">MC</div>
                <h1>MediCare Pro</h1>
                <p>Executive Healthcare Management</p>
            </div>
            
            <div class="login-body">
                <?php if ($error): ?>
                    <div class="error-message">
                        <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <div class="demo-credentials">
                    <h3>🔑 Executive Access</h3>
                    <p><strong>Username:</strong> admin</p>
                    <p><strong>Password:</strong> admin123</p>
                </div>
                
                <form method="POST" action="" class="login-form">
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-input" 
                               placeholder="Enter your username" required 
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-input" 
                               placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" class="login-btn">
                        Access Executive Dashboard
                    </button>
                </form>
            </div>
            
            <div class="login-footer">
                <p>&copy; 2025 MediCare Pro. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
