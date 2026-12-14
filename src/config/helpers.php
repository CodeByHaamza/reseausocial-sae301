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
