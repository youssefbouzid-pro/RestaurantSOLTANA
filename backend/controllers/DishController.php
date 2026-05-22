<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$db = (new Database())->getConnection();
$auth = new AuthMiddleware();
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'getAll') {
        $query = "SELECT d.*,c.name_ar as category_ar,c.name_fr as category_fr FROM dishes d LEFT JOIN categories c ON d.category_id=c.id ORDER BY d.is_popular DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        echo json_encode(["success"=>true,"data"=>$stmt->fetchAll()]);
    } elseif ($action === 'getCategories') {
        $stmt = $db->query("SELECT * FROM categories ORDER BY display_order");
        echo json_encode(["success"=>true,"data"=>$stmt->fetchAll()]);
    } elseif ($action === 'popular') {
        $stmt = $db->query("SELECT * FROM dishes WHERE is_popular=1 AND is_available=1 LIMIT 8");
        echo json_encode(["success"=>true,"data"=>$stmt->fetchAll()]);
    }
} else {
    $auth->verifyAdmin();
    $data = json_decode(file_get_contents("php://input"), true);
    
    if ($action === 'create') {
        $query = "INSERT INTO dishes (category_id,name_ar,name_fr,description_ar,description_fr,price,image,is_popular,preparation_time,calories) VALUES (:category_id,:name_ar,:name_fr,:description_ar,:description_fr,:price,:image,:is_popular,:preparation_time,:calories)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            'category_id'=>$data['category_id'],'name_ar'=>$data['name_ar'],'name_fr'=>$data['name_fr'],
            'description_ar'=>$data['description_ar'],'description_fr'=>$data['description_fr'],
            'price'=>$data['price'],'image'=>$data['image'] ?? '','is_popular'=>$data['is_popular']??0,
            'preparation_time'=>$data['preparation_time']??30,'calories'=>$data['calories']??null
        ]);
        echo json_encode(["success"=>true,"message"=>"Dish created","id"=>$db->lastInsertId()]);
    } elseif ($action === 'delete' && $id) {
        $db->prepare("DELETE FROM dishes WHERE id=:id")->execute(['id'=>$id]);
        echo json_encode(["success"=>true,"message"=>"Deleted"]);
    } else {
        echo json_encode(["success"=>false,"message"=>"Invalid"]);
    }
}
?>