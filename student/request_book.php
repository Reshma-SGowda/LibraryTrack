<?php
include('../includes/db_connect.php');
include('../includes/header.php');

if(!isset($_SESSION['student_id'])){
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch all books with quantity > 0 (available books)
$result = mysqli_query($conn, "SELECT * FROM books WHERE quantity > 0");

if(isset($_POST['request_book'])){
    $book_id = $_POST['book_id'];

    // Check if book is available
    $book_check = mysqli_query($conn, "SELECT quantity FROM books WHERE id='$book_id'");
    $book = mysqli_fetch_assoc($book_check);

    if($book && $book['quantity'] > 0){
        // Insert request/borrow record
        mysqli_query($conn, "INSERT INTO borrowed_books(student_id, book_id) VALUES('$student_id','$book_id')");

        // Decrease quantity by 1
        mysqli_query($conn, "UPDATE books SET quantity = quantity - 1 WHERE id='$book_id'");

        echo "<div class='alert alert-success mt-3'>✅ Book requested successfully!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>❌ Book is not available!</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Request a Book</h2>
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Select Book</label>
            <select name="book_id" class="form-select" required>
                <option value="">-- Select Book --</option>
                <?php while($b = mysqli_fetch_assoc($result)): ?>
                    <option value="<?= $b['id'] ?>">
                        <?= htmlspecialchars($b['book_title']) ?> by <?= htmlspecialchars($b['author']) ?> (<?= htmlspecialchars($b['category']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" name="request_book" class="btn btn-primary">Request Book</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
