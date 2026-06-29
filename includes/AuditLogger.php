<?php
// ISO 27001 Audit Logger Utility

require_once __DIR__ . "/../dbconf.php";

class AuditLogger {
    
    // Create the audit log table if it doesn't exist
    public static function initializeTable($conn) {
        $sql = "CREATE TABLE IF NOT EXISTS audit_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            event_type VARCHAR(50) NOT NULL,
            user_id INT NULL,
            ip_address VARCHAR(45) NOT NULL,
            details TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $conn->exec($sql);
    }
    
    // Obfuscate PII (ISO 27001 Data Privacy / A.18.1.4)
    public static function maskPII($data) {
        // Mask emails: a****@example.com
        $data = preg_replace_callback('/([a-zA-Z0-9._%+-])[a-zA-Z0-9._%+-]+(@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,})/', function($m) {
            return $m[1] . '****' . $m[2];
        }, $data);
        
        // Mask phone numbers (keep last 4 digits)
        $data = preg_replace('/(\+?\d{1,3}[-.\s]?)?\d{4,6}(\d{4})/', '****$2', $data);
        
        return $data;
    }
    
    // Log an event
    public static function logEvent($conn, $eventType, $userId, $details) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        
        // Mask any PII in the details before saving
        $safeDetails = self::maskPII($details);
        
        $stmt = $conn->prepare("INSERT INTO audit_log (event_type, user_id, ip_address, details) VALUES (?, ?, ?, ?)");
        $stmt->execute([$eventType, $userId, $ip, $safeDetails]);
    }
}

// Auto-initialize the table (only runs CREATE IF NOT EXISTS)
global $conn;
if ($conn) {
    AuditLogger::initializeTable($conn);
}
?>
