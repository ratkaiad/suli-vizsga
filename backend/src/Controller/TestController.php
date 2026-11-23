<?php

namespace App\Controller;

use App\Entity\Felhasznalo;
use App\Framework\Controller\RestController;
use App\Framework\Http\RestResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/test', name: 'test')]
class TestController extends RestController {

    #[Route(path: '', methods: ['GET'])]
    public function testAction(): Response {

        try {

            // authorizáljuk a bejövő requestet, ha a preAuth elesik akkor eleve 401/403-as
            // HTTP kódot adunk vissza és azonnal levágjuk a requestet
            $this->preAuth();

            // az egészet egy nagy try-catchban futtatjuk mert nem tudjuk milyen request fog bejönni, tehát bárhol
            // elhasalhat a végrehajtás (főleg a GET requestek filterezés részénél). a filtereket a requestFilters()
            // automatikusan lekezeli minden requestnél, de nem nézi, hogy az entitás valóban tartalmaz-e ilyen mezőt

            // betöltjük az összes entitást a filtereknek megfelelően
            /** @var Felhasznalo[] $entities */
            $entities = $this->db->repo(Felhasznalo::class)->findBy($this->requestFilters->getFilters());

            // visszatérünk az entitásokkal
            return $this->restResponse->success($entities);

        } catch (\Throwable $exception) {
            return $this->restResponse->error($exception->getMessage());
        }

    }

}
