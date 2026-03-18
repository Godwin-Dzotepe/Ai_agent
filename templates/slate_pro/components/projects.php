<?php
/**
 * Projects Component - Warm Sunset Template
 */
$projects = $data['projects'] ?? [];
?>
<section class="projects section" id="projects">
    <div class="section-header">
        <span class="section-label">Portfolio</span>
        <h2 class="section-title">Featured Work</h2>
    </div>
    <div class="projects-grid">
        <?php if (empty($projects)): ?>
        <div class="project-card"><img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="Project"><div class="project-info"><h3>Sunrise Branding</h3><p>Complete brand identity for a wellness startup.</p><div class="project-tech"><span class="tech-tag">Brand</span><span class="tech-tag">Design</span></div></div></div>
        <div class="project-card"><img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Project"><div class="project-info"><h3>Cozy Commerce</h3><p>E-commerce website for artisanal home goods.</p><div class="project-tech"><span class="tech-tag">Web</span><span class="tech-tag">Shopify</span></div></div></div>
        <div class="project-card"><img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=800&q=80" alt="Project"><div class="project-info"><h3>Warm App</h3><p>Mobile application for recipe sharing.</p><div class="project-tech"><span class="tech-tag">App</span><span class="tech-tag">UI/UX</span></div></div></div>
        <?php else: foreach ($projects as $p): ?>
        <div class="project-card"><img src="<?= htmlspecialchars($p['image'] ?? 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80') ?>" alt="<?= htmlspecialchars($p['title'] ?? 'Project') ?>"><div class="project-info"><h3><?= htmlspecialchars($p['title'] ?? 'Project') ?></h3><p><?= htmlspecialchars($p['description'] ?? '') ?></p><?php if(!empty($p['technologies'])): ?><div class="project-tech"><?php foreach($p['technologies'] as $t): ?><span class="tech-tag"><?= htmlspecialchars($t) ?></span><?php endforeach; ?></div><?php endif; ?></div></div>
        <?php endforeach; endif; ?>
    </div>
</section>
