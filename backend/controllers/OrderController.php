<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$db = (new Database())->getConnection();
$auth = new AuthMiddleware();
$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create') {
    $user = $auth->verifyToken();
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (empty($data['items'])) { echo json_encode(["success"=>false,"message"=>"Items required"]); exit; }
    
    $order_number = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1,9999),4,'0',STR_PAD_LEFT);
    $total = 0;
    foreach($data['items'] as $item) $total += $item['unit_price'] * $item['quantity'];
    $total += $data['delivery_fee'] ?? 0;
    
    $db->beginTransaction();
    try {
        $stmt = $db->prepare("INSERT INTO orders (user_id,order_number,total_amount,payment_method,delivery_address,notes) VALUES (:user_id,:order_number,:total,:payment,:address,:notes)");
        $stmt->execute(['user_id'=>$user['user_id'],'order_number'=>$order_number,'total'=>$total,'payment'=>$data['payment_method']??'cash','address'=>$data['delivery_address']??'','notes'=>$data['notes']??'']);
        $order_id = $db->lastInsertId();
        
        $itemStmt = $db->prepare("INSERT INTO order_items (order_id,dish_id,pack_id,item_type,name,quantity,unit_price,subtotal) VALUES (:order_id,:dish_id,:pack_id,:type,:name,:qty,:price,:sub)");
        foreach($data['items'] as $item) {
            $itemStmt->execute(['order_id'=>$order_id,'dish_id'=>$item['dish_id']??null,'pack_id'=>$item['pack_id']??null,'type'=>$item['item_type'],'name'=>$item['name'],'qty'=>$item['quantity'],'price'=>$item['unit_price'],'sub'=>$item['unit_price']*$item['quantity']]);
        }
        $db->commit();
        echo json_encode(["success"=>true,"message"=>"Order placed","order_number"=>$order_number]);
    } catch(Exception $e) {
        $db->rollBack();
        echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user = $auth->verifyToken();
    if ($user['role'] === 'admin') {
        $stmt = $db->query("SELECT o.*,u.first_name,u.last_name,u.email FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.order_date DESC");
    } else {
        $stmt = $db->prepare("SELECT * FROM orders WHERE user_id=:uid ORDER BY order_date DESC");
        $stmt->execute(['uid'=>$user['user_id']]);
    }
    $orders = $stmt->fetchAll();
    foreach($orders as &$o) {
        $iStmt = $db->prepare("SELECT * FROM order_items WHERE order_id=:oid");
        $iStmt->execute(['oid'=>$o['id']]);
        $o['items'] = $iStmt->fetchAll();
    }
    echo json_encode(["success"=>true,"data"=>$orders]);
}
?>