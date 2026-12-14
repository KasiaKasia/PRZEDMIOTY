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