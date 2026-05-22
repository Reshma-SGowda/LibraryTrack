<?php
// student/available_books.php
session_start();
include('../includes/db_connect.php');

// ✅ Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

// ✅ Fetch all available books
$query = "SELECT * FROM books WHERE quantity > 0";
$result = mysqli_query($conn, $query);

// ✅ Check for query errors
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Books | LibraTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include('../includes/header.php'); ?>

<div class="container mt-5">
    <h3 class="mb-4 text-center">📚 Available Books</h3>
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($book = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $book['id']; ?></td>
                                <td><?= htmlspecialchars($book['book_title']); ?></td>
                                <td><?= htmlspecialchars($book['author']); ?></td>
                                <td><?= htmlspecialchars($book['category']); ?></td>
                                <td><?= $book['quantity']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-muted">No books available currently.</td>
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
