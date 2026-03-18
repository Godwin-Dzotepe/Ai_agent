<?php
/**
 * Services Component - Minimal Light Template
 */
$services = $data['services'] ?? [];
$title = $data['services_title'] ?? 'Services';
?>
<section class="services section" id="services">
    <div class="section-header">
        <span class="section-label">What I Do</span>
        <h2 class="section-title"><?= $title ?></h2>
    </div>
    <div class="services-grid">
        <?php if (empty($services)): ?>
        <div class="service-card">
            <div class="service-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
            </div>
            <h3>Web Design</h3>
            <p>Creating beautiful, functional websites that engage users and drive results.</p>
        </div>
        <div class="service-card">
            <div class="service-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
            </div>
            <h3>Development</h3>
            <p>Building robust, scalable applications with modern technologies.</p>
        </div>
        <div class="service-card">
            <div class="service-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
            </div>
            <h3>Branding</h3>
            <p>Developing unique brand identities that stand out in the market.</p>
        </div>
        <?php else: ?>
        <?php foreach ($services as $service): ?>
        <div class="service-card">
            <div class="service-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
            </div>
            <h3><?= htmlspecialchars($service['title'] ?? 'Service') ?></h3>
            <p><?= htmlspecialchars($service['description'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
