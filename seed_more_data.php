<?php
/**
 * Script to add more categories and articles to vkn_new database
 */

require_once __DIR__ . '/api/config/database.php';

try {
    echo "Adding expanded content to '$dbname'...\n";

    // 1. New Categories
    $newCategories = [
        ['Science', 'science', 'Latest scientific discoveries and research.'],
        ['Education', 'education', 'Career guidance, exams, and learning resources.'],
        ['Culture', 'culture', 'Traditions, arts, and cultural heritage of Karnataka.'],
        ['Economy', 'economy', 'Market trends, policy changes, and financial insights.'],
        ['Literature', 'literature', 'Kannada literature, poets, and book reviews.']
    ];

    $catStmt = $pdo->prepare("INSERT INTO categories (category_name, slug, description) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE description = VALUES(description)");
    foreach ($newCategories as $cat) {
        $catStmt->execute($cat);
        echo "Category ensured: {$cat[0]}\n";
    }

    // 2. Get Admin ID
    $adminId = $pdo->query("SELECT id FROM staff_users WHERE username = 'admin' LIMIT 1")->fetchColumn();
    if (!$adminId) {
        $adminPass = password_hash('password', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO staff_users (username, email, password, role) VALUES ('admin', 'admin@example.com', '$adminPass', 'admin')");
        $adminId = $pdo->lastInsertId();
    }

    // 3. New Articles (Diverse Content)
    $articles = [
        [
            'cat_slug' => 'science',
            'title' => 'ISRO Prepares for Next Moon Mission',
            'content' => '<p>ISRO has announced its next ambitious mission to the lunar south pole, focusing on soil analysis and water discovery.</p>'
        ],
        [
            'cat_slug' => 'science',
            'title' => 'New Breakthrough in Quantum Computing',
            'content' => '<p>Researchers have achieved a new milestone in quantum stability, bringing us closer to practical quantum computers.</p>'
        ],
        [
            'cat_slug' => 'education',
            'title' => 'Top Career Options After Graduation in 2026',
            'content' => '<p>Data science, AI ethics, and renewable energy engineering are among the top trending careers for 2026 graduates.</p>'
        ],
        [
            'cat_slug' => 'culture',
            'title' => 'Hampi Utsav: A Celebration of Heritage',
            'content' => '<p>The annual Hampi Utsav returns this year with a spectacular display of classical dance and music amidst the historic ruins.</p>'
        ],
        [
            'cat_slug' => 'economy',
            'title' => 'Impact of New Digital Currency Policy',
            'content' => '<p>The government\'s latest digital currency regulations aim to stabilize the market and encourage blockchain innovation.</p>'
        ],
        [
            'cat_slug' => 'literature',
            'title' => 'Celebrating the Works of Kuvempu',
            'content' => '<p>A look back at the revolutionary literature of Kuvempu and its impact on the modern Kannada identity.</p>'
        ]
    ];

    $articleStmt = $pdo->prepare("INSERT INTO articles (category_id, author_id, title, slug, content, status, created_at) VALUES (?, ?, ?, ?, ?, 'published', NOW())");
    $checkStmt = $pdo->prepare("SELECT id FROM articles WHERE slug = ?");

    foreach ($articles as $art) {
        $catId = $pdo->query("SELECT id FROM categories WHERE slug = '{$art['cat_slug']}'")->fetchColumn();
        $slug = strtolower(str_replace(' ', '-', $art['title']));
        
        $checkStmt->execute([$slug]);
        if ($checkStmt->fetch()) {
            echo "Article exists: {$art['title']}\n";
            continue;
        }

        $articleStmt->execute([$catId, $adminId, $art['title'], $slug, $art['content']]);
        echo "Article added: {$art['title']}\n";
    }

    echo "\nContent expansion complete!\n";

} catch (Exception $e) {
    die("ERROR: " . $e->getMessage() . "\n");
}
?>
