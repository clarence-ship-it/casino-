<?php
// Database configuration - Updated for Render deployment
define('DB_HOST', $_ENV['DATABASE_HOST'] ?? getenv('DATABASE_HOST') ?? 'localhost');
define('DB_NAME', $_ENV['DATABASE_NAME'] ?? getenv('DATABASE_NAME') ?? 'news_system');
define('DB_USER', $_ENV['DATABASE_USER'] ?? getenv('DATABASE_USER') ?? 'root');
define('DB_PASS', $_ENV['DATABASE_PASS'] ?? getenv('DATABASE_PASS') ?? '');
define('DB_PORT', $_ENV['DATABASE_PORT'] ?? getenv('DATABASE_PORT') ?? '3306');

// Alternative: Parse DATABASE_URL if using a single connection string
if (isset($_ENV['DATABASE_URL']) && !empty($_ENV['DATABASE_URL'])) {
    $db_url = parse_url($_ENV['DATABASE_URL']);
    define('DB_HOST', $db_url['host']);
    define('DB_NAME', ltrim($db_url['path'], '/'));
    define('DB_USER', $db_url['user']);
    define('DB_PASS', $db_url['pass']);
    define('DB_PORT', $db_url['port'] ?? '3306');
}

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $port = DB_PORT;
    private $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            // Include port in connection string
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false, // For cloud databases
                PDO::ATTR_TIMEOUT => 30 // Connection timeout
            ]);
            
            $this->conn->exec("set names utf8mb4");
            
        } catch(PDOException $exception) {
            // Log error instead of echoing in production
            error_log("Database connection error: " . $exception->getMessage());
            
            // In production, don't expose database errors to users
            if (isset($_ENV['RENDER']) || !empty(getenv('RENDER'))) {
                throw new Exception("Database connection failed");
            } else {
                echo "Connection error: " . $exception->getMessage();
            }
        }
        
        return $this->conn;
    }

    // Add a method to test connection
    public function testConnection() {
        try {
            $conn = $this->getConnection();
            if ($conn) {
                return true;
            }
        } catch (Exception $e) {
            error_log("Database test connection failed: " . $e->getMessage());
            return false;
        }
        return false;
    }
}

// Enable CORS for frontend requests
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Optional: Add a health check endpoint for Render
if (isset($_GET['health']) && $_GET['health'] === 'check') {
    $db = new Database();
    if ($db->testConnection()) {
        echo json_encode(['status' => 'healthy', 'database' => 'connected']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'unhealthy', 'database' => 'disconnected']);
    }
    exit(0);
}
?>