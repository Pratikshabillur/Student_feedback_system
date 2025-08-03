<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('student');

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['id'];
    $concern_text = $_POST['concern_text'];
    
    $conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    $sql = "INSERT INTO concerns (student_id, concern_text) VALUES (?, ?)";
    
    if($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "is", $student_id, $concern_text);
        
        if(mysqli_stmt_execute($stmt)) {
            header("location: dashboard.php?success=Concern submitted successfully!");
        } else {
            header("location: dashboard.php?error=Error submitting concern");
        }
        exit();
    }
}
?>
