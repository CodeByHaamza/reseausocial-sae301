<?php

declare(strict_types=1);

require_once __DIR__ . '/src/config/database.php';
require_once __DIR__ . '/src/config/helpers.php';
require_once __DIR__ . '/src/controllers/Controller.php';

ini_set('display_errors', is_development() ? '1' : '0');
start_session();

try {
    require __DIR__ . '/routes.php';
} catch (HttpError $error) {
    show_error($error->getCode(), $error->getMessage());
} catch (Throwable $error) {
    error_log((string) $error);
    show_error(500, is_development() ? $error->getMessage() : 'Une erreur est survenue. Veuillez réessayer plus tard.');
}
