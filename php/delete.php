<?php
session_start();
require 'database.php';

// Alleen toegang als ingelogd
if (!isset($_SESSION['ingelogd'])) {
    header('Location: admin.php');
    exit();
}

if (isset($_GET['id'])) {
    // Video verwijderen met PDO
    $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header('Location: index.php');
    exit();
}
?>