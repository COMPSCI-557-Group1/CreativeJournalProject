<?php
require __DIR__ . '/common.php';
$project = requireProject($id);
$owner = $isAdmin || (int) $project['owner_id'] === $user;
$title = $project['title'];
$back = 'projects';
if ($entryId) {
    requireEditor($project);
    $entry = query('SELECT * FROM Journals WHERE journal_id=? AND project_id=?', [$entryId, $id])->fetch();
    if (!$entry) stop('Entry not found.');
    if (!$owner && (int) $entry['author_id'] !== $user) stop('Only the entry author or project owner can delete this entry.', 403);
    $title = $entry['title'];
    $back = 'journal?project=' . $id;
} elseif (!$owner) {
    stop('Only the owner can delete this project.', 403);
}
if ($post) {
    if ($entryId) query('DELETE FROM Journals WHERE journal_id=? AND project_id=?', [$entryId, $id]);
    else query('DELETE FROM Projects WHERE project_id=? AND (owner_id=? OR (? + 0)=1)', [$id, $user, (int) $isAdmin]);
    go($back);
}
ob_start();
?>
<h1>Delete <?= $entryId ? 'Entry' : 'Project' ?>?</h1>
<form method="post">
    <?php token(); ?><p><?= h($title) ?></p>
    <?php if (!$entryId): ?><p>This also deletes the project’s entries, memberships, and file records.</p><?php endif; ?>
    <button class="danger">Delete</button><a class="button" href="<?= h($back) ?>">Cancel</a>
</form>
<?php require __DIR__ . '/layout.php'; ?>
