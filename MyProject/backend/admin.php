<?php
// Simple admin dashboard for uploading .blend files to models folder
$modelsDir = __DIR__ . '/../models/';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['blendfile'])) {
    $file = $_FILES['blendfile'];
    $filename = basename($file['name']);
    $target = $modelsDir . $filename;
    if (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) === 'blend') {
        if (move_uploaded_file($file['tmp_name'], $target)) {
            $message = "File uploaded successfully.";
        } else {
            $message = "Failed to upload file.";
        }
    } else {
        $message = "Only .blend files are allowed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - Upload Blender Files</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Upload Blender File (.blend)</h2>
    <?php if ($message): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <input type="file" name="blendfile" accept=".blend" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
    <hr>
    <h3>Current Blender Files</h3>
    <ul>
    <?php
    $files = glob($modelsDir . '*.blend');
    foreach ($files as $f) {
        echo '<li>' . basename($f) . '</li>';
    }
    ?>
    </ul>
</body>
</html>
