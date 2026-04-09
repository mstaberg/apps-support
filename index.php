<?php
session_start();          
require_once 'config.php';

$views = [
    'about'                   => 'views/about.php',
    'registration'            => 'views/registration.php',
    'registration_successful' => 'views/registration_successful.php',
    'login'                   => 'views/login.php',   
    'logout'                  => 'views/logout.php',  
];

$action = $_GET['action'] ?? '';
$page = $views[$action] ?? 'views/main.php';
?>

<?php include 'layout/header.php'; ?>

<div class="page-wrapper">
    <?php include 'layout/left_menu.php'; ?>
    <main class="main-content">
        <?php include $page; ?>
    </main>
</div>

<?php include 'layout/footer.php'; ?>