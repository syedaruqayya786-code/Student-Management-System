
<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if (!$id || empty($name) || empty($email) || empty($course)) {
        die("Please provide valid student details.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email address.");
    }

    $sql = "UPDATE students
            SET name = :name,
                email = :email,
                course = :course
            WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':id' => $id,
        ':name' => $name,
        ':email' => $email,
        ':course' => $course
    ]);

    header("Location: index.php");
    exit;

} else {
    die("Invalid request.");
}

?>
