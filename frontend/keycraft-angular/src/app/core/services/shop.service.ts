import { HttpClient, HttpHeaders } from '@angular/common/http';
import { inject, Injectable, signal } from '@angular/core';
import { InterceptorService } from './interceptor.service';
import { firstValueFrom } from 'rxjs';
import { ApiResponse, ITermek } from '../interfaces/response.interface';
import { environment } from '../../../environments/environment';

@Injectable({
  providedIn: 'root'
})
export class ShopService {

    // kelleni fog nekünk egy httpClient amivel az API-t megszólítjuk
    private http: HttpClient = inject(HttpClient);

    // kelleni fog nekünk a saját interceptor szervizünk is
    private interceptorService: InterceptorService = inject(InterceptorService);

    // célszerű megadni a headersben, hogy pontosan mit küldünk, ezt csak egyszer deklaráljuk és mindenhol ahol kell ezt használjuk
    private readonly headers = { headers: new HttpHeaders().set('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8') };


    // az összes termékünket beledobjuk ebbe a signalba, ami az ITermek objektumok tömbje lesz. a ShopService-n keresztül bárhonnan elérjük a tartalmát
    public termekek = signal<ITermek[]>([]);

    /**
     * Az összes terméket lekérezzük, ide egy nagyobb shop esetén lapozás kellene és hasonlók, de itt nem foglalkozunk vele.
     * @returns 
     */
    public getTermekek(): Promise<ApiResponse<ITermek[]>> {

        return firstValueFrom(
            this.http.get<ApiResponse<ITermek[]>>(`${environment.endpoints.app}/termek`, this.headers)
        );

    }

}
