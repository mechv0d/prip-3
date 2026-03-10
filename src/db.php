<?php
$host = 'MySQL-8.0';
$db   = 'korochki_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';   

try {
     $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, 
     [
         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
         PDO::ATTR_EMULATE_PREPARES => false
     ]);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

function registerUser($login, $password, $full_name, $phone, $email) {
    global $pdo;
    $sql = "INSERT INTO Users (login, password, full_name, phone, email) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $pass_hash = password_hash($password, PASSWORD_DEFAULT);
    return $stmt->execute([$login, $pass_hash, $full_name, $phone, $email]);
}

function isLoginUnique($login) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM Users WHERE login = ?");
    $stmt->execute([$login]);
    return $stmt->fetch() === false;
}

function loginUser($login, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return null;
}

function getAllRequests($limit = null, $filters = []) {
    global $pdo;
    $query = "
        SELECT 
            er.id, 
            u.full_name, 
            u.phone,
            c.name as course_name, 
            er.start_date, 
            pm.name as payment_name,
            er.status_id,
            ast.name as status_name,
            r.review_text
        FROM EduRequests er
        JOIN Users u ON er.user_id = u.id
        JOIN Courses c ON er.course_id = c.id
        JOIN PaymentMethods pm ON er.payment_method_id = pm.id
        JOIN EduStatuses ast ON er.status_id = ast.id
        LEFT JOIN Reviews r ON r.request_id = er.id
        WHERE 1=1";
    
    // Apply filters
    $params = [];
    if (!empty($filters['user_id'])) {
        $query .= " AND er.user_id = ?";
        $params[] = $filters['user_id'];
    }
    if (!empty($filters['status_id'])) {
        $query .= " AND er.status_id = ?";
        $params[] = $filters['status_id'];
    }
    if (!empty($filters['course_id'])) {
        $query .= " AND er.course_id = ?";
        $params[] = $filters['course_id'];
    }
    
    $query .= " ORDER BY er.id DESC";
    
    // Apply limit
    if ($limit) {
        $query .= " LIMIT ?";
        $params[] = $limit;
    }
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function createRequest($user_id, $course_id, $start_date, $payment_method_id, $status_id) {
    global $pdo;
    $sql = "INSERT INTO EduRequests (user_id, course_id, start_date, payment_method_id, status_id) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$user_id, $course_id, $start_date, $payment_method_id, $status_id]);
}

function getUserRequests($user_id) {
    global $pdo;
    $query = "
        SELECT 
            er.id, 
            c.name as course_name, 
            er.start_date, 
            ast.name as status_name,
            r.review_text
        FROM EduRequests er
        JOIN Courses c ON er.course_id = c.id
        JOIN EduStatuses ast ON er.status_id = ast.id
        LEFT JOIN Reviews r ON r.request_id = er.id
        WHERE er.user_id = ?
        ORDER BY er.id DESC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function createUserSession($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['is_admin'] = ($user['is_admin'] === 1);
}

function updateRequestStatus($request_id, $new_status_id, $current_status_id) {
    global $pdo;
    
    // Валидация: Статус может изменяться только как Новая -> Идет обучение -> Завершено
    $validTransitions = [
        1 => [2], // Новая -> Идет обучение
        2 => [3], // Идет обучение -> Завершено
    ];
    
    if (!isset($validTransitions[$current_status_id]) || !in_array($new_status_id, $validTransitions[$current_status_id])) {
        return [
            'success' => false,
            'message' => 'Недопустимый переход статуса. Разрешенные переходы: Новая → Идет обучение → Завершено'
        ];
    }
    
    $stmt = $pdo->prepare("UPDATE EduRequests SET status_id = ? WHERE id = ?");
    $success = $stmt->execute([$new_status_id, $request_id]);
    
    return [
        'success' => $success,
        'message' => $success ? "Статус заявки №$request_id успешно обновлен." : "Ошибка при обновлении статуса."
    ];
}

function getCourses() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, name FROM Courses ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getUsers() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, full_name FROM Users ORDER BY full_name");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getStatuses() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM EduStatuses ORDER BY id");
    $stmt->execute();
    return $stmt->fetchAll();
}
?>