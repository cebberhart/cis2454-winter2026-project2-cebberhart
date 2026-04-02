<?php
require_once 'db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? '';
$code = htmlspecialchars(filter_input(INPUT_POST, 'code') ?? filter_input(INPUT_GET, 'code') ?? '');
$name = htmlspecialchars(filter_input(INPUT_POST, 'name') ?? '');
$description = htmlspecialchars(filter_input(INPUT_POST, 'description') ?? '');
$credits = filter_input(INPUT_POST, 'credits', FILTER_VALIDATE_INT) ?? 0;

if ($action === 'insert' && $code !== '' && $name !== '' && $credits > 0) {
    $stmt = $db->prepare('INSERT INTO courses (code, name, description, credits) VALUES (:code, :name, :description, :credits)');
    $stmt->bindValue(':code', $code);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':description', $description);
    $stmt->bindValue(':credits', $credits);
    $stmt->execute();
    header('Location: courses.php');
    exit;
}

if ($action === 'update' && $code !== '' && $name !== '' && $credits > 0) {
    $stmt = $db->prepare('UPDATE courses SET name=:name, description=:description, credits=:credits WHERE code=:code');
    $stmt->bindValue(':code', $code);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':description', $description);
    $stmt->bindValue(':credits', $credits);
    $stmt->execute();
    header('Location: courses.php');
    exit;
}

if ($action === 'delete' && $code !== '') {
    $stmt = $db->prepare('DELETE FROM courses WHERE code=:code');
    $stmt->bindValue(':code', $code);
    $stmt->execute();
    header('Location: courses.php');
    exit;
}

$stmt = $db->prepare('SELECT code, name, description, credits FROM courses');
$stmt->execute();
$courses = $stmt->fetchAll();
$stmt->closeCursor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses</title>
</head>
<body>
<h1>Registration Database</h1>
<nav>
    <a href="index.php">Home</a> |
    <a href="courses.php">Courses</a> |
    <a href="faculty.php">Faculty</a> |
    <a href="students.php">Students</a> |
    <a href="sections.php">Sections</a> |
    <a href="enrollments.php">Enrollments</a>
</nav>
<hr>

<h2>Courses</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Code</th>
        <th>Name</th>
        <th>Description</th>
        <th>Credits</th>
        <th>Action</th>
    </tr>
    <?php foreach ($courses as $course): ?>
    <tr>
        <td><?= htmlspecialchars($course['code']) ?></td>
        <td><?= htmlspecialchars($course['name']) ?></td>
        <td><?= htmlspecialchars($course['description']) ?></td>
        <td><?= htmlspecialchars($course['credits']) ?></td>
        <td>
            <a href="courses.php?action=delete&code=<?= urlencode($course['code']) ?>"
               onclick="return confirm('Delete this course?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Add Course</h3>
<form method="post" action="courses.php">
    <input type="hidden" name="action" value="insert">
    Code: <input type="text" name="code" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Description: <input type="text" name="description"><br><br>
    Credits: <input type="number" name="credits" required><br><br>
    <input type="submit" value="Add Course">
</form>

<h3>Update Course</h3>
<form method="post" action="courses.php">
    <input type="hidden" name="action" value="update">
    Code (to update): <input type="text" name="code" required><br><br>
    New Name: <input type="text" name="name" required><br><br>
    New Description: <input type="text" name="description"><br><br>
    New Credits: <input type="number" name="credits" required><br><br>
    <input type="submit" value="Update Course">
</form>

<hr>
<footer><p>Registration Database &copy; 2026</p></footer>
</body>
</html>