<?php

declare(strict_types=1);

// Jalankan: php -S localhost:8000 -t public
require __DIR__ . '/../bootstrap.php';

use App\Exceptions\ApiException;
use App\Http\ConcertController;
use App\Http\OrderController;
use App\Repositories\JsonConcertRepository;
use App\Repositories\JsonOrderRepository;
use App\Services\TicketingService;

header('Content-Type: application/json; charset=utf-8');

// Dependency injection via constructor: repository -> service -> controller
$dataDir = __DIR__ . '/../storage';
$service = new TicketingService(
    new JsonConcertRepository($dataDir . '/concerts.json'),
    new JsonOrderRepository($dataDir . '/orders.json'),
);
$concerts = new ConcertController($service);
$orders = new OrderController($service);

$method = $_SERVER['REQUEST_METHOD'];
$path = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$body = json_decode((string) file_get_contents('php://input'), true) ?? [];

$routes = [
    ['GET', '#^/api/concerts$#', fn () => $concerts->index()],
    ['GET', '#^/api/concerts/(\d+)$#', fn ($id) => $concerts->show((int) $id)],
    ['POST', '#^/api/orders$#', fn () => $orders->store($body)],
    ['GET', '#^/api/orders/(\d+)$#', fn ($id) => $orders->show((int) $id)],
    ['POST', '#^/api/orders/(\d+)/pay$#', fn ($id) => $orders->pay((int) $id)],
    ['POST', '#^/api/orders/(\d+)/cancel$#', fn ($id) => $orders->cancel((int) $id)],
];

try {
    foreach ($routes as [$m, $pattern, $handler]) {
        if ($m === $method && preg_match($pattern, $path, $match)) {
            [$status, $payload] = $handler($match[1] ?? null);
            http_response_code($status);
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }
    }
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan.']);
} catch (ApiException $e) {
    http_response_code($e->statusCode());
    echo json_encode($e->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
