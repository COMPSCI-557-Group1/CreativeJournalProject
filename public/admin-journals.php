<?php
require __DIR__ . '/common.php';
requireAdmin();
$entries = query('SELECT j.*, p.title AS project_title, u.username FROM Journals j JOIN Projects p ON p.project_id=j.project_id JOIN Users u ON u.user_id=j.author_id ORDER BY j.journal_id DESC')->fetchAll();
ob_start();
?>
<nav class="actions tabs">
    <a class="button" href="admin">Dashboard</a>
    <a class="button" href="admin-users">Users</a>
    <a class="button" href="admin-projects">Projects</a>
    <a class="button" href="admin-journals">Journals</a>
</nav>
<h1>Manage Journal Entries</h1>
<p>Choose a project to add a journal entry.</p>
<div class="admin-table-container"><table class="admin-table">
    <thead><tr><th>Title</th><th>Project</th><th>Author</th><th>Type</th><th>Actions</th></tr></thead>
    <tbody>
        <?php if (!$entries): ?><tr><td colspan="5">No entries yet.</td></tr><?php endif; ?>
        <?php foreach ($entries as $entry): ?>
            <tr>
                <td><?= h($entry['title']) ?></td>
                <td><a href="journal?project=<?= (int) $entry['project_id'] ?>"><?= h($entry['project_title']) ?></a></td>
                <td><?= h($entry['username']) ?></td>
                <td><?= h($entry['entry_type']) ?></td>
                <td class="actions">
                    <a href="entry-form?project=<?= (int) $entry['project_id'] ?>&amp;entry=<?= (int) $entry['journal_id'] ?>">Edit</a>
                    <a href="delete?project=<?= (int) $entry['project_id'] ?>&amp;entry=<?= (int) $entry['journal_id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/layout.php'; ?>
