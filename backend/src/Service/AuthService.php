<?php

namespace App\Service;

use App\Entity\Felhasznalo;
use App\Entity\FelhasznaloToken;
use App\Framework\Error\AuthException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Symfony\Component\PasswordHasher\Hasher\NativePasswordHasher;

/**
 * Általános service az authentikációhoz. Mit csinál ez a service? Hash értéket készít vagy ellenőriz, tokent kérdez le,
 * tokent validál, tokent készít. Kényelmi metódusokat ad az authentikációhoz.
 * A https://github.com/googleapis/php-jwt csomagot használjuk, mert egyszerű token kezelést tervezünk csak.
 */
class AuthService extends CoreService
{
    private string $token;
    private \stdClass $tokenData;
    private int $felhasznaloId;

    /**
     * Bármilyen művelethez meg kell szerezzük a tokent a requestből, ami a headers tömbben lesz, tehát előszür is
     * előfeldolgozást kell a headereken csinálnunk.
     *
     * @return void
     * @throws AuthException
     */
    private function preProcessRequest(): void {

        // megnézzük, hogy eleve van-e authorization kulcs, mert a Bearer tokenek ott közlekednek
        if (!array_key_exists('authorization', $this->requestStack->getCurrentRequest()->headers->all()))
            throw new AuthException('Az authorization header nem létezik');

        // Az authorization headerek általában tömb formában érkeznek, de csak egy elemű tömböt fogadunk el
        if (count($this->requestStack->getCurrentRequest()->headers->all()['authorization']) == 0 || count($this->requestStack->getCurrentRequest()->headers->all()['authorization']) > 1)
            throw new AuthException('Üres vagy nem megfelelő authorization header tömb');

        // ha idáig eljutottunk, akkor kivesszük a nulladik kulcsot. ez egy string lesz ami elvileg a tokenünket tartalmazza
        $bearer = $this->requestStack->getCurrentRequest()->headers->get('authorization');

        // megnézzük, hogy az előbb kivett string tartalmazza-e a Bearer szót.
        if (!str_contains($bearer, 'Bearer'))
            throw new AuthException('Az authorization header tartalma nem Bearer token');

        // a string formátuma "Bearer xxx", tehát levágjuk a bearer-t majd trimmeljük az eredmény
        $this->token = trim(str_replace('Bearer', '', $bearer));

    }

    /**
     * Metódus a JWT token visszafejtéséhez és az értékeinek ellenőrzéséhez
     *
     * @return void
     * @throws AuthException
     */
    public function validateToken(): void {

        // előfeldolgozzuk a requestet
        $this->preProcessRequest();

        // a token adatokat ebben az stdClassban fogjuk tárolni, tehát ez egy sima objektum lesz
        $headerData = new \stdClass();

        // a JWT::decode harmadik paramétere egy üres stdClass!
        $this->tokenData = JWT::decode($this->token, new Key($this->parameterBag->get('auth.jwt_key'), 'HS256'), $headerData);

        // ellenőrizzük, hogy a token lejárt-e
        if ($this->tokenData->exp <= time())
            throw new AuthException('A token lejárt');

        // ellenőrizzük, hogy a token kiállítási dátuma és az nbf (érvényesség kezdete) nem e nagyobb mit a mostani dátum
        if ($this->tokenData->nbf > time() || $this->tokenData->iat > time())
            throw new AuthException('A token kiállítási ideje nem jó');

        // ha idáig eljutottunk, akkor van egy tokenünk amire rá tudunk ellenőrizni
        $tokenEntity = $this->db->repo(FelhasznaloToken::class)->findOneBy([
            'token' => $this->token
        ]);

        if (is_null($tokenEntity))
            throw new AuthException('A token nem található');

        // tároljuk a felhasználó azonosítóját (ownerség ellenőrzésnél szükség lesz rá)
        $this->felhasznaloId = $tokenEntity->getFelhasznaloId();
    }

    /**
     * Getter metódus az aktuális token lekérdezéséhez
     * @return string
     */
    public function getToken(): string {
        return $this->token;
    }

    /**
     * Getter metódus az aktív felhasználó azonosítójának lekérdezéséhez
     * @return int
     */
    public function getFelhasznaloId(): int {
        return $this->felhasznaloId;
    }

    /**
     * Kényelmi metódus az admin jogosultság lekérdezéséhez
     * @return bool
     */
    public function isAdmin(): bool {
        return ($this->tokenData->role == Felhasznalo::ROLE_ADMIN);
    }

    /**
     * Legenerálunk egy JWT tokent az aktuális felhasználónak, ha másként nem adjuk meg
     * akkor alapból vásárló tokent fog kapni
     *
     * @param int $felhasznalo_id
     * @param string $role
     * @return string
     */
    public function generateJWT(int $felhasznalo_id, string $role = Felhasznalo::ROLE_VASARLO): string {

        $payload = [
            'iss' => 'keycraft.frxesport.hu',
            'aud' => 'keycraft.frxesport.hu',
            // Issued At – kiállítás ideje
            'iat' => time(),
            // Not Before – érvényesség kezdete
            'nbf' => time(),
            // +4 órát adunk meg expirációra
            'exp' => time() + 14400,
            'role' => $role
        ];

        // csinálunk egy új JWT tokent a felhasználónak. a payloadot kézzel beállítjuk.
        // az env.local fájlban megadott paraméterből vesszük a titkosító kulcsot a services.yaml fájlon keresztül
        return JWT::encode($payload, $this->parameterBag->get('auth.jwt_key'), 'HS256');
    }

    /**
     * Hashelünk egy passwordot, mindenhol ezt használjuk ha ilyen kell
     *
     * @param string $password
     * @return string
     */
    public static function createHash(string $password): string {

        $hasher = new NativePasswordHasher(cost: 12);
        $hash = $hasher->hash($password);

        if ($hasher->verify($hash, $password))
            return $hash;

        throw new \LogicException('Password hash does not match password, CRITICAL');
    }

    /**
     * Ellenőrzünk egy hashelt jelszót, mindenhol ezt használjuk az ellenőrzéshez kötelezően!
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public static function verifyHash(string $password, string $hash): bool {
        $hasher = new NativePasswordHasher(cost: 12);
        return $hasher->verify($hash, $password);
    }

}
