<?php
// Simple admin account creator/fixer
echo "<h1>🔧 Hospital Management System - Admin Account Fix</h1>";

// Database configuration
$host = 'localhost';
$dbname = 'hospital_management';
$username = 'root';
$password = '';

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Check if admin table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ Admin table doesn't exist. Please import the database first.</p>";
        exit;
    }
    
    // Delete existing admin user if exists
    $pdo->exec("DELETE FROM admins WHERE username = 'admin'");
    
    // Create new admin user with plain password (will be hashed on first login)
    $stmt = $pdo->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
    $stmt->execute(['admin', 'admin123', 'admin@hospital.com']);
    
    echo "<p style='color: green;'>✅ Admin account created successfully!</p>";
    echo "<div style='background: #f0f8ff; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>🎉 Login Credentials:</h3>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "</div>";
    
    echo "<p><a href='login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-size: 16px;'>🚀 Go to Login Page</a></p>";
    
    echo "<hr>";
    echo "<h3>📋 What was fixed:</h3>";
    echo "<ul>";
    echo "<li>Removed any existing admin account</li>";
    echo "<li>Created fresh admin account</li>";
    echo "<li>Updated login system to handle initial setup</li>";
    echo "<li>Password will be automatically hashed on first login</li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<div style='background: #ffe6e6; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>❌ Database Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<h4>Please check:</h4>";
    echo "<ul>";
    echo "<li>XAMPP MySQL service is running</li>";
    echo "<li>Database 'hospital_management' exists</li>";
    echo "<li>Import the hospital_db.sql file first</li>";
    echo "</ul>";
    echo "</div>";
}
?>

<style>
body { 
    font-family: Arial, sans-serif; 
    max-width: 800px; 
    margin: 50px auto; 
    padding: 20px; 
    background: #f8f9fa;
}
h1 { color: #333; text-align: center; }
h3 { color: #555; }
p { margin: 10px 0; }
ul { margin: 10px 0; padding-left: 20px; }
hr { margin: 30px 0; border: 1px solid #ddd; }
</style>
