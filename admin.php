<?php
ob_start();
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Default page
$page = isset($_GET['page']) ? $_GET['page'] : 'overview';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Amoud University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        html { font-size: 13.2px; }
        body { background-color: #f4f7f5; color: #2d3748; }
        .admin-sidebar { background: white; border-right: 1px solid #e2e8f0; z-index: 100; padding: 2rem 1rem; }
        .admin-sidebar .nav-link { padding: 0.9rem 1.5rem; border-radius: 12px; margin-bottom: 8px; color: #4a5568; font-weight: 600; font-size: 0.95rem; transition: 0.3s; display: flex; align-items: center; }
        .admin-sidebar .nav-link:hover { background: #edf2f7; color: var(--amoud-green); }
        .admin-sidebar .nav-link.active { background: var(--amoud-green); color: white; box-shadow: 0 10px 20px rgba(28, 74, 22, 0.15); }
        .admin-sidebar .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        
        .main-content { padding: 3rem 4rem; min-height: 100vh; }
        
        .table-card { background: white; border-radius: 24px; border: none; box-shadow: 0 20px 50px rgba(0,0,0,0.03); padding: 2.5rem; }
        .stats-card { background: white; border-radius: 24px; padding: 2.5rem; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: 0.3s; height: 100%; }
        .stats-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        
        .btn-amoud { background: var(--amoud-green); color: white; border-radius: 12px; padding: 0.7rem 1.8rem; font-weight: 600; border: none; transition: 0.3s; }
        .btn-amoud:hover { background: #143510; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(28, 74, 22, 0.2); }
        
        .badge { font-weight: 700; padding: 0.6rem 1rem; border-radius: 10px; font-size: 0.85rem; }
        .avatar-circle { width: 45px; height: 45px; border-radius: 14px; background: #edf2f7; color: var(--amoud-green); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; }
        
        .table thead th { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: #a0aec0; border-bottom: 2px solid #f7fafc; padding-bottom: 1.5rem; }
        .table tbody td { font-size: 1rem; padding: 1.5rem 0.5rem; border-bottom: 1px solid #f7fafc; }
        
        .card-icon { width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; border-radius: 16px; font-size: 1.5rem; margin-bottom: 1.5rem; }
        h1, h2, h3, h4, h5 { letter-spacing: -1px; font-weight: 700; }
        .h3 { font-size: 2.2rem; margin-bottom: 0.5rem !important; }

        /* Messaging Styles */
        .conversation-card { background: white; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.03); overflow: hidden; display: flex; flex-direction: column; min-height: 500px; margin-bottom: 2rem; }
        .conversation-header { padding: 1.2rem 2rem; background: var(--amoud-green); color: white; display: flex; align-items: center; justify-content: space-between; }
        .messages-container { height: 400px; padding: 2rem; overflow-y: auto; background: #f8fafc; display: flex; flex-direction: column; gap: 1rem; }
        .message { display: flex; gap: 1rem; max-width: 85%; }
        .message.admin { align-self: flex-end; flex-direction: row-reverse; }
        .message .bubble { padding: 0.8rem 1.2rem; border-radius: 15px; font-size: 0.95rem; line-height: 1.4; box-shadow: 0 2px 5px rgba(0,0,0,0.02); }
        .message.student .bubble { background: white; color: #333; border-bottom-left-radius: 4px; border: 1px solid #edf2f7; }
        .message.admin .bubble { background: var(--amoud-green); color: white; border-bottom-right-radius: 4px; }
        .message .avatar { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; font-size: 0.8rem; }
        .message.student .avatar { background: #edf2f7; color: var(--amoud-green); }
        .message.admin .avatar { background: rgba(255,255,255,0.2); color: white; }
        .message-input-area { padding: 1.5rem 2rem; background: white; border-top: 1px solid #edf2f7; }
        .message-input-area .form-control { border-radius: 14px; padding: 1rem 1.5rem; border: 1px solid #e2e8f0; background: #f8fafc; }
        .message-input-area .btn { background: var(--amoud-green); color: white; border-radius: 14px; padding: 0 2rem; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row gy-4">
        <aside class="admin-sidebar col-md-3 col-lg-2 d-none d-md-block vh-100 border-end position-sticky top-0">
            <div class="p-4">
        <div class="text-center mb-4">
            <img src="assets/img/amoud_logo.png" alt="Amoud University Logo" class="img-fluid" style="max-height: 60px; width: auto; max-width: 100%; object-fit: contain; margin-bottom: 15px;">
            <h5 class="fw-bold text-dark mb-0">Amoud University</h5>
            <small class="text-muted">Admin Portal</small>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo $page == 'overview' ? 'active' : ''; ?>" href="?page=overview">
                    <i class="fa-solid fa-chart-line"></i>Overview
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo ($page == 'students' && ($_GET['filter'] ?? '') == 'total') ? 'active' : ''; ?>" href="?page=students&filter=total">
                    <i class="fa-solid fa-users"></i>Total Students
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo ($page == 'students' && ($_GET['filter'] ?? '') == 'local') ? 'active' : ''; ?>" href="?page=students&filter=local">
                    <i class="fa-solid fa-location-dot"></i>Local Students
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo ($page == 'students' && ($_GET['filter'] ?? '') == 'regional') ? 'active' : ''; ?>" href="?page=students&filter=regional">
                    <i class="fa-solid fa-globe"></i>Regional Students
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo $page == 'payment_status' ? 'active' : ''; ?>" href="?page=payment_status">
                    <i class="fa-solid fa-credit-card"></i>Payment Status
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo $page == 'messaging' ? 'active' : ''; ?>" href="?page=messaging">
                    <i class="fa-solid fa-envelope"></i>Messaging
                </a>
            </li>
            <li class="nav-item mt-4 pt-3 border-top border-white-50">
                <a class="nav-link text-danger" href="logout.php">
                    <i class="fa-solid fa-sign-out-alt"></i>Logout
                </a>
            </li>
        </ul>
    </div>
</aside>

        <div class="col-md-9 col-lg-10">

            <!-- Mobile Sidebar Toggle -->
            <nav class="navbar navbar-expand-md navbar-light bg-white d-md-none shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="assets/img/amoud_logo.png" alt="Amoud University Logo" class="img-fluid" style="max-height: 40px; width: auto; max-width: 100%; object-fit: contain; margin-right: 10px;">
            Amoud Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mobileSidebar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="?page=overview">Overview</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=students&filter=total">Total Students</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=students&filter=local">Local</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=students&filter=regional">Regional</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=payment_status">Payments</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=messaging">Messages</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

        <main class="main-content py-4 px-4">
            <?php
            switch ($page) {
        case 'overview':
            include 'admin_overview.php';
            break;
        case 'students':
            include 'admin_students.php';
            break;
        case 'payment_status':
            include 'admin_payment_status.php';
            break;
        case 'messaging':
            include 'admin_messaging.php';
            break;
        default:
            include 'admin_overview.php';
    }
    ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>