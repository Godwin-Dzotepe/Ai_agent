<?php $email=htmlspecialchars($data['email']??'hello@example.com'); ?>
<section class="contact" id="contact">
    <h2>Let's Work Together</h2>
    <p>Have a project in mind? Let's create something beautiful.</p>
    <a href="mailto:<?= $email ?>" class="contact-email"><?= $email ?></a>
    <form class="contact-form">
        <input type="text" placeholder="Your Name" required>
        <input type="email" placeholder="Your Email" required>
        <textarea rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>
