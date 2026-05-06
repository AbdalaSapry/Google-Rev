<?php
// --- Hostinger Configuration ---
// If you are on Hostinger, replace these values with your database details
$host = 'localhost';
$db = 'google_reviews_db'; // Change this to your Hostinger DB name
$user = 'root';              // Change this to your Hostinger DB username
$pass = '';                  // Change this to your Hostinger DB password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
     PDO::ATTR_EMULATE_PREPARES => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // In production, you might want to log this instead of showing it
     die("Connection failed: " . $e->getMessage());
}
?>