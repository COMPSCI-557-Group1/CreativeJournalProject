<?php
$user = $user ?? 0;
$content = ob_get_clean();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project Journal</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div>
        <header class="site-header">
            <strong>Project Journal</strong>
            <?php if ($user): ?>
                <nav aria-label="Main navigation">
                    <a href="projects">Projects</a>
                    <a href="profile">Profile</a>

                    <?php
                    $currentRole = query(
                        'SELECT role FROM Users WHERE user_id = ?',
                        [$user]
                    )->fetchColumn();
                    ?>

                    <?php if ($currentRole === 'admin'): ?>
                        <a href="admin.php">Admin Dashboard</a>
                    <?php endif; ?>
                </nav>
                <form class="logout" method="post" action="auth?action=logout">
                    <?php token(); ?>
                    <button>Logout</button>
                </form>
            <?php endif; ?>
        </header>
        <main>
            <?= $content ?>
        </main>
    </div>
</body>

</html>