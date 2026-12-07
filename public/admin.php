<?php
require __DIR__ . '/common.php';

$account = query(
    'SELECT username, role FROM Users WHERE user_id = ?',
    [$user]
)->fetch();

if (!$account || $account['role'] !== 'admin') {
    stop('Administrator access required.', 403);
}

ob_start();
?>

<h1>Administrator Dashboard</h1>
<p>Welcome, <?= h($account['username']) ?>.
    Manage users, projects, and journal entries.</p>

<nav class="actions tabs">
    <a class="button primary" href="admin.php">Dashboard</a>
    <a class="button" href="admin-users.php">Users</a>
    <a class="button" href="admin-projects.php">Projects</a>
    <a class="button" href="admin-journals.php">Journals</a>
</nav>

<div class="admin-stats">
    <div class="admin-stat">
        <h2>Total Users</h2>
        <div class="stat-number">—</div>
        <a href="admin-users.php">Manage Users</a>
    </div>

    <div class="admin-stat">
        <h2>Total Projects</h2>
        <div class="stat-number">—</div>
        <a href="admin-projects.php">Manage Projects</a>
    </div>

    <div class="admin-stat">
        <h2>Journal Entries</h2>
        <div class="stat-number">—</div>
        <a href="admin-journals.php">Manage Journals</a>
    </div>
</div>

<h2>Recent Projects</h2>

<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Project ID</th>
                <th>Project Title</th>
                <th>Owner</th>
                <th>Project Type</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="5">Project data pending integration.</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="back">
    <a href="projects">Back to My Projects</a>
</div>

<?php require __DIR__ . '/layout.php'; ?>