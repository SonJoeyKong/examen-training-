<?php
session_start();

if (isset($_POST['login'])) {
    $gebruiker = $_POST['gebruiker'];
    $wachtwoord = $_POST['wachtwoord'];
    
    // Controleer login
    if ($gebruiker === 'mboRijnland' && $wachtwoord === '2c4s#') {
        $_SESSION['ingelogd'] = true;
        header('Location: add.php');
        exit();
    } else {
        $fout = " Verkeerde gegevens!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inloggen - NETFISH</title>
    <style>
        body { 
            font-family: Verdana; 
            background: black; 
            color: white; 
            text-align: center; 
            margin-top: 100px; 
        }
        .login-box {
            background: #222;
            padding: 30px;
            width: 300px;
            margin: 0 auto;
            border: 3px solid red;
        }
        input {
            padding: 10px;
            margin: 10px;
            width: 80%;
        }
        button {
            background: red;
            color: white;
            padding: 10px 20px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="color: red;"> Inloggen</h2>
        
        <?php if (isset($fout)) echo "<p style='color:red;'>$fout</p>"; ?>
        
        <form method="POST">
            <input type="text" name="gebruiker" placeholder="Gebruikersnaam" required><br>
            <input type="password" name="wachtwoord" placeholder="Wachtwoord" required><br>
            <button type="submit" name="login">INLOGGEN</button>
        </form>
        
        <p><small>Gebruiker: <strong>mboRijnland</strong><br>
        Wachtwoord: <strong>2c4s#</strong></small></p>
    </div>
</body>
</html>