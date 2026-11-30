// általános interfész a response-hez
export interface ApiResponse<T = unknown> {
  meta: {
    status: number;
    request: string;
  };
  request: {
    uri: string;
    method: 'GET' | 'POST' | 'PUT' | 'PATCH' | 'DELETE' | string;
    time: string;
  };
  data: T;
}

// ------------------------------ EGYEDI API VÁLASZOK INTERFÉSZEI --------------------------------

/**
 * Minden ilyen interface nagy I-vel kezdődik, így egyszerűen látható a kódban, hogy miről van szó.
 * Így használjuk mindenhol pl. egyedi objektum esetén (token):
 * 
 * type TokenResponse = ApiResponse<ITokenkeres>;
 * 
 * Lista (tömb) lekérésekor:
 * type TermekListaResponse = ApiResponse<ITermek[]>;
 * 
 * Példa hívás promisevel: 
 * async function login(): Promise<ITermek[]> {
 *    const res = await fetch('http://localhost:8303/termekek', { method: 'GET' });
 *    return res.json();
 * }
 * 
 * Példa hívás observerrel:
 * public getProducts(page: number, search?: string): Observable<ApiResponse<ITokenkeres[]>> {
 *    params = ... // params előkészítése
 *    return this.http.post<ApiResponse<ITokenkeres>>(http://localhost:8303/auth/login, params);
 * }
 * 
 * NOTE: Ezek a PHP entitások leképezései TypeScriptben. 
 */

// tokenkeres válasz típusa
export interface ITokenkeres {
  id: number;
  token: string;
  felhasznalo_id: number;
}

export interface ITermek {
  id: number;
  sku: string;
  kategoria_id: number;
  nev: string;
  slug: string;
  gyarto: string;
  leiras: string;
  ar_huf: number;
  keszlet_db: number;
  min_keszlet: number;
  aktiv: number;
  letrehozva: string;
  modositva: string;
}


