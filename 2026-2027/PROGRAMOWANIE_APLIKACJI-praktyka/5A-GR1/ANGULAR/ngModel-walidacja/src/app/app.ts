import { SlicePipe, TitleCasePipe, UpperCasePipe } from '@angular/common';
import { Component, ViewChild } from '@angular/core';
import { FormsModule, NgForm, NgModel } from '@angular/forms';
import { RouterOutlet } from '@angular/router';

@Component({
  selector: 'app-root',
  imports:[RouterOutlet, FormsModule, UpperCasePipe,SlicePipe,  TitleCasePipe],
  templateUrl: './app.html',
  styleUrl: './app.css'
})
export class App {
  @ViewChild('refImie') rImie!: NgModel;
  @ViewChild('formularz') formularz!: NgForm
  osoba = {
    imie: '',
    telefon: '',
    wiek: null as number | null,
    email: ''
  };
zapisz(formularz: NgForm): void {

  console.log('formularz', this.formularz);
  console.log('rImie', this.rImie);
    console.log(this.rImie.valid);
    console.log(this.rImie.invalid);
    console.log(this.rImie.touched);
    console.log(this.rImie.errors);

    if (this.rImie.valid) {
      console.log('Imię jest poprawne');
    } else {
      console.log('Imię jest niepoprawne');
    }
  }
}
