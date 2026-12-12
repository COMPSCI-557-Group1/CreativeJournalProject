<?php
require __DIR__ . '/common.php';
requireAdmin();
$projects = query('SELECT p.*, u.username FROM Projects p JOIN Users u ON u.user_id=p.owner_id ORDER BY p.project_id DESC')->fetchAll();
ob_start();
?>
<nav class="actions tabs">
    <a class="button" href="admin">Dashboard</a>
    <a class="button" href="admin-users">Users</a>
    <a class="button" href="admin-projects">Projects</a>
    <a class="button" href="admin-journals">Journals</a>
</nav>
<div class="bar"><h1>Project Management</h1><a class="button primary" href="project-form">Add Project</a></div>
<div class="admin-table-container"><table class="admin-table">
    <thead><tr><th>Title</th><th>Owner</th><th>Type</th><th>Actions</th></tr></thead>
    <tbody>
        <?php if (!$projects): ?><tr><td colspan="4">No projects yet.</td></tr><?php endif; ?>
        <?php foreach ($projects as $project): ?>
            <tr>
                <td><?= h($project['title']) ?></td>
                <td><?= h($project['username']) ?></td>
                <td><?= h($project['project_type']) ?></td>
                <td class="actions">
                    <a href="journal?project=<?= (int) $project['project_id'] ?>">View</a>
                    <a href="project-form?project=<?= (int) $project['project_id'] ?>">Edit</a>
                    <a href="delete?project=<?= (int) $project['project_id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/layout.php'; ?>
