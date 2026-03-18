<?php
/**
 * Footer Component - Arch Minimal Template
 * Clean architectural footer
 */
$logoUrl = $data['logo'] ?? '';
$brandName = htmlspecialchars($data['portfolio_name'] ?? $data['name'] ?? 'Portfolio');
$year = $data['copyright_year'] ?? date('Y');
?>
<footer class="footer">
    <div class="footer-main">
        <div class="footer-container">
            <div class="footer-brand">
                <a href="#" class="footer-logo">
                    <?php if (!empty($logoUrl)): ?>
                    <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" onerror="this.style.display='none'">
                    <?php else: ?>
                    <span class="logo-text"><?= $brandName ?></span>
                    <?php endif; ?>
                </a>
                <p class="footer-desc">Crafting digital experiences with precision and purpose.</p>
            </div>
            
            <div class="footer-nav">
                <div class="footer-group">
                    <h4>Menu</h4>
                    <a href="#hero">Home</a>
                    <a href="#work">Work</a>
                    <a href="#about">About</a>
                    <a href="#contact">Contact</a>
                </div>
                <div class="footer-group">
                    <h4>Social</h4>
                    <?php if (!empty($data['github']) && $data['github'] !== '#'): ?>
                    <a href="<?= htmlspecialchars($data['github']) ?>" target="_blank">GitHub</a>
                    <?php endif; ?>
                    <?php if (!empty($data['linkedin']) && $data['linkedin'] !== '#'): ?>
                    <a href="<?= htmlspecialchars($data['linkedin']) ?>" target="_blank">LinkedIn</a>
                    <?php endif; ?>
                    <?php if (!empty($data['twitter']) && $data['twitter'] !== '#'): ?>
                    <a href="<?= htmlspecialchars($data['twitter']) ?>" target="_blank">Twitter</a>
                    <?php endif; ?>
                </div>
                <div class="footer-group">
                    <h4>Contact</h4>
                    <?php if (!empty($data['email'])): ?>
                    <a href="mailto:<?= htmlspecialchars($data['email']) ?>">Email</a>
                    <?php endif; ?>
                    <?php if (!empty($data['phone'])): ?>
                    <a href="tel:<?= htmlspecialchars($data['phone']) ?>">Phone</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= $year ?> <?= $brandName ?>. All rights reserved.</p>
    </div>
</footer>
