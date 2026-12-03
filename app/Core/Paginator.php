<?php

declare(strict_types=1);

namespace App\Core;

final readonly class Paginator
{
    public int $totalItems;
    public int $perPage;
    public int $currentPage;
    public int $totalPages;
    public int $offset;

    public function __construct(int $totalItems, int $perPage = 15, int $requestedPage = 1)
    {
        $this->totalItems = max(0, $totalItems);
        $this->perPage = max(1, $perPage);
        $this->totalPages = max(1, (int) ceil($this->totalItems / $this->perPage));
        $this->currentPage = min(max(1, $requestedPage), $this->totalPages);
        $this->offset = ($this->currentPage - 1) * $this->perPage;
    }

    public function hasPages(): bool
    {
        return $this->totalPages > 1;
    }

    public function firstItem(): int
    {
        return $this->totalItems === 0 ? 0 : $this->offset + 1;
    }

    public function lastItem(): int
    {
        return min($this->totalItems, $this->offset + $this->perPage);
    }

    public function url(int $page, array $queryParams = []): string
    {
        $params = array_merge($queryParams, ['page' => $page]);
        unset($params['url']);
        return '?' . http_build_query($params);
    }

    public function render(array $queryParams = []): string
    {
        if ($this->totalItems === 0) {
            return '';
        }

        $paginator = $this;
        ob_start();
        require dirname(__DIR__, 2) . '/resources/views/layouts/partials/pagination.php';
        return (string) ob_get_clean();
    }
}