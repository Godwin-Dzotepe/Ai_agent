<?php
/**
 * Header Component - Professional Template
 * Corporate professional navbar
 */
$logoUrl = $data['logo'] ?? '';
$brandName = htmlspecialchars($data['portfolio_name'] ?? $data['name'] ?? 'Portfolio');
?>
<header class="header">
    <nav class="nav">
        <div class="nav-container">
            <a href="#" class="nav-logo">
                <?php if (!empty($logoUrl)): ?>
                <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" onerror="this.style.display='none'">
                <?php else: ?>
                <span><?= $brandName ?></span>
                <?php endif; ?>
            </a>
            <div class="nav-links">
                <a href="#hero">Home</a>
                <a href="#work">Portfolio</a>
                <a href="#services">Services</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
            </div>
            <a href="#contact" class="btn-primary">Let's Talk</a>
        </div>
    </nav>
</header>
