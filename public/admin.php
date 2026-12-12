<?php
require __DIR__ . '/common.php';
requireAdmin();

$userCount = query('SELECT COUNT(*) FROM Users')->fetchColumn();
$projectCount = query('SELECT COUNT(*) FROM Projects')->fetchColumn();
$journalCount = query('SELECT COUNT(*) FROM Journals')->fetchColumn();
$recent = query('SELECT p.*, u.username FROM Projects p JOIN Users u ON u.user_id=p.owner_id ORDER BY p.created_at DESC, p.project_id DESC LIMIT 5')->fetchAll();

ob_start();
?>
<nav class="actions tabs">
    <a class="button" href="admin">Dashboard</a>
    <a class="button" href="admin-users">Users</a>
    <a class="button" href="admin-projects">Projects</a>
    <a class="button" href="admin-journals">Journals</a>
</nav>
<h1>Administrator Dashboard</h1>
<div class="admin-stats">
    <div class="admin-stat"><h2>Users</h2><div class="stat-number"><?= h($userCount) ?></div></div>
    <div class="admin-stat"><h2>Projects</h2><div class="stat-number"><?= h($projectCount) ?></div></div>
    <div class="admin-stat"><h2>Journal Entries</h2><div class="stat-number"><?= h($journalCount) ?></div></div>
</div>
<h2>Recent Projects</h2>
<?php if (!$recent): ?><p>No projects yet.</p><?php endif; ?>
<?php foreach ($recent as $project): ?>
    <article class="card">
        <div><h2><?= h($project['title']) ?></h2><p>Owner: <?= h($project['username']) ?></p></div>
        <a class="button" href="journal?project=<?= (int) $project['project_id'] ?>">Open</a>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/layout.php'; ?>
