<?php
require_once '../src/db.php';
require_once '../components/layout.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$errors = [];
$success = "";

// 1. Получаем список курсов для выпадающего списка 
$courses = $pdo->query("SELECT * FROM Courses")->fetchAll();

// 2. Получаем способы оплаты 
$paymentMethods = $pdo->query("SELECT * FROM PaymentMethods")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'];
    $start_date = trim($_POST['start_date']);
    $payment_method_id = $_POST['payment_method_id'];
    $user_id = $_SESSION['user_id'];

    // Валидация даты в формате ДД.ММ.ГГГГ 
    if (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $start_date)) {
        $errors[] = "Введите дату в формате ДД.ММ.ГГГГ";
    }

    // Валидация даты еще одна
    $dateTimestamp = strtotime($start_date);
    $currentTimestamp = strtotime(date('d.m.Y'));
    if ($dateTimestamp <= $currentTimestamp) {
        $errors[] = "Дата начала обучения должна быть позже текущей даты.";
    }

    if (empty($errors)) {
        try {
            // Получаем ID статуса "Новая" по умолчанию 
            $statusStmt = $pdo->prepare("SELECT id FROM EduStatuses WHERE name = 'Новая' LIMIT 1");
            $statusStmt->execute();
            $status = $statusStmt->fetch();
            $status_id = $status ? $status['id'] : 1;

            // Преобразуем дату из ДД.ММ.ГГГГ в YYYY-MM-DD для MySQL
            $dateTimestamp = strtotime($start_date);
            $formatted_date = date('Y-m-d', $dateTimestamp);

            createRequest($user_id, $course_id, $formatted_date, $payment_method_id, $status_id);

            $success = "Заявка успешно отправлена на рассмотрение администратору!";
        } catch (Exception $e) {
            $errors[] = "Ошибка при сохранении заявки: " . $e->getMessage();
        }
    }
}

renderHeader("Формирование заявки - Корочки.есть");
?>

<section class="create-request">
    <h2>Запись на обучение</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <?php foreach ($errors as $error): echo "<p>$error</p>"; endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-message-simple">
            <p><?php echo $success; ?></p>
            <a href="requests.php">Перейти к моим заявкам</a>
        </div>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div class="form-group">
            <label for="course_id">Наименование курса:</label>
            <select name="course_id" id="course_id" required>
                <option value="">-- Выберите курс --</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo $course['id']; ?>">
                        <?php echo htmlspecialchars($course['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="start_date">Желаемая дата начала обучения (ДД.ММ.ГГГГ):</label>
            <input type="text" name="start_date" id="start_date" placeholder="Например: 01.09.2026" required 
                   value="<?php echo htmlspecialchars($_POST['start_date'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label>Способ оплаты:</label>
            <?php foreach ($paymentMethods as $method): ?>
                <div class="radio-group">
                    <input type="radio" name="payment_method_id" id="pay_<?php echo $method['id']; ?>" 
                           value="<?php echo $method['id']; ?>" required>
                    <label for="pay_<?php echo $method['id']; ?>"><?php echo htmlspecialchars($method['name']); ?></label>
                </div>
            <?php endforeach; ?>
        </div>

        <button type="submit" class="btn-submit">Отправить</button>
    </form>
</section>

<?php renderFooter(); ?>