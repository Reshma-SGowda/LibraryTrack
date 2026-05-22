<?php
session_start();
include('../includes/db_connect.php');

// Redirect if student not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

if (isset($_POST['submit_feedback'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert feedback into database
    $query = "INSERT INTO feedback (student_id, message, submitted_on) 
              VALUES ('$student_id', '$message', NOW())";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Feedback submitted successfully!";
        header("Location: feedback_form.php");
        exit();
    } else {
        $_SESSION['error'] = "Error submitting feedback: " . mysqli_error($conn);
        header("Location: feedback_form.php");
        exit();
    }
}
?>
