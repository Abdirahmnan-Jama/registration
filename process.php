<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $fullName = trim($_POST['fullName']);
    $age = (int)$_POST['age'];
    $phone = trim($_POST['phone']);
    $parentName = trim($_POST['parentName']);
    $parentPhone = trim($_POST['parentPhone']);

    $rollNumber = isset($_POST['rollNumber']) ? trim($_POST['rollNumber']) : null;
    $schoolName = isset($_POST['schoolName']) ? trim($_POST['schoolName']) : null;
    $certificatePath = null;

    $app_id = 'APP-' . date('Y') . '-' . rand(1000, 9999);

    if ($type == 'international') {
        if (isset($_FILES['certificateFile']) && $_FILES['certificateFile']['error'] == 0) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = time() . '_' . basename($_FILES['certificateFile']['name']);
            $targetPath = $uploadDir . $fileName;

            $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
            if (in_array($_FILES['certificateFile']['type'], $allowedTypes) && $_FILES['certificateFile']['size'] <= 10485760) {
                if (move_uploaded_file($_FILES['certificateFile']['tmp_name'], $targetPath)) {
                    $certificatePath = $targetPath;
                } else {
                    $_SESSION['error'] = "Failed to upload certificate.";
                    header("Location: register_international.php");
                    exit;
                }
            } else {
                $_SESSION['error'] = "Invalid file type or size exceeded 10MB.";
                header("Location: register_international.php");
                exit;
            }
        } else {
            $_SESSION['error'] = "Certificate is required for international students.";
            header("Location: register_international.php");
            exit;
        }
    }

    if (isset($_SESSION['application_id'])) {
        // Update existing draft account
        $app_id = $_SESSION['application_id'];
        $stmt = $pdo->prepare("UPDATE students SET type = ?, fullName = ?, age = ?, phone = ?, parentName = ?, parentPhone = ?, rollNumber = ?, schoolName = ?, certificateFile = ?, admission_status = 'pending' WHERE application_id = ?");
        $success = $stmt->execute([$type, $fullName, $age, $phone, $parentName, $parentPhone, $rollNumber, $schoolName, $certificatePath, $app_id]);
    } else {
        // Fallback: Create new record
        $app_id = 'APP-' . date('Y') . '-' . rand(1000, 9999);
        $stmt = $pdo->prepare("INSERT INTO students (application_id, type, fullName, age, phone, parentName, parentPhone, rollNumber, schoolName, certificateFile, admission_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $success = $stmt->execute([$app_id, $type, $fullName, $age, $phone, $parentName, $parentPhone, $rollNumber, $schoolName, $certificatePath]);
        if ($success) {
            $_SESSION['application_id'] = $app_id;
            $_SESSION['student_id'] = $pdo->lastInsertId();
        }
    }
    
    if ($success) {
        header("Location: success.php");
        exit;
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: " . ($type == 'local' ? 'register_local.php' : 'register_international.php'));
        exit;
    }
} else {
    header("Location: index.php");
}
?>
