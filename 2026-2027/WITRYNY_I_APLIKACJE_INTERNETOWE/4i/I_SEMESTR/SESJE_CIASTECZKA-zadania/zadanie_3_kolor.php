<?php
/*
    ZADANIE 3 – Kolor tła strony (15 pkt)

    1. Po kliknięciu „Zapisz kolor” sprawdź, czy parametr kolor
       istnieje i czy należy do tablicy $dozwoloneKolory.
       Wykorzystaj isset() i in_array(). (4 pkt)
    2. Zapisz prawidłowy kolor w ciasteczku kolor na 7 dni. (3 pkt)
    3. Odczytaj ciasteczko i sprawdź, czy jego wartość należy
       do dozwolonych kolorów. Przypisz ją do $kolor.
       Jeżeli brak poprawnej wartości, pozostaw white. (4 pkt)
    4. Po kliknięciu „Przywróć ustawienia domyślne” usuń
       ciasteczko. (3 pkt)
    5. Sprawdź zmianę tła i jej zachowanie po ponownym
       wejściu na stronę. (1 pkt)

    Powiązanie koloru tła HTML ze zmienną $kolor jest gotowe.
*/

$dozwoloneKolory = ['white', 'lightblue', 'lightgreen', 'lightgray', 'lightpink'];
$kolor = 'white';

if (isset($_POST['zapisz'])) {
    // TODO 1–2: sprawdź kolor i zapisz ciasteczko.
    header('Location: zadanie_3_kolor.php');
    exit;
}

if (isset($_POST['usun'])) {
    // TODO 4: usuń ciasteczko.
    header('Location: zadanie_3_kolor.php');
    exit;
}

// TODO 3: odczytaj i zweryfikuj wartość ciasteczka.
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personalizacja koloru strony</title>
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
<body style="background-color: <?= htmlspecialchars($kolor, ENT_QUOTES, 'UTF-8') ?>;">
    <header><h1>Personalizacja koloru strony</h1></header>
    <main>
        <h2>Wybierz kolor tła</h2>
        <form method="POST">
            <label for="kolor">Kolor:</label>
            <select id="kolor" name="kolor">
                <option value="white">Biały</option>
                <option value="lightblue">Jasnoniebieski</option>
                <option value="lightgreen">Jasnozielony</option>
                <option value="lightgray">Jasnoszary</option>
                <option value="lightpink">Jasnoróżowy</option>
            </select>
            <button type="submit" name="zapisz">Zapisz kolor</button>
        </form>
        <div class="wynik">
            <p>Aktualny kolor: <?= htmlspecialchars($kolor, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <form method="POST">
            <button type="submit" name="usun">Przywróć ustawienia domyślne</button>
        </form>
    </main>
    <footer>Ćwiczenia – sesje i ciasteczka w PHP</footer>
</body>
</html>
