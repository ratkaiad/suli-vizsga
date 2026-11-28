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

            // betöltjük az összes entitást a filtereknek megfelelően
            /** @var FelhasznaloController[] $entities */
            $entities = $this->db->repo(Felhasznalo::class)->findBy($this->requestFilters->getFilters());

            // visszatérünk az entitásokkal
            return $this->restResponse->success($entities);

        } catch (\Throwable $exception) {
            return $this->restResponse->error($exception->getMessage());
        }

    }

}
