import { Injectable } from '@angular/core';
import { environment } from '../../../environments/environment';

@Injectable({ providedIn: 'root' })
export class InterceptorService {

    /**
     * Ezeket a route-okat nem figyeljük az interceptorral (nem adunk hozzájuk tokent)
     */
    protected athorizedRoutes = [
        'auth/login',
        'auth/forgot-password',
        'auth/registration'
    ];

    /**
     * Vizsgáljuk, hogy az éppen elfogott path benne van -e az authorizedRoutes tömbünkben. 
     * Ha igen, akkor az interceptornak false értéket adunk vissza.
     * 
     * @param path 
     * @returns 
     */
    canAuthAndIntercept(path?: string): boolean {

        let intercept = true;
        let current = (path) ? path : window.location.pathname;
                
        this.athorizedRoutes.forEach(route => {
            intercept = (current.indexOf(route) > -1) ? false : intercept;
        });

        if (environment.debug)
            console.log('[AUTH INTERCEPTOR] Route ellenőrzése: ' + current + ' ' + ((!intercept) ? '[SKIPPED]' : '[INTERCEPTED]'));

        return intercept;
    }

}