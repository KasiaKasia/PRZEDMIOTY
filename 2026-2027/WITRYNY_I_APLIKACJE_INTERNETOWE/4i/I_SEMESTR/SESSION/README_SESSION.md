## Sesja (ang. session)
**Sesja (ang. session)** to mechanizm umożliwiający przechowywanie informacji o użytkowniku po stronie serwera i korzystanie z tych informacji podczas przechodzenia pomiędzy kolejnymi podstronami serwisu internetowego.

Protokół HTTP jest **bezstanowy**, co oznacza, że **każde żądanie jest niezależne od poprzedniego. Bez dodatkowych mechanizmów serwer nie pamięta, jakie czynności użytkownik wykonywał wcześniej**.

**Dzięki sesjom możemy przechowywać między innymi:**
* dane zalogowanego użytkownika,
* informacje o uprawnieniach użytkownika,
* produkty dodane do koszyka,
* liczbę odwiedzin strony,
* ustawienia użytkownika,
* informacje o postępach w rozwiązywaniu testu.


## Najważniejsze funkcje i instrukcje dotyczące sesji w PHP

| Funkcja / instrukcja           | Działanie                                                          | 
|--------------------------------|--------------------------------------------------------------------|
| `session_start()`              | Rozpoczyna nową sesję lub wznawia istniejącą.                      |
| `$_SESSION`                    | Superglobalna tablica asocjacyjna przechowująca dane sesji.        |
| `$_SESSION["imie"] = "Anna";`  | Zapisuje wartość w sesji.                                          | 
| `echo $_SESSION["imie"];`      | Odczytuje i wyświetla wartość zapisaną w sesji.                    |
| `isset($_SESSION["imie"])`     | Sprawdza, czy klucz istnieje i jego wartość nie jest `null`.       |
| `unset($_SESSION["imie"]);`    | Usuwa wybrany element z sesji.                                     |
| `session_unset();`             | Usuwa wszystkie zmienne bieżącej sesji.                            |
| `session_destroy();`           | Niszczy dane bieżącej sesji zapisane na serwerze.                  |
| `session_id()`                 | Pozwala odczytać identyfikator bieżącej sesji.                     |
| `session_regenerate_id(true);` | Generuje nowy identyfikator sesji, usuwa dane związane ze starym identyfikatorem i zachowuje bieżące zmienne sesji. |

### Ważne informacje

- Dane sesji przechowywane są po stronie serwera.
- Identyfikator sesji jest zazwyczaj przechowywany w przeglądarce użytkownika w ciasteczku `PHPSESSID`.
- Funkcję `session_start()` należy wywołać na początku każdego pliku PHP, w którym chcemy korzystać z sesji, przed wysłaniem treści do przeglądarki.
- Tablica `$_SESSION` umożliwia przechowywanie danych pomiędzy kolejnymi podstronami aplikacji.
- Funkcja `session_destroy()` nie usuwa automatycznie ciasteczka sesyjnego ani bieżącej tablicy `$_SESSION`.
- Funkcję `session_regenerate_id(true)` warto zastosować po poprawnym zalogowaniu użytkownika w celu zwiększenia bezpieczeństwa sesji.

**Przykład**
**Formularz pobiera imię użytkownika i zapisuje je w sesji.**

Plik 1 – **index.php**

```PHP
<?php
session_start();

if (isset($_POST["imie"])) {
    $_SESSION["imie"] = $_POST["imie"];
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zapisywanie danych do sesji</title>
</head>
<body>

    <h1>Wprowadź swoje dane</h1>

    <form method="POST">

        <label for="imie">Podaj imię:</label>

        <input type="text" name="imie" id="imie" required>

        <button type="submit">Zapisz</button>

    </form>

    <p>
        <a href="profil.php">Przejdź do profilu</a>
    </p>

</body>
</html>
```
Plik 2 – **profil.php**
```PHP
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Profil użytkownika</title>
</head>
<body>

    <h1>Profil użytkownika</h1>

    <?php

    if (isset($_SESSION["imie"])) {
        echo "Witaj, " . htmlspecialchars($_SESSION["imie"]);
    } else {
        echo "Nie podano imienia";
    }

    ?>

    <p>
        <a href="index.php">Strona główna</a>
    </p>

    <p>
        <a href="wyloguj.php">Wyloguj</a>
    </p>

</body>
</html>
```

Plik 3 – **wyloguj.php**

Usuwamy dane sesji oraz przekierowujemy użytkownika na stronę główną.

```PHP
<?php
session_start();

session_unset();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 3600,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

header("Location: index.php");
exit;
?>
```
