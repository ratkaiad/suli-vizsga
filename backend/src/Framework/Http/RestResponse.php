<?php

namespace App\Framework\Http;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Service\Attribute\Required;

final class RestResponse
{
    protected static ?string $requestId = null;

    protected RequestStack $requestStack;

    public function __construct() {}

    #[Required]
    public function initRestResponse(RequestStack $requestStack): void
    {
       $this->requestStack = $requestStack;
    }

    protected function render(array $data, int $code, ?string $error = null): array {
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

    public function success(array $data, array $headers = [], int $code = Response::HTTP_OK): JsonResponse
    {
        return new JsonResponse($this->render($data, $code), $code, $headers);
    }

    public function error(string $error, array $headers = [], int $code = Response::HTTP_INTERNAL_SERVER_ERROR): JsonResponse {
        return new JsonResponse($this->render([], $code, $error), $code, $headers);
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
