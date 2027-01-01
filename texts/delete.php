<?php include '../check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['status' => 'error', 'message' => 'Invalid request method.'], 405);
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Only the owner can delete the text.
if ($id <= 0 || !$query->owns('texts', $id, $_SESSION['user_id'])) {
    json_response(['status' => 'error', 'message' => 'The text was not found.'], 404);
}

$query->delete('texts', 'id = ? AND user_id = ?', [$id, $_SESSION['user_id']], 'ii');

json_response(['status' => 'success', 'message' => 'The text was deleted.']);
