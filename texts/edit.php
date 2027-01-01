<?php
include '../check.php';

$userId = $_SESSION['user_id'];
$text_id = isset($_GET['text_id']) ? (int)$_GET['text_id'] : 0;

$text = $query->select('texts', '*', "WHERE user_id = ? AND id = ?", [$userId, $text_id], "ii")[0] ?? null;

if (!$text) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        json_response(['status' => 'error', 'message' => 'The text was not found.'], 404);
    }
    header("Location: ./");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updatedTitle = $query->validate((string) ($_POST['title'] ?? ''));
    $updatedContent = $query->validate((string) ($_POST['content'] ?? ''));
    $updatedTranslation = $query->validate((string) ($_POST['translation'] ?? ''));

    if ($updatedTitle === '' || $updatedContent === '' || $updatedTranslation === '') {
        json_response(['status' => 'error', 'message' => 'Please fill in all required fields.'], 422);
    }

    $sql = "UPDATE texts SET title = ?, content = ?, translation = ? WHERE user_id = ? AND id = ?";
    $query->executeQuery($sql, [$updatedTitle, $updatedContent, $updatedTranslation, $userId, $text_id], "sssii");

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
    <title>Edit Text | English Platform</title>
</head>

<body>
    <?php include '../includes/header.php'; ?>

    <div class="justify-center">
        <div class="add-container">

            <h1>Edit Text</h1>

            <form id="textForm" method="POST">

                <div class="form-group">
                    <label for="title">Title<span>*</span></label>
                    <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($text['title']); ?>" required maxlength="150">
                </div>

                <div class="form-group">
                    <label for="content">Content<span>*</span></label>
                    <textarea id="content" name="content" class="form-control" required maxlength="2000"><?php echo htmlspecialchars($text['content']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="translation">Translation<span>*</span></label>
                    <textarea id="translation" name="translation" class="form-control" required maxlength="2000"><?php echo htmlspecialchars($text['translation']); ?></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        $(document).ready(function() {
            $("#textForm").submit(function(event) {
                event.preventDefault();

                $.ajax({
                    url: '',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        const res = response;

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
</body>

</html>