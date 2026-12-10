
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Sesje w PHP</title>
</head>
<body>
<h1>LICZIK</h1>
<?php
session_start();

if (!isset($_SESSION["licznik"])) {
    $_SESSION["licznik"] = 1;
} else {
    $_SESSION["licznik"]++;
}

echo "Liczba odwiedzin: " . $_SESSION["licznik"];
?>

</body>
</html>