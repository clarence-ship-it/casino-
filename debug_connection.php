<?php
// Debug connection script
echo "<h1>Database Connection Debug</h1>";

// Display connection details (without password)
echo "<h2>Connection Details:</h2>";
echo "Host: sql309.infinityfree.com<br>";
echo "Database: if0_39636838_casino<br>";
echo "Username: if0_39636838_casino<br>";
echo "Password: [HIDDEN]<br><br>";

// Test 1: Basic connection
echo "<h2>Test 1: Basic PDO Connection</h2>";
try {
    $pdo = new PDO(
        "mysql:host=sql309.infinityfree.com;dbname=if0_39636838_casino;charset=utf8mb4",
        "if0_39636838_casino",
        "Nla1EuglP007u4"
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ PDO Connection: SUCCESS<br>";
    
    // Test query
    $stmt = $pdo->query("SELECT 1 as test");
    $result = $stmt->fetch();
    echo "✅ Test Query: SUCCESS (Result: " . $result['test'] . ")<br>";
    
} catch(PDOException $e) {
    echo "❌ PDO Connection FAILED: " . $e->getMessage() . "<br>";
}

// Test 2: MySQLi connection
echo "<h2>Test 2: MySQLi Connection</h2>";
$mysqli = new mysqli("sql309.infinityfree.com", "if0_39636838_casino", "Nla1EuglP007u4", "if0_39636838_casino");

if ($mysqli->connect_error) {
    echo "❌ MySQLi Connection FAILED: " . $mysqli->connect_error . "<br>";
} else {
    echo "✅ MySQLi Connection: SUCCESS<br>";
    
    // Test query
    $result = $mysqli->query("SELECT 1 as test");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "✅ MySQLi Test Query: SUCCESS (Result: " . $row['test'] . ")<br>";
    }
}

// Test 3: Show tables if connection works
if (isset($pdo)) {
    echo "<h2>Test 3: Database Tables</h2>";
    try {
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        if (empty($tables)) {
            echo "⚠️ No tables found in database<br>";
        } else {
            echo "✅ Tables found: " . implode(', ', $tables) . "<br>";
        }
    } catch(PDOException $e) {
        echo "❌ Cannot list tables: " . $e->getMessage() . "<br>";
    }
}

echo "<br><hr><br>";
echo "<h2>System Information:</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . $_SERVER['SERVER_NAME'] . "<br>";
echo "Time: " . date('Y-m-d H:i:s') . "<br>";
?>