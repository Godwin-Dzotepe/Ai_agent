<?php
/**
 * Footer Component
 */
?>
<footer>
    <p>&copy; <?= $data['copyright_year'] ?? date('Y') ?> <?= htmlspecialchars($data['name']) ?>. All rights reserved.</p>
    <div class="social-links">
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
</footer>