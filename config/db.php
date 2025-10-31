<?php
$host = 'localhost';
$db   = 'schema';  // <-- YE DATABASE NAME HONA CHAHIYE
$user = 'root';
$pass = '';  // <-- XAMPP mein password blank hota hai

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Connected!"; // Remove after testing
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>