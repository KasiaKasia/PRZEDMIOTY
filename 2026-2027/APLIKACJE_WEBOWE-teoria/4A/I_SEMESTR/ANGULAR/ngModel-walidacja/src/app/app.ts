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

  zapisz(formularz: any) {
    console.log(formularz);  
  }
}
