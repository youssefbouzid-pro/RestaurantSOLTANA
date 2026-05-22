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
    
    if (empty($data['guest_name']) || empty($data['reservation_date']) || empty($data['reservation_time']) || empty($data['number_of_guests'])) {
        echo json_encode(["success"=>false,"message"=>"Required fields missing"]); exit;
    }
    
    $res_number = 'RES-' . date('Ymd') . '-' . str_pad(rand(1,9999),4,'0',STR_PAD_LEFT);
    $stmt = $db->prepare("INSERT INTO reservations (user_id,reservation_number,guest_name,guest_email,guest_phone,reservation_date,reservation_time,number_of_guests,table_preference,special_requests) VALUES (:uid,:num,:name,:email,:phone,:date,:time,:guests,:pref,:req)");
    $stmt->execute([
        'uid'=>$user['user_id'],'num'=>$res_number,'name'=>$data['guest_name'],'email'=>$data['guest_email'],
        'phone'=>$data['guest_phone'],'date'=>$data['reservation_date'],'time'=>$data['reservation_time'],
        'guests'=>$data['number_of_guests'],'pref'=>$data['table_preference']??'','req'=>$data['special_requests']??''
    ]);
    echo json_encode(["success"=>true,"message"=>"Reserved","reservation_number"=>$res_number]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user = $auth->verifyToken();
    if ($user['role'] === 'admin') {
        $stmt = $db->query("SELECT r.*,u.first_name,u.last_name FROM reservations r LEFT JOIN users u ON r.user_id=u.id ORDER BY r.reservation_date DESC, r.reservation_time DESC");
    } else {
        $stmt = $db->prepare("SELECT * FROM reservations WHERE user_id=:uid ORDER BY reservation_date DESC");
        $stmt->execute(['uid'=>$user['user_id']]);
    }
    echo json_encode(["success"=>true,"data"=>$stmt->fetchAll()]);
}
?>