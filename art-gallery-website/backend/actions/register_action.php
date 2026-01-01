<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';

$auth = new Auth($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitize($_POST['full_name']);
    
    // Validation
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match";
        redirect('/art-gallery-website/frontend/register.php');
    }
    
    $result = $auth->register($username, $email, $password, $full_name);
    
    if ($result['success']) {
        $_SESSION['success'] = $result['message'];
        redirect('/art-gallery-website/frontend/login.php');
    } else {
        $_SESSION['error'] = $result['message'];
        redirect('/art-gallery-website/frontend/register.php');
    }
}
?>