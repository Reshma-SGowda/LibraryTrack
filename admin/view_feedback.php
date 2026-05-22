<?php
session_start();
include('../includes/db_connect.php');

// Redirect if admin not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

// Fetch all feedback with student names
$query = "SELECT f.feedback_id, s.name AS student_name, s.email, f.message, f.submitted_on
          FROM feedback f
          JOIN students s ON f.student_id = s.student_id
          ORDER BY f.submitted_on DESC";

$feedbacks = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LibraTrack | Student Feedback</title>

    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .logout-btn {
            border: 1px solid #fff;
            color: #fff;
        }
        .logout-btn:hover {
            background-color: #fff;
            color: #0d6efd;
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>
<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">📚 LibraTrack Admin</a>
        <div class="d-flex">
            <a href="../logout.php" class="btn logout-btn">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4 text-center fw-bold text-primary">Student Feedback</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Feedback</th>
                        <th>Submitted On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($feedbacks) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($feedbacks)): ?>
                            <tr>
                                <td><?= $row['feedback_id']; ?></td>
                                <td><?= htmlspecialchars($row['student_name']); ?></td>
                                <td><?= htmlspecialchars($row['email']); ?></td>
                                <td><?= htmlspecialchars($row['message']); ?></td>
                                <td><?= $row['submitted_on']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No feedback submitted yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="text-end mt-3">
                <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
