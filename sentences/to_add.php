<?php include '../check.php';

$user_id = $_SESSION['user_id'];

header('Content-Type: application/json');

$response = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $wordId = (int) ($_POST['word_id'] ?? 0);
    $sentence = $query->validate((string) ($_POST['sentence'] ?? ''));
    $translation = $query->validate((string) ($_POST['translation'] ?? ''));

    if (!$query->owns('words', $wordId, $user_id)) {
        $response['message'] = "Please select one of your words.";
        $response['success'] = false;
    } elseif (!empty($sentence) && !empty($translation) && !empty($user_id)) {
        $data = [
            'user_id' => $user_id,
            'word_id' => $wordId,
            'sentence' => $sentence,
            'translation' => $translation
        ];

        $insertResult = $query->insert('sentences', $data);

        if ($insertResult) {
            $response['message'] = "Sentence added successfully!";
            $response['success'] = true;
        } else {
            $response['message'] = "Failed to add the sentence.";
            $response['success'] = false;
        }
    } else {
        $response['message'] = "Please fill in all required fields.";
        $response['success'] = false;
    }
} else {
    $response['message'] = "Invalid request method.";
    $response['success'] = false;
}

echo json_encode($response);
