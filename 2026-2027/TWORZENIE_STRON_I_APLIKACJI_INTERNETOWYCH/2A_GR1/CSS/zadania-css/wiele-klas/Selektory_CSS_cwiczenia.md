# Selektory CSS – zadania praktyczne i analityczne

**Łączna liczba punktów: 40 pkt + 10 pkt za zadanie dodatkowe.**

## Zasady pracy

- Część praktyczna: samodzielnie napisz lub zmodyfikuj kod HTML i CSS zgodnie z poleceniami. Możesz sprawdzić efekt w przeglądarce.
- Część analityczna: przeanalizuj kod i zapisz odpowiedzi samodzielnie, bez uruchamiania kodu w przeglądarce, edytorze lub narzędziach deweloperskich.
- W uzasadnieniach uwzględnij dopasowanie selektorów, ich specyficzność oraz kolejność reguł CSS.

## Zadanie 1. Kolejność klas w HTML a kolejność reguł w CSS (10 pkt)

### Część I – praktyczna (5 pkt)

Dany jest następujący kod HTML:

```html
<div class="produkt1">Lenovo</div>
<div class="produkt1 promocja1">Monitor 1</div>
<div class="promocja1 produkt1">Monitor 2</div>
<div class="produkt1 produkt_dnia1">Myszka</div>
<div class="produkt1 brak1">Klawiatura</div>
```

Oraz kod CSS:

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

**Polecenia:**

1. Zmień wyłącznie kolejność istniejących reguł CSS, aby uzyskać poniższy efekt:

   | Produkt    | Oczekiwany kolor |
   |------------|------------------|
   | Lenovo     | Czerwony         |
   | Monitor 1  | Zielony          |
   | Monitor 2  | Zielony          |
   | Myszka     | Pomarańczowy     |
   | Klawiatura | Niebieski        |

2. Dodaj do kodu HTML element wyświetlający napis „Tablet”, posiadający klasy `produkt1`, `promocja1` oraz `brak1`.
3. Ustaw kolejność reguł CSS w taki sposób, aby tablet był niebieski, a kolory pozostałych produktów nie uległy zmianie.

**Nie wolno:** zmieniać istniejących klas HTML, dodawać nowych reguł CSS ani korzystać z `!important`.

### Część II – analiza kodu (5 pkt)

Przeanalizuj poniższy kod bez uruchamiania go w przeglądarce.

```html
<p class="aktywny wazny">Komunikat 1</p>
<p class="wazny aktywny">Komunikat 2</p>
<p class="aktywny">Komunikat 3</p>
<p class="aktywny wazny pilny">Komunikat 4</p>
```

```css
.pilny {
    color: orange;
}

.aktywny {
    color: blue;
}

.wazny {
    color: red;
}
```

**Polecenia:**

1. Podaj kolor każdego z czterech komunikatów.
2. Uzasadnij, czy pierwsze dwa komunikaty będą miały taki sam kolor.
3. Wyjaśnij, dlaczego posiadanie klasy `pilny` nie musi oznaczać wyświetlenia tekstu w kolorze pomarańczowym.
4. Zapisz nową kolejność reguł CSS, aby czwarty komunikat był pomarańczowy, a pozostałe nie zmieniły kolorów.
5. Wyjaśnij, kiedy kolejność reguł CSS decyduje o zastosowanym stylu.

---

## Zadanie 2. Grupowanie selektorów CSS – przecinek (10 pkt)

### Część I – praktyczna (5 pkt)

Dany jest kod HTML:

```html
<div class="produkt2">Laptop</div>

<div class="promocja2">Drukarka</div>

<div class="produkt2 promocja2">Tablet</div>

<div class="produkt2 brak2">Monitor</div>

<div class="promocja2 brak2">Skaner</div>

<div>Telefon</div>
```

Oraz kod CSS:

```css
.produkt2 {
    color: red;
}

.promocja2 {
    color: purple;
}

.brak2 {
    color: blue;
}
```

**Polecenia:**

1. Dodaj dokładnie jedną regułę CSS, która pozwoli uzyskać poniższy efekt:

   | Produkt   | Oczekiwany wygląd |
   |-----------|-------------------|
   | Laptop    | Zielony           |
   | Drukarka  | Zielony           |
   | Tablet    | Zielony           |
   | Monitor   | Niebieski         |
   | Skaner    | Niebieski         |
   | Telefon   | Bez zmian         |

2. Samodzielnie zdecyduj, w którym miejscu kodu CSS należy umieścić nową regułę.
3. Dodaj do kodu HTML dwa nowe produkty:
   - Telewizor – posiadający tylko jedną klasę i wyświetlany w kolorze zielonym.
   - Klawiatura – posiadającą dwie klasy i wyświetlaną w kolorze niebieskim.

Nie wolno modyfikować istniejących reguł CSS ani dodawać kolejnych reguł.

### Część II – analiza kodu (5 pkt)

Dany jest kod:

```html
<p class="a">Element 1</p>
<p class="b">Element 2</p>
<p class="a b">Element 3</p>
<p class="b c">Element 4</p>
<p class="c">Element 5</p>
<p>Element 6</p>
```

```css
.a, .b {
    color: green;
}

.b {
    color: red;
}

.c {
    color: blue;
}
```

**Polecenia:**

1. Uzupełnij tabelę bez uruchamiania kodu.

   | Element   | Czy pasuje do selektora `.a, .b`? | Ostateczny kolor |
   |-----------|-----------------------------------|-----------------|
   | Element 1 | ................................. | ............... |
   | Element 2 | ............... ................. | ............... |
   | Element 3 | ............... ................. | ............... |
   | Element 4 | ............... ................. | ............... |
   | Element 5 | ............... ................. | ............... |
   | Element 6 | ............... ................. | ............... |

2. Wyjaśnij, dlaczego element może pasować do selektora `.a, .b`, ale nie otrzymać zielonego koloru.
3. Zapisz regułę `.a, .b` w postaci dwóch oddzielnych reguł CSS, zachowując jej działanie.
4. Czy zapisanie dwóch selektorów po przecinku zwiększa ich specyficzność? Uzasadnij odpowiedź.
5. Podaj specyficzność każdego selektora w przedstawionym kodzie CSS.

---

## Zadanie 3. Selektor potomka CSS – spacja (10 pkt)

### Część I – praktyczna (5 pkt)

Dany jest następujący kod HTML:

```html
<div class="produkt3">Laptop</div>

<div class="promocja3">Drukarka</div>

<div class="produkt3 promocja3">Tablet</div>

<div class="produkt3">
    <p class="promocja3">Monitor</p>
</div>

<div class="produkt3">
    <section>
        <article>
            <p class="promocja3">Telewizor</p>
        </article>
    </section>
</div>

<div class="promocja3">
    <p class="produkt3">Skaner</p>
</div>
```

Oraz kod CSS:

```css
/* Tutaj dodaj nową regułę CSS */

.produkt3 {
    color: red;
}

.promocja3 {
    color: purple;
}
```

**Polecenia:**

1. Dodaj dokładnie jedną regułę CSS na początku kodu, która zmieni kolor wyłącznie monitora i telewizora na zielony.
2. Pozostałe produkty mają zachować dotychczasowe kolory.
3. Samodzielnie utwórz fragment kodu HTML wyświetlający napis „Klawiatura” w kolorze zielonym. Wykorzystaj co najmniej trzy poziomy zagnieżdżenia elementów HTML.
4. Utwórz element wyświetlający napis „Telefon”, który będzie posiadał obie klasy, ale nie będzie zielony.

Nie wolno dodawać innych reguł CSS, nowych klas ani identyfikatorów.

### Część II – analiza kodu (5 pkt)

Przeanalizuj poniższy kod bez uruchamiania go w przeglądarce:

```html
<div class="sklep">

    <p class="oferta">Produkt 1</p>

    <section>
        <p class="oferta">Produkt 2</p>
    </section>

    <div>
        <article>
            <p class="oferta">Produkt 3</p>
        </article>
    </div>

</div>

<p class="sklep oferta">Produkt 4</p>

<p class="oferta">Produkt 5</p>
```

```css
.sklep .oferta {
    color: green;
}

.sklep {
    color: red;
}

.oferta {
    color: blue;
}
```

**Polecenia:**

1. Wskaż wszystkie produkty pasujące do selektora `.sklep .oferta`.
2. Podaj ostateczny kolor każdego produktu.
3. Wyjaśnij, dlaczego umieszczenie reguły `.oferta` na końcu kodu CSS nie powoduje zmiany wszystkich produktów na kolor niebieski.
4. Podaj specyficzność selektorów:

   | Selektor                        | Specyficzność    |
   |---------------------------------|------------------|
   | `.sklep`                        | ................ |
   | `.oferta`                       | ................ |
   | `.sklep .oferta`                | ................ |
   | `.sklep, .oferta` – każda gałąź | ................ |

5. Zapisz własny fragment kodu HTML zawierający klasy `sklep` i `oferta`, w którym element z klasą `oferta` nie będzie pasował do selektora `.sklep .oferta`.

---

## Zadanie 4. Łączenie selektorów klas – zapis bez spacji (10 pkt)

### Część I – praktyczna (5 pkt)

Dany jest następujący kod HTML:

```html
<div class="produkt4">Laptop</div>

<div class="promocja4">Drukarka</div>

<div class="produkt4 promocja4">Monitor</div>

<div class="promocja4 produkt4">Tablet</div>

<div class="produkt4 promocja4 brak4">Telewizor</div>

<div class="produkt4">
    <p class="promocja4">Skaner</p>
</div>

<div class="produkt4 brak4">Klawiatura</div>
```

Oraz kod CSS:

```css
/* Tutaj dodaj dwie nowe reguły CSS */

.produkt4 {
    color: red;
}

.promocja4 {
    color: purple;
}

.brak4 {
    color: blue;
}
```

**Polecenia:**

1. Dodaj dokładnie dwie reguły CSS na początku kodu, aby uzyskać następujący efekt:

   | Produkt | Oczekiwany kolor |
   |------------|---------------|
   | Laptop     | Czerwony      |
   | Drukarka   | Fioletowy     |
   | Monitor    | Zielony       |
   | Tablet     | Zielony       |
   | Telewizor  | Brązowy       |
   | Skaner     | Fioletowy     |
   | Klawiatura | Niebieski     |

2. Dodaj do kodu HTML trzy nowe produkty:
   - Telefon – zielony.
   - Głośnik – brązowy.
   - Kamera – niebieska, posiadająca dokładnie dwie klasy.
3. Samodzielnie dobierz klasy nowych elementów, korzystając z istniejących reguł CSS.

Nie wolno zmieniać istniejącego kodu CSS ani dodawać nowych klas i identyfikatorów.

### Część II – analiza kodu (5 pkt)

Dany jest kod HTML:

```html
<p class="a">Element 1</p>

<p class="a b">Element 2</p>

<p class="b a">Element 3</p>

<p class="a b c">Element 4</p>

<div class="a">
    <p class="b">Element 5</p>
    <p class="a b">Element 6</p>
</div>
```

Oraz kod CSS:

```css
.a.b.c {
    color: orange;
}

.a.b {
    color: green;
}

.a .b {
    color: blue;
}

.a, .b {
    color: purple;
}

.c {
    color: red;
}
```

**Polecenia (bez uruchamiania kodu):**

1. Podaj ostateczny kolor każdego elementu.
2. Uzupełnij tabelę, wpisując TAK lub NIE.

   | Element   | `.a, .b` | `.a .b` | `.a.b` | `.a.b.c` |
   |-----------|----------|---------|--------|----------|
   | Element 1 |          |         |        |          |
   | Element 2 |          |         |        |          |
   | Element 3 |          |         |        |          |
   | Element 4 |          |         |        |          |
   | Element 5 |          |         |        |          |
   | Element 6 |          |         |        |          |

3. Wyjaśnij, dlaczego czwarty element nie otrzyma koloru czerwonego, mimo że reguła `.c` znajduje się na końcu kodu CSS.
4. Wyjaśnij, który selektor zadecyduje o kolorze szóstego elementu i dlaczego.
5. Zmień wyłącznie kolejność reguł CSS w taki sposób, aby szósty element był zielony, a pozostałe elementy zachowały swoje kolory.

---

## Zadanie dodatkowe – samodzielne tworzenie kodu (10 pkt)

Dane są trzy reguły CSS:

```css
.produkt, .promocja {
    color: red;
}

.produkt .promocja {
    color: green;
}

.produkt.promocja {
    color: blue;
}
```

**Samodzielnie napisz kod HTML**, który pozwoli uzyskać następujące rezultaty:

| Produkt  | Oczekiwany kolor |
|----------|-----------------------|
| Laptop   | Czerwony              |
| Monitor  | Zielony               |
| Tablet   | Niebieski             |
| Drukarka | Domyślny kolor tekstu |
| Skaner   | Zielony               |
| Telefon  | Niebieski             |

**Dodatkowe wymagania:**

- Laptop posiada dokładnie jedną klasę.
- Tablet i telefon posiadają dokładnie dwie klasy, zapisane w odwrotnej kolejności.
- Skaner znajduje się na co najmniej trzecim poziomie zagnieżdżenia.
- Drukarka nie posiada żadnej klasy.
- Nie wolno modyfikować kodu CSS.

---

## Punktacja

| Zadanie   | Część praktyczna | Część analityczna | Razem |
|-----------|---:|---:|---:|
| Zadanie 1 | 5 | 5 | 10 |
| Zadanie 2 | 5 | 5 | 10 |
| Zadanie 3 | 5 | 5 | 10 |
| Zadanie 4 | 5 | 5 | 10 |
| **Zadania obowiązkowe** | **20** | **20** | **40** |
| Zadanie dodatkowe | 10 | – | 10 |
| **Łącznie z zadaniem dodatkowym** | **30** | **20** | **50** |
