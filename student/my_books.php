<?php
session_start();
include('../includes/db_connect.php');

// ✅ Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// ✅ Fetch books issued to this student
$query = "
    SELECT b.book_title, b.author, b.category, ib.issue_date, ib.return_date, ib.status
    FROM issued_books ib
    JOIN books b ON ib.book_id = b.id
    WHERE ib.student_id = '$student_id'
    ORDER BY ib.issue_date DESC
";

$result = mysqli_query($conn, $query);

// ✅ Check if query succeeded
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Books | LibraTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include('../includes/header.php'); ?>

<div class="container mt-5">
    <h3 class="mb-4 text-center">📖 My Issued Books</h3>
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($book = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($book['book_title']); ?></td>
                                <td><?= htmlspecialchars($book['author']); ?></td>
                                <td><?= htmlspecialchars($book['category']); ?></td>
                                <td><?= htmlspecialchars($book['issue_date']); ?></td>
                                <td><?= htmlspecialchars($book['return_date']); ?></td>
                                <td><?= htmlspecialchars($book['status']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-muted">No books issued currently.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
