<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amoud University - International Registration</title>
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

    <div class="container mt-4 pt-3 mb-5">
        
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

        <div class="text-center mb-4">
            <div class="portal-badge mb-2"><i class="fa-solid fa-globe me-2"></i> International Entry</div>
            <h2 class="portal-title fs-2">International Registration</h2>
            <p class="text-secondary mx-auto" style="max-width: 600px; font-size: 1rem;">
                Join a global community of scholars. Complete the form to begin your academic journey at Amoud University.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger bg-white border-danger text-danger fw-bold shadow-sm p-3 rounded-4 mb-3">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="process.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="international">
                    
                    <div class="row g-4 justify-content-center">
                        <!-- Int'l Students Banner -->
                        <div class="col-12 mb-2 text-center">
                            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="International Community" class="img-fluid rounded-4 shadow-sm" style="max-height: 220px; width: 100%; object-fit: cover;">
                        </div>

                        <!-- Left Side: Main Info -->
                        <div class="col-md-7">
                            <div class="form-container mb-4">
                                <h4 class="section-title"><i class="fa-solid fa-address-card"></i> Personal Information</h4>
                                
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Full Legal Name</label>
                                        <input type="text" name="fullName" class="form-control" placeholder="As it appears on your passport" required>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">Age</label>
                                        <input type="number" name="age" class="form-control" placeholder="e.g. 20" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number / WhatsApp</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                            <input type="text" name="phone" class="form-control" placeholder="Tusaale: 63 000 0000" pattern="^(61|62|63|65|66|68|69|71|77|90)(?!0{7}|1{7})\d{7}$" title="Fadlan geli nambar sax ah oo shirkadaha dalka ah (Tusaale 63, 65, 61, 90) kana kooban 9 god guud ahaan." required oninput="this.value = this.value.replace(/\D/g, '')">
                                        </div>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fa-solid fa-school me-2 fs-5" style="color: var(--amoud-gold);"></i>
                                            <label class="form-label mb-0" style="font-size: 1rem;">High School Info</label>
                                        </div>
                                        <input type="text" name="schoolName" class="form-control" placeholder="Enter your high school name" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-container">
                                <h4 class="section-title mb-3"><i class="fa-solid fa-cloud-arrow-up"></i> Academic Documentation</h4>
                                
                                <div id="upload-container" class="upload-area" onclick="document.getElementById('certificateFile').click()">
                                    <div class="d-inline-flex bg-white rounded-circle shadow-sm p-3 mb-2">
                                        <i class="fa-solid fa-file-arrow-up fs-3" style="color: var(--amoud-green);"></i>
                                    </div>
                                    <h5 class="fw-bold m-0" style="color: var(--amoud-green);">Upload Certificate</h5>
                                    <p class="text-secondary mt-1 mb-2">Click to browse your files</p>
                                    <div class="text-secondary fw-bold" style="font-size: 0.70rem;"><i class="fa-solid fa-circle-info me-1"></i> MAX 10MB (PDF, JPG)</div>
                                </div>
                                
                                <div id="scanning-container" class="d-none bg-light p-4 rounded-4 border text-center mt-3" style="border-color: var(--amoud-gold) !important;">
                                    <div class="spinner-border mb-3" style="color: var(--amoud-gold);" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <h6 class="fw-bold text-dark">Scanning Document...</h6>
                                    <p class="text-secondary small mb-0" id="scan-progress">Initializing scanner...</p>
                                </div>
                                
                                <div id="preview-container" class="d-none bg-light p-4 rounded-4 border text-center mt-3" style="border-color: var(--amoud-green) !important;">
                                    <i class="fa-solid fa-file-circle-check fs-1 mb-3" id="preview-icon" style="color: var(--amoud-green);"></i>
                                    <h6 id="file-name-display" class="fw-bold mb-2 text-dark text-break">filename.pdf</h6>
                                    <div id="scan-result" class="mb-3 small fw-bold"></div>
                                    <button type="button" onclick="cancelUpload()" class="btn btn-outline-danger fw-bold btn-sm"><i class="fa-solid fa-trash me-1"></i> Remove & Try Again</button>
                                </div>
                                    
                                <input type="file" id="certificateFile" name="certificateFile" class="d-none" onchange="handleFileSelect(this)" required>
                            </div>
                        </div>

                        <!-- Right Side: Guardian Details -->
                        <div class="col-md-5">
                            <div class="guardian-sidebar d-flex flex-column h-100">
                                <div>
                                    <h4 class="section-title text-white mb-4"><i class="fa-solid fa-users" style="color: var(--amoud-gold);"></i> Guardian Details</h4>
                                    
                                    <div class="mb-4">
                                        <label class="form-label">Parent / Guardian Name</label>
                                        <input type="text" name="parentName" class="form-control" placeholder="Full name of next of kin" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Guardian Phone</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                            <input type="text" name="parentPhone" class="form-control" placeholder="Emergency contact" pattern="^(61|62|63|65|66|68|69|71|77|90)(?!0{7}|1{7})\d{7}$" title="Fadlan geli nambar sax ah oo shirkadaha dalka ah (Tusaale 63, 65, 61, 90) kana kooban 9 god guud ahaan." required oninput="this.value = this.value.replace(/\D/g, '')">
                                        </div>
                                    </div>

                                    <div class="p-3 rounded mt-3" style="background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.3); font-size: 0.85rem; color: rgba(255,255,255,0.9); line-height: 1.5;">
                                        <i class="fa-solid fa-plane-departure d-block mb-2 fs-4" style="color: var(--amoud-gold);"></i>
                                        International applicants must provide valid guardian contact information for visa processing and emergency purposes.
                                    </div>
                                </div>
                                <div class="mt-auto pt-4">
                                    <button type="submit" class="btn btn-light w-100 py-3 fw-bold fs-6 shadow" style="color: var(--amoud-green); border-radius: 12px;">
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

    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <script>
        let isCertificateValid = false;

        async function handleFileSelect(input) {
            if(input.files && input.files[0]) {
                const file = input.files[0];
                const fileName = file.name;
                const fullNameInput = document.querySelector('input[name="fullName"]').value.trim();

                if (!fullNameInput) {
                    alert("Fadlan geli magacaaga ugu horeyn inta aadan sawirka soo gelin.");
                    input.value = '';
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert("Fadlan soo geli sawir (JPG, PNG) si aan u baarno shahaadada.");
                    input.value = '';
                    return;
                }

                document.getElementById('upload-container').classList.add('d-none');
                document.getElementById('scanning-container').classList.remove('d-none');
                const progressText = document.getElementById('scan-progress');

                try {
                    const { data: { text } } = await Tesseract.recognize(
                        file,
                        'eng',
                        { logger: m => {
                            if (m.status === 'recognizing text') {
                                progressText.innerText = `Scanning: ${Math.round(m.progress * 100)}%`;
                            } else {
                                progressText.innerText = m.status;
                            }
                        }}
                    );

                    const upperText = text.toUpperCase();
                    
                    const certKeywords = ['CERTIF', 'DIPLOMA', 'SECONDARY', 'MINISTRY', 'EXAM', 'BOARD', 'DEGREE', 'SCHOOL', 'SOMALILAND', 'SOMALIA', 'EDUCATION', 'COMPLET', 'AWARD', 'UNIVERSITY', 'ACADEMY', 'INSTITUTE', 'PASS'];
                    const hasCertKeyword = certKeywords.some(kw => upperText.includes(kw));

                    const nameParts = fullNameInput.toUpperCase().split(' ').filter(p => p.length > 2);
                    let matchedParts = 0;
                    nameParts.forEach(part => {
                        // Regular match
                        if (upperText.includes(part)) {
                            matchedParts++;
                        } else if (part.length > 4) {
                            // Fuzzy match: OCR sometimes messes up letters, let's strip vowels and check
                            const textNoVowels = upperText.replace(/[AEIOU]/g, '');
                            const partNoVowels = part.replace(/[AEIOU]/g, '');
                            if (textNoVowels.includes(partNoVowels)) {
                                matchedParts++;
                            }
                        }
                    });

                    const scanResult = document.getElementById('scan-result');
                    const previewIcon = document.getElementById('preview-icon');

                    document.getElementById('scanning-container').classList.add('d-none');
                    document.getElementById('preview-container').classList.remove('d-none');
                    document.getElementById('file-name-display').textContent = fileName;

                    // Require at least 1 name part to match to be forgiving with OCR errors
                    if (!hasCertKeyword) {
                        isCertificateValid = false;
                        scanResult.innerHTML = '<span class="text-danger"><i class="fa-solid fa-xmark"></i> Kani uma eka shahaado. Fadlan soo geli shahaado sax ah.</span>';
                        previewIcon.className = 'fa-solid fa-file-circle-xmark fs-1 mb-3 text-danger';
                        document.getElementById('preview-container').style.borderColor = '#dc3545';
                    } else if (nameParts.length > 0 && matchedParts < 1) {
                        isCertificateValid = false;
                        scanResult.innerHTML = `<span class="text-danger"><i class="fa-solid fa-xmark"></i> Magaca shahaadada kuma jiro ama isma laha magacaaga (${fullNameInput}). OCR wuu ku guuldareystay inuu aqoonsado magaca.</span>`;
                        previewIcon.className = 'fa-solid fa-file-circle-xmark fs-1 mb-3 text-danger';
                        document.getElementById('preview-container').style.borderColor = '#dc3545';
                    } else {
                        isCertificateValid = true;
                        scanResult.innerHTML = '<span class="text-success"><i class="fa-solid fa-check"></i> Shahaadada waa la aqbalay (Waa la xaqiijiyay).</span>';
                        previewIcon.className = 'fa-solid fa-file-circle-check fs-1 mb-3 text-success';
                        document.getElementById('preview-container').style.borderColor = 'var(--amoud-green)';
                    }

                } catch (error) {
                    console.error(error);
                    alert("Cillad ayaa dhacday markii la baarayay sawirka. Fadlan isku day markale.");
                    cancelUpload();
                }
            }
        }
        
        function cancelUpload() {
            const input = document.getElementById('certificateFile');
            input.value = '';
            isCertificateValid = false;
            document.getElementById('upload-container').classList.remove('d-none');
            document.getElementById('preview-container').classList.add('d-none');
            document.getElementById('scanning-container').classList.add('d-none');
            document.getElementById('file-name-display').textContent = '';
        }

        document.querySelector('form').addEventListener('submit', function(e) {
            if (!isCertificateValid) {
                e.preventDefault();
                alert("Fadlan soo geli shahaado sax ah oo magacaagu ku jiro ka hor inta aadan dirin foomka.");
            }
        });
    </script>
</body>
</html>
