<?php

declare(strict_types=1);

const UPLOAD_DIR = __DIR__ . '/../../public/assets/uploads/';
const UPLOAD_MAX_BYTES = 5 * 1024 * 1024;

function is_development(): bool
{
    return getenv('APP_ENV') === 'development';
}

function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/* ------------------------------------------------------------- session */

function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure'   => ($_SERVER['HTTPS'] ?? '') === 'on',
            'use_strict_mode' => true,
        ]);
    }
}

function current_user_id(): ?int
{
    return isset($_SESSION['user']['id_user']) ? (int) $_SESSION['user']['id_user'] : null;
}

function csrf_token(): string
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify(): bool
{
    $submitted = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';
    return is_string($submitted) && $stored !== '' && hash_equals($stored, $submitted);
}

/* ----------------------------------------------------------- affichage */

function show_error(int $code, string $message): void
{
    http_response_code($code);
    require __DIR__ . '/../views/error.php';
}

/** Un bouton qui modifie quelque chose : toujours un POST avec son jeton, jamais un lien. */
function post_button(string $query, string $label, string $class, string $confirm = ''): string
{
    $guard = $confirm === '' ? '' : ' onsubmit="return confirm(' . e(json_encode($confirm)) . ')"';
    return '<form method="post" class="inline-form" action="index.php?' . e($query) . '"' . $guard . '>'
        . csrf_field() . '<button type="submit" class="' . e($class) . '">' . e($label) . '</button></form>';
}

/** « 1 commentaire », « 3 commentaires » : en français, zéro reste au singulier. */
function plural(int $count, string $word): string
{
    return $count . ' ' . $word . ($count > 1 ? 's' : '');
}

function format_date(string $date, string $format = 'd/m/Y à H:i'): string
{
    return date($format, strtotime($date));
}

/* -------------------------------------------------------------- images */

function upload_url(?string $filename): ?string
{
    $name = basename((string) $filename);
    return $name !== '' && is_file(UPLOAD_DIR . $name) ? 'public/assets/uploads/' . rawurlencode($name) : null;
}

/** La photo du membre ou, s'il n'en a pas, son initiale sur une couleur tirée de son pseudo. */
function avatar_url(?string $filename, string $username): string
{
    return upload_url($filename) ?? 'data:image/svg+xml,' . rawurlencode(sprintf(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="hsl(%d 62%% 42%%)"/>'
        . '<text x="32" y="33" font-family="system-ui,sans-serif" font-size="30" font-weight="600" fill="#fff"'
        . ' text-anchor="middle" dominant-baseline="central">%s</text></svg>',
        crc32($username) % 360,
        e(mb_strtoupper(mb_substr($username, 0, 1))),
    ));
}

/**
 * Enregistre une image envoyée et rend son nom. L'extension vient du contenu
 * du fichier, pas du nom choisi par le visiteur.
 */
function store_image(array $file, string $prefix): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || $file['size'] > UPLOAD_MAX_BYTES) {
        throw new InvalidArgumentException("L'image n'a pas pu être reçue (5 Mo au maximum).");
    }
    $extension = [
        IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif',
    ][@getimagesize($file['tmp_name'])[2] ?? 0] ?? null;
    if ($extension === null) {
        throw new InvalidArgumentException('Ce fichier n\'est pas une image JPG, PNG, WEBP ou GIF.');
    }
    $name = $prefix . '_' . bin2hex(random_bytes(12)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
        throw new RuntimeException("Impossible d'enregistrer $name");
    }
    return $name;
}
