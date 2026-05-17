<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['application_id'])) {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE application_id = ?');
    $stmt->execute([$_SESSION['application_id']]);
    $student = $stmt->fetch();
    
    if ($student && $student['admission_status'] === 'accepted') {
        header('Location: dashboard.php');
    } else {
        header('Location: home.php');
    }
    exit;
}

$error = '';
$success = '';
$activeTab = 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        $activeTab = 'register';
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        if (!$username || !$password || !$confirmPassword) {
            $error = 'All fields are required for registration.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match. Please try again.';
        } else {
            $stmtUser = $pdo->prepare('SELECT COUNT(*) FROM students WHERE username = ?');
            $stmtUser->execute([$username]);

            if ($stmtUser->fetchColumn() > 0) {
                $error = 'Username is already taken. Please choose a different username.';
            } else {
                $application_id = 'APP-' . date('Y') . '-' . rand(1000, 9999);
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $stmtInsert = $pdo->prepare('INSERT INTO students (application_id, username, password, fullName, age, phone, parentName, parentPhone, rollNumber, schoolName, certificateFile, type, paymentStatus, uniqueId, admission_status, dashboard_granted) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmtInsert->execute([
                    $application_id,
                    $username,
                    $passwordHash,
                    $username,
                    18,
                    '',
                    '',
                    '',
                    '',
                    '',
                    null,
                    'local',
                    0,
                    null,
                    'draft',
                    0
                ]);

                $success = 'Your account was created successfully. Please login with your new username and password.';
                $activeTab = 'login';
            }
        }
    } else {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if (!$username || !$password) {
            $error = 'Please enter both username and password.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM students WHERE username = ?');
            $stmt->execute([$username]);
            $student = $stmt->fetch();

            if (!$student || !password_verify($password, $student['password'] ?? '')) {
                $error = 'Invalid username or password. Please try again.';
            } else {
                $_SESSION['application_id'] = $student['application_id'];
                $_SESSION['student_id'] = $student['id'];

                if ($student['admission_status'] === 'accepted') {
                    header('Location: dashboard.php');
                } else {
                    header('Location: home.php');
                }
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amoud Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: #f3f6fb; }
        .auth-box { max-width: 980px; margin: 4rem auto; }
        .auth-card { border: none; border-radius: 1.5rem; box-shadow: 0 25px 80px rgba(34, 70, 150, 0.1); overflow: hidden; }
        .auth-card .auth-side { background: linear-gradient(135deg, #143510 0%, #79b74a 100%); color: white; padding: 3rem; }
        .auth-card .auth-side h2 { font-weight: 700; margin-bottom: 1rem; }
        .auth-card .auth-side p { opacity: 0.9; line-height: 1.75; }
        .auth-card .auth-main { padding: 3rem; }
        .tab-switcher button { border-radius: 999px; min-width: 160px; }
        .tab-switcher .active { background: #143510; color: white; }
        .form-control { border-radius: 12px; padding: 1rem 1.25rem; }
        .btn-primary { background: #143510; border: none; border-radius: 12px; padding: 0.95rem 1.5rem; }
        .btn-primary:hover { background: #0f2f0f; }
        .auth-footer { font-size: 0.95rem; color: #6b7280; }
        @media (max-width: 991px) {
            .auth-card { display: block; }
            .auth-card .auth-side { padding: 2.5rem; }
        }
    </style>
</head>
<body>
    <div class="container auth-box">
        <div class="card auth-card">
            <div class="row g-0">
                <div class="col-lg-5 auth-side d-flex flex-column justify-content-center">
                    <div>
                        <div class="mb-4">
                            <img src="assets/img/amoud_logo.png" alt="Amoud University Logo" class="img-fluid" style="max-height: 60px; width: auto; max-width: 100%; object-fit: contain;">
                        </div>
                        <h2>Student Portal Login / Account</h2>
                        <p>This page is for creating your Amoud University portal login credentials and for signing in to track your application. It does not replace the official admission registration form.</p>
                        <div class="mt-4">
                            <div><i class="fa-solid fa-user-plus me-2"></i> Create a portal account separate from application forms.</div>
                            <div><i class="fa-solid fa-file-lines me-2"></i> Use the admission application pages to submit your details.</div>
                            <div><i class="fa-solid fa-lock me-2"></i> Login to monitor status after registration.</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 auth-main">
                    <div class="d-flex justify-content-between align-items-center mb-4 tab-switcher">
                        <button type="button" class="btn btn-outline-secondary <?php echo $activeTab === 'login' ? 'active' : ''; ?>" data-tab="login">Login</button>
                        <button type="button" class="btn btn-outline-secondary <?php echo $activeTab === 'register' ? 'active' : ''; ?>" data-tab="register">Register</button>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-4"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success rounded-4"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>

                    <div id="login-panel" style="display: <?php echo $activeTab === 'login' ? 'block' : 'none'; ?>;">
                        <h4 class="fw-bold mb-4">Student Login</h4>
                        <form method="POST">
                            <input type="hidden" name="action" value="login">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
                            <p class="auth-footer text-center">Don't have an account yet? Register with a username and password.</p>
                        </form>
                    </div>

                    <div id="register-panel" style="display: <?php echo $activeTab === 'register' ? 'block' : 'none'; ?>;">
                        <h4 class="fw-bold mb-4">Create Your Student Login</h4>
                        <form method="POST">
                            <input type="hidden" name="action" value="register">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required placeholder="Choose a username">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required placeholder="Create a password">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" required placeholder="Repeat your password">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mb-3">Register</button>
                            <p class="auth-footer text-center">Already registered? Log in with your username and password.</p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.tab-switcher button').forEach(button => {
            button.addEventListener('click', () => {
                const tab = button.getAttribute('data-tab');
                document.getElementById('login-panel').style.display = tab === 'login' ? 'block' : 'none';
                document.getElementById('register-panel').style.display = tab === 'register' ? 'block' : 'none';
                document.querySelectorAll('.tab-switcher button').forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
            });
        });
    </script>
</body>
</html>
