<?php
/**
 * Testimonials Component - Modern Dark Template
 */
if (!empty($data['testimonials'])): ?>
<section class="skills-section">
    <div style="max-width: 1400px; margin: 0 auto; text-align: center;">
        <h2 class="section-title" style="margin-bottom: 3rem;"><?= htmlspecialchars($data['testimonials_title'] ?? 'Kind words from') ?> <span>Clients</span></h2>
        <div class="projects-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
            <?php foreach ($data['testimonials'] as $testimonial): ?>
            <div class="testimonial-card">
                <p class="testimonial-quote">"<?= htmlspecialchars($testimonial['quote'] ?? '') ?>"</p>
                <div class="testimonial-author">
                    <strong><?= htmlspecialchars($testimonial['author'] ?? '') ?></strong>
                    <span><?= htmlspecialchars($testimonial['role'] ?? '') ?> at <?= htmlspecialchars($testimonial['company'] ?? '') ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
