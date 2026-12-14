# Ciasteczka (ang. cookies) 

**Ciasteczka (ang. cookies)** to niewielkie dane zapisywane przez **przeglądarkę internetową na urządzeniu użytkownika**. Pozwalają stronie internetowej zapamiętać informacje o użytkowniku, również **po odświeżeniu strony, a w przypadku ciasteczek trwałych – także po zamknięciu przeglądarki**.

**Protokół HTTP jest bezstanowy, co oznacza, że sam z siebie nie zapamiętuje informacji pomiędzy kolejnymi żądaniami użytkownika. Ciasteczka umożliwiają zachowanie takich informacji.**

## Przykłady zastosowania ciasteczek (Cookies)

| **Zastosowanie**               | **Przykład**                                     |
|--------------------------------|--------------------------------------------------|
| **Zapamiętywanie użytkownika** | Zapamiętanie imienia użytkownika                 |
| **Preferencje użytkownika**    | Jasny lub ciemny motyw strony                    |
| **Ustawienia językowe**        | Zapamiętanie języka polskiego lub angielskiego   |
| **Licznik odwiedzin**          | Zapamiętanie liczby odwiedzin strony             |
| **Sklepy internetowe**         | Przechowywanie identyfikatora koszyka zakupowego |
| **Logowanie**                  | Przechowywanie identyfikatora sesji użytkownika  |
| **Personalizacja**             | Zapamiętanie wybranych ustawień strony           |
| **Analityka**                  | Analizowanie sposobu korzystania ze strony       |


## Najważniejsze funkcje i instrukcje w PHP

| Funkcja / instrukcja	         | Działanie                                        |
|--------------------------------|--------------------------------------------------|
| `setcookie()`	                 | Tworzy, modyfikuje lub usuwa ciasteczko poprzez wysłanie odpowiedniego nagłówka HTTP. |
| `$_COOKIE`	                 | Superglobalna tablica asocjacyjna zawierająca ciasteczka przesłane przez przeglądarkę.|
| `$_COOKIE["imie"]`	         | Odczytuje wartość ciasteczka o nazwie imie.                                           |
| `isset($_COOKIE["imie"])`	     | Sprawdza, czy ciasteczko zostało przesłane w bieżącym żądaniu.                        |
| `time()`	                     | Zwraca aktualny czas jako liczbę sekund od 1 stycznia 1970 roku (Unix timestamp).     |
| `setcookie("imie", "", time() - 3600, "/")`	| Powoduje usunięcie ciasteczka przez ustawienie daty wygaśnięcia w przeszłości, przy zachowaniu odpowiedniej ścieżki i domeny.|


## Tworzenie ciasteczka – funkcja setcookie()

**Podstawowa składnia:**

`setcookie(nazwa, wartosc, czas_wygasniecia, sciezka);`

**Przykład:**
```PHP
<?php

setcookie("imie", "Anna", time() + 3600, "/");

?>
```

| Parametr	                      | Wartość	          | Znaczenie                                                          |
|---------------------------------|-------------------|--------------------------------------------------------------------|
| Nazwa	                          | `"imie"`	      | Nazwa ciasteczka                                                   |
| Wartość	                      | `"Anna"`	      | Przechowywana informacja                                           |
| Czas wygaśnięcia	              | `time() + 3600`   |	Ciasteczko będzie ważne przez godzinę                              |
| Ścieżka	                      | `"/"`    	      | Ciasteczko jest dostępne w obrębie wszystkich ścieżek danego hosta |


## Ustawianie czasu ważności ciasteczka

| Czas ważności	     | Zapis w PHP                   |
|--------------------|-------------------------------|
| 1 minuta	         | time() + 60                   |
| 1 godzina	         | time() + 3600                 |
| 1 dzień	         | time() + (60 * 60 * 24)       |
| 7 dni	             | time() + (60 * 60 * 24 * 7)   |
| 30 dni	         | time() + (60 * 60 * 24 * 30)  |
| Ciasteczko sesyjne |	0                            |

**Ciasteczko sesyjne** zwykle **wygasa po zakończeniu sesji przeglądarki, choć funkcja przywracania sesji może je zachować**.



**Bardzo ważne**: funkcję `setcookie()` należy wywołać przed wysłaniem treści strony do przeglądarki, ponieważ ciasteczka są przesyłane w nagłówkach HTTP.

> Najbezpieczniej umieścić ją na początku pliku PHP, przed kodem HTML.


## Odczytywanie ciasteczka

Do odczytywania ciasteczek wykorzystujemy superglobalną tablicę asocjacyjną `$_COOKIE`.

```PHP
<?php

setcookie("imie", "Anna", time() + 3600, "/"); // na 1 godz

if (isset($_COOKIE["imie"])) {
    echo $_COOKIE["imie"];
} else {
    echo "Ciasteczko nie istnieje.";
}

?>
```

| Moment	                    | Wyświetlony komunikat      |
|-------------------------------|----------------------------|
| Pierwsze wejście na stronę	| Ciasteczko nie istnieje.   |
| Pierwsze odświeżenie strony	| Anna                       |
| Kolejne odświeżenie strony	| Anna                       |

Funkcja `setcookie()` **wysyła do przeglądarki polecenie zapisania ciasteczka. Dopiero przy kolejnym żądaniu HTTP przeglądarka przesyła zapisane ciasteczko do serwera i PHP umieszcza je w tablicy $_COOKIE**.


**Wersja tworząca ciasteczko tylko wtedy, gdy jeszcze nie istnieje**
```PHP
<?php
 
if (!isset($_COOKIE["imie"])) {
    setcookie("imie", "Anna", time() + 3600, "/");
}
 
if (isset($_COOKIE["imie"])) {
    echo "Witaj, " . htmlspecialchars($_COOKIE["imie"]);
} else {
    echo "Ciasteczko zostało wysłane do przeglądarki. Odśwież stronę.";
}

?>
```

Druga wersja jest lepsza, ponieważ **nie tworzymy ponownie ciasteczka przy każdym odświeżeniu strony, a tym samym nie przedłużamy za każdym razem jego czasu ważności**.



## Różnice między ciasteczkami (Cookies) a sesjami (Session) w PHP

| Cecha                         | Ciasteczka (Cookies)               | Sesje (Session)                          |
|-------------------------------|------------------------------------|------------------------------------------|
| Miejsce przechowywania danych | Przeglądarka użytkownika           | Serwer                                   |
| Tablica superglobalna         | `$_COOKIE`                         | `$_SESSION`                              |
| Tworzenie                     | `setcookie()`                      | `session_start()` i przypisanie wartości |
| Czas przechowywania           | Można ustawić datę wygaśnięcia     | Zależy od konfiguracji sesji C:\xampp\php\php.ini (session.gc_maxlifetime = 1440)            |
| Możliwość modyfikacji danych przez użytkownika | Tak               | Nie bezpośrednio                         |
| Rozmiar danych                | Zazwyczaj około 4 KB na ciasteczko | Zależy od konfiguracji serwera           |
| Przykładowe zastosowanie      | Motyw strony, język, preferencje   | Dane zalogowanego użytkownika, koszyk    |
| Usuwanie                      | `setcookie()` z datą w przeszłości | `unset()`, `session_destroy()`           |



**Zadanie 1. Zapamiętywanie ulubionego przedmiotu**
Utwórz aplikację internetową w języku PHP, która **umożliwi użytkownikowi zapisanie nazwy ulubionego przedmiotu szkolnego za pomocą ciasteczka**.

**Wymagania:**
1. Utwórz formularz przesyłający dane metodą POST, zawierający pole tekstowe o nazwie przedmiot oraz przycisk „Zapisz”.
2. Po przesłaniu formularza utwórz ciasteczko o nazwie ulubiony_przedmiot.
3. Jako wartość ciasteczka zapisz nazwę przedmiotu podaną przez użytkownika.
4. Ustaw czas ważności ciasteczka na 7 dni.
5. Za pomocą funkcji isset() sprawdź, czy ciasteczko istnieje.
6. Jeżeli ciasteczko istnieje, wyświetl jego wartość w akapicie.
7. Jeżeli ciasteczko nie istnieje, wyświetl komunikat „Nie wybrano ulubionego przedmiotu.”.
8. Zadbaj o to, aby nową wartość można było odczytać po przesłaniu formularza i ponownym załadowaniu strony.


**Zadanie 2. Zapamiętywanie motywu kolorystycznego strony**
Utwórz aplikację internetową w języku PHP, która **umożliwi użytkownikowi wybór jasnego lub ciemnego motywu strony. Wybrany motyw powinien być zapamiętany za pomocą ciasteczka**.

**Wymagania:**
1. Pobierz wybrany motyw z formularza metodą POST.
2. Utwórz ciasteczko o nazwie motyw, przechowujące jedną z dwóch wartości: jasny lub ciemny.
3. Ustaw czas ważności ciasteczka na 30 dni.
4. Odczytaj wartość ciasteczka za pomocą tablicy $_COOKIE.
5. W zależności od zapisanej wartości ustaw odpowiednią klasę CSS elementu body.
6. Jeżeli ciasteczko nie istnieje, zastosuj motyw jasny.
7. Obsłuż przycisk „Usuń ustawienia”, który usunie ciasteczko i przywróci motyw jasny.
8. Wybrany motyw powinien być zapamiętany również po odświeżeniu strony.
Oczekiwany efekt