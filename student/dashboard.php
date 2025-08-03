<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('student');

// Fetch subjects and teachers
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
$subjects_query = "SELECT * FROM subjects ORDER BY name";
$subjects_result = mysqli_query($conn, $subjects_query);

$teachers_query = "SELECT t.*, s.name as subject_name 
                  FROM teachers t 
                  JOIN subjects s ON t.subject_id = s.id 
                  ORDER BY t.name";
$teachers_result = mysqli_query($conn, $teachers_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        
        .rating-stars {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-bottom: 1rem;
        }
        
        .rating-star {
            font-size: 1.5rem;
            color: var(--warning-color);
            cursor: pointer;
        }
        
        .rating-star:hover {
            transform: scale(1.1);
        }
        
        .submit-button {
            width: 100%;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 0.5rem;
        }
        
        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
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
            <p class="mt-3">Your feedback helps us improve our teaching quality. Please take a moment to share your thoughts about your teachers.</p>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Feedback Given</h5>
                        <h2 class="mt-3">0</h2>
                        <p class="text-muted">Total feedback submitted</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Average Rating</h5>
                        <h2 class="mt-3">0.0</h2>
                        <p class="text-muted">Average rating given</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Active Subjects</h5>
                        <h2 class="mt-3"><?php echo mysqli_num_rows($subjects_result); ?></h2>
                        <p class="text-muted">Subjects available</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card feedback-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Submit Feedback</h5>
                    </div>
                    <div class="card-body">
                        <form id="feedbackForm" method="POST" action="submit_feedback.php">
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <select class="form-select" id="subject" name="subject_id" required>
                                    <option value="">Select a subject</option>
                                    <?php while($subject = mysqli_fetch_assoc($subjects_result)): ?>
                                        <option value="<?php echo $subject['id']; ?>">
                                            <?php echo $subject['name']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="teacher" class="form-label">Teacher</label>
                                <select class="form-select" id="teacher" name="teacher_id" required>
                                    <option value="">Select a teacher</option>
                                    <?php while($teacher = mysqli_fetch_assoc($teachers_result)): ?>
                                        <option value="<?php echo $teacher['id']; ?>">
                                            <?php echo $teacher['name']; ?> (<?php echo $teacher['subject_name']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Rating</label>
                                <div class="rating-stars">
                                    <input type="radio" id="star1" name="rating" value="1" required>
                                    <label class="rating-star" for="star1"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label class="rating-star" for="star2"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label class="rating-star" for="star3"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label class="rating-star" for="star4"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star5" name="rating" value="5">
                                    <label class="rating-star" for="star5"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="feedback" class="form-label">Feedback</label>
                                <textarea class="form-control" id="feedback" name="feedback_text" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary submit-button">Submit Feedback</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card feedback-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Raise Concern</h5>
                    </div>
                    <div class="card-body">
                        <form id="concernForm" method="POST" action="submit_concern.php">
                            <div class="mb-3">
                                <label for="concern" class="form-label">Your Concern</label>
                                <textarea class="form-control" id="concern" name="concern_text" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Concern</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://kit.fontawesome.com/your-code.js" crossorigin="anonymous"></script>
    <script>
        // Initialize Select2
        $(document).ready(function() {
            $('#subject, #teacher').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            // Rating stars functionality
            $('.rating-star').click(function() {
                const starValue = $(this).prev('input').val();
                $(this).prev('input').prop('checked', true);
                
                // Highlight selected stars
                $(this).parent().find('.rating-star i').each(function() {
                    const starNum = $(this).parent().prev('input').val();
                    if(starNum <= starValue) {
                        $(this).addClass('text-warning');
                        $(this).removeClass('text-muted');
                    } else {
                        $(this).addClass('text-muted');
                        $(this).removeClass('text-warning');
                    }
                });
            });
        });

        // Form validation
        document.getElementById('feedbackForm').addEventListener('submit', function(e) {
            const rating = document.querySelector('input[name="rating"]:checked');
            if (!rating) {
                e.preventDefault();
                alert('Please select a rating');
            }
        });
    </script>
</body>
</html>
