<?php
session_start();

$host = 'localhost';
$dbname = 'movie_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // AUTO-CREATE ADMIN IF NOT EXISTS
    $check = $pdo->query("SELECT COUNT(*) as count FROM users WHERE username = 'admin'");
    $result = $check->fetch();
    
    if($result['count'] == 0) {
        $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO users (username, email, password, role) 
                    VALUES ('admin', 'admin@gmail.com', '$admin_pass', 'admin')");
    }
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>