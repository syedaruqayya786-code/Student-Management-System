<?php

include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

    <h1>Edit Student Details</h1>

    <form action="update_student.php" method="POST">

        <input type="hidden" name="id"
               value="<?php echo $student['id']; ?>">

        <label>Name:</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($student['name']); ?>" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($student['email']); ?>" required>

        <br><br>

        <label>Course:</label>
        <input type="text" name="course"
               value="<?php echo htmlspecialchars($student['course']); ?>" required>

        <br><br>

        <button type="submit">Update Student</button>

    </form>

</body>
</html>