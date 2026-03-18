<?php
// Strict error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Prevent caching and allow iframe embedding
header('X-Frame-Options: SAMEORIGIN');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

require_once 'db_connect.php';
require_once 'services/template_renderer.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$template_name = isset($_GET['template']) ? $_GET['template'] : 'Minimalist';

// Default Data
$portfolio = [
    'full_name' => 'Portfolio User',
    'title' => 'Creative Professional',
    'description' => 'Welcome to my portfolio.',
    'about_text' => 'I am a passionate creator.',
    'email' => 'contact@example.com',
    'linkedin' => '#',
    'github' => '#',
    'profile_image' => '',
    'primary_color' => '#6366f1',
    'template_name' => 'Minimalist',
    'content_json' => ''
];

if ($id) {
    try {
        $stmt = $pdo->prepare("SELECT p.*, u.full_name, u.email FROM portfolios p LEFT JOIN users u ON p.user_id = u.id WHERE p.id = ?");
        $stmt->execute([$id]);
        $db_portfolio = $stmt->fetch();
        if ($db_portfolio) {
            $portfolio = array_merge($portfolio, $db_portfolio);
            $template_name = $portfolio['template_name'];
        }
    } catch (PDOException $e) {
        error_log("Database Error in template-demo: " . $e->getMessage());
    }
}

// Parse AI Content
$ai = !empty($portfolio['content_json']) ? json_decode($portfolio['content_json'], true) : null;

// Helper to get image from keyword
function getKeywordImage($kw) {
    $kw = urlencode($kw ?: 'tech');
    return "https://images.unsplash.com/photo-1?auto=format&fit=crop&q=80&w=800&sig=" . rand(1, 1000) . "&query=" . $kw;
}

// Generate Services HTML
$services_html = '';
if (!empty($ai['services'])) {
    foreach ($ai['services'] as $s) {
        $icon = str_replace('lucide-', '', $s['icon'] ?? 'zap');
        $services_html .= "
        <div class='service-card' style='padding: 30px; border-radius: 20px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);'>
            <i data-lucide='{$icon}' style='color: var(--primary); margin-bottom: 20px; width: 32px; height: 32px;'></i>
            <h3 style='margin-bottom: 10px; font-size: 1.25rem;'>".htmlspecialchars($s['title'])."</h3>
            <p style='color: #888; font-size: 0.9rem;'>".htmlspecialchars($s['description'])."</p>
        </div>";
    }
}

// Generate Projects HTML
$projects_html = '';
if (!empty($ai['projects'])) {
    foreach ($ai['projects'] as $p) {
        $img = "https://source.unsplash.com/featured/800x600?".urlencode($p['image_keyword']);
        // Use a more reliable unsplash placeholder if source is down
        $img = "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&q=80&w=800"; 
        
        $projects_html .= "
        <div class='project-card' style='border-radius: 24px; overflow: hidden; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); transition: 0.3s;'>
            <img src='{$img}' style='width: 100%; height: 250px; object-fit: cover;' alt='Project'>
            <div style='padding: 24px;'>
                <h3 style='margin-bottom: 8px;'>".htmlspecialchars($p['title'])."</h3>
                <p style='color: #666; font-size: 0.85rem;'>".htmlspecialchars($p['description'])."</p>
            </div>
        </div>";
    }
}

// 1. Fetch Template
$html = "";
try {
    $stmt = $pdo->prepare("SELECT * FROM templates WHERE name = ?");
    $stmt->execute([$template_name]);
    $db_template = $stmt->fetch();

    if ($db_template && isset($db_template['is_db_driven']) && $db_template['is_db_driven'] == 1) {
        $html = ($db_template['css_content'] ?? '') . 
                ($db_template['nav_html'] ?? '') . 
                ($db_template['hero_html'] ?? '') . 
                ($db_template['services_html'] ?? '') . 
                ($db_template['footer_html'] ?? '');
    }
} catch (PDOException $e) { }

if (empty($html)) {
    $file_map = [
        'Minimalist' => 'minimalist.html',
        'Modern Dark' => 'modern_dark.html',
        'Creative' => 'creative.html',
        'Professional' => 'professional.html',
        'Tech Terminal' => 'tech_terminal.html',
        'Bold Typography' => 'bold_typography.html',
        'Glassmorphism' => 'glassmorphism.html',
        'Editorial' => 'editorial.html',
        'Neo Brutalism' => 'neo_brutalism.html',
        'Luxury' => 'luxury.html',
        'Swiss' => 'swiss.html',
        'Cyberpunk' => 'cyberpunk.html',
        'Neumorphism' => 'neumorphism.html',
        'Vibrant Split' => 'vibrant_split.html',
        'Vertical' => 'vertical.html',
        'Bauhaus' => 'bauhaus.html',
        'Organic' => 'organic.html',
        'Newspaper' => 'newspaper.html',
        'Bento' => 'bento.html',
        'Parallax' => 'parallax.html',
        'Studio Pro' => 'studio_pro.html',
        'Gallery Grid' => 'gallery_grid.html',
        'Arch Minimal' => 'arch_minimal.html',
        'Vogue Editorial' => 'vogue_editorial.html',
        'Product Showcase' => 'product_showcase.html',
        'Graphic Abstract' => 'graphic_abstract.html',
        'Executive Suite' => 'executive_suite.html',
        'Bento Box' => 'bento_box.html',
        'Ultra Bold' => 'ultra_bold.html'
    ];

    $template_file = $file_map[$template_name] ?? 'minimalist.html';
    $template_path = 'templates/' . $template_file;

    if (file_exists($template_path)) {
        $html = file_get_contents($template_path);
    } else {
        $html = "<div style='padding:50px; text-align:center;'><h1>Template Error</h1><p>Template '$template_name' not found.</p></div>";
    }
}

// Replacement
$display_title = $ai['headline'] ?? $portfolio['title'];
$display_sub = $ai['subheadline'] ?? 'Professional Portfolio';
$display_bio = $ai['refined_bio'] ?? $portfolio['description'];

$placeholders = [
    '{{name}}' => htmlspecialchars($portfolio['full_name'] ?? 'User'),
    '{{bio}}' => nl2br(htmlspecialchars($display_bio)),
    '{{headline}}' => htmlspecialchars($display_title),
    '{{role}}' => htmlspecialchars($display_title),
    '{{subtitle}}' => htmlspecialchars($display_sub),
    '{{about_text}}' => nl2br(htmlspecialchars($portfolio['about_text'] ?? $display_bio)),
    '{{email}}' => htmlspecialchars($portfolio['email'] ?? ''),
    '{{linkedin}}' => htmlspecialchars($portfolio['linkedin'] ?? '#'),
    '{{github}}' => htmlspecialchars($portfolio['github'] ?? '#'),
    '{{profile_image}}' => !empty($portfolio['profile_image']) ? $portfolio['profile_image'] : 'https://ui-avatars.com/api/?name=User',
    '{{primary_color}}' => $portfolio['primary_color'] ?? '#6366f1',
    '{{services}}' => $services_html,
    '{{projects_grid}}' => $projects_html,
    '{{footer_note}}' => htmlspecialchars($ai['footer_note'] ?? 'Available for work.')
];

foreach ($placeholders as $key => $value) {
    $html = str_replace($key, $value, $html);
}

// If the template doesn't have sections, append them nicely
if (!strpos($html, '{{services}}') && !empty($services_html)) {
    $dynamic_html = "
    <section style='padding: 80px 5%; background: #000; color: #fff;'>
        <h2 style='text-align: center; margin-bottom: 50px; font-size: 2.5rem;'>Services</h2>
        <div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto;'>
            {$services_html}
        </div>
    </section>";
    $html .= $dynamic_html;
}

if (!strpos($html, '{{projects_grid}}') && !empty($projects_html)) {
    $dynamic_html = "
    <section style='padding: 80px 5%; background: #050505; color: #fff;'>
        <h2 style='text-align: center; margin-bottom: 50px; font-size: 2.5rem;'>Recent Work</h2>
        <div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px; max-width: 1400px; margin: 0 auto;'>
            {$projects_html}
        </div>
    </section>";
    $html .= $dynamic_html;
}

// Responsive Navbar Logic (Injecting if missing)
if (!strpos($html, '<nav') && !strpos($html, '.nav')) {
    $navbar = "
    <nav style='position: fixed; top: 0; left: 0; right: 0; padding: 20px 5%; background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); display: flex; justify-content: space-between; align-items: center; z-index: 1000; border-bottom: 1px solid rgba(255,255,255,0.1);'>
        <div style='font-weight: 800; font-size: 1.5rem;'>{{name}}</div>
        <div style='display: flex; gap: 30px; font-size: 0.9rem; font-weight: 600;'>
            <span>Work</span><span>Services</span><span>Contact</span>
        </div>
    </nav>";
    $html = $navbar . $html;
}

// Final Polish
$html = preg_replace('/\{\{.*?\}\}/', '', $html);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Space+Grotesk:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; background: #000; color: #fff; overflow-x: hidden; }
        img { max-width: 100%; height: auto; }
        
        /* Mobile Navbar Styling */
        @media (max-width: 768px) {
            nav { padding: 15px 20px !important; }
            nav div:last-child { display: none !important; }
            .service-card, .project-card { margin-bottom: 20px; }
            h1 { font-size: 2.5rem !important; }
        }
    </style>
</head>
<body>
    <?php echo $html; ?>
    <script>
        lucide.createIcons();
        // Simple mobile menu placeholder alert if clicked
        document.querySelectorAll('nav span').forEach(el => {
            el.style.cursor = 'pointer';
            el.onclick = () => alert('This is a preview navigation.');
        });
    </script>
</body>
</html><?php exit(); ?>