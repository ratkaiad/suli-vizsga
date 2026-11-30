import { HttpClient, HttpHeaders, HttpParams } from '@angular/common/http';
import { inject, Injectable, signal } from '@angular/core';
import { Observable, of, throwError } from 'rxjs';
import { environment } from '../../../environments/environment';
import { InterceptorService } from './interceptor.service';
import { ApiResponse, ITokenkeres } from '../interfaces/response.interface';

@Injectable({ providedIn: 'root' })
export class AuthService {

    // kelleni fog nekünk egy httpClient amivel az API-t megszólítjuk
    private http: HttpClient = inject(HttpClient);

    // kelleni fog nekünk a saját interceptor szervizünk is
    private interceptorService: InterceptorService = inject(InterceptorService);

    // célszerű megadni a headersben, hogy pontosan mit küldünk, ezt csak egyszer deklaráljuk és mindenhol ahol kell ezt használjuk
    private readonly headers = { headers: new HttpHeaders().set('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8') };

    // csinálunk egy signal-t amiben a tokenünket fogjuk tárolni
    private readonly tokenSignal = signal<string>('');
    // kifelé is láthatóvá tesszük a privát signalunk értékét de csak olvasásra
    public token = this.tokenSignal.asReadonly();

    /**
     * Bearer token kérése a szervertől a felhasználó által megadott adatokkal. Ez egy nagyon 
     * egyszerű beléptetés, nem bonyolítjuk túl.
     * 
     * @param email 
     * @param password 
     * @returns 
     */
    login(email: string, password: string): Observable<ApiResponse<ITokenkeres>> {

        // kell egy httpParams, amiben el tudjuk küldeni a paramétereket, mert a tokenes végpont POST metódust vár
        let params: HttpParams = new HttpParams();

        // a params.set minden esetben önmagával tér vissza, tehát belül csak appendel
        params = params.set('email', email);
        params = params.set('password', password);

        // indítunk egy POST hívást, átadjuk a paramsot és hozzácsapjuk a headerjeinket is
        return this.http.post<ApiResponse<ITokenkeres>>(`${environment.endpoints.app}/auth/login`, params, this.headers);
    }

    /**
     * Ha a felhasználó véletlen újratölti az oldalt, akkor is meg kell nézzük, 
     * hogy volt-e tokenje tárolva (az nem érdekel minket, hogy érvényes-e).
     * 
     * @returns 
     */
    reload(): Observable<string> {

        // van tokenünk tárolva? a load egy void metódus, tehát a meghívása után már a signalban lesz a tokenünk (vagy a signal egy üres string lesz)
        this.load();

        if (this.tokenSignal().length > 0) {
            console.log('[AUTH SERVICE] A lokálisan tárolt tokent visszaolvastuk', this.tokenSignal());
            return of(this.tokenSignal());
        } else {
            console.warn('[AUTH SERVICE] Nem volt lokálisan tárolt token ezért nem tudtuk beolvasni');
            return throwError(() => new Error('Nem volt lokálisan tárolt token ezért nem tudtuk beolvasni'));
        }

    }    

    /**
     * Kiléptetjük a felhasználót mindenhonnan, töröljük a tokent-t is
     */
    logout(): void {
        // töröljük a signalból a tokent
        this.tokenSignal.set('');
        // töröljük a böngésző storageból is a tokent
        localStorage.removeItem(environment.storage.token);
    }

    /**
     * Elmentünk egy tokent a localStorage-ban, a visszatérés void mert a mentés után már a signalból fogunk dolgozni
     * @param token 
     */
    public save(token: string): void {
        // eltároljuk a signalban a tokent, hogy bárhonnan lekérdezhessük
        this.tokenSignal.set(token);
        // utána lementjük a böngésző lokális tárolójába a tokent
        localStorage.setItem(environment.storage.token, token);
    }

    /**
     * Betöltünk egy tokent a localStorage-ből, a visszatérés void mert a betöltés után már a signalból fogunk dolgozni
     * @returns 
     */
    public load(): void {
        // mivel ez lehetne akár undefined is (ha nincs tokenünk tárolva, csak castoljuk strinre. az ellenőrzéssel nem itt foglalkozunk)
        const token = localStorage.getItem(environment.storage.token) as string;
        // betöltjük a signalba is a tokent
        this.tokenSignal.set(token);        
    }

    
}
