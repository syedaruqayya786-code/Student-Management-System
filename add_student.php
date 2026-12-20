
<?php

include 'db.php';

// Check whether the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and clean the form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    // Validate the input fields
    if (empty($name) || empty($email) || empty($course)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email address.");
    }

    // Insert student details into database
    $sql = "INSERT INTO students (name, email, course)
            VALUES (:name, :email, :course)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':course' => $course
    ]);

    // Return to the student list
    header("Location: index.php");
    exit;

} else {
    die("Invalid request.");
}

?>
