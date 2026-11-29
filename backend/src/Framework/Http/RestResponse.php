<?php

namespace App\Framework\Http;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Service\Attribute\Required;

/**
 * Ezt az osztályt a final-al véglegessé tesszük, hogy még véletlenül se származtathassuk tovább.
 */
final class RestResponse
{
    protected static ?string $requestId = null;

    protected RequestStack $requestStack;

    public function __construct(RequestStack $requestStack) {
        $this->requestStack = $requestStack;
    }

    #[Required]
    public function initRestResponse(RequestStack $requestStack): void
    {
       $this->requestStack = $requestStack;
    }

    /**
     * @param array|object $data
     * @param int $code
     * @param string|null $error
     * @return array[]
     */
    protected function render(array|object $data, int $code, ?string $error = null): array {

        $response = [
            'meta' => [
                'status' => $code,
                'request' => self::getRequestId()
            ],
            'request' => [
                'uri' => $this->requestStack->getCurrentRequest()->getUri(),
                'method' => $this->requestStack->getCurrentRequest()->getMethod(),
                'time' => new \DateTime()->format('Y-m-d H:i:s')
            ]
        ];

        if ($error) {
            $response['error'] = $error;
        } else {
            $response['data'] = $data;
        }

        return $response;
    }

    /**
     * @param array|object $data
     * @param array $headers
     * @param int $code
     * @return JsonResponse
     */
    public function success(array|object $data, array $headers = [], int $code = Response::HTTP_OK): JsonResponse
    {
        return new JsonResponse($this->render($data, $code), $code, $headers);
    }

    public function error(string $error, array $headers = [], int $code = Response::HTTP_INTERNAL_SERVER_ERROR): JsonResponse {
        return new JsonResponse($this->render([], $code, $error), $code, $headers);
    }

    /**
     * Shortcut metódus a forbidden visszatéréshez (A szerver tudja, ki vagy, de nincs jogod a művelethez.)
     * @param array $headers
     * @param int $code
     * @return JsonResponse
     */
    public function forbidden(array $headers = [], int $code = Response::HTTP_FORBIDDEN): JsonResponse {
        return new JsonResponse($this->render([], $code), $code, $headers);
    }

    /**
     * Shortcut metódus a forbidden visszatéréshez (A szerver nem tudja ki vagy, nincs token, lejárt, stb)
     * @param array $headers
     * @param int $code
     * @return JsonResponse
     */
    public function unauthorized(array $headers = [], int $code = Response::HTTP_UNAUTHORIZED): JsonResponse {
        return new JsonResponse($this->render([], $code), $code, $headers);
    }

    /**
     * @return string
     */
    public static function getRequestId(): string
    {
        if (self::$requestId === null) {
            self::$requestId = uniqid('', true);
        }

        return self::$requestId;
    }

}
