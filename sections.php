<?php
require_once 'db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?? 0;
$course_code = htmlspecialchars(filter_input(INPUT_POST, 'course_code') ?? '');
$faculty_id = filter_input(INPUT_POST, 'faculty_id', FILTER_VALIDATE_INT) ?? 0;
$semester = htmlspecialchars(filter_input(INPUT_POST, 'semester') ?? '');

if ($action === 'insert' && $course_code !== '' && $faculty_id > 0 && $semester !== '') {
    $stmt = $db->prepare('INSERT INTO sections (course_code, faculty_id, semester) VALUES (:course_code, :faculty_id, :semester)');
    $stmt->bindValue(':course_code', $course_code);
    $stmt->bindValue(':faculty_id', $faculty_id);
    $stmt->bindValue(':semester', $semester);
    $stmt->execute();
    header('Location: sections.php');
    exit;
}

if ($action === 'update' && $id > 0 && $course_code !== '' && $faculty_id > 0 && $semester !== '') {
    $stmt = $db->prepare('UPDATE sections SET course_code=:course_code, faculty_id=:faculty_id, semester=:semester WHERE id=:id');
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':course_code', $course_code);
    $stmt->bindValue(':faculty_id', $faculty_id);
    $stmt->bindValue(':semester', $semester);
    $stmt->execute();
    header('Location: sections.php');
    exit;
}

if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare('DELETE FROM sections WHERE id=:id');
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    header('Location: sections.php');
    exit;
}

$stmt = $db->prepare('SELECT s.id, s.semester, c.name AS course_name, c.code AS course_code, f.name AS faculty_name
                      FROM sections s
                      JOIN courses c ON s.course_code = c.code
                      JOIN faculty f ON s.faculty_id = f.id');
$stmt->execute();
$sections = $stmt->fetchAll();
$stmt->closeCursor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sections</title>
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

<h2>Sections</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Course</th>
        <th>Faculty</th>
        <th>Semester</th>
        <th>Action</th>
    </tr>
    <?php foreach ($sections as $section): ?>
    <tr>
        <td><?= htmlspecialchars($section['id']) ?></td>
        <td><?= htmlspecialchars($section['course_code'] . ' - ' . $section['course_name']) ?></td>
        <td><?= htmlspecialchars($section['faculty_name']) ?></td>
        <td><?= htmlspecialchars($section['semester']) ?></td>
        <td>
            <a href="sections.php?action=delete&id=<?= urlencode($section['id']) ?>"
               onclick="return confirm('Delete this section?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Add Section</h3>
<form method="post" action="sections.php">
    <input type="hidden" name="action" value="insert">
    Course Code: <input type="text" name="course_code" required><br><br>
    Faculty ID: <input type="number" name="faculty_id" required><br><br>
    Semester: <input type="text" name="semester" placeholder="e.g. Winter 2026" required><br><br>
    <input type="submit" value="Add Section">
</form>

<h3>Update Section</h3>
<form method="post" action="sections.php">
    <input type="hidden" name="action" value="update">
    ID (to update): <input type="number" name="id" required><br><br>
    New Course Code: <input type="text" name="course_code" required><br><br>
    New Faculty ID: <input type="number" name="faculty_id" required><br><br>
    New Semester: <input type="text" name="semester" required><br><br>
    <input type="submit" value="Update Section">
</form>

<hr>
<footer><p>Registration Database &copy; 2026</p></footer>
</body>
</html>