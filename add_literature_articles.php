<?php
// Use 127.0.0.1 to allow connection without socket issues
$host = '127.0.0.1';
$dbname = 'vishwa_kannada_naadi';
$username = 'root';
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Check for Existing Category ('literature' or 'kannada-literature')
    $stmt = $pdo->prepare("SELECT id, category_name FROM categories WHERE slug IN ('literature', 'kannada-literature') ORDER BY slug DESC LIMIT 1");
    $stmt->execute();
    $category = $stmt->fetch();

    if ($category) {
        $categoryId = $category['id'];
        echo "Using existing category: '{$category['category_name']}' (ID: $categoryId).\n";
    } else {
        $categoryName = 'Kannada Literature';
        $categorySlug = 'kannada-literature';
        $stmt = $pdo->prepare("INSERT INTO categories (category_name, slug, description) VALUES (?, ?, ?)");
        $stmt->execute([$categoryName, $categorySlug, 'Articles about Kannada literature.']);
        $categoryId = $pdo->lastInsertId();
        echo "Created new category '$categoryName' (ID: $categoryId).\n";
    }

    // 2. Define Articles
    $articles = [
        [
            'title' => 'The Significance of Kavirajamarga',
            'slug' => 'kavirajamarga-significance',
            'content' => '<p><strong>Kavirajamarga</strong> (850 AD) is the earliest available work on rhetoric, poetics and grammar in the Kannada language. It was inspired by Dandin\'s Sanskrit text <em>Kavyadarsha</em>. The name literally means "Royal Path for Poets" and was written by the famous Rashtrakuta King <strong>Amoghavarsha I</strong> (Nrupatunga). It guides poets on the grammar and literary styles suitable for Kannada poetry.</p><p>This work is not just a grammar book but a testament to the high literary standard that Kannada had already achieved by the 9th century. It famously describes the land of Kannada as stretching from the Cauvery river in the south to the Godavari river in the north, giving us a historical geographical context of the Kannada-speaking region.</p>',
            'excerpt' => 'Kavirajamarga is the earliest available work on rhetoric, poetics and grammar in Kannada, written by King Amoghavarsha I.',
            'featured_image' => 'assets/uploads/images/kannada_literature.jpg'
        ],
        [
            'title' => 'Pampa: The First Poet (Adikavi)',
            'slug' => 'pampa-adikavi',
            'content' => '<p><strong>Adikavi Pampa</strong> (902-975 AD) is one of the greatest poets in the Kannada language. He is known for his two masterpieces: <em>Adipuraana</em> and <em>Vikramarjuna Vijaya</em> (popularly known as Pampa Bharata). Pampa was a Jain poet in the court of Chalukya King Arikesari II.</p><p>In <em>Vikramarjuna Vijaya</em>, Pampa rewrote the Mahabharata with Arjuna as the hero, equating his patron king Arikesari with Arjuna. His style, known as <em>Champu</em> (a mixture of prose and verse), set the standard for future Kannada poets. He is considered the first of the "Ratnatraya" (Three Gems) of Kannada literature, along with Ponna and Ranna.</p>',
            'excerpt' => 'Pampa, the Adikavi of Kannada, wrote the masterpieces Adipuraana and Vikramarjuna Vijaya, setting the standard for Champu style.',
            'featured_image' => 'assets/uploads/images/kannada_literature.jpg'
        ],
        [
            'title' => 'Vachana Sahitya: Typically Kannada',
            'slug' => 'vachana-sahitya-movement',
            'content' => '<p>The 12th century witnessed a revolutionary socio-religious movement in Karnataka known as the <strong>Vachana Movement</strong> (Sharana movement). Led by social reformers like <strong>Basavanna</strong>, <strong>Allama Prabhu</strong>, and <strong>Akka Mahadevi</strong>, this movement used simple, rhythmic prose called "Vachanas" to communicate complex spiritual and social ideas to the common man.</p><p>Unlike traditional poetry which was often bound by rigid meters and courtly language, Vachanas were free-verse and addressed issues like caste discrimination, gender equality, and the importance of manual labor (<em>Kayakave Kailasa</em> - Work is Worship). This period is considered the golden age of Kannada literature for its democratization of knowledge and spirituality.</p>',
            'excerpt' => 'The 12th-century Vachana Sahitya movement, led by Basavanna, revolutionized Kannada literature with simple prose promoting social equality.',
            'featured_image' => 'assets/uploads/images/kannada_literature.jpg'
        ],
        [
            'title' => 'Kumaravyasa and His Karnata Bharata Kathamanjari',
            'slug' => 'kumaravyasa-bharata',
            'content' => '<p><strong>Naranappa</strong>, popularly known as <strong>Kumaravyasa</strong> (c. 1430), wrote the <em>Karnata Bharata Kathamanjari</em>, widely known as <em>Kumaravyasa Bharata</em>. Writing in the <em>Bhamini Shatpadi</em> meter (a six-line stanza), his work is celebrated for its powerful imagery, metaphoric richness, and robust Kannada vocabulary.</p><p>Considered one of the greatest works of Bhakti literature in Kannada, Kumaravyasa\'s version of the Mahabharata focuses on the divinity of Lord Krishna. It is said that he wrote his magnum opus in the Gadag Veeranarayana temple. His mastery over metaphors earned him the title <em>Rupaka Samrajya Chakravarti</em> (Emperor of the Kingdom of Metaphors).</p>',
            'excerpt' => 'Kumaravyasa\'s Karnata Bharata Kathamanjari is a masterpiece of Bhakti literature, known for its rich metaphors (Rupaka Samrajya Chakravarti).',
            'featured_image' => 'assets/uploads/images/kannada_literature.jpg'
        ],
        [
            'title' => 'Kuvempu and the Modern Renaissance',
            'slug' => 'kuvempu-modern-renaissance',
            'content' => '<p><strong>Kuppali Venkatappa Puttappa</strong> (1904-1994), widely known by his pen name <strong>Kuvempu</strong>, is a towering figure in modern Kannada literature. He was the first Kannada writer to receive the prestigious <strong>Jnanpith Award</strong> for his epic <em>Sri Ramayana Darshanam</em>.</p><p>Kuvempu championed the "Vishwa Manava" (Universal Man) concept and wrote extensively against caste discrimination and superstition. His poem "Jaya Bharata Jananiya Tanujate" is adopted as the state anthem of Karnataka (Naadageethe). His works bridge the gap between ancient epic traditions and modern rationalist thought.</p>',
            'excerpt' => 'Kuvempu, the first Kannada Jnanpith awardee, championed the Vishwa Manava concept and wrote the state anthem of Karnataka.',
            'featured_image' => 'assets/uploads/images/kannada_literature.jpg'
        ],
        [
            'title' => 'Da. Ra. Bendre: The Gnanpith Laureate of Lyrical Poetry',
            'slug' => 'bendre-lyrical-poetry',
            'content' => '<p><strong>D.R. Bendre</strong> (1896-1981) is revered as the <em>Varakavi</em> (gifted poet) of Karnataka. Known for his magical use of the Dharwad dialect of Kannada, his poetry is a blend of folk rhythm and profound philosophical insight. His collection <em>Naku Tanthi</em> (Four Strings) won him the Jnanpith Award.</p><p>Bendre\'s poems deal with everything from the beauty of nature (<em>Moodala Maneya Muttina Neeru</em>) to the sorrow of losing a child (<em>Nee Hoda Marudina</em>). He was a central figure in the <em>Navodaya</em> (Renaissance) movement of Kannada literature, bringing a unique lyricism that resonates with both scholars and common people alike.</p>',
            'excerpt' => 'D.R. Bendre, a Jnanpith awardee, is known for his magical lyrical poetry and deep philosophical insights using the Dharwad dialect.',
            'featured_image' => 'assets/uploads/images/kannada_literature.jpg'
        ]
    ];

    // 3. Insert Articles
    // Note: 'excerpt' column does not exist in the database, so we skp it.
    $stmt = $pdo->prepare("INSERT INTO articles (category_id, author_id, title, slug, content, featured_image, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'published', NOW(), NOW())");
    
    // Check for duplicates (by slug) before inserting
    $checkStmt = $pdo->prepare("SELECT id FROM articles WHERE slug = ?");
    
    // 2.5 Get or Create Author
    $authorStmt = $pdo->query("SELECT id FROM staff_users LIMIT 1");
    $author = $authorStmt->fetch();
    
    if ($author) {
        $authorId = $author['id'];
        echo "Using existing author ID: $authorId\n";
    } else {
        // Create default admin if no staff exists
        $authorStmt = $pdo->prepare("INSERT INTO staff_users (username, email, password, role) VALUES (?, ?, ?, ?)");
        // Use a simple hash or plain text depending on your auth system (assuming plain for dev or bcrypt)
        // For safety, let's use a standard bcrypt hash for 'password'
        $hash = password_hash('password', PASSWORD_DEFAULT);
        $authorStmt->execute(['admin', 'admin@example.com', $hash, 'admin']);
        $authorId = $pdo->lastInsertId();
        echo "Created default admin author (ID: $authorId)\n";
    }

    foreach ($articles as $article) {
        $checkStmt->execute([$article['slug']]);
        if ($checkStmt->fetch()) {
            echo "Article '{$article['title']}' already exists. Skipping.\n";
        } else {
            $stmt->execute([
                $categoryId,
                $authorId,
                $article['title'],
                $article['slug'],
                $article['content'],
                // $article['excerpt'], // Removed because column does not exist
                $article['featured_image']
            ]);
            echo "Inserted article: '{$article['title']}'\n";
        }
    }

    echo "\nAll operations completed successfully!\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
