<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    // Ensure messages table exists
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL,
            message TEXT NOT NULL,
            from_admin INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (student_id) REFERENCES students(id)
        )");
    } catch (PDOException $e) {
        // Table might already exist
    }

    if ($action === 'accept') {
        $stmt = $pdo->prepare("UPDATE students SET admission_status = 'accepted' WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['msg'] = "Application has been Accepted. The student will now see their acceptance letter and can proceed to payment.";
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE students SET admission_status = 'rejected' WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['msg'] = "Application has been Rejected.";
    } elseif ($action === 'send_message') {
        $student_id = (int)$_POST['student_id'];
        $message = trim($_POST['message']);
        if ($student_id && $message) {
            $stmt = $pdo->prepare("INSERT INTO messages (student_id, message) VALUES (?, ?)");
            $stmt->execute([$student_id, $message]);
            $_SESSION['msg'] = "Message sent to student successfully.";
        } else {
            $_SESSION['msg'] = "Error: Invalid student or message.";
        }
    }

    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'admin.php';
    header("Location: " . $redirect);
    exit;
} else {
    header("Location: admin.php");
}
?>
