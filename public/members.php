<?php
require __DIR__ . '/common.php';
$project = requireProject($id);
if (!$isAdmin && (int) $project['owner_id'] !== $user) stop('Only the owner can manage members.', 403);
$error = '';
if ($post) {
    $member = query('SELECT user_id FROM Users WHERE username=?', [trim($_POST['username'])])->fetch();
    if (!$member || (int) $member['user_id'] === (int) $project['owner_id']) {
        $error = 'Enter the username of someone with an account.';
    } else {
        query("INSERT INTO ProjectMembers (project_id, user_id, member_role) VALUES (?, ?, 'Editor')
            ON DUPLICATE KEY UPDATE member_role = member_role", [$id, $member['user_id']]);
        go('members?project=' . $id);
    }
}
$members = query('SELECT u.username, m.member_role FROM ProjectMembers m JOIN Users u ON u.user_id=m.user_id
    WHERE m.project_id=? ORDER BY u.username', [$id])->fetchAll();
ob_start();
?>
<a href="journal?project=<?= $id ?>">← Back to Journal</a>
<h1>Project Members</h1>
<form method="post">
    <?php token(); ?>
    <?php if ($error): ?>
        <p role="alert" style="color: #b00020;"><?= h($error) ?></p>
    <?php endif; ?>
    <label>Teammate username<input name="username" maxlength="50" required></label>
    <button class="primary">Add Member</button>
</form>
<?php foreach ($members as $member): ?>
    <div class="card"><?= h($member['username']) ?> <span class="badge"><?= h($member['member_role']) ?></span></div>
<?php endforeach; ?>
<?php require __DIR__ . '/layout.php'; ?>
