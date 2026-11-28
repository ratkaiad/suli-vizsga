<?php

namespace App\Controller;

use App\Entity\Felhasznalo;
use App\Entity\FelhasznaloToken;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

#[Route('/felhasznalo', name: 'felhasznalo')]
class FelhasznaloController extends AppController
{

    #[Route('/', methods: ['GET'])]
    public function listAction(): Response {

        // kontroller szinten mindig mindent egy nagy try catchban futtatunk, hogy minden hibát el tudjuk kapni
        try {

            // felhasználót csak az adminok listázhatnak
            $this->adminAuth();

            // az egészet egy nagy try-catchban futtatjuk mert nem tudjuk milyen request fog bejönni, tehát bárhol
            // elhasalhat a végrehajtás (főleg a GET requestek filterezés részénél). a filtereket a requestFilters()
            // automatikusan lekezeli minden requestnél, de nem nézi, hogy az entitás valóban tartalmaz-e ilyen mezőt

            // betöltjük az összes entitást a filtereknek megfelelően
            /** @var Felhasznalo[] $entities */
            $entities = $this->db->repo(Felhasznalo::class)->findBy($this->requestFilters->getFilters());

            // visszatérünk az entitásokkal
            return $this->restResponse->success($entities);

        } catch (Throwable $e) {
            return $this->handleException($e);
        }

    }

    /**
     * Nagyon egyszerű showAction ami megmutat nekünk egy
     * @param int $id
     * @return Response
     */
    #[Route('/{id}', name: 'felhasznalo', methods: ['GET'])]
    public function showAction(int $id): Response {

        // kontroller szinten mindig mindent egy nagy try catchban futtatunk, hogy minden hibát el tudjuk kapni
        try {

            // sima preAuth mert a felhasználónak is meg kell tudnunk mutatni a saját adatait, ehhez felesleges egy külön profil végpont
            $this->preAuth();

            // viszont mivel így bármilyen tokennel lekérdezhető lenne bármelyik felhasználó, így ownerséget kell vizsgálnunk
            // igazából azt kell ellenőriznünk, hogy a felhasználó a saját adatait akarja-e lekérdezni, ha nem akkor azonnal levágjuk és 403-al térünk vissza
            if ($this->authService->getFelhasznaloId() != $id)
                return $this->restResponse->forbidden();

            // simán csak elővesszük a felhasználót
            $entity = $this->db->repo(Felhasznalo::class)->find($id);

            return $this->restResponse->success($entity);

        } catch (Throwable $e) {
            return $this->handleException($e);
        }
    }

}
