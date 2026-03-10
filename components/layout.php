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
            <div class="slides-wrapper">
                <img src="/static/media/slide1.webp" alt="Slide 1" class="slide active">
                <img src="/static/media/slide2.webp" alt="Slide 2" class="slide">
                <img src="/static/media/slide3.webp" alt="Slide 3" class="slide">
                <img src="/static/media/slide4.webp" alt="Slide 4" class="slide">
            </div>
            
            <button class="slider-btn slider-btn-prev" onclick="changeSlide(-1)"><</button>
            <button class="slider-btn slider-btn-next" onclick="changeSlide(1)">></button>
            
            <div class="slider-dots">
                <span class="dot active" onclick="currentSlide(1)"></span>
                <span class="dot" onclick="currentSlide(2)"></span>
                <span class="dot" onclick="currentSlide(3)"></span>
                <span class="dot" onclick="currentSlide(4)"></span>
            </div>
        </div>
    </div>
    </main>
    <footer>
        <p>&copy; 2026 Портал дополнительного профессионального образования</p>
    </footer>
    
    <script>
        let currentSlideIndex = 1;
        let slideInterval;
        
        function showSlide(n) {
            const slides = document.getElementsByClassName('slide');
            const dots = document.getElementsByClassName('dot');
            
            if (n > slides.length) { currentSlideIndex = 1; }
            if (n < 1) { currentSlideIndex = slides.length; }
            
            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.remove('active');
            }
            
            for (let i = 0; i < dots.length; i++) {
                dots[i].classList.remove('active');
            }
            
            slides[currentSlideIndex - 1].classList.add('active');
            dots[currentSlideIndex - 1].classList.add('active');
            slides[currentSlideIndex - 1].classList.add('active');
            dots[currentSlideIndex - 1].classList.add('active');
        }
        
        function changeSlide(n) {
            currentSlideIndex += n;
            showSlide(currentSlideIndex);
            resetInterval();
        }
        
        function currentSlide(n) {
            currentSlideIndex = n;
            showSlide(currentSlideIndex);
            resetInterval();
        }
        
        function resetInterval() {
            clearInterval(slideInterval);
            slideInterval = setInterval(function() {
                currentSlideIndex++;
                showSlide(currentSlideIndex);
            }, 3000);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            showSlide(currentSlideIndex);
            
            slideInterval = setInterval(function() {
                currentSlideIndex++;
                showSlide(currentSlideIndex);
            }, 3000);
            
            const slider = document.querySelector('.slider');
            if (slider) {
                slider.addEventListener('mouseenter', function() {
                    clearInterval(slideInterval);
                });
                
                slider.addEventListener('mouseleave', function() {
                    resetInterval();
                });
            }
        });
    </script>
</body>
</html>
<?php
}
?>