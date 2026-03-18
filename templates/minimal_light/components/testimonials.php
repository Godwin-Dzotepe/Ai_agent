<?php
/**
 * Testimonials Component - Minimal Light Template
 */
$testimonials = $data['testimonials'] ?? [];
$title = $data['testimonials_title'] ?? 'Client Testimonials';
?>
<section class="testimonials section" id="testimonials">
    <div class="section-header">
        <span class="section-label">Testimonials</span>
        <h2 class="section-title"><?= $title ?></h2>
    </div>
    <div class="testimonials-grid">
        <?php if (empty($testimonials)): ?>
        <div class="testimonial-card">
            <p class="testimonial-quote">"Working with this designer was an absolute pleasure. The attention to detail and creativity exceeded all expectations."</p>
            <div class="testimonial-author">
                <strong>Sarah Johnson</strong>
                <span>CEO, Tech Startup</span>
            </div>
        </div>
        <div class="testimonial-card">
            <p class="testimonial-quote">"The website redesign transformed our online presence. Sales increased by 40% within the first month."</p>
            <div class="testimonial-author">
                <strong>Michael Chen</strong>
                <span>Marketing Director, E-com</span>
            </div>
        </div>
        <div class="testimonial-card">
            <p class="testimonial-quote">"Professional, responsive, and incredibly talented. Delivered the project on time and beyond our vision."</p>
            <div class="testimonial-author">
                <strong>Emily Davis</strong>
                <span>Founder, Design Agency</span>
            </div>
        </div>
        <?php else: ?>
        <?php foreach ($testimonials as $testimonial): ?>
        <div class="testimonial-card">
            <p class="testimonial-quote">"<?= htmlspecialchars($testimonial['quote'] ?? '') ?>"</p>
            <div class="testimonial-author">
                <strong><?= htmlspecialchars($testimonial['author'] ?? '') ?></strong>
                <span><?= htmlspecialchars($testimonial['role'] ?? '') ?> at <?= htmlspecialchars($testimonial['company'] ?? '') ?></span>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
