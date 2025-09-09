<?php
require_once 'student.php';
$student = new Student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($student->create($_POST['id_number'], $_POST['name'], $_POST['email'], $_POST['course'])) {
        header("Location: main.php");
        exit;
    } else {
        echo "Failed to create record.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h2>Add New Student</h2>
    <form method="post">
        <label>ID Number:</label><br>
        <input type="text" name="id_number" required><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" required><br><br>

        <button type="submit">Save</button>
        <a href="main.php">Cancel</a>
    </form>
</body>
</html>
