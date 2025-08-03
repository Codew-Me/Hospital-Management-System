<?php
// Password hash generator and admin setup
require_once 'config/config.php';

// Generate password hash for 'admin123'
$password = 'admin123';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<p><strong>Hash:</strong> " . $hashedPassword . "</p>";

try {
    $pdo = getDBConnection();
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = 'admin'");
    $stmt->execute();
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        // Update existing admin user
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
        $stmt->execute([$hashedPassword]);
        echo "<p style='color: green;'><strong>✅ Admin password updated successfully!</strong></p>";
    } else {
        // Insert new admin user
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, email) VALUES ('admin', ?, 'admin@hospital.com')");
        $stmt->execute([$hashedPassword]);
        echo "<p style='color: green;'><strong>✅ Admin user created successfully!</strong></p>";
    }
    
    echo "<p><strong>You can now login with:</strong></p>";
    echo "<ul>";
    echo "<li>Username: <strong>admin</strong></li>";
    echo "<li>Password: <strong>admin123</strong></li>";
    echo "</ul>";
    
    echo "<p><a href='login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>Go to Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>❌ Database Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p>Please make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP MySQL is running</li>";
    echo "<li>Database 'hospital_management' exists</li>";
    echo "<li>Database has been imported from hospital_db.sql</li>";
    echo "</ul>";
}
?>

<style>
body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
h2 { color: #333; }
p { margin: 10px 0; }
ul { margin: 10px 0; }
</style>
