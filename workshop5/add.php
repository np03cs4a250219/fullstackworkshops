<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
$subjects = $pdo->query('SELECT SubjectID, SubjectName FROM Subject ORDER BY SubjectName')->fetchAll();

$errors = [];
$title = '';
$description = '';
$subjectId = '';
$level = 'Beginner';
$durationWeeks = '';
$imageUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $subjectId = filter_var($_POST['subject_id'] ?? '', FILTER_VALIDATE_INT);
    $level = trim($_POST['level'] ?? '');
    $durationWeeks = filter_var($_POST['duration_weeks'] ?? '', FILTER_VALIDATE_INT);
    $imageUrl = trim($_POST['image_url'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if ($subjectId === false || $subjectId < 1) {
        $errors[] = 'Please select a valid subject.';
    }
    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please select a valid difficulty level.';
    }
    if ($durationWeeks === false || $durationWeeks < 1 || $durationWeeks > 52) {
        $errors[] = 'Duration must be a whole number between 1 and 52 weeks.';
    }
    if ($imageUrl !== '' && mb_strlen($imageUrl) > 500) {
        $errors[] = 'Image URL must be 500 characters or fewer.';
    }

    // Secure Image Upload Validation
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (SubjectID, Title, Description, ImageURL, MainImage, Level, DurationWeeks)
                 VALUES (:subject_id, :title, :description, :image_url, :image, :level, :duration_weeks)'
            );
            $stmt->execute([
                'subject_id' => $subjectId,
                'title' => $title,
                'description' => $description,
                'image_url' => $imageUrl !== '' ? $imageUrl : null,
                'image' => $imageFile, // NULL when no file was chosen
                'level' => $level,
                'duration_weeks' => $durationWeeks,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course — EduHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Add Course</h1>
        <nav><a href="index.php">Back to Courses</a>
        <li><a href="logout.php">Logout</a></li></nav>
    </header>

    <main>
        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

            <label for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id">
                <option value="">-- Select Subject --</option>
                <?php foreach ($subjects as $s): ?>
                    <option value="<?= (int) $s['SubjectID'] ?>" <?= ($subjectId == $s['SubjectID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['SubjectName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="description">Description</label>
            <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

            <label for="level">Level</label>
            <select id="level" name="level">
                <?php foreach ($allowedLevels as $lvl): ?>
                    <option value="<?= htmlspecialchars($lvl) ?>" <?= ($level === $lvl) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lvl) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="duration_weeks">Duration (Weeks)</label>
            <input type="number" id="duration_weeks" name="duration_weeks" min="1" max="52"
                   value="<?= htmlspecialchars((string) $durationWeeks) ?>">

            <label for="image_url">Image URL (optional)</label>
            <input type="text" id="image_url" name="image_url" value="<?= htmlspecialchars($imageUrl) ?>">

            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

            <button type="submit">Add</button>
        </form>
    </main>
</body>
</html>