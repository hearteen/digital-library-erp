<?php 
include 'config/db.php';
include 'includes/header.php'; 
?>

<style>
    .hero-section {
    background: 
        linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
        url("assets/img/hero-library.png") center/cover no-repeat;
    color: var(--background-cream);
    padding: 120px 0;
    border-radius: 0 0 100px 100px;
}


    .hero-arch {
        width: 320px;
        height: 450px;
        background: url('assets/img/hero-library.png') center/cover;
        border-radius: 160px 160px 30px 30px;
        border: 10px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .hero-arch:hover {
        transform: scale(1.05) rotate(2deg);
        border-color: var(--accent-orange);
    }
    @media (max-width: 768px) {
    .hero-section {
        padding: 60px 0 100px 0 !important; /* Mobile-la padding kammi panniyaachu */
        border-radius: 0 0 50px 50px; /* Curve-ah konjam smooth panniyaachu */
    }
    .display-3 {
        font-size: 2.5rem !important; /* Title-ah chinna size-ah mathiyaachu */
    }
}

</style>

<section class="hero-section overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start animate-up">
                <h1 class="display-3 fw-bold mb-4">Cultivate Your <br><span style="color: var(--accent-orange);">Knowledge</span></h1>
                <p class="lead mb-5 opacity-75">Access college resources, national library networks, and real-time learning analytics in one aesthetic space.</p>
                <div class="d-flex flex-column flex-md-row gap-3 justify-content-center justify-content-lg-start align-items-center">
    <a href="login.php" class="btn btn-accent btn-md btn-lg-lg rounded-pill px-4 px-lg-5 py-2 py-lg-3 pulse-btn fw-bold shadow-lg">
        Login to Access
    </a>
    
    <a href="#resources" class="btn btn-outline-light btn-md btn-lg-lg rounded-pill px-4 px-lg-5 py-2 py-lg-3">
        Explore Features
    </a>
</div>
            </div>
            <div class="col-lg-6 d-none d-lg-block animate-up" style="animation-delay: 0.2s;">
            <div class="hero-arch mx-auto"></div>
</div>
        </div>
    </div>
</section>


<section id="resources" class="container py-5" style="margin-top: -60px;">
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="highlight-card p-5 text-center h-100 shadow-sm" style="background: white; border-radius: 40px;">
                <div class="mb-4" style="font-size: 3rem;">📖</div>
                <h4 class="fw-bold mb-3">Local Repository</h4>
                <p class="text-muted">High-quality PDFs and faculty notes curated specifically for your department.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="highlight-card p-5 text-center h-100 shadow-sm" style="background: white; border-radius: 40px;">
                <div class="mb-4" style="font-size: 3rem;">🌐</div>
                <h4 class="fw-bold mb-3">National Hub</h4>
                <p class="text-muted">Direct access to NDLI, NPTEL, and Shodhganga portals in one click.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="highlight-card p-5 text-center h-100 shadow-sm" style="background: white; border-radius: 40px;">
                <div class="mb-4" style="font-size: 3rem;">📈</div>
                <h4 class="fw-bold mb-3">Live Analytics</h4>
                <p class="text-muted">Track trending books and student engagement through beautiful visual charts.</p>
            </div>
        </div>
    </div>
</section>

<section id="about" class="py-5 mt-5">
    <div class="container text-center animate-up">
        <h2 class="display-5 fw-bold mb-5" style="color: var(--primary-green);">Integrated Network</h2>
        
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-5 grayscale-logos opacity-75">
            <img src="assets/img/logos/ndli.png" alt="NDLI" style="height: 100px; object-fit: contain;">
            <img src="assets/img/logos/nptel.png" alt="NPTEL" style="height: 100px; object-fit: contain;">
            <img src="assets/img/logos/shodhganga.png" alt="SHODHGANGA" style="height: 100px; object-fit: contain;">
            <img src="assets/img/logos/egyankosh.png" alt="E-GYANKOSH" style="height: 100px; object-fit: contain;">
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>