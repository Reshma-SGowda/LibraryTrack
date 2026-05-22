<?php

include('../includes/db_connect.php');
include('../includes/header.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// Fetch all issued books
$query = "SELECT issued_books.issue_id, 
                 students.name AS student_name, 
                 books.book_title, 
                 issued_books.issue_date, 
                 issued_books.return_date, 
                 issued_books.status
          FROM issued_books
          JOIN students ON issued_books.student_id = students.student_id
          JOIN books ON issued_books.book_id = books.id
          ORDER BY issued_books.issue_date DESC";

$result = mysqli_query($conn, $query);
if (!$result) die("Query failed: " . mysqli_error($conn));
?>

<div class="container mt-4">
    <h3 class="mb-4 text-center text-primary">All Issued Books</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Issue ID</th>
                <th>Student</th>
                <th>Book</th>
                <th>Issue Date</th>
                <th>Return Date</th>
                <th>Status</th>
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
                            <td>" . ($row['return_date'] ?? '-') . "</td>
                            <td>{$row['status']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No issued books found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
