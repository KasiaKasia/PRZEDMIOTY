<?php
session_start();

echo "Imię: " . $_SESSION["imie"];
echo "<br>";
echo "Wiek: " . $_SESSION["wiek"];
?>



<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Sesje w PHP</title>
</head>
<body>

    <h1>Moja strona PROFIL</h1> 

<a href="kontakt.php">Kontakt</a>
</body>
</html>