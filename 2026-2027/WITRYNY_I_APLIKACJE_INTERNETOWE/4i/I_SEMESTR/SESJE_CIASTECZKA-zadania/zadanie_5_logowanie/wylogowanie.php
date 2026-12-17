<?php
/*
    ZADANIE 5 – PLIK wylogowanie.php (3 pkt)

    1. Rozpocznij sesję. (1 pkt)
    2. Jeżeli przesłano przycisk wyloguj, wyczyść tablicę
       $_SESSION i zakończ sesję za pomocą session_destroy(). (2 pkt)

    Przekierowanie do formularza logowania jest gotowe.
    Plik nie wymaga szablonu HTML, ponieważ tylko obsługuje
    wylogowanie i przekierowuje użytkownika.
*/

// TODO 1: rozpocznij sesję.

if (isset($_POST['wyloguj'])) {
    // TODO 2: wyczyść dane i zakończ sesję.
}

header('Location: logowanie.php');
exit;
