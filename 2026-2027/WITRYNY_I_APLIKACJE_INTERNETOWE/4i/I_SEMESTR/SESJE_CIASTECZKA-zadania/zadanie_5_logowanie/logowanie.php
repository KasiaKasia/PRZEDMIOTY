<?php
/*
    ZADANIE 5 – Logowanie z użyciem sesji (15 pkt)
    Uzupełnij trzy pliki w katalogu zadanie_5_logowanie.

    logowanie.php (7 pkt)
    1. Rozpocznij sesję. (1 pkt)
    2. Sprawdź, czy przesłano login i hasło oraz czy są zgodne
       z danymi testowymi: admin / admin123. (2 pkt)
    3. Jeśli są poprawne, odnow identyfikator sesji za pomocą
       session_regenerate_id(true), zapisz login w sesji pod
       kluczem login i przekieruj do panel.php. (3 pkt)
    4. Jeśli dane są niepoprawne, ustaw komunikat błędu. (1 pkt)

    panel.php (5 pkt) oraz wylogowanie.php (3 pkt) – dalsze
    wymagania są w komentarzach odpowiednich plików.

    To przykład edukacyjny: w prawdziwej aplikacji hasła
    powinny być przechowywane jako bezpieczne skróty.
*/

// TODO 1: rozpocznij sesję.
$blad = '';

if (isset($_POST['zaloguj'])) {
    // TODO 2–4: sprawdź dane, zapisz sesję lub ustaw błąd.
    // Wykorzystaj header('Location: panel.php') oraz exit.
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie do panelu</title>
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
    <header><h1>Logowanie do panelu</h1></header>
    <main>
        <h2>Zaloguj się</h2>
        <form method="POST">
            <label for="login">Login:</label>
            <input type="text" id="login" name="login" required>
            <label for="haslo">Hasło:</label>
            <input type="password" id="haslo" name="haslo" required>
            <button type="submit" name="zaloguj">Zaloguj</button>
        </form>
        <p class="blad"><?= htmlspecialchars($blad, ENT_QUOTES, 'UTF-8') ?></p>
    </main>
    <footer>Ćwiczenia – sesje i ciasteczka w PHP</footer>
</body>
</html>
