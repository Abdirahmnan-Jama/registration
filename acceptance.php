<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['application_id'])) {
    header("Location: check_status.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE application_id = ?");
$stmt->execute([$_SESSION['application_id']]);
$student = $stmt->fetch();

if (!$student || $student['admission_status'] != 'accepted') {
    header("Location: check_status.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceptance Letter - Amoud University</title>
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
            <div class="ms-auto">
                <a href="check_status.php" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">Back to Tracker</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <i class="fa-solid fa-envelope-open-text fs-1 mb-4" style="color: var(--amoud-gold);"></i>
                <h1 class="portal-title" style="font-size: 2.5rem;">Application Approved!</h1>
                <p class="text-secondary mb-5 fs-5">Dear <strong><?= htmlspecialchars($student['fullName']) ?></strong>, congratulations. Your application data has been successfully verified.</p>
                
                <div class="form-container text-start mx-auto p-5 bg-white" style="max-width: 700px; border-top: 5px solid var(--amoud-green);">
                    <div id="letter-content" class="p-3">
                        <div class="text-center mb-4 pb-3 border-bottom d-none d-print-block" id="print-header">
                            <h2 style="color: var(--amoud-green);" class="d-flex align-items-center"><img src="assets/img/amoud_logo.png" alt="Amoud University Logo" class="img-fluid" style="max-height: 40px; width: auto; max-width: 100%; object-fit: contain; margin-right: 10px;"> Amoud University</h2>
                            <p class="text-secondary mb-0">Admissions Office</p>
                        </div>
                        <h4 class="mb-4 d-flex align-items-center fw-bold" style="color: var(--amoud-green);">
                            <i class="fa-solid fa-ribbon me-3 fs-3" style="color: var(--amoud-gold);"></i> Official Acceptance Letter
                        </h4>
                        <p style="font-size: 1rem; line-height: 1.8;">Date: <strong><?= date('Y-m-d') ?></strong></p>
                        <p style="font-size: 1rem; line-height: 1.8;">Dear <strong><?= htmlspecialchars($student['fullName']) ?></strong> (App ID: <strong><?= htmlspecialchars($student['application_id']) ?></strong>),</p>
                        <p style="font-size: 1rem; line-height: 1.8;">We are pleased to offer you admission to Amoud University for the upcoming academic year. Based on the academic records and details provided, you meet all the criteria for excellence.</p>
                        <div class="bg-light p-4 rounded-3 mt-4 mb-4 border" style="border-color: var(--amoud-gold) !important; border-left: 4px solid var(--amoud-gold) !important;">
                            <p class="m-0 text-dark"><strong>To finalize your enrollment and request your official Student ID, please complete the next step: paying the registration fee of $10.</strong></p>
                        </div>
                    </div>
                    
                    <div class="text-end mt-5 mb-2 d-print-none d-flex justify-content-end gap-3 flex-wrap">
                        <button onclick="downloadPDF()" class="btn btn-outline-secondary px-4 py-3 fs-5"><i class="fa-solid fa-file-pdf me-2"></i> Download / Print</button>
                        <a href="payment.php" class="btn btn-amoud px-4 py-3 fs-5 shadow">Proceed to Payment ($10) <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- html2pdf Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            // Show header for PDF generating
            const header = document.getElementById('print-header');
            header.classList.remove('d-none');
            header.classList.add('d-block');

            const element = document.getElementById('letter-content');
            const opt = {
                margin:       [0.5, 0.5, 0.5, 0.5],
                filename:     'Amoud_Acceptance_<?= $student['application_id'] ?>.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                // Hide header again after PDF generated
                header.classList.remove('d-block');
                header.classList.add('d-none');
            });
        }
    </script>
</body>
</html>
