<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('teacher');

// Get teacher's subjects and feedback
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
$teacher_id = $_SESSION['id'];

// Get teacher's subjects
$subjects_query = "SELECT s.* FROM subjects s 
                  JOIN teachers t ON s.id = t.subject_id 
                  WHERE t.id = $teacher_id";
$subjects_result = mysqli_query($conn, $subjects_query);

// Get feedback for teacher
$feedback_query = "SELECT f.*, s.name as subject_name, u.username as student_name 
                  FROM feedback f 
                  JOIN subjects s ON f.subject_id = s.id 
                  JOIN users u ON f.student_id = u.id 
                  WHERE f.teacher_id = $teacher_id 
                  ORDER BY f.created_at DESC";
$feedback_result = mysqli_query($conn, $feedback_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .dashboard-container {
            padding: 2rem;
            min-height: calc(100vh - 60px);
        }
        
        .welcome-section {
            margin-bottom: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 1rem;
            color: white;
            text-align: center;
        }
        
        .stat-card {
            height: 100%;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .feedback-card {
            margin-bottom: 1.5rem;
            border-radius: 1rem;
            overflow: hidden;
        }
        
        .rating-badge {
            font-size: 1.25rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
        }
        
        .feedback-item {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .feedback-item:hover {
            background: rgba(0,0,0,0.02);
        }
        
        .feedback-item:last-child {
            border-bottom: none;
        }
        
        .feedback-content {
            white-space: pre-line;
            line-height: 1.5;
        }
        
        .subject-filter {
            margin-bottom: 1.5rem;
        }
        
        .subject-filter .dropdown-toggle {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }
        
        .subject-filter .dropdown-menu {
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Student Feedback System</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-item nav-link">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a class="nav-item nav-link" href="../includes/logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">
        <div class="welcome-section">
            <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
            <p class="mt-3">Here's what your students think about your teaching. Use this feedback to improve and excel!</p>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Feedback</h5>
                        <h2 class="mt-3"><?php echo mysqli_num_rows($feedback_result); ?></h2>
                        <p class="text-muted">Total feedback received</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Average Rating</h5>
                        <h2 class="mt-3"><?php
                            $total = 0;
                            $count = mysqli_num_rows($feedback_result);
                            while($row = mysqli_fetch_assoc($feedback_result)) {
                                $total += $row['rating'];
                            }
                            mysqli_data_seek($feedback_result, 0); // Reset pointer
                            echo number_format($total / $count, 1);
                        ?></h2>
                        <p class="text-muted">Average student rating</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Subjects Taught</h5>
                        <h2 class="mt-3"><?php echo mysqli_num_rows($subjects_result); ?></h2>
                        <p class="text-muted">Subjects you're teaching</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card feedback-card">
                    <div class="card-header subject-filter">
                        <h5 class="card-title mb-0">Feedback for Your Subjects</h5>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="subjectFilter" data-bs-toggle="dropdown">
                                Filter by Subject
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="subjectFilter">
                                <li><a class="dropdown-item" href="?subject=all">All Subjects</a></li>
                                <?php while($subject = mysqli_fetch_assoc($subjects_result)): ?>
                                    <li><a class="dropdown-item" href="?subject=<?php echo $subject['id']; ?>
                                            "><?php echo $subject['name']; ?></a></li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Subject</th>
                                        <th>Rating</th>
                                        <th>Feedback</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($feedback = mysqli_fetch_assoc($feedback_result)): ?>
                                        <tr class="feedback-item">
                                            <td><?php echo $feedback['student_name']; ?></td>
                                            <td><?php echo $feedback['subject_name']; ?></td>
                                            <td>
                                                <span class="rating-badge bg-<?php 
                                                    echo $feedback['rating'] >= 4 ? 'success' : 
                                                    ($feedback['rating'] >= 3 ? 'warning' : 'danger');
                                                ?>">
                                                    <?php echo $feedback['rating']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="feedback-content">
                                                    <?php echo htmlspecialchars($feedback['feedback_text']); ?>
                                                </div>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($feedback['created_at'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add animation to feedback items
        document.addEventListener('DOMContentLoaded', function() {
            const feedbackItems = document.querySelectorAll('.feedback-item');
            feedbackItems.forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    item.style.transition = 'all 0.5s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, 100);
            });
        });

        // Filter dropdown functionality
        document.getElementById('subjectFilter').addEventListener('click', function() {
            this.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('subjectFilter');
            if (!dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });
    </script>
</body>
</html>
