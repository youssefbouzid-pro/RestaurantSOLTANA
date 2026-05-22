<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$db = (new Database())->getConnection();
$auth = new AuthMiddleware();
$auth->verifyAdmin();

$action = $_GET['action'] ?? '';

if ($action === 'dashboard') {
    $totalSales = $db->query("SELECT SUM(total_amount) as total, COUNT(*) as count FROM orders WHERE status!='cancelled'")->fetch();
    $today = date('Y-m-d');
    $todayStats = $db->prepare("SELECT COUNT(CASE WHEN DATE(order_date)=:t THEN 1 END) as orders, SUM(CASE WHEN DATE(order_date)=:t THEN total_amount ELSE 0 END) as rev FROM orders");
    $todayStats->execute(['t'=>$today]);
    $todayData = $todayStats->fetch();
    
    $popular = $db->query("SELECT d.name_ar,d.name_fr,COUNT(oi.id) as count FROM order_items oi JOIN dishes d ON oi.dish_id=d.id GROUP BY oi.dish_id ORDER BY count DESC LIMIT 5")->fetchAll();
    $recent = $db->query("SELECT o.*,u.first_name,u.last_name FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.order_date DESC LIMIT 10")->fetchAll();
    $resCount = $db->prepare("SELECT COUNT(*) as c FROM reservations WHERE DATE(reservation_date)=:t");
    $resCount->execute(['t'=>$today]);
    
    echo json_encode(["success"=>true,"data"=>[
        "total_sales"=>$totalSales['total']??0,"total_orders"=>$totalSales['count']??0,
        "orders_today"=>$todayData['orders']??0,"revenue_today"=>$todayData['rev']??0,
        "reservations_today"=>$resCount->fetch()['c']??0,
        "popular_dishes"=>$popular,"recent_orders"=>$recent
    ]]);
} else {
    echo json_encode(["success"=>false,"message"=>"Invalid"]);
}
?>