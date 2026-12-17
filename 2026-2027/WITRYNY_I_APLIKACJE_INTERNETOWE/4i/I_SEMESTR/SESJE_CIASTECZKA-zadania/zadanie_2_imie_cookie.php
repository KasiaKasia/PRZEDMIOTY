<?php
/*
    ZADANIE 2 – Zapamiętywanie imienia w ciasteczku (10 pkt)

    1. Po kliknięciu "Zapamiętaj" sprawdź, czy przesłano
       parametr imie. (2 pkt)
    2. Utwórz ciasteczko o nazwie imie, zawierające podaną
       wartość. Ustaw czas ważności na 24 godziny. (3 pkt)
    3. Jeśli ciasteczko istnieje, ustaw $komunikat na
       "Witaj ponownie, Anna!" (z imieniem z ciasteczka). (3 pkt)
    4. Po kliknięciu „Usuń ciasteczko” usuń je, ustawiając
       czas wygaśnięcia w przeszłości. (2 pkt)

    Wykorzystaj setcookie(), time(), isset() i $_COOKIE.
    Pozostaw gotowe przekierowania: dzięki nim przeglądarka
    wykona kolejne żądanie i PHP odczyta aktualne ciasteczko.
*/

if (isset($_POST['zapisz'])) {
    // TODO 1–2: sprawdź pole i utwórz ciasteczko.
    header('Location: zadanie_2_imie_cookie.php');
    exit;
}

if (isset($_POST['usun'])) {
    // TODO 4: usuń ciasteczko.
    header('Location: zadanie_2_imie_cookie.php');
    exit;
}

$komunikat = 'Witaj, nieznajomy!';
// TODO 3: sprawdź ciasteczko i zmień komunikat.
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zapamiętywanie imienia</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f0f8ff; color: #273444; }
        header, footer { background: #205782; color: white; text-align: center; padding: 18px; }
        main { max-width: 720px; margin: 28px auto; padding: 24px; background: white; border-radius: 8px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { display: block; width: 100%; padding: 9px; margin: 6px 0 12px; border: 1px solid #9aabb8; border-radius: 4px; }
        button, .przycisk { display: inline-block; padding: 10px 16px; margin: 5px 0; border: 0; border-radius: 4px; background: #3278a8; color: white; cursor: pointer; text-decoration: none; }
        .wynik { margin: 18px 0; padding: 14px; border-left: 4px solid #3278a8; background: #eaf3fa; }
        .blad { color: #a12020; }
        body.dark { background: #222222; color: white; }
        body.dark main { background: #333333; }
        body.dark .wynik { background: #444444; }
    </style>
</head>
<body>
    <header><h1>Zapamiętywanie imienia</h1></header>
    <main>
        <h2>Podaj imię</h2>
        <form method="POST">
            <label for="imie">Imię:</label>
            <input type="text" id="imie" name="imie" required>
            <button type="submit" name="zapisz">Zapamiętaj</button>
        </form>
        <div class="wynik">
            <p><?= htmlspecialchars($komunikat, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <form method="POST">
            <button type="submit" name="usun">Usuń ciasteczko</button>
        </form>
    </main>
    <footer>Ćwiczenia – sesje i ciasteczka w PHP</footer>
</body>
</html>
