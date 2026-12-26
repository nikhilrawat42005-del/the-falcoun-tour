<?php
// Block direct browser access
if (basename($_SERVER['PHP_SELF'] ?? '') === 'mail-config.php') {
    http_response_code(403);
    exit('Forbidden');
}

// ============================================================
// The Falcon Tour — Environment-Backed SMTP Configuration
// Reads credentials from root `.env` or server environment vars.
// ============================================================
(function () {
    $envPath = dirname(__DIR__) . '/.env';
    if (!is_file($envPath) || !is_readable($envPath)) {
        return;
    }
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || $trimmed[0] === '#') {
            continue;
        }
        $eqPos = strpos($trimmed, '=');
        if ($eqPos === false) {
            continue;
        }
        $key = trim(substr($trimmed, 0, $eqPos));
        $val = trim(substr($trimmed, $eqPos + 1));
        if (
            strlen($val) >= 2 &&
            (($val[0] === '"' && $val[strlen($val) - 1] === '"') ||
             ($val[0] === "'" && $val[strlen($val) - 1] === "'"))
        ) {
            $val = substr($val, 1, -1);
        }
        if ($key !== '' && getenv($key) === false && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $val;
            $_SERVER[$key] = $val;
            @putenv($key . '=' . $val);
        }
    }
})();

function falcon_env(string $key, string $default = ''): string {
    $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($val === false || $val === null) {
        return $default;
    }
    return trim((string) $val);
}

define('SMTP_HOST', falcon_env('SMTP_HOST', 'smtp.gmail.com'));
define('SMTP_PORT', (int) falcon_env('SMTP_PORT', '587'));
define('SMTP_USER', falcon_env('SMTP_USER', 'thefalcontour@gmail.com'));
define('SMTP_PASS', falcon_env('SMTP_PASS', ''));

define('MAIL_FROM', falcon_env('MAIL_FROM', 'thefalcontour@gmail.com'));
define('MAIL_FROM_NAME', falcon_env('MAIL_FROM_NAME', 'The Falcon Tour'));
define('MAIL_TO', falcon_env('MAIL_TO', 'manishrawat@thefalcontour.com'));
