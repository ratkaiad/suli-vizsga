<?php

namespace App\Framework\Controller;

use App\Framework\Http\RequestFilters;
use App\Framework\Http\RestResponse;
use App\Service\AuthService;
use App\Service\Db;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Service\Attribute\Required;

class RestController extends AbstractController {

    protected Db $db;
    protected RestResponse $restResponse;

    protected AuthService $authService;

    protected RequestFilters $requestFilters;

    /**
     * Az alap szolgáltatásainkat mindenképpen inicializálnunk kell. A required attributum
     * jelzi a Symfony számára, hogy a példányosítás után ezt a metódust is meg kell futtassa.
     * Minden saját osztályunkat / servicet / stb. amit hazsnálni akarunk, már itt érdemes
     * behuzatni a dependency injection segítségével.
     *
     * @param Db $db
     * @param AuthService $authService
     * @param RestResponse $restResponse
     * @param RequestFilters $requestFilters
     * @return void
     */
    #[Required]
    public function initRestController(Db $db, AuthService $authService, RestResponse $restResponse, RequestFilters $requestFilters): void
    {
        $this->db = $db;
        $this->authService = $authService;
        $this->restResponse = $restResponse;
        $this->requestFilters = $requestFilters;
    }

    /**
     * Kontrollerenként felülírható metódus auth kezeléshez
     * @return void
     */
    public function preAuth(): void {

    }

    public function testAction(): Response {
        return new Response();
    }

}
