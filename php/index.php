<?php
require 'database.php';

// Video's ophalen uit database met PDO
$stmt = $pdo->query("SELECT * FROM videos");
$videos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>NETFISH</title>
    <style>
        body { 
            font-family: Verdana; 
            background: black; 
            color: white; 
            margin: 0; 
        }
        .header { 
            background: #111; 
            padding: 20px; 
            border-bottom: 5px solid red; 
        }
        .logo { 
            color: red; 
            font-size: 40px; 
            font-weight: bold; 
        }
        .menu a { 
            color: white; 
            text-decoration: none; 
            margin-right: 20px; 
            padding: 10px; 
            display: inline-block; 
        }
        .video {
            background: #222;
            margin: 10px;
            padding: 15px;
            border-left: 5px solid red;
        }
        .container {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">NETFISH</div>
        <div class="menu">
            <a href="index.php"> Home</a>
            <a href="admin.php"> Beheer</a>
        </div>
    </div>
    
    <div class="container">
        <h2 style="color: red;">Fear the Walking Dead</h2>
        <p>2015</p>
        <p>In Los Angeles, een stad waar mensen komen om te ontsnappen...</p>
        
        <h3 style="color: red;">Onze series:</h3>
        
        <?php foreach ($videos as $video): ?>
            <div class="video">
                 <?php echo htmlspecialchars($video['titel']); ?>
            </div>
        <?php endforeach; ?>
        
        <br>
        <a href="add.php" style="color: red;">Nieuwe video toevoegen</a>
    </div>
</body>
</html>