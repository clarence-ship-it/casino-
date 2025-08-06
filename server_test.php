<?php
// This script tests database connection from the SERVER itself
// Upload this file and visit it in your browser

require_once 'config/database.php';

echo "<h1>Server-Side Database Test</h1>";

// Test connection
$database = new Database();
$conn = $database->getConnection();

if ($conn) {
    echo "<p style='color: green; font-size: 20px;'>✅ SUCCESS! Database connected from server!</p>";
    
    // Test a query
    try {
        $stmt = $conn->prepare("SELECT DATABASE() as db_name, USER() as user_name, NOW() as server_time");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<h3>Connection Details:</h3>";
        echo "<p><strong>Database:</strong> " . $result['db_name'] . "</p>";
        echo "<p><strong>User:</strong> " . $result['user_name'] . "</p>";
        echo "<p><strong>Server Time:</strong> " . $result['server_time'] . "</p>";
        
        echo "<p style='color: green;'><strong>Your database is working perfectly!</strong></p>";
        echo "<p>The previous errors were just because you were testing from outside InfinityFree's network.</p>";
        
    } catch (Exception $e) {
        echo "<p style='color: orange;'>Connection works but query failed: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Still failed from server side</p>";
    echo "<p>This means there's a real configuration problem.</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
if ($conn) {
    echo "<p>✅ Your database is ready to use in your application!</p>";
    echo "<p>✅ You can now build your casino features with confidence.</p>";
} else {
    echo "<p>❌ Contact InfinityFree support - there may be account restrictions.</p>";
}
?>