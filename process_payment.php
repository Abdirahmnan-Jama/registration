<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['application_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_method = $_POST['payment_method'];

    // Generate unique ID if not exists
    $stmt_check = $pdo->prepare("SELECT uniqueId FROM students WHERE application_id = ?");
    $stmt_check->execute([$_SESSION['application_id']]);
    $uniqueId = $stmt_check->fetchColumn();
    
    if (!$uniqueId) {
        $uniqueId = 'STD-' . date('Y') . '-' . rand(10000, 99999);
    }

    $stmt = $pdo->prepare("UPDATE students SET paymentStatus = 1, dashboard_granted = 1, uniqueId = ? WHERE application_id = ?");
    $stmt->execute([$uniqueId, $_SESSION['application_id']]);

    header("Location: dashboard.php");
    exit;
} else {
    header("Location: payment.php");
    exit;
}
?>
