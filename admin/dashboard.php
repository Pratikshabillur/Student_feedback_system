<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('admin');

// Get statistics
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Get total feedback count
$total_feedback_query = "SELECT COUNT(*) as total FROM feedback";
$total_feedback_result = mysqli_query($conn, $total_feedback_query);
$total_feedback = mysqli_fetch_assoc($total_feedback_result)['total'];

// Get total concerns count
$total_concerns_query = "SELECT COUNT(*) as total FROM concerns";
$total_concerns_result = mysqli_query($conn, $total_concerns_query);
$total_concerns = mysqli_fetch_assoc($total_concerns_result)['total'];

// Get pending concerns count
$pending_concerns_query = "SELECT COUNT(*) as total FROM concerns WHERE status = 'pending'";
$pending_concerns_result = mysqli_query($conn, $pending_concerns_query);
$pending_concerns = mysqli_fetch_assoc($pending_concerns_result)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.css" rel="stylesheet">
    <style>
        .dashboard-container {
            padding: 20px;
        }
        .stat-card {
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .table-card {
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Student Feedback System</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-item nav-link">Welcome, Admin</span>
                <a class="nav-item nav-link" href="../includes/logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">
        <div class="row">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Feedback</h5>
                        <h2><?php echo $total_feedback; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Concerns</h5>
                        <h2><?php echo $total_concerns; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Pending Concerns</h5>
                        <h2><?php echo $pending_concerns; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card table-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Manage Teachers</h5>
                    </div>
                    <div class="card-body">
                        <a href="manage_teachers.php" class="btn btn-primary mb-3">Manage Teachers</a>
                        <a href="manage_subjects.php" class="btn btn-primary">Manage Subjects</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card table-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">View Feedback & Concerns</h5>
                    </div>
                    <div class="card-body">
                        <a href="view_feedback.php" class="btn btn-primary mb-3">View All Feedback</a>
                        <a href="view_concerns.php" class="btn btn-primary">View Concerns</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
