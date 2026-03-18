<?php
/**
 * URL Content Scraper Service
 * Extracts content from URLs including social profiles, websites, and web pages
 */

class URLScraper {
    private $user_agent;
    private $timeout;
    
    public function __construct() {
        $this->user_agent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
        $this->timeout = 30;
    }
    
    /**
     * Scrape content from a URL
     */
    public function scrape($url) {
        $url = $this->normalizeURL($url);
        
        // Detect URL type and use appropriate scraper
        $type = $this->detectURLType($url);
        
        switch ($type) {
            case 'github':
                return $this->scrapeGitHub($url);
            case 'linkedin':
                return $this->scrapeLinkedIn($url);
            case 'twitter':
                return $this->scrapeTwitter($url);
            case 'dribbble':
                return $this->scrapeDribbble($url);
            case 'behance':
                return $this->scrapeBehance($url);
            default:
                return $this->scrapeGenericWebsite($url);
        }
    }
    
    /**
     * Normalize URL
     */
    private function normalizeURL($url) {
        $url = trim($url);
        
        // Add protocol if missing
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }
        
        return $url;
    }
    
    /**
     * Detect URL type
     */
    private function detectURLType($url) {
        $parsedUrl = parse_url(strtolower($url));
        $host = $parsedUrl['host'] ?? '';
        
        if (strpos($host, 'github.com') !== false) return 'github';
        if (strpos($host, 'linkedin.com') !== false) return 'linkedin';
        if (strpos($host, 'twitter.com') !== false || strpos($host, 'x.com') !== false) return 'twitter';
        if (strpos($host, 'dribbble.com') !== false) return 'dribbble';
        if (strpos($host, 'behance.net') !== false) return 'behance';
        
        return 'generic';
    }
    
    /**
     * Scrape GitHub profile using API
     */
    private function scrapeGitHub($url) {
        // Extract username from URL
        if (preg_match('/github\.com\/([a-zA-Z0-9\-]+)/i', $url, $matches)) {
            $username = $matches[1];
        } else {
            return $this->scrapeGenericWebsite($url);
        }
        
        $data = [
            'type' => 'github',
            'username' => $username,
            'url' => $url,
            'profile' => null,
            'repos' => [],
            'languages' => [],
            'raw_text' => ''
        ];
        
        // Fetch user profile via GitHub API
        $profile = $this->fetchJSON("https://api.github.com/users/{$username}");
        
        if ($profile && !isset($profile['message'])) {
            $data['profile'] = [
                'name' => $profile['name'] ?? $username,
                'bio' => $profile['bio'] ?? '',
                'company' => $profile['company'] ?? '',
                'location' => $profile['location'] ?? '',
                'blog' => $profile['blog'] ?? '',
                'email' => $profile['email'] ?? '',
                'followers' => $profile['followers'] ?? 0,
                'following' => $profile['following'] ?? 0,
                'public_repos' => $profile['public_repos'] ?? 0,
                'avatar_url' => $profile['avatar_url'] ?? ''
            ];
            
            $data['raw_text'] = "Name: {$data['profile']['name']}\n";
            $data['raw_text'] .= "Bio: {$data['profile']['bio']}\n";
            $data['raw_text'] .= "Company: {$data['profile']['company']}\n";
            $data['raw_text'] .= "Location: {$data['profile']['location']}\n";
            $data['raw_text'] .= "Public Repos: {$data['profile']['public_repos']}\n";
            $data['raw_text'] .= "Followers: {$data['profile']['followers']}\n";
        }
        
        // Fetch user repos
        $repos = $this->fetchJSON("https://api.github.com/users/{$username}/repos?sort=stars&per_page=10");
        
        if ($repos && is_array($repos)) {
            $languages = [];
            foreach ($repos as $repo) {
                if (!$repo['fork']) {
                    $data['repos'][] = [
                        'name' => $repo['name'],
                        'description' => $repo['description'] ?? '',
                        'language' => $repo['language'] ?? '',
                        'stars' => $repo['stargazers_count'] ?? 0,
                        'url' => $repo['html_url']
                    ];
                    
                    if (!empty($repo['language'])) {
                        $languages[$repo['language']] = ($languages[$repo['language']] ?? 0) + 1;
                    }
                    
                    $data['raw_text'] .= "Project: {$repo['name']} - {$repo['description']} ({$repo['language']})\n";
                }
            }
            
            arsort($languages);
            $data['languages'] = array_keys($languages);
        }
        
        return $data;
    }
    
    /**
     * Scrape LinkedIn profile (public info only)
     */
    private function scrapeLinkedIn($url) {
        // LinkedIn requires authentication for most data
        // We extract what we can from public profile page or URL structure
        
        $data = [
            'type' => 'linkedin',
            'url' => $url,
            'username' => '',
            'raw_text' => ''
        ];
        
        // Extract username from URL
        if (preg_match('/linkedin\.com\/in\/([a-zA-Z0-9\-]+)/i', $url, $matches)) {
            $data['username'] = $matches[1];
        }
        
        // Try to fetch public page
        $html = $this->fetchHTML($url);
        
        if ($html) {
            // Extract meta information
            preg_match('/<title>([^<]+)<\/title>/i', $html, $title_match);
            preg_match('/<meta\s+name="description"\s+content="([^"]+)"/i', $html, $desc_match);
            
            if (!empty($title_match[1])) {
                // LinkedIn title format: "Name - Title | LinkedIn"
                $title = html_entity_decode($title_match[1]);
                $title = preg_replace('/\s*\|?\s*LinkedIn\s*$/', '', $title);
                $data['raw_text'] .= "LinkedIn Profile: $title\n";
            }
            
            if (!empty($desc_match[1])) {
                $desc = html_entity_decode($desc_match[1]);
                $data['raw_text'] .= "Summary: $desc\n";
            }
            
            // Extract structured data if available
            if (preg_match('/<script type="application\/ld\+json">(.+?)<\/script>/s', $html, $json_match)) {
                $ld_json = json_decode($json_match[1], true);
                if ($ld_json) {
                    $data['structured'] = $ld_json;
                }
            }
        }
        
        $data['raw_text'] .= "LinkedIn URL: $url\n";
        $data['note'] = "Limited data available from LinkedIn public profiles. For better results, please provide your LinkedIn data export or copy/paste your profile text.";
        
        return $data;
    }
    
    /**
     * Scrape Twitter/X profile
     */
    private function scrapeTwitter($url) {
        $data = [
            'type' => 'twitter',
            'url' => $url,
            'username' => '',
            'raw_text' => ''
        ];
        
        // Extract username
        if (preg_match('/(?:twitter\.com|x\.com)\/([a-zA-Z0-9_]+)/i', $url, $matches)) {
            $data['username'] = $matches[1];
        }
        
        // Twitter requires authentication for API access
        // Try to get public page meta info
        $html = $this->fetchHTML($url);
        
        if ($html) {
            preg_match('/<title>([^<]+)<\/title>/i', $html, $title_match);
            preg_match('/<meta\s+property="og:description"\s+content="([^"]+)"/i', $html, $desc_match);
            
            if (!empty($title_match[1])) {
                $data['raw_text'] .= "Twitter Profile: " . html_entity_decode($title_match[1]) . "\n";
            }
            
            if (!empty($desc_match[1])) {
                $data['raw_text'] .= "Bio: " . html_entity_decode($desc_match[1]) . "\n";
            }
        }
        
        $data['raw_text'] .= "Twitter URL: $url\n";
        
        return $data;
    }
    
    /**
     * Scrape Dribbble profile
     */
    private function scrapeDribbble($url) {
        $data = [
            'type' => 'dribbble',
            'url' => $url,
            'username' => '',
            'shots' => [],
            'raw_text' => ''
        ];
        
        // Extract username
        if (preg_match('/dribbble\.com\/([a-zA-Z0-9_\-]+)/i', $url, $matches)) {
            $data['username'] = $matches[1];
        }
        
        $html = $this->fetchHTML($url);
        
        if ($html) {
            preg_match('/<title>([^<]+)<\/title>/i', $html, $title_match);
            preg_match('/<meta\s+name="description"\s+content="([^"]+)"/i', $html, $desc_match);
            
            if (!empty($title_match[1])) {
                $data['raw_text'] .= "Dribbble Profile: " . html_entity_decode($title_match[1]) . "\n";
            }
            
            if (!empty($desc_match[1])) {
                $data['raw_text'] .= "About: " . html_entity_decode($desc_match[1]) . "\n";
            }
            
            // Extract shot images
            preg_match_all('/data-src="([^"]+)"/i', $html, $shot_matches);
            if (!empty($shot_matches[1])) {
                $data['shots'] = array_slice(array_unique($shot_matches[1]), 0, 6);
            }
        }
        
        $data['raw_text'] .= "Dribbble URL: $url\n";
        
        return $data;
    }
    
    /**
     * Scrape Behance profile
     */
    private function scrapeBehance($url) {
        $data = [
            'type' => 'behance',
            'url' => $url,
            'username' => '',
            'projects' => [],
            'raw_text' => ''
        ];
        
        if (preg_match('/behance\.net\/([a-zA-Z0-9_\-]+)/i', $url, $matches)) {
            $data['username'] = $matches[1];
        }
        
        $html = $this->fetchHTML($url);
        
        if ($html) {
            preg_match('/<title>([^<]+)<\/title>/i', $html, $title_match);
            preg_match('/<meta\s+name="description"\s+content="([^"]+)"/i', $html, $desc_match);
            
            if (!empty($title_match[1])) {
                $data['raw_text'] .= "Behance Profile: " . html_entity_decode($title_match[1]) . "\n";
            }
            
            if (!empty($desc_match[1])) {
                $data['raw_text'] .= "About: " . html_entity_decode($desc_match[1]) . "\n";
            }
        }
        
        $data['raw_text'] .= "Behance URL: $url\n";
        
        return $data;
    }
    
    /**
     * Scrape generic website
     */
    private function scrapeGenericWebsite($url) {
        $data = [
            'type' => 'website',
            'url' => $url,
            'title' => '',
            'description' => '',
            'content' => '',
            'images' => [],
            'links' => [],
            'raw_text' => ''
        ];
        
        $html = $this->fetchHTML($url);
        
        if (!$html) {
            return $data;
        }
        
        // Extract title
        if (preg_match('/<title>([^<]+)<\/title>/i', $html, $matches)) {
            $data['title'] = trim(html_entity_decode($matches[1]));
        }
        
        // Extract meta description
        if (preg_match('/<meta\s+(?:name|property)="(?:description|og:description)"\s+content="([^"]+)"/i', $html, $matches)) {
            $data['description'] = trim(html_entity_decode($matches[1]));
        }
        
        // Extract Open Graph data
        $og_data = [];
        preg_match_all('/<meta\s+property="og:([^"]+)"\s+content="([^"]+)"/i', $html, $og_matches, PREG_SET_ORDER);
        foreach ($og_matches as $match) {
            $og_data[$match[1]] = html_entity_decode($match[2]);
        }
        $data['og'] = $og_data;
        
        // Extract main content text
        $content = $html;
        
        // Remove script and style
        $content = preg_replace('/<script[^>]*>.*?<\/script>/is', '', $content);
        $content = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $content);
        $content = preg_replace('/<nav[^>]*>.*?<\/nav>/is', '', $content);
        $content = preg_replace('/<footer[^>]*>.*?<\/footer>/is', '', $content);
        $content = preg_replace('/<header[^>]*>.*?<\/header>/is', '', $content);
        
        // Get text content
        $content = strip_tags($content);
        $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $content = preg_replace('/\s+/', ' ', $content);
        $content = trim($content);
        
        $data['content'] = substr($content, 0, 5000); // Limit length
        
        // Extract images
        preg_match_all('/<img[^>]+src="([^"]+)"[^>]*>/i', $html, $img_matches);
        $data['images'] = array_slice(array_unique($img_matches[1]), 0, 10);
        
        // Build raw text for AI
        $data['raw_text'] = "Website: {$data['title']}\n";
        $data['raw_text'] .= "URL: {$url}\n";
        $data['raw_text'] .= "Description: {$data['description']}\n\n";
        $data['raw_text'] .= "Content:\n{$data['content']}\n";
        
        return $data;
    }
    
    /**
     * Fetch HTML content from URL
     */
    private function fetchHTML($url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, $this->user_agent);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language: en-US,en;q=0.5'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code === 200) {
            return $response;
        }
        
        return null;
    }
    
    /**
     * Fetch JSON from URL
     */
    private function fetchJSON($url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, $this->user_agent);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code === 200) {
            return json_decode($response, true);
        }
        
        return null;
    }
    
    /**
     * Scrape multiple URLs
     */
    public function scrapeMultiple($urls) {
        $results = [];
        
        foreach ($urls as $url) {
            if (!empty(trim($url))) {
                $results[] = $this->scrape($url);
            }
        }
        
        return $results;
    }
    
    /**
     * Combine scraped data into unified format
     */
    public function combineScrapedData($scraped_results) {
        $combined = [
            'profile' => [],
            'projects' => [],
            'skills' => [],
            'links' => [],
            'raw_text' => ''
        ];
        
        foreach ($scraped_results as $result) {
            // Add to raw text
            $combined['raw_text'] .= $result['raw_text'] . "\n\n";
            
            // Store profile link
            $combined['links'][$result['type']] = $result['url'];
            
            // Extract profile info
            if ($result['type'] === 'github' && isset($result['profile'])) {
                $combined['profile']['name'] = $result['profile']['name'] ?? $combined['profile']['name'] ?? '';
                $combined['profile']['bio'] = $result['profile']['bio'] ?? $combined['profile']['bio'] ?? '';
                $combined['profile']['location'] = $result['profile']['location'] ?? '';
                $combined['profile']['avatar'] = $result['profile']['avatar_url'] ?? '';
                
                // Add repos as projects
                foreach ($result['repos'] ?? [] as $repo) {
                    $combined['projects'][] = [
                        'title' => $repo['name'],
                        'description' => $repo['description'],
                        'tech' => $repo['language'],
                        'url' => $repo['url'],
                        'source' => 'github'
                    ];
                }
                
                // Add languages as skills
                $combined['skills'] = array_merge($combined['skills'], $result['languages'] ?? []);
            }
            
            if ($result['type'] === 'dribbble' && !empty($result['shots'])) {
                foreach ($result['shots'] as $shot) {
                    $combined['projects'][] = [
                        'title' => 'Design Work',
                        'image_url' => $shot,
                        'source' => 'dribbble'
                    ];
                }
            }
        }
        
        // Remove duplicates
        $combined['skills'] = array_unique($combined['skills']);
        
        return $combined;
    }
}
