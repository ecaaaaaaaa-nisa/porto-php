<?php
$page_title = "About Me";
include_once 'includes/header.php';
include_once 'includes/navbar.php';
?>

<section class="section" style="padding-top: 130px;">
    <div class="container">
        <div class="section-header scroll-animate">
            <h2>About Me</h2>
            <p>Profil profesional, latar belakang akademik, dan ringkasan keahlian teknis saya.</p>
        </div>
        
        <div class="about-grid">
            <!-- Left Profile Card -->
            <div class="about-card-left scroll-animate">
                <div class="about-img-wrapper">
                    <img src="assets/images/avatar.jpg" alt="Annisa Febrianti Profile Image">
                </div>
                <h3>Annisa Febrianti</h3>
                <span class="tag">UI/UX & Web Dev</span>
                
                <div class="about-gpa">
                    <span class="gpa-val">3.84</span>
                    <span class="gpa-label">IPK / Cumulative GPA (Telkom University)</span>
                </div>
            </div>
            
            <!-- Right Biography & Education -->
            <div class="about-content-right scroll-animate">
                <h3>Latar Belakang & Aspirasi</h3>
                <p class="about-bio">
                    Saya adalah mahasiswa aktif jurusan Teknologi Informasi di Universitas Telkom. Sebagai individu yang antusias terhadap pengembangan web dan desain produk digital, saya menggabungkan perspektif artistik desain UI/UX dengan kecakapan logis pemrograman front-end dan back-end. 
                    <br><br>
                    Saya memiliki pengalaman dalam riset pengguna, merancang struktur arsitektur informasi, serta membangun antarmuka web interaktif yang dioptimalkan untuk performa dan kemudahan akses pengguna di berbagai ukuran layar.
                </p>
                
                <div class="about-education">
                    <div class="edu-header">
                        <span class="edu-title">Universitas Telkom</span>
                        <span class="edu-date">Aktif / Ongoing</span>
                    </div>
                    <p class="edu-desc"><strong>Bachelor of Teknologi Informasi</strong> (S1 Teknologi Informasi)<br>Fokus pada rekayasa teknologi informasi, pemrograman aplikasi, desain interaksi pengguna, dan basis data SQL.</p>
                </div>
                
                <!-- Skills Chips -->
                <h3>Keahlian & Kompetensi</h3>
                <div class="skills-container">
                    
                    <!-- Tech Stack -->
                    <div class="skills-category">
                        <h4>Tech Stack</h4>
                        <div class="chips-list">
                            <span class="chip"><i class="fa-brands fa-html5" style="color: #e34c26;"></i> HTML</span>
                            <span class="chip"><i class="fa-brands fa-css3-alt" style="color: #264de4;"></i> CSS</span>
                            <span class="chip"><i class="fa-brands fa-js" style="color: #f7df1e;"></i> JavaScript</span>
                            <span class="chip"><i class="fa-brands fa-react" style="color: #61dbfb;"></i> React.js</span>
                            <span class="chip"><i class="fa-solid fa-wind" style="color: #38bdf8;"></i> Tailwind CSS</span>
                            <span class="chip"><i class="fa-brands fa-php" style="color: #777bb4;"></i> PHP</span>
                            <span class="chip"><i class="fa-brands fa-laravel" style="color: #ff2d20;"></i> Laravel</span>
                            <span class="chip"><i class="fa-brands fa-java" style="color: #f89820;"></i> Java</span>
                        </div>
                    </div>
                    
                    <!-- Tools -->
                    <div class="skills-category">
                        <h4>Tools</h4>
                        <div class="chips-list">
                            <span class="chip"><i class="fa-brands fa-figma" style="color: #f24e1e;"></i> Figma</span>
                            <span class="chip"><i class="fa-solid fa-code" style="color: #4353ff;"></i> Webflow</span>
                            <span class="chip"><i class="fa-brands fa-git-alt" style="color: #f1502f;"></i> Git/GitHub</span>
                            <span class="chip"><i class="fa-solid fa-laptop-code" style="color: #007acc;"></i> VS Code</span>
                            <span class="chip"><i class="fa-solid fa-server" style="color: #fb8c00;"></i> XAMPP</span>
                            <span class="chip"><i class="fa-solid fa-database" style="color: #00758f;"></i> SQL / MySQL</span>
                        </div>
                    </div>
                    
                    <!-- Soft Skills -->
                    <div class="skills-category">
                        <h4>Soft Skills</h4>
                        <div class="chips-list">
                            <span class="chip"><i class="fa-solid fa-brain"></i> Analytical Thinking</span>
                            <span class="chip"><i class="fa-solid fa-lightbulb"></i> Problem Solving</span>
                            <span class="chip"><i class="fa-solid fa-users"></i> Team Collaboration</span>
                            <span class="chip"><i class="fa-solid fa-clock"></i> Time Management</span>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
