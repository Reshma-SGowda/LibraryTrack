<?php // ✅ Only here, not in header.php
include('../includes/db_connect.php');
include('../includes/header.php'); // header.php should NOT contain session_start()

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// -----------------------------
// Fetch counts safely
// -----------------------------

// Total books
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
$total_books = ($result) ? mysqli_fetch_assoc($result)['total'] : 0;

// Total students
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$total_students = ($result) ? mysqli_fetch_assoc($result)['total'] : 0;

// Total issued books
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM issued_books WHERE status='Issued'");
$total_issued = ($result) ? mysqli_fetch_assoc($result)['total'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LibraTrack | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; }
        .navbar-brand { font-weight: 600; letter-spacing: 0.5px; }
        .logout-btn { border: 1px solid #fff; color: #fff; }
        .logout-btn:hover { background-color: #fff; color: #0d6efd; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">📚 LibraTrack Admin</a>
        <div class="d-flex">
            <a href="../logout.php" class="btn logout-btn">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4 text-center fw-bold text-primary">Welcome, <?php echo $_SESSION['admin_name']; ?>!</h3>

    <div class="row g-4">
        <!-- Total Books -->
        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Total Books</h5>
                    <h2 class="fw-bold text-primary"><?php echo $total_books; ?></h2>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Total Students</h5>
                    <h2 class="fw-bold text-success"><?php echo $total_students; ?></h2>
                </div>
            </div>
        </div>

        <!-- Total Issued Books -->
        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Issued Books</h5>
                    <h2 class="fw-bold text-danger"><?php echo $total_issued; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links Section -->
    <div class="mt-5">
        <h5 class="text-secondary mb-3">📋 Quick Links</h5>
        <div class="list-group">
            <a href="manage_books.php" class="list-group-item list-group-item-action">Manage Books</a>
            <a href="manage_students.php" class="list-group-item list-group-item-action">Manage Students</a>
            <a href="issue_book.php" class="list-group-item list-group-item-action">Issue Book</a>
            <a href="return_book.php" class="list-group-item list-group-item-action">Return Book</a>
            <a href="view_issued_book.php" class="list-group-item list-group-item-action">View Issued Books</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
