<?php
// ISO 27001 Rate Limiting (DoS Protection)

require_once $_SERVER["DOCUMENT_ROOT"] . "/RGreenMart-Security/dbconf.php";

class RateLimiter {
    
    public static function checkRateLimit($conn, $action_name, $max_requests, $time_window_seconds) {
        // Create table if not exists
        $conn->exec("CREATE TABLE IF NOT EXISTS rate_limits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ip_address VARCHAR(45) NOT NULL,
            action_name VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

        // Clean up old entries to save space
        $conn->exec("DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 1 HOUR)");

        // Count requests in time window
        $stmt = $conn->prepare("SELECT COUNT(*) FROM rate_limits WHERE ip_address = ? AND action_name = ? AND created_at > (NOW() - INTERVAL ? SECOND)");
        $stmt->execute([$ip, $action_name, $time_window_seconds]);
        $count = $stmt->fetchColumn();

        if ($count >= $max_requests) {
            http_response_code(429); // Too Many Requests
            die("Rate limit exceeded. Please try again later.");
        }

        // Log this request
        $stmt = $conn->prepare("INSERT INTO rate_limits (ip_address, action_name) VALUES (?, ?)");
        $stmt->execute([$ip, $action_name]);
    }
}
?>
