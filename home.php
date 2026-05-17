<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amoud University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --amoud-green: #143510;
            --amoud-gold: #D4AF37;
            --text-main: #2b3a29;
            --text-muted: #6b7a69;
        }

        html {
            font-size: 14.5px;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fdfdfd;
            color: var(--text-main);
        }

        .navbar {
            padding: 1.5rem 0;
            background-color: transparent;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--amoud-green) !important;
            font-size: 1.25rem;
        }

        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 600;
            font-size: 0.9rem;
            margin: 0 10px;
        }

        .nav-link.active {
            color: var(--text-main) !important;
            border-bottom: 2px solid var(--amoud-gold);
            padding-bottom: 5px;
        }

        .btn-apply {
            background-color: var(--amoud-green);
            color: white;
            border-radius: 6px;
            padding: 8px 24px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-apply:hover {
            background-color: #0f2a0c;
            color: white;
        }

        .hero-badge {
            background-color: #eaf1ea;
            color: var(--amoud-green);
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .hero-title {
            font-size: 3.2rem;
            font-weight: 800;
            color: var(--amoud-green);
            letter-spacing: -1px;
            margin-bottom: 1.2rem;
        }

        .hero-subtitle {
            font-size: 1.05rem;
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 4rem;
            line-height: 1.6;
        }

        .app-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
            border: none;
            transition: 0.3s;
            position: relative;
            text-align: left;
            height: 100%;
        }

        .app-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.06);
        }

        .app-card-img-wrapper {
            position: relative;
            height: 240px;
        }

        .app-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .app-card-badge {
            position: absolute;
            bottom: -15px;
            left: 30px;
            background: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--amoud-green);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .app-card-badge i {
            color: var(--amoud-gold);
        }

        .app-card-body {
            padding: 40px 30px 30px;
        }

        .app-card-title {
            font-weight: 800;
            color: var(--text-main);
            font-size: 1.3rem;
            margin-bottom: 12px;
        }

        .app-card-text {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .app-card-link {
            color: var(--amoud-green);
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .app-card-link:hover {
            color: var(--amoud-gold);
        }

        .info-card {
            background: white;
            border-radius: 16px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
            height: 100%;
            border: 1px solid rgba(0, 0, 0, 0.02);
        }

        .info-icon {
            font-size: 2.2rem;
            color: var(--amoud-green);
            margin-bottom: 20px;
        }

        .info-icon.gold {
            color: var(--amoud-gold);
        }

        .info-title {
            font-weight: 800;
            color: var(--amoud-green);
            font-size: 1.1rem;
            margin-bottom: 12px;
        }

        .info-text {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.6;
            margin: 0;
        }

        footer {
            margin-top: 6rem;
            padding: 3rem 0;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            font-size: 0.75rem;
            font-weight: 800;
            color: #8c9b8a;
            letter-spacing: 0.5px;
        }

        footer a {
            color: #8c9b8a;
            text-decoration: none;
            margin-left: 20px;
            transition: 0.3s;
        }

        footer a:hover {
            color: var(--amoud-green);
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container align-items-center">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/img/amoud_logo.png" alt="Amoud University Logo" class="img-fluid" style="max-height: 40px; width: auto; max-width: 100%; object-fit: contain; margin-right: 10px;">
                Amoud University
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#">Admissions</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Academic</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Research</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Campus</a></li>
                </ul>
            </div>
            <div class="d-none d-lg-flex align-items-center gap-4">
                <i class="fa-regular fa-bell" style="color: var(--text-muted); font-size: 1.1rem; cursor: pointer;"></i>
                <i class="fa-regular fa-circle-user"
                    style="color: var(--text-muted); font-size: 1.1rem; cursor: pointer;"></i>
                <a href="index.php" class="btn-apply">Apply Now</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container text-center mt-5 pt-2">
        <div class="hero-badge">
            <i class="fa-solid fa-graduation-cap"></i> Portal is now open
        </div>
        <h1 class="hero-title">Welcome to Amoud University.</h1>
        <p class="hero-subtitle">Begin your academic journey today. Explore specialized programs and join a community
            dedicated to intellectual growth and excellence in Somaliland and beyond.</p>

        <!-- Main Cards -->
        <div class="row justify-content-center g-4 mb-5" style="max-width: 1000px; margin: 0 auto;">
            <!-- Local Student Card -->
            <div class="col-md-6">
                <div class="app-card">
                    <div class="app-card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="app-card-img" alt="Local Application">
                        <div class="app-card-badge">
                            <i class="fa-solid fa-location-dot"></i> Local Application
                        </div>
                    </div>
                    <div class="app-card-body">
                        <h3 class="app-card-title">Local Student (Somaliland)</h3>
                        <p class="app-card-text">For applicants with Somaliland Secondary School Certificates or
                            equivalent local credentials.</p>
                        <a href="register_local.php" class="app-card-link">Start Local Application <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- International Student Card -->
            <div class="col-md-6">
                <div class="app-card">
                    <div class="app-card-img-wrapper">
                        <img src="https://imgs.search.brave.com/dyREOlD9DKDQYkTHMVvNyOhTo00qQ-9Wm-ltUaP5bsI/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9tZWRp/YS5pc3RvY2twaG90/by5jb20vaWQvNDgz/MzQ1MDcxL3Bob3Rv/L3dvcmxkLWludGVy/bmF0aW9uYWwtc3R1/ZGVudHMtY2VsZWJy/YXRpbmctZ3JhZHVh/dGlvbi5qcGc_cz02/MTJ4NjEyJnc9MCZr/PTIwJmM9aC01NTJI/Y0RJbUpaMi1CWGNZ/SzdUdTNkdXMwNGp4/SDBfNXhVbXhpRXBk/Zz0"
                            class="app-card-img" alt="Global Outreach">
                        <div class="app-card-badge">
                            <i class="fa-solid fa-globe"></i> Global Outreach
                        </div>
                    </div>
                    <div class="app-card-body">
                        <h3 class="app-card-title">International Registration</h3>
                        <p class="app-card-text">For applicants from across East Africa and international students with
                            diverse global qualifications.</p>
                        <a href="register_international.php" class="app-card-link">Explore International Entry <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="row justify-content-center g-4 mt-5" style="max-width: 1000px; margin: 0 auto;">
            <div class="col-md-4">
                <div class="info-card">
                    <i class="fa-solid fa-shield-halved info-icon"></i>
                    <h4 class="info-title">Accredited Programs</h4>
                    <p class="info-text">Rigorous academic standards meeting international benchmarks.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <i class="fa-solid fa-user-group info-icon gold"></i>
                    <h4 class="info-title">Vibrant Community</h4>
                    <p class="info-text">Join a network of over 10,000 alumni and current students.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <i class="fa-solid fa-microscope info-icon"></i>
                    <h4 class="info-title">Research Focused</h4>
                    <p class="info-text">Access state-of-the-art facilities and modern laboratories.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center"
            style="max-width: 1000px;">
            <div class="mb-3 mb-md-0">
                &copy; 2026 AMOUD UNIVERSITY.
            </div>
            <div>
                <a href="#">PRIVACY POLICY</a>
                <a href="#">TERMS OF SERVICE</a>
                <a href="#">CONTACT SUPPORT</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>