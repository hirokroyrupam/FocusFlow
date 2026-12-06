<?php
declare(strict_types=1);

namespace App\Core;

class Paginator
{
    public static function make(int $total, int $page, int $perPage): array
    {
        $pages = max(1, (int) ceil($total / $perPage));
        $page  = min(max(1, $page), $pages);
        $offset = ($page - 1) * $perPage;

        return [
            'total'   => $total,
            'page'    => $page,
            'pages'   => $pages,
            'perPage' => $perPage,
            'offset'  => $offset,
            'from'    => $total === 0 ? 0 : $offset + 1,
            'to'      => min($total, $offset + $perPage),
        ];
    }
}
