<?php
require __DIR__ . '/common.php';
$project = requireProject($id);
$types = ['Document', 'Image', 'Code', 'Diagram', 'Presentation', 'Other'];
$error = '';
if ($post) {
    requireEditor($project);
    if (!is_dir($uploadDirectory)) {
        @mkdir($uploadDirectory, 0750, true);
    }
    $upload = $_FILES['file'] ?? [];
    $type = $_POST['file_type'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $name = basename($upload['name'] ?? '');
    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK ||
        $name === '' || strlen($name) > 255 || strlen($description) > 65535 ||
        !in_array($type, $types, true)) {
        $uploadErrors = [
            UPLOAD_ERR_INI_SIZE => 'This file is larger than the server allows.',
            UPLOAD_ERR_FORM_SIZE => 'This file is too large.',
            UPLOAD_ERR_PARTIAL => 'The upload stopped early. Try again.',
            UPLOAD_ERR_NO_FILE => 'Choose a file to upload.',
            UPLOAD_ERR_NO_TMP_DIR => 'The server upload folder is missing.',
            UPLOAD_ERR_CANT_WRITE => 'The server could not write the uploaded file.',
            UPLOAD_ERR_EXTENSION => 'The server stopped the upload.'
        ];
        $error = $uploadErrors[$upload['error'] ?? UPLOAD_ERR_NO_FILE]
            ?? 'Check the file name, type, and description.';
    } elseif (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        $error = 'Could not write to the upload folder. Check the folder setting in db.php.';
    } else {
        $storedName = bin2hex(random_bytes(20));
        $path = $uploadDirectory . '/' . $storedName;
        if (move_uploaded_file($upload['tmp_name'], $path)) {
            try {
                query('INSERT INTO Files (project_id, created_by, file_name, file_type, file_description, storage_path, file_size)
                    VALUES (?, ?, ?, ?, ?, ?, ?)', [$id, $user, $name, $type, $description, $storedName, $upload['size']]);
            } catch (PDOException $exception) {
                unlink($path);
                throw $exception;
            }
            go('files?project=' . $id);
        }
        $error = 'Could not save the file.';
    }
}
$files = query('SELECT f.*, u.username FROM Files f JOIN Users u ON u.user_id=f.created_by
    WHERE f.project_id=? ORDER BY f.uploaded_at DESC', [$id])->fetchAll();
ob_start();
?>
<a href="journal?project=<?= $id ?>">← Back to Journal</a>
<h1>Project Files</h1>
<?php if (canEditProject($project)): ?>
<form method="post" enctype="multipart/form-data">
    <?php token(); ?>
    <?php if ($error): ?>
        <p role="alert" style="color: #b00020;"><?= h($error) ?></p>
    <?php endif; ?>
    <label>File<input type="file" name="file" required></label>
    <label>File type<select name="file_type">
        <?php foreach ($types as $type): ?><option><?= h($type) ?></option><?php endforeach; ?>
    </select></label>
    <label>Description<input name="description"></label>
    <button class="primary">Upload File</button>
</form>
<?php endif; ?>
<?php if (!$files): ?><p>No files uploaded yet.</p><?php endif; ?>
<?php foreach ($files as $file): ?>
    <article class="card">
        <div><h2><?= h($file['file_name']) ?></h2><p><?= h($file['file_description']) ?></p>
        <small><?= h($file['file_type']) ?> · <?= h($file['username']) ?> · <?= h($file['file_size']) ?> bytes</small></div>
        <a class="button" href="download?project=<?= $id ?>&amp;file=<?= h($file['file_id']) ?>">Download</a>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/layout.php'; ?>
