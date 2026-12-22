<?php

class View
{
    public static function render(string $view, array $data = [], string $layout = 'layout'): void
    {
        extract($data);
        $base = $GLOBALS['config']['base_url'];

        ob_start();
        require __DIR__ . "/../Views/$view.php";
        $content = ob_get_clean();

        ob_start();
        require __DIR__ . "/../Views/$layout.php";
        echo ob_get_clean();
    }

    public static function fragment(string $view, array $data = []): void
    {
        extract($data);
        $base = $GLOBALS['config']['base_url'];

        require __DIR__ . "/../Views/$view.php";
    }

    public static function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    public static function redirect(string $path): void
    {
        header('Location: ' . $GLOBALS['config']['base_url'] . $path);
        exit;
    }

    public static function notFound(): void
    {
        http_response_code(404);
        self::render('pages/404', ['title' => '404'], 'layout_plain');
    }
}