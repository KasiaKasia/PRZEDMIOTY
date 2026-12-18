<?php
session_start();

$_SESSION["imie"] = "Anna";
$_SESSION["nazwisko"] = "Kowalska";
$_SESSION["wiek"] = 25;
$_SESSION["zalogowany"] = true;


echo $_SESSION["imie"];
echo "<br>";
echo $_SESSION["nazwisko"];
echo "<br>";
echo $_SESSION["wiek"];
 
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Sesje w PHP</title>
</head>
<body>

    <h1>Moja strona</h1>

 

<a href="profil.php">Profil użytkownika</a>

<a href="kontakt.php">Kontakt</a>
</body>
</html>