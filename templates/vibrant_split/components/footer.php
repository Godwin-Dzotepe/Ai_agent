<?php
/**
 * Footer Component - Vibrant Split Template
 * Colorful split footer
 */
$logoUrl = $data['logo'] ?? '';
$brandName = htmlspecialchars($data['portfolio_name'] ?? $data['name'] ?? 'Portfolio');
$year = $data['copyright_year'] ?? date('Y');
?>
<footer class="footer">
    <div class="footer-cta">
        <h2>Let's create something vibrant!</h2>
        <p>Ready to bring color to your digital presence?</p>
        <a href="#contact" class="btn-primary">Get Started</a>
    </div>
    
    <div class="footer-main">
        <div class="footer-container">
            <div class="footer-brand">
                <a href="#" class="footer-logo">
                    <?php if (!empty($logoUrl)): ?>
                    <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" onerror="this.style.display='none'">
                    <?php else: ?>
                    <span><?= $brandName ?></span>
                    <?php endif; ?>
                </a>
                <p>Adding vibrancy to every project.</p>
            </div>
            
            <div class="footer-links">
                <div class="footer-col">
                    <h4>Navigate</h4>
                    <a href="#hero">Home</a>
                    <a href="#work">Work</a>
                    <a href="#services">Services</a>
                    <a href="#about">About</a>
                </div>
                <div class="footer-col">
                    <h4>Connect</h4>
                    <?php if (!empty($data['github'])): ?>
                    <a href="<?= htmlspecialchars($data['github']) ?>" target="_blank">GitHub</a>
                    <?php endif; ?>
                    <?php if (!empty($data['linkedin'])): ?>
                    <a href="<?= htmlspecialchars($data['linkedin']) ?>" target="_blank">LinkedIn</a>
                    <?php endif; ?>
                    <?php if (!empty($data['twitter'])): ?>
                    <a href="<?= htmlspecialchars($data['twitter']) ?>" target="_blank">Twitter</a>
                    <?php endif; ?>
                </div>
                <div class="footer-col">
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
