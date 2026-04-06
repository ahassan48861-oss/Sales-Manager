<?php
// ==================== CONFIG EXAMPLE - DO NOT USE THIS DIRECTLY ====================
$host = 'localhost';
$db   = 'your_database_name';     
$user = 'your_db_username';       
$pass = 'your_db_password';       

$from_email = 'no-reply@yourdomain.com';
$from_name  = 'Sales Manager';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed");
}

session_start();
?>