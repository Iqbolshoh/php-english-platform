<?php include '../check.php';

$userId = $_SESSION['user_id'];

$sentence_id = isset($_POST['sentence_id']) ? (int) $_POST['sentence_id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($sentence_id <= 0 || !in_array($action, ['add', 'remove'], true)) {
    json_response(['status' => 'error', 'message' => 'Invalid request'], 400);
}

if ($action === 'add') {
    // Only the user's own items can be liked, and only once.
    if (!$query->owns('sentences', $sentence_id, $userId)) {
        json_response(['status' => 'error', 'message' => 'Not found'], 404);
    }

    $exists = $query->select('liked_sentences', 'id', 'WHERE user_id = ? AND sentence_id = ?', [$userId, $sentence_id], 'ii');
    if (empty($exists)) {
        $query->insert('liked_sentences', ['user_id' => $userId, 'sentence_id' => $sentence_id]);
    }
} else {
    $query->delete('liked_sentences', 'user_id = ? AND sentence_id = ?', [$userId, $sentence_id], 'ii');
}

json_response(['status' => 'success']);
