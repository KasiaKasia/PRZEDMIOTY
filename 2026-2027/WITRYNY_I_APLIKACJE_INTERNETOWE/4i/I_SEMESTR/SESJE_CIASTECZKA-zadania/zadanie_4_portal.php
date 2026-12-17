<?php
/*
    ZADANIE 4 – Sesja i ciasteczko w jednej aplikacji (20 pkt)

    1. Po zapisaniu formularza sprawdź, czy przesłano imię
       i nazwisko. Zapisz oba pola w sesji. (4 pkt)
    2. Sprawdź, czy przesłany motyw ma wartość light lub dark.
       Zapisz go w ciasteczku motyw na 30 dni. (4 pkt)
    3. Jeżeli w sesji są oba pola, ustaw $komunikat na
       „Witaj, Anna Kowalska!” (z danymi użytkownika). (3 pkt)
    4. Odczytaj i zweryfikuj motyw z ciasteczka. Ustaw $motyw
       na light lub dark. Brak poprawnej wartości oznacza light. (3 pkt)
    5. Obsłuż przycisk „Wyloguj”: wyczyść dane sesji
       i zakończ sesję, nie usuwając ciasteczka motyw. (3 pkt)
    6. Obsłuż przycisk „Przywróć motyw domyślny”: usuń
       wyłącznie ciasteczko motyw. (3 pkt)

    Motyw ciemny jest już zdefiniowany w CSS (klasa dark).
    Po wylogowaniu motyw ma pozostać bez zmian. Po zmianie
    motywu na domyślny dane użytkownika mają pozostać w sesji.
*/

session_start();
$motyw = 'light';
$komunikat = 'Witaj, gościu!';

if (isset($_POST['zapisz'])) {
    // TODO 1: zapisz dane w sesji.
    // TODO 2: sprawdź i zapisz motyw w ciasteczku.
    header('Location: zadanie_4_portal.php');
    exit;
}

if (isset($_POST['wyloguj'])) {
    // TODO 5: wyczyść i zakończ sesję.
    header('Location: zadanie_4_portal.php');
    exit;
}

if (isset($_POST['domyslny'])) {
    // TODO 6: usuń ciasteczko motyw.
    header('Location: zadanie_4_portal.php');
    exit;
}

// TODO 3: przygotuj powitanie na podstawie sesji.
// TODO 4: odczytaj i zweryfikuj motyw z ciasteczka.
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal użytkownika</title>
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
<body class="<?= htmlspecialchars($motyw, ENT_QUOTES, 'UTF-8') ?>">
    <header><h1>Portal użytkownika</h1></header>
    <main>
        <h2>Ustawienia użytkownika</h2>
        <form method="POST">
            <label for="imie">Imię:</label>
            <input type="text" id="imie" name="imie" required>
            <label for="nazwisko">Nazwisko:</label>
            <input type="text" id="nazwisko" name="nazwisko" required>
            <label for="motyw">Motyw:</label>
            <select id="motyw" name="motyw">
                <option value="light">Jasny</option>
                <option value="dark">Ciemny</option>
            </select>
            <button type="submit" name="zapisz">Zapisz ustawienia</button>
        </form>
        <div class="wynik">
            <p><?= htmlspecialchars($komunikat, ENT_QUOTES, 'UTF-8') ?></p>
            <p>Aktualny motyw: <?= htmlspecialchars($motyw, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <form method="POST">
            <button type="submit" name="wyloguj">Wyloguj</button>
            <button type="submit" name="domyslny">Przywróć motyw domyślny</button>
        </form>
    </main>
    <footer>Ćwiczenia – sesje i ciasteczka w PHP</footer>
</body>
</html>
