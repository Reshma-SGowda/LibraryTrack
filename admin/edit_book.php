<?php
session_start();
include('../includes/db_connect.php');

// Redirect if admin not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

// Get book ID from URL
if (!isset($_GET['id'])) {
    header("Location: manage_books.php");
    exit();
}

$book_id = intval($_GET['id']);

// Fetch book details
$result = mysqli_query($conn, "SELECT * FROM books WHERE id='$book_id'");
if (mysqli_num_rows($result) == 0) {
    header("Location: manage_books.php");
    exit();
}

$book = mysqli_fetch_assoc($result);

// Handle update form submission
if (isset($_POST['update_book'])) {
    $title = mysqli_real_escape_string($conn, $_POST['book_title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = intval($_POST['quantity']);

    $update_query = "UPDATE books 
                     SET book_title='$title', author='$author', category='$category', quantity='$quantity' 
                     WHERE id='$book_id'";

    if (mysqli_query($conn, $update_query)) {
        $success = "Book updated successfully!";
        // Refresh book data
        $book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE id='$book_id'"));
    } else {
        $error = "Error updating book: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LibraTrack | Edit Book</title>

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

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">📚 LibraTrack Admin</a>
        <div class="d-flex">
            <a href="../logout.php" class="btn logout-btn">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4 text-center fw-bold text-primary">Edit Book</h3>

    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Book Title</label>
                            <input type="text" name="book_title" class="form-control" value="<?= htmlspecialchars($book['book_title']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Author</label>
                            <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($book['author']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($book['category']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="<?= $book['quantity']; ?>" required min="1">
                        </div>

                        <button type="submit" name="update_book" class="btn btn-primary w-100 fw-semibold">Update Book</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="manage_books.php" class="text-decoration-none">Back to Manage Books</a>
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
