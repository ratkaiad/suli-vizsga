<?php

namespace App\Controller;

use App\Controller\AppController;
use App\Entity\Kategoria;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

#[Route('/kategoria')]
class KategoriaController extends AppController
{
    #[Route('/', methods: ['GET'])]
    public function listAction(): Response {

        // kontroller szinten mindig mindent egy nagy try catchban futtatunk, hogy minden hibát el tudjuk kapni
        try {

            // az egészet egy nagy try-catchban futtatjuk mert nem tudjuk milyen request fog bejönni, tehát bárhol
            // elhasalhat a végrehajtás (főleg a GET requestek filterezés részénél). a filtereket a requestFilters()
            // automatikusan lekezeli minden requestnél, de nem nézi, hogy az entitás valóban tartalmaz-e ilyen mezőt

            // betöltjük az összes entitást a filtereknek megfelelően
            /** @var Kategoria[] $entities */
            $entities = $this->db->repo(Kategoria::class)->findBy($this->requestFilters->getFilters());

            // visszatérünk az entitásokkal
            return $this->restResponse->success($entities);

        } catch (Throwable $e) {
            return $this->handleException($e);
        }

    }

    /**
     * Nagyon egyszerű showAction ami megmutat nekünk egy entitást
     * @param int $id
     * @return Response
     */
    #[Route('/{id}', methods: ['GET'])]
    public function showAction(int $id): Response {

        // kontroller szinten mindig mindent egy nagy try catchban futtatunk, hogy minden hibát el tudjuk kapni
        try {

            // simán csak elővesszük az entitást
            $entity = $this->db->repo(Kategoria::class)->find($id);

            return $this->restResponse->success($entity);

        } catch (Throwable $e) {
            return $this->handleException($e);
        }
    }
}
