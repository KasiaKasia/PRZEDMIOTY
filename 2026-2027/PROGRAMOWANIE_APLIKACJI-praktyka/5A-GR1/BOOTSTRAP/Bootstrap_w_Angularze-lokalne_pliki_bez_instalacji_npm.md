# Bootstrap w Angularze – lokalne pliki bez instalacji npm

# SPOSÓB 1
## Krok 1. Pobranie biblioteki Bootstrap

### Pobranie archiwum ZIP (zalecany)

1. Otwórz [oficjalną stronę pobierania Bootstrap 5.3](https://getbootstrap.com/docs/5.3/getting-started/download/#compiled-css-and-js).
2. W sekcji **Compiled CSS and JS** kliknij **Download**.
3. Rozpakuj archiwum ZIP.
4. Odszukaj w rozpakowanym katalogu następujące pliki:

```text
bootstrap-5.3.9-dist/
├── css/
│   └── bootstrap.min.css
└── js/
    └── bootstrap.bundle.min.js
```
 
| Plik | Zastosowanie |
|---|---|
| `bootstrap.min.css` | Klasy CSS, przyciski, formularze, siatka Grid, Flexbox, kolory i odstępy. |
| `bootstrap.bundle.min.js` | Elementy interaktywne: menu rozwijane, modale, akordeony i karuzele. Zawiera również Popper. | 

## Krok 2. Umieszczenie plików w projekcie

W katalogu `src` utwórz folder `assets`, a w nim folder `bootstrap` z podkatalogami `css` i `js`. Skopiuj pobrane pliki zgodnie z poniższą strukturą:

```text
projekt-angular/
├── src/
│   ├── app/
│   ├── assets/
│   │   └── bootstrap/
│   │       ├── css/
│   │       │   └── bootstrap.min.css
│   │       └── js/
│   │           └── bootstrap.bundle.min.js
│   ├── index.html
│   └── styles.css
├── angular.json
└── package.json
```


## Krok 3. Konfiguracja pliku `angular.json`

Otwórz plik `angular.json`. Odszukaj właściwości `styles` i `scripts` w konfiguracji budowania aplikacji:

```text
projects → nazwa_projektu → architect → build → options
```

Przykładowa konfiguracja przed zmianą:

```json
"styles": [
    "src/styles.css"
],
"scripts": []
```

Zmień ją na:

```json
"styles": [
    "src/assets/bootstrap/css/bootstrap.min.css",
    "src/styles.css"
],
"scripts": [
    "src/assets/bootstrap/js/bootstrap.bundle.min.js"
]
```

Jest to fragment istniejącego pliku `angular.json`, a nie jego kompletna zawartość. Zachowaj pozostałe ustawienia projektu oraz poprawną składnię JSON. Jeżeli używasz `styles.scss`, zachowaj tę nazwę zamiast `styles.css`.

Angular dołączy oba pliki globalnie podczas budowania aplikacji. Nie musisz dodawać katalogu `src/assets` do sekcji `assets`, jeśli korzystasz wyłącznie z powyższych wpisów `styles` i `scripts`.

Własny plik stylów umieszczamy po Bootstrapie, aby przy takiej samej specyficzności selektorów nasze późniejsze reguły mogły nadpisywać wcześniejsze style.



## Sprawdzenie działania stylów CSS

W pliku `src/app/app.html` (lub `app.component.html` w starszych projektach) umieść poniższy kod:

```html
<div class="container mt-4">
    <h1 class="text-primary text-center">Bootstrap w Angularze</h1>

    <div class="alert alert-success">
        Bootstrap działa lokalnie!
    </div>

    <button class="btn btn-primary">Dodaj</button>
    <button class="btn btn-success">Zapisz</button>
    <button class="btn btn-danger">Usuń</button>
</div>
```

Jeżeli nagłówek jest niebieski, komunikat ma jasnozielone tło, a przyciski są kolorowe, style Bootstrap zostały dołączone prawidłowo.

## Sprawdzenie działania JavaScript – rozwijane menu

Dodaj do szablonu komponentu:

```html
<div class="container mt-4">
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
            Wybierz przedmiot
        </button>

        <ul class="dropdown-menu">
            <li><button class="dropdown-item" type="button">Informatyka</button></li>
            <li><button class="dropdown-item" type="button">Matematyka</button></li>
            <li><button class="dropdown-item" type="button">Programowanie</button></li>
        </ul>
    </div>
</div>
```

Kliknij przycisk. Jeśli menu się rozwija, plik JavaScript Bootstrap działa prawidłowo.



### Krok 3. Ponowne uruchomienie aplikacji

Jeśli serwer Angular jest uruchomiony, zatrzymaj go skrótem **Ctrl + C**. Następnie w terminalu wpisz:

```bash
ng serve
```

Otwórz [http://localhost:4200](http://localhost:4200).

# SPOSÓB 2 – katalog `public` i plik `index.html`

Jest to alternatywna metoda, szczególnie wygodna w nowszych projektach Angular. Wybierz ją zamiast metody I, a nie równocześnie z nią.

## Krok 1. Umieszczenie plików w katalogu `public`

```text
projekt-angular/
├── public/
│   └── bootstrap/
│       ├── css/
│       │   └── bootstrap.min.css
│       └── js/
│           └── bootstrap.bundle.min.js
├── src/
│   ├── app/
│   ├── index.html
│   └── styles.css
└── angular.json
```

### Krok 2. Sprawdzenie konfiguracji `angular.json`

W sekcji `build.options` sprawdzasz czy jest udostępniony katalog: `public`:

```json
"assets": [
    {
        "glob": "**/*",
        "input": "public"
    }
]
```

Jeżeli wpis już istnieje, nie trzeba go dodawać ponownie. Nie usuwaj innych potrzebnych wpisów w tablicy `assets`.

### Krok 3. Podłączenie plików w `src/index.html`

Dodaj znacznik `link` w sekcji `head` i znacznik `script` na końcu sekcji `body`:

```html
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <title>Angular Bootstrap</title>
    <base href="/">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <app-root></app-root>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

Zachowaj istniejący selektor głównego komponentu, jeżeli jest inny niż `app-root`, oraz pozostałe potrzebne elementy pliku.

**Uwaga:** w adresach `href` i `src` nie wpisujemy `public/`. Angular udostępnia zawartość tego katalogu jako pliki statyczne w katalogu głównym aplikacji.

W tej metodzie nie dodajemy plików Bootstrap do sekcji `styles` ani `scripts` w `angular.json`.

### Krok 4. Uruchomienie aplikacji

```bash
ng serve
```

## 5. Sprawdzenie działania stylów CSS

W pliku `src/app/app.html` (lub `app.component.html` w starszych projektach) umieść poniższy kod:

```html
<div class="container mt-4">
    <h1 class="text-primary text-center">Bootstrap w Angularze</h1>

    <div class="alert alert-success">
        Bootstrap działa lokalnie!
    </div>

    <button class="btn btn-primary">Dodaj</button>
    <button class="btn btn-success">Zapisz</button>
    <button class="btn btn-danger">Usuń</button>
</div>
```

Jeżeli nagłówek jest niebieski, komunikat ma jasnozielone tło, a przyciski są kolorowe, style Bootstrap zostały dołączone prawidłowo.

## 6. Sprawdzenie działania JavaScript – rozwijane menu

Dodaj do szablonu komponentu:

```html
<div class="container mt-4">
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
            Wybierz przedmiot
        </button>

        <ul class="dropdown-menu">
            <li><button class="dropdown-item" type="button">Informatyka</button></li>
            <li><button class="dropdown-item" type="button">Matematyka</button></li>
            <li><button class="dropdown-item" type="button">Programowanie</button></li>
        </ul>
    </div>
</div>
```

Kliknij przycisk. Jeśli menu się rozwija, plik JavaScript Bootstrap działa prawidłowo.

## 7. Porównanie metod

| Cecha | Metoda I – `src/assets` | Metoda II – `public` |
|---|---|---|
| Instalacja Bootstrap przez npm | Nie | Nie |
| Zmiana `styles` i `scripts` w `angular.json` | Tak | Nie |
| Zmiana `index.html` | Nie | Tak |
| Dostępność klas w całej aplikacji | Tak | Tak |
| Działanie bez dostępu do Internetu | Tak | Tak |
| Obsługa komponentów standalone | Tak | Tak |

## 8. Najważniejsze informacje

- Nie wykonujemy polecenia `npm install bootstrap`.
- Nie musimy importować Bootstrap do każdego komponentu ani dodawać go do `imports` w `@Component`.
- Wybieramy tylko jedną metodę podłączenia plików.
- Jeżeli potrzebujemy jedynie klas CSS, wystarczy plik `bootstrap.min.css`.
- Do komponentów interaktywnych używamy również `bootstrap.bundle.min.js`.
- Po pobraniu plików Bootstrap nie wymaga Internetu. Pozostałe zależności projektu Angular muszą być wcześniej dostępne lokalnie.
- Jeśli Bootstrap nie działa, sprawdź nazwy plików, ścieżki, konfigurację projektu oraz błędy w konsoli przeglądarki. Po zmianie `angular.json` uruchom ponownie `ng serve`.

## 9. Dokumentacja i źródła

- [Bootstrap 5.3 – pobieranie plików](https://getbootstrap.com/docs/5.3/getting-started/download/)
- [Bootstrap 5.3 – zawartość pakietu](https://getbootstrap.com/docs/5.3/getting-started/contents/)
- [Angular – konfiguracja angular.json](https://angular.dev/reference/configs/workspace-config)
- [Angular – struktura projektu](https://angular.dev/reference/configs/file-structure)
- [Bootstrap – przyciski](https://getbootstrap.com/docs/5.3/components/buttons/)
- [Bootstrap – rozwijane menu](https://getbootstrap.com/docs/5.3/components/dropdowns/)
