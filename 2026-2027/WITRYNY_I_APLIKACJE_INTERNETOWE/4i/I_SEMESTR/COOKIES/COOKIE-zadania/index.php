<?php 

if (isset($_COOKIE["licznik"])) {
    $licznik = (int) $_COOKIE["licznik"] + 1;
} else {
    $licznik = 1;
}

setcookie("licznik", (string) $licznik, time() + 86400 * 30, "/");
 
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>COOKIE w PHP</title>
</head>
<body>

    <h1>COOKIE</h1>

 
	<?php 
	 
		echo "Liczba odwiedzin strony: " . $licznik;
	?>
</body>
</html>