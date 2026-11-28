<?php

namespace App\Controller;

use App\Entity\Felhasznalo;
use App\Entity\FelhasznaloToken;
use App\Framework\Controller\RestController;
use App\Framework\Error\AuthException;
use App\Service\AuthService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

/**
 * Az auth controller lesz az a meghívható végpontja a frontend oldalnak, amely végzi a felhasználók regisztrációját,
 * a belépési űrlap ellenőrzését és a token kiadását.
 *
 * Mit nem végez ez a kontroller?
 * Nem listáz felhasználókat és nem engedi őket módosítani se. Nem végez token ellenőrzést, mert az az AuthService feladata.
 */
#[Route('/auth')]
class AuthController extends RestController
{

    /**
     * @return Response
     */
    #[Route('/login', name: 'login', methods: ['POST'])]
    public function loginAction(): Response {

        // kontroller szinten mindig mindent egy nagy try catchban futtatunk, hogy minden hibát el tudjuk kapni
        try {

            // a felhasznalo esetén emailt várunk, átfuttajuk egy ellenőrzésen
            $email = filter_var($this->request->request->get('email'), FILTER_SANITIZE_EMAIL);

            // ha bármelyik adat nem jó: pl. üres jelszó, a sanitizeren elhasalt email, akkor már eleve eldobjuk az egészet
            if (is_null($this->request->request->get('jelszo') || !$email))
                throw new AuthException('A belépési adatok nem jók');

            // tegyük fel, hogy itt már jó minden adatunk. rrákérdezünk az adatbázisnál, hogy létezik-e ez a kombináció
            // két lépésben tudjuk ezt megoldani, mert a hash miatt nem fogunk olyan adatot találni, mint amit most
            // készítenénk a hasherrel, tehát nem is lenne mire komparálni a két értéket. megpróbáljuk lekeresni
            // először az email cím alapján a rekordot. azt is nézzük, hogy aktív legyen
            /** @var Felhasznalo $entity */
            $entity = $this->db->repo(Felhasznalo::class)->findOneBy([
                'email' => $email,
                'aktiv' => 1
            ]);

            // általános hibaüzenet, ha az előző keresés null értékkel tért vissza (nincs ilyen email cím regisztrálva)
            if (is_null($entity))
                throw new AuthException('A belépési adatok nem jók');

            // ha volt találat, akkor megfogjuk a beírt jelszót ami a POST-ban érkezett és az AuthService verifyHash
            // metódusának segítségével összehasonlítjuk. ennek a visszatérése egy bool, tehát ha false akkor eldobjuk
            // az egész bejelentkezési próbálkozást
            if(!AuthService::verifyHash(
                $this->request->request->get('jelszo'),
                $entity->getJelszoHash()
            )) {
                throw new AuthException('A belépési adatok nem jók');
            }

            // ha a jelszó ellenőrzésen is túljutottunk, akkor ki kell állítanunk egy tokent a felhasználónak, mert az
            // Angularnak ezt a tokent kell az összes kéréssel együtt visszaküldenie
            $token = $this->authService->generateJWT($entity->getId(), $entity->getSzerepkor());

            $tokenEntity = new FelhasznaloToken();
            $tokenEntity
                ->setToken($token)
                ->setFelhasznaloId($entity->getId());

            $this->db->save($tokenEntity);

            return $this->restResponse->success($tokenEntity);

        } catch (Throwable $e) {
            return $this->handleException($e);
        }

    }

    /**
     * Egyszerű végpont egy új felhasználó regisztrációjához, védelmet majd később teszünk bele,
     * ez jelenleg csak nagyvonalakban valósítja meg a működést. Csak POST metódust fogadunk el.
     *
     * @return Response
     */
    #[Route('/register', name: 'auth_register', methods: ['POST'])]
    public function registerAction(): Response {

        // kontroller szinten mindig mindent egy nagy try catchban futtatunk, hogy minden hibát el tudjuk kapni
        try {

            // a felhasznalo esetén emailt várunk, átfuttajuk egy ellenőrzésen
            $email = filter_var($this->request->request->get('email'), FILTER_SANITIZE_EMAIL);

            // ha a nev vagy a jelszo null, akkor eldobjuk a kérelmet
            // NOTE: a POST adatok mindig a $this->request->request objektumon belül vannak
            if (is_null($this->request->request->get('nev')) || is_null($this->request->request->get('jelszo')))
                throw new AuthException('Hibás adatok, a kötelező mezőket mindenképpen ki kell tölteni');

            // ha a felhasználó false (mert a FILTER_SANITIZE_EMAIL elhasalt), akkor exceptiont dobunk amit a metódus végén kapunk el
            if (!$email)
                throw new AuthException('Az email cím értelmezhetetlen');

            // már a frontendnek egyszer ellenőriznie kellett ezt, de backend oldalon mindig és mindent duplán ellenőrzünk ha kell!
            // lefuttatunk egy egyszerű lekérdezést az adatbázison, van-e már ilyen email? ha van akkor eldobjuk a regisztrációs kérelmet.
            if (!is_null($this->db->repo(Felhasznalo::class)->findOneBy(['email' => $email])))
                throw new AuthException('Már létező regisztráció');

            // ha idáig eljutottunk, akkor az adatok feltehetően rendben vannak és ilyen email cím sincs regisztrálva a rendszerben
            // létrehozunk egy felhasználó entitást és mivel a setter metódusaink mindig visszaadják az osztálypéldányunkat így láncolással
            // beseteljük az összes értéket amit kaptunk
            $entity = new Felhasznalo();
            $entity
                // a jelszó hash-t az AuthService-n keresztül állítjuk elő
                ->setJelszoHash(AuthService::createHash($this->request->request->get('jelszo')))
                ->setEmail($email)
                ->setNev($this->request->request->get('nev'))
                ->setTelefon($this->request->request->get('telefon'))
                // ezen a végponton csak vasarlot engedünk regisztrálni
                ->setSzerepkor(Felhasznalo::ROLE_VASARLO)
                ->setAktiv(1)
                ->setRegisztralt(new \DateTime());

            // az elkészült entitásunkat rögzítjük az adatbázisban
            $this->db->save($entity);

            // a save már adott új id-t az entitás objektumnak, így visszatérünk az új entitással
            return $this->restResponse->success($entity);

        } catch (Throwable $e) {
            return $this->handleException($e);
        }

    }
}
