<?php
class ErrorHandler
{
    public static function init(): void
    {
        ini_set('display_errors', '0');
        ini_set('zend.exception_ignore_args', '1');
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    public static function log(string $message): void
    {
        $logFile = __DIR__ . '/../../logs/error.log';
        $date = date('Y-m-d H:i:s');
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
        $traceStr = '';
        foreach (array_slice($trace, 0, 5) as $i => $frame) {
            $traceStr .= sprintf(
                "#%d %s(%d): %s\n",
                $i,
                $frame['file'] ?? 'unknown',
                $frame['line'] ?? 0,
                $frame['function'] ?? 'unknown'
            );
        }
        $entry = "[$date] $message\n$traceStr\n" . str_repeat('-', 80) . "\n";
        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool
    {
        self::log("ERROR [$errno]: $errstr in $errfile:$errline");
        return true;
    }

    public static function handleException(Throwable $e): void
    {
        self::log((string) $e);
        http_response_code(500);
        if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
            header('Content-Type: application/json; charset=utf-8');
            echo '{"error":"Ошибка сервера"}';
            return;
        }
        echo 'Ошибка сервера';
    }

    public static function handleShutdown(): void
    {
        $error = error_get_last();
        if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR])) {
            self::log("FATAL: {$error['message']} in {$error['file']}:{$error['line']}");
        }
    }
}
