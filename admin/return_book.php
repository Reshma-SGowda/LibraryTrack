<?php

include('../includes/db_connect.php');
include('../includes/header.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// Handle return action
if (isset($_GET['return_id'])) {
    $issue_id = intval($_GET['return_id']);
    $update = mysqli_query($conn, "UPDATE issued_books SET status='Returned', return_date=NOW() WHERE issue_id='$issue_id'");
    $msg = $update ? "Book returned successfully!" : "Error returning book: " . mysqli_error($conn);
}

// Fetch issued books
$query = "SELECT issued_books.issue_id, 
                 students.name AS student_name, 
                 books.book_title, 
                 issued_books.issue_date, 
                 issued_books.return_date, 
                 issued_books.status
          FROM issued_books
          JOIN students ON issued_books.student_id = students.student_id
          JOIN books ON issued_books.book_id = books.id
          WHERE issued_books.status='Issued'
          ORDER BY issued_books.issue_date DESC";

$result = mysqli_query($conn, $query);
if (!$result) die("Query failed: " . mysqli_error($conn));
?>

<div class="container mt-4">
    <h3 class="mb-4 text-center text-primary">Return Book</h3>
    <?php if (isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Issue ID</th>
                <th>Student</th>
                <th>Book</th>
                <th>Issue Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['issue_id']}</td>
                            <td>{$row['student_name']}</td>
                            <td>{$row['book_title']}</td>
                            <td>{$row['issue_date']}</td>
                            <td>
                                <a href='return_book.php?return_id={$row['issue_id']}' class='btn btn-success btn-sm' 
                                   onclick=\"return confirm('Return this book?')\">Return</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>No issued books found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
