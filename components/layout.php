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
    </main>
    <footer>
        <p>&copy; 2026 Портал дополнительного профессионального образования</p>
    </footer>
    <script src="/static/js/slider.js"></script> </body>
</html>
<?php
}
?>