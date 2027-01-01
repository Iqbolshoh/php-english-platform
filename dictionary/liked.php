<?php include '../check.php';

$userId = $_SESSION['user_id'];

$word_id = isset($_POST['word_id']) ? (int) $_POST['word_id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($word_id <= 0 || !in_array($action, ['add', 'remove'], true)) {
    json_response(['status' => 'error', 'message' => 'Invalid request'], 400);
}

if ($action === 'add') {
    // Only the user's own items can be liked, and only once.
    if (!$query->owns('words', $word_id, $userId)) {
        json_response(['status' => 'error', 'message' => 'Not found'], 404);
    }

    $exists = $query->select('liked_words', 'id', 'WHERE user_id = ? AND word_id = ?', [$userId, $word_id], 'ii');
    if (empty($exists)) {
        $query->insert('liked_words', ['user_id' => $userId, 'word_id' => $word_id]);
    }
} else {
    $query->delete('liked_words', 'user_id = ? AND word_id = ?', [$userId, $word_id], 'ii');
}

json_response(['status' => 'success']);
