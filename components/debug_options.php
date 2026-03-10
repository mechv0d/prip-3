<?php
function debugLoginAsAdmin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $admin_user = [
        'id' => 1,
        'full_name' => 'Администратор Системы',
        'is_admin' => 1
    ];
    
    createUserSession($admin_user);
    header("Location: /pages/admin.php");
    exit;
}

function debugLoginAsUser() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $user_user = [
        'id' => 2,
        'full_name' => 'Фамилия Имя',
        'is_admin' => 0
    ];
    
    createUserSession($user_user);
    header("Location: /pages/requests.php");
    exit;
}
?>
