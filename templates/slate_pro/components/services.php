<?php $services = $data['services'] ?? []; ?>
<section class="services section" id="services">
    <div class="section-header"><span class="section-label">What I Do</span><h2 class="section-title">Services</h2></div>
    <div class="services-grid">
        <?php if(empty($services)): ?>
        <div class="service-card"><div class="service-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div><h3>Brand Design</h3><p>Creating warm, memorable brand identities.</p></div>
        <div class="service-card"><div class="service-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg></div><h3>Web Design</h3><p>Beautiful, user-friendly websites.</p></div>
        <div class="service-card"><div class="service-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/></svg></div><h3>Consulting</h3><p>Strategic design advice for businesses.</p></div>
        <?php else: foreach($services as $s): ?>
        <div class="service-card"><div class="service-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div><h3><?= htmlspecialchars($s['title']??'Service') ?></h3><p><?= htmlspecialchars($s['description']??'') ?></p></div>
        <?php endforeach; endif; ?>
    </div>
</section>
