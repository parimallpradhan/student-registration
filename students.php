
<?php

require_once "/etc/pari-tech/db.php";

$stmt = $conn->query(
    "SELECT * FROM students ORDER BY id DESC"
);

$students = $stmt->fetchAll();

$totalStudents = count($students);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registered Students | Pari Tech</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f1f5f9;
}

header {
    background: #0f172a;
    color: white;
    text-align: center;
    padding: 25px;
}

nav {
    background: #1e40af;
    padding: 15px;
    text-align: center;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 15px;
    font-weight: bold;
}

.container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 15px;
}

.stats, .table-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px #00000010;
}

.stats h1 {
    color: #2563eb;
    font-size: 35px;
}

.table-card {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

th {
    background: #1e40af;
    color: white;
    padding: 15px;
    text-align: left;
}

td {
    padding: 14px;
    border-bottom: 1px solid #e2e8f0;
}

.course {
    background: #dbeafe;
    color: #1e40af;
    padding: 6px 10px;
    border-radius: 15px;
}

.success {
    background: #dcfce7;
    color: #166534;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 6px;
}

footer {
    background: #0f172a;
    color: white;
    text-align: center;
    padding: 20px;
}
</style>
</head>

<body>

<header>
    <h1>Pari Tech Pvt. Ltd.</h1>
    <p>Student Management System</p>
</header>

<nav>
    <a href="index.html">Home</a>
    <a href="students.php">Registered Students</a>
</nav>

<div class="container">

    <h2>Registered Students</h2>

    <?php if (isset($_GET["success"])): ?>
        <div class="success">
            Student registered successfully!
        </div>
    <?php endif; ?>

    <div class="stats">
        <h3>Total Registered Students</h3>
        <h1><?= $totalStudents ?></h1>
    </div>

    <div class="table-card">

        <?php if ($totalStudents > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Registration Date</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($students as $student): ?>

                <tr>
                    <td><?= (int)$student["id"] ?></td>

                    <td>
                        <?= htmlspecialchars($student["name"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($student["email"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($student["phone"]) ?>
                    </td>

                    <td>
                        <span class="course">
                            <?= htmlspecialchars($student["course"]) ?>
                        </span>
                    </td>

                    <td>
                        <?= htmlspecialchars($student["registered_at"]) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

        <?php else: ?>

            <h3>No students registered yet!</h3>
            <p>New student registrations will appear here.</p>

        <?php endif; ?>

    </div>

</div>

<footer>
    &copy; 2026 Pari Tech Pvt. Ltd. All Rights Reserved.
</footer>

</body>
</html>

