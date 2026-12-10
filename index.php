<?php
session_start();
$inmatat_lösenord = $_GET["password"];
$rätt_lösenord = "ABC123_";

if(isset($_SESSION["logged_in"])) {
    echo "Du är inloggad.";
} else {
    if(isset($_GET["password"])) {
        if($inmatat_lösenord == $rätt_lösenord) {
            $_SESSION["logged_in"] = true;
        } else {
            echo "Fel lösenord.";
        }
    } else {
        echo "Vänligen skriv ditt lösenord.";
    }
}





?>

<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Clicker Game</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Clicker Game</h1>

    <h2>Poäng: <span id="score">0</span></h2>

    <p>Poäng per klick: <span id="power">1</span></p>

    <button id="clickButton">KLICKA HÄR!</button>

    <br><br>

    <button id="upgradeButton">
        Uppgradera
    </button>

    <p>
        Kostnad: <span id="cost">10</span> poäng
    </p>

    <br>

    <button id="resetButton">
        Återställ
    </button>

    <script src="script.js"></script> 

</body>
<p>
  <form method="POST">
  <input type="text" name= "username" placeholder="username">
  <input type="password" name="password" placeholder="password">
   <button type="submit">logga in</button>

</form>
</body>
<html>


