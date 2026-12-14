<?php

// Tutaj napisz kod zapisujący ciasteczko.

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Ulubiony przedmiot</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: aliceblue;
            padding: 30px;
        }

        input, button {
            padding: 10px;
        }

        button {
            background-color: steelblue;
            color: white;
            border: none;
        }

        p {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>Mój ulubiony przedmiot</h1>

    <form method="POST">
        <label>Podaj nazwę przedmiotu:</label>
        <input type="text" name="przedmiot" required>
        <button type="submit">Zapisz</button>
    </form>

    <?php

    // Tutaj napisz kod sprawdzający istnienie ciasteczka i wyświetlający komunikat.

    ?>

</body>
</html>