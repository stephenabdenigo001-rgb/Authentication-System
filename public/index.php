<?php
session_start();

require '../vendor/autoload.php';
require '../config/config.php';

spl_autoload_register(function ($class) {
    $paths = [
        "../app/controllers/$class.php",
        "../app/models/$class.php",
        "../app/core/$class.php"
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require $path;
        }
    }
});
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    $auth = new AuthController();
    $auth->checkAutoLogin();
}

require '../routes/web.php';