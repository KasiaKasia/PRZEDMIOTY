import { Component, signal, ViewChild } from '@angular/core';
import { FormsModule, NgForm, NgModel } from '@angular/forms';
import { RouterOutlet } from '@angular/router';

@Component({
  selector: 'app-root',
  imports: [RouterOutlet, FormsModule],
  templateUrl: './app.html',
  styleUrl: './app.css'
})
export class App {

  @ViewChild('refImie') refImie!: NgModel;
  osoba = {
    imie: '',
    telefon: '',
    wiek: null as number | null,
    email: ''
  };

zapisz(formularz: NgForm): void {

    console.log(this.refImie.value);
    console.log(this.refImie.valid);
    console.log(this.refImie.invalid);
    console.log(this.refImie.touched);
    console.log(this.refImie.errors);

    if (this.refImie.valid) {
      console.log('Imię jest poprawne');
    } else {
      console.log('Imię jest niepoprawne');
    }
  }
}
