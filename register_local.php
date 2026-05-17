<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amoud University - Local Registration</title>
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
            <div class="d-flex align-items-center gap-3 ms-auto">
                <a href="index.php" class="btn btn-amoud btn-sm py-2 px-4 shadow-sm" style="font-size: 0.9rem;">Back to Home</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-4 mb-5">
        
        <div class="progress-indicator">
            <div class="progress-step">
                <div class="step-circle active">1</div>
                <div class="step-label active">Information</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">2</div>
                <div class="step-label">Payment</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">3</div>
                <div class="step-label">Dashboard</div>
            </div>
        </div>

        <div class="text-center mb-5">
            <div class="portal-badge mb-3"><i class="fa-solid fa-location-dot me-2"></i> Local Registration</div>
            <h2 class="portal-title fs-1">Student Registration</h2>
            <p class="text-secondary mx-auto" style="max-width: 600px; font-size: 1.1rem;">
                Please provide your personal and academic details to begin your journey at Amoud University.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger bg-white border-danger text-danger fw-bold shadow-sm p-4 rounded-4 mb-4">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="process.php" method="POST">
                    <input type="hidden" name="type" value="local">
                    
                    <div class="row g-4">
                        <!-- Left Side: Main Info -->
                        <div class="col-md-7">
                            <div class="form-container">
                                <h4 class="section-title"><i class="fa-solid fa-address-card"></i> Personal Information</h4>
                                
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label class="form-label">Full Legal Name</label>
                                        <input type="text" name="fullName" class="form-control" placeholder="As written on your certificate" required>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">Age</label>
                                        <input type="number" name="age" class="form-control" placeholder="e.g. 20" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number</label>
                                        <div class="input-group">
                                            <span class="input-group-text">+252</span>
                                            <input type="text" name="phone" class="form-control" placeholder="Tusaale: 63 000 0000" pattern="^(61|62|63|65|66|68|69|71|77|90)(?!0{7}|1{7})\d{7}$" title="Fadlan geli nambar sax ah oo shirkadaha dalka ah (Tusaale 63, 65, 61, 90) kana kooban 9 god guud ahaan." required oninput="this.value = this.value.replace(/\D/g, '')">
                                        </div>
                                    </div>

                                    <div class="col-12 mt-5">
                                        <h4 class="section-title mb-4"><i class="fa-solid fa-certificate"></i> Academic Details</h4>
                                        <label class="form-label">National Roll Number</label>
                                        <input type="text" name="rollNumber" class="form-control text-uppercase" placeholder="NR-2024-XXXX" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side: Guardian Details -->
                        <div class="col-md-5">
                            <div class="guardian-sidebar d-flex flex-column">
                                <div>
                                    <h4 class="section-title text-white mb-4"><i class="fa-solid fa-users" style="color: var(--amoud-gold);"></i> Guardian Details</h4>
                                    
                                    <div class="mb-4">
                                        <label class="form-label">Parent / Guardian Name</label>
                                        <input type="text" name="parentName" class="form-control" placeholder="Full name of next of kin" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Guardian Phone</label>
                                        <div class="input-group">
                                            <span class="input-group-text">+252</span>
                                            <input type="text" name="parentPhone" class="form-control" placeholder="Emergency contact" pattern="^(61|62|63|65|66|68|69|71|77|90)(?!0{7}|1{7})\d{7}$" title="Fadlan geli nambar sax ah oo shirkadaha dalka ah (Tusaale 63, 65, 61, 90) kana kooban 9 god guud ahaan." required oninput="this.value = this.value.replace(/\D/g, '')">
                                        </div>
                                    </div>

                                    <div class="p-3 rounded mt-4" style="background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.3); font-size: 0.9rem; color: rgba(255,255,255,0.9);">
                                        <i class="fa-solid fa-shield-check me-2" style="color: var(--amoud-gold);"></i> Your data is stored securely in accordance with our academic privacy policies.
                                    </div>
                                </div>
                                <div class="mt-auto pt-5">
                                    <button type="submit" class="btn btn-light w-100 py-3 fw-bold fs-5 shadow" style="color: var(--amoud-green); border-radius: 12px;">
                                        Proceed to Acceptance <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html>
