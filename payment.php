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

if ($student['paymentStatus'] == 1) {
    header("Location: check_status.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Amoud University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-uppercase" style="letter-spacing:1px;" href="index.php">
                <img src="assets/img/amoud_logo.png" alt="Amoud University Logo" class="img-fluid" style="max-height: 40px; width: auto; max-width: 100%; object-fit: contain; margin-right: 10px;">
                AMOUD UNIVERSITY
            </a>
            <div class="ms-auto">
                <a href="check_status.php" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">Back to Tracker</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-3 mb-5">
        <div class="text-center mb-5">
            <div class="portal-badge mb-3"><i class="fa-solid fa-lock me-2"></i> Enrollment Portal</div>
            <h2 class="portal-title fs-1 mt-0">Secure Application Finalization</h2>
            <p class="text-secondary mx-auto" style="max-width: 600px; font-size: 1.1rem;">
                Please complete the final registration step to secure your seat at Amoud University.
            </p>
        </div>

        <div class="row g-5 justify-content-center">
            <!-- Left Side -->
            <div class="col-md-5">
                <div class="card border-0 mb-4 shadow-sm" style="background:var(--bg-main); border-radius:16px;">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex align-items-center mb-4">
                            <div class="d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 45px; height: 45px; background-color: var(--amoud-green-surface); color: var(--amoud-green);">
                                <i class="fa-solid fa-check fs-5"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold" style="color: var(--amoud-green);">Application Accepted</h5>
                                <small class="text-secondary fw-bold">Admission Confirmed</small>
                            </div>
                        </div>

                        <div class="progress mb-4" style="height: 6px; border-radius: 10px;">
                            <div class="progress-bar" role="progressbar" style="width: 66%; background-color: var(--amoud-green);" aria-valuenow="66" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <ul class="list-unstyled mb-0" style="font-size: 1rem; color: var(--text-main);">
                            <li class="mb-3"><i class="fa-solid fa-circle-check fs-5 me-3" style="color: var(--amoud-green);"></i> Academic records validated</li>
                            <li class="mb-3"><i class="fa-solid fa-circle-check fs-5 me-3" style="color: var(--amoud-green);"></i> Acceptance Letter issued</li>
                            <li class="mb-0 fw-bold text-dark"><i class="fa-solid fa-circle-dot fs-5 me-3" style="color: var(--amoud-gold);"></i> Awaiting Registration Fee</li>
                        </ul>
                    </div>
                </div>

                <div class="rounded-4 p-4 text-center d-flex align-items-center justify-content-center shadow-sm" style="background: linear-gradient(135deg, var(--amoud-green), #143510); height: 250px;">
                     <i class="fa-solid fa-shield-cat text-white opacity-25" style="font-size: 8rem;"></i>
                </div>
            </div>

            <!-- Right Side (Payment Form) -->
            <div class="col-md-6">
                <div class="form-container p-4 p-lg-5" style="background: white; border: 2px solid var(--border-color);">
                    <div class="d-flex justify-content-between align-items-start mb-5">
                        <div>
                            <h4 class="fw-bold mb-1" style="color: var(--text-main);">Payment Details</h4>
                            <p class="text-secondary mb-0 fw-bold" style="font-size: 0.9rem;">Order ID: <?= htmlspecialchars($student['application_id']) ?></p>
                        </div>
                        <div class="text-end">
                            <div class="text-uppercase fw-bold mb-1" style="color: var(--amoud-gold); font-size: 0.75rem; letter-spacing: 1px;">TOTAL DUE</div>
                            <h2 class="fw-bold m-0" style="color: var(--amoud-green);">$10.00</h2>
                        </div>
                    </div>

                    <form action="process_payment.php" method="POST">
                        <label class="form-label mb-3">Select Payment Method</label>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="w-100">
                                    <input type="radio" name="payment_method" value="credit" class="btn-check" checked autocomplete="off">
                                    <div class="btn w-100 text-start py-3 fw-bold" style="border: 2px solid var(--amoud-green); border-radius: 12px; background-color: var(--amoud-green-surface); color: var(--amoud-green);">
                                        <i class="fa-solid fa-credit-card me-2"></i> Credit Card
                                    </div>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="w-100">
                                    <input type="radio" name="payment_method" value="mobile" class="btn-check" autocomplete="off">
                                    <div class="btn w-100 text-start py-3 fw-bold text-secondary" style="border: 2px solid var(--border-color); border-radius: 12px;">
                                        <i class="fa-solid fa-mobile-screen-button me-2"></i> Mobile Money
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Cardholder Name</label>
                            <input type="text" class="form-control py-3" value="<?= htmlspecialchars($student['fullName']) ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Account or Card Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-0"><i class="fa-brands fa-cc-visa fs-4" style="color: #1a1f71;"></i></span>
                                <input type="text" class="form-control py-3 border-start-0" placeholder="0000 0000 0000 0000" style="padding-left: 0;" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-amoud w-100 py-3 mb-3 mt-4 d-flex align-items-center justify-content-center shadow fs-5">
                            <i class="fa-solid fa-lock me-2"></i> Pay $10.00 & Confirm 
                        </button>
                        
                        <div class="text-center" style="font-size: 0.85rem; font-weight: 500; color: #a0aba0;">
                            <i class="fa-solid fa-shield-halved me-1"></i> Secure Encrypted Transaction
                        </div>
                    </form>

                </div>
            </div>
        </div>
        
    </div>
</body>
</html>
