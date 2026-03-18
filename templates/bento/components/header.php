<?php
/**
 * Header Component - Bento Template
 * Modern bento-style navbar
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
            <span class="logo-badge"><?= substr($brandName, 0, 1) ?></span>
            <span><?= $brandName ?></span>
            <?php endif; ?>
        </a>
        <div class="nav-links">
            <a href="#hero">Home</a>
            <a href="#work">Work</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </div>
    </div>
</nav>
