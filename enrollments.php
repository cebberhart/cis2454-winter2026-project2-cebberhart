<?php
require_once 'db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?? 0;
$student_id = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT) ?? 0;
$section_id = filter_input(INPUT_POST, 'section_id', FILTER_VALIDATE_INT) ?? 0;
$grade = htmlspecialchars(filter_input(INPUT_POST, 'grade') ?? '');

if ($action === 'insert' && $student_id > 0 && $section_id > 0) {
    $stmt = $db->prepare('INSERT INTO enrollments (student_id, section_id, grade) VALUES (:student_id, :section_id, :grade)');
    $stmt->bindValue(':student_id', $student_id);
    $stmt->bindValue(':section_id', $section_id);
    $stmt->bindValue(':grade', $grade);
    $stmt->execute();
    header('Location: enrollments.php');
    exit;
}

if ($action === 'update' && $id > 0 && $student_id > 0 && $section_id > 0) {
    $stmt = $db->prepare('UPDATE enrollments SET student_id=:student_id, section_id=:section_id, grade=:grade WHERE id=:id');
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':student_id', $student_id);
    $stmt->bindValue(':section_id', $section_id);
    $stmt->bindValue(':grade', $grade);
    $stmt->execute();
    header('Location: enrollments.php');
    exit;
}

if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare('DELETE FROM enrollments WHERE id=:id');
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    header('Location: enrollments.php');
    exit;
}

$stmt = $db->prepare('SELECT e.id, s.name AS student_name, c.name AS course_name, c.code AS course_code, sec.semester, e.grade
                      FROM enrollments e
                      JOIN students s ON e.student_id = s.id
                      JOIN sections sec ON e.section_id = sec.id
                      JOIN courses c ON sec.course_code = c.code');
$stmt->execute();
$enrollments = $stmt->fetchAll();
$stmt->closeCursor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrollments</title>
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

<h2>Enrollments</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Course</th>
        <th>Semester</th>
        <th>Grade</th>
        <th>Action</th>
    </tr>
    <?php foreach ($enrollments as $enrollment): ?>
    <tr>
        <td><?= htmlspecialchars($enrollment['id']) ?></td>
        <td><?= htmlspecialchars($enrollment['student_name']) ?></td>
        <td><?= htmlspecialchars($enrollment['course_code'] . ' - ' . $enrollment['course_name']) ?></td>
        <td><?= htmlspecialchars($enrollment['semester']) ?></td>
        <td><?= htmlspecialchars($enrollment['grade']) ?></td>
        <td>
            <a href="enrollments.php?action=delete&id=<?= urlencode($enrollment['id']) ?>"
               onclick="return confirm('Delete this enrollment?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Add Enrollment</h3>
<form method="post" action="enrollments.php">
    <input type="hidden" name="action" value="insert">
    Student ID: <input type="number" name="student_id" required><br><br>
    Section ID: <input type="number" name="section_id" required><br><br>
    Grade: <input type="text" name="grade" placeholder="e.g. A"><br><br>
    <input type="submit" value="Add Enrollment">
</form>

<h3>Update Enrollment</h3>
<form method="post" action="enrollments.php">
    <input type="hidden" name="action" value="update">
    ID (to update): <input type="number" name="id" required><br><br>
    New Student ID: <input type="number" name="student_id" required><br><br>
    New Section ID: <input type="number" name="section_id" required><br><br>
    New Grade: <input type="text" name="grade"><br><br>
    <input type="submit" value="Update Enrollment">
</form>

<hr>
<footer><p>Registration Database &copy; 2026</p></footer>
</body>
</html>