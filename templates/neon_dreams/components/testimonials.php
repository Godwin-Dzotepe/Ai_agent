<?php
/**
 * Testimonials Component - Neon Dreams Template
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
            <p class="testimonial-quote">"Incredible work! The attention to detail and creativity exceeded all expectations. Our new website is amazing."</p>
            <div class="testimonial-author">
                <strong>Alex Rivera</strong>
                <span>CTO, TechVenture</span>
            </div>
        </div>
        <div class="testimonial-card">
            <p class="testimonial-quote">"Delivered a stunning platform that transformed our business. The neon aesthetic perfectly matches our brand."</p>
            <div class="testimonial-author">
                <strong>Jordan Kim</strong>
                <span>Founder, NeonLabs</span>
            </div>
        </div>
        <div class="testimonial-card">
            <p class="testimonial-quote">"Professional, skilled, and incredibly creative. Would highly recommend for any digital project."</p>
            <div class="testimonial-author">
                <strong>Casey Morgan</strong>
                <span>CEO, DigitalFirst</span>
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
