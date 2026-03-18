<?php
/**
 * Testimonials Component - Minimalist Template
 */
if (!empty($data['testimonials'])): ?>
<section class="section">
    <p class="section-title"><?= htmlspecialchars($data['testimonials_title'] ?? 'Testimonials') ?></p>
    <div class="projects-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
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
</section>
<?php endif; ?>
