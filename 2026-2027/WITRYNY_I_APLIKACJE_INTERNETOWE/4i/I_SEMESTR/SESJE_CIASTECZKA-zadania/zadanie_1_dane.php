<?php
/*
    ZADANIE 1 – Zapamiętywanie danych w sesji (10 pkt)

    1. Rozpocznij sesję za pomocą session_start(). (1 pkt)
    2. Po kliknięciu przycisku "Zapisz dane" sprawdź za pomocą
       isset(), czy przesłano oba pola formularza. Zapisz imię
       i nazwisko w tablicy $_SESSION. (4 pkt)
    3. Jeżeli oba klucze istnieją w sesji, przypisz do zmiennej
       $komunikat tekst „Witaj, Anna Kowalska!” (z danymi z sesji).
       W przeciwnym razie pozostaw domyślny komunikat. (3 pkt)
    4. Po kliknięciu "Usuń dane" usuń oba klucze za pomocą
       unset(). Nie kończ całej sesji. (2 pkt)

    Sprawdź, czy dane pozostają dostępne po ponownym wejściu
    na stronę (bez ponownego przesyłania formularza).
*/

// TODO 1: rozpocznij sesję.

$komunikat = 'Nie zapisano danych użytkownika.';

if (isset($_POST['zapisz'])) {
    // TODO 2: sprawdź pola i zapisz dane w sesji.
}

if (isset($_POST['usun'])) {
    // TODO 4: usuń imię i nazwisko z sesji.
}

// TODO 3: odczytaj dane z sesji i ustaw komunikat.
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dane użytkownika</title>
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
    <header><h1>Dane użytkownika</h1></header>
    <main>
        <h2>Wprowadź swoje dane</h2>
        <form method="POST">
            <label for="imie">Imię:</label>
            <input type="text" id="imie" name="imie" required>
            <label for="nazwisko">Nazwisko:</label>
            <input type="text" id="nazwisko" name="nazwisko" required>
            <button type="submit" name="zapisz">Zapisz dane</button>
        </form>
        <div class="wynik">
            <p><?= htmlspecialchars($komunikat, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <form method="POST">
            <button type="submit" name="usun">Usuń dane</button>
        </form>
    </main>
    <footer>Ćwiczenia – sesje i ciasteczka w PHP</footer>
</body>
</html>
