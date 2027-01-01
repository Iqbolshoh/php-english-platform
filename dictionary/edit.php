<?php
include '../check.php';

$userId = $_SESSION['user_id'];
$word_id = isset($_GET['word_id']) ? (int) $_GET['word_id'] : 0;

$word = $query->select('words', '*', "WHERE user_id = ? AND id = ?", [$userId, $word_id], "ii")[0] ?? null;

if (!$word) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        json_response(['status' => 'error', 'message' => 'The word was not found.'], 404);
    }
    header("Location: ./");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updatedWord = $query->validate(strtolower((string) ($_POST['word'] ?? '')));
    $updatedTranslation = $query->validate(strtolower((string) ($_POST['translation'] ?? '')));
    $updatedDefinition = $query->validate((string) ($_POST['definition'] ?? ''));

    if ($updatedWord === '' || $updatedTranslation === '') {
        json_response(['status' => 'error', 'message' => 'Please fill in all required fields.'], 422);
    }

    $sql = "UPDATE words SET word = ?, translation = ?, definition = ? WHERE user_id = ? AND id = ?";
    $query->executeQuery($sql, [$updatedWord, $updatedTranslation, $updatedDefinition, $userId, $word_id], "sssii");

    json_response(['status' => 'success']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="16x16" href="../favicon.ico">
    <link rel="stylesheet" href="../src/css/add.css">
    <title>Edit Word | English Platform</title>
</head>

<body>

    <?php include '../includes/header.php'; ?>

    <div class="justify-center">
        <div class="add-container">
            <h1>Edit Word</h1>

            <form id="profile-form" method="POST">
                <div class="form-group">
                    <label for="word">Word<span>*</span></label>
                    <input type="text" id="word" name="word" class="form-control"
                        value="<?php echo htmlspecialchars($word['word']); ?>" required maxlength="150">
                </div>
                <div class="form-group">
                    <label for="translation">Translation<span>*</span></label>
                    <input type="text" id="translation" name="translation" class="form-control"
                        value="<?php echo htmlspecialchars($word['translation']); ?>" required maxlength="150">
                </div>
                <div class="form-group">
                    <label for="definition">Definition</label>
                    <textarea id="definition" name="definition" class="form-control"
                        rows="3" maxlength="255"><?php echo htmlspecialchars($word['definition']); ?></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

</body>

</html>
<script>
    $(document).ready(function() {
        $("#profile-form").submit(function(event) {
            event.preventDefault();

            $.ajax({
                url: '',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.status === 'success') {
                        Swal.fire('Success!', 'Changes saved successfully.', 'success');
                    } else {
                        Swal.fire('Error!', res.message || 'There was an error saving your changes.', 'error');
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON && xhr.responseJSON.message;
                    Swal.fire('Error!', message || 'There was an error saving your changes.', 'error');
                }
            });
        });
    });
</script>