<?php
function checkAuthAndRedirect() {
    session_start();
    
    if (isset($_SESSION['user_id'])) {
        if ($_SESSION['is_admin']) {
            header("Location: /pages/admin.php");
        } else {
            header("Location: /pages/requests.php");
        }
        exit;
    }
}
?>
