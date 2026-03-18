<?php
/**
 * Header Component - Neo Brutalism Template
 * Bold brutalist navbar
 */
$logoUrl = $data['logo'] ?? '';
$brandName = htmlspecialchars($data['portfolio_name'] ?? $data['name'] ?? 'Portfolio');
?>
<nav class="nav">
    <div class="nav-container">
        <a href="#" class="nav-logo">
            <?php if (!empty($logoUrl)): ?>
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" onerror="this.style.display='none'">
            <?php else: ?>
            <span><?= strtoupper($brandName) ?></span>
            <?php endif; ?>
        </a>
        <div class="nav-menu">
            <a href="#hero">HOME</a>
            <a href="#work">WORK</a>
            <a href="#about">ABOUT</a>
            <a href="#services">SERVICES</a>
            <a href="#contact">CONTACT</a>
        </div>
        <a href="#contact" class="btn-brutal">GET STARTED</a>
    </div>
</nav>
