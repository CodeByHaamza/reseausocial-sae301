<?php

function current_user_id(): ?int
{
    if (isset($_SESSION['user']['id_user'])) {
        return (int) $_SESSION['user']['id_user'];
    }
    if (isset($_SESSION['user_id'])) {
        return (int) $_SESSION['user_id'];
    }
    return null;
}

function csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_verify(): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $submitted = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';
    return is_string($submitted) && $stored !== '' && hash_equals($stored, $submitted);
}

function avatar_url(?string $filename): string
{
    if (!empty($filename)) {
        $rel = 'public/assets/uploads/' . basename($filename);
        if (is_file(__DIR__ . '/../../' . $rel)) {
            return $rel;
        }
        $relPp = 'public/assets/uploads/pp/' . basename($filename);
        if (is_file(__DIR__ . '/../../' . $relPp)) {
            return $relPp;
        }
    }
    return 'public/assets/images/default.png';
}

function post_image_url(?string $filename): ?string
{
    if (!empty($filename)) {
        $rel = 'public/assets/uploads/' . basename($filename);
        if (is_file(__DIR__ . '/../../' . $rel)) {
            return $rel;
        }
    }
    return null;
}
