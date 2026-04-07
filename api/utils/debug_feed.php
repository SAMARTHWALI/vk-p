<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "DEBUGGING FEED...\n";
    
    // 1. Get a recent browser token
    $stmt = $pdo->query("SELECT browser_token FROM browser_users ORDER BY created_at DESC LIMIT 1");
    $token = $stmt->fetchColumn();
    
    if (!$token) {
        die("No browser users found. Register first.\n");
    }
    
    echo "Testing with Token: $token\n";
    
    // 2. Check Preferences
    $stmt = $pdo->prepare("SELECT category_id FROM user_category_preferences WHERE browser_token = ?");
    $stmt->execute([$token]);
    $prefs = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Preferences: " . implode(', ', $prefs) . "\n";
    
    if (empty($prefs)) {
        echo "No preferences found. Should show ALL latest.\n";
    }
    
    // 3. Run Feed Query logic (simplified from feed.php)
    if (!empty($prefs)) {
        $placeholders = str_repeat('?,', count($prefs) - 1) . '?';
        $sql = "SELECT id, title, category_id, status FROM articles WHERE status = 'published' AND category_id IN ($placeholders)";
        echo "Query: $sql\n";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($prefs);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Articles Found: " . count($articles) . "\n";
        foreach ($articles as $a) {
            echo "- [{$a['id']}] {$a['title']} (Cat: {$a['category_id']})\n";
        }
    } else {
        // Fallback logic check
        $sql = "SELECT id, title, category_id, status FROM articles WHERE status = 'published' LIMIT 5";
        $stmt = $pdo->query($sql);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "Fallback Articles Found: " . count($articles) . "\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
