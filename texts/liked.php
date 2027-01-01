<?php include '../check.php';

$userId = $_SESSION['user_id'];

$text_id = isset($_POST['text_id']) ? (int) $_POST['text_id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($text_id <= 0 || !in_array($action, ['add', 'remove'], true)) {
    json_response(['status' => 'error', 'message' => 'Invalid request'], 400);
}

if ($action === 'add') {
    // Only the user's own items can be liked, and only once.
    if (!$query->owns('texts', $text_id, $userId)) {
        json_response(['status' => 'error', 'message' => 'Not found'], 404);
    }

    $exists = $query->select('liked_texts', 'id', 'WHERE user_id = ? AND text_id = ?', [$userId, $text_id], 'ii');
    if (empty($exists)) {
        $query->insert('liked_texts', ['user_id' => $userId, 'text_id' => $text_id]);
    }
} else {
    $query->delete('liked_texts', 'user_id = ? AND text_id = ?', [$userId, $text_id], 'ii');
}

json_response(['status' => 'success']);
