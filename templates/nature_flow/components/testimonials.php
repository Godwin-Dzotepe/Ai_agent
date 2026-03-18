<?php
/**
 * Testimonials Component
 */
if (!empty($data['testimonials'])): ?>
<section class="section testimonials">
    <h2 class="section-title"><?= htmlspecialchars($data['testimonials_title'] ?? 'Testimonials') ?></h2>
    <div class="testimonials-grid">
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