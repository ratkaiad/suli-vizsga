import { inject, Injectable } from '@angular/core';
import { ActivatedRouteSnapshot, RouterStateSnapshot, Router, CanActivate } from '@angular/router';
import { AuthService } from '../services/auth.service';
import { environment } from '../../../environments/environment';

/**
 * A guardunk fogja figyelni, hogy a felhasználó egy olyan oldalra akar-e lépni, 
 * amit valamilyen módon védenünk kell (pl. a meglévő érvéányes token).
 */
@Injectable({ providedIn: 'root' })
export class AuthGuard implements CanActivate {
  
  // kell nekünk a saját authservicenk
  private readonly authService: AuthService = inject(AuthService);

  // kell nekünk az angular router is
  private readonly router: Router = inject(Router);

  canActivate(route: ActivatedRouteSnapshot, state: RouterStateSnapshot): Promise<boolean> {

    // a visszatérés egy boolean promise, tehát igaz vagy hamis
    return new Promise((resolve) => {
      
      // ha nincs access_token
      if (!this.authService.token() || this.authService.token()?.length == 0) {
           
        // kiléptetjük a felhasználót (biztos ami biztos)
        this.authService.logout();
        // elirányítjuk a belépés oldalra
        this.router.navigate(['/admin/belepes']);

        // a resolve-t false értékre állítjuk
        resolve(false);

      } else {

        // ha minden rendben volt akkor ha kell logolunk
        if (environment.debug)
          console.log('[AUTH GUARD] Reload success with local data');

        // és a resolve-t true értékre állítjuk
        resolve(true);
      }
      
    });

  }

}
