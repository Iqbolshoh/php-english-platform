<?php
require_once __DIR__ . '/../config.php';
start_session();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: ../");
    exit;
}

$query = new Database();
header('Content-Type: application/json');

$response = ['exists' => false];

if (isset($_POST['email'])) {
    $email = strtolower(trim((string) $_POST['email']));

    $email_check = $query->select(
        'users',
        'email',
        'WHERE email = ?',
        [$email],
        's'
    );
    if ($email_check) {
        $response['exists'] = true;
    }
}

if (isset($_POST['username'])) {
    $username = strtolower(trim((string) $_POST['username']));
    $username_check = $query->select(
        'users',
        'username',
        'WHERE username = ?',
        [$username],
        's'
    );
    if ($username_check) {
        $response['exists'] = true;
    }
}

echo json_encode($response);
exit;
