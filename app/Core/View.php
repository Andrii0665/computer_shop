<?php

class View
{
    public static function render(
        string $view,
        array $data = [],
        string $layout = 'layout'
    ): void {

        extract($data);

        $base = $GLOBALS['config']['base_url'];


        ob_start();

        require __DIR__ . "/../Views/$view.php";

        $content = ob_get_clean();


        require __DIR__ . "/../Views/$layout.php";
    }

        public static function redirect(string $path): void
    {
        header('Location: ' . $GLOBALS['config']['base_url'] . $path);
        exit;
    }
}