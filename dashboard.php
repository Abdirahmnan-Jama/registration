<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['application_id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE application_id = ?");
$stmt->execute([$_SESSION['application_id']]);
$student = $stmt->fetch();

if (!$student || $student['admission_status'] !== 'accepted' || $student['dashboard_granted'] != 1 || $student['paymentStatus'] != 1) {
    header("Location: check_status.php");
    exit;
}

// Fetch messages
$stmt_messages = $pdo->prepare("SELECT * FROM messages WHERE student_id = ? ORDER BY created_at ASC");
$stmt_messages->execute([$student['id']]);
$messages = $stmt_messages->fetchAll();

// Handle sending message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    if ($message) {
        $stmt_insert = $pdo->prepare("INSERT INTO messages (student_id, message, from_admin) VALUES (?, ?, 0)");
        $stmt_insert->execute([$student['id'], $message]);
        header("Location: dashboard.php#messages");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Hub - Amoud University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .top-navbar { padding: 1.5rem 2.5rem; border-bottom: 1px solid var(--border-color); background: white; }
        
        .main-content { padding: 2.5rem; background: var(--bg-main); min-height: 100vh; }
        
        .id-card-btn { background: var(--amoud-green-surface); color: var(--amoud-green); width: 100%; border-radius: 12px; padding: 14px; text-align: center; margin-top: 50px; font-weight: 700; text-decoration: none; display: block; border: 2px dashed var(--amoud-green); transition: 0.3s; }
        .id-card-btn:hover { background: var(--amoud-green); color: white; border-style: solid; }
        
        .student-id-box { background: linear-gradient(135deg, var(--amoud-green), #143510); color: white; padding: 2.5rem; border-radius: 20px; height: 100%; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(28, 74, 22, 0.2); }
        .student-id-box h5 { color: var(--amoud-gold); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; }
        .student-id-box h2 { font-weight: 700; font-size: 2.5rem; margin-top: 5px; letter-spacing: 2px; }
        .student-id-box .icon-bg { position: absolute; right: -20px; bottom: -30px; font-size: 12rem; opacity: 0.05; color: white; }
        
        .card-custom { border: 1px solid var(--border-color); border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.02); padding: 2rem; background: white; }
        .table-custom th { color: #a0aba0; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; }
        .table-custom td { padding: 1.2rem 0; border-bottom: 1px dashed var(--border-color); vertical-align: middle; }
        .table-custom tr:last-child td { border-bottom: none; }
        .course-tag { font-size: 0.75rem; color: var(--text-muted); font-weight: 700; margin-top: 5px; background: var(--bg-main); display: inline-block; padding: 2px 8px; border-radius: 12px; }
        
        .bus-item { display:flex; align-items:flex-start; padding: 1.2rem; background: var(--bg-main); border-radius: 12px; margin-bottom: 1rem; border: 1px solid var(--border-color); transition: 0.3s; }
        .bus-item:hover { border-color: var(--amoud-green); background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .bus-icon { background: var(--amoud-green-surface); width: 45px; height: 45px; border-radius: 10px; display:flex; align-items:center; justify-content:center; color: var(--amoud-green); font-size: 1.2rem; margin-right: 1rem; }
        .bus-time { font-weight: 700; color: var(--text-main); font-size: 1.1rem; }
        .bus-route { font-size: 0.85rem; color: var(--text-muted); margin-top: 2px; }
        
        .notice-card { background: white; border: 1px solid var(--border-color); border-left: 5px solid var(--amoud-gold); border-radius: 16px; padding: 1.8rem; height: 100%; transition: 0.3s; }
        .notice-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.04); }
        .notice-card.urgent { border-left-color: #e53e3e; }
        .notice-card.events { border-left-color: var(--amoud-green); }

        /* Messaging Styles */
        .chat-container { height: 400px; overflow-y: auto; padding: 20px; background: #f9fafb; border-radius: 12px; display: flex; flex-direction: column; gap: 15px; }
        .chat-message { max-width: 80%; padding: 12px 18px; border-radius: 18px; font-size: 0.95rem; line-height: 1.4; position: relative; }
        .chat-message.admin { align-self: flex-start; background: white; color: #1a202c; border: 1px solid #e2e8f0; border-bottom-left-radius: 4px; }
        .chat-message.student { align-self: flex-end; background: var(--amoud-green); color: white; border-bottom-right-radius: 4px; }
        .chat-time { font-size: 0.7rem; opacity: 0.7; margin-top: 5px; display: block; }
    </style>
</head>
<body style="background: var(--bg-main);">

<div class="d-flex">
    <!-- Sidebar -->
    <div style="width: 280px;">
        <div class="sidebar">
            <h4 class="fw-bold mb-0 d-flex align-items-center" style="color: var(--amoud-green);">
                <img src="assets/img/amoud_logo.png" alt="Amoud University Logo" class="img-fluid" style="max-height: 30px; width: auto; max-width: 100%; object-fit: contain; margin-right: 10px;"> 
                Student Hub
            </h4>
            <p class="text-secondary fw-bold" style="font-size: 0.8rem; margin-bottom: 2.5rem; margin-left: 32px; letter-spacing: 1px;">AMOUD PORTAL</p>
            
            <nav class="nav flex-column">
                <a class="nav-link active" href="#"><i class="fa-solid fa-border-all"></i> Dashboard</a>
                <a class="nav-link" href="#"><i class="fa-regular fa-calendar-days"></i> Timetable</a>
                <a class="nav-link" href="#"><i class="fa-solid fa-bus"></i> Bus Schedule</a>
                <a class="nav-link" href="#"><i class="fa-solid fa-graduation-cap"></i> Academic Records</a>
                <a class="nav-link" href="#messages"><i class="fa-solid fa-envelope"></i> Messages</a>
                <a class="nav-link" href="#"><i class="fa-solid fa-gear"></i> Settings</a>
            </nav>
            
            <a href="#" class="id-card-btn mb-4">View ID Card</a>
            
            <nav class="nav flex-column border-top pt-4 mt-4" style="border-color: var(--border-color) !important;">
                <a class="nav-link" href="#"><i class="fa-regular fa-circle-question"></i> Help Center</a>
                <a class="nav-link text-danger fw-bold" href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">
        <!-- Top Navbar -->
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <a href="#" class="text-dark fw-bold text-decoration-none" style="font-size: 0.95rem; border-bottom: 2px solid var(--amoud-gold); padding-bottom: 5px;">My Hub</a>
                <a href="#" class="text-secondary fw-bold text-decoration-none" style="font-size: 0.95rem;">University News</a>
                <a href="#" class="text-secondary fw-bold text-decoration-none" style="font-size: 0.95rem;">Campus Life</a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; color: var(--text-muted);"><i class="fa-regular fa-bell fs-5"></i></div>
                <div class="d-flex align-items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($student['fullName']) ?>&background=1c4a16&color=fff" class="rounded-circle shadow-sm" width="40" height="40" alt="Avatar">
                    <div class="d-none d-md-block">
                        <div class="fw-bold" style="font-size: 0.85rem; color: var(--text-main);"><?= htmlspecialchars(explode(' ', $student['fullName'])[0]) ?></div>
                        <div class="text-secondary" style="font-size: 0.70rem; font-weight: 700;">FRESHMAN</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="main-content">
            
            <div class="row mb-5 align-items-center">
                <div class="col-md-7">
                    <h1 class="fw-bold mb-2" style="color: var(--text-main); font-size: 2.2rem; letter-spacing: -0.5px;">Welcome to the Amoud Family, <br><span style="color: var(--amoud-green);"><?= htmlspecialchars($student['fullName']) ?></span></h1>
                    <p class="text-secondary fw-bold" style="font-size: 1rem;"><i class="fa-solid fa-layer-group me-2" style="color: var(--amoud-gold);"></i> Faculty of Computing & ICT</p>
                </div>
                <div class="col-md-5">
                    <div class="student-id-box">
                        <h5>Official Student ID</h5>
                        <h2><?= htmlspecialchars($student['uniqueId']) ?></h2>
                        <div class="mt-3 text-white opacity-75 fw-bold" style="font-size: 0.8rem;">
                            <i class="fa-solid fa-circle-check" style="color: var(--amoud-gold);"></i> ACTIVE ENROLLMENT
                        </div>
                        <i class="fa-solid fa-qrcode position-absolute" style="top: 2.5rem; right: 2.5rem; font-size: 2rem;"></i>
                        <i class="fa-solid fa-id-card icon-bg"></i>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <!-- Timetable -->
                <div class="col-md-8">
                    <div class="card-custom h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="m-0 fw-bold" style="color: var(--amoud-green);"><i class="fa-regular fa-calendar-check me-2" style="color: var(--amoud-gold);"></i> Class Timetable</h4>
                            <span class="badge px-3 py-2" style="font-size: 0.75rem; background: var(--amoud-green-surface); color: var(--amoud-green); letter-spacing: 1px;">SEMESTER 1</span>
                        </div>
                        
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>TIME</th>
                                    <th>COURSE</th>
                                    <th>LECTURER</th>
                                    <th>ROOM</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold" style="color: var(--amoud-green);">08:00 - 10:00</td>
                                    <td>
                                        <div class="fw-bold" style="color: var(--text-main); font-size: 1.05rem;">Data Structures</div>
                                        <div class="course-tag">CS101</div>
                                    </td>
                                    <td class="text-secondary fw-bold">Dr. Abdi Yusuf</td>
                                    <td><span class="border px-3 py-1 rounded fw-bold text-secondary" style="font-size: 0.75rem; background: #fafbfa;">LAB 04</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold" style="color: var(--amoud-green);">10:15 - 12:15</td>
                                    <td>
                                        <div class="fw-bold" style="color: var(--text-main); font-size: 1.05rem;">Discrete Math</div>
                                        <div class="course-tag">MATH204</div>
                                    </td>
                                    <td class="text-secondary fw-bold">Prof. Sarah Omar</td>
                                    <td><span class="border px-3 py-1 rounded fw-bold text-secondary" style="font-size: 0.75rem; background: #fafbfa;">ROOM 12</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bus Schedule -->
                <div class="col-md-4">
                    <div class="card-custom h-100">
                        <h4 class="mb-4 fw-bold" style="color: var(--amoud-green);"><i class="fa-solid fa-bus me-2" style="color: var(--amoud-gold);"></i> Bus Schedule</h4>
                        
                        <div class="bus-item">
                            <div class="bus-icon"><i class="fa-solid fa-clock"></i></div>
                            <div>
                                <div class="bus-time">07:15 AM</div>
                                <div class="bus-route fw-bold">Borama Center &rarr; Campus</div>
                            </div>
                        </div>
                        <div class="bus-item mb-4">
                            <div class="bus-icon"><i class="fa-solid fa-clock"></i></div>
                            <div>
                                <div class="bus-time">12:30 PM</div>
                                <div class="bus-route fw-bold">Campus &rarr; Borama Center</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Messaging Section -->
            <div id="messages" class="row mb-5">
                <div class="col-12">
                    <div class="card-custom">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="m-0 fw-bold" style="color: var(--amoud-green);"><i class="fa-solid fa-comments me-2" style="color: var(--amoud-gold);"></i> Support & Messaging</h4>
                            <span class="badge bg-light text-secondary border px-3 py-2">Official Channel</span>
                        </div>
                        
                        <div class="chat-container mb-4" id="chat-container">
                            <?php if (empty($messages)): ?>
                                <div class="text-center py-5 opacity-50">
                                    <i class="fa-solid fa-message fa-3x mb-3"></i>
                                    <p>No messages yet. Send a message to the admission office if you have any questions.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($messages as $msg): ?>
                                    <div class="chat-message <?= $msg['from_admin'] ? 'admin' : 'student' ?>">
                                        <div class="fw-bold small mb-1"><?= $msg['from_admin'] ? 'Admission Office' : 'You' ?></div>
                                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                        <span class="chat-time text-end"><?= date('M d, H:i', strtotime($msg['created_at'])) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <form method="POST" action="dashboard.php" class="d-flex gap-2">
                            <input type="text" name="message" class="form-control form-control-lg border-0 bg-light" placeholder="Type your question or reply here..." required style="border-radius: 12px; font-size: 1rem;">
                            <button type="submit" class="btn btn-amoud px-4" style="border-radius: 12px;">
                                <i class="fa-solid fa-paper-plane me-2"></i>Send
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
        </div>
        <script>
            // Auto scroll to bottom of chat
            const chatContainer = document.getElementById('chat-container');
            if (chatContainer) {
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        </script>
    </div>
</div>

</body>
</html>
