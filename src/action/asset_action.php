<?php
require_once '../config/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'insert') {
    $stmt = $pdo->prepare("INSERT INTO assets (asset_code, asset_name, department)
                           VALUES (?, ?, ?)");
    $stmt->execute([$_POST['asset_code'], $_POST['asset_name'], $_POST['department']]);
    echo json_encode(['success' => true]);

} elseif ($action === 'update') {
    $stmt = $pdo->prepare("UPDATE assets SET asset_code=?, asset_name=?, department=?
                           WHERE id=?");
    $stmt->execute([$_POST['asset_code'], $_POST['asset_name'],
                    $_POST['department'], $_POST['id']]);
    echo json_encode(['success' => true]);

} elseif ($action === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM assets WHERE id=?");
    $stmt->execute([$_POST['id']]);
    echo json_encode(['success' => true]);

} else {
    echo json_encode(['success' => false, 'msg' => 'unknown action']);
}
?>