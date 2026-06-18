<?php
$page_title = "Home";
include_once 'includes/header.php';
include_once 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content scroll-animate">
                <span class="hero-subtitle">Hello Welcome</span>
                <h1 class="hero-title">I'm <span>Annisa Febrianti</span><br>UI/UX Designer & Web Developer</h1>
                <p class="hero-desc">
                    Mahasiswa aktif Teknologi Informasi Universitas Telkom. Terlibat dalam riset pengguna, pembuatan wireframe, prototipe interaktif, dan pengembangan antarmuka web yang responsif dengan minat kuat pada front-end development dan UX.
                </p>
                <div class="hero-actions">
                    <a href="contact.php" class="btn btn-primary">Hire Me <i class="fa-solid fa-envelope"></i></a>
                    <a href="experience.php" class="hero-link">See Experience</a>
                </div>
                <div class="social-links-hero">
                    <span>Follow Me :</span>
                    <a href="https://linkedin.com/in/annisafebrianti/" target="_blank" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="https://github.com/" target="_blank" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                    <a href="https://instagram.com/" target="_blank" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
            
            <div class="hero-graphics scroll-animate">
                <div class="graphics-container">
                    <div class="graphics-bg-gradient"></div>
                    <div class="graphics-circles"></div>
                    <div class="graphics-image-wrapper">
                        <img src="assets/images/avatar.jpg" alt="Annisa Febrianti Photo">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Capabilities Section -->
<section class="section scroll-animate">
    <div class="container">
        <div class="section-header">
            <h2>What can I do</h2>
            <p>Saya menawarkan keahlian profesional terintegrasi dari riset pengguna, desain antarmuka, hingga pengodean web fungsional yang responsif.</p>
        </div>
        
        <div class="services-list">
            <!-- UI/UX Card -->
            <div class="service-card" onclick="window.location.href='about.php'">
                <div class="service-left">
                    <div class="service-icon">
                        <i class="fa-solid fa-pen-nib"></i>
                    </div>
                    <span class="service-title">UI/UX Design</span>
                </div>
                <p class="service-desc">Mendesain wireframe, user flow, dan prototipe interaktif high-fidelity menggunakan Figma dengan pendekatan user-centered design.</p>
                <div class="service-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- Frontend Card -->
            <div class="service-card" onclick="window.location.href='about.php'">
                <div class="service-left">
                    <div class="service-icon">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <span class="service-title">Frontend Web Dev</span>
                </div>
                <p class="service-desc">Menerjemahkan desain visual menjadi website responsif menggunakan HTML, CSS, JavaScript, React.js, dan Tailwind CSS.</p>
                <div class="service-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- Backend Card -->
            <div class="service-card" onclick="window.location.href='about.php'">
                <div class="service-left">
                    <div class="service-icon">
                        <i class="fa-solid fa-database"></i>
                    </div>
                    <span class="service-title">PHP Native & Laravel Dev</span>
                </div>
                <p class="service-desc">Membangun logika server-side, integrasi database SQL, dan arsitektur routing menggunakan PHP Native dan Laravel.</p>
                <div class="service-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- Data Analytics Card -->
            <div class="service-card" onclick="window.location.href='about.php'">
                <div class="service-left">
                    <div class="service-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <span class="service-title">Data Analytics</span>
                </div>
                <p class="service-desc">Melakukan preprocessing data, analisis time series, dan interpretasi insight untuk pengambilan keputusan berbasis data.</p>
                <div class="service-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
