<?php

namespace App\Controller;

use App\Framework\Controller\RestController;
use App\Framework\Error\AuthException;
use DateMalformedStringException;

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

}
