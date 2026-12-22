<?php

declare(strict_types=1);

// page => action => [contrôleur, méthode]. « index » est l'action par défaut.
$routes = [
    'home'          => ['index' => ['Home', 'index']],
    'login'         => ['index' => ['Auth', 'login'], 'submit' => ['Auth', 'loginPost']],
    'register'      => ['index' => ['Auth', 'register'], 'submit' => ['Auth', 'registerPost']],
    'logout'        => ['index' => ['Auth', 'logout']],
    'profile'       => [
        'index'          => ['Profile', 'index'],
        'show'           => ['Profile', 'show'],
        'updatePseudo'   => ['Profile', 'updatePseudo'],
        'updateBio'      => ['Profile', 'updateBio'],
        'updateAvatar'   => ['Profile', 'updateAvatar'],
        'delete-account' => ['Profile', 'deleteAccount'],
    ],
    'post'          => [
        'show'    => ['Post', 'show'],
        'create'  => ['Post', 'create'],
        'delete'  => ['Post', 'delete'],
        'like'    => ['Post', 'like'],
        'unlike'  => ['Post', 'unlike'],
        'comment' => ['Post', 'addComment'],
    ],
    'friend'        => ['follow' => ['Friend', 'follow'], 'unfollow' => ['Friend', 'unfollow']],
    'messages'      => ['index' => ['Message', 'index']],
    'sendMessage'   => ['index' => ['Message', 'send']],
    'fetchMessages' => ['index' => ['Message', 'fetch']],
    'searchUsers'   => ['index' => ['User', 'searchUsers']],
    'admin'         => [
        'index'        => ['Admin', 'dashboard'],
        'dashboard'    => ['Admin', 'dashboard'],
        'block-post'   => ['Admin', 'blockPost'],
        'unblock-post' => ['Admin', 'unblockPost'],
    ],
];

[$page, $action] = [$_GET['page'] ?? 'home', $_GET['action'] ?? 'index'];
$route = is_string($page) && is_string($action) ? $routes[$page][$action] ?? null : null;
if ($route === null) {
    throw new HttpError(404, 'Page introuvable.');
}

[$name, $method] = $route;
$class = $name . 'Controller';
require_once __DIR__ . "/src/controllers/$class.php";
(new $class())->$method();
