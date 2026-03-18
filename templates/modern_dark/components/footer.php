<?php
/**
 * Footer Component - Modern Dark Template
 */
?>
<footer>
    <p style="color: #52525b; font-size: 0.9rem;">&copy; <?= $data['copyright_year'] ?? date('Y') ?> <?= htmlspecialchars($data['name']) ?>. All rights reserved.</p>
    <div class="social-links">
        <?php if (!empty($data['github']) && $data['github'] !== '#'): ?>
        <a href="<?= htmlspecialchars($data['github']) ?>" target="_blank">GitHub</a>
        <?php endif; ?>
        <?php if (!empty($data['linkedin']) && $data['linkedin'] !== '#'): ?>
        <a href="<?= htmlspecialchars($data['linkedin']) ?>" target="_blank">LinkedIn</a>
        <?php endif; ?>
        <?php if (!empty($data['twitter']) && $data['twitter'] !== '#'): ?>
        <a href="<?= htmlspecialchars($data['twitter']) ?>" target="_blank">Twitter/X</a>
        <?php endif; ?>
        <?php if (!empty($data['instagram']) && $data['instagram'] !== '#'): ?>
        <a href="<?= htmlspecialchars($data['instagram']) ?>" target="_blank">Instagram</a>
        <?php endif; ?>
    </div>
</footer>
