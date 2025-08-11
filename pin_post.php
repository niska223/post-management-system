<?php
require_once 'functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['pinned'])) {
    $id = (int)$_POST['id'];
    $pinned = (int)$_POST['pinned'];
    if (setPinStatus($id, $pinned)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}
echo json_encode(['success' => false]);
exit;
