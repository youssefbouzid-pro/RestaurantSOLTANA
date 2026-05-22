<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$endpoint = $_GET['endpoint'] ?? '';

switch($endpoint) {
    case 'auth': require_once __DIR__.'/controllers/AuthController.php'; break;
    case 'dishes': require_once __DIR__.'/controllers/DishController.php'; break;
    case 'orders': require_once __DIR__.'/controllers/OrderController.php'; break;
    case 'reservations': require_once __DIR__.'/controllers/ReservationController.php'; break;
    case 'packs': require_once __DIR__.'/controllers/PackController.php'; break;
    case 'stats': require_once __DIR__.'/controllers/StatsController.php'; break;
    default: http_response_code(404); echo json_encode(["success"=>false,"message"=>"Not found"]);
}
?>