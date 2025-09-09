<?php
require_once 'student.php';
$student = new Student();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: main.php");
    exit;
}

$data = $student->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($student->update($id, $_POST['id_number'], $_POST['name'], $_POST['email'], $_POST['course'])) {
        header("Location: main.php");
        exit;
    } else {
        echo "Failed to update record.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    <form method="post">
        <label>ID Number:</label><br>
        <input type="text" name="id_number" value="<?= $data['id_number'] ?>" required><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" value="<?= $data['name'] ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= $data['email'] ?>" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" value="<?= $data['course'] ?>" required><br><br>

        <button type="submit">Update</button>
        <a href="main.php">Cancel</a>
    </form>
</body>
</html>
