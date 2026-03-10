<?php
require_once '../src/db.php';
require_once '../components/layout.php';
require_once '../components/auth_redir.php';
require_once '../components/debug_options.php';

// Handle debug login requests BEFORE any output
if (isset($_GET['debug'])) {
    if ($_GET['debug'] === 'admin') {
        debugLoginAsAdmin();
    } elseif ($_GET['debug'] === 'user') {
        debugLoginAsUser();
    }
}

checkAuthAndRedirect();

session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    if (empty($login) || empty($password)) {
        $error = "Пожалуйста, занесите данные во все поля.";
    } else {
        $user = loginUser($login, $password);

        if ($user) {
            createUserSession($user);

            if ($_SESSION['is_admin']) {
                header("Location: /pages/admin.php");
            } else {
                header("Location: /pages/requests.php");
            }
            exit;
        } else {
            $error = "Неверный логин или пароль.";
        }
    }
}

renderHeader("Авторизация - Корочки.есть");
?>

<section class="auth-form">
    <h2>Авторизация</h2>

    <?php if ($error): ?>
        <div class="error-messages">
            <p><?php echo htmlspecialchars($error); ?></p> 
        </div>
    <?php endif; ?>

    <form action="auth.php" method="POST">
        <div class="form-group">
            <label for="login">Логин:</label>
            <input type="text" name="login" id="login" required>
        </div>
        
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit">Войти</button>
    </form>

    <div class="auth-navigation margin-top-20">
        <p>Еще не зарегистрированы? <a href="../index.php">Регистрация</a></p>
    </div>
    
    <div class="debug-section margin-top-20">
        <h4>Debug опции:</h4>
        <div class="debug-buttons">
            <button onclick="window.location.href='?debug=admin'" class="debug-btn debug-admin">[DEBUG] Войти как admin</button>
            <button onclick="window.location.href='?debug=user'" class="debug-btn debug-user">[DEBUG] Войти как пользователь</button>
        </div>
    </div>
</section>

<?php renderFooter(); ?>