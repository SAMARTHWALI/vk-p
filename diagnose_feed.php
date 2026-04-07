<?php
// diagnose_feed.php
require_once __DIR__ . '/api/config/database.php';

echo "<h1>Feed Diagnostic Tool - Final Check</h1>";

try {
    // 1. Check Categories & Article Counts
    echo "<h2>1. Category Status</h2>";
    // Check specifically for Literature category (ID 3 or slug 'literature'/'kannada-literature')
    $stmt = $pdo->query("
        SELECT c.id, c.category_name, c.slug, COUNT(a.id) as article_count 
        FROM categories c 
        LEFT JOIN articles a ON c.id = a.category_id 
        GROUP BY c.id
    ");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Slug</th><th>Article Count</th></tr>";
    foreach ($categories as $cat) {
        // Highlight Literature
        $isLit = (stripos($cat['category_name'], 'Literature') !== false);
        $style = $isLit ? "style='background-color: #d4edda; font-weight: bold;'" : "";
        echo "<tr $style>";
        echo "<td>{$cat['id']}</td>";
        echo "<td>{$cat['category_name']}</td>";
        echo "<td>{$cat['slug']}</td>";
        echo "<td>{$cat['article_count']}</td>";
        echo "</tr>";
    }
    echo "</table>";

    // 2. List Articles in Literature Category
    echo "<h2>2. Literature Articles (Detailed)</h2>";
    // Find ID of Literature category
    $litCatId = null;
    foreach ($categories as $cat) {
        if (stripos($cat['category_name'], 'Literature') !== false) {
            $litCatId = $cat['id'];
            break;
        }
    }

    if ($litCatId) {
        $stmt = $pdo->prepare("SELECT id, title, slug, status, featured_image FROM articles WHERE category_id = ?");
        $stmt->execute([$litCatId]);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($articles) > 0) {
            echo "<table border='1' cellspacing='0' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Title</th><th>Status</th><th>Image Check</th></tr>";
            foreach ($articles as $a) {
                echo "<tr>";
                echo "<td>{$a['id']}</td>";
                echo "<td>{$a['title']}</td>";
                echo "<td>{$a['status']}</td>";
                
                $localPath = __DIR__ . '/' . $a['featured_image'];
                if (file_exists($localPath)) {
                     echo "<td style='color:green'>✓ OK</td>";
                } else {
                     echo "<td style='color:red'>✗ Missing: {$a['featured_image']}</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color:red'>Category exists (ID: $litCatId) but has NO articles.</p>";
        }
    } else {
        echo "<p style='color:red'>Literature category NOT found.</p>";
    }

    // 3. Image URL Logic Check
    echo "<h2>3. Image URL Generation Check</h2>";
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']); 
    // diagnose_feed.php is in root, so base is just the dir
    $basePath = $scriptDir; 
    // Remove if root is simply /
    if ($basePath == '/' || $basePath == '\\') $basePath = '';
    
    $baseUrl = "$protocol://$host$basePath/";
    echo "<p><strong>Calculated Base URL:</strong> $baseUrl</p>";
    
    if ($litCatId) {
        $stmt = $pdo->prepare("SELECT title, featured_image FROM articles WHERE category_id = ? LIMIT 1");
        $stmt->execute([$litCatId]);
        $a = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($a) {
            echo "<p><strong>Sample Article:</strong> {$a['title']}</p>";
            echo "<p><strong>DB Image Path:</strong> {$a['featured_image']}</p>";
            
            $fullUrl = $baseUrl . ltrim($a['featured_image'], '/');
            echo "<p><strong>Generated Full URL:</strong> <a href='$fullUrl' target='_blank'>$fullUrl</a></p>";
            echo "<img src='$fullUrl' style='width:200px; border:1px solid red;' alt='If you see this, image works'>";
        }
    }
