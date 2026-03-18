<?php
/**
 * Test AI Portfolio Generation
 * This page tests the complete portfolio generation flow
 */

require_once 'db_connect.php';
require_once 'services/ai_content_generator.php';
require_once 'services/ai_image_generator.php';
require_once 'services/document_parser.php';
require_once 'services/url_scraper.php';
require_once 'services/template_renderer.php';

echo "<h1>AI Portfolio Generator Test</h1>";
echo "<pre style='background:#1a1a1a; color:#fff; padding:20px; border-radius:8px;'>";

// Test 1: Check API Key
echo "\n<strong>1. Checking Gemini API Key...</strong>\n";
try {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'gemini_api_key'");
    $stmt->execute();
    $api_key = $stmt->fetchColumn();
    
    if ($api_key && strlen($api_key) > 10) {
        echo "✓ API Key configured (ends with: ..." . substr($api_key, -8) . ")\n";
    } else {
        echo "✗ API Key not configured. Please set it in admin settings.\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test 2: Test Document Parser
echo "\n<strong>2. Testing Document Parser...</strong>\n";
try {
    $parser = new DocumentParser();
    echo "✓ DocumentParser initialized successfully\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test 3: Test URL Scraper
echo "\n<strong>3. Testing URL Scraper...</strong>\n";
try {
    $scraper = new URLScraper();
    echo "✓ URLScraper initialized successfully\n";
    
    // Test GitHub scraping
    echo "  Testing GitHub API...\n";
    $github_data = $scraper->scrape("https://github.com/torvalds");
    if ($github_data && isset($github_data['profile'])) {
        echo "  ✓ GitHub scraping works (got profile: {$github_data['profile']['name']})\n";
    } else {
        echo "  ⚠ GitHub scraping returned no data\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test 4: Test AI Content Generator
echo "\n<strong>4. Testing AI Content Generator...</strong>\n";
try {
    $contentGen = new AIContentGenerator($pdo);
    echo "✓ AIContentGenerator initialized successfully\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test 5: Test AI Image Generator
echo "\n<strong>5. Testing AI Image Generator...</strong>\n";
try {
    $imageGen = new AIImageGenerator($pdo);
    echo "✓ AIImageGenerator initialized successfully\n";
    
    // Check upload directory
    $upload_dir = __DIR__ . '/uploads/generated/';
    if (is_dir($upload_dir) && is_writable($upload_dir)) {
        echo "  ✓ Upload directory exists and is writable\n";
    } else {
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
            echo "  ✓ Created upload directory\n";
        } else {
            echo "  ⚠ Upload directory not writable\n";
        }
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test 6: Test Template Renderer
echo "\n<strong>6. Testing Template Renderer...</strong>\n";
try {
    $renderer = new TemplateRenderer();
    echo "✓ TemplateRenderer initialized successfully\n";
    
    // Check template files
    $template_dir = __DIR__ . '/templates/';
    $templates = glob($template_dir . '*.html');
    echo "  Found " . count($templates) . " template files\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test 7: Test Database Tables
echo "\n<strong>7. Checking Database Tables...</strong>\n";
$required_tables = ['users', 'portfolios', 'templates', 'settings'];
foreach ($required_tables as $table) {
    try {
        $stmt = $pdo->query("SELECT 1 FROM $table LIMIT 1");
        echo "✓ Table '$table' exists\n";
    } catch (Exception $e) {
        echo "✗ Table '$table' missing\n";
    }
}

// Check for content_json column
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'content_json'");
    if ($stmt->rowCount() > 0) {
        echo "✓ Column 'content_json' exists in portfolios table\n";
    } else {
        echo "⚠ Column 'content_json' missing - run migrate_enhanced.php\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking column: " . $e->getMessage() . "\n";
}

echo "\n</pre>";

// Quick Test Form
echo "
<h2>Quick Test</h2>
<form method='post' style='max-width: 600px; padding: 20px; background: #f5f5f5; border-radius: 8px;'>
    <p><strong>Test AI Content Generation</strong></p>
    <label>Name:</label><br>
    <input type='text' name='name' value='John Developer' style='width:100%; padding:8px; margin:5px 0 15px;'><br>
    
    <label>Bio:</label><br>
    <textarea name='bio' rows='4' style='width:100%; padding:8px; margin:5px 0 15px;'>I'm a full-stack developer with 5 years of experience in React, Node.js, and Python. I specialize in building scalable web applications and have worked with startups and enterprise companies.</textarea><br>
    
    <label>GitHub URL (optional):</label><br>
    <input type='url' name='github' placeholder='https://github.com/username' style='width:100%; padding:8px; margin:5px 0 15px;'><br>
    
    <button type='submit' name='test_generate' style='background:#6366f1; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;'>Test Generation</button>
</form>
";

// Handle test form submission
if (isset($_POST['test_generate'])) {
    echo "<h3>Test Results</h3>";
    echo "<pre style='background:#1a1a1a; color:#fff; padding:20px; border-radius:8px; overflow:auto;'>";
    
    try {
        $contentGen = new AIContentGenerator($pdo);
        
        $input_data = [
            'name' => $_POST['name'] ?? 'Test User',
            'bio' => $_POST['bio'] ?? 'A professional developer',
            'document_text' => '',
            'scraped_content' => '',
            'links' => [],
            'extra_info' => ''
        ];
        
        // Scrape GitHub if provided
        if (!empty($_POST['github'])) {
            $scraper = new URLScraper();
            $github_data = $scraper->scrape($_POST['github']);
            if ($github_data && isset($github_data['raw_text'])) {
                $input_data['scraped_content'] = $github_data['raw_text'];
                $input_data['links']['github'] = $_POST['github'];
            }
        }
        
        echo "Generating portfolio content...\n";
        $result = $contentGen->generatePortfolioContent($input_data);
        
        echo "\n<strong>Generated Content:</strong>\n";
        echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        echo "Stack trace:\n" . $e->getTraceAsString();
    }
    
    echo "</pre>";
}

echo "
<h2>Useful Links</h2>
<ul>
    <li><a href='migrate_enhanced.php'>Run Database Migration</a></li>
    <li><a href='create_portfolio.php'>Go to Portfolio Creator</a></li>
    <li><a href='user_dashboard.php'>Go to Dashboard</a></li>
    <li><a href='admin_dashboard.php'>Admin Dashboard (set API keys)</a></li>
</ul>
";
