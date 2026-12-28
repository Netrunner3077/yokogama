<?php

declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\CartController;
use App\Controllers\CatalogController;
use App\Controllers\ErrorController;
use App\Controllers\HomeController;
use App\Controllers\OrderController;
use App\Controllers\PageController;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Router;
use Closure;
use Throwable;

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (PHP_SAPI === 'cli-server') {
    $path = rawurldecode(explode('?', $uri, 2)[0]);
    $assetPattern = '~\A/(?:css|js|img|fonts)/(?:[\w-]+/)*[\w-][\w.-]*\.(?:css|js|jpe?g|png|webp|gif|svg|ico|woff2?|ttf|eot)\z~i';
    if (preg_match($assetPattern, $path) && is_file(__DIR__ . $path)) {
        return false;
    }
}

require dirname(__DIR__) . '/src/autoload.php';

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);
date_default_timezone_set('UTC');

Auth::start();

$router = new Router();

$homeController = static fn (): HomeController => new HomeController();
$catalogController = static fn (): CatalogController => new CatalogController(Database::connection());
$cartController = static fn (): CartController => new CartController(Database::connection());
$bookingController = static fn (): BookingController => new BookingController(Database::connection());
$orderController = static fn (): OrderController => new OrderController(Database::connection());
$pageController = static fn (): PageController => new PageController(Database::connection());
$authController = static fn (): AuthController => new AuthController(Database::connection());
$accountController = static fn (): AccountController => new AccountController(Database::connection());
$adminController = static fn (): AdminController => new AdminController(Database::connection());

$action = static function (Closure $controller, string $methodName): Closure {
    return static function (...$arguments) use ($controller, $methodName): void {
        $instance = $controller();
        $instance->$methodName(...$arguments);
    };
};

$router->get('/', $action($homeController, 'index'));
$router->get('/catalog', $action($catalogController, 'index'));
$router->get('/sashimi', static function () use ($catalogController): void {
    $catalogController()->category('sashimi', 'Сашими', '刺身');
});
$router->get('/sushi', static function () use ($catalogController): void {
    $catalogController()->category('sushi', 'Суши', '寿司');
});
$router->get('/rolls', static function () use ($catalogController): void {
    $catalogController()->category('rolls', 'Роллы', '巻物');
});
$router->get('/pricelist', $action($pageController, 'pricelist'));
$router->get('/chat', $action($pageController, 'chat'));

$router->get('/cart', $action($cartController, 'index'));
$router->post('/cart/add', $action($cartController, 'add'));
$router->post('/cart/remove', $action($cartController, 'remove'));
$router->post('/cart/update', $action($cartController, 'update'));

$router->get('/order', $action($bookingController, 'index'));
$router->post('/process-order', $action($bookingController, 'store'));
$router->get('/takeaway', $action($orderController, 'index'));
$router->post('/process-takeaway', $action($orderController, 'store'));
$router->get('/payment/{token}', $action($orderController, 'payment'));
$router->post('/payment/{token}', $action($orderController, 'pay'));

$router->get('/auth', $action($authController, 'index'));
$router->post('/auth/login', $action($authController, 'login'));
$router->post('/auth/register', $action($authController, 'register'));
$router->post('/auth/logout', $action($authController, 'logout'));
$router->get('/account', $action($accountController, 'index'));

$router->get('/admin', $action($adminController, 'index'));
$router->get('/admin/product/new', $action($adminController, 'newProduct'));
$router->get('/admin/product/{id}', $action($adminController, 'editProduct'));
$router->post('/admin/product/save', $action($adminController, 'saveProduct'));
$router->post('/admin/product/{id}/availability', $action($adminController, 'toggleAvailability'));
$router->post('/admin/order/{id}/status', $action($adminController, 'updateOrderStatus'));
$router->post('/admin/booking/{id}/status', $action($adminController, 'updateBookingStatus'));

$router->redirect('/index.html', '/');
$router->redirect('/sashimi.html', '/sashimi');
$router->redirect('/sushi.html', '/sushi');
$router->redirect('/rolls.html', '/rolls');
$router->redirect('/catalog.html', '/catalog');
$router->redirect('/pricelist.html', '/pricelist');
$router->redirect('/order.html', '/order');
$router->redirect('/takeaway.html', '/takeaway');
$router->redirect('/chat.html', '/chat');
$router->redirect('/cart.html', '/cart');
$router->redirect('/auth.html', '/auth');
$router->redirect('/account.html', '/account');
$router->redirect('/admin.html', '/admin');
$router->get('/{slug}.html', static function (string $slug): void {
    $destination = '/' . rawurlencode($slug);
    $query = $_SERVER['QUERY_STRING'] ?? '';
    if ($query !== '' && strpbrk($query, "\r\n") === false) {
        $destination .= '?' . $query;
    }
    header('Location: ' . $destination, true, 301);
});

header('Content-Type: text/html; charset=UTF-8');

$errorController = new ErrorController();
$headRequest = $method === 'HEAD';
if ($headRequest) {
    ob_start();
}

try {
    $router->dispatch($uri, $method, $errorController->notFound(...));
} catch (Throwable $exception) {
    $errorController->serverError($exception);
} finally {
    if ($headRequest) {
        ob_end_clean();
    }
}
