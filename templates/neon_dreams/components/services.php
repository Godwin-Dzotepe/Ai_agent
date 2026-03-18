<?php
/**
 * Services Component - Neon Dreams Template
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
            <h3>UI/UX Design</h3>
            <p>Creating intuitive interfaces with stunning visuals and seamless user experiences.</p>
        </div>
        <div class="service-card">
            <div class="service-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
            </div>
            <h3>Web Development</h3>
            <p>Building fast, scalable web applications with modern technologies.</p>
        </div>
        <div class="service-card">
            <div class="service-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 1 0 10 10H12V2z"/><path d="M12 2a10 10 0 0 1 10 10"/><circle cx="12" cy="12" r="4"/></svg>
            </div>
            <h3>Brand Identity</h3>
            <p>Designing memorable brand experiences that stand out in the digital space.</p>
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
