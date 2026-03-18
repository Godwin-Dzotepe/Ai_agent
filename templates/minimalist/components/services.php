<?php
/**
 * Services Component - Minimalist Template
 */
if (!empty($data['services'])): ?>
<section class="section" style="background: #fafafa;">
    <p class="section-title"><?= htmlspecialchars($data['services_title'] ?? 'Services') ?></p>
    <div class="projects-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        <?php foreach ($data['services'] as $service): ?>
        <div class="service-card">
            <div class="service-icon" style="color: var(--primary); margin-bottom: 1rem;">
                <i data-lucide="<?= htmlspecialchars($service['icon'] ?? 'zap') ?>"></i>
            </div>
            <h3><?= htmlspecialchars($service['title'] ?? '') ?></h3>
            <p><?= htmlspecialchars($service['description'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
