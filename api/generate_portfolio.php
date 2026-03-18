<?php
/**
 * Portfolio Generation API
 * Accepts documents, text, links and generates a complete portfolio with AI
 */

// Mark this as an API request
define('API_REQUEST', true);

// Increase execution time for long AI tasks
set_time_limit(300); // 5 minutes
ini_set('memory_limit', '512M');
ignore_user_abort(true);

// Suppress errors from being output (they corrupt JSON)
error_reporting(0);
ini_set('display_errors', 0);

// Set JSON header first
header('Content-Type: application/json');

// Start output buffering to catch any stray output
ob_start();

// Don't start session again if already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../services/document_parser.php';
require_once __DIR__ . '/../services/url_scraper.php';
require_once __DIR__ . '/../services/ai_content_generator.php';
require_once __DIR__ . '/../services/ai_image_generator.php';

class PortfolioGenerator {
    private $pdo;
    private $documentParser;
    private $urlScraper;
    private $contentGenerator;
    private $imageGenerator;
    private $user_id;
    
    public function __construct($pdo, $user_id) {
        $this->pdo = $pdo;
        $this->user_id = $user_id;
        $this->documentParser = new DocumentParser();
        $this->urlScraper = new URLScraper();
        $this->contentGenerator = new AIContentGenerator($pdo);
        $this->imageGenerator = new AIImageGenerator($pdo);
    }
    
    /**
     * Main generation function - handles all input types
     */
    public function generate($data) {
        $progress = [];
        
        try {
            // Step 1: Collect all input data
            $progress[] = ['step' => 'collecting', 'status' => 'Processing your input...'];
            $collected_data = $this->collectInputData($data);
            
            // Step 2: Generate AI content
            $progress[] = ['step' => 'generating', 'status' => 'Creating your portfolio content...'];
            $portfolio_content = $this->contentGenerator->generatePortfolioContent($collected_data);
            
            // Step 3: Generate AI images
            $progress[] = ['step' => 'images', 'status' => 'Generating custom images...'];
            $images = $this->generateAllImages($portfolio_content);
            
            // Step 4: Save portfolio to database
            $progress[] = ['step' => 'saving', 'status' => 'Saving your portfolio...'];
            $portfolio_id = $this->savePortfolio($portfolio_content, $images, $data['template_name'] ?? 'minimalist');
            
            return [
                'success' => true,
                'portfolio_id' => $portfolio_id,
                'content' => $portfolio_content,
                'images' => $images,
                'progress' => $progress,
                'redirect' => 'editor.php?id=' . $portfolio_id
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'progress' => $progress
            ];
        }
    }
    
    /**
     * Collect and process all input data
     */
    private function collectInputData($data) {
        $collected = [
            'name' => $data['name'] ?? $_SESSION['user_name'] ?? 'Professional',
            'portfolio_name' => $data['portfolio_name'] ?? '',
            'email' => $data['email'] ?? $_SESSION['user_email'] ?? '',
            'phone' => $data['phone_call'] ?? $data['phone'] ?? '',
            'whatsapp' => $data['whatsapp'] ?? '',
            'phone_call' => $data['phone_call'] ?? '',
            'location' => $data['location'] ?? '',
            'skills' => $data['skills'] ?? '',
            'services' => $data['services'] ?? '',
            'bio' => $data['bio'] ?? '',
            'document_text' => '',
            'scraped_content' => '',
            'links' => [],
            'extra_info' => $data['extra_info'] ?? '',
            'logo_url' => ''
        ];
        
        // Handle Logo Upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../uploads/generated/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $file_ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $file_name = 'logo_' . $this->user_id . '_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_path)) {
                $collected['logo_url'] = 'uploads/generated/' . $file_name;
            }
        }
        
        // Process uploaded documents
        if (!empty($_FILES['document'])) {
            $collected['document_text'] = $this->processDocuments($_FILES);
        }
        
        // Process provided URLs
        if (!empty($data['urls'])) {
            $urls = is_array($data['urls']) ? $data['urls'] : explode("\n", $data['urls']);
            $scraped = $this->processUrls($urls);
            $collected['scraped_content'] = $scraped['content'];
            $collected['links'] = array_merge($collected['links'], $scraped['links']);
        }
        
        // Add social links
        if (!empty($data['github'])) {
            $collected['links']['github'] = $data['github'];
            $github_data = $this->urlScraper->scrape($data['github']);
            if ($github_data && isset($github_data['raw_text'])) {
                $collected['scraped_content'] .= "\n\nGITHUB PROFILE:\n" . $github_data['raw_text'];
            }
        }
        
        if (!empty($data['linkedin'])) {
            $collected['links']['linkedin'] = $data['linkedin'];
        }
        
        if (!empty($data['twitter'])) {
            $collected['links']['twitter'] = $data['twitter'];
        }
        
        if (!empty($data['website'])) {
            $collected['links']['website'] = $data['website'];
            $site_data = $this->urlScraper->scrape($data['website']);
            if ($site_data && isset($site_data['content'])) {
                $collected['scraped_content'] .= "\n\nPERSONAL WEBSITE:\n" . ($site_data['content'] ?? '');
            }
        }
        
        return $collected;
    }
    
    /**
     * Process uploaded documents
     */
    private function processDocuments($files) {
        $all_text = '';
        
        // Handle single file or array of files
        $file_array = [];
        
        if (isset($files['document'])) {
            if (is_array($files['document']['name'])) {
                // Multiple files
                for ($i = 0; $i < count($files['document']['name']); $i++) {
                    if ($files['document']['error'][$i] === UPLOAD_ERR_OK) {
                        $file_array[] = [
                            'name' => $files['document']['name'][$i],
                            'type' => $files['document']['type'][$i],
                            'tmp_name' => $files['document']['tmp_name'][$i],
                            'error' => $files['document']['error'][$i],
                            'size' => $files['document']['size'][$i]
                        ];
                    }
                }
            } else {
                // Single file
                if ($files['document']['error'] === UPLOAD_ERR_OK) {
                    $file_array[] = $files['document'];
                }
            }
        }
        
        // Also check for 'cv' or 'resume' uploads
        foreach (['cv', 'resume', 'documents'] as $key) {
            if (isset($files[$key]) && $files[$key]['error'] === UPLOAD_ERR_OK) {
                $file_array[] = $files[$key];
            }
        }
        
        // Parse each document
        foreach ($file_array as $file) {
            try {
                $text = $this->documentParser->parseFile($file);
                if (!empty($text)) {
                    $all_text .= "\n\n--- Document: {$file['name']} ---\n" . $text;
                }
            } catch (Exception $e) {
                error_log("Document parse error: " . $e->getMessage());
            }
        }
        
        return trim($all_text);
    }
    
    /**
     * Process provided URLs
     */
    private function processUrls($urls) {
        $content = '';
        $links = [];
        
        foreach ($urls as $url) {
            $url = trim($url);
            if (empty($url)) continue;
            
            try {
                $scraped = $this->urlScraper->scrape($url);
                
                if ($scraped) {
                    // Detect link type
                    if (strpos($url, 'github.com') !== false) {
                        $links['github'] = $url;
                    } elseif (strpos($url, 'linkedin.com') !== false) {
                        $links['linkedin'] = $url;
                    } elseif (strpos($url, 'twitter.com') !== false || strpos($url, 'x.com') !== false) {
                        $links['twitter'] = $url;
                    } elseif (strpos($url, 'dribbble.com') !== false) {
                        $links['dribbble'] = $url;
                    } elseif (strpos($url, 'behance.net') !== false) {
                        $links['behance'] = $url;
                    } else {
                        $links['website'] = $url;
                    }
                    
                    // Add scraped content
                    if (isset($scraped['raw_text']) && !empty($scraped['raw_text'])) {
                        $content .= "\n\n--- From: {$url} ---\n" . $scraped['raw_text'];
                    } elseif (isset($scraped['content'])) {
                        $content .= "\n\n--- From: {$url} ---\n" . $scraped['content'];
                    }
                }
            } catch (Exception $e) {
                error_log("URL scrape error for {$url}: " . $e->getMessage());
            }
        }
        
        return [
            'content' => trim($content),
            'links' => $links
        ];
    }
    
    /**
     * Generate all required images for the portfolio
     * Optimized to prevent timeouts by limiting AI generations
     */
    private function generateAllImages($content) {
        $images = [];
        
        // 1. Generate CRITICAL image: Hero Background
        if (isset($content['hero']['background_image_prompt'])) {
            $result = $this->imageGenerator->generateImage(
                $content['hero']['background_image_prompt'],
                'abstract',
                '1920x1080'
            );
            $images['hero_background'] = $result;
        }
        
        // 2. Generate CRITICAL image: Profile Image
        if (isset($content['about']['profile_image_prompt'])) {
            $result = $this->imageGenerator->generateImage(
                $content['about']['profile_image_prompt'],
                'modern',
                '600x600'
            );
            $images['profile'] = $result;
        }
        
        // 3. Generate ONLY 2 Project Images (AI), use Unsplash/Placeholders for others
        // This significantly reduces API calls and total time
        if (isset($content['projects']) && is_array($content['projects'])) {
            $images['projects'] = [];
            foreach ($content['projects'] as $index => $project) {
                if (isset($project['image_prompt'])) {
                    // Only generate first 2 projects with AI, rest with Unsplash (much faster)
                    if ($index < 2) {
                        $result = $this->imageGenerator->generateImage(
                            $project['image_prompt'],
                            'tech',
                            '800x600'
                        );
                    } else {
                        // Use Unsplash direct search for speed
                        $result = [
                            'success' => true,
                            'url' => 'https://source.unsplash.com/800x600/?' . urlencode($project['title'] ?? 'project'),
                            'method' => 'unsplash_direct'
                        ];
                    }
                    $images['projects'][$index] = $result;
                }
            }
        }
        
        // 4. Use simple icons/placeholders for services
        if (isset($content['services']) && is_array($content['services'])) {
            $images['services'] = [];
            foreach ($content['services'] as $index => $service) {
                $images['services'][$index] = [
                    'success' => true,
                    'url' => 'https://via.placeholder.com/400x400/1a1a2e/6366f1?text=' . urlencode($service['title'] ?? 'service'),
                    'method' => 'placeholder'
                ];
            }
        }
        
        return $images;
    }
    
    /**
     * Save portfolio to database
     */
    private function savePortfolio($content, $images, $template_name) {
        // Prepare data for database
        $title = $content['hero']['headline'] ?? $content['meta']['tagline'] ?? 'My Portfolio';
        $description = $content['about']['intro'] ?? $content['hero']['subheadline'] ?? '';
        
        // Merge images into content
        $content['generated_images'] = $images;
        
        // Extract social links
        $github = $content['contact']['social_links']['github'] ?? '';
        $linkedin = $content['contact']['social_links']['linkedin'] ?? '';
        
        // JSON encode the full content
        $content_json = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        // Check if portfolio already exists for this user
        $stmt = $this->pdo->prepare("SELECT id FROM portfolios WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$this->user_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update existing portfolio
            $stmt = $this->pdo->prepare("
                UPDATE portfolios SET 
                    template_name = ?,
                    title = ?,
                    description = ?,
                    about_text = ?,
                    github = ?,
                    linkedin = ?,
                    content_json = ?,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute([
                $template_name,
                $title,
                $description,
                $content['about']['full_bio'] ?? $description,
                $github,
                $linkedin,
                $content_json,
                $existing['id'],
                $this->user_id
            ]);
            return $existing['id'];
        } else {
            // Create new portfolio
            $stmt = $this->pdo->prepare("
                INSERT INTO portfolios (
                    user_id, template_name, title, description, about_text, 
                    github, linkedin, content_json, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
            ");
            $stmt->execute([
                $this->user_id,
                $template_name,
                $title,
                $description,
                $content['about']['full_bio'] ?? $description,
                $github,
                $linkedin,
                $content_json
            ]);
            return $this->pdo->lastInsertId();
        }
    }
}

// Handle API request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check authentication
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'error' => 'Not authenticated']);
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    
    // Get POST data (JSON or form data)
    $data = [];
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    
    if (strpos($contentType, 'application/json') !== false) {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true) ?? [];
    } else {
        $data = $_POST;
    }
    
    // Generate portfolio
    try {
        $generator = new PortfolioGenerator($pdo, $user_id);
        $result = $generator->generate($data);
        
        // Clean any buffered output before sending JSON
        ob_end_clean();
        
        echo json_encode($result);
    } catch (Exception $e) {
        ob_end_clean();
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
    exit();
}

// Handle GET request (return API info)
ob_end_clean();
echo json_encode([
    'api' => 'Portfolio Generator',
    'version' => '2.0',
    'methods' => ['POST'],
    'parameters' => [
        'name' => 'User\'s name',
        'bio' => 'Short bio or introduction',
        'urls' => 'Array of URLs to scrape (GitHub, LinkedIn, personal website)',
        'github' => 'GitHub profile URL',
        'linkedin' => 'LinkedIn profile URL',
        'twitter' => 'Twitter/X profile URL',
        'website' => 'Personal website URL',
        'template_name' => 'Template to use (default: minimalist)',
        'extra_info' => 'Any additional information'
    ],
    'file_uploads' => [
        'document' => 'Resume/CV file (PDF, DOCX, TXT)',
        'cv' => 'Alternative field for CV upload'
    ]
]);
