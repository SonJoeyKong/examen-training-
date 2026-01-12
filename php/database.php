<?php
echo " Database maken...<br>";

// Eerst verbinding zonder database
try {
    $temp_pdo = new PDO("mysql:host=localhost", "root", "");
    $temp_pdo->exec("CREATE DATABASE IF NOT EXISTS netfish");
    echo " Database gemaakt<br>";
    
    // Nu met database verbinden
    $temp_pdo = null;
    require 'database.php';
    
    // Videos tabel maken
    $pdo->exec("CREATE TABLE IF NOT EXISTS videos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titel VARCHAR(100),
        url VARCHAR(200)
    )");
    echo " Videos tabel gemaakt<br>";
    
    // Test video's toevoegen
    $stmt = $pdo->prepare("INSERT IGNORE INTO videos (titel) VALUES (?)");
    $titles = ['BLACKLIST', 'COLONY', 'FEAR', 'WALTERS WAY'];
    
    foreach ($titles as $titel) {
        $stmt->execute([$titel]);
    }
    echo " Test video's toegevoegd<br>";
    
    echo "<h2> KLAAR!</h2>";
    echo "<a href='index.php'>Ga naar NETFISH</a>";
    
} catch (PDOException $e) {
    echo " Fout: " . $e->getMessage();
}
?>