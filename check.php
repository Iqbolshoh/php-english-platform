<?php

require_once __DIR__ . '/config.php';
start_session();

$query = new Database();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || empty($_SESSION['user_id'])) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
        json_response(['status' => 'error', 'success' => false, 'message' => 'Please log in again.'], 401);
    }

    header("Location: ../login/");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
}
