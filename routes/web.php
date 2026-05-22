<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = '/authsystem/public';
$route = str_replace($base, '', $path);
$method = $_SERVER['REQUEST_METHOD'];

switch ($route) {

    case '':
    case '/':
    case '/login':
        (new AuthController())->login();
        break;

    case '/register':
        (new AuthController())->register();
        break;

    case '/dashboard':
        (new DashboardController())->index();
        break;

    case '/logout':
        (new AuthController())->logout();
        break;

    case '/verify-email':
        (new AuthController())->verifyEmail();
        break;

    // =========================================================================
    // PASSWORD RESET ROUTES
    // =========================================================================
    
    case '/forgot-password':
        if ($method === 'POST') {
            (new AuthController())->handleForgotRequest();
        } else {
            (new AuthController())->showForgotForm();
        }
        break;

    case '/reset-password':
        if ($method === 'POST') {
            (new AuthController())->handleResetSubmit();
        } else {
            (new AuthController())->showResetForm();
        }
        break;

    default:
        echo "404 Not Found";
}