<?php
require_once 'src/db.php';
require_once 'components/layout.php';
require_once 'components/auth_redir.php';

checkAuthAndRedirect();

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Валидация
    if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
        $errors[] = "Логин должен быть от 6 символов (латиница и цифры).";
    }
    if (!isLoginUnique($login)) {
        $errors[] = "Данный логин уже занят."; 
    }
    if (strlen($password) < 8) {
        $errors[] = "Пароль должен быть не менее 8 символов.";
    }
    if (!preg_match('/^[а-яА-ЯёЁ\s]+$/u', $full_name)) {
        $errors[] = "ФИО должно содержать только кириллицу и пробелы.";
    }
    if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
        $errors[] = "Формат телефона: 8(XXX)XXX-XX-XX.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный формат email.";
    }

    if (empty($errors)) {
        if (registerUser($login, $password, $full_name, $phone, $email)) {
            $user = loginUser($login, $password);
            if ($user) {
                session_start();
                createUserSession($user);
                header("Location: /pages/requests.php");
                exit;
            }
            $success = "Пользователь успешно создан!"; 
        } else {
            $errors[] = "Ошибка при сохранении в базу данных.";
        }
    }
}

renderHeader("Регистрация - Корочки.есть");
?>

<section class="auth-form">
    <h2>Регистрация</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <?php foreach ($errors as $error): echo "<p>$error</p>"; endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label>Логин (уникальный):</label>
            <input type="text" name="login" required value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Пароль:</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>ФИО (кириллица):</label>
            <input type="text" name="full_name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Телефон (8(XXX)XXX-XX-XX):</label>
            <input type="text" name="phone" required placeholder="8(999)000-00-00" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>E-mail:</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        
        <button type="submit" name="create">Создать пользователя</button> </form>

    <p>Уже зарегистрированы? <a href="login.php">Авторизация</a></p> </section>

<div class="slider-container">
    <div class="slider">
        <img src="/static/media/slide1.webp" alt="Slide 1">
        <img src="/static/media/slide2.webp" alt="Slide 2">
        <img src="/static/media/slide3.webp" alt="Slide 3">
        <img src="/static/media/slide4.webp" alt="Slide 4">
    </div>
    <div class="slider-controls">
        <button id="prev">Назад</button>
        <button id="next">Вперед</button>
    </div>
</div>

<?php renderFooter(); ?>