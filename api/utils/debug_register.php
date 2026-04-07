<?php
// debug_register.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/token.php';

try {
    echo "Starting debug registration...\n";
    
    $browserToken = generateBrowserToken();
    echo "Generated Token: $browserToken\n";
    
    $deviceType = 'desktop';
    $os = 'web';
    $platform = 'web'; // Testing web flow
    $ipAddress = '127.0.0.1';
    
    // 1. Test browser_users Insert
    echo "Attempting insert into browser_users...\n";
    $stmt = $pdo->prepare("
        INSERT INTO browser_users (browser_token, device_type, os, platform, ip_address)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    try {
        $stmt->execute([$browserToken, $deviceType, $os, $platform, $ipAddress]);
        echo "SUCCESS: browser_users insert worked.\n";
    } catch (PDOException $e) {
        echo "FAIL: browser_users insert failed via execute.\n";
        echo "Error: " . $e->getMessage() . "\n";
        // Check schema
        $stmtDes = $pdo->query("DESCRIBE browser_users");
        print_r($stmtDes->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    // 2. Test user_log Insert
    echo "Attempting insert into user_log...\n";
    $actionType = 'website_visit';
    $sessionId = 'SESSION_' . bin2hex(random_bytes(16));
    
    $logStmt = $pdo->prepare("
        INSERT INTO user_log 
        (user_type, browser_token, action_type, platform, device_type, os, ip_address, session_id)
        VALUES ('guest', ?, ?, ?, ?, ?, ?, ?)
    ");
    
    try {
        $logStmt->execute([
            $browserToken,
            $actionType,
            $platform,
            $deviceType,
            $os,
            $ipAddress,
            $sessionId
        ]);
        echo "SUCCESS: user_log insert worked.\n";
    } catch (PDOException $e) {
        echo "FAIL: user_log insert failed.\n";
        echo "Error: " . $e->getMessage() . "\n";
        // Check schema
        $stmtDes = $pdo->query("DESCRIBE user_log");
        print_r($stmtDes->fetchAll(PDO::FETCH_ASSOC));
    }
    
} catch (Exception $e) {
    echo "General Error: " . $e->getMessage() . "\n";
}
