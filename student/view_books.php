<?php
session_start();
include('../includes/db_connect.php');

// Redirect if student not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_name = $_SESSION['student_name'];

// Fetch all available books
$books = mysqli_query($conn, "SELECT * FROM books WHERE quantity > 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LibraTrack | Available Books</title>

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
    <h3 class="mb-4 text-center fw-bold text-success">Available Books</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($books) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($books)): ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= htmlspecialchars($row['book_title']); ?></td>
                                <td><?= htmlspecialchars($row['author']); ?></td>
                                <td><?= htmlspecialchars($row['category']); ?></td>
                                <td><?= $row['quantity']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No books available at the moment.</td>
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
