<footer class="vibe-footer">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="font-size: 1.5rem; font-weight: 800; margin-bottom: 20px;"><?= htmlspecialchars($data['portfolio_name']) ?></div>
        <div style="display: flex; justify-content: center; gap: 30px; margin-bottom: 40px;">
            <?php if ($data['github']): ?>
            <a href="<?= htmlspecialchars($data['github']) ?>" style="color: white;"><i data-lucide="github"></i></a>
            <?php endif; ?>
            <?php if ($data['linkedin']): ?>
            <a href="<?= htmlspecialchars($data['linkedin']) ?>" style="color: white;"><i data-lucide="linkedin"></i></a>
            <?php endif; ?>
            <?php if ($data['twitter']): ?>
            <a href="<?= htmlspecialchars($data['twitter']) ?>" style="color: white;"><i data-lucide="twitter"></i></a>
            <?php endif; ?>
        </div>
        <div style="font-size: 0.9rem; opacity: 0.6;">
            &copy; <?= $data['copyright_year'] ?> <?= htmlspecialchars($data['portfolio_name']) ?>. All rights reserved.
        </div>
    </div>
</footer>
