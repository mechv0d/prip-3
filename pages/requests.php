<?php
require_once '../src/db.php';
require_once '../components/layout.php';

session_start();

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $request_id = (int)$_POST['request_id'];
    $review_text = trim($_POST['review_text']);
    
    if (!empty($review_text)) {
        $stmt = $pdo->prepare("INSERT INTO Reviews (user_id, request_id, review_text) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $request_id, $review_text]);
        $message = "Спасибо! Ваш отзыв успешно сохранен.";
    }
}

$requests = getUserRequests($user_id);

renderHeader("Мои заявки - Корочки.есть");
?>

<section class="requests-container">
    <h2>Мои заявки на обучение</h2>

    <?php if ($message): ?>
        <div class="success-message-simple">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($requests)): ?>
        <p>Вы еще не подали ни одной заявки. <a href="create.php">Записаться на курс</a></p>
    <?php else: ?>
        <table class="table-requests" border="1">
            <thead>
                <tr class="table-header-light">
                    <th>Курс</th>
                    <th>Дата начала</th>
                    <th>Статус</th>
                    <th>Отзыв</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $req): ?>
                    <tr>
                        <td class="cell-padding"><?php echo htmlspecialchars($req['course_name']); ?></td>
                        <td class="cell-padding"><?php echo date('d.m.Y', strtotime($req['start_date'])); ?></td>
                        <td class="cell-padding">
                            <strong><?php echo htmlspecialchars($req['status_name']); ?></strong>
                        </td>
                        <td class="cell-padding">
                            <?php if ($req['review_text']): ?>
                                <?php 
                                $review_text = htmlspecialchars($req['review_text']);
                                $max_length = 100; // Maximum characters before truncation
                                if (strlen($review_text) > $max_length): 
                                    $truncated_text = substr($review_text, 0, $max_length) . '...';
                                ?>
                                    <em id="review-<?php echo $req['id']; ?>"><?php echo $truncated_text; ?></em>
                                    <button type="button" onclick="showFullReview('<?php echo $req['id']; ?>', '<?php echo addslashes($review_text); ?>')" style="margin-left: 8px; padding: 2px 8px; font-size: 12px;">Показать</button>
                                <?php else: ?>
                                    <em><?php echo $review_text; ?></em>
                                <?php endif; ?>
                            <?php elseif ($req['status_name'] === 'Обучение завершено'): ?>
                                <form action="requests.php" method="POST">
                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                    <textarea name="review_text" placeholder="Ваш отзыв..." required></textarea><br>
                                    <button type="submit" name="submit_review">Оставить отзыв</button>
                                </form>
                            <?php else: ?>
                                <small class="text-muted">Отзыв доступен после завершения курса</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<script>
function showFullReview(requestId, fullText) {
    alert(fullText);
}
</script>

<?php renderFooter(); ?>