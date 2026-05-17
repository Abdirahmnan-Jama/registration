<?php
session_start();
require_once 'db.php';

$app_status = null;
$student = null;

if (isset($_SESSION['application_id'])) {
    $app_id = $_SESSION['application_id'];
    $stmt = $pdo->prepare("SELECT * FROM students WHERE application_id = ?");
    $stmt->execute([$app_id]);
    $student = $stmt->fetch();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['app_id'])) {
    $app_id = trim($_POST['app_id']);
    $stmt = $pdo->prepare("SELECT * FROM students WHERE application_id = ?");
    $stmt->execute([$app_id]);
    $student = $stmt->fetch();

    if ($student) {
        $_SESSION['application_id'] = $app_id;
    } else {
        $error = "Invalid Application ID. Please try again.";
    }
}

$success_msg = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_message'])) {
    $student_id = (int)$_POST['student_id'];
    $message = trim($_POST['message']);
    
    if ($student_id && $message) {
        $stmt = $pdo->prepare("INSERT INTO messages (student_id, message, from_admin) VALUES (?, ?, 0)");
        $stmt->execute([$student_id, $message]);
        $success_msg = "Your message has been sent to the administration.";
    }
}

$messages = [];
if ($student) {
    $stmt_msg = $pdo->prepare("SELECT * FROM messages WHERE student_id = ? ORDER BY created_at ASC");
    $stmt_msg->execute([$student['id']]);
    $messages = $stmt_msg->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/img/amoud_logo.png" alt="Amoud University Logo" class="img-fluid" style="max-height: 40px; width: auto; max-width: 100%; object-fit: contain; margin-right: 10px;">
                Amoud University
            </a>
            <div class="ms-auto d-flex gap-2">
                <a href="student_login.php" class="btn btn-amoud btn-sm" style="border-radius: 8px;">Student Login</a>
                <a href="index.php" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">Back</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-4 mb-5">
        <div class="text-center mb-5">
            <h2 class="portal-title fs-1">Application Tracker</h2>
            <p class="text-secondary mx-auto">Track the real-time status of your admission at Amoud University.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <!-- Login Form -->
                <?php if (!$student): ?>
                    <div class="form-container">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger" style="border-radius: 10px; font-weight: 500;"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <h4 class="mb-4 text-center fw-bold text-dark">Enter Application ID</h4>
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label">Application ID</label>
                                <input type="text" name="app_id" class="form-control py-3" placeholder="APP-2024-XXXX" required>
                            </div>
                            <button class="btn btn-amoud w-100 py-3 shadow fs-5">Check Status <i class="fa-solid fa-magnifying-glass ms-2"></i></button>
                        </form>
                    </div>
                <?php else: ?>
                    <!-- Status Display -->
                    <div class="form-container p-0 overflow-hidden">
                        <div class="bg-light p-4 text-center border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold m-0" style="color: var(--text-main);"><?= htmlspecialchars($student['fullName']) ?></h5>
                                <div class="text-secondary" style="font-size: 0.85rem; font-weight: 700;"><?= htmlspecialchars($student['application_id']) ?></div>
                            </div>
                            <a href="?logout=1" class="text-secondary text-decoration-none" onclick="<?php if(isset($_GET['logout'])) { session_destroy(); header("Location: check_status.php"); exit; } ?>">Exit</a>
                        </div>
                        
                        <div class="p-5">
                            
                            <?php if ($student['admission_status'] == 'draft'): ?>
                                <div class="text-center">
                                    <i class="fa-regular fa-file-lines fs-1 mb-4" style="color: var(--amoud-gold);"></i>
                                    <h3 class="fw-bold" style="color: var(--amoud-green);">Application Incomplete</h3>
                                    <p class="text-secondary">You have created an account but haven't submitted your admission application yet.</p>
                                    <a href="home.php" class="btn btn-amoud w-100 py-3 mt-3 shadow fs-5">Complete Application Now <i class="fa-solid fa-arrow-right ms-2"></i></a>
                                </div>

                            <?php elseif ($student['admission_status'] == 'pending'): ?>
                                <div class="text-center">
                                    <i class="fa-regular fa-clock fs-1 mb-4" style="color: var(--amoud-gold);"></i>
                                    <h3 class="fw-bold" style="color: var(--amoud-green);">Application Under Review</h3>
                                    <p class="text-secondary">Your application has been received and is waiting for Admission Office verification. Please check back later.</p>
                                </div>

                            <?php elseif ($student['admission_status'] == 'rejected'): ?>
                                <div class="text-center">
                                    <i class="fa-regular fa-circle-xmark fs-1 mb-4 text-danger"></i>
                                    <h3 class="fw-bold text-danger">Application Rejected</h3>
                                    <p class="text-secondary">Unfortunately, your application did not meet the criteria. Please contact the admissions office for more information.</p>
                                </div>
                                <hr class="my-4">
                                
                                <div class="text-start">
                                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-comments me-2"></i>Communication with Admissions</h5>
                                    
                                    <?php if (!empty($messages)): ?>
                                        <div class="messages-container mb-4" style="max-height: 300px; overflow-y: auto; background: #f8f9fa; padding: 15px; border-radius: 10px; border: 1px solid var(--border-color);">
                                            <?php foreach ($messages as $msg): ?>
                                                <div class="mb-3 <?= $msg['from_admin'] ? 'text-start' : 'text-end' ?>">
                                                    <div class="d-inline-block p-2 px-3 rounded" style="<?= $msg['from_admin'] ? 'background: var(--amoud-green); color: white;' : 'background: white; border: 1px solid var(--border-color);' ?>">
                                                        <div style="font-size: 0.75rem; opacity: 0.8; margin-bottom: 2px;">
                                                            <?= $msg['from_admin'] ? 'Admin' : 'You' ?> - <?= date('M d, H:i', strtotime($msg['created_at'])) ?>
                                                        </div>
                                                        <div><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($success_msg): ?>
                                        <div class="alert alert-success py-2"><?= $success_msg ?></div>
                                    <?php endif; ?>
                                    
                                    <form method="POST">
                                        <input type="hidden" name="send_message" value="1">
                                        <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                                        <div class="mb-3">
                                            <textarea name="message" class="form-control" rows="3" placeholder="Ask for advice or clarification..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-amoud w-100">Send Message <i class="fa-solid fa-paper-plane ms-2"></i></button>
                                    </form>
                                </div>

                            <?php elseif ($student['admission_status'] == 'accepted'): ?>

                                <?php if ($student['paymentStatus'] == 0): ?>
                                    <div class="text-center">
                                        <i class="fa-regular fa-circle-check fs-1 mb-3" style="color: var(--amoud-green);"></i>
                                        <h3 class="fw-bold" style="color: var(--amoud-green);">Application Accepted!</h3>
                                        <p class="text-secondary mb-4">Congratulations, you have been verified and accepted to Amoud University.</p>
                                        
                                        <div class="d-grid gap-3">
                                            <a href="acceptance.php" class="btn btn-outline-success fw-bold py-3"><i class="fa-solid fa-envelope-open-text me-2"></i> View Acceptance Letter</a>
                                            <a href="payment.php" class="btn btn-amoud py-3 fs-5"><i class="fa-solid fa-money-bill-wave me-2"></i> Proceed to Pay ($10)</a>
                                        </div>
                                    </div>
                                    
                                <?php elseif ($student['paymentStatus'] == 1 && $student['dashboard_granted'] == 0): ?>
                                    <div class="text-center">
                                        <i class="fa-solid fa-circle-check fs-1 mb-4" style="color: var(--amoud-green);"></i>
                                        <h3 class="fw-bold" style="color: var(--amoud-green);">Payment Received</h3>
                                        <p class="text-secondary">Your $10 registration fee has been successfully processed.</p>
                                        <div class="bg-light p-4 rounded mt-4" style="border: 1px dashed var(--amoud-gold);">
                                            <p class="m-0 fw-bold" style="color: var(--amoud-green);">Waiting for Administration to generate your official Student ID and Academic Timetable. Please check back soon.</p>
                                        </div>
                                    </div>

                                <?php elseif ($student['dashboard_granted'] == 1): ?>
                                    <div class="text-center">
                                        <i class="fa-solid fa-graduation-cap fs-1 mb-4" style="color: var(--amoud-gold);"></i>
                                        <h3 class="fw-bold" style="color: var(--text-main);">Enrollment Complete</h3>
                                        <p class="text-secondary">Your Student ID has been generated and your dashboard is active.</p>
                                        <a href="dashboard.php" class="btn btn-amoud w-100 py-3 mt-3 fs-5 shadow"><i class="fa-solid fa-qrcode me-2"></i> Enter Student Hub</a>
                                    </div>
                                <?php endif; ?>

                            <?php endif; ?>
                            
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
