<?php include '../check.php'; ?>
<?php include '../last_page.php';

$user_id = $_SESSION['user_id'];
$user = $query->find('users', $user_id)[0];

$username = htmlspecialchars($user['username']);
$profileError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $query->validate((string) ($_POST['first_name'] ?? ''));
    $last_name = $query->validate((string) ($_POST['last_name'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $profile_picture = $user['profile_picture'];

    if ($first_name === '' || $last_name === '' || mb_strlen($first_name) > 30 || mb_strlen($last_name) > 30) {
        $profileError = 'First and last name are required (up to 30 characters).';
    } elseif ($password !== '' && strlen($password) < 6) {
        $profileError = 'Password must be at least 6 characters long.';
    }

    if ($profileError === '' && isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        // Only real JPEG/PNG/GIF/WebP images up to 2 MB; the extension comes from the detected type,
        // never from the uploaded file name, so no script can be stored in the public folder.
        $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $imageInfo = @getimagesize($fileTmpPath);

        if ($_FILES['profile_picture']['size'] > 2 * 1024 * 1024) {
            $profileError = 'The profile picture must be 2 MB or smaller.';
        } elseif ($imageInfo === false || !isset($allowed[$imageInfo[2]])) {
            $profileError = 'The profile picture must be a JPG, PNG, GIF or WebP image.';
        } else {
            $newFileName = bin2hex(random_bytes(16)) . '.' . $allowed[$imageInfo[2]];
            $uploadFileDir = __DIR__ . '/../src/images/profile-image/';

            if (move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
                // The old picture is removed only after the new one is stored.
                $oldFile = basename((string) $profile_picture);
                if ($oldFile !== '' && $oldFile !== 'default.png' && is_file($uploadFileDir . $oldFile)) {
                    unlink($uploadFileDir . $oldFile);
                }
                $profile_picture = $newFileName;
            } else {
                $profileError = 'The profile picture could not be saved.';
            }
        }
    }

    if ($profileError === '') {
        // Username and email are read-only on this page, so they are not taken from the form.
        $updateData = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'profile_picture' => $profile_picture
        ];

        if ($password !== '') {
            $updateData['password'] = $query->hashPassword($password);
        }

        $query->update('users', $updateData, 'id = ?', [$user_id], 'i');

        header("Location: profile.php?saved=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | English Platform</title>
    <link rel="icon" type="image/png" sizes="16x16" href="../favicon.ico">
    <link rel="stylesheet" href="../src/css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

    <?php include '../includes/header.php'; ?>

    <div class="profile-container">
        <div class="profile-form-container">
            <div class="profile-header">
                <img class="profile-image"
                    src="../src/images/profile-image/<?php echo e($user['profile_picture'] ?: 'default.png'); ?>"
                    alt="Profile Image">
                <h2 class="profile-name"><?php echo htmlspecialchars($user['username']); ?></h2>
            </div>
            <form id="profile-form" action="profile.php" method="POST" enctype="multipart/form-data"
                class="profile-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label for="first_name" class="form-label">First Name:</label>
                <input type="text" id="first_name" name="first_name" class="form-input"
                    value="<?php echo htmlspecialchars($user['first_name']); ?>" required maxlength="30">

                <label for="last_name" class="form-label">Last Name:</label>
                <input type="text" id="last_name" name="last_name" class="form-input"
                    value="<?php echo htmlspecialchars($user['last_name']); ?>" required maxlength="30">

                <label for="username" class="form-label">Username:</label>
                <input type="text" id="username" name="username" class="form-input" value="<?php echo $username; ?>"
                    readonly maxlength="30">

                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-input"
                    value="<?php echo htmlspecialchars($user['email']); ?>" required readonly maxlength="100">

                <label for="profile_picture" class="form-label">Profile Picture:</label>
                <div class="custom-file-input">
                    <input type="file" id="profile_picture" name="profile_picture" class="form-input" accept="image/*">
                    <div class="file-input-content">
                        <span class="file-label">Choose File</span>
                        <i class="fa-solid fa-image"></i>
                    </div>
                </div>

                <label for="password" class="form-label">New Password:</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" class="password-input"
                        placeholder="No change? Leave blank." maxlength="255">
                    <a type="button" id="toggle-password" class="password-toggle"><i class="fas fa-eye"></i></a>
                </div>

                <button type="submit" class="submit-button">Save Changes</button>
            </form>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        document.getElementById('toggle-password').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const toggleIcon = this.querySelector('i');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        });
    </script>
    <?php if ($profileError !== ''): ?>
        <script>Swal.fire('Error!', <?= json_encode($profileError) ?>, 'error');</script>
    <?php elseif (isset($_GET['saved'])): ?>
        <script>Swal.fire({ position: 'top-end', icon: 'success', title: 'Profile saved', showConfirmButton: false, timer: 1500 });</script>
    <?php endif; ?>
</body>

</html>