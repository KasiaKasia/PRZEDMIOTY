import { useState } from 'react';
import type { FormEvent } from 'react';
import './App.css';

function App() {

  // Zmienne przechowujące dane formularza

  const [imie, setImie] = useState('');
  const [nazwisko, setNazwisko] = useState('');
  const [email, setEmail] = useState('');
  const [wiek, setWiek] = useState('');
  const [kurs, setKurs] = useState('');
  const [tryb, setTryb] = useState('Stacjonarny');
  const [regulamin, setRegulamin] = useState(false);

  // Informacje o opuszczeniu pola

  const [imieTouched, setImieTouched] = useState(false);
  const [nazwiskoTouched, setNazwiskoTouched] = useState(false);
  const [emailTouched, setEmailTouched] = useState(false);
  const [wiekTouched, setWiekTouched] = useState(false);
  const [kursTouched, setKursTouched] = useState(false);

  // Informacja o zapisaniu formularza

  const [zapisano, setZapisano] = useState(false);

  // Tablica dostępnych kursów

  const kursy = [
    { id: 1, nazwa: 'Angular' },
    { id: 2, nazwa: 'React' },
    { id: 3, nazwa: 'Python' },
    { id: 4, nazwa: 'Cyberbezpieczeństwo' }
  ];

  // Walidacja imienia

  const imieInvalid =
    imie.trim().length < 3 || imie.length > 20;

  // Walidacja nazwiska

  const nazwiskoInvalid =
    nazwisko.trim().length < 2 || nazwisko.length > 30;

  // Walidacja adresu e-mail

  const emailInvalid =
    !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

  // Walidacja wieku

  const wiekInvalid =
    wiek === '' ||
    !Number.isInteger(Number(wiek)) ||
    Number(wiek) < 18 ||
    Number(wiek) > 65;

  // Walidacja wybranego kursu

  const kursInvalid = kurs === '';

  // Walidacja całego formularza

  const formularzInvalid =
    imieInvalid ||
    nazwiskoInvalid ||
    emailInvalid ||
    wiekInvalid ||
    kursInvalid ||
    !regulamin;

  // Metoda zapisująca formularz

  function zapisz(event: FormEvent<HTMLFormElement>): void {

    event.preventDefault();

    if (formularzInvalid) {
      return;
    }

    console.log({
      imie,
      nazwisko,
      email,
      wiek: Number(wiek),
      kurs,
      tryb,
      regulamin
    });

    setZapisano(true);
  }

  // Metoda czyszcząca formularz

  function wyczysc(): void {

    setImie('');
    setNazwisko('');
    setEmail('');
    setWiek('');
    setKurs('');
    setTryb('Stacjonarny');
    setRegulamin(false);

    setImieTouched(false);
    setNazwiskoTouched(false);
    setEmailTouched(false);
    setWiekTouched(false);
    setKursTouched(false);

    setZapisano(false);
  }

  return (

    <main className="kontener">

      <h2>Rejestracja na kurs informatyczny</h2>

      <form onSubmit={zapisz} noValidate>

        {/* IMIĘ */}

        <label htmlFor="imie">Imię:</label>

        <input
          type="text"
          id="imie"
          name="imie"
          value={imie}
          onChange={(e) => {
            setImie(e.target.value);
            setZapisano(false);
          }}
          onBlur={() => setImieTouched(true)}
          required
          minLength={3}
          maxLength={20}
        />

        <div className="walidacja">

          {imieTouched && imieInvalid && (
            <p>
              {imie.trim() === ''
                ? 'Pole imię jest wymagane.'
                : 'Imię musi zawierać od 3 do 20 znaków.'}
            </p>
          )}

        </div>

        {/* NAZWISKO */}

        <label htmlFor="nazwisko">Nazwisko:</label>

        <input
          type="text"
          id="nazwisko"
          name="nazwisko"
          value={nazwisko}
          onChange={(e) => {
            setNazwisko(e.target.value);
            setZapisano(false);
          }}
          onBlur={() => setNazwiskoTouched(true)}
          required
          minLength={2}
          maxLength={30}
        />

        <div className="walidacja">

          {nazwiskoTouched && nazwiskoInvalid && (
            <p>Nazwisko musi zawierać od 2 do 30 znaków.</p>
          )}

        </div>

        {/* ADRES E-MAIL */}

        <label htmlFor="email">Adres e-mail:</label>

        <input
          type="email"
          id="email"
          name="email"
          value={email}
          onChange={(e) => {
            setEmail(e.target.value);
            setZapisano(false);
          }}
          onBlur={() => setEmailTouched(true)}
          required
        />

        <div className="walidacja">

          {emailTouched && emailInvalid && (
            <p>Wprowadź poprawny adres e-mail.</p>
          )}

        </div>

        {/* WIEK */}

        <label htmlFor="wiek">Wiek:</label>

        <input
          type="number"
          id="wiek"
          name="wiek"
          value={wiek}
          onChange={(e) => {
            setWiek(e.target.value);
            setZapisano(false);
          }}
          onBlur={() => setWiekTouched(true)}
          min={18}
          max={65}
          step={1}
          required
        />

        <div className="walidacja">

          {wiekTouched && wiekInvalid && (
            <p>Wiek musi być liczbą całkowitą od 18 do 65.</p>
          )}

        </div>

        {/* LISTA ROZWIJANA */}

        <label htmlFor="kurs">Wybierz kurs:</label>

        <select
          id="kurs"
          name="kurs"
          value={kurs}
          onChange={(e) => {
            setKurs(e.target.value);
            setZapisano(false);
          }}
          onBlur={() => setKursTouched(true)}
          required
        >

          <option value="">Wybierz kurs</option>

          {kursy.map((element) => (
            <option key={element.id} value={element.nazwa}>
              {element.nazwa}
            </option>
          ))}

        </select>

        <div className="walidacja">

          {kursTouched && kursInvalid && (
            <p>Wybierz kurs z listy.</p>
          )}

        </div>

        {/* RADIO BUTTON */}

        <p>Tryb nauki:</p>

        <label className="opcja">

          <input
            type="radio"
            name="tryb"
            value="Stacjonarny"
            checked={tryb === 'Stacjonarny'}
            onChange={(e) => {
              setTryb(e.target.value);
              setZapisano(false);
            }}
          />

          Stacjonarny

        </label>

        <label className="opcja">

          <input
            type="radio"
            name="tryb"
            value="Online"
            checked={tryb === 'Online'}
            onChange={(e) => {
              setTryb(e.target.value);
              setZapisano(false);
            }}
          />

          Online

        </label>

        {/* CHECKBOX */}

        <label className="opcja">

          <input
            type="checkbox"
            name="regulamin"
            checked={regulamin}
            onChange={(e) => {
              setRegulamin(e.target.checked);
              setZapisano(false);
            }}
          />

          Akceptuję regulamin kursu

        </label>

        {/* PRZYCISKI */}

        <button
          type="submit"
          disabled={formularzInvalid}
        >
          Zapisz
        </button>

        <button
          type="button"
          onClick={wyczysc}
        >
          Wyczyść
        </button>

      </form>

      {/* PODSUMOWANIE */}

      {zapisano && (

        <section className="podsumowanie">

          <h3>Rejestracja zakończona pomyślnie!</h3>

          <p>Imię: {imie}</p>
          <p>Nazwisko: {nazwisko}</p>
          <p>Adres e-mail: {email}</p>
          <p>Wiek: {wiek}</p>
          <p>Kurs: {kurs}</p>
          <p>Tryb nauki: {tryb}</p>

        </section>

      )}

    </main>

  );
}

export default App;