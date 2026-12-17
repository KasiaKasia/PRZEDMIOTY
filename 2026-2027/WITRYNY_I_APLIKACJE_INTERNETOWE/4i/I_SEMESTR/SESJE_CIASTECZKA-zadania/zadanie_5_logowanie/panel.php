<?php
/*
    ZADANIE 5 – PLIK panel.php (5 pkt)

    1. Rozpocznij sesję. (1 pkt)
    2. Sprawdź, czy istnieje klucz login w tablicy $_SESSION.
       Jeżeli nie istnieje, przekieruj do logowanie.php
       i zakończ wykonywanie skryptu. (3 pkt)
    3. Odczytaj login z sesji i przypisz do zmiennej $login. (1 pkt)

    Gotowy formularz wylogowania przesyła żądanie POST.
    Sprawdź, czy bez zalogowania nie można otworzyć panelu.
*/

$login = '';
// TODO 1: rozpocznij sesję.
// TODO 2: zabezpiecz dostęp do panelu.
// TODO 3: odczytaj login.
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel użytkownika</title>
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
    <header><h1>Panel użytkownika</h1></header>
    <main>
        <div class="wynik">
            <p>Witaj w panelu użytkownika, <?= htmlspecialchars($login, ENT_QUOTES, 'UTF-8') ?>!</p>
        </div>
        <form method="POST" action="wylogowanie.php">
            <button type="submit" name="wyloguj">Wyloguj</button>
        </form>
    </main>
    <footer>Ćwiczenia – sesje i ciasteczka w PHP</footer>
</body>
</html>
