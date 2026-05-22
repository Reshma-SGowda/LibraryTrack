<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php');

// Only admin can access
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// Fetch all students
$students = mysqli_query($conn, "SELECT student_id, name FROM students ORDER BY name ASC");

// Fetch all available books
$books = mysqli_query($conn, "SELECT id, book_title, category, quantity FROM books WHERE quantity > 0 ORDER BY book_title ASC");

// Handle Issue Book Form
$message = "";
if(isset($_POST['issue_book'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $issue_date = date('Y-m-d');
    $return_date = mysqli_real_escape_string($conn, $_POST['return_date']);
    $status = 'Issued';

    // Check if book is available
    $check = mysqli_query($conn, "SELECT quantity FROM books WHERE id='$book_id'");
    $book_data = mysqli_fetch_assoc($check);

    if($book_data && $book_data['quantity'] > 0) {
        // Insert into issued_books
        $insert = mysqli_query($conn, "INSERT INTO issued_books (student_id, book_id, issue_date, return_date, status) 
                                      VALUES ('$student_id', '$book_id', '$issue_date', '$return_date', '$status')");
        if($insert) {
            // Decrease book quantity
            mysqli_query($conn, "UPDATE books SET quantity = quantity - 1 WHERE id='$book_id'");
            $message = "<div class='alert alert-success text-center'>✅ Book issued successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>❌ Error issuing book: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center'>⚠️ Book is out of stock!</div>";
    }
}

// Fetch issued books
$issued_books = mysqli_query($conn, "
    SELECT s.name AS student_name, b.book_title, b.category, ib.issue_date, ib.return_date, ib.status
    FROM issued_books ib
    JOIN students s ON ib.student_id = s.student_id
    JOIN books b ON ib.book_id = b.id
    ORDER BY ib.issue_date DESC
");

if(!$issued_books) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<div class="container py-4">
    <?= $message ?>

    <div class="row">
        <!-- Issue Book Form -->
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📖 Issue a Book</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Select Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- Select Student --</option>
                                <?php while($s = mysqli_fetch_assoc($students)): ?>
                                    <option value="<?= $s['student_id']; ?>"><?= htmlspecialchars($s['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Select Book</label>
                            <select name="book_id" class="form-select" required>
                                <option value="">-- Select Book --</option>
                                <?php while($b = mysqli_fetch_assoc($books)): ?>
                                    <option value="<?= $b['id']; ?>">
                                        <?= htmlspecialchars($b['book_title']); ?> (<?= htmlspecialchars($b['category']); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Return Date</label>
                            <input type="date" name="return_date" class="form-control" required>
                        </div>

                        <button type="submit" name="issue_book" class="btn btn-success w-100">Issue Book</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Issued Books Table -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">📋 Issued Books</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Student</th>
                                <th>Book</th>
                                <th>Category</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($issued_books) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($issued_books)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['student_name']); ?></td>
                                        <td><?= htmlspecialchars($row['book_title']); ?></td>
                                        <td><?= htmlspecialchars($row['category']); ?></td>
                                        <td><?= htmlspecialchars($row['issue_date']); ?></td>
                                        <td><?= htmlspecialchars($row['return_date']); ?></td>
                                        <td><?= htmlspecialchars($row['status']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-muted">No books issued yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
