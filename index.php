
<?php

include 'db.php';

$sql = "SELECT * FROM students";
$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Student Management System</title>
</head>
<body>

    <h1>Student Management System</h1>

    <h2>Add New Student</h2>

    <form action="add_student.php" method="POST">

        <label>Student Name:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Course:</label>
        <input type="text" name="course" required>

        <br><br>

        <button type="submit">Add Student</button>

    </form>

    <h2>Student Details</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

        <?php foreach ($students as $student): ?>

        <tr>
            <td><?php echo (int) $student['id']; ?></td>

            <td><?php echo htmlspecialchars($student['name']); ?></td>

            <td><?php echo htmlspecialchars($student['email']); ?></td>

            <td><?php echo htmlspecialchars($student['course']); ?></td>

            <td>
                <a href="edit_student.php?id=<?php echo (int) $student['id']; ?>">
                    Edit
                </a>

                <form action="delete_student.php" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this student?');">

                    <input type="hidden" name="id"
                        value="<?php echo (int) $student['id']; ?>">

                    <button type="submit">Delete</button>

                </form>
            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>
