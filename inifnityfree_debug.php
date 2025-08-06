<?php
// ==============================================
// InfinityFree Database Connection Debug Kit
// ==============================================

echo "<h1>🔧 Database Connection Troubleshooting</h1>";
echo "<hr>";

// Test 1: Basic PHP and MySQL Extension Check
echo "<h2>Test 1: System Check</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "MySQL Extension: " . (extension_loaded('mysqli') ? '✅ Available' : '❌ Not Available') . "<br>";
echo "PDO Extension: " . (extension_loaded('pdo') ? '✅ Available' : '❌ Not Available') . "<br>";
echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? '✅ Available' : '❌ Not Available') . "<br>";
echo "<hr>";

// Database Configuration - Using YOUR EXACT credentials
$configs = [
    [
        'name' => 'Primary Config (Exact from InfinityFree)',
        'host' => 'sql309.infinityfree.com',
        'dbname' => 'if0_39636838_casino',
        'username' => 'if0_39636838',
        'password' => 'Nla1EuguP007u1'
    ],
    [
        'name' => 'Alternative with Port',
        'host' => 'sql309.infinityfree.com:3306',
        'dbname' => 'if0_39636838_casino',
        'username' => 'if0_39636838',
        'password' => 'Nla1EuguP007u1'
    ]
];

// Test each configuration
foreach ($configs as $index => $config) {
    echo "<h2>Test " . ($index + 2) . ": {$config['name']}</h2>";
    
    // Test with MySQLi
    echo "<h3>MySQLi Connection Test:</h3>";
    try {
        $mysqli = new mysqli($config['host'], $config['username'], $config['password'], $config['dbname']);
        
        if ($mysqli->connect_error) {
            echo "❌ MySQLi Failed: " . $mysqli->connect_error . "<br>";
        } else {
            echo "✅ MySQLi Connected Successfully!<br>";
            echo "Server Info: " . $mysqli->server_info . "<br>";
            $mysqli->close();
        }
    } catch (Exception $e) {
        echo "❌ MySQLi Exception: " . $e->getMessage() . "<br>";
    }
    
    // Test with PDO
    echo "<h3>PDO Connection Test:</h3>";
    try {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 10
        ]);
        
        echo "✅ PDO Connected Successfully!<br>";
        
        // Test a simple query
        $stmt = $pdo->query("SELECT NOW() as current_time");
        $result = $stmt->fetch();
        echo "Database Time: " . $result['current_time'] . "<br>";
        
        $pdo = null;
    } catch (PDOException $e) {
        echo "❌ PDO Failed: " . $e->getMessage() . "<br>";
        echo "Error Code: " . $e->getCode() . "<br>";
    }
    
    echo "<hr>";
}

// Additional Diagnostic Information
echo "<h2>Diagnostic Information</h2>";
echo "Server IP: " . $_SERVER['SERVER_ADDR'] ?? 'Unknown' . "<br>";
echo "Request Time: " . date('Y-m-d H:i:s') . "<br>";
echo "User Agent: " . $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown' . "<br>";

// InfinityFree specific checks
echo "<h2>InfinityFree Specific Checks</h2>";
if (strpos($_SERVER['HTTP_HOST'], 'infinityfreeapp.com') !== false) {
    echo "✅ Running on InfinityFree hosting<br>";
} else {
    echo "⚠️ Not detected as InfinityFree hosting<br>";
}

// Show current working directory
echo "Current Directory: " . getcwd() . "<br>";

// Check if we can resolve the database host
echo "<h2>Network Test</h2>";
$host = 'sql309.infinityfree.com';
$ip = gethostbyname($host);
if ($ip != $host) {
    echo "✅ DNS Resolution: $host -> $ip<br>";
} else {
    echo "❌ DNS Resolution failed for $host<br>";
}

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #333; }
h2 { color: #555; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
h3 { color: #777; }
hr { margin: 20px 0; }
</style>