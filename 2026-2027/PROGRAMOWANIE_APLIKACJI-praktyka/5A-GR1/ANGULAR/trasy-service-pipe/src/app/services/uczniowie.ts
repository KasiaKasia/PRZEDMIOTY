import { Injectable } from '@angular/core';

export interface Uczen {
    id: number;
    imie: string;
    nazwisko: string;
    klasa: string;
    wiek: number;
}

@Injectable({
  providedIn: 'root',
})
export class Uczniowie {


    private uczniowie: Uczen[] = [
        { id: 1, imie: 'Anna', nazwisko: 'Kowalska', klasa: '4A', wiek: 18 },
        { id: 2, imie: 'Jan', nazwisko: 'Nowak', klasa: '4B', wiek: 19 },
        { id: 3, imie: 'Piotr', nazwisko: 'Wiśniewski', klasa: '5A', wiek: 20 },
        { id: 4, imie: 'Maria', nazwisko: 'Wójcik', klasa: '4A', wiek: 18 },
        { id: 5, imie: 'Adam', nazwisko: 'Mazur', klasa: '5B', wiek: 19 }
    ];

    pobierzUczniow(): Uczen[] {
        return this.uczniowie;
    }
}
