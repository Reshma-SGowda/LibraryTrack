<?php
// admin/manage_books.php
session_start();
include('../includes/db_connect.php');

// Optional: Redirect if not logged in (enable later if needed)
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: ../index.php");
//     exit();
// }

// Handle Add Book Form Submission
if (isset($_POST['add_book'])) {
    $book_title = mysqli_real_escape_string($conn, $_POST['book_title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = (int)$_POST['quantity'];

    $insert = "INSERT INTO books (book_title, author, category, quantity) 
               VALUES ('$book_title', '$author', '$category', '$quantity')";
    if (mysqli_query($conn, $insert)) {
        header("Location: manage_books.php?msg=added");
        exit();
    } else {
        echo "<div class='alert alert-danger text-center'>Error adding book: " . mysqli_error($conn) . "</div>";
    }
}

// Handle Delete Book
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = "DELETE FROM books WHERE id='$id'";
    mysqli_query($conn, $delete);
    header("Location: manage_books.php?msg=deleted");
    exit();
}

// Fetch all books
$books = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Books | LibraTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">📚 LibraTrack Admin</a>
        <div class="d-flex">
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success text-center">
            <?= ($_GET['msg'] == 'added') ? '✅ Book added successfully!' : '🗑️ Book deleted successfully!'; ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Add Book Form -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Add New Book</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Book Title</label>
                            <input type="text" name="book_title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Author</label>
                            <input type="text" name="author" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" required min="1">
                        </div>
                        <button type="submit" name="add_book" class="btn btn-success w-100">Add Book</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Book List Table -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Book List</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>ID</th>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <?php if (mysqli_num_rows($books) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($books)): ?>
                                    <tr>
                                        <td><?= $row['id']; ?></td>
                                        <td><?= htmlspecialchars($row['book_title']); ?></td>
                                        <td><?= htmlspecialchars($row['author']); ?></td>
                                        <td><?= htmlspecialchars($row['category']); ?></td>
                                        <td><?= htmlspecialchars($row['quantity']); ?></td>
                                        <td>
                                            <a href="?delete=<?= $row['id']; ?>" 
                                               onclick="return confirm('Are you sure you want to delete this book?');" 
                                               class="btn btn-danger btn-sm">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-muted text-center">No books found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
