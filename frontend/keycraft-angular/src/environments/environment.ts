// az environmenteket egy külön objektumban tartjuk
export const environment = {
    // ha ez be van kapcsolva akkor logolunk a konzolra is
    debug: true,
    // az api végpontjaink, ha esetleg több is lenne (ezért objektum), a kulcsokkal tudunk hivatkozni rá pl. environment.endpoints.app
    endpoints: {
        app: 'http://localhost:8303'
    },
    // localstorage kulcsok egy objektumban
    storage: {
        token: 'kc-token'
    }
}