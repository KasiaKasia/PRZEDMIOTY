<?php
session_start();


/*
Nie musimy ponownie przypisywać wartości do tablicy $_SESSION na każdej podstronie. 
Wystarczy wywołać:
session_start();


Funkcja rozpozna istniejącą sesję i odczyta jej dane.
*/

echo "Witaj, " . $_SESSION["imie"];
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Sesje w PHP</title>
</head>
<body>
<h1>Kontakt</h1>

<a href="index.php">Strona główna</a>
</body>
</html>