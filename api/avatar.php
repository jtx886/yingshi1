<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if(!isLoggedIn()) { echo json_encode(['success'=>false,'message'=>'请先登录']); exit; }

if(empty($_FILES['avatar']['name'])) {
    echo json_encode(['success'=>false,'message'=>'请选择图片']); exit;
}

$file = $_FILES['avatar'];
$allowed = ['image/jpeg','image/png','image/gif','image/webp'];
if(!in_array($file['type'], $allowed)) {
    echo json_encode(['success'=>false,'message'=>'仅支持 JPG/PNG/GIF/WebP 格式']); exit;
}
if($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['success'=>false,'message'=>'图片不能超过5MB']); exit;
}

$uploadDir = __DIR__ . '/../uploads/avatars/';
if(!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if(!$ext) {
    $extMap = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
    $ext = $extMap[$file['type']] ?? 'jpg';
}
$fileName = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
$filePath = $uploadDir . $fileName;

if(!move_uploaded_file($file['tmp_name'], $filePath)) {
    echo json_encode(['success'=>false,'message'=>'上传失败，请检查目录权限']); exit;
}

// Try to compress/resize with GD if available
if(function_exists('gd_info')) {
    try {
        $info = getimagesize($filePath);
        if($info && $info[0] > 512) {
            $src = null;
            switch($info['mime']) {
                case 'image/jpeg': $src = @imagecreatefromjpeg($filePath); break;
                case 'image/png': $src = @imagecreatefrompng($filePath); break;
                case 'image/gif': $src = @imagecreatefromgif($filePath); break;
                case 'image/webp': $src = @imagecreatefromwebp($filePath); break;
            }
            if($src) {
                $ratio = 512 / $info[0];
                $newW = 512;
                $newH = intval($info[1] * $ratio);
                $dst = imagecreatetruecolor($newW, $newH);
                // Preserve transparency for PNG/GIF
                if($info['mime'] == 'image/png' || $info['mime'] == 'image/gif') {
                    imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                }
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $info[0], $info[1]);
                // Save as JPG for consistency (smaller size)
                $jpgPath = preg_replace('/\.[^.]+$/', '.jpg', $filePath);
                imagejpeg($dst, $jpgPath, 85);
                imagedestroy($src);
                imagedestroy($dst);
                if($jpgPath !== $filePath) {
                    @unlink($filePath);
                    $fileName = pathinfo($jpgPath, PATHINFO_BASENAME);
                    $filePath = $jpgPath;
                }
            }
        }
    } catch(Exception $e) {
        // GD failed, keep original file
    }
}

// Build URL
$avatarUrl = SITE_URL . 'uploads/avatars/' . $fileName;

// Delete old avatar
$db = Database::getInstance();
$old = $db->fetchOne("SELECT avatar FROM users WHERE id = ?", [$_SESSION['user_id']]);
if($old && !empty($old['avatar'])) {
    $oldFile = basename($old['avatar']);
    $oldPath = $uploadDir . $oldFile;
    if(file_exists($oldPath) && is_file($oldPath)) {
        @unlink($oldPath);
    }
}

// Update database
$db->update('users', ['avatar' => $avatarUrl], 'id = ?', [$_SESSION['user_id']]);
$_SESSION['avatar'] = $avatarUrl;

echo json_encode(['success'=>true,'message'=>'头像更新成功','avatar'=>$avatarUrl]);
?>
