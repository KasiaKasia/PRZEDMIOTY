# Selektory CSS – ćwiczenia praktyczne

## Zadanie 1. Kolejność klas w HTML a kolejność reguł w CSS

Dany jest następujący kod HTML:

```html
<h1>Zadanie 1</h1>

<div class="produkt1">lenovo</div>
<div class="produkt1 promocja1">monitor</div>
<div class="promocja1 produkt1">monitor</div>
<div class="produkt1 produkt_dnia1">myszka</div>
<div class="produkt1 brak1">klawiatura</div>
```

Oraz kod CSS:

```css
.produkt1 {
    color: red;
}

.promocja1 {
    color: green;
}

.produkt_dnia1 {
    color: orange;
}

.brak1 {
    color: blue;
}
```

### Część 1. Analiza kodu

1. Uruchom stronę w przeglądarce.
2. Zapisz w tabeli kolory poszczególnych produktów.
3. Porównaj kolor pierwszego i drugiego monitora.

| **Produkt** | **Klasy CSS**            | **Kolor tekstu** |
| :---------: | :----------------------: | :--------------: |
| Lenovo      | `produkt1`               | ................ |
| Monitor 1   | `produkt1 promocja1`     | ................ |
| Monitor 2   | `promocja1 produkt1`     | ................ |
| Myszka      | `produkt1 produkt_dnia1` | ................ |
| Klawiatura  | `produkt1 brak1`         | ................ |

**Odpowiedz na pytania:**

- Czy oba monitory mają taki sam kolor?
- Czy kolejność klas w atrybucie `class` w HTML wpływa na kolor tekstu?
- Dlaczego wszystkie produkty nie są czerwone, skoro posiadają klasę `produkt1`?

### Część 2. Zmiana kolejności klas w HTML

Zmień kolejność klas w dwóch poniższych elementach:

```html
<div class="produkt1 produkt_dnia1">myszka</div>
<div class="produkt1 brak1">klawiatura</div>
```

Na:

```html
<div class="produkt_dnia1 produkt1">myszka</div>
<div class="brak1 produkt1">klawiatura</div>
```

Zapisz plik i odśwież stronę w przeglądarce.

**Odpowiedz na pytania:**

- Czy kolor myszki uległ zmianie?
- Czy kolor klawiatury uległ zmianie?
- Jaki wniosek można wyciągnąć z przeprowadzonego doświadczenia?

### Część 3. Zmiana kolejności reguł w CSS

Nie zmieniaj kodu HTML. Przenieś regułę `.produkt1` na koniec kodu CSS, aby otrzymać następującą kolejność:

```css
.promocja1 {
    color: green;
}

.produkt_dnia1 {
    color: orange;
}

.brak1 {
    color: blue;
}

.produkt1 {
    color: red;
}
```

Zapisz plik i odśwież stronę w przeglądarce.

Uzupełnij tabelę:

| **Produkt** | **Kolor przed zmianą CSS** | **Kolor po zmianie CSS** |
| :---------: | :------------------------: | :----------------------: |
| Lenovo      | .......................... | ........................ |
| Monitor 1   | .......................... | ........................ |
| Monitor 2   | .......................... | ........................ |
| Myszka      | .......................... | ........................ |
| Klawiatura  | .......................... | ........................ |

**Odpowiedz na pytania:**

- Czy kolory produktów uległy zmianie?
- Dlaczego wszystkie produkty mają teraz taki sam kolor?
- Która reguła CSS nadpisała pozostałe kolory?

### Część 4. Wnioski

Na podstawie przeprowadzonych doświadczeń uzupełnij poniższe zdania:

1. Kolejność klas w atrybucie `class` w HTML ................................................
2. Kolejność reguł w kodzie CSS ................................................
3. Jeżeli selektory mają jednakową specyficzność i jednakowy priorytet, pierwszeństwo ma reguła CSS zapisana ................................................
4. Mechanizm rozstrzygania, które deklaracje CSS zostaną zastosowane, nazywamy ................................................

---

## Zadanie 2. Grupowanie selektorów CSS – przecinek (LUB)

Dany jest następujący kod HTML:

```html
<h1>Zadanie 2</h1>

<div class="produkt2">lenovo</div>
<div class="produkt2 promocja2">monitor</div>
<div class="promocja2 produkt2">monitor</div>
<div class="produkt2 produkt_dnia2">myszka</div>
<div class="produkt2 brak2">klawiatura</div>
<hr>
```

Oraz kod CSS:

```css
.produkt2 {
    color: red;
}

.promocja2 {
    color: purple;
}

.produkt2, .promocja2 {
    color: green;
}

.produkt_dnia2 {
    color: orange;
}

.brak2 {
    color: blue;
}
```

### Część 1. Analiza kodu

1. Uruchom stronę w przeglądarce.
2. Zapisz w tabeli kolory poszczególnych produktów.
3. Zwróć szczególną uwagę na działanie selektorów oddzielonych przecinkiem.

| **Produkt** | **Klasy CSS**        | **Kolor tekstu** |
| :---------: | :------------------: | :--------------: |
| Lenovo      | `produkt2`           | ................ |
| Monitor 1   | `produkt2 promocja2` | ................ |
| Monitor 2   | `promocja2 produkt2` | ................ |
| Myszka      | `produkt2 produkt_dnia2` | ................ |
| Klawiatura  | `produkt2 brak2`     | ................ |

**Odpowiedz na pytania:**

- Dlaczego Lenovo jest zielone, mimo że nie posiada klasy `promocja2`?
- Dlaczego oba monitory są zielone?
- Dlaczego myszka i klawiatura nie są zielone, mimo że posiadają klasę `produkt2`?
- Czy kolejność klas w atrybucie `class` w HTML ma znaczenie?

### Część 2. Sprawdzenie działania przecinka w selektorach CSS

Dodaj do kodu HTML cztery nowe elementy:

```html
<div class="produkt2">Laptop</div>

<div class="promocja2">Drukarka</div>

<div class="produkt2 promocja2">Tablet</div>

<div>Telefon</div>
```

Zapisz plik i odśwież stronę w przeglądarce.

Uzupełnij tabelę:

| **Produkt** | **Kolor tekstu** | Czy pasuje do selektora `.produkt2, .promocja2`? |
| :---------: | :--------------: | :----------------------------------------------: |
| Laptop      | ................ | TAK / NIE |
| Drukarka    | ................ | TAK / NIE |
| Tablet      | ................ | TAK / NIE |
| Telefon     | ................ | TAK / NIE |

**Odpowiedz na pytania:**

- Czy element musi posiadać obie klasy, aby otrzymać kolor zielony?
- Czy wystarczy, że element posiada tylko jedną z wymienionych klas?
- Co oznacza przecinek pomiędzy selektorami CSS?

### Część 3. Zmiana kolejności reguł w CSS

Nie zmieniaj kodu HTML.

Przenieś regułę:

```css
.produkt2, .promocja2 {
    color: green;
}
```

na początek drugiej grupy stylów, aby otrzymać następujący kod CSS:

```css
.produkt2, .promocja2 {
    color: green;
}

.produkt2 {
    color: red;
}

.promocja2 {
    color: purple;
}

.produkt_dnia2 {
    color: orange;
}

.brak2 {
    color: blue;
}
```

Zapisz plik i odśwież stronę w przeglądarce.

Uzupełnij tabelę:

| **Produkt** | **Kolor przed zmianą CSS** | **Kolor po zmianie CSS** |
| :---------: | :------------------------: | :----------------------: |
| Lenovo      | .......................... | ........................ |
| Monitor 1   | .......................... | ........................ |
| Monitor 2   | .......................... | ........................ |
| Myszka      | .......................... | ........................ |
| Klawiatura  | .......................... | ........................ |
| Laptop      | .......................... | ........................ |
| Drukarka    | .......................... | ........................ |
| Tablet      | .......................... | ........................ |
| Telefon     | .......................... | ........................ |

**Odpowiedz na pytania:**

- Czy kolory produktów uległy zmianie?
- Dlaczego Lenovo zmieniło kolor?
- Dlaczego oba monitory zmieniły kolor?
- Czy zastosowanie przecinka pomiędzy selektorami zwiększa ich specyficzność?
- Dlaczego późniejsze reguły CSS nadpisały kolor zielony?

### Część 4. Zastąpienie grupowania selektorów

Przywróć początkową kolejność reguł CSS.

Następnie zastąp zapis:

```css
.produkt2, .promocja2 {
    color: green;
}
```

następującymi dwiema regułami:

```css
.produkt2 {
    color: green;
}

.promocja2 {
    color: green;
}
```

Zapisz plik i odśwież stronę.

**Odpowiedz na pytania:**

- Czy wygląd strony uległ zmianie?
- Czy oba sposoby zapisu dają taki sam rezultat?
- Jaką zaletę ma grupowanie selektorów za pomocą przecinka?

### Część 5. Wnioski

Na podstawie przeprowadzonych doświadczeń uzupełnij poniższe zdania:

1. Przecinek pomiędzy selektorami CSS oznacza ................................................
2. Aby selektor z przecinkiem pasował do elementu, element musi posiadać ................................................
3. Grupowanie selektorów pozwala na ................................................
4. Specyficzność selektorów oddzielonych przecinkiem obliczana jest ................................................
5. Przy jednakowej specyficzności i jednakowym priorytecie pierwszeństwo ma reguła CSS zapisana ................................................

---

## Zadanie 3. Selektor potomka CSS – spacja

Dany jest następujący kod HTML:

```html
<h1>Zadanie 3</h1>

<div class="produkt3">lenovo</div>
<div class="produkt3 promocja3">monitor</div>
<div class="promocja3 produkt3">monitor</div>
<div class="produkt3 produkt_dnia3">myszka</div>
<div class="produkt3 brak3">klawiatura</div>

<div class="produkt3">
    <div class="promocja3">monitor</div>
</div>
```

Oraz kod CSS:

```css
.produkt3 {
    color: red;
}

.promocja3 {
    color: purple;
}

.produkt3 .promocja3 {
    color: green;
}

.produkt_dnia3 {
    color: orange;
}

.brak3 {
    color: blue;
}
```

### Część 1. Analiza kodu

1. Uruchom stronę w przeglądarce.
2. Zapisz w tabeli kolory poszczególnych produktów.
3. Zwróć szczególną uwagę na kolory trzech monitorów oraz działanie selektorów oddzielonych spacją.

| **Produkt** | **Klasy CSS**        | **Kolor tekstu** |
| :---------: | :------------------: | :--------------: |
| Lenovo      | `produkt3`           | ................ |
| Monitor 1   | `produkt3 promocja3` | ................ |
| Monitor 2   | `promocja3 produkt3` | ................ |
| Myszka      | `produkt3 produkt_dnia3`    | ................ |
| Klawiatura  | `produkt3 brak3`            | ................ |
| Monitor 3   | Zagnieżdżone elementy `div` | ................ |

**Odpowiedz na pytania:**

- Czy wszystkie trzy monitory mają taki sam kolor?
- Dlaczego pierwsze dwa monitory nie są zielone, mimo że posiadają obie klasy?
- Dlaczego trzeci monitor jest zielony?
- Czym różni się struktura HTML trzeciego monitora od struktury dwóch pozostałych?

### Część 2. Sprawdzenie działania spacji pomiędzy selektorami CSS

Dodaj do kodu HTML następujące elementy:

```html
<div class="produkt3">Laptop</div>

<div class="promocja3">Drukarka</div>

<div class="produkt3 promocja3">Tablet</div>

<div class="produkt3">
    <div class="promocja3">Telefon</div>
</div>

<div class="promocja3">
    <div class="produkt3">Skaner</div>
</div>
```

Zapisz plik i odśwież stronę w przeglądarce.

Uzupełnij tabelę:

| **Produkt**   | **Kolor tekstu** | Czy pasuje do selektora `.produkt3 .promocja3`? |
| :-----------: | :--------------: | :---------------------------------------------: |
| Laptop        | ................ | TAK / NIE |
| Drukarka      | ................ | TAK / NIE |
| Tablet        | ................ | TAK / NIE |
| Telefon       | ................ | TAK / NIE |
| Skaner        | ................ | TAK / NIE |

**Odpowiedz na pytania:**

- Czy wystarczy, że element posiada obie klasy jednocześnie?
- Czy kolejność zagnieżdżenia elementów HTML ma znaczenie?
- Dlaczego telefon i skaner mają różne kolory?
- Co oznacza spacja pomiędzy selektorami CSS?

### Część 3. Sprawdzenie wielopoziomowego zagnieżdżenia elementów

Dodaj do kodu HTML następujący fragment:

```html
<div class="produkt3">
    <section>
        <article>
            <p class="promocja3">Telewizor</p>
        </article>
    </section>
</div>
```

Zapisz plik i odśwież stronę w przeglądarce.

**Odpowiedz na pytania:**

- Jaki kolor otrzymał telewizor?
- Czy element z klasą `promocja3` znajduje się bezpośrednio wewnątrz elementu z klasą `produkt3`?
- Czy selektor potomka działa również przy wielopoziomowym zagnieżdżeniu elementów?
- Czy pomiędzy elementami mogą znajdować się inne znaczniki HTML?

### Część 4. Zmiana kolejności reguł w CSS

Nie zmieniaj kodu HTML.

Przenieś regułę:

```css
.produkt3 .promocja3 {
    color: green;
}
```

na początek trzeciej grupy stylów, aby otrzymać następujący kod:

```css
.produkt3 .promocja3 {
    color: green;
}

.produkt3 {
    color: red;
}

.promocja3 {
    color: purple;
}

.produkt_dnia3 {
    color: orange;
}

.brak3 {
    color: blue;
}
```

Zapisz plik i odśwież stronę w przeglądarce.

Uzupełnij tabelę:

| **Produkt** | **Kolor przed zmianą CSS** | **Kolor po zmianie CSS** |
| :---------: | :------------------------: | :----------------------: |
| Lenovo      | .......................... | ........................ |
| Monitor 1   | .......................... | ........................ |
| Monitor 2   | .......................... | ........................ |
| Monitor 3   | .......................... | ........................ |
| Myszka      | .......................... | ........................ |
| Klawiatura  | .......................... | ........................ |
| Laptop      | .......................... | ........................ |
| Drukarka    | .......................... | ........................ |
| Tablet      | .......................... | ........................ |
| Telefon     | .......................... | ........................ |
| Skaner      | .......................... | ........................ |
| Telewizor   | .......................... | ........................ |

**Odpowiedz na pytania:**

- Czy kolory produktów uległy zmianie?
- Dlaczego trzeci monitor nadal jest zielony?
- Dlaczego później zapisana reguła `.promocja3` nie nadpisała koloru zielonego trzeciego monitora?
- Który selektor ma większą specyficzność: `.promocja3` czy `.produkt3 .promocja3`?

### Część 5. Porównanie specyficzności selektorów

Uzupełnij tabelę:

| **Selektor CSS**        | **Liczba selektorów klas** | **Specyficzność** |
| :---------------------: | :------------------------: | :---------------: |
| `.produkt3`             | .......................... | ................. |
| `.promocja3`            | .......................... | ................. |
| `.produkt3, .promocja3` | .......................... | ................. |
| `.produkt3 .promocja3`  | .......................... | ................. |

### Część 6. Wnioski

Na podstawie przeprowadzonych doświadczeń uzupełnij poniższe zdania:

1. Spacja pomiędzy selektorami CSS oznacza ................................................
2. Selektor `.produkt3 .promocja3` wybiera elementy posiadające klasę ................................................ znajdujące się wewnątrz elementów posiadających klasę ................................................
3. Element potomny musi / nie musi znajdować się bezpośrednio wewnątrz elementu nadrzędnego.
4. Kolejność zagnieżdżenia elementów HTML ................................................
5. Specyficzność selektora potomka składającego się z dwóch selektorów klas wynosi ................................................
6. Jeżeli selektory mają różną specyficzność i jednakowy priorytet w pozostałych aspektach kaskady, wygrywa selektor ................................................

---

## Zadanie 4. Łączenie selektorów klas CSS – bez spacji (AND)

Dany jest następujący kod HTML:

```html
<h1>Zadanie 4</h1>

<div class="produkt4">lenovo</div>
<div class="produkt4 promocja4">monitor</div>
<div class="promocja4 produkt4">monitor</div>
<div class="produkt4 produkt_dnia4">myszka</div>
<div class="produkt4 brak4">klawiatura</div>

<div class="produkt4">
    <div class="promocja4">monitor</div>
</div>
```

Oraz kod CSS:

```css
.produkt4 {
    color: red;
}

.promocja4 {
    color: purple;
}

.produkt4.promocja4 {
    color: green;
}

.produkt_dnia4 {
    color: orange;
}

.brak4 {
    color: blue;
}
```

### Część 1. Analiza kodu

1. Uruchom stronę w przeglądarce.
2. Zapisz w tabeli kolory poszczególnych produktów.
3. Zwróć szczególną uwagę na kolory trzech monitorów oraz działanie selektorów klas zapisanych bez spacji i przecinka.

| **Produkt** | **Klasy CSS**            | **Kolor tekstu** |
| :---------: | :----------------------: | :--------------: |
| Lenovo      | `produkt4`               | ................ |
| Monitor 1   | `produkt4 promocja4`     | ................ |
| Monitor 2   | `promocja4 produkt4`     | ................ |
| Myszka      | `produkt4 produkt_dnia4` | ................ |
| Klawiatura  | `produkt4 brak4`         | ................ |
| Monitor 3   | Zagnieżdżone elementy `div` | ................ |

**Odpowiedz na pytania:**

- Dlaczego pierwsze dwa monitory są zielone?
- Dlaczego trzeci monitor nie jest zielony?
- Czy kolejność klas w atrybucie `class` w HTML ma znaczenie?
- Czy wystarczy, że element posiada tylko jedną z klas, aby selektor `.produkt4.promocja4` do niego pasował?

### Część 2. Sprawdzenie działania selektorów klas zapisanych bez spacji

Dodaj do kodu HTML następujące elementy:

```html
<div class="produkt4">Laptop</div>

<div class="promocja4">Drukarka</div>

<div class="produkt4 promocja4">Tablet</div>

<div class="promocja4 produkt4">Telefon</div>

<div class="produkt4">
    <div class="promocja4">Skaner</div>
</div>
```

Zapisz plik i odśwież stronę w przeglądarce.

Uzupełnij tabelę:

| **Produkt** | **Kolor tekstu** | Czy pasuje do selektora `.produkt4.promocja4`? |
| :---------: | :--------------: | :---: |
| Laptop      | ................ | TAK / NIE |
| Drukarka    | ................ | TAK / NIE |
| Tablet      | ................ | TAK / NIE |
| Telefon     | ................ | TAK / NIE |
| Skaner      | ................ | TAK / NIE |

**Odpowiedz na pytania:**

- Czy element musi posiadać obie klasy jednocześnie?
- Czy obie klasy muszą znajdować się na tym samym elemencie HTML?
- Dlaczego tablet i telefon mają taki sam kolor?
- Dlaczego skaner nie otrzymał koloru zielonego?
- Co oznacza zapis selektorów klas bez spacji i przecinka?

### Część 3. Zmiana kolejności reguł w CSS

Nie zmieniaj kodu HTML.

Przenieś regułę:

```css
.produkt4.promocja4 {
    color: green;
}
```

na początek czwartej grupy stylów, aby otrzymać następujący kod:

```css
.produkt4.promocja4 {
    color: green;
}

.produkt4 {
    color: red;
}

.promocja4 {
    color: purple;
}

.produkt_dnia4 {
    color: orange;
}

.brak4 {
    color: blue;
}
```

Zapisz plik i odśwież stronę w przeglądarce.

Uzupełnij tabelę:

| **Produkt** | **Kolor przed zmianą CSS** | **Kolor po zmianie CSS** |
| :--------: | :-------------------------: | :--------------: |
| Lenovo     | ........................... | ................ |
| Monitor 1  | ........................... | ................ |
| Monitor 2  | ........................... | ................ |
| Monitor 3  | ........................... | ................ |
| Myszka     | ........................... | ................ |
| Klawiatura | ........................... | ................ |
| Laptop     | ........................... | ................ |
| Drukarka   | ........................... | ................ |
| Tablet     | ........................... | ................ |
| Telefon    | ........................... | ................ |
| Skaner     | ........................... | ................ |

**Odpowiedz na pytania:**

- Czy kolory produktów uległy zmianie?
- Dlaczego pierwsze dwa monitory nadal są zielone?
- Dlaczego później zapisane reguły `.produkt4` i `.promocja4` nie nadpisały koloru zielonego?
- Który selektor posiada większą specyficzność?
- Czy ostatnia reguła CSS zawsze ma pierwszeństwo?

### Część 4. Sprawdzenie specyficzności – dodatkowa klasa

Dodaj do kodu HTML następujący element posiadający trzy klasy:

```html
<div class="produkt4 promocja4 brak4">
    Telewizor
</div>
```

Zapisz plik i odśwież stronę.

**Odpowiedz na pytania:**

- Jaki kolor otrzymał telewizor?
- Dlaczego telewizor nie jest niebieski, mimo że posiada klasę `brak4`?
- Dlaczego reguła `.brak4`, zapisana jako ostatnia w CSS, nie nadpisała koloru?

Następnie dodaj na początku czwartej grupy stylów nową regułę:

```css
.produkt4.promocja4.brak4 {
    color: brown;
}
```

Ponownie zapisz plik i odśwież stronę.

**Odpowiedz na pytania:**

- Jaki kolor otrzymał teraz telewizor?
- Dlaczego nowa reguła nadpisała kolor zielony?
- Czy liczba selektorów klas w jednym selektorze wpływa na jego specyficzność?

### Część 5. Porównanie specyficzności selektorów

Uzupełnij tabelę:

| **Selektor CSS** | **Specyficzność** |
| :--------------: | :---------------: |
| `.produkt4`      | ................ |
| `.promocja4`     | ................ |
| `.brak4`         | ................ |
| `.produkt4, .promocja4`     | ................ |
| `.produkt4 .promocja4`      | ................ |
| `.produkt4.promocja4`       | ................ |
| `.produkt4.promocja4.brak4` | ................ |

### Część 6. Porównanie poznanych selektorów

Uzupełnij tabelę, wpisując TAK lub NIE.

| **Kod HTML**                            | `.produkt4, .promocja4` | `.produkt4 .promocja4` | `.produkt4.promocja4` |
| :------------------------------------:  | :---------------------: | :--------------------: | :-------------------: |
| Element posiada tylko klasę `produkt4`  | ....................... | ...................... | ..................... |
| Element posiada tylko klasę `promocja4` | ....................... | ...................... | ..................... |
| Element posiada obie klasy              | ....................... | ...................... | ..................... |
| Element z klasą `promocja4` znajduje się wewnątrz elementu z klasą `produkt4` | ....................... | ...................... | ..................... |

### Część 7. Wnioski

Na podstawie przeprowadzonych doświadczeń uzupełnij poniższe zdania:

1. Zapis selektorów klas bez spacji i przecinka oznacza ................................................
2. Selektor `.produkt4.promocja4` wybiera elementy, które ................................................
3. Kolejność klas w atrybucie `class` w HTML ................................................
4. Specyficzność selektora składającego się z dwóch połączonych klas wynosi ................................................
5. Specyficzność selektora składającego się z trzech połączonych klas wynosi ................................................
6. Przy jednakowej specyficzności i jednakowym priorytecie wygrywa reguła CSS ................................................
7. Przy różnej specyficzności i jednakowym priorytecie w pozostałych aspektach kaskady wygrywa selektor ................................................
