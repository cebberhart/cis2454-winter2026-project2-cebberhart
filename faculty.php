<?php
require_once 'db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?? 0;
$name = htmlspecialchars(filter_input(INPUT_POST, 'name') ?? '');
$email = htmlspecialchars(filter_input(INPUT_POST, 'email') ?? '');

if ($action === 'insert' && $name !== '' && $email !== '') {
    $stmt = $db->prepare('INSERT INTO faculty (name, email) VALUES (:name, :email)');
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':email', $email);
    $stmt->execute();
    header('Location: faculty.php');
    exit;
}

if ($action === 'update' && $id > 0 && $name !== '' && $email !== '') {
    $stmt = $db->prepare('UPDATE faculty SET name=:name, email=:email WHERE id=:id');
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':email', $email);
    $stmt->execute();
    header('Location: faculty.php');
    exit;
}

if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare('DELETE FROM faculty WHERE id=:id');
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    header('Location: faculty.php');
    exit;
}

$stmt = $db->prepare('SELECT id, name, email FROM faculty');
$stmt->execute();
$faculty = $stmt->fetchAll();
$stmt->closeCursor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty</title>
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

<h2>Faculty</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    <?php foreach ($faculty as $member): ?>
    <tr>
        <td><?= htmlspecialchars($member['id']) ?></td>
        <td><?= htmlspecialchars($member['name']) ?></td>
        <td><?= htmlspecialchars($member['email']) ?></td>
        <td>
            <a href="faculty.php?action=delete&id=<?= urlencode($member['id']) ?>"
               onclick="return confirm('Delete this faculty member?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Add Faculty</h3>
<form method="post" action="faculty.php">
    <input type="hidden" name="action" value="insert">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    <input type="submit" value="Add Faculty">
</form>

<h3>Update Faculty</h3>
<form method="post" action="faculty.php">
    <input type="hidden" name="action" value="update">
    ID (to update): <input type="number" name="id" required><br><br>
    New Name: <input type="text" name="name" required><br><br>
    New Email: <input type="text" name="email" required><br><br>
    <input type="submit" value="Update Faculty">
</form>

<hr>
<footer><p>Registration Database &copy; 2026</p></footer>
</body>
</html>