<?php
/**
 * Header Component - AI Modern Template
 * Futuristic dark navbar with neon accents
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
            <span class="logo-glow"><?= $brandName ?></span>
            <?php endif; ?>
        </a>
        <div class="nav-links">
            <a href="#hero">Home</a>
            <a href="#work">Projects</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="nav-actions">
            <a href="#contact" class="btn-nav">Let's Talk</a>
        </div>
    </div>
</nav>
