<?php
declare(strict_types=1);
namespace App\Core;

final class View
{
    public static function render(string $page, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = dirname(__DIR__, 2) . '/views/' . $page . '.php';
        if (!is_file($viewFile)) { http_response_code(404); exit('Tela não encontrada.'); }
        require dirname(__DIR__, 2) . '/views/layout.php';
    }
}
