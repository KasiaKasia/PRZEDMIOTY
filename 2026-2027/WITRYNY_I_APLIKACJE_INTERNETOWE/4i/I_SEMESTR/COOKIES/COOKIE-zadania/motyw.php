<?php

// 1. Obsłuż zapis wybranego motywu w ciasteczku.

// 2. Obsłuż usuwanie ciasteczka.

// 3. Odczytaj wartość ciasteczka.
//    Jeżeli nie istnieje, ustaw motyw jasny.

// 4. Przypisz do zmiennej $motyw wartość
//    "jasny" lub "ciemny".

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Ustawienia strony</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        .jasny {
            background-color: #f5f5f5;
            color: #222222;
        }

        .ciemny {
            background-color: #222222;
            color: white;
        }

        button {
            padding: 10px;
            margin-top: 15px;
        }
    </style>

</head>

<!-- Uzupełnij atrybut class za pomocą PHP -->

<body class="">

    <h1>Ustawienia strony</h1>

    <p>Wybierz motyw kolorystyczny:</p>

    <form method="POST">

        <input type="radio" name="motyw"
               id="jasny" value="jasny" checked>
        <label for="jasny">Jasny</label>

        <input type="radio" name="motyw"
               id="ciemny" value="ciemny">
        <label for="ciemny">Ciemny</label>

        <br>

        <button type="submit" name="zapisz">
            Zapisz motyw
        </button>

        <button type="submit" name="usun">
            Usuń ustawienia
        </button>

    </form>

    <?php

    // Wyświetl komunikat informujący o aktualnie wybranym motywie.

    ?>

</body>
</html>