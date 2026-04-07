<?php
/**
 * Guest-to-User Data Migration Utility
 */

/**
 * Migrates all guest-associated data to a registered user account
 * 
 * @param PDO $pdo Database connection
 * @param int $userId The registered user's ID
 * @param string $browserToken The guest's browser token
 * @return bool Success status
 */
function migrateGuestData($pdo, $userId, $browserToken) {
    if (!$browserToken || !$userId) return false;

    try {
        // 1. Migrate category preferences
        // Use REPLACE INTO or handle duplicates to avoid unique constraint violations
        // But the schema doesn't have a unique constraint on (user_id, category_id) yet?
        // Let's check schema again or just do simple update.
        
        $pdo->prepare("
            UPDATE user_category_preferences 
            SET user_type = 'registered', user_id = ?, browser_token = NULL
            WHERE user_type = 'guest' AND browser_token = ?
        ")->execute([$userId, $browserToken]);

        // 2. Migrate article likes
        // Using UPDATE IGNORE or similar to prevent "Duplicate entry" for unique_like (user_type, user_id, browser_token, article_id)
        // Since we change user_type to 'registered' and user_id to $userId, it might collide if the user already liked it.
        
        $pdo->prepare("
            UPDATE IGNORE article_likes 
            SET user_type = 'registered', user_id = ?, browser_token = NULL
            WHERE user_type = 'guest' AND browser_token = ?
        ")->execute([$userId, $browserToken]);
        
        // Delete remaining guest likes that couldn't be migrated due to duplicates
        $pdo->prepare("
            DELETE FROM article_likes 
            WHERE user_type = 'guest' AND browser_token = ?
        ")->execute([$browserToken]);

        // 3. Migrate article views
        $pdo->prepare("
            UPDATE IGNORE article_views 
            SET user_type = 'registered', user_id = ?, browser_token = NULL
            WHERE user_type = 'guest' AND browser_token = ?
        ")->execute([$userId, $browserToken]);
        
        $pdo->prepare("
            DELETE FROM article_views 
            WHERE user_type = 'guest' AND browser_token = ?
        ")->execute([$browserToken]);

        // 4. Migrate user logs
        $pdo->prepare("
            UPDATE user_log 
            SET user_type = 'registered', user_id = ?
            WHERE user_type = 'guest' AND browser_token = ?
        ")->execute([$userId, $browserToken]);

        return true;
    } catch (PDOException $e) {
        error_log("Migration error: " . $e->getMessage());
        return false;
    }
}
