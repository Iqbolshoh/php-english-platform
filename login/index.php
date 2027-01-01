<?php
require_once __DIR__ . '/../config.php';
start_session();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: ../");
    exit;
}

$query = new Database();
$loginResult = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $username = strtolower(trim((string) ($_POST['username'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $result = $query->select('users', 'id, username, password', "WHERE username = ?", [$username], 's');
    $user = $result[0] ?? null;

    if ($user && $query->verifyPassword($password, $user['password'])) {
        // Old unsalted hashes are upgraded to password_hash() on the first successful login.
        if ($query->passwordNeedsRehash($user['password'])) {
            $query->update('users', ['password' => $query->hashPassword($password)], 'id = ?', [$user['id']], 'i');
        }

        session_regenerate_id(true);
        $_SESSION['loggedin'] = true;
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $loginResult = 'success';
    } else {
        $loginResult = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <title>Login | English Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../src/css/login_signup.css">
</head>

<body>
<div class="form-container">

    <h1>Login</h1>

    <form method="post" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required maxlength="30">
            <small id="username-error" style="color: red;"></small>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-container">
                <input type="password" id="password" name="password" required maxlength="255">
                <button type="button" id="toggle-password" class="password-toggle"><i class="fas fa-eye"></i></button>
            </div>
        </div>
        <div class="form-group">
            <button type="submit" name="submit" id="submit" disabled>Login</button>
        </div>
    </form>

    <div class="text-center">
        <p>Don't have an account? <a href="../signup/">Sign Up</a></p>
    </div>

</div>

<script src="../src/js/sweetalert2.js"></script>
<?php if ($loginResult === 'success'): ?>
    <script>
        Swal.fire({
            heightAuto: false,
            position: 'top-end',
            icon: 'success',
            title: 'Login successful',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = '../';
        });
    </script>
<?php elseif ($loginResult === 'error'): ?>
    <script>
        Swal.fire({
            heightAuto: false,
            position: 'top-end',
            icon: 'error',
            title: 'Incorrect information',
            text: 'Login or password is incorrect',
            showConfirmButton: true
        });
    </script>
<?php endif; ?>
<script>
    const usernameField = document.getElementById('username');
    const usernameError = document.getElementById('username-error');
    const submitButton = document.getElementById('submit');

    function validateForm() {
        const username = usernameField.value;
        const usernamePattern = /^[a-zA-Z0-9_]+$/;
        if (!usernamePattern.test(username)) {
            usernameError.textContent = "Username can only contain letters, numbers, and underscores!";
            submitButton.disabled = true;
        } else {
            usernameError.textContent = "";
            submitButton.disabled = false;
        }
    }

    usernameField.addEventListener('input', validateForm);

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

</body>

</html>