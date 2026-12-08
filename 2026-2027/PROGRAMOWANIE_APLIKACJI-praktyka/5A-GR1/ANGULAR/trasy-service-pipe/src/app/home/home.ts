import { Component, inject } from '@angular/core';
import { SkrocPipe } from '../pipes/skroc-pipe';
import { Uczniowie } from '../services/uczniowie';

@Component({
  selector: 'app-home',
  imports: [SkrocPipe],
  templateUrl: './home.html',
  styleUrl: './home.css',
})
export class Home {
  opis: string = 'Witamy na naszej stronie internetowej!';
  private uczniowieService = inject(Uczniowie);

  uczniowie = this.uczniowieService.pobierzUczniow();

}
