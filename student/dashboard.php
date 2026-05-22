<?php
// student/dashboard.php
session_start();
include('../includes/db_connect.php');

// ✅ Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

// ✅ Fetch student details
$student_id = $_SESSION['student_id'];
$query = "SELECT * FROM students WHERE student_id='$student_id'";
$result = mysqli_query($conn, $query);

// ✅ Check for query errors
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard | LibraTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include('../includes/header.php'); ?>

<div class="container mt-5">
    <div class="card shadow-sm col-md-8 mx-auto">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Welcome, <?= htmlspecialchars($student['name']); ?>!</h4>
        </div>
        <div class="card-body">
            <p><strong>Username:</strong> <?= htmlspecialchars($student['username']); ?></p>
            <p><strong>Department:</strong> <?= htmlspecialchars($student['department']); ?></p>
            <p><strong>Register Number:</strong> <?= htmlspecialchars($student['reg_no']); ?></p>
            <a href="available_books.php" class="btn btn-success me-2">View Available Books</a>
            <a href="my_books.php" class="btn btn-primary">My Issued Books</a>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
