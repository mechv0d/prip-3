<?php
require_once '../src/db.php';
require_once '../components/layout.php';

session_start();

// Проверка доступа: только для администратора (Admin / KorokNET) 
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: auth.php");
    exit;
}

$message = "";

// Обработка смены статуса заявки 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $request_id = (int)$_POST['request_id'];
    $new_status_id = (int)$_POST['status_id'];
    $current_status_id = (int)$_POST['current_status_id'];
    
    $result = updateRequestStatus($request_id, $new_status_id, $current_status_id);
    $message = $result['message'];
}

// Обработка фильтров
$filters = [];
if (isset($_GET['status_id']) && !empty($_GET['status_id'])) {
    $filters['status_id'] = (int)$_GET['status_id'];
}
if (isset($_GET['course_id']) && !empty($_GET['course_id'])) {
    $filters['course_id'] = (int)$_GET['course_id'];
}

// Получение данных для фильтров
$statuses = getStatuses();
$courses = getCourses();
$users = getUsers();

// Получение всех заявок с фильтрами и лимитом
$requests = getAllRequests(100, $filters); // Ограничение 100 записей для производительности

renderHeader("Панель администратора - Корочки.есть");
?>

<section class="admin-panel">
    <h2>Панель администратора</h2>
    <p>Добро пожаловать, Admin! Здесь вы можете управлять заявками пользователей.</p>

    <?php if ($message): ?>
        <div class="info-message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Фильтры -->
    <div class="filters-section">
        <h3>Фильтры</h3>
        <form action="admin.php" method="GET" class="form-inline">            
            <div class="form-group">
                <label for="status_filter">Статус:</label>
                <select name="status_id" id="status_filter">
                    <option value="">Все статусы</option>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?php echo $status['id']; ?>" <?php echo (isset($filters['status_id']) && $filters['status_id'] == $status['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($status['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="course_filter">Курс:</label>
                <select name="course_id" id="course_filter">
                    <option value="">Все курсы</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['id']; ?>" <?php echo (isset($filters['course_id']) && $filters['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="button-small">Применить фильтры</button>
            <a href="admin.php" class="button-small">Сбросить фильтры</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table-admin" border="1">
            <thead class="table-header-dark">
                <tr>
                    <th>ID</th>
                    <th>ФИО пользователя</th>
                    <th>Курс</th>
                    <th>Дата начала</th>
                    <th>Оплата</th>
                    <th>Текущий статус</th>
                    <th>Отзыв</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $req): ?>
                    <tr class="table-border-row">
                        <td class="cell-center"><?php echo $req['id']; ?></td>
                        <td class="cell-padding">
                            <?php echo htmlspecialchars($req['full_name']); ?><br>
                            <small><?php echo htmlspecialchars($req['phone']); ?></small>
                        </td>
                        <td class="cell-padding"><?php echo htmlspecialchars($req['course_name']); ?></td>
                        <td class="cell-padding"><?php echo date('d.m.Y', strtotime($req['start_date'])); ?></td>
                        <td class="cell-padding"><?php echo htmlspecialchars($req['payment_name']); ?></td>
                        <td class="cell-padding">
                            <span class="status-badge status-<?php echo $req['status_id']; ?>">
                                <?php echo htmlspecialchars($req['status_name']); ?>
                            </span>
                        </td>
                        <td class="cell-padding">
                            <?php if ($req['review_text']): ?>
                                <?php 
                                $reviewText = htmlspecialchars($req['review_text']);
                                $maxLength = 100;
                                if (strlen($reviewText) > $maxLength): 
                                    $truncatedText = substr($reviewText, 0, $maxLength) . '...';
                                    echo '<em>' . $truncatedText . '</em>';
                                    echo '<br><button type="button" class="button-small" onclick="alert(\'' . addslashes($reviewText) . '\')">Показать полностью</button>';
                                else:
                                    echo '<em>' . $reviewText . '</em>';
                                endif;
                                ?>
                            <?php else: ?>
                                <small class="text-muted">Нет отзыва</small>
                            <?php endif; ?>
                        </td>
                        <td class="cell-padding">
                            <form action="admin.php" method="POST" class="form-inline">
                                <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                <input type="hidden" name="current_status_id" value="<?php echo $req['status_id']; ?>">
                                <select name="status_id" required class="select-padding">
                                    <?php foreach ($statuses as $status): ?>
                                        <option value="<?php echo $status['id']; ?>" <?php echo ($status['id'] == $req['status_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($status['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_status" class="button-small">ОК</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php renderFooter(); ?>