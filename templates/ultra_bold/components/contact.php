<?php
/**
 * Contact Component
 */
?>
<section id="contact" class="section contact">
    <h2><?= htmlspecialchars($data['contact_title']) ?></h2>
    <p><?= htmlspecialchars($data['contact_text']) ?></p>
    <a href="mailto:<?= htmlspecialchars($data['email']) ?>" class="contact-email"><?= htmlspecialchars($data['email']) ?></a>
    
    <?php if (!empty($data['whatsapp'])): ?>
    <form id="contact-form" class="portfolio-contact-form">
        <div class="form-group">
            <input type="text" id="form-name" placeholder="Your Name" required>
        </div>
        <div class="form-group">
            <input type="email" id="form-email" placeholder="Your Email" required>
        </div>
        <div class="form-group">
            <textarea id="form-message" placeholder="Your Message" rows="5" required></textarea>
        </div>
        <button type="submit" class="submit-btn">Send Message</button>
    </form>
    <?php endif; ?>
</section>