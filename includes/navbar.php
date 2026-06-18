<?php
$active_page = basename($_SERVER['SCRIPT_NAME']);
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-brand">
            <img src="assets/images/avatar.jpg" alt="Annisa Febrianti" class="brand-avatar">
            <div class="brand-text">
                <span class="brand-name">Annisa Febrianti</span>
                <span class="brand-subtitle">Personal</span>
            </div>
        </a>
        
        <div class="nav-menu" id="navMenu">
            <a href="index.php" class="nav-link <?php echo ($active_page == 'index.php') ? 'active' : ''; ?>">Home</a>
            <a href="about.php" class="nav-link <?php echo ($active_page == 'about.php') ? 'active' : ''; ?>">About</a>
            <a href="experience.php" class="nav-link <?php echo ($active_page == 'experience.php') ? 'active' : ''; ?>">Experience</a>
            <a href="contact.php" class="nav-link <?php echo ($active_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
        </div>
        
        <div class="nav-actions">
            <a href="contact.php" class="btn-talk">Lets Talk <i class="fa-solid fa-paper-plane"></i></a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>
    </div>
</nav>
