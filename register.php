<?php
require __DIR__ . '/db.php';

function returnToForm($status)
{
    header('Location: ../register.html?status=' . $status);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.html');
    exit;
}

$name = trim($_POST['full_name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen($password) < 8 || $password !== $confirm) {
    returnToForm('invalid');
}

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $statement = db()->prepare('INSERT INTO customers (full_name, email, password_hash) VALUES (?, ?, ?)');
    $statement->execute([$name, $email, $hash]);
    returnToForm('success');
// } catch (PDOException $error) {
//     if ($error->getCode() === '23000') {
//         returnToForm('exists');
//     }
//     returnToForm('database');
// }
} catch (PDOException $error) {
    echo 'Database Error: ';
    echo htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8');
    exit;
}

