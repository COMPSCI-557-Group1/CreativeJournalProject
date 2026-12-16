<?php
require __DIR__ . '/common.php';
$project = $id ? requireProject($id) : [];
if ($id && !$isAdmin && (int) $project['owner_id'] !== $user) stop('Only the owner can edit this project.', 403);
$error = '';
if ($post) {
    $title = trim($_POST['title']);
    $type = $_POST['project_type'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'] ?: null;
    $values = [$title, trim($_POST['description']), $type, $start, $end];
    if ($title === '' || strlen($title) > 150 || !in_array($type, $projectTypes, true) ||
        !validDate($start) || ($end && (!validDate($end) || $end < $start))) {
        $error = 'Check the title, project type, and dates.';
    } elseif ($id) {
        query('UPDATE Projects SET title=?, description=?, project_type=?, start_date=?, end_date=?
            WHERE project_id=? AND (owner_id=? OR (? + 0)=1)', array_merge($values, [$id, $user, (int) $isAdmin]));
        go('projects');
    } else {
        query('INSERT INTO Projects (title, description, project_type, start_date, end_date, owner_id)
            VALUES (?, ?, ?, ?, ?, ?)', array_merge($values, [$user]));
        go('projects');
    }
}
function validDate($value) {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value && $value >= '1000-01-01';
}
ob_start();
?>
<h1><?= $id ? 'Edit Project' : 'Add Project' ?></h1>
<form method="post">
    <?php token(); ?>
    <?php if ($error): ?>
        <p role="alert" style="color: #b00020;"><?= h($error) ?></p>
    <?php endif; ?>
    <label>Title<input name="title" maxlength="150" value="<?= h($_POST['title'] ?? $project['title'] ?? '') ?>" required></label>
    <label>Description<textarea name="description"><?= h($_POST['description'] ?? $project['description'] ?? '') ?></textarea></label>
    <label>Project type<select name="project_type">
        <?php foreach ($projectTypes as $type): ?>
            <option <?= $type === ($_POST['project_type'] ?? $project['project_type'] ?? '') ? 'selected' : '' ?>><?= h($type) ?></option>
        <?php endforeach; ?>
    </select></label>
    <label>Start date<input type="date" name="start_date" value="<?= h($_POST['start_date'] ?? $project['start_date'] ?? date('Y-m-d')) ?>" required></label>
    <label>End date<input type="date" name="end_date" value="<?= h($_POST['end_date'] ?? $project['end_date'] ?? '') ?>"></label>
    <button class="primary">Save Project</button><a class="button" href="projects">Cancel</a>
</form>
<?php require __DIR__ . '/layout.php'; ?>
