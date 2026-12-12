<?php
require __DIR__ . '/common.php';
$project = requireProject($id);
requireEditor($project);
$entry = [];
if ($entryId) {
    $entry = query('SELECT * FROM Journals WHERE journal_id=? AND project_id=?', [$entryId, $id])->fetch();
    if (!$entry) stop('Entry not found.');
}
$error = '';
if ($post) {
    $title = trim($_POST['title']);
    $type = $_POST['entry_type'];
    $content = trim($_POST['content']);
    if ($title === '' || strlen($title) > 150 || $content === '' || strlen($content) > 65535 ||
        !in_array($type, $entryTypes, true)) {
        $error = 'Check the title, entry type, and entry text.';
    } elseif ($entryId) {
        query('UPDATE Journals SET title=?, entry_type=?, content=? WHERE journal_id=? AND project_id=?',
            [$title, $type, $content, $entryId, $id]);
        go('journal?project=' . $id);
    } else {
        $pdo->beginTransaction();
        try {
            if ($isAdmin || (int) $project['owner_id'] === (int) $user) {
                query("INSERT INTO ProjectMembers (project_id, user_id, member_role)
                    VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE member_role = member_role",
                    [$id, $user, (int) $project['owner_id'] === (int) $user ? 'Owner' : 'Editor']);
            }
            query('INSERT INTO Journals (title, entry_type, content, project_id, author_id) VALUES (?, ?, ?, ?, ?)',
                [$title, $type, $content, $id, $user]);
            $pdo->commit();
        } catch (PDOException $exception) {
            $pdo->rollBack();
            throw $exception;
        }
        go('journal?project=' . $id);
    }
}
ob_start();
?>
<h1><?= $entryId ? 'Edit Journal Entry' : 'Add Journal Entry' ?></h1>
<form method="post">
    <?php token(); ?>
    <?php if ($error): ?>
        <p role="alert" style="color: #b00020;"><?= h($error) ?></p>
    <?php endif; ?>
    <label>Title<input name="title" maxlength="150" value="<?= h($_POST['title'] ?? $entry['title'] ?? '') ?>" required></label>
    <label>Entry type<select name="entry_type">
        <?php foreach ($entryTypes as $type): ?>
            <option <?= $type === ($_POST['entry_type'] ?? $entry['entry_type'] ?? '') ? 'selected' : '' ?>><?= h($type) ?></option>
        <?php endforeach; ?>
    </select></label>
    <label>Entry<textarea name="content" required><?= h($_POST['content'] ?? $entry['content'] ?? '') ?></textarea></label>
    <button class="primary">Save Entry</button><a class="button" href="journal?project=<?= $id ?>">Cancel</a>
</form>
<?php require __DIR__ . '/layout.php'; ?>
