<?php
// Simpele database verbinding met PDO
$host = 'localhost';
$db   = 'netfish';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Verbinding maken met PDO
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=$charset",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    // echo "✅ Verbonden met database!";
} catch (PDOException $e) {
    echo "❌ Database fout: " . $e->getMessage();
}
?>