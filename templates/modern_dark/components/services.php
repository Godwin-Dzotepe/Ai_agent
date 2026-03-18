<?php
/**
 * Services Component - Modern Dark Template
 */
?>
<section id="services" class="skills-section">
    <div style="max-width: 1400px; margin: 0 auto;">
        <h2 class="section-title" style="margin-bottom: 3rem;"><?= htmlspecialchars($data['services_title'] ?? 'Expertise &') ?> <span>Services</span></h2>
        <div class="projects-grid" style="grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));">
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
    </div>
</section>
