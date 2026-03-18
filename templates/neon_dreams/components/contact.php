<?php
/**
 * Contact Component - Neon Dreams Template
 */
$email = htmlspecialchars($data['email'] ?? 'hello@example.com');
?>
<section class="contact" id="contact">
    <h2>Let's Create Something Amazing</h2>
    <p>Ready to bring your vision to life? Let's talk about your project.</p>
    <a href="mailto:<?= $email ?>" class="contact-email"><?= $email ?></a>
    
    <form class="contact-form">
        <input type="text" placeholder="Your Name" required>
        <input type="email" placeholder="Your Email" required>
        <textarea rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>
