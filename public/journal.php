<?php
require __DIR__ . '/common.php';
$project = requireProject($id);
$entries = query('SELECT j.*, u.username FROM Journals j JOIN Users u ON u.user_id = j.author_id
    WHERE j.project_id = ? ORDER BY j.created_at, j.journal_id', [$id])->fetchAll();
ob_start();
?>
<a href="projects">← Back to Projects</a>
<h1><?= h($project['title']) ?></h1><p><?= h($project['description']) ?></p>
<nav class="actions tabs">
    <a class="button" href="files?project=<?= $id ?>">Files</a>
    <?php if (($isAdmin || (int) $project['owner_id'] === $user)): ?><a class="button" href="members?project=<?= $id ?>">Members</a><?php endif; ?>
</nav>
<div class="bar"><h2>Shared Journal</h2><?php if (canEditProject($project)): ?><a class="button primary" href="entry-form?project=<?= $id ?>">+ Add Entry</a><?php endif; ?></div>
<?php if ($entries): ?>
    <nav class="toc"><h2>Table of Contents</h2><ol>
        <?php foreach ($entries as $entry): ?>
            <li><a href="#entry-<?= h($entry['journal_id']) ?>"><?= h($entry['title']) ?></a></li>
        <?php endforeach; ?>
    </ol></nav>
<?php else: ?><p>No journal entries yet.</p><?php endif; ?>
<?php foreach ($entries as $entry): ?>
    <article class="card entry" id="entry-<?= h($entry['journal_id']) ?>">
        <time class="badge date"><?= h(substr($entry['created_at'], 0, 10)) ?></time>
        <div>
            <h2><?= h($entry['title']) ?></h2>
            <p><small><?= h($entry['entry_type']) ?> · <?= h($entry['username']) ?></small></p>
            <p class="entry-text"><?= h($entry['content']) ?></p>
        </div>
        <?php if (canEditProject($project)): ?>
        <div class="actions">
            <a class="button" href="entry-form?project=<?= $id ?>&amp;entry=<?= h($entry['journal_id']) ?>">Edit</a>
            <?php if ($isAdmin || $user === (int) $project['owner_id'] || $user === (int) $entry['author_id']): ?>
                <a class="button danger" href="delete?project=<?= $id ?>&amp;entry=<?= h($entry['journal_id']) ?>">Delete</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/layout.php'; ?>
