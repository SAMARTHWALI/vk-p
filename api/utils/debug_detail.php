<?php
// debug_detail.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';

$id = 1; // Assuming ID 1 exists
$browser_token = 'VKN_USER_TEST';

echo "Listing all articles first:\n";
$all = $pdo->query("SELECT id, title, status FROM articles LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
print_r($all);
$id = $all[0]['id'] ?? 0; // Use first valid ID
echo "Testing detail fetch for ID: $id\n";

try {
    $sql = "
        SELECT 
            a.id,
            a.title,
            a.category_id,
            c.category_name,
            CASE 
                WHEN al.id IS NOT NULL THEN 1 
                ELSE 0 
            END as is_liked
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        LEFT JOIN article_likes al ON (
            a.id = al.article_id AND 
            al.user_type = 'guest' AND 
            al.browser_token = :token
        )
        WHERE a.id = :id
    ";
    
    // NOTE: Removed 'status = published' check for debugging to see if article exists at all
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->bindValue(':token', $browser_token, PDO::PARAM_STR);
    $stmt->execute();
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($article) {
        echo "FOUND: " . print_r($article, true);
    } else {
        echo "NOT FOUND. Checking if it exists without joins...\n";
        $check = $pdo->query("SELECT * FROM articles WHERE id = $id")->fetch();
        if ($check) {
            echo "Article exists raw: " . print_r($check, true);
        } else {
            echo "Article ID $id does not exist in DB.\n";
            echo "First 5 articles:\n";
            $preview = $pdo->query("SELECT id, title FROM articles LIMIT 5")->fetchAll();
            print_r($preview);
        }
    }

} catch (PDOException $e) {
    echo "SQL Error: " . $e->getMessage() . "\n";
}
