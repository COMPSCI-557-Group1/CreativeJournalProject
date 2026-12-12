<?php
require __DIR__ . '/common.php';
$projects = query('SELECT p.* FROM Projects p WHERE p.owner_id = ? OR EXISTS
    (SELECT 1 FROM ProjectMembers m WHERE m.project_id = p.project_id AND m.user_id = ?)
    ORDER BY p.created_at DESC', [$user, $user])->fetchAll();
ob_start();
?>
<div class="bar"><h1>My Projects</h1><a class="button primary" href="project-form">+ Add Project</a></div>
<?php if (!$projects): ?><p>No projects yet.</p><?php endif; ?>
<?php foreach ($projects as $project): ?>
    <article class="card">
        <div>
            <h2><?= h($project['title']) ?></h2><p><?= h($project['description']) ?></p>
            <span class="badge"><?= h($project['project_type']) ?></span>
        </div>
        <div class="actions">
            <a class="button" href="journal?project=<?= h($project['project_id']) ?>">View</a>
            <?php if (($isAdmin || (int) $project['owner_id'] === $user)): ?>
                <a class="button" href="project-form?project=<?= h($project['project_id']) ?>">Edit</a>
                <a class="button danger" href="delete?project=<?= h($project['project_id']) ?>">Delete</a>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/layout.php'; ?>
