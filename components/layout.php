<?php
function renderHeader($title = "Корочки.есть") {
    session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="/static/css/styles.css">
    <link rel="stylesheet" href="/static/css/mui.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <img src="/static/media/logo.png" alt="Корочки.есть" width="50"> <span>Портал «Корочки.есть»</span>
            </div>
            <ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li>Привет, <?php echo htmlspecialchars($_SESSION['user_name']); ?></li>
                    <?php if (!$_SESSION['is_admin']): ?><li><a href="/pages/create.php">Создать заявку</a></li><?php endif; ?>
                        <?php if ($_SESSION['is_admin']): ?><li><a href="/pages/admin.php">Админ-панель</a></li><?php endif; ?>
                    <li><a href="/components/logout.php">Выход</a></li>
                <?php else: ?>
                    <li><a href="/index.php">Регистрация</a></li>
                    <li><a href="/pages/auth.php">Вход</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main class="container">
<?php
}

function renderFooter() {
?>
    <div class="slider-container margin-top-40">
        <div class="slider">
            <?php $randomSlideNumber = rand(1, 4); ?>
            <img src="/static/media/slide<?php echo $randomSlideNumber; ?>.webp" alt="Slide <?php echo $randomSlideNumber; ?>" class="img-full-width">
        </div>
    </div>
    </main>
    <footer>
        <p>&copy; 2026 Портал дополнительного профессионального образования</p>
    </footer>
</body>
</html>
<?php
}
?>