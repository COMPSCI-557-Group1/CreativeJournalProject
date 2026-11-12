<?php
require __DIR__ . '/common.php';
$account = query('SELECT username, email FROM Users WHERE user_id = ?', [$user])->fetch();
if (!$account) stop('Account not found.');
ob_start();
?>
<h1>Profile</h1>
<div class="card"><div><h2><?= h($account['username']) ?></h2><p><?= h($account['email']) ?></p></div></div>
<?php require __DIR__ . '/layout.php'; ?>
