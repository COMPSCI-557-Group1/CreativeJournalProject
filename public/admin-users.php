<?php
require __DIR__ . '/common.php';
requireAdmin();

$error = '';
$editId = (int) ($_GET['edit'] ?? 0);
$deleteId = (int) ($_GET['delete'] ?? 0);
if ($post) {
    $targetId = (int) ($_POST['user_id'] ?? 0);
    $target = query('SELECT * FROM Users WHERE user_id=?', [$targetId])->fetch();
    if (!$target) {
        $error = 'User not found.';
    } elseif (($_POST['action'] ?? '') === 'delete') {
        if ($targetId === (int) $user) {
            $error = 'You cannot delete your own account.';
        } else {
            try {
                query('DELETE FROM Users WHERE user_id=?', [$targetId]);
                go('admin-users');
            } catch (PDOException $exception) {
                if ($exception->getCode() !== '23000') throw $exception;
                $error = 'This account still has projects, entries, or files. Remove them or change their owner before deleting the account.';
            }
        }
    } else {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? '';
        if ($username === '' || strlen($username) > 50 || strlen($email) > 255 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ['user', 'admin'], true)) {
            $error = 'Check the username, email, and role.';
        } elseif ($targetId === (int) $user && $role !== 'admin') {
            $error = 'You cannot change your own admin role.';
        } else {
            try {
                query('UPDATE Users SET username=?, email=?, role=? WHERE user_id=?', [$username, $email, $role, $targetId]);
                go('admin-users');
            } catch (PDOException $exception) {
                if ($exception->getCode() !== '23000') throw $exception;
                $error = 'That username or email is already in use.';
            }
        }
    }
}
$edit = $editId ? query('SELECT user_id, username, email, role FROM Users WHERE user_id=?', [$editId])->fetch() : false;
$remove = $deleteId ? query('SELECT user_id, username FROM Users WHERE user_id=?', [$deleteId])->fetch() : false;
$accounts = query('SELECT user_id, username, email, role, created_at FROM Users ORDER BY user_id')->fetchAll();

ob_start();
?>
<nav class="actions tabs">
    <a class="button" href="admin">Dashboard</a>
    <a class="button" href="admin-users">Users</a>
    <a class="button" href="admin-projects">Projects</a>
    <a class="button" href="admin-journals">Journals</a>
</nav>
<h1>Manage Users</h1>
<?php if ($error): ?><p role="alert" style="color: #b00020;"><?= h($error) ?></p><?php endif; ?>
<?php if ($edit): ?>
    <form method="post">
        <?php token(); ?>
        <input type="hidden" name="user_id" value="<?= (int) $edit['user_id'] ?>">
        <label>Username<input name="username" maxlength="50" value="<?= h($_POST['username'] ?? $edit['username']) ?>" required></label>
        <label>Email<input type="email" name="email" maxlength="255" value="<?= h($_POST['email'] ?? $edit['email']) ?>" required></label>
        <label>Role<select name="role">
            <?php foreach (['user', 'admin'] as $role): ?>
                <option <?= $role === ($_POST['role'] ?? $edit['role']) ? 'selected' : '' ?>><?= h($role) ?></option>
            <?php endforeach; ?>
        </select></label>
        <button class="primary" name="action" value="save">Save User</button>
        <a class="button" href="admin-users">Cancel</a>
    </form>
<?php endif; ?>
<?php if ($remove): ?>
    <form method="post">
        <?php token(); ?>
        <input type="hidden" name="user_id" value="<?= (int) $remove['user_id'] ?>">
        <p>Delete <?= h($remove['username']) ?>?</p>
        <button class="danger" name="action" value="delete">Delete User</button>
        <a class="button" href="admin-users">Cancel</a>
    </form>
<?php endif; ?>
<div class="admin-table-container"><table class="admin-table">
    <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach ($accounts as $account): ?>
            <tr>
                <td><?= h($account['username']) ?></td>
                <td><?= h($account['email']) ?></td>
                <td><?= h($account['role']) ?></td>
                <td class="actions">
                    <a href="admin-users?edit=<?= (int) $account['user_id'] ?>">Edit</a>
                    <a href="admin-users?delete=<?= (int) $account['user_id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/layout.php'; ?>
