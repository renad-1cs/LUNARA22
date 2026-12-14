<?php
require __DIR__ . '/db.php';

function returnToContact($status)
{
    header('Location: ../contact.html?status=' . $status);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.html');
    exit;
}

$name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
$subjects = ['Product Question', 'Order Question', 'Feedback', 'Other'];

if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || !in_array($subject, $subjects, true) || strlen($message) < 10 || strlen($message) > 2000) {
    returnToContact('invalid');
}

try {
    $statement = db()->prepare('INSERT INTO messages (full_name, email, subject, message) VALUES (?, ?, ?, ?)');
    $statement->execute([$name, $email, $subject, $message]);
    returnToContact('success');
} catch (PDOException $error) {
    returnToContact('database');
}
