import { Component, inject, OnInit, signal } from '@angular/core';
import { ShopService } from '../../../../core/services/shop.service';
import { ApiResponse, ITermek } from '../../../../core/interfaces/response.interface';

@Component({
  selector: 'app-fooldal',
  standalone: false,
  styleUrl: './fooldal.component.css',
  templateUrl: './fooldal.component.html',
})
export class FooldalComponent implements OnInit {

    // kell nekünk a shop szervizünk
    private shopService: ShopService = inject(ShopService);

    protected nepszeruek = signal<ITermek[]>([]);

    constructor() {}

    ngOnInit(): void {
      
      this.shopService.getTermekek().then((response: ApiResponse<ITermek[]>) => {
        
        // betöltjük az összes terméket és eltároljuk a shopService-n belüli signalban
        // nincs értelme máshol is betöltenünk a termékeket, mert 
        // 1. nincs annyi, hogy kellene lapozni, 
        // 2. a FooldalComponent minden esetben meghívódik, tehát ez a sor mindenképpen lefut.        
        this.shopService.termekek.set(response.data as unknown[] as ITermek[]);

        // randomn kiválasztunk 4 terméket a népszerű termékekhez
        this.veletlenszeruNepszeruek(4);
        
        console.log(this.nepszeruek());
      })

    }




    private veletlenszeruNepszeruek(darab: number = 4): void {

      // lemásoljuk a signal tartalmát és megkeverjük
      const shuffled = [...this.shopService.termekek()];
      for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
      }

      // Az első 4 elem visszaadása
      this.nepszeruek.set(shuffled.slice(0, darab));
    }

}
