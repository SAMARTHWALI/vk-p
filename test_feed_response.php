<?php
// test_feed_response.php
// Mock GET parameters
$_GET['user_id'] = 1; // Assuming user ID 1 exists
$_GET['page'] = 1;
$_GET['limit'] = 20;

// Capture output
ob_start();
require_once __DIR__ . '/api/articles/feed.php';
$json = ob_get_clean();

// Decode to check validity
$data = json_decode($json, true);

echo "<h1>API Response Debug</h1>";

if (json_last_error() !== JSON_ERROR_NONE) {
    echo "<h2 style='color:red'>INVALID JSON Returned</h2>";
    echo "<pre>" . htmlspecialchars($json) . "</pre>";
} else {
    echo "<h2 style='color:green'>Valid JSON Returned</h2>";
    echo "<p><strong>Status:</strong> " . ($data['status'] ?? 'Unknown') . "</p>";
    
    if (isset($data['data']['articles'])) {
        echo "<h3>Articles Found: " . count($data['data']['articles']) . "</h3>";
        
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Title</th><th>Category</th><th>Image URL</th><th>Content Preview</th></tr>";
        
        foreach ($data['data']['articles'] as $a) {
            // Check if it's one of our Literature articles
            $isLit = (stripos($a['category_name'] ?? '', 'Literature') !== false);
            $style = $isLit ? "style='background-color: #e6fffa'" : "";
            
            echo "<tr $style>";
            echo "<td>{$a['title']}</td>";
            echo "<td>{$a['category_name']}</td>";
            echo "<td><a href='{$a['featured_image']}' target='_blank'>Link</a><br><img src='{$a['featured_image']}' height='50'></td>";
            echo "<td>" . substr($a['content_preview'] ?? '', 0, 100) . "...</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<pre>" . print_r($data, true) . "</pre>";
    }
}
?>
