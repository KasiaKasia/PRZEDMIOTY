# ANGULAR
Angular to framework do tworzenia nowoczesnych aplikacji internetowych, rozwijany przez Google.

Najczęściej wykorzystuje się go do budowy aplikacji typu SPA (Single Page Application), czyli takich, które działają dynamicznie bez przeładowywania całej strony.

**Angular opiera się głównie na:**

1. **TypeScript** – języku programowania będącym rozszerzeniem JavaScript.
2. **Komponentach** – podstawowych elementach budujących interfejs aplikacji.
3. **Szablonach HTML** – definiujących strukturę i wygląd widoku komponentu.
4. **Stylach CSS/SCSS** – służących do formatowania wyglądu aplikacji.
5. **Dyrektywach** – umożliwiających modyfikowanie zachowania i wyglądu elementów HTML.
6. **Routingu** – odpowiedzialnym za nawigację pomiędzy widokami aplikacji.
7. **Formularzach** – umożliwiających pobieranie i walidowanie danych wprowadzanych przez użytkownika.
8. **Serwisach i wstrzykiwaniu zależności (Dependency Injection)** – pozwalających wydzielać wspólną logikę i udostępniać ją komponentom.
9. **RxJS** – bibliotece służącej do programowania reaktywnego i obsługi strumieni danych.
10. **Signals** – mechanizmie reaktywności służącym do przechowywania i automatycznego śledzenia zmian stanu.
11. **HTTP Client** – mechanizmie komunikacji z serwerem i zewnętrznymi API za pomocą protokołu HTTP.
12. **Renderowaniu po stronie serwera i renderowaniu hybrydowym (SSR / hybrid rendering)** – umożliwiającym generowanie części lub całości strony po stronie serwera.
13. **Testowaniu** – narzędziach umożliwiających sprawdzanie poprawności działania komponentów, serwisów i innych elementów aplikacji.
14. **Angular Aria** – narzędziach wspierających tworzenie dostępnych komponentów zgodnych z zasadami dostępności.
15. **Internacjonalizacji (i18n)** – mechanizmach umożliwiających tworzenie aplikacji obsługujących wiele języków i regionów.
16. **Animacjach** – mechanizmach umożliwiających tworzenie efektów przejść i animowania elementów interfejsu.
17. **Drag and Drop (przeciągnij i upuść)** – funkcjonalności pozwalającej użytkownikowi przeciągać i przenosić elementy interfejsu.



## Tworzenie pierwszego projektu w Angular 

## Instalacja niezbędnych środowisk
### Instalacja Node.js
1. Pobrać z strony https://nodejs.org/en/download
2. Instalcja
3. Po instalacji Node.js możesz sprawdzić wersję:

    - `node -v`
    - `npm -v`

### Istalacja Angular 

1. Wykonanie polecenia:

    - `npm install -g @angular/cli`
1. 1. Sprawdzenie wersji zainstalowanego Angular wykonuje się poleceniem
    `ng version`

### Tworzenie projektu

1. Wykonaj polecenia:

    - `ng new moj-projekt`
    - `cd moj-projekt`
    - `ng serve -o` Opcja --open automatycznie otwiera aplikację w przeglądarce pod adresem:
        `http://localhost:4200`

1. 1. Możesz też od razu ustawić np. routing i SCSS:
        - `ng new moj-projekt --routing --style=scss`   

### Przydatne polecenia:

Link: https://angular.dev/cli/generate?utm_source=chatgpt.com


```text
ng generate component nazwa
ng generate service nazwa
ng generate directive nazwa
ng generate pipe nazwa
ng generate guard nazwa
ng generate interceptor nazwa
ng generate interface nazwa
ng generate class nazwa
ng generate enum nazwa
ng generate module nazwa
```

## Architektura projektu:

Podział projektu Angular na moduły w klasycznym podejściu z NgModule warto grupować je **według funkcjonalności aplikacji**, a nie np. "wszystkie komponenty razem".

Przykładowy projekt sklepu można podzielić tak:

```text
src/app/

├── core/
│   └── core.module.ts
│
├── shared/
│   └── shared.module.ts
│
├── auth/
│   └── auth.module.ts
│
├── users/
│   └── users.module.ts
│
├── products/
│   └── products.module.ts
│
├── orders/
│   └── orders.module.ts
│
├── admin/
│   └── admin.module.ts
│
└── app.module.ts
```


**1. CoreModule**

Tutaj umieszczamy **elementy używane globalnie w całej aplikacji**, zwykle tworzone tylko raz.

Na przykład:
```text
CoreModule
├── serwisy
├── interceptory
├── guardy
├── obsługa autoryzacji
└── konfiguracja aplikacji
```
Polecenie do tworzenia modułu core:

`ng g m core`

**2. SharedModule**

Tutaj umieszczamy rzeczy **wielokrotnego użytku, wykorzystywane przez różne części aplikacji**.

Na przykład:
```text
SharedModule
├── ButtonComponent
├── LoaderComponent
├── ModalComponent
├── dyrektywy
├── pipe
└── wspólne komponenty
```
Polecenie do tworzenia modułu shared:

`ng g m shared`

Przykładowa struktura:
```text
shared/
├── components/
│   ├── loader/
│   └── button/
├── directives/
├── pipes/
└── shared.module.ts
```

**3. Moduły funkcjonalne — Feature Modules**

Tworzone, aby spełniały funkcję aplikacji. Zgodnie z założeniami projektu.

Każdy większy obszar aplikacji dostaje własny moduł.

Na przykład dla aplikacji sklep, należy utworzyć moduły:

- ProductsModule
- UsersModule
- OrdersModule
- CartModule
- AuthModule
- AdminModule

Polecenie do tworzenia modułów :
```JS
ng g m products
ng g m projects --routing
ng g m users
ng g m orders
ng g m auth
```

**4. AuthModule**

**Moduł związany z logowaniem i rejestracją**.
```text
auth/
├── login/
├── register/
├── forgot-password/
└── auth.module.ts
```
Polecenie do tworzenia modułów:
```JS
ng g m auth
ng g c auth/login
ng g c auth/register

ng g c auth/register --standalone=true
ng g c clients/clients-list --standalone=false --module=clients
```

**5. ProductsModule**

Dla przykładowego modułu `ProductsModule` umieszczamy w nim komponenty:

```text
products/
├── product-list/
├── product-details/
├── product-form/
└── products.module.ts
```

Polecenie do tworzenia modułu products:

`ng g m products`

Polecenia do tworzenia komponentów:

```JS
ng g c products/product-list
ng g c products/product-details
ng g c products/product-form
```

**6. UsersModule**

Moduł UsersModule przykładowo powinien zawierać komponenty dla obsługi użytkowników. W związku z tym takie mogą być komponenty: 

```text
users/
├── user-list/
├── user-details/
├── user-form/
└── users.module.ts
```

**7. AdminModule**

Jeżeli aplikacja posiada panel administratora:

```text
admin/
├── dashboard/
├── users/
├── settings/
└── admin.module.ts
```

**8. Moduły routingu**

Przy większych modułach można również wydzielić moduł routing.

Na przykład:

```text
products/
├── product-list/
├── product-details/
├── products.module.ts
└── products-routing.module.ts
```

Polecenie do tworzenia modułu z routingiem:

`ng g m products --routing`

Wtedy Angular utworzy:

- `products.module.ts`
- `products-routing.module.ts`

## standalone: true - Komponenty samodzielne

Od wersji Angular 17 `standalone: true` jest defaultową wartością, a wiej jej brak oznacza oznacza wartość: `standalone: true`

```TS
import { Component } from '@angular/core';

@Component({
  selector: 'app-projects-list',
  imports: [],
  templateUrl: './projects-list.html',
  styleUrl: './projects-list.scss',
})
export class ProjectsList {}
```

Do tablicy `routes` dodaje się komponent w poniższy sposób:

```TS
export const routes: Routes = [
    // ...
    {
        path: 'projekty',
        loadComponent: () =>
            import('./projects/projects-list/projects-list')
                .then(m => m.ProjectsList)
    }
    // ...
]    
```
komponent `standalone: true` jest samodzielny. Nie trzeba tworzyć modułu i deklarować go w tablicy `declarations`. lazy loading jest szybszy bo nie ładuje całego modułu tylko komponet.


## `standalone: false` 

**Przy `standalone: false` należy pamiętać o usunieciu tablicy `imports: [],`.**
Problemem jest samo istnienie właściwości imports w komponencie, który ma `standalone: false`. **Tablica imports jest przeznaczona tylko dla komponentów `standalone: true`**, wiec nie ważne czy napiszesz tak `imports: [FormsModule, RouterLink]` czy tak: `imports: []` lub `imports: [CommonModule]` wW każdym przypadku dla `standalone: false` dostaniesz błąd, bo imports w `@Component` jest przeznaczone tylko dla komponentów standalone.

```TS
import { Component } from '@angular/core';

@Component({
  selector: 'app-projects2-list',
  standalone: false, 
  templateUrl: './projects2-list.html',
  styleUrl: './projects2-list.scss',
})
export class Projects2List {}
```

W tablicy `routes` nalezy dodać moduł w którym jest komponent `standalone: false,`

```TS
import { Routes } from '@angular/router';
import { Start } from './start/start';

export const routes: Routes = [
    {
        path: '',
        component: Start
    },
    {
        path: 'projekty',
        loadComponent: () =>
            import('./projects/projects-list/projects-list')
                .then(m => m.ProjectsList)
    },
    {
        path: 'projekty2',
        loadChildren: () =>
            import('./projects2/projects2-module')
                .then(m => m.Projects2Module)
    } 
];
```

Tu ustaliśmy trasę dla modułu, ale jeszcze nie mamy trasy dla komponentu  `standalone: false,`, należy to uzupełnić w następujący sposób:


```TS
import { NgModule } from '@angular/core';
import { Projects2List } from './projects2-list/projects2-list';
import { RouterModule } from '@angular/router';

@NgModule({
  declarations: [
    Projects2List
  ],

  imports: [

    RouterModule.forChild([
      {
        path: '',
        component: Projects2List
      }
    ])
  ],
})
export class Projects2Module {}
```

## loadChildren 

`loadChildren` w routingu Angulara służy do **leniwego ładowania zestawu tras albo modułu**. Wskazuje na większą część aplikacji, używana do tworzenia większej ilości tras routing

Polecenie tworzy moduł z plikiem dla trasy:

`ng g m client  --routing`

Polecenia do tworzenia komponentów w module:

- `ng g c client/client-add`

- `ng g c client/client-list`

W module dla tablicy tras `routes` dodajemy ścieżki. Plik `ClientRoutingModule` routingu pozostaje czytelny,

```TS
import { NgModule } from '@angular/core';
import { RouterModule, Routes } from '@angular/router';
import { ClientList } from './client-list/client-list';
import { ClientAdd } from './client-add/client-add';

const routes: Routes = [
    {
    path: '',
    component: ClientList
  },
  {
    path: 'dodaj',
    component: ClientAdd
  },
];

@NgModule({
  imports: [RouterModule.forChild(routes)],
  exports: [RouterModule],
})
export class ClientRoutingModule {}
```

Wyświetlnie linków:
```HTML
<nav>
  <a routerLink="/">Start</a>
  <a routerLink="/projekty">Lista projektów</a> 
  <a routerLink="/klienci">Klienci</a> 
  <a routerLink="/klienci/dodaj">Dodaj klienta</a> 
  <a routerLink="/profil">Profil</a>
</nav>
```
Dodanie do `app.routes.ts` naszego modułu:

```TS
import { Routes } from '@angular/router';
import { Start } from './start/start';

export const routes: Routes = [
    {
        path: '',
        component: Start
    },
    {
        path: 'projekty',
        loadComponent: () =>
            import('./projects/projects-list/projects-list')
                .then(m => m.ProjectsList)
    }, 

    {
        path: 'klienci',
        loadChildren: () =>
            import('./clients/clients-module')
                .then(m => m.ClientsModule)
    }, 
];
```

## loadComponent

`loadComponent` w Angularze **służy do leniwego ładowania pojedynczego komponentu standalone**.
```TS
import { Routes } from '@angular/router';
import { Start } from './start/start';

export const routes: Routes = [
    {
        path: '',
        component: Start
    },
    {
        path: 'projekty',
        loadComponent: () =>
            import('./projects/projects-list/projects-list')
                .then(m => m.ProjectsList)
    }, 
 
];
```
W widoku umieszczmy link do komponentu:

`<a routerLink="/projekty">Lista projektów</a>`

Przydatny gdy mamy tylko mało komponentów do prezentacji 



## **W Angularze wyróżniamy dwa podstawowe rodzaje formularzy:**
**1. Formularze sterowane szablonem (Template-driven Forms)**

- Wykorzystują moduł FormsModule.

- Formularz tworzymy głównie w pliku HTML.

- Do powiązania danych używamy [(ngModel)].

- Do zarządzania całym formularzem wykorzystujemy dyrektywę NgForm.

- Walidację możemy definiować za pomocą atrybutów HTML, np. required, minlength, email.

**Przykład:**

```HTML
<form #formularz="ngForm">
    <input
        type="text"
        name="imie"
        [(ngModel)]="imie"
        required
    />
</form>
```


**2. Formularze reaktywne (Reactive Forms)**

- Wykorzystują moduł ReactiveFormsModule.

- Formularz definiujemy głównie w pliku TypeScript.

- Do tworzenia formularzy używamy FormGroup, FormControl i FormArray.

- Walidację definiujemy najczęściej w TypeScript za pomocą Validators.

- Zapewniają większą kontrolę nad formularzem i dobrze sprawdzają się w rozbudowanych aplikacjach.

**Przykład TypeScript:**

```TS
import { FormControl, FormGroup, Validators } from '@angular/forms';

formularz = new FormGroup({
    imie: new FormControl('', Validators.required)
});
```

HTML:
```HTML
<form [formGroup]="formularz">
    <input type="text" formControlName="imie" />
</form>
```


## **Rodzaje dyrektyw**
**W Angularze wyróżniamy:**
1. **Dyrektywy strukturalne** – zmieniają strukturę HTML, np. *ngIf, *ngFor.
2. **Dyrektywy atrybutowe** – zmieniają wygląd lub zachowanie elementów, np. ngClass, ngStyle, ngModel.
3. **Komponenty** – specjalny rodzaj dyrektywy, który posiada własny szablon HTML.


## Dekoratory
                          Komponent rodzica
              Przechowuje imię ucznia i odbiera zdarzenie


    @Input()                                        @Output()
Rodzic → dziecko                                Dziecko → rodzic
 


                          Komponent dziecka
              Wyświetla imię i emituje zdarzenie po kliknięciu


## Krok po kroku dekorator @Input

wykonaj polecenie 

```JS
ng g c rodzic
ng g c dziecko
```






## Service i wstrzykiwanie zależności (Dependency Injection – DI) 

**Wstrzykiwanie zależności (Dependency Injection – DI)** to wzorzec projektowy, **w którym obiekt otrzymuje swoje wymagane zależności (inne obiekty lub usługi) z zewnątrz, zamiast tworzyć je samodzielnie wewnątrz swojego kodu.**

**Serwis** w Angularze to **klasa, która przechowuje logikę lub dane, które mają być używane w różnych komponentach**

Czyli komponenty nie muszą komunikować się bezpośrednio ze sobą. Mogą korzystać z tego samego serwisu.

Polecenie do generowania servisu:

`ng generate service nazwa-serwisu`

lub

`$ ng g s services/projects`

Wygenerowany service:

```TS
import { Injectable } from '@angular/core';

@Injectable({
  providedIn: 'root',
})
export class Projects {}
```
 `providedIn: 'root'` - sprawia, że serwis jest dostępny w całej aplikacji przez główny injector Angulara.


 Dodanie interface :

 ```TS
 export interface Project {
  id: number;
  name: string;
  description: string;
  status: string;
}
```
Generowanie danych w service:

```TS
import { Injectable } from '@angular/core';
import { Project } from './interface-projects';


@Injectable({
  providedIn: 'root',
})
export class ProjectsService {

  projects: Project[] = [
    {
      id: 1,
      name: 'Sklep internetowy',
      description: 'Aplikacja do sprzedaży produktów online',
      status: 'Aktywny'
    },
    {
      id: 2,
      name: 'System faktur',
      description: 'Aplikacja do wystawiania i zarządzania fakturami',
      status: 'W trakcie'
    },
    {
      id: 3,
      name: 'Aplikacja OCR',
      description: 'System do odczytywania danych z paragonów',
      status: 'Zakończony'
    }
  ];

}
```
Przekazanie do komponentu serwisu:

```TS
import { Component } from '@angular/core';
import { Project } from '../../services/interface-projects';
import { ProjectsService } from '../../services/projects';

@Component({
  selector: 'app-projects-list',
  standalone: true,
  imports: [],
  templateUrl: './projects-list.html',
  styleUrl: './projects-list.scss',
})
export class ProjectsList {
  projects: Project[];

  constructor(private projectsService: ProjectsService) {
    this.projects = this.projectsService.projects;
  }
}
```

Wyświetlenie danych w komponecie 
```HTML
<p>projects-list works!</p>


<h2>Lista projektów</h2>

@for (project of projects; track project.id) {
  <div>
    <h3>{{ project.name }}</h3>
    <p>{{ project.description }}</p>
    <p>Status: {{ project.status }}</p>
  </div>
}
```



`track` jest bardzo ważny, bo **pozwala Angularowi rozpoznać, który element kolekcji odpowiada któremu elementowi w DOM**.

Masz np.:
```TS
@for (project of projects; track project.id) {
  <p>{{ project.name }}</p>
}
```

Załóżmy, że:

```TS
projects = [
  { id: 1, name: 'Sklep' },
  { id: 2, name: 'OCR' },
  { id: 3, name: 'Faktury' }
];
```
Angular używa wtedy:
**project.id**

```text
jako klucza identyfikującego każdy element:
id 1 → Sklep
id 2 → OCR
id 3 → Faktury
```

Dzięki temu, gdy np. **usuniesz projekt o id: 2, Angular wie dokładnie, który fragment DOM usunąć. Nie musi przebudowywać całej listy**.
**track pomaga Angularowi wykonać minimalną liczbę operacji na DOM**.


`track` jest wymagane w @for, właśnie ze względów wydajnościowych.

Dodatkowo `@for` ma wbudowane zmienne kontekstowe:
- `$count`  → liczba elementów
- `$index`  → indeks aktualnego elementu
- `$first`  → czy pierwszy element
- `$last`   → czy ostatni element
- `$even`   → czy indeks parzysty
- `$odd`   → czy indeks nieparzysty

Przykład:
```TS
@for (
  project of projects;
  track project.id;
  let i = $index,
      first = $first,
      last = $last
) {
  <p>
    {{ i }} - {{ project.name }}

    @if (first) {
      <strong>Pierwszy</strong>
    }

    @if (last) {
      <strong>Ostatni</strong>
    }
  </p>
}
```


## `inject():`

`private projectsService = inject(ProjectsService);`

**pozwala wstrzyknąć zależność bez konstruktora.**

**inject()** ma jeszcze jedną dużą zaletę: można go **używać także poza konstruktorem klasy**, np. w funkcyjnych **guardach**:


## ngModel - WALIDACJA

### Krok po kroku

W komponecie App

```TS
import { Component, signal } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { RouterOutlet } from '@angular/router';

@Component({
  selector: 'app-root',
  imports: [RouterOutlet, FormsModule],
  templateUrl: './app.html',
  styleUrl: './app.css'
})
export class App {
  osoba = {
    imie: '',
    telefon: '',
    wiek: null as number | null,
    email: ''
  };

  zapisz() {
    console.log(this.osoba);
  }
}
```
W szblonie `app.html`

```TS
<label for="imie">Imię:</label>

<input
  type="text"
  id="imie"
  name="imie"
  [(ngModel)]="osoba.imie"
  #imie="ngModel"
  required
  minlength="3"
  maxlength="20"
>

@if (imie.touched && imie.invalid) {

  @if (imie.errors?.['required']) {
    <p>Pole imię jest wymagane.</p>
  }

  @if (imie.errors?.['minlength']) {
    <p>Imię musi zawierać minimum 3 znaki.</p>
  }

  @if (imie.errors?.['maxlength']) { 
    <p>Imię może zawierać maksymalnie 20 znaków.</p>
  }

}
```

`#imie="ngModel"` - Tworzymy zmienną **referencyjną imie, dzięki której mamy dostęp do informacji o stanie i poprawności pola formularza**.

**Właściwość**	  **Znaczenie**

* `imie.valid`	    Pole jest poprawnie uzupełnione
* `imie.invalid`	  Pole zawiera błędy
* `imie.touched`	  Użytkownik wszedł do pola i je opuścił
* `imie.untouched`	Pole nie zostało jeszcze oznaczone jako odwiedzone
* `imie.dirty`	    Użytkownik zmienił wartość pola
* `imie.pristine`	  Użytkownik nie zmienił wartości pola
* `imie.errors`	    Obiekt zawierający błędy walidacji
* `imie.value`	    Aktualna wartość pola


**Zapis:**

`@if (imie.touched && imie.invalid)`

oznacza, że **komunikaty o błędach zostaną wyświetlone dopiero wtedy, gdy użytkownik opuści pole i jego wartość będzie niepoprawna**.

### **Walidacja – czy wprowadzone znaki są cyframi**
**Przykład numeru telefonu, który musi składać się dokładnie z 9 cyfr.**
```HTML
<label for="telefon">Telefon:</label>

<input
  type="text"
  id="telefon"
  name="telefon"
  [(ngModel)]="osoba.telefon"
  #telefon="ngModel"
  required
  pattern="[0-9]{9}"
>
```
```TS
@if (telefon.touched && telefon.invalid) {

  @if (telefon.errors?.['required']) {
    <p>Numer telefonu jest wymagany.</p>
  }

  @if (telefon.errors?.['pattern']) {
    <p>Numer telefonu musi zawierać dokładnie 9 cyfr.</p>
  }

}
```

**pattern wykorzystuje wyrażenia regularne (Regex).**

**Wyrażenie**	                **Znaczenie**

* `[0-9]+`	                    Jedna lub więcej cyfr
* `[0-9]{9}`	                  Dokładnie 9 cyfr
* `[0-9]{3,6}`	                Od 3 do 6 cyfr
* `[A-Za-z]+`	                  Wyłącznie litery alfabetu angielskiego
* `[A-Za-zĄĆĘŁŃÓŚŹŻąćęłńóśźż]+`	Litery, również polskie
* `[A-Za-z0-9]+`	              Litery i cyfry
* `[A-Z]{2}[0-9]{4}`	          Dwie wielkie litery i cztery cyfry


**Sprawdzenie błędów za pomocą `hasError()`**
Istnieje również alternatywny, bardziej czytelny zapis sprawdzania błędów.

**Zamiast:**
```TS
@if (imie.errors?.['required']) {
  <p>Pole jest wymagane.</p>
}
```

**możemy napisać:**
```TS
@if (imie.hasError('required')) {
  <p>Pole jest wymagane.</p>
}
```

**Analogicznie dla pozostałych walidatorów:**
```TS
imie.hasError('required')
imie.hasError('minlength')
imie.hasError('maxlength')
telefon.hasError('pattern')
wiek.hasError('min')
wiek.hasError('max')
email.hasError('email')
```

**Zmiana wyglądu pola w zależności od walidacji – CSS**

Angular automatycznie przypisuje odpowiednie klasy CSS do pól formularza.

```CSS
input.ng-invalid.ng-touched {
    border: 2px solid red;
    background-color: #fff0f0;
}

input.ng-valid.ng-touched {
    border: 2px solid green;
    background-color: #f0fff0;
}

p {
    color: red;
    font-size: 13px;
}

button:disabled {
    background-color: lightgray;
    cursor: not-allowed;
}
```