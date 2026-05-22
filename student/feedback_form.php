<?php
session_start();
include('../includes/db_connect.php');

// Redirect if student not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LibraTrack | Feedback</title>

    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 12px;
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
            color: #198754;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">📚 LibraTrack</a>
        <div class="d-flex">
            <a href="../logout.php" class="btn logout-btn">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4 text-center fw-bold text-success">Submit Your Feedback</h3>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="submit_feedback.php">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Feedback</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Write your feedback here..." required></textarea>
                        </div>

                        <button type="submit" name="submit_feedback" class="btn btn-success w-100 fw-semibold">Submit Feedback</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="dashboard.php" class="text-decoration-none">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
