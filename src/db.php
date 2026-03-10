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

function getAllRequests() {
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
            ast.name as status_name
        FROM EduRequests er
        JOIN Users u ON er.user_id = u.id
        JOIN Courses c ON er.course_id = c.id
        JOIN PaymentMethods pm ON er.payment_method_id = pm.id
        JOIN EduStatuses ast ON er.status_id = ast.id
        ORDER BY er.id DESC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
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
?>