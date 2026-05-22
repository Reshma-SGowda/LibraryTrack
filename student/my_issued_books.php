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

// Fetch issued books for this student
$query = "SELECT ib.issue_id, b.book_title, b.author, b.category, ib.issue_date, ib.return_date, ib.status
          FROM issued_books ib
          JOIN books b ON ib.book_id = b.id
          WHERE ib.student_id = '$student_id'";
$issued_books = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LibraTrack | My Issued Books</title>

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
            color: #198754;
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>
<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">📚 LibraTrack</a>
        <div class="d-flex">
            <a href="../logout.php" class="btn logout-btn">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4 text-center fw-bold text-success">My Issued Books</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($issued_books) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($issued_books)): ?>
                            <tr>
                                <td><?= $row['issue_id']; ?></td>
                                <td><?= htmlspecialchars($row['book_title']); ?></td>
                                <td><?= htmlspecialchars($row['author']); ?></td>
                                <td><?= htmlspecialchars($row['category']); ?></td>
                                <td><?= $row['issue_date']; ?></td>
                                <td><?= $row['return_date'] ?? 'Not Returned'; ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Issued'): ?>
                                        <span class="badge bg-warning text-dark">Issued</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Returned</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No books issued yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="text-end mt-3">
                <a href="dashboard.php" class="btn btn-success">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
