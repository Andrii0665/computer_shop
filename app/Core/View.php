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
    
        $layoutPath = __DIR__ . "/../Views/$layout.php";
    
        if (!file_exists($layoutPath)) {
            $layoutPath = __DIR__ . "/../Views/layouts/$layout.php";
        }
    
        ob_start();
        require $layoutPath;
        echo ob_get_clean();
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