# GIT

**Najważniejsze polecenia Vim**

**Polecenie**	**Działanie**
i	            Włączenie trybu INSERT (edycja tekstu)
Esc 	        Wyjście z trybu INSERT
:w	            Zapisanie zmian
:q	            Zamknięcie edytora
:wq	            Zapisanie zmian i zamknięcie edytora
:q!	            Zamknięcie edytora bez zapisywania zmian
:wq!	        Wymuszenie zapisu i zamknięcia edytora


## Komenda git add

* dodaje wszystkie pliki 

```bash
git add . 
```

*-* Dodanie kilku wybranych plików

```bash
git add index.html style.css script.js
```

* Dodanie wszystkich plików z rozszerzeniem .html

```bash
git add *.html
```

* Dodanie całego katalogu

```bash
git add images/
```

* Dodanie wszystkich zmian z bieżącego katalogu i jego podkatalogów

```bash
git add .
```

* Dodanie pliku, którego nazwa zawiera spacje

```bash
git add "moja strona.html"
```


# git chechout

* Jeśli plik jest czerwony , bo był modyfikowany to można to cofnoć ostatnią zmianę
* Wszystkie pliki są w index i jeden usuniemy to ten plik będzie w index i w katalogu roboczym. Poleceniem git checkout cofniemy usuniecie

```bash
git chechout nazwa_pliku_do_cofniecia_do_index
```


# git reset

* Cofniecie zmian z index
Służy do wycofania pliku z obszaru przygotowawczego (Staging Area INDEX), do którego wcześniej został dodany za pomocą git add.

Nie usuwa pliku i nie usuwa wprowadzonych w nim zmian. Powoduje jedynie, że plik nie zostanie uwzględniony w najbliższym commicie (w katalogu roboczym bedzie czerwony), chyba że ponownie wykonasz git add.

```bash
git reset HEAD nazwa_plikow_do_cofniecia
```


## git rm nazwa_katalogu -r

Usuwa katalog wraz z jego śledzoną przez Git zawartością z katalogu roboczego oraz przygotowuje te usunięcia do zatwierdzenia w następnym commicie (do usuniecia są w index).

**Znaczenie poszczególnych elementów**

Element	            Znaczenie

`git rm`	            Usuwa pliki śledzone przez Git i rejestruje ich usunięcie w staging area.
`nazwa_katalogu`	    Nazwa katalogu, który chcemy usunąć.
`-r`	                Usuwanie rekurencyjne, czyli również plików znajdujących się w podkatalogach


**Zmiana nazwy pliku**

doda nowa i stara nazwe pliku do index, jako deleted i renamed
`git mv stara_nazwapliku.txt nowa_nazwa_pliku.txt`

**plik ignorujacy**
Kropka oznacza że to plik ukryty

`touch .gitignore`

**git log**

`git log --oneline` zawiera 7 pierwszych cyfr numeru commit (hash) i nazwa commit

**Polecenie**	                **Działanie**
* `git log --pretty=oneline`	    Każdy commit w jednej linii, pełny hash.
* `git log --pretty=short`	    Skrócone informacje o commicie.
* `git log --pretty=medium`	    Domyślny format wyświetlania.
* `git log --pretty=full`	        Informacje o autorze i osobie zatwierdzającej commit.
* `git log --pretty=fuller`	    Rozszerzone informacje, dodatkowo daty autora i zatwierdzenia.
* `git log --pretty=raw`	        Surowe informacje o obiekcie commit.
* `git log --pretty=format:"..."`	Własny format wyświetlania.



**Tworzenie własnego formatu – git log --format**

Składnia:
`git log --format="wybrany_format"`


Możemy również zapisać:
`git log --pretty=format:"wybrany_format"`


**Najważniejsze znaczniki formatu**

**Znacznik**	**Znaczenie**

* `%H`	        Pełny hash commita
* `%h`	        Skrócony hash commita
* `%an`	        Imię i nazwisko autora
* `%ae`	        Adres e-mail autora
* `%ad`	        Data utworzenia przez autora
* `%ar`	        Data względna autora, np. 2 days ago
* `%ai`	        Data autora w formacie zbliżonym do ISO 8601
* `%aI`	        Data autora w ścisłym formacie ISO 8601
* `%cn`	        Nazwa osoby zatwierdzającej commit
* `%ce`	        Adres e-mail osoby zatwierdzającej
* `%cd`	        Data zatwierdzenia commita
* `%cr`	        Względna data zatwierdzenia
* `%s`	        Tytuł (temat) commita
* `%b`	        Treść opisu commita bez tytułu
* `%B`	        Pełna wiadomość commita
* `%P`	        Pełne hashe commitów nadrzędnych
* `%p`	        Skrócone hashe commitów nadrzędnych
* `%d`	        Informacje o gałęziach i tagach
* `%n`	        Przejście do nowej linii
* `%%`	        Wyświetlenie znaku procentu

**Praktyczne przykłady**

**Przykład 1.** Skrócony hash oraz opis commita
`git log --format="%h %s"`

**Przykład 2.** Hash, autor i opis commita
`git log --format="%h - %an - %s"`


**Przykład 3.** Hash, autor, data i opis
`git log --format="%h | %an | %ad | %s" --date=short`

**git show hash**

Pokazuje zmiany w commit


**git revert hash**

Odwróć commit np.: były dodane 2 linie to je usunie, a była 1 linia usunieta to ją przywróci. Tworzy nowy commit
`git show hash` pokaze zmiany 
```text
 a1

-b2
\ No newline at end of file
+
+
+c3
+
+d4
\ No newline at end of file
```

po `git revert hash`

```text
 a1

-
-
-c3
-
-d4
\ No newline at end of file
+b2
\ No newline at end of file
```

**`git rebase`**
dd - wytnij linie
p- wstaw

`git rebase -i HEAD~2`


**Branch – gałąź w Git**
Gałąź umożliwia pracę nad nową funkcjonalnością, poprawianie błędów lub testowanie nowych rozwiązań bez modyfikowania głównej gałęzi `main`.

**Tworzenie nowej gałęzi**
`git branch logowanie`

Polecenie tworzy gałąź logowanie, ale nie przełącza na nią użytkownika.


**Przełączenie na gałąź**
`git switch logowanie`


**Można również zastosować starsze polecenie:**
`git checkout logowanie`


**Utworzenie gałęzi i jednoczesne przełączenie**
`git switch -c logowanie`


Lub:
`git checkout -b logowanie`

**Wyświetlenie wszystkich lokalnych gałęzi**
`git branch`


**Praktyczny przykład wykorzystania branch**
Załóżmy, że w projekcie tworzona jest aplikację internetową i chcą dodać formularz logowania.

*Najpierw tworzymy nową gałąź:*
`git switch -c logowanie`


*Następnie wprowadzamy zmiany w plikach projektu i zapisujemy je:*
`git add .`
`git commit -m "Dodanie formularza logowania"`


*Wracamy na główną gałąź:*
git switch main


*Łączymy obie gałęzie:*
git merge logowanie


*Po połączeniu możemy usunąć niepotrzebną gałąź:*
`git branch -d logowanie`

**Tag – znacznik w Git**
**Tag** służy do oznaczenia **konkretnego momentu w historii projektu**. Najczęściej wykorzystuje się go do oznaczania kolejnych wersji aplikacji.

*Przykładowo:*
* v1.0.0 – pierwsza wersja aplikacji,
* v1.1.0 – dodanie nowej funkcjonalności,
* v1.1.1 – poprawienie błędu,
* v2.0.0 – nowa główna wersja aplikacji.


**Tworzenie prostego tagu**
`git tag v1.0.0`


**Tag zostanie przypisany do aktualnego commita.**
**Tworzenie tagu z opisem (tag adnotowany)**
`git tag -a v1.0.0 -m "Pierwsza wersja aplikacji"`


Taki tag przechowuje dodatkowe informacje, między innymi autora, datę i komunikat. Jest szczególnie przydatny przy oznaczaniu oficjalnych wydań aplikacji.

**Wyświetlenie wszystkich tagów**
`git tag`


**Wyświetlenie informacji o konkretnym tagu**
`git show v1.0.0`


**Przejście do oznaczonej wersji projektu**
`git checkout v1.0.0`


**Możemy w ten sposób zobaczyć, jak wyglądał projekt w wersji v1.0.0.**

Git przejdzie wtedy w stan `detached HEAD`. Jeżeli chcemy rozwijać tę wersję, najlepiej utworzyć na jej podstawie nową gałąź:
`git switch -c poprawki-v1 v1.0.0`


**Usunięcie lokalnego tagu**
`git tag -d v1.0.0`