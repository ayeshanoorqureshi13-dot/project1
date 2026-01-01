<?php
require_once '../db.php';
require_once '../auth.php';

$auth = new Auth($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    $result = $auth->login($username, $password);
    
    if ($result['success']) {
        if ($result['role'] === 'admin') {
            redirect('/art-gallery-website/backend/admin/dashboard.php');
        } else {
            redirect('/art-gallery-website/frontend/index.php');
        }
    } else {
        $_SESSION['error'] = $result['message'];
        redirect('/art-gallery-website/frontend/login.php');
    }
}
?>