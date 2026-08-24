<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$db = Database::getInstance();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if($action == 'get_latest') {
    $last = $db->fetchOne("SELECT * FROM announcements ORDER BY id DESC LIMIT 1");
    if(!$last) { echo json_encode(['success'=>false]); exit; }
    $dismissed = false;
    if(isLoggedIn()) {
        $check = $db->fetchOne("SELECT id FROM announcement_dismissed WHERE user_id = ? AND announcement_id = ?", [$_SESSION['user_id'], $last['id']]);
        if($check) $dismissed = true;
    }
    if(!$dismissed && !empty($_COOKIE['ann_dismissed_' . $last['id']])) {
        $dismissed = true;
    }
    if($dismissed) { echo json_encode(['success'=>false]); exit; }
    echo json_encode([
        'success'=>true,
        'id'=>$last['id'],
        'title'=>$last['title'],
        'content'=>$last['content'],
        'created_at'=>$last['created_at']
    ]);
} elseif($action == 'dismiss') {
    $last = $db->fetchOne("SELECT id FROM announcements ORDER BY id DESC LIMIT 1");
    if($last) {
        if(isLoggedIn()) {
            $userId = $_SESSION['user_id'];
            $exist = $db->fetchOne("SELECT id FROM announcement_dismissed WHERE user_id = ? AND announcement_id = ?", [$userId, $last['id']]);
            if(!$exist) {
                $db->insert('announcement_dismissed', ['user_id'=>$userId, 'announcement_id'=>$last['id']]);
            }
        }
        // Set cookie for 30 days for unregistered users or extra safety
        setcookie('ann_dismissed_' . $last['id'], '1', time() + 86400 * 30, '/');
    }
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false]);
}
?>
