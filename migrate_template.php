<?php
/**
 * Template Migration Script
 * Converts legacy HTML templates to component-based PHP templates
 * 
 * Usage: php migrate_template.php template_name
 * Example: php migrate_template.php cyberpunk
 */

if (php_sapi_name() !== 'cli') {
    die('This script must be run from command line');
}

if ($argc < 2) {
    echo "Usage: php migrate_template.php template_name\n";
    echo "Example: php migrate_template.php cyberpunk\n";
    exit(1);
}

$templateName = $argv[1];
$templatesDir = __DIR__ . '/templates/';
$sourceFile = $templatesDir . $templateName . '.html';

if (!file_exists($sourceFile)) {
    echo "Error: Template '$templateName.html' not found\n";
    exit(1);
}

$targetDir = $templatesDir . $templateName . '/';
$componentsDir = $targetDir . 'components/';

// Create directories
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0755, true);
}
if (!file_exists($componentsDir)) {
    mkdir($componentsDir, 0755, true);
}

// Read source template
$source = file_get_contents($sourceFile);

// Extract CSS
preg_match('/<style>(.*?)<\/style>/s', $source, $cssMatch);
$css = $cssMatch[1] ?? '';

// Convert CSS variables
$css = preg_replace('/\{\{primary_color\}\}/', '<?= $data[\'primary_color\'] ?? \'#6366f1\' ?>', $css);
$css = preg_replace('/\{\{secondary_color\}\}/', '<?= $data[\'secondary_color\'] ?? \'#8b5cf6\' ?>', $css);
$css = preg_replace('/\{\{accent_color\}\}/', '<?= $data[\'accent_color\'] ?? \'#a855f7\' ?>', $css);

// Save CSS
file_put_contents($targetDir . 'style.css', $css);
echo "Created: style.css\n";

// Extract HTML content (after </style>)
$html = preg_replace('/<style>.*?<\/style>/s', '', $source);

// Get template class name
preg_match('/class="(tmpl-[^"]+)"/', $html, $classMatch);
$templateClass = $classMatch[1] ?? 'tmpl-custom';

// Create index.php
$indexContent = "<?php
/**
 * " . ucfirst(str_replace('_', ' ', $templateName)) . " Template - Main Layout
 */
?>
<div class=\"$templateClass\">
    <?php include __DIR__ . '/components/header.php'; ?>
    <?php include __DIR__ . '/components/hero.php'; ?>
    <?php include __DIR__ . '/components/projects.php'; ?>
    <?php include __DIR__ . '/components/services.php'; ?>
    <?php include __DIR__ . '/components/about.php'; ?>
    <?php include __DIR__ . '/components/testimonials.php'; ?>
    <?php include __DIR__ . '/components/contact.php'; ?>
    <?php include __DIR__ . '/components/footer.php'; ?>
</div>";

file_put_contents($targetDir . 'index.php', $indexContent);
echo "Created: index.php\n";

// Create component templates with detected structure
$components = [
    'header' => detectAndCreateHeader($html, $templateClass),
    'hero' => detectAndCreateHero($html, $templateClass),
    'projects' => detectAndCreateProjects($html, $templateClass),
    'services' => detectAndCreateServices($html, $templateClass),
    'about' => detectAndCreateAbout($html, $templateClass),
    'testimonials' => detectAndCreateTestimonials($html, $templateClass),
    'contact' => detectAndCreateContact($html, $templateClass),
    'footer' => detectAndCreateFooter($html, $templateClass),
    'skills' => detectAndCreateSkills($html, $templateClass),
];

foreach ($components as $name => $content) {
    file_put_contents($componentsDir . $name . '.php', $content);
    echo "Created: components/$name.php\n";
}

echo "\nMigration complete for template: $templateName\n";
echo "Review the generated files and adjust as needed.\n";

// Helper functions
function detectAndCreateHeader($html, $class) {
    return "<?php
/**
 * Header Component
 */
?>
<nav class=\"nav\">
    <a href=\"#\" class=\"nav-logo\">
        <?= htmlspecialchars(\$data['name']) ?>
    </a>
    <div class=\"nav-links\">
        <a href=\"#work\">Work</a>
        <a href=\"#about\">About</a>
        <a href=\"#contact\">Contact</a>
    </div>
</nav>";
}

function detectAndCreateHero($html, $class) {
    return "<?php
/**
 * Hero Component
 */
?>
<section class=\"hero\">
    <div class=\"hero-content\">
        <span class=\"hero-label\"><?= htmlspecialchars(\$data['role']) ?></span>
        <h1><?= htmlspecialchars(\$data['hero_headline']) ?></h1>
        <p><?= htmlspecialchars(\$data['about_intro'] ?: \$data['hero_subheadline']) ?></p>
        <div class=\"hero-btns\">
            <a href=\"#work\" class=\"btn-primary\"><?= htmlspecialchars(\$data['hero_cta']) ?></a>
            <a href=\"#contact\" class=\"btn-secondary\"><?= htmlspecialchars(\$data['hero_cta_secondary']) ?></a>
        </div>
    </div>
    <div class=\"hero-image\">
        <img src=\"<?= htmlspecialchars(\$data['profile_image']) ?>\" alt=\"<?= htmlspecialchars(\$data['name']) ?>\">
    </div>
</section>";
}

function detectAndCreateProjects($html, $class) {
    return "<?php
/**
 * Projects Component
 */
?>
<section id=\"work\" class=\"section\">
    <h2 class=\"section-title\"><?= htmlspecialchars(\$data['projects_title'] ?? 'Featured Projects') ?></h2>
    <div class=\"projects-grid\">
        <?php foreach (\$data['projects'] as \$project): ?>
        <div class=\"project-card\">
            <img src=\"<?= htmlspecialchars(\$project['image']) ?>\" alt=\"<?= htmlspecialchars(\$project['title']) ?>\">
            <div class=\"project-info\">
                <h3><?= htmlspecialchars(\$project['title']) ?></h3>
                <p><?= htmlspecialchars(\$project['description']) ?></p>
                <?php if (!empty(\$project['technologies'])): ?>
                <div class=\"project-tech\">
                    <?php foreach (\$project['technologies'] as \$tech): ?>
                    <span class=\"tech-tag\"><?= htmlspecialchars(\$tech) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>";
}

function detectAndCreateServices($html, $class) {
    return "<?php
/**
 * Services Component
 */
if (!empty(\$data['services'])): ?>
<section id=\"services\" class=\"section\">
    <h2 class=\"section-title\"><?= htmlspecialchars(\$data['services_title'] ?? 'Services') ?></h2>
    <div class=\"services-grid\">
        <?php foreach (\$data['services'] as \$service): ?>
        <div class=\"service-card\">
            <div class=\"service-icon\">
                <i data-lucide=\"<?= htmlspecialchars(\$service['icon'] ?? 'zap') ?>\"></i>
            </div>
            <h3><?= htmlspecialchars(\$service['title'] ?? '') ?></h3>
            <p><?= htmlspecialchars(\$service['description'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>";
}

function detectAndCreateAbout($html, $class) {
    return "<?php
/**
 * About Component
 */
?>
<section id=\"about\" class=\"section about\">
    <h2 class=\"section-title\"><?= htmlspecialchars(\$data['about_title'] ?? 'About Me') ?></h2>
    <div class=\"about-content\">
        <div class=\"about-image\">
            <img src=\"<?= htmlspecialchars(\$data['profile_image']) ?>\" alt=\"<?= htmlspecialchars(\$data['name']) ?>\">
        </div>
        <div class=\"about-text\">
            <p><?= htmlspecialchars(\$data['about_content']) ?></p>
            <div class=\"skills-list\">
                <?php foreach (\$data['skills'] as \$skill): ?>
                <span class=\"skill-tag\"><?= htmlspecialchars(\$skill['name']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>";
}

function detectAndCreateSkills($html, $class) {
    return "<?php
/**
 * Skills Component (Standalone)
 */
?>
<section class=\"section skills\">
    <h2 class=\"section-title\"><?= htmlspecialchars(\$data['skills_title'] ?? 'Skills') ?></h2>
    <div class=\"skills-grid\">
        <?php foreach (\$data['skills'] as \$skill): ?>
        <span class=\"skill-tag\"><?= htmlspecialchars(\$skill['name']) ?></span>
        <?php endforeach; ?>
    </div>
</section>";
}

function detectAndCreateTestimonials($html, $class) {
    return "<?php
/**
 * Testimonials Component
 */
if (!empty(\$data['testimonials'])): ?>
<section class=\"section testimonials\">
    <h2 class=\"section-title\"><?= htmlspecialchars(\$data['testimonials_title'] ?? 'Testimonials') ?></h2>
    <div class=\"testimonials-grid\">
        <?php foreach (\$data['testimonials'] as \$testimonial): ?>
        <div class=\"testimonial-card\">
            <p class=\"testimonial-quote\">\"<?= htmlspecialchars(\$testimonial['quote'] ?? '') ?>\"</p>
            <div class=\"testimonial-author\">
                <strong><?= htmlspecialchars(\$testimonial['author'] ?? '') ?></strong>
                <span><?= htmlspecialchars(\$testimonial['role'] ?? '') ?> at <?= htmlspecialchars(\$testimonial['company'] ?? '') ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>";
}

function detectAndCreateContact($html, $class) {
    return "<?php
/**
 * Contact Component
 */
?>
<section id=\"contact\" class=\"section contact\">
    <h2><?= htmlspecialchars(\$data['contact_title']) ?></h2>
    <p><?= htmlspecialchars(\$data['contact_text']) ?></p>
    <a href=\"mailto:<?= htmlspecialchars(\$data['email']) ?>\" class=\"contact-email\"><?= htmlspecialchars(\$data['email']) ?></a>
    
    <?php if (!empty(\$data['whatsapp'])): ?>
    <form id=\"contact-form\" class=\"portfolio-contact-form\">
        <div class=\"form-group\">
            <input type=\"text\" id=\"form-name\" placeholder=\"Your Name\" required>
        </div>
        <div class=\"form-group\">
            <input type=\"email\" id=\"form-email\" placeholder=\"Your Email\" required>
        </div>
        <div class=\"form-group\">
            <textarea id=\"form-message\" placeholder=\"Your Message\" rows=\"5\" required></textarea>
        </div>
        <button type=\"submit\" class=\"submit-btn\">Send Message</button>
    </form>
    <?php endif; ?>
</section>";
}

function detectAndCreateFooter($html, $class) {
    return "<?php
/**
 * Footer Component
 */
?>
<footer>
    <p>&copy; <?= \$data['copyright_year'] ?? date('Y') ?> <?= htmlspecialchars(\$data['name']) ?>. All rights reserved.</p>
    <div class=\"social-links\">
        <?php if (!empty(\$data['github']) && \$data['github'] !== '#'): ?>
        <a href=\"<?= htmlspecialchars(\$data['github']) ?>\" target=\"_blank\">GitHub</a>
        <?php endif; ?>
        <?php if (!empty(\$data['linkedin']) && \$data['linkedin'] !== '#'): ?>
        <a href=\"<?= htmlspecialchars(\$data['linkedin']) ?>\" target=\"_blank\">LinkedIn</a>
        <?php endif; ?>
        <?php if (!empty(\$data['twitter']) && \$data['twitter'] !== '#'): ?>
        <a href=\"<?= htmlspecialchars(\$data['twitter']) ?>\" target=\"_blank\">Twitter</a>
        <?php endif; ?>
    </div>
</footer>";
}
