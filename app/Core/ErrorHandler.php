<?php

class ErrorHandler
{
    private static bool $debug = false;

    public static function register(bool $debug): void
    {
        self::$debug = $debug;

        set_exception_handler([self::class, 'handle']);

        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            if (!(error_reporting() & $severity) || ($severity & (E_DEPRECATED | E_USER_DEPRECATED))) {
                return false;
            }
            throw new ErrorException($message, 0, $severity, $file, $line);
        });

        register_shutdown_function(static function (): void {
            $e = error_get_last();

            if ($e !== null && in_array($e['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                self::handle(new ErrorException($e['message'], 0, $e['type'], $e['file'], $e['line']));
            }
        });
    }

    public static function handle(Throwable $e): void
    {
        error_log(sprintf(
            "[%s] %s: %s in %s:%d\nURI: %s\n%s",
            date('Y-m-d H:i:s'),
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $_SERVER['REQUEST_URI'] ?? '-',
            $e->getTraceAsString()
        ));

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        if (!headers_sent()) {
            http_response_code(500);
        }

        $details = self::$debug
            ? get_class($e) . ': ' . $e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine() . "\n\n" . $e->getTraceAsString()
            : null;

        try {
            View::render('pages/500', ['title' => '500', 'details' => $details], 'layout_plain');
        } catch (Throwable $inner) {
            echo '<h1>500 - Server Error</h1><p>Something went wrong. Please try again later.</p>';

            if (self::$debug) {
                echo '<pre>' . htmlspecialchars(
                    $details . "\n\nWhile rendering the error page:\n"
                    . $inner->getMessage() . ' in ' . $inner->getFile() . ':' . $inner->getLine()
                ) . '</pre>';
            }
        }
    }
}