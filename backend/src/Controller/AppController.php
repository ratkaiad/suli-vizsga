<?php

namespace App\Controller;

use App\Entity\Anyag;
use App\Entity\Kategoria;
use App\Framework\Controller\RestController;
use App\Framework\Error\AuthException;
use DateMalformedStringException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AppController extends RestController
{
    /**
     * Felülírjuk az üres preAuthot
     * @return void
     * @throws AuthException
     */
    public function preAuth(): void
    {
        $this->authService->validateToken();
    }

    /**
     * Készítünk egy kimondottan admin authot is
     * @return void
     * @throws AuthException
     */
    public function adminAuth(): void {

        // meghívjuk a preAuth-ot, mert a token ellenőrzés ugyanúgy kell
        $this->preAuth();

        // ha nem admin, akkor egyszerűen kivágjuk egy exceptionnal
        if (!$this->authService->isAdmin())
            throw new AuthException('Jogosultsági hiba');

    }

    /**
     * Ezen a végponton összeszedünk egy pár olyan listát a frontendnek,
     * amire általában szüksége lesz az adatok helyes betöltéséhez (pl. kategóriák, anyagok, stb)
     *
     * @return Response
     */
    #[Route('/preload', methods: ['GET'])]
    public function preload(): Response {

        // ez lesz a tömvünk amibe dolgozunk
        $preload = [];

        // az összes kategória kell nekünk, a tömb kulcsait beszédesen nevezzük el
        $preload['kategoriak'] = $this->db->repo(Kategoria::class)->findAll();

        // anyagok
        $preload['anyag'] = $this->db->repo(Anyag::class)->findAll();

        // visszaadjuk a preload "entitást", ami gyakorlatilag csak egy asszociatív tömb
        return $this->restResponse->success($preload);
    }

}
