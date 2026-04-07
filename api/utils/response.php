<?php
/**
 * Standardized JSON Response Helper Functions
 */

/**
 * Send success response
 * @param mixed $data Data to return
 * @param string $message Success message
 * @param int $code HTTP status code
 */
function sendSuccess($data = null, $message = 'Success', $code = 200) {
    http_response_code($code);
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

/**
 * Send error response
 * @param string $message Error message
 * @param int $code HTTP status code
 * @param mixed $errors Additional error details
 */
function sendError($message = 'An error occurred', $code = 400, $errors = null) {
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'errors' => $errors
    ]);
    exit;
}

/**
 * Validate required fields in request data
 * @param array $data Request data
 * @param array $required Array of required field names
 * @return bool True if all required fields present
 */
function validateRequired($data, $required) {
    $missing = [];
    foreach ($required as $field) {
        if (!isset($data[$field])) {
            $missing[] = $field;
        } else {
            // Handle arrays differently from strings
            $value = $data[$field];
            if (is_array($value)) {
                // For arrays, check if empty
                if (empty($value)) {
                    $missing[] = $field;
                }
            } else {
                // For strings, trim and check
                if (trim($value) === '') {
                    $missing[] = $field;
                }
            }
        }
    }
    
    if (!empty($missing)) {
        sendError('Missing required fields', 400, [
            'missing_fields' => $missing
        ]);
    }
    
    return true;
}

/**
 * Sanitize input string
 * @param string $input Input string
 * @return string Sanitized string
 */
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Get JSON input from request body
 * @return array Decoded JSON data
 */
function getJsonInput() {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        sendError('Invalid JSON input', 400);
    }
    
    return $data ?? [];
}
