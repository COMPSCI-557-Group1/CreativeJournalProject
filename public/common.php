<?php
session_start();
require __DIR__ . '/db.php';

function query($sql, $values = []) {
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($values);
    return $statement;
}

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function go($page) {
    header('Location: ' . $page, true, 303);
    exit;
}

function stop($message, $status = 404) {
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<p role="alert" style="color: #b00020;">' . h($message) . '</p>';
    exit;
}

function token() {
    echo '<input type="hidden" name="token" value="' . h($_SESSION['token']) . '">';
}

function requireProject($id) {
    global $user, $isAdmin;
    $project = query(
        'SELECT p.*, (SELECT m.member_role FROM ProjectMembers m
            WHERE m.project_id = p.project_id AND m.user_id = ?) AS member_role
        FROM Projects p WHERE p.project_id = ? AND
        ((? + 0) = 1 OR p.owner_id = ? OR EXISTS (SELECT 1 FROM ProjectMembers m WHERE m.project_id = p.project_id AND m.user_id = ?))',
        [$user, $id, (int) $isAdmin, $user, $user]
    )->fetch();
    if (!$project) stop('Project not found or you do not have access.');
    return $project;
}

$user = $_SESSION['user_id'] ?? 0;
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && !hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
    stop('Reload the page and try again.', 400);
}

$id = (int) ($_GET['project'] ?? 0);
$entryId = (int) ($_GET['entry'] ?? 0);
$projectTypes = ['Course Project', 'Hackathon', 'Internship', 'Personal Project', 'Research', 'Other'];
$entryTypes = ['Progress', 'Decision', 'Challenge', 'Solution', 'Reflection', 'Meeting Notes', 'Other'];
if (!$user && empty($publicPage)) {
    go('auth');
}

$isAdmin = $user && query('SELECT role FROM Users WHERE user_id = ?', [$user])->fetchColumn() === 'admin';

function requireAdmin() {
    global $isAdmin;
    if (!$isAdmin) {
        stop('You need an admin account to open this page.', 403);
    }
}

function canEditProject($project) {
    global $user, $isAdmin;
    return $isAdmin || (int) $project['owner_id'] === (int) $user ||
        in_array($project['member_role'], ['Owner', 'Editor'], true);
}

function requireEditor($project) {
    if (!canEditProject($project)) {
        stop('You can view this project, but you cannot change it.', 403);
    }
}
