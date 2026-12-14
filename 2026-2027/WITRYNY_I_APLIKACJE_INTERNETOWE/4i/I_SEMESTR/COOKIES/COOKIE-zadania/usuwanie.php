<?php
if (!isset($_COOKIE["imie"])) {
    setcookie("imie", "Anna", time() + 3600, "/");
}

if (isset($_POST["usun"])) {
    setcookie("imie", "", time() - 3600, "/");

    header("Location: usuwanie.php");
    exit;
}
 
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Ciasteczko w PHP</title>
</head>
<body>

<form method="POST">
    <button type="submit" name="usun">
        Usuń ciasteczko
    </button>
</form>

<?php

if (isset($_COOKIE["imie"])) {
    echo "Witaj, " . htmlspecialchars($_COOKIE["imie"]);
} else {
    echo "Brak ciasteczka.";
}

?>
</body>
</html>