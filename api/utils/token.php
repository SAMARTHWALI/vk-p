<?php
/**
 * Browser Token Generation and Validation Utilities
 */

/**
 * Generate unique browser token
 * Format: VKN_USER_XXXXXXXXXX (random alphanumeric)
 * @return string Unique browser token
 */
function generateBrowserToken() {
    $randomString = bin2hex(random_bytes(10)); // 20 character hex string
    return 'VKN_USER_' . strtoupper($randomString);
}

/**
 * Validate browser token format
 * @param string $token Token to validate
 * @return bool True if valid format
 */
function isValidBrowserToken($token) {
    // Must start with VKN_USER_ and be followed by alphanumeric characters
    return preg_match('/^VKN_USER_[A-Z0-9]{20}$/', $token) === 1;
}

/**
 * Check if browser token exists in database
 * @param PDO $pdo Database connection
 * @param string $token Browser token
 * @return bool True if exists
 */
function browserTokenExists($pdo, $token) {
    $stmt = $pdo->prepare("SELECT id FROM browser_users WHERE browser_token = ?");
    $stmt->execute([$token]);
    return $stmt->fetch() !== false;
}

/**
 * Ensure a browser user exists in the database
 * If token is valid but doesn't exist, it creates a new entry
 * @param PDO $pdo Database connection
 * @param string $token Browser token
 * @param array $data Additional data (platform, device_type, etc.)
 */
function ensureBrowserUser($pdo, $token, $data = []) {
    if (!$token) return;
    
    $stmt = $pdo->prepare("SELECT id FROM browser_users WHERE browser_token = ?");
    $stmt->execute([$token]);
    
    if (!$stmt->fetch()) {
        // Auto-register the browser user
        $insertStmt = $pdo->prepare("
            INSERT INTO browser_users (browser_token, device_type, os, platform, ip_address)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $insertStmt->execute([
            $token,
            $data['device_type'] ?? 'Unknown',
            $data['os'] ?? 'Unknown',
            $data['platform'] ?? 'web',
            $_SERVER['REMOTE_ADDR'] ?? null
        ]);
        
        // Log the auto-registration
        $logStmt = $pdo->prepare("
            INSERT INTO user_log 
            (user_type, browser_token, action_type, platform, device_type, os, ip_address, session_id)
            VALUES ('guest', ?, 'auto_register', ?, ?, ?, ?, ?)
        ");
        
        $logStmt->execute([
            $token,
            $data['platform'] ?? 'web',
            $data['device_type'] ?? 'Unknown',
            $data['os'] ?? 'Unknown',
            $_SERVER['REMOTE_ADDR'] ?? null,
            $data['session_id'] ?? 'AUTO_' . bin2hex(random_bytes(8))
        ]);
    }
}

/**
 * Get user identifier from request (browser_token or user_id)
 * @param array $data Request data
 * @return array ['type' => 'guest'|'registered', 'id' => token or user_id]
 */
function getUserIdentifier($data) {
    if (isset($data['user_id']) && !empty($data['user_id'])) {
        return [
            'type' => 'registered',
            'user_id' => (int)$data['user_id'],
            'browser_token' => null
        ];
    } elseif (isset($data['browser_token']) && !empty($data['browser_token'])) {
        return [
            'type' => 'guest',
            'user_id' => null,
            'browser_token' => $data['browser_token']
        ];
    }
    
    return null;
}
