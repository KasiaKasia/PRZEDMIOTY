# Zastosowanie informatyki


------
## **WCAG (Web Content Accessibility Guidelines)**

to **zbiór wytycznych opracowanych przez W3C (World Wide Web Consortium)** mających na celu zapewnienie, że **strony internetowe będą dostępne dla jak najszerszej grupy użytkowników, w tym osób z różnymi rodzajami niepełnosprawności.**

Wytyczne WCAG obejmują m.in. **dostosowanie kolorów, zapewnienie alternatywnych tekstów do obrazów, umożliwienie nawigacji przy użyciu klawiatury oraz poprawę czytelności treści**.

Celem WCAG jest poprawa dostępności sieci dla osób z problemami ze wzrokiem, słuchem, motoryką czy poznawaniem treści. 

Link do dokumentacji WCAG https://www.w3.org/TR/WCAG22/?utm_source=chatgpt.com

### **Poziomy WCAG:**
1. Poziom **A** (**Minimalna** dostępność)
2. Poziom **AA** (**Rekomendowana** dostępność)
3. Poziom **AAA** (**Najwyższa** dostępność)


### **Poziom A (Minimalna dostępność)**

❏ Strona spełnia podstawowe wymagania dostępności.

❏ Jest to najniższy poziom, który usuwa najpoważniejsze bariery.

Przykłady wymagań:
    ❏ Strona powinna być nawigowalna przy użyciu klawiatury.

    ❏ Obrazy muszą mieć alternatywny tekst (alt).

    ❏ Treść nie powinna powodować napadów padaczkowych (np. brak migających elementów).


### **Poziom AA (Rekomendowana dostępność)**

❏ To standardowy poziom wymagany dla instytucji publicznych i większości stron.

❏ Strony na tym poziomie są dostępne dla większej liczby osób.

Przykłady wymagań:

    ❏ Kontrast tekstu względem tła wynosi co najmniej 4.5:1.

    ❏ Strona działa dobrze zarówno na urządzeniach mobilnych, jak i desktopowych.

    ❏ Nagłówki i etykiety są jednoznaczne i pomagają w nawigacji.  

### **Poziom AAA (Najwyższa dostępność)**

❏ Jest to najbardziej rygorystyczny poziom dostępności.

❏ Wymagany w przypadku treści dla osób z dużymi niepełnosprawnościami (np. osoby niewidome, słabowidzące).

Przykłady wymagań:

    ❏ Kontrast tekstu wynosi co najmniej 7:1.

    ❏ Język strony jest prosty i łatwy do zrozumienia.

    ❏ Wszystkie multimedia mają transkrypcje i napisy    

**Tekst zgodny z WCAG 2.2, powinien spełniać zasady:**

Rozmiar tekstu
**14 pt i 18 pt ( Poziom AAA)**

**Przeliczenie 18 pt na px:**
Zgodnie z typowym przelicznikiem ekranowym (96 DPI):

```text
1 pt ≈ 1.333 px
Więc:
14 pt × 1.333 ≈ 19 px
18 pt × 1.333 ≈ 24 px    
```


## **Kontrast** 
Dla Poziomu AAA:

    ● Mały tekst ( < 18 pt **normalny** / < 14 pt **pogrubiony** ) → **≥ 7 : 1**

    ● Duży tekst ( ≥ 18 pt **normalny** / ≥ 14 pt **pogrubiony** ) → **≥ 4,5 : 1**

Link do strony, na której można sprawdzić między innymi kontrast:
https://webaim.org/resources/contrastchecker/

## **Skalowalność i możliwość powiększenia**

❏ Tekst powinien dać się powiększyć do **200% bez utraty treści lub funkcjonalności**. (WCAG **1.4.4 Resize Text, poziom AA**) [Źródło, link: https://www.w3.org/WAI/WCAG22/Understanding/resize-text.html]

❏ Wysokość linii (**line-height**): **co najmniej 1.5x wielkości czcionki**  (WCAG **1.4.12 Text Spacing, poziom AA**)
 
**line-height = font-size x 1.5**  

Dla przykładu:
```text
font-size: 16px;
to
16px × 1.5 = 24px
czyli:

line-height: 24px;
```
❏ **Odstęp między akapitami: co najmniej 2x wielkości czcionki**

❏ **Odstęp między znakami (letter-spacing): co najmniej 0.12x wielkości czcionki**
 
**letter-spacing = font-size x *0.12** [Źródło, link https://www.w3.org/WAI/WCAG21/Understanding/text-spacing.html]

Przykład:
```text
font-size: 20px;
letter-spacing: 2.4px;

bo:
20px × 0.12 = 2.4px
```
❏ **Odstęp między słowami (word-spacing): co najmniej 0.16x wielkości czcionki** [Źródło, link: https://www.w3.org/WAI/WCAG21/Understanding/text-spacing.html]

**word-spacing = font-size x *0.16**

Przykład dla czcionki `20px`:
```text
font-size: 20px;
word-spacing: 3.2px;

bo:
20px × 0.16 = 3.2px
```

### **Struktura i semantyka**

❏ **Nagłówki powinny być logicznie uporządkowane** (np. `<h1>`, `<h2>`, `<h3>` itd.) (1.3.1, Poziom A)

❏ **Etykiety formularzy powinny być jednoznaczne i poprawnie powiązane z polami** (`<label for="id"`) (2.4.6, Poziom AA)

❏ **Linki powinny mieć opisowy tekst** (np. zamiast "kliknij tutaj", użyj "Pobierz raport PDF") (2.4.4, Poziom A)


### **Język i prostota treści**

❏ **Ustaw język strony** (`<html lang="pl"`) (3.1.1, Poziom A)

❏ **Unikaj trudnych słów i żargonu** – jeśli są konieczne, dodaj definicję (3.1.3, Poziom AAA)

❏ **Tekst powinien być zrozumiały dla osób na poziomie edukacyjnym szkoły podstawowej** (3.1.5, Poziom AAA)

### **Unikanie migotania i animacji**

❏ **Tekst i obrazy nie mogą migać częściej niż 3 razy na sekundę** (2.3.1, Poziom A)

❏ **Jeśli tekst jest animowany, użytkownik powinien mieć możliwość zatrzymania animacji** (2.2.2, Poziom A)

### **Dostępność dla czytników ekranu**

❏ **Używaj semantycznego HTML**-a, np. `<p>` dla akapitów, `<ul>` i `<ol>` dla list.

❏ **Zapewnij poprawne znaczniki ARIA dla dynamicznych treści.**

❏ **Zapewnij tekst alternatywny (alt) dla obrazów z tekstem** (1.4.5,Poziom AA).


### **Linki, odsyłacze, przyciski**

❏ **Linki, odsyłacze, przyciski powinny mieć obszar klikalny co najmniej 44x44 px** (Kryterium 2.5.5 (Target Size) – poziom AAA)

**Jeśli nie możesz zwiększyć rozmiaru, dodaj odpowiedni padding lub elementy odstępu dookoła**.

❏ **Linki, odsyłacze muszą być wyraźnie oznaczone, gdy są w fokus** (np. obramowanie, zmiana koloru, podkreślenie).

Przykład:
```CSS
a:focus { outline: 2px solid #000; outline-offset: 4px; }
```

❏ **Dla przycisku jeśli używasz ikony bez tekstu, musi być aria-label**.

Przykład:
```HTML
<button aria-label="Zamknij okno"> <svg>..</svg> </button>
```

### **Nawigacja za pomocą klawiatury:**

❏ **TAB** (idź do przodu),

❏ **Shift + TAB** (idź do tyłu),

❏ **Enter** (wybierz),

❏ **Esc** (wyjdź/zamknij),

❏ **Spacja** (zaznacz/rozwiń w np. pola rozwijane, listy rozwijane),

❏ **strzałki “góra” i “dół”** (przechodzenie po elementach listy rozwijanej),
Wykonanie powyższych punktów uzyskuje się dodając właściwość:
**`tabindex = "0" do np.: div, input, button`**

```HTML
<div tabindex="0">
    Ten element może otrzymać fokus klawiatury
</div>
```
[Źródło, link https://www.w3.org/WAI/WCAG22/Understanding/keyboard.html ]




## 🌐 Sieć komputerowa

**Sieć komputerowa** to system połączonych ze sobą urządzeń, np. komputerów, drukarek, serwerów czy routerów, które umożliwiają wymianę danych i współdzielenie zasobów.

Do współdzielonych zasobów mogą należeć m.in.:

- pliki,
- drukarki,
- dostęp do Internetu,
- aplikacje,
- bazy danych.

Do najważniejszych elementów i technologii sieciowych należą:

- media transmisyjne,
- protokoły komunikacyjne,
- routery,
- przełączniki,
- interfejsy sieciowe.

---

## 📝 Klasyfikacja sieci ze względu na zasięg

**Sieci komputerowe można podzielić ze względu na obszar, jaki obejmują.**

### LAN – Local Area Network

**LAN** to sieć lokalna, ograniczona do niewielkiego obszaru, np.:

- domu,
- biura,
- szkoły,
- jednego budynku,
- kilku sąsiadujących budynków.

### MAN – Metropolitan Area Network

**MAN** to **sieć miejska lub metropolitalna, która obejmuje obszar miasta lub aglomeracji miejskiej**.

### WAN – Wide Area Network

**WAN** to **sieć rozległa, obejmująca bardzo duży obszar geograficzny**, np.:

- kraj,
- kontynent,
- cały świat.

Przykładem globalnej sieci WAN jest **Internet**.

---

## 📝 LAN – Local Area Network

**LAN (Local Area Network)**, czyli **sieć lokalna, to sieć komputerowa łącząca urządzenia na ograniczonym obszarze**, takim jak:

- dom,
- biuro,
- szkoła,
- budynek firmy.

Jej głównym zadaniem jest umożliwienie szybkiej wymiany danych oraz współdzielenia zasobów pomiędzy urządzeniami.

Przykładowe zasoby współdzielone w sieci LAN:

- drukarki,
- pliki,
- serwery,
- dostęp do Internetu.

### Rodzaje sieci LAN

Sieci LAN mogą być:

- **przewodowe** – np. Ethernet,
- **bezprzewodowe** – WLAN,
- **wirtualne** – VLAN, które umożliwiają logiczny podział jednej większej sieci.

### Główne cechy sieci LAN

- **Ograniczony zasięg** – obejmuje niewielki obszar geograficzny, zwykle jeden budynek lub kilka sąsiadujących budynków.
- **Szybka komunikacja** – umożliwia szybki i stabilny przepływ danych pomiędzy urządzeniami.
- **Współdzielenie zasobów** – pozwala wielu użytkownikom korzystać z tych samych drukarek, plików czy dostępu do Internetu.
- **Wysoka przepustowość** – połączenia przewodowe, np. Ethernet, zapewniają wysoką prędkość transmisji i niskie opóźnienia.

---

## 📝 WAN – Wide Area Network

**WAN (Wide Area Network)**, czyli sieć rozległa, to rozbudowana sieć komputerowa łącząca oddalone od siebie lokalizacje.

Może łączyć np.:

- biura firmy,
- oddziały przedsiębiorstwa,
- centra danych,
- sieci lokalne w różnych miastach lub krajach.

Sieci WAN umożliwiają komunikację pomiędzy odległymi sieciami LAN.

Do działania wykorzystują często infrastrukturę operatorów telekomunikacyjnych.

Przykładem największej sieci WAN jest **Internet**.

### Cechy i funkcje sieci WAN

- **Duży zasięg geograficzny** – może obejmować kraj, kontynent lub cały świat.
- **Łączenie mniejszych sieci** – WAN może łączyć sieci LAN i MAN.
- **Wykorzystanie infrastruktury zewnętrznej** – często opiera się na usługach operatorów telekomunikacyjnych.
- **Komunikacja pomiędzy oddziałami firm** – umożliwia wymianę danych między różnymi lokalizacjami przedsiębiorstwa.
- **Podstawa Internetu** – Internet jest największym przykładem sieci WAN.

---

## 📝 MAN – Metropolitan Area Network

**MAN (Metropolitan Area Network)**, czyli sieć metropolitalna lub miejska, to sieć komputerowa obejmująca obszar miasta lub aglomeracji.

Jej zadaniem jest łączenie wielu rozproszonych sieci lokalnych LAN.

Sieci MAN często wykorzystują szybkie połączenia światłowodowe.

Mogą być wykorzystywane przez:

- instytucje rządowe,
- szkoły i uczelnie,
- przedsiębiorstwa,
- operatorów telekomunikacyjnych,
- dostawców usług internetowych.

### Cechy sieci MAN

- **Zasięg** – obejmuje miasto lub aglomerację miejską.
- **Łączenie sieci LAN** – pozwala połączyć wiele lokalnych sieci komputerowych.
- **Technologie** – często wykorzystuje światłowody, ale może również korzystać z technologii radiowych.
- **Duża przepustowość** – umożliwia szybką transmisję danych pomiędzy różnymi lokalizacjami.

### Przykłady zastosowania sieci MAN

- łączenie budynków uczelni znajdujących się w różnych częściach miasta,
- łączenie oddziałów dużej firmy,
- tworzenie infrastruktury inteligentnych miast,
- połączenie sieci różnych instytucji publicznych.

---

### 📌 Podsumowanie

| Typ sieci | Pełna nazwa | Zasięg | Przykład |
|---|---|---|---|
| **LAN** | Local Area Network | dom, biuro, szkoła, budynek | sieć komputerowa w szkole |
| **MAN** | Metropolitan Area Network | miasto lub aglomeracja | sieć łącząca budynki uczelni |
| **WAN** | Wide Area Network | kraj, kontynent, świat | Internet |


# Topologie sieci komputerowych

Topologie sieci komputerowych to sposoby, w jakie urządzenia (komputery, serwery, routery, przełączniki itp.) są fizycznie lub logicznie połączone w sieci. Topologia określa strukturę połączeń między urządzeniami oraz sposób przepływu danych.

Wybór topologii wpływa na wydajność, skalowalność, niezawodność i łatwość zarządzania siecią.

**Topologie dzielimy na:**

- **Fizyczne:** Rzeczywisty układ kabli, urządzeń i połączeń.
- **Logiczne:** Sposób, w jaki dane przepływają w sieci, niezależnie od fizycznego układu (np. sieć może być fizycznie w topologii gwiazdy, ale logicznie w topologii magistrali).

## Główne topologie sieci komputerowych

1. Topologia magistrali (Bus Topology)
2. Topologia gwiazdy (Star Topology)
3. Topologia pierścienia (Ring Topology)
4. Topologia siatki (Mesh Topology)
5. Topologia drzewa (Tree Topology)
6. Topologia hybrydowa (Hybrid Topology)

## 1. Topologia magistrali (Bus Topology)

Wszystkie urządzenia są podłączone do pojedynczego kabla (magistrali), który pełni rolę głównego kanału komunikacyjnego.

**Schemat:**

```text
    [PC 1]      [PC 2]      [PC 3]      [PC 4]
       |           |           |           |
=======+===========+===========+===========+=======
                Magistrala
```

**Jak działa:** Dane wysyłane przez jedno urządzenie są widoczne dla wszystkich urządzeń w sieci, ale tylko odbiorca z pasującym adresem je przetwarza.

**Zalety:**
- Prosta i tania w instalacji (mało kabli).
- Łatwa do wdrożenia w małych sieciach.

**Wady:**
- Awaria magistrali (np. przerwanie kabla) wyłącza całą sieć.
- Kolizje danych przy dużym ruchu (wspólny kanał).
- Trudna do skalowania i diagnozowania błędów.

**Zastosowanie:** Małe sieci LAN, np. w małej bibliotece, gdzie kilka komputerów łączy się z jednym serwerem przechowującym dane o książkach.

## 2. Topologia gwiazdy (Star Topology)

Wszystkie urządzenia są podłączone do centralnego punktu, np. przełącznika (switch) lub koncentratora (hub).

**Schemat:**

```text
            [PC 1]
               |
[PC 2] --- [SWITCH] --- [PC 3]
               |
            [PC 4]
```

**Jak działa:** Dane z jednego urządzenia przechodzą przez centralny punkt do odbiorcy. Przełącznik kieruje dane tylko do docelowego urządzenia.

**Zalety:**
- Łatwa do zarządzania i skalowania (dodanie nowego urządzenia to podłączenie do przełącznika).
- Awaria jednego urządzenia nie wpływa na resztę sieci.
- Lepsza wydajność dzięki unikaniu kolizji (w przełącznikach).

**Wady:**
- Awaria przełącznika zatrzymuje całą sieć.
- Wymaga więcej kabli niż magistrala, co zwiększa koszt.

**Zastosowanie:** Najpopularniejsza topologia w nowoczesnych sieciach LAN.

## 3. Topologia pierścienia (Ring Topology)

Każde urządzenie jest połączone z dokładnie dwoma innymi, tworząc zamknięty pierścień.

**Schemat:**

```text
      [PC 1] -------- [PC 2]
        |                |
        |                |
      [PC 4] -------- [PC 3]
```

**Jak działa:** Dane przesyłane są w jednym kierunku (lub dwóch w podwójnym pierścieniu) od urządzenia do urządzenia, aż dotrą do odbiorcy.

**Zalety:**
- Równomierne obciążenie sieci (brak kolizji w token ring).
- Prosta w przewidywaniu przepływu danych.

**Wady:**
- Awaria jednego urządzenia może przerwać cały pierścień (chyba że użyto podwójnego pierścienia).
- Trudna do rozbudowy (dodanie urządzenia wymaga przerwania pierścienia).

**Zastosowanie:** Starsze sieci, np. Token Ring w IBM. Rzadziej używana dziś, ale może być w małej bibliotece z prostą siecią.

## 4. Topologia siatki (Mesh Topology)

Każde urządzenie jest połączone z wieloma (lub wszystkimi) innymi urządzeniami w sieci (pełna siatka) lub z kilkoma (częściowa siatka).

**Schemat (pełna siatka):**

```text
      [PC 1] -------- [PC 2]
        |  \          /  |
        |    \      /    |
        |      \  /      |
        |      /  \      |
        |    /      \    |
        |  /          \  |
      [PC 3] -------- [PC 4]
```

**Jak działa:** Dane mogą być przesyłane bezpośrednio między urządzeniami, co zwiększa niezawodność.

**Zalety:**
- Bardzo wysoka niezawodność – awaria jednego połączenia nie przerywa komunikacji.
- Duża przepustowość dzięki wielu ścieżkom.

**Wady:**
- Bardzo kosztowna (dużo kabli i konfiguracji).
- Skomplikowana w zarządzaniu przy dużej liczbie urządzeń.

**Zastosowanie:** Sieci o wysokim zapotrzebowaniu na niezawodność.

## 5. Topologia drzewa (Tree Topology)

Hierarchiczna struktura, w której urządzenia są połączone w sposób przypominający drzewo – korzeń (np. główny przełącznik) i gałęzie (podprzełączniki).

**Schemat:**

```text
                [SWITCH GŁÓWNY]
                 /           \
                /             \
          [SWITCH A]       [SWITCH B]
           /     \          /     \
        [PC 1] [PC 2]    [PC 3] [PC 4]
```

**Jak działa:** Kombinacja topologii gwiazdy i magistrali – urządzenia w grupach (gwiazdy) łączą się hierarchicznie.

**Zalety:**
- Łatwa do skalowania (dodawanie nowych gałęzi).
- Dobra dla dużych sieci z podziałem na segmenty.

**Wady:**
- Awaria korzenia (głównego przełącznika) przerywa komunikację w całej sieci.
- Złożona konfiguracja.

**Zastosowanie:** Duże sieci LAN, np. w dużej bibliotece z oddziałami, gdzie każdy oddział ma swoją gwiazdę połączoną z głównym serwerem.

## 6. Topologia hybrydowa (Hybrid Topology)

Kombinacja różnych topologii (np. gwiazda + magistrala lub gwiazda + pierścień).

**Schemat (gwiazdy połączone magistralą):**

```text
       [PC 1]                   [PC 3]
          |                        |
       [SWITCH A]              [SWITCH B]
          |                        |
==========+========================+==========
          |                        |
       [PC 2]                   [PC 4]
                 Magistrala
```

**Jak działa:** Łączy zalety różnych topologii w zależności od potrzeb.

**Zalety:**
- Elastyczność – dostosowana do specyficznych wymagań.
- Możliwość optymalizacji kosztów i niezawodności.

**Wady:**
- Złożona w konfiguracji i zarządzaniu.
- Trudniejsza diagnostyka błędów.

**Zastosowanie:** Średnie i duże organizacje, np. biblioteka z centralnym serwerem i różnymi topologiami w oddziałach.

---
 
# Sieci przewodowe

**Sieć przewodowa** to rodzaj sieci komputerowej, w której urządzenia są połączone za pomocą fizycznych kabli — najczęściej miedzianych (Ethernet) lub światłowodowych (fiber optic).

**Najprościej mówiąc:**

> Sieć przewodowa = połączenie komputerów, drukarek, routerów itp. za pomocą kabli, a nie przez Wi-Fi.

## Główne cechy:

- **Przesył danych:** Dane są transmitowane przez przewodniki, co zapewnia stabilne i szybkie połączenie, zazwyczaj z mniejszą podatnością na zakłócenia niż w sieciach bezprzewodowych.
- **Przykłady zastosowań:** Sieci LAN w domach, biurach, centrach danych czy systemy monitoringu CCTV.

## Przykłady sieci przewodowych

**Ethernet (LAN)** — najczęściej spotykana sieć przewodowa w domach i firmach.

- używa kabli RJ-45 (skrętka),
- prędkości np. 100 Mb/s, 1 Gb/s, 10 Gb/s,
- łączy komputery, routery, switche.

**Światłowód (Fiber Optic)** — sieć zbudowana z kabli światłowodowych.

- bardzo duża prędkość transmisji,
- stosowana w łączach między miastami, serwerowniach lub w nowoczesnych domach (FTTH – Fiber To The Home).

**Połączenia szeregowe / przemysłowe** — np. RS-232, RS-485 — używane w automatyce i systemach przemysłowych.

## Jak działa sieć przewodowa

1. Każde urządzenie ma **kartę sieciową (NIC)**.
2. Kable łączą urządzenia poprzez **switch, router lub hub**.
3. Dane przesyłane są w postaci **sygnałów elektrycznych lub optycznych** przez przewody.
4. Komunikacja odbywa się według określonych **protokołów sieciowych** (np. TCP/IP, Ethernet).

## Zalety sieci przewodowej

- **Szybka transmisja danych** – stabilniejsze połączenie niż Wi-Fi.
- **Niskie opóźnienia (ping)** – ważne np. w grach i serwerach.
- **Bezpieczeństwo** – trudniej podsłuchać połączenie fizyczne.
- **Odporność na zakłócenia radiowe** – nie zależy od zasięgu Wi-Fi.

## Wady sieci przewodowej

- **Trudniejszy montaż** – trzeba prowadzić kable w ścianach lub po podłodze.
- **Mniejsza mobilność** – urządzenia muszą być fizycznie podłączone.
- **Koszty instalacji** – więcej sprzętu (kable, gniazda, przełączniki).

# Sieć bezprzewodowa

**Sieć komputerowa, w której urządzenia łączą się ze sobą bez użycia kabli**, wykorzystując **fale radiowe, podczerwień lub mikrofale** do przesyłania danych.

**Najprościej mówiąc:**

> Sieć bezprzewodowa = połączenie komputerów, telefonów, tabletów i innych urządzeń bez kabli, np. przez Wi-Fi lub Bluetooth.

## Przykłady sieci bezprzewodowych

- **Wi-Fi (WLAN – Wireless Local Area Network)**
  - najpopularniejsza sieć domowa lub biurowa,
  - wykorzystuje fale radiowe (częstotliwości 2,4 GHz i 5 GHz),
  - umożliwia łączenie komputerów, smartfonów i innych urządzeń z routerem bez kabli.
- **Bluetooth**
  - służy do połączenia urządzeń na krótką odległość (np. telefon ↔ słuchawki).
- **Sieć komórkowa (LTE, 5G)**
  - zapewnia dostęp do Internetu przez operatorów sieci komórkowych,
  - obejmuje duże obszary (miasta, regiony).
- **Hotspot Wi-Fi**
  - punkt dostępu umożliwiający innym urządzeniom korzystanie z Internetu bezprzewodowo.

## Jak działa sieć bezprzewodowa

1. Urządzenie (np. laptop, telefon) ma **kartę sieciową Wi-Fi**.
2. Wysyła i odbiera dane przez **antenę**, która komunikuje się z **routerem (punktem dostępowym)**.
3. Router przekazuje dane dalej – np. do Internetu przez kabel (światłowód lub Ethernet).
4. Komunikacja odbywa się wg ustalonych **protokołów sieciowych** (np. 802.11).

## Zalety sieci bezprzewodowej

| Zaleta | Opis |
| --- | --- |
| Mobilność | Można się łączyć z dowolnego miejsca w zasięgu sygnału |
| Brak kabli | Nie trzeba prowadzić przewodów przez ściany |
| Łatwość instalacji | Wystarczy router i urządzenia z Wi-Fi |
| Wiele urządzeń | Może łączyć laptopy, smartfony, drukarki itd. |

## Wady sieci bezprzewodowej

| Wada | Opis |
| --- | --- |
| Mniejsza stabilność | Sygnał może zanikać przez ściany lub zakłócenia |
| Bezpieczeństwo | Łatwiej podsłuchać lub włamać się niż w sieci przewodowej |
| Niższa prędkość | Wolniejsza transmisja niż przez kabel Ethernet |
| Zużycie energii | Urządzenia mobilne szybciej rozładowują baterię |


---

## Polityka bezpieczeństwa w sieci


**Polityka bezpieczeństwa sieci (Network Security Policy) to zbiór zasad, procedur i wytycznych, które określają:**

* jak chronić dane i zasoby sieciowe,
* kto i w jaki sposób może korzystać z sieci,
* jakie działania są dozwolone, a jakie zabronione,
* jak reagować w razie incydentów bezpieczeństwa


Innymi słowy: to **plan działania**, który pomaga organizacji **utrzymać poufność, integralność i dostępność danych** (zasada CIA: Confidentiality, Integrity, Availability).


### **Główne cele polityki bezpieczeństwa**


1. **Poufność (Confidentiality)** – ochrona danych przed nieautoryzowanym dostępem.

👉 np. szyfrowanie, uwierzytelnianie użytkowników.

2.**Integralność (Integrity)** – zapobieganie nieautoryzowanym zmianom danych.

👉 np. sumy kontrolne, kopie zapasowe.

3. **Dostępność (Availability)** – zapewnienie, że dane i usługi są dostępne, gdy są potrzebne.

👉 np. ochrona przed atakami DDoS, redundancja serwerów.


### **Rodzaje polityk bezpieczeństwa w sieci**

1. **Polityka dostępu do sieci (Access Control Policy)**
**Określa, kto może korzystać z sieci i w jakim zakresie.**

🔹 Przykład: pracownicy działu finansowego mają dostęp do serwera księgowego, ale nie do serwera HR.

 
#### Podstawowe mechanizmy kontroli dostępu

![Podstawowe mechanizmy kontroli dostępu](img/kontrola_dostepu.png)

Uwierzytelnianie, autoryzacja i rozliczalność tworzą model **AAA** (**Authentication**, **Authorization**, **Accounting**).

2. **Polityka haseł (Password Policy)**
**Ustala reguły dotyczące złożoności, długości i zmiany haseł.**

🔹 Przykład: hasło musi mieć min. 10 znaków, zawierać litery, cyfry i znaki specjalne, zmiana co 90 dni.

#### Cechy bezpiecznego hasła

![Cechy bezpiecznego hasła](img/cechy_bezpiecznego_hasla.png)

3. **Polityka korzystania z Internetu (Acceptable Use Policy)** 

**Określa, w jaki sposób można korzystać z Internetu w pracy.**

**Cele polityki korzystania z Internetu**
* Ochrona użytkowników przed zagrożeniami internetowymi.
* Ochrona danych osobowych i informacji poufnych.
* Zapobieganie infekcjom złośliwym oprogramowaniem.
* Ograniczenie ryzyka cyberataków.
* Zapobieganie nieautoryzowanemu korzystaniu z zasobów sieciowych.
* Ochrona infrastruktury informatycznej organizacji.
* Kształtowanie odpowiedzialnych zachowań użytkowników Internetu.

🔹 Przykład: zakaz wchodzenia na strony o treści niezgodnej z prawem lub niezwiązanej z pracą.

![Polityka korzystania z Internetu](img/polityka_korzystania_z_internetu.png)

4. **Polityka zapory sieciowej (Firewall Policy)**

**Definiuje, które połączenia są dozwolone, a które blokowane.**

**Cele polityki zapory sieciowej**
* Ochrona sieci wewnętrznej przed nieautoryzowanym dostępem.
* Kontrolowanie ruchu przychodzącego i wychodzącego.
* Blokowanie niebezpiecznych lub niedozwolonych połączeń.
* Ograniczanie dostępu do określonych usług sieciowych.
* Ochrona serwerów i komputerów użytkowników.
* Monitorowanie i rejestrowanie ruchu sieciowego.
* Ograniczanie możliwości rozprzestrzeniania się zagrożeń pomiędzy segmentami sieci.

🔹 Przykład: ruch przychodzący na port 22 (SSH) dozwolony tylko z sieci firmowej.


5. **Polityka aktualizacji i łatania systemów (Patch Management Policy)**

**Określa zasady instalowania poprawek bezpieczeństwa.**		

**Cele polityki aktualizacji**
* Usuwanie luk bezpieczeństwa w oprogramowaniu.
* Ograniczanie ryzyka cyberataków.
* Ochrona przed złośliwym oprogramowaniem.
* Zwiększanie stabilności systemów informatycznych.
* Poprawa wydajności i niezawodności oprogramowania.
* Zapewnienie kompatybilności systemów i aplikacji.
* Ograniczanie ryzyka nieautoryzowanego dostępu do danych.
* Zapewnienie ciągłości działania organizacji.

🔹 Przykład: wszystkie serwery muszą być aktualizowane co najmniej raz w miesiącu.

6. **Polityka tworzenia kopii zapasowych (Backup Policy)**

**Wskazuje, jak i kiedy wykonywać backupy danych.**

🔹 Przykład: codzienna kopia danych na serwer zewnętrzny, przechowywana przez 30 dni.

**Cele polityki tworzenia kopii zapasowych**
* Ochrona danych przed przypadkowym usunięciem.
* Ochrona przed skutkami ataków ransomware.
* Zapewnienie ciągłości działania organizacji.
* Ograniczenie skutków awarii sprzętu i oprogramowania.
* Zapewnienie możliwości odtworzenia systemów informatycznych.
* Ograniczenie strat finansowych wynikających z utraty danych.
* Ochrona przed skutkami pożarów, zalania i kradzieży sprzętu.


7.	**Polityka reagowania na incydenty (Incident Response Policy)**

**Opisuje procedury w razie włamania, ataku lub awarii.**

**Cele polityki reagowania na incydenty**
* Szybkie wykrywanie zagrożeń bezpieczeństwa.
* Ograniczanie skutków cyberataków.
* Zapobieganie rozprzestrzenianiu się złośliwego oprogramowania.
* Ochrona danych osobowych i informacji poufnych.
* Zabezpieczanie dowodów cyfrowych.
* Przywracanie prawidłowego działania systemów.
* Zapewnienie ciągłości działania organizacji.
* Zapobieganie podobnym incydentom w przyszłości.

🔹 Przykład: po wykryciu ataku DDoS administrator odłącza serwer i powiadamia zespół SOC.

 
## Programowanie rozproszone


**Programowanie rozproszone** (ang. Distributed Programming) to **sposób tworzenia oprogramowania, w którym poszczególne części systemu działają na różnych komputerach lub węzłach połączonych za pomocą sieci i współpracują ze sobą, aby wykonać określone zadanie**.

Zamiast wykonywać wszystkie operacje na jednym komputerze, można **rozdzielić je pomiędzy wiele komputerów**.

**Praktyczny przykład – sklep internetowy**
Wyobraźmy sobie sklep internetowy, w którym poszczególne części systemu działają na oddzielnych serwerach.

![Praktyczny przykład – sklep internetowy](img/rozproszone.svg)

Każdy serwer odpowiada za określone zadanie:
* **Serwer 1** – zarządzanie produktami.
* **Serwer 2** – obsługa zamówień.
* **Serwer 3** – obsługa płatności.


### **Cechy programowania rozproszonego**

| **Cecha**	                | **Wyjaśnienie**                                                    |
| ------------------------- | ------------------------------------------------------------------ |
| **Rozproszenie**	        | Poszczególne części systemu działają na różnych komputerach.       |
| **Komunikacja sieciowa**	| Komputery wymieniają między sobą informacje.                       |
| **Współbieżność**	        | Wiele operacji może być wykonywanych jednocześnie.                 |
| **Skalowalność**	        | Można dodawać kolejne serwery w przypadku zwiększonego obciążenia. |
| **Niezależność**	        | Poszczególne części systemu mogą działać niezależnie.              |
| **Odporność na awarie**	  | Odpowiednio zaprojektowany system może nadal częściowo lub całkowicie działać mimo awarii jednego serwera. |



**Przykład programowania rozproszonego w JavaScript**

**Aplikacja frontendowa pobiera dane z API działającego na innym komputerze.**

```JavaScript
fetch("https://jsonplaceholder.typicode.com/users")
    .then(response => response.json())
    .then(data => console.log(data))
    .catch(error => console.log(error));
```

**W tym przypadku:**
- komputer użytkownika wykonuje kod JavaScript;
- zdalny serwer przetwarza żądanie;
- dane są przesyłane przez Internet;
- komputer użytkownika odbiera i przetwarza odpowiedź.
Jest to prosty przykład komunikacji w systemie rozproszonym w architekturze klient–serwer.


**Zalety i wady programowania rozproszonego**
| **Zalety**	                                  | **Wady** |
| --------------------------------------------- | ------------------------------------------------------------------ |
| **Możliwość zwiększenia wydajności**          |	Większa złożoność oprogramowania                                   |
| **Rozłożenie obciążenia**	                    | Problemy z komunikacją sieciową                                    |
| **Możliwość dodawania kolejnych serwerów**	  | Trudniejsze testowanie i debugowanie                               |
| **Możliwość zwiększenia dostępności systemu** | Problemy z synchronizacją danych                                   |
| **Niezależne rozwijanie części systemu**      |	Więcej zagrożeń związanych z bezpieczeństwem                       |


### **Rodzaje (modele) programowania rozproszonego**
Systemy rozproszone można **podzielić na kilka podstawowych modeli w zależności od sposobu organizacji komputerów, podziału zadań oraz komunikacji między poszczególnymi elementami systemu**.


#### 1. Model klient–serwer (Client–Server)
W tym modelu **klient wysyła żądanie do serwera, a serwer przetwarza je i zwraca odpowiedź**.

![Model klient–serwer (Client–Server)](img/k-s.svg)

**Cechy charakterystyczne:**
* Klient inicjuje komunikację.
* Serwer obsługuje żądania klientów.
* Jeden serwer może obsługiwać wielu klientów.
* Klient i serwer pełnią różne funkcje.

Przykłady zastosowania: strony internetowe, aplikacje Angular lub React komunikujące się z REST API, poczta elektroniczna.

#### **2. Model równorzędny (Peer-to-Peer – P2P)**
W tym modelu **komputery mają równorzędne role. Każdy komputer może jednocześnie pełnić funkcję klienta i serwera**, udostępniając oraz pobierając zasoby.

![Model równorzędny (Peer-to-Peer – P2P)](img/p2p.svg)

**Cechy charakterystyczne:**
* Brak konieczności istnienia centralnego serwera obsługującego wszystkie operacje.
* Komputery mają równorzędne role.
* Każdy węzeł może udostępniać i pobierać dane.
* Obciążenie może być rozłożone pomiędzy uczestników sieci.

Przykłady zastosowania: BitTorrent, rozproszone udostępnianie plików, sieci blockchain.

#### **3. Model wielowarstwowy (Multi-Tier Architecture)**
W tym modelu aplikacja jest **podzielona na kilka warstw odpowiedzialnych za różne zadania**.

Najpopularniejszym przykładem jest architektura trójwarstwowa (Three-Tier Architecture).

![Model wielowarstwowy (Multi-Tier Architecture)](img/a-3w.svg)

System staje się rozproszony, gdy poszczególne warstwy działają na niezależnych węzłach i komunikują się przez sieć.

Przykłady zastosowania: sklepy internetowe, dzienniki elektroniczne, systemy bankowe.

#### **4. Model mikroserwisowy (Microservices Architecture)**
Aplikacja jest podzielona na mniejsze, niezależne usługi, z których każda odpowiada za określoną funkcjonalność.

![Model mikroserwisowy (Microservices Architecture)](img/m-s.svg)

**Cechy charakterystyczne:**
* Każdy mikroserwis odpowiada za określoną funkcjonalność.
* Usługi mogą być niezależnie wdrażane i rozwijane.
* Poszczególne usługi mogą wykorzystywać różne języki programowania.
* Komunikacja odbywa się np. za pomocą REST API, gRPC lub komunikatów.
* Poszczególne mikroserwisy można niezależnie skalować.

Przykłady zastosowania: duże platformy e-commerce, serwisy streamingowe, systemy bankowe.


#### **5. Model oparty na komunikatach (Message-Oriented Architecture)**

Poszczególne części systemu komunikują się **poprzez wysyłanie i odbieranie komunikatów, często za pośrednictwem brokera wiadomości**.

![Model oparty na komunikatach (Message-Oriented Architecture)](img/m-o-a.svg)

**Cechy charakterystyczne:**
* Możliwość komunikacji asynchronicznej.
* Nadawca nie musi czekać na zakończenie przetwarzania przez odbiorcę.
* Komunikaty mogą być przechowywane w kolejce.
* Poszczególne części systemu są luźniej powiązane.

Przykładowe technologie: RabbitMQ, Apache Kafka, ActiveMQ.

Przykład: klient składa zamówienie w sklepie internetowym. System wysyła komunikat, który może zostać odebrany przez usługę magazynową oraz usługę wysyłającą powiadomienia.

#### **6. Model obliczeń rozproszonych (Distributed Computing)**
**Duże zadanie obliczeniowe jest dzielone na mniejsze zadania, które są wykonywane przez różne komputery. Następnie uzyskane wyniki są łączone**

![Model obliczeń rozproszonych (Distributed Computing)](img/d-c.svg)

**Cechy charakterystyczne:**
* Podział dużego zadania na mniejsze części.
* Wykorzystanie mocy obliczeniowej wielu komputerów.
* Możliwość równoległego wykonywania obliczeń.
* Łączenie częściowych wyników.

Przykłady zastosowania: prognozowanie pogody, obliczenia naukowe, przetwarzanie dużych zbiorów danych, renderowanie grafiki 3D.


## Kryptografia


**Kryptografia** to dziedzina nauki i techniki **zajmująca się ochroną informacji poprzez ich szyfrowanie, deszyfrowanie oraz zapewnianie bezpieczeństwa komunikacji i danych**. Pochodzi od greckich słów "kryptos" (ukryty) i "graphein" (pisać), co dosłownie oznacza "tajne pisanie". 

W praktyce kryptografia pozwala na przekształcanie **czytelnych danych** (zwanych tekstem jawnym) **w formę nieczytelną** (tekst zaszyfrowany) za **pomocą algorytmów i kluczy**, a następnie na ich odzyskiwanie tylko przez upoważnione osoby.


Stanowi jeden z podstawowych elementów **cyberbezpieczeństwa**.

### **Główne elementy kryptografii**

* **Szyfrowanie (encryption)**: Proces konwersji danych na formę zaszyfrowaną, aby uniemożliwić nieautoryzowany dostęp.
* **Deszyfrowanie (decryption)**: Odwrotny proces, wymagający klucza do przywrócenia oryginalnej formy danych.
* **Klucze kryptograficzne**: Sekretne wartości używane w algorytmach do szyfrowania i deszyfrowania. Mogą być symetryczne (ten sam klucz do obu procesów) lub asymetryczne (para kluczy: publiczny i prywatny).
* **Algorytmy kryptograficzne**: Matematyczne procedury, np. AES (symetryczny), RSA (asymetryczny) czy SHA (do haszowania).


###  Główne cele kryptografii

| Cel                                     | Znaczenie |
|-----------------------------------------|---------------------------------------------------|
| **Poufność (Confidentiality)**          | Dane mogą odczytać tylko uprawnione osoby.        |
| **Integralność (Integrity)**            | Możliwość wykrycia nieuprawnionej zmiany danych.  |
| **Uwierzytelnianie (Authentication)**   | Potwierdzenie tożsamości użytkownika lub nadawcy. |
| **Niezaprzeczalność (Non-repudiation)** | Możliwość wykazania, kto podpisał określone dane. |

### Podstawowe mechanizmy kryptograficzne

| Mechanizm                       | Charakterystyka                                                    | Przykłady        |
|---------------------------------|--------------------------------------------------------------------|------------------|
| **Szyfrowanie symetryczne**     | Ten sam tajny klucz służy do szyfrowania i deszyfrowania.          | AES, ChaCha20    |
| **Szyfrowanie asymetryczne**    | Wykorzystuje klucz publiczny i prywatny.                           | RSA              |
| **Funkcje skrótu (hashowanie)** | Tworzą skrót danych; nie służą do odzyskiwania oryginalnej treści. | SHA-256, SHA-512 |
| **Podpis cyfrowy**              | Pozwala zweryfikować autentyczność i integralność danych.          | ECDSA, Ed25519   |


### **Zastosowania kryptografii:**

* **Bezpieczeństwo online**: W protokołach jak HTTPS (szyfrowanie stron internetowych), VPN czy end-to-end encryption (E2EE) w komunikatorach (np. Signal, WhatsApp).
* **Ochrona danych**: W bankowości (karty płatnicze, transakcje), medycynie (rekordy pacjentów) czy wojskowości (tajne komunikaty).
* **Blockchain i kryptowaluty**: Podstawa Bitcoin i innych, zapewniająca integralność transakcji.
* **Podpisy cyfrowe**: Weryfikacja autentyczności dokumentów lub oprogramowania.


**Przykład – interaktywny szyfr Cezara**

Wpisz wiadomość i zmień wartość klucza, aby zobaczyć, jak działa prosty algorytm szyfrujący.

![Kryptografia](img/Klucz-przesuniecie_liter.svg)


## Cyberbezpieczeństwo (Cybersecurity)

 
**Cyberbezpieczeństwo (ang. Cybersecurity)** to zbiór zasad, technologii, procesów i działań mających na celu ochronę systemów informatycznych, sieci komputerowych, urządzeń, aplikacji oraz danych przed zagrożeniami cyfrowymi, nieautoryzowanym dostępem, kradzieżą, uszkodzeniem lub utratą informacji.

Głównym **celem cyberbezpieczeństwa jest zapewnienie bezpiecznego funkcjonowania systemów informatycznych** oraz ochrony przechowywanych i przesyłanych danych.

### Podstawowe cele cyberbezpieczeństwa – model CIA

**Model CIA (Confidentiality, Integrity, Availability)** określa trzy podstawowe **filary bezpieczeństwa informacji**.

| Cel              | Nazwa angielska | Znaczenie |
|------------------|-----------------|-----------------------------------------------------------------------------------|
| **Poufność**     | Confidentiality | Dostęp do informacji mają wyłącznie osoby uprawnione.                             |
| **Integralność** | Integrity       | Dane są poprawne i nie zostały zmodyfikowane w sposób nieautoryzowany.            |
| **Dostępność**   | Availability    | Dane i systemy są dostępne dla uprawnionych użytkowników wtedy, gdy są potrzebne. |

### Obszary cyberbezpieczeństwa

| Obszar                   | Opis                                                                    |
|--------------------------|-------------------------------------------------------------------------|
| Bezpieczeństwo sieci     | Ochrona sieci komputerowych przed atakami i nieautoryzowanym dostępem.  |
| Bezpieczeństwo aplikacji | Ochrona aplikacji przed podatnościami i atakami.                        |
| Bezpieczeństwo danych    | Ochrona informacji przed kradzieżą, utratą i nieuprawnioną modyfikacją. |
| Bezpieczeństwo systemów operacyjnych | Zabezpieczanie systemów operacyjnych i ich zasobów.         |
| Bezpieczeństwo chmury    | Ochrona danych, aplikacji i usług działających w chmurze.               |
| Kryptografia             | Ochrona informacji za pomocą metod kryptograficznych, np. szyfrowania.  |
| Zarządzanie dostępem     | Kontrolowanie uprawnień użytkowników do systemów i danych.              |
| Reagowanie na incydenty | Wykrywanie zagrożeń oraz reagowanie na naruszenia bezpieczeństwa.        |

### Przykładowe zagrożenia cyberbezpieczeństwa

| Zagrożenie        | Opis                                                                                          |
|-------------------|-----------------------------------------------------------------------------------------------|
| Malware           | Złośliwe oprogramowanie służące do wyrządzania szkód lub kradzieży danych.                    |
| Wirus komputerowy | Złośliwy program, który dołącza się do innych plików lub programów.                           |
| Phishing          | Próba wyłudzenia danych poprzez podszywanie się pod zaufaną osobę lub instytucję.             |
| Ransomware        | Złośliwe oprogramowanie blokujące dostęp do danych lub szyfrujące je w celu wymuszenia okupu. |
| Spyware           | Oprogramowanie szpiegujące użytkownika.                                                       |
| Trojan            | Złośliwe oprogramowanie podszywające się pod legalny lub użyteczny program.                   |
| Brute Force       | Próba odgadnięcia hasła poprzez sprawdzanie wielu możliwych kombinacji.                       |
| DDoS              | Atak polegający na przeciążeniu usługi dużą liczbą żądań pochodzących z wielu źródeł.         |
| SQL Injection     | Atak wykorzystujący nieprawidłowe przetwarzanie danych wejściowych w zapytaniach SQL.         |
| XSS               | Atak polegający na wstrzyknięciu złośliwego kodu wykonywanego w przeglądarce użytkownika.     |
| Socjotechnika     | Manipulowanie człowiekiem w celu uzyskania informacji lub skłonienia go do określonego działania. |

### Podstawowe metody ochrony

* Stosowanie silnych i unikalnych haseł.
* Korzystanie z menedżerów haseł.
* Stosowanie uwierzytelniania wieloskładnikowego (MFA).
* Regularne aktualizowanie systemów i aplikacji.
* Korzystanie z oprogramowania antywirusowego.
* Stosowanie zapór sieciowych (Firewall).
* Regularne wykonywanie kopii zapasowych (Backup).
* Szyfrowanie danych.
* Korzystanie z bezpiecznych protokołów, np. HTTPS.
* Ograniczanie uprawnień użytkowników.
* Monitorowanie aktywności systemów informatycznych.
* Weryfikowanie danych wprowadzanych przez użytkowników.
* Unikanie podejrzanych wiadomości, linków i załączników.
* Edukowanie użytkowników w zakresie bezpieczeństwa.

### Podstawowe pojęcia związane z cyberbezpieczeństwem

| Pojęcie          | Nazwa angielska   | Znaczenie                                                                           |
|------------------|-------------------|-------------------------------------------------------------------------------------|
| Uwierzytelnianie | Authentication    | Sprawdzanie tożsamości użytkownika.                                                 |
| Autoryzacja      | Authorization     | Określanie uprawnień użytkownika.                                                   |
| Szyfrowanie      | Encryption        | Przekształcanie danych do postaci nieczytelnej dla osób nieuprawnionych.            |
| Deszyfrowanie    | Decryption        | Przywracanie zaszyfrowanych danych do ich pierwotnej postaci.                       |
| Funkcja skrótu   | Hash Function     | Przekształcanie danych wejściowych w skrót o określonej długości.                   |
| Podpis cyfrowy   | Digital Signature | Mechanizm umożliwiający weryfikację autentyczności i integralności danych.          |
| Podatność        | Vulnerability     | Słabość systemu, która może zostać wykorzystana przez zagrożenie.                   |
| Zagrożenie       | Threat            | Potencjalna przyczyna naruszenia bezpieczeństwa.                                    |
| Ryzyko           | Risk              | Możliwość wystąpienia szkody, uwzględniająca prawdopodobieństwo i skutki zdarzenia. |
| Incydent bezpieczeństwa | Security Incident | Zdarzenie naruszające bezpieczeństwo informacji lub systemu.                 |
| Zapora sieciowa  | Firewall          | Mechanizm kontrolujący ruch sieciowy zgodnie z określonymi regułami.                |
| Kopia zapasowa   | Backup            | Kopia danych umożliwiająca ich odzyskanie w przypadku utraty.                       |

 

### **Cyberbezpieczeństwo pozwala:**

* Chronić dane osobowe i informacje poufne.
* Zapobiegać kradzieży tożsamości.
* Ograniczać ryzyko strat finansowych.
* Zapobiegać nieautoryzowanemu dostępowi do systemów.
* Zapewniać ciągłość działania usług informatycznych.
* Chronić infrastrukturę informatyczną przedsiębiorstw.
* Zapewniać bezpieczeństwo komunikacji elektronicznej.
* Zwiększać zaufanie użytkowników do usług cyfrowych.

### Podsumowanie

**Cyberbezpieczeństwo jest dziedziną informatyki zajmującą się ochroną danych, urządzeń, aplikacji, systemów informatycznych oraz sieci komputerowych przed zagrożeniami cyfrowymi.**

Obejmuje zarówno rozwiązania techniczne, jak i działania organizacyjne oraz edukację użytkowników.

Podstawowymi filarami cyberbezpieczeństwa są:

- **Poufność (Confidentiality)**
- **Integralność (Integrity)**
- **Dostępność (Availability)**

Tworzą one model bezpieczeństwa informacji nazywany modelem **CIA**.

#### Zadanie – Sprawdzanie integralności pliku 

1. Utwórz na pulpicie katalog Cyberbezpieczenstwo.
2. Utwórz w nim plik tekstowy wiadomosc.txt.
3. Zapisz w pliku tekst: Informatyka jest ciekawa.
4. Uruchom PowerShell w utworzonym katalogu.
5. Wygeneruj skrót SHA-256 pliku za pomocą polecenia:

   ```powershell
   Get-FileHash wiadomosc.txt -Algorithm SHA256
   ```

6. Utwórz kopię pliku o nazwie kopia.txt.
7. Wygeneruj skrót SHA-256 obu plików.
8. Porównaj otrzymane wartości.


# Zadanie 1 – Sprawdzanie integralności pliku (SHA-256)

## Rozwiązanie  

Wszystkie poniższe polecenia wykonaj w PowerShell w systemie Windows.

### 1. Utworzenie katalogu na pulpicie

```powershell
cd ([Environment]::GetFolderPath("Desktop"))
mkdir Cyberbezpieczenstwo
cd Cyberbezpieczenstwo
```

### 2. Utworzenie pliku tekstowego

```powershell
New-Item wiadomosc.txt -ItemType File
```

### 3. Zapisanie tekstu w pliku

```powershell
Set-Content wiadomosc.txt "Informatyka jest ciekawa."
Get-Content wiadomosc.txt
```

### 4. Wygenerowanie skrótu SHA-256 pliku

```powershell
Get-FileHash wiadomosc.txt -Algorithm SHA256
```

W kolumnie `Hash` zostanie wyświetlony skrót składający się z 64 znaków szesnastkowych (256 bitów).

### 5. Utworzenie kopii pliku

```powershell
Copy-Item wiadomosc.txt kopia.txt
```

### 6. Wygenerowanie i porównanie skrótów obu plików

```powershell
Get-FileHash wiadomosc.txt, kopia.txt -Algorithm SHA256
```

**Wynik:** oba skróty są identyczne, ponieważ pliki mają taką samą zawartość. Różne nazwy plików nie wpływają na skrót.

### 7. Zmiana jednej litery w pliku kopia.txt

```powershell
Set-Content kopia.txt "informatyka jest ciekawa."
```

Wielka litera `I` została zamieniona na małą literę `i`.

### 8. Ponowne wygenerowanie i porównanie skrótów

```powershell
Get-FileHash wiadomosc.txt, kopia.txt -Algorithm SHA256
```

**Wynik:** skróty są różne, ponieważ zawartość kopii została zmieniona.

**Wniosek:** funkcja skrótu SHA-256 pozwala wykrywać zmiany zawartości pliku poprzez porównanie jego skrótu z wcześniej zapisanym, zaufanym skrótem. Jest to przykład weryfikacji integralności danych. Dużą zmianę skrótu po niewielkiej zmianie danych nazywamy efektem lawinowym (ang. Avalanche Effect).
