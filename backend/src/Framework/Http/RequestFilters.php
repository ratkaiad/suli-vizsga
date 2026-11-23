<?php

namespace App\Framework\Http;

use JetBrains\PhpStorm\NoReturn;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Service\Attribute\Required;

class RequestFilters
{
    protected RequestStack $requestStack;
    protected Request $request;

    protected array $filters = [];
    protected array $pagination = [
        'page' => 0,
        'items' => 50,
    ];

    #[Required]
    public function initRequestFilters(RequestStack $requestStack): void
    {
        // csak a symfony által már biztosított requestből dolgozunk
        $this->requestStack = $requestStack;
        $this->request = $this->requestStack->getCurrentRequest();

        // kivesszük az összes filtert
        $this->filters = $this->request->query->all();
        // megcsináljuk a lapozást
        $this->createPagination();
    }

    /**
     * Csak akkor alakítunk a lapozáson, ha van ilyen jellegű információ az URL-ben
     * @return void
     */
    public function createPagination(): void {

        if (array_key_exists('page',$this->filters)) {
            $this->pagination['page'] = $this->filters['page'];
            unset($this->filters['page']);
        }

        if (array_key_exists('items',$this->filters)) {
            $this->pagination['items'] = $this->filters['items'];
            unset($this->filters['items']);
        }

    }

    public function getFilters(): array {
        return $this->filters;
    }

    public function getCurrentPage(): int {
        return $this->pagination['page'];
    }

    public function getItemsPerPage(): int {
        return $this->pagination['items'];
    }

    public function addFilter($key, $value): void {
        $this->filters[$key] = $value;
    }

    public function removeFilter($key): void {
        unset($this->filters[$key]);
    }

}
