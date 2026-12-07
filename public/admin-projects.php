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

<h1>Project Management</h1>
<p>View and manage all projects in the system.</p>

<nav class="actions tabs">
    <a class="button" href="admin.php">Dashboard</a>
    <a class="button" href="admin-users.php">Users</a>
    <a class="button primary" href="admin-projects.php">Projects</a>
    <a class="button" href="admin-journals.php">Journals</a>
</nav>

<div class="bar">
    <h2>All Projects</h2>
</div>

<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Project ID</th>
                <th>Title</th>
                <th>Owner</th>
                <th>Project Type</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="7">Project data pending integration.</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="back">
    <a href="admin.php">Back to Dashboard</a>
</div>

<?php require __DIR__ . '/layout.php'; ?>