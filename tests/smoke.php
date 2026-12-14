<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/User.php';
require_once __DIR__ . '/../src/models/Post.php';
require_once __DIR__ . '/../src/models/Admin.php';

$userModel = new User();
$postModel = new Post();
$adminModel = new Admin();

$alice = $userModel->verifyLogin('alice@example.com', 'password');
if (!$alice || $alice['username'] !== 'alice') {
    fwrite(STDERR, "FAIL: demo user login failed for alice@example.com\n");
    exit(1);
}

$admin = $adminModel->verifyLogin('admin@reseau.local', 'password');
if (!$admin) {
    fwrite(STDERR, "FAIL: demo admin login failed\n");
    exit(1);
}

$feed = $postModel->getFeed((int) $alice['id_user'], 10);
if (count($feed) === 0) {
    fwrite(STDERR, "FAIL: expected non-empty feed for alice\n");
    exit(1);
}

$all = $postModel->getAllPosts(10, 0);
if (count($all) === 0) {
    fwrite(STDERR, "FAIL: expected seeded tweets\n");
    exit(1);
}

echo "OK: SocialFlow integration smoke tests passed (" . count($feed) . " feed items, " . count($all) . " total posts).\n";
