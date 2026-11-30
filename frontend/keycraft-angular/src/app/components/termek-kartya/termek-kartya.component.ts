import { Component, Input } from '@angular/core';
import { ITermek } from '../../core/interfaces/response.interface';

@Component({
  selector: 'app-termek-kartya',
  standalone: false,
  styleUrl: './termek-kartya.component.css',
  templateUrl: './termek-kartya.component.html',
})
export class TermekKartyaComponent {
  
    @Input() termek?: ITermek;

}
