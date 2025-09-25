<?php
ini_set('session.save_handler', 'redis');
ini_set('session.save_path', 'tcp://redis:6379');
// Nhận session id từ query nếu có
if (!empty($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']);
}
session_start();
$token = $_POST['csrf_token'] ?? "";
if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(403);
    echo "CSRF validation failed";
    exit;
}
require_once 'models/UserModel.php';
$userModel = new UserModel();

$user = NULL; //Add new user
$id = NULL;

if (!empty($_POST['id'])) {
    $id = $_POST['id'];
    $userModel->deleteUserById($id);//Delete existing user
}
header('location: list_users.php');
?>