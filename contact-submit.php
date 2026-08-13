<?php
require __DIR__ . '/config/db.php';

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

function respond($success, $message, $isAjax)
{
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => $success, 'message' => $message]);
        exit;
    }
    $status = $success ? 'success' : 'error';
    header('Location: contact.php?status=' . $status . '&msg=' . urlencode($message));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', $isAjax);
}

// Honeypot — bots fill every field, humans never see it.
if (!empty($_POST['website'])) {
    respond(true, 'Message sent successfully. We will get back to you soon!', $isAjax);
}

$name    = trim(strip_tags($_POST['name'] ?? ''));
$email   = trim($_POST['email'] ?? '');
$phone   = trim(strip_tags($_POST['phone'] ?? ''));
$subject = trim(strip_tags($_POST['subject'] ?? ''));
$message = trim(strip_tags($_POST['message'] ?? ''));

$errors = [];
if ($name === '' || mb_strlen($name) > 100) { $errors[] = 'Please enter a valid name.'; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Please enter a valid email address.'; }
if ($phone === '' || mb_strlen($phone) > 20) { $errors[] = 'Please enter a valid phone number.'; }
if ($subject === '' || mb_strlen($subject) > 200) { $errors[] = 'Please enter a subject.'; }
if ($message === '' || mb_strlen($message) > 2000) { $errors[] = 'Please enter a message (max 2000 characters).'; }

if (!empty($errors)) {
    respond(false, implode(' ', $errors), $isAjax);
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, phone, subject, message, ip_address, created_at)
         VALUES (:name, :email, :phone, :subject, :message, :ip_address, NOW())'
    );
    $stmt->execute([
        ':name'       => $name,
        ':email'      => $email,
        ':phone'      => $phone,
        ':subject'    => $subject,
        ':message'    => $message,
        ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
} catch (PDOException $e) {
    respond(false, 'Something went wrong on our end. Please try again later.', $isAjax);
}

respond(true, "Message sent successfully. We'll get back to you soon!", $isAjax);
