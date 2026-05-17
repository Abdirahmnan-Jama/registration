<?php
session_start();
if (!isset($_SESSION['application_id'])) {
    header("Location: index.php");
    exit;
}
$app_id = $_SESSION['application_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Received</title>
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
        </div>
    </nav>

    <div class="container mt-5 pt-5 text-center">
        <div class="d-inline-flex bg-white rounded-circle shadow-sm p-4 mb-4">
            <i class="fa-solid fa-check fs-1" style="color: var(--amoud-green);"></i>
        </div>
        <h2 class="portal-title mb-3 fs-1">Application Submitted!</h2>
        <p class="text-secondary mx-auto mb-5" style="max-width: 600px; font-size: 1.1rem;">
            Your registration details have been received and are currently under review by the Amoud University Admission Office.
        </p>
        
        <div class="form-container mx-auto p-5" style="max-width: 500px; background: var(--bg-main); border: 2px dashed var(--amoud-gold);">
            <div class="text-uppercase fw-bold text-secondary mb-2" style="letter-spacing: 1px;">YOUR APPLICATION ID</div>
            <h1 class="fw-bold m-0" style="color: var(--amoud-green); font-size: 3rem;"><?= htmlspecialchars($app_id) ?></h1>
            <p class="mt-3 text-secondary" style="font-size: 0.95rem;">Please save this Application ID. You will need it to track your admission status.</p>
        </div>
        
        <div class="mt-5">
            <a href="check_status.php" class="btn btn-amoud px-5 py-3 fs-5 shadow-sm">
                Track Application Status <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
    
</body>
</html>
