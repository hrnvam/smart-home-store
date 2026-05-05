<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/CartModel.php';
require_once __DIR__ . '/models/CatalogModel.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/CatalogController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';

$page   = $_GET['page']   ?? 'home';
$action = $_GET['action'] ?? 'index';

switch ($page) {
    case 'home':
        (new HomeController())->index();
        break;

    case 'catalog':
        $ctrl = new CatalogController();
        $ctrl->index();
        break;

    case 'product':
        (new CatalogController())->show();
        break;

    case 'cart':
        $ctrl = new CartController();
        match($action) {
            'add'           => $ctrl->add(),
            'update'        => $ctrl->update(),
            'remove'        => $ctrl->remove(),
            'checkout_ajax' => $ctrl->checkout_ajax(),
            'order'         => $ctrl->order(),
            default         => $ctrl->index(),
        };
        break;

    case 'auth':
        $ctrl = new AuthController();
        match($action) {
            'register' => $ctrl->register(),
            'logout'   => $ctrl->logout(),
            default    => $ctrl->login(),
        };
        break;

    case 'admin':
        $ctrl = new AdminController();
        match($action) {
            'create' => $ctrl->create(),
            'store'  => $ctrl->store(),
            'edit'   => $ctrl->edit(),
            'update' => $ctrl->update(),
            'delete' => $ctrl->delete(),
            default  => $ctrl->index(),
        };
        break;

    default:
        (new HomeController())->index();
}