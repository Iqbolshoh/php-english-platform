<?php include '../check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['status' => 'error', 'message' => 'Invalid request method.'], 405);
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// The word of one of the user's own sentences.
$rows = $query->select(
    'words',
    'words.word',
    'JOIN sentences ON sentences.word_id = words.id WHERE sentences.id = ? AND sentences.user_id = ?',
    [$id, $_SESSION['user_id']],
    'ii'
);

if (empty($rows)) {
    json_response(['status' => 'error', 'message' => 'Not found'], 404);
}

json_response(['word' => $rows[0]['word']]);
