<?php

namespace App\Framework\Controller;

use App\Framework\Http\RequestFilters;
use App\Framework\Http\RestResponse;
use App\Service\AuthService;
use App\Service\Db;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Service\Attribute\Required;
use Throwable;

class RestController extends AbstractController {

    protected Db $db;
    protected RestResponse $restResponse;
    protected AuthService $authService;
    protected RequestFilters $requestFilters;

    protected Request $request;

    /**
     * Az alap szolgáltatásainkat mindenképpen inicializálnunk kell. A required attributum
     * jelzi a Symfony számára, hogy a példányosítás után ezt a metódust is meg kell futtassa.
     * Minden saját osztályunkat / servicet / stb. amit hazsnálni akarunk, már itt érdemes
     * behuzatni a dependency injection segítségével.
     *
     * @param Db $db
     * @param AuthService $authService
     * @param RequestFilters $requestFilters
     * @param RequestStack $requestStack
     * @return void
     */
    #[Required]
    public function initRestController(Db $db, AuthService $authService, RequestFilters $requestFilters, RequestStack $requestStack): void
    {
        $this->db = $db;
        $this->authService = $authService;

        $this->restResponse = new RestResponse($requestStack);

        $this->requestFilters = $requestFilters;
        $this->request = $requestStack->getCurrentRequest();
    }

    /**
     * Kontrollerenként felülírható metódus auth kezeléshez
     * @return void
     */
    public function preAuth(): void {

    }

    /**
     * Így központilag is le tudjuk kezelni a hibákat a kontrollereken belül. Mindig 500 errort adunk vissza,
     * mert azt egyszerűbb egy interceptorral elkapni a másik oldalon is.
     *
     * @param Throwable $exception
     * @return Response
     */
    protected function handleException(Throwable $exception): Response {
        return $this->restResponse->error($exception->getMessage(), [], Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    public function testAction(): Response {
        return new Response();
    }

}
