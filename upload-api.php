<?php
/**
 * 龙龙图片上传接口（供新站 Cloudflare Worker 转发调用）
 * 图片落盘到本机 uploads/年月/，返回 https://lq520.cn/uploads/... 直链
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, X-Upload-Token');
header('Access-Control-Allow-Methods: POST, OPTIONS');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    fail('只接受 POST', 405);
}

$TOKEN = '%%TOKEN%%';
$DIR   = __DIR__ . '/uploads';
$BASE  = 'https://lq520.cn/uploads';
$MAX   = 8 * 1024 * 1024;

$tok = $_SERVER['HTTP_X_UPLOAD_TOKEN'] ?? ($_POST['token'] ?? '');
if (!is_string($tok) || !hash_equals($TOKEN, $tok)) {
    fail('口令不对', 403);
}

if (!isset($_FILES['file']) || !is_array($_FILES['file'])) {
    fail('没有收到文件字段 file', 400);
}
$f = $_FILES['file'];
if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    fail('上传出错，错误码 ' . ($f['error'] ?? 'unknown'), 400);
}
if (($f['size'] ?? 0) > $MAX) {
    fail('图片超过 8MB，压小一点再传', 413);
}

$mime = '';
if (function_exists('finfo_open')) {
    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($fi, $f['tmp_name']) ?: '';
    finfo_close($fi);
}
if ($mime === '') {
    $mime = (string)($f['type'] ?? '');
}
if (!preg_match('#^image/(jpeg|png|webp|gif)$#', $mime)) {
    fail('只能传 jpg/png/webp/gif 图片', 415);
}

$extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
$ext = $extMap[$mime];

$ym  = date('Ym');
$dir = $DIR . '/' . $ym;
if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
    fail('建目录失败', 500);
}

$name = bin2hex(random_bytes(16)) . '.' . $ext;
$dst  = $dir . '/' . $name;
if (!move_uploaded_file($f['tmp_name'], $dst)) {
    fail('保存失败', 500);
}
@chmod($dst, 0644);

echo json_encode([
    'ok'   => true,
    'url'  => $BASE . '/' . $ym . '/' . $name,
    'size' => filesize($dst),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
exit;

function fail(string $msg, int $code = 400): void
{
    http_response_code($code);
    echo json_encode(['ok' => false, 'err' => $msg], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
