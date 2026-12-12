<?php
$publicPage = true;
require __DIR__ . '/common.php';

$action = $_GET['action'] ?? 'login';
$register = $action === 'register';
$error = '';

if ($action === 'logout' && $post) {
    $_SESSION = [];
    session_destroy();
    go('auth');
}

if ($user) {
    go('projects');
}

if ($post) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($register) {
        $email = trim($_POST['email'] ?? '');
        if ($username === '' || strlen($username) > 50 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 ||
            strlen($password) < 8 || strlen($password) > 72 ||
            strpos($password, "\0") !== false) {
            $error = 'Check your username and email. Your password must be 8 to 72 bytes long.';
        } else {
            try {
                query(
                    'INSERT INTO Users (username, email, password_hash) VALUES (?, ?, ?)',
                    [$username, $email, password_hash($password, PASSWORD_DEFAULT)]
                );
                go('auth');
            } catch (PDOException $exception) {
                if ($exception->getCode() !== '23000') {
                    throw $exception;
                }
                $error = 'That username or email is already in use.';
            }
        }
    } else {
        $account = query(
            'SELECT user_id, password_hash FROM Users WHERE username = ?',
            [$username]
        )->fetch();

        if ($account && password_verify($password, $account['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $account['user_id'];
            go('projects');
        }

        $error = 'Incorrect username or password.';
    }
}

ob_start();
?>
<h1><?= $register ? 'Create an Account' : 'Login' ?></h1>
<form method="post">
    <?php token(); ?>
    <?php if ($error): ?>
        <p role="alert" style="color: #b00020;"><?= h($error) ?></p>
    <?php endif; ?>
    <label>
        Username
        <input name="username" maxlength="50" required>
    </label>
    <?php if ($register): ?>
        <label>
            Email
            <input type="email" name="email" maxlength="255" required>
        </label>
    <?php endif; ?>
    <label>
        Password
        <input type="password" name="password" <?= $register ? 'minlength="8" maxlength="72"' : '' ?> required>
    </label>
    <?php if ($register): ?>
        <button class="primary">Register</button>
        <a class="button" href="auth">Back to Login</a>
    <?php else: ?>
        <button class="primary">Login</button>
        <a class="button" href="auth?action=register">Create an account</a>
    <?php endif; ?>
</form>
<?php require __DIR__ . '/layout.php'; ?>
