
<?php

require_once "/etc/pari-tech/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$course = trim($_POST["course"] ?? "");

$allowedCourses = ["AWS", "DevOps", "AWS + DevOps"];

if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $phone === "" ||
    !in_array($course, $allowedCourses, true)
) {
    die("Invalid registration details.");
}

$sql = "INSERT INTO students
        (name, email, phone, course)
        VALUES (:name, :email, :phone, :course)";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":name" => $name,
    ":email" => $email,
    ":phone" => $phone,
    ":course" => $course
]);

header("Location: students.php?success=1");
exit;

?>

