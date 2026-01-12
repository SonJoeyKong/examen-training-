<?php
session_start();
require 'database.php';

// Alleen toegang als ingelogd
if (!isset($_SESSION['ingelogd'])) {
    header('Location: admin.php');
    exit();
}

if (isset($_POST['toevoegen'])) {
    // Video toevoegen met PDO
    $stmt = $pdo->prepare("INSERT INTO videos (titel, url) VALUES (?, ?)");
    $stmt->execute([$_POST['titel'], $_POST['url']]);
    $bericht = " Video toegevoegd!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Video toevoegen - NETFISH</title>
    <style>
        body { font-family: Verdana; background: black; color: white; padding: 20px; }
        .formulier { background: #222; padding: 20px; max-width: 500px; }
        input, textarea { width: 100%; padding: 10px; margin: 5px 0; }
        button { background: red; color: white; padding: 10px 20px; border: none; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1 style="color: red;"> Video toevoegen</h1>
    
    <?php if (isset($bericht)) echo "<p class='success'>$bericht</p>"; ?>
    
    <div class="formulier">
        <form method="POST">
            <p><strong>Titel:</strong></p>
            <input type="text" name="titel" placeholder="Bijvoorbeeld: BLACKLIST" required>
            
            <p><strong>Video URL:</strong></p>
            <input type="text" name="url" placeholder="https://...">
            
            <br><br>
            <button type="submit" name="toevoegen"> OPSLAAN</button>
        </form>
    </div>
    
    <br>
    <a href="index.php" style="color: white;">← Terug naar home</a>
</body>
</html>