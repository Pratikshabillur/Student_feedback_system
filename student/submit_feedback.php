<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('student');

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['id'];
    $teacher_id = $_POST['teacher_id'];
    $subject_id = $_POST['subject_id'];
    $rating = $_POST['rating'];
    $feedback_text = $_POST['feedback_text'];
    
    $conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    $sql = "INSERT INTO feedback (student_id, teacher_id, subject_id, rating, feedback_text) 
            VALUES (?, ?, ?, ?, ?)";
    
    if($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "iiisi", $student_id, $teacher_id, $subject_id, $rating, $feedback_text);
        
        if(mysqli_stmt_execute($stmt)) {
            header("location: dashboard.php?success=Feedback submitted successfully!");
        } else {
            header("location: dashboard.php?error=Error submitting feedback");
        }
        exit();
    }
}
?>
