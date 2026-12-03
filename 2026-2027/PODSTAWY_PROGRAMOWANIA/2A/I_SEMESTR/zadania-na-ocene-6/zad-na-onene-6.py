# ZADANIE – System obliczania wynagrodzenia pracownika
# Poziom trudności: zaawansowany – ocena 6

# Napisz program w języku Python, który definiuje klasę
# Pracownik, reprezentującą pracownika przedsiębiorstwa.
# Do obliczania wynagrodzenia wykorzystaj dekorator @property.

 
# CZĘŚĆ 1. Utworzenie klasy 

# Utwórz klasę Pracownik, która w konstruktorze przyjmuje
# następujące parametry:
#
# imie       – imię pracownika,
# nazwisko   – nazwisko pracownika,
# stawka     – stawka za godzinę pracy,
# godziny    – liczba przepracowanych godzin (bez nadgodzin),
# nadgodziny – liczba przepracowanych nadgodzin,
# staz       – liczba lat pracy w przedsiębiorstwie.
#
# Przypisz przekazane wartości do odpowiednich
# właściwości obiektu.
 
# CZĘŚĆ 2. Zastosowanie dekoratora @property 

# Utwórz poniższe właściwości, wykorzystując dekorator @property.


# 1. dane_pracownika
#
# Zwraca imię i nazwisko pracownika jako jeden ciąg znaków.
#
# Przykład: Anna Kowalska


# 2. wynagrodzenie_podstawowe
#
# Zwraca iloczyn stawki godzinowej oraz liczby
# przepracowanych godzin.


# 3. wynagrodzenie_nadgodziny
#
# Zwraca wynagrodzenie za nadgodziny.
# Każda nadgodzina jest płatna w wysokości 150%
# podstawowej stawki godzinowej.


# 4. premia
#
# Zwraca wysokość premii obliczonej od wynagrodzenia
# podstawowego, w zależności od stażu pracy.
#
# Staż pracy                   Wysokość premii
# ------------------------------------------------
# Poniżej 2 lat                 0%
# Od 2 do poniżej 5 lat         5%
# Od 5 do poniżej 10 lat        10%
# 10 lat i więcej               15%


# 5. wynagrodzenie_brutto
#
# Zwraca sumę:
# - wynagrodzenia podstawowego,
# - wynagrodzenia za nadgodziny,
# - premii.


# 6. podatek
#
# Zwraca wysokość podatku, który na potrzeby zadania
# wynosi 12% wynagrodzenia brutto.


# 7. wynagrodzenie_netto
#
# Zwraca wynagrodzenie brutto pomniejszone o podatek.


# 8. kategoria_pracownika
#
# Zwraca kategorię pracownika na podstawie jego
# wynagrodzenia netto.
#
# Wynagrodzenie netto              Kategoria
# ------------------------------------------------
# Poniżej 4000 zł                   Podstawowa
# Od 4000 do poniżej 6000 zł        Standardowa
# Od 6000 do poniżej 8000 zł        Premium
# Od 8000 zł                        VIP
 

# CZĘŚĆ 3. Utworzenie obiektu 

# Utwórz obiekt klasy Pracownik, przekazując następujące dane:
#
# pracownik = Pracownik("Anna", "Kowalska", 40, 160, 10, 6)
#
# Wyświetl wszystkie informacje o pracowniku, korzystając
# z właściwości utworzonych za pomocą dekoratora @property.

 
# PRZYKŁADOWY WYNIK DZIAŁANIA PROGRAMU 

# Pracownik: Anna Kowalska
# Stawka godzinowa: 40 zł
# Liczba godzin: 160
# Liczba nadgodzin: 10
# Staż pracy: 6 lat
#
# Wynagrodzenie podstawowe: 6400 zł
# Wynagrodzenie za nadgodziny: 600 zł
# Premia: 640 zł
# Wynagrodzenie brutto: 7640 zł
# Podatek: 916.80 zł
# Wynagrodzenie netto: 6723.20 zł
# Kategoria pracownika: Premium

 