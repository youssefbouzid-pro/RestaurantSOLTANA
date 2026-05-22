<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$db = (new Database())->getConnection();

$stmt = $db->query("SELECT * FROM daily_packs WHERE is_available=1 ORDER BY price");
$packs = $stmt->fetchAll();

foreach($packs as &$pack) {
    $iStmt = $db->prepare("SELECT pi.*,d.name_ar,d.name_fr,d.price FROM pack_items pi LEFT JOIN dishes d ON pi.dish_id=d.id WHERE pi.pack_id=:pid");
    $iStmt->execute(['pid'=>$pack['id']]);
    $pack['items'] = $iStmt->fetchAll();
}

echo json_encode(["success"=>true,"data"=>$packs]);
?>