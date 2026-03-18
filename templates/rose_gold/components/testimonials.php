<?php $testimonials=$data['testimonials']??[]; ?>
<section class="testimonials section" id="testimonials">
    <div class="section-header"><span class="section-label">Testimonials</span><h2 class="section-title">Client Love</h2></div>
    <div class="testimonials-grid">
        <?php if(empty($testimonials)): ?>
        <div class="testimonial-card"><p class="testimonial-quote">"Absolutely love the warm, inviting design. Exceeded our expectations!"</p><div class="testimonial-author"><strong>Maria Santos</strong><span>CEO, WarmCo</span></div></div>
        <div class="testimonial-card"><p class="testimonial-quote">"Incredible attention to detail and such a pleasure to work with."</p><div class="testimonial-author"><strong>James Wilson</strong><span>Founder, HomeArt</span></div></div>
        <div class="testimonial-card"><p class="testimonial-quote">"Transformed our brand completely. Highly recommend!"</p><div class="testimonial-author"><strong>Lisa Chen</strong><span>Director, WellnessHub</span></div></div>
        <?php else: foreach($testimonials as $t): ?>
        <div class="testimonial-card"><p class="testimonial-quote">"<?= htmlspecialchars($t['quote']??'') ?>"</p><div class="testimonial-author"><strong><?= htmlspecialchars($t['author']??'') ?></strong><span><?= htmlspecialchars($t['role']??'') ?> at <?= htmlspecialchars($t['company']??'') ?></span></div></div>
        <?php endforeach; endif; ?>
    </div>
</section>
