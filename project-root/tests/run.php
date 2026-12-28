<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Env;
use App\Core\Router;

require dirname(__DIR__) . '/src/autoload.php';

$passed = 0;
$failed = 0;
$messages = [];

function check(bool $condition, string $label): void
{
    global $passed, $failed, $messages;
    if ($condition) {
        $passed++;
        $messages[] = 'PASS: ' . $label;
        return;
    }
    $failed++;
    $messages[] = 'FAIL: ' . $label;
}

function expectThrows(callable $callback): bool
{
    try {
        $callback();
    } catch (Throwable $exception) {
        return true;
    }

    return false;
}

putenv('YOKOHAMA_TEST_ENV=value');
check(Env::get('YOKOHAMA_TEST_ENV') === 'value', 'Env::get returns value');
putenv('YOKOHAMA_TEST_ENV');
check(expectThrows(static fn () => Env::get('YOKOHAMA_TEST_ENV')), 'Env::get throws for missing variable');
check(Env::optional('YOKOHAMA_TEST_ENV') === null, 'Env::optional returns null');
check(e('<tag>') === '&lt;tag&gt;', 'e() escapes html');

$router = new Router();
$captured = [];
$router->get('/plain', static function () use (&$captured): void {
    $captured[] = 'get';
});
$router->post('/submit', static function () use (&$captured): void {
    $captured[] = 'post';
});
$router->get('/item/{id}', static function (string $id) use (&$captured): void {
    $captured[] = 'item:' . $id;
});
$router->put('/api/item/{id}', static function (string $id) use (&$captured): void {
    $captured[] = 'put:' . $id;
});
$router->delete('/api/item/{id}', static function (string $id) use (&$captured): void {
    $captured[] = 'delete:' . $id;
});
$router->redirect('/old', '/new');

$notFoundCalls = 0;
$notFound = static function () use (&$notFoundCalls): void {
    $notFoundCalls++;
};

$router->dispatch('/plain', 'GET', $notFound);
check($captured === ['get'], 'Router GET exact route');

$router->dispatch('/submit', 'POST', $notFound);
check($captured === ['get', 'post'], 'Router POST exact route');

$router->dispatch('/item/42?x=1', 'GET', $notFound);
check($captured[2] === 'item:42', 'Router dynamic parameter');

$router->dispatch('/api/item/7', 'PUT', $notFound);
$router->dispatch('/api/item/7', 'DELETE', $notFound);
check($captured[3] === 'put:7' && $captured[4] === 'delete:7', 'Router PUT and DELETE');

$router->dispatch('/plain', 'POST', $notFound);
check($notFoundCalls === 1, 'Router returns 404 for method without route');

$router->dispatch('/plain/', 'GET', $notFound);
check($notFoundCalls === 1, 'Router canonical trailing slash does not invoke 404');

$router->dispatch('/old', 'GET', $notFound);
check($notFoundCalls === 1, 'Router redirect route does not invoke 404');

Auth::start();
$token = Auth::csrfToken();
check(strlen($token) === 64, 'Auth CSRF token generated');
$post = ['_csrf' => $token];
$previousPost = $_POST;
$_POST = $post;
check(Auth::verifyCsrf(), 'Auth CSRF verification from POST');
$_POST = ['_csrf' => 'wrong'];
check(!Auth::verifyCsrf(), 'Auth CSRF rejects wrong token');
$_POST = [];
$_SERVER['HTTP_X_CSRF_TOKEN'] = $token;
check(Auth::verifyCsrf(), 'Auth CSRF verification from header');
unset($_SERVER['HTTP_X_CSRF_TOKEN']);
$_POST = $previousPost;

Auth::flash('success', 'ok');
check(Auth::hasFlashes(), 'Auth flash is stored');
$flashes = Auth::flashes();
check(($flashes[0]['message'] ?? '') === 'ok', 'Auth flash is consumed');
check(Auth::flashes() === [], 'Auth flashes are cleared after reading');

foreach ($messages as $message) {
    echo $message . PHP_EOL;
}
echo sprintf('Tests: %d passed, %d failed', $passed, $failed) . PHP_EOL;

exit($failed === 0 ? 0 : 1);
