<?php
require_once 'db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?? 0;
$name = htmlspecialchars(filter_input(INPUT_POST, 'name') ?? '');
$major = htmlspecialchars(filter_input(INPUT_POST, 'major') ?? '');

if ($action === 'insert' && $name !== '') {
    $stmt = $db->prepare('INSERT INTO students (name, major) VALUES (:name, :major)');
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':major', $major);
    $stmt->execute();
    header('Location: students.php');
    exit;
}

if ($action === 'update' && $id > 0 && $name !== '') {
    $stmt = $db->prepare('UPDATE students SET name=:name, major=:major WHERE id=:id');
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':major', $major);
    $stmt->execute();
    header('Location: students.php');
    exit;
}

if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare('DELETE FROM students WHERE id=:id');
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    header('Location: students.php');
    exit;
}

$stmt = $db->prepare('SELECT id, name, major FROM students');
$stmt->execute();
$students = $stmt->fetchAll();
$stmt->closeCursor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students</title>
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

<h2>Students</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Major</th>
        <th>Action</th>
    </tr>
    <?php foreach ($students as $student): ?>
    <tr>
        <td><?= htmlspecialchars($student['id']) ?></td>
        <td><?= htmlspecialchars($student['name']) ?></td>
        <td><?= htmlspecialchars($student['major']) ?></td>
        <td>
            <a href="students.php?action=delete&id=<?= urlencode($student['id']) ?>"
               onclick="return confirm('Delete this student?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Add Student</h3>
<form method="post" action="students.php">
    <input type="hidden" name="action" value="insert">
    Name: <input type="text" name="name" required><br><br>
    Major: <input type="text" name="major"><br><br>
    <input type="submit" value="Add Student">
</form>

<h3>Update Student</h3>
<form method="post" action="students.php">
    <input type="hidden" name="action" value="update">
    ID (to update): <input type="number" name="id" required><br><br>
    New Name: <input type="text" name="name" required><br><br>
    New Major: <input type="text" name="major"><br><br>
    <input type="submit" value="Update Student">
</form>

<hr>
<footer><p>Registration Database &copy; 2026</p></footer>
</body>
</html>