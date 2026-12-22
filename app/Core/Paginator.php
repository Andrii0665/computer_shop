<?php

class Paginator
{
    public static function calc(int $total, int $requestedPage, int $perPage): array
    {
        $pages = max(1, (int) ceil($total / $perPage));
        $page  = min($requestedPage, $pages);

        return [$page, $pages, ($page - 1) * $perPage];
    }
}