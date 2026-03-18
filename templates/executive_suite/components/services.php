<?php
/**
 * Services Component
 */
if (!empty($data['services'])): ?>
<section id="services" class="section">
    <h2 class="section-title"><?= htmlspecialchars($data['services_title'] ?? 'Services') ?></h2>
    <div class="services-grid">
        <?php foreach ($data['services'] as $service): ?>
        <div class="service-card">
            <div class="service-icon">
                <i data-lucide="<?= htmlspecialchars($service['icon'] ?? 'zap') ?>"></i>
            </div>
            <h3><?= htmlspecialchars($service['title'] ?? '') ?></h3>
            <p><?= htmlspecialchars($service['description'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>