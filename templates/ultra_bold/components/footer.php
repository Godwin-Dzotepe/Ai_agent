<?php
/**
 * Footer Component - Ultra Bold Template
 * Bold statement footer
 */
$logoUrl = $data['logo'] ?? '';
$brandName = htmlspecialchars($data['portfolio_name'] ?? $data['name'] ?? 'Portfolio');
$year = $data['copyright_year'] ?? date('Y');
?>
<footer class="footer">
    <div class="footer-container">
        <div class="footer-main">
            <div class="footer-brand">
                <a href="#" class="footer-logo"><?= strtoupper($brandName) ?></a>
                <p>MAKING BOLD STATEMENTS.</p>
            </div>
            
            <div class="footer-links">
                <div class="footer-col">
                    <h4>MENU</h4>
                    <a href="#hero">HOME</a>
                    <a href="#work">WORK</a>
                    <a href="#about">ABOUT</a>
                    <a href="#contact">CONTACT</a>
                </div>
                <div class="footer-col">
                    <h4>SOCIAL</h4>
                    <?php if (!empty($data['github'])): ?>
                    <a href="<?= htmlspecialchars($data['github']) ?>" target="_blank">GITHUB</a>
                    <?php endif; ?>
                    <?php if (!empty($data['linkedin'])): ?>
                    <a href="<?= htmlspecialchars($data['linkedin']) ?>" target="_blank">LINKEDIN</a>
                    <?php endif; ?>
                    <?php if (!empty($data['twitter'])): ?>
                    <a href="<?= htmlspecialchars($data['twitter']) ?>" target="_blank">TWITTER</a>
                    <?php endif; ?>
                </div>
                <div class="footer-col">
                    <h4>CONTACT</h4>
                    <?php if (!empty($data['email'])): ?>
                    <a href="mailto:<?= htmlspecialchars($data['email']) ?>">EMAIL</a>
                    <?php endif; ?>
                    <?php if (!empty($data['phone'])): ?>
                    <a href="tel:<?= htmlspecialchars($data['phone']) ?>">PHONE</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= $year ?> <?= strtoupper($brandName) ?>. ALL RIGHTS RESERVED.</p>
        </div>
    </div>
</footer>
