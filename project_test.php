<?php
// Test for your project structure with config folder
echo "<h1>Project Database Test</h1>";

echo "<h2>Testing config/database.php include...</h2>";
try {
    if (file_exists('config/database.php')) {
        echo "<p>✅ config/database.php file found</p>";
        
        // Include the database file
        require_once 'config/database.php';
        echo "<p>✅ database.php included successfully</p>";
        
        // Test database connection
        $database = new Database();
        $conn = $database->getConnection();
        
        if ($conn) {
            echo "<p style='color: green;'>✅ SUCCESS: Database connection established!</p>";
            
            // Test a simple query
            $stmt = $conn->prepare("SELECT 1 as test");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                echo "<p style='color: green;'>✅ SUCCESS: Database query executed successfully!</p>";
                echo "<p>Test result: " . $result['test'] . "</p>";
            }
            
            // Show connection info
            echo "<h3>Connection Details:</h3>";
            echo "<p>Host: " . DB_HOST . "</p>";
            echo "<p>Database: " . DB_NAME . "</p>";
            echo "<p>Username: " . DB_USER . "</p>";
            
        } else {
            echo "<p style='color: red;'>❌ FAILED: Could not establish database connection</p>";
        }
        
    } else {
        echo "<p>❌ config/database.php file NOT found</p>";
        echo "<p>Current directory contents:</p>";
        $files = scandir('.');
        echo "<ul>";
        foreach($files as $file) {
            if ($file != '.' && $file != '..') {
                echo "<li>" . $file . "</li>";
            }
        }
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ ERROR: " . $e->getMessage() . "</p>";
}

// Show PHP info
echo "<h2>PHP Configuration</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>PDO available: " . (extension_loaded('pdo') ? 'Yes' : 'No') . "</p>";
echo "<p>PDO MySQL available: " . (extension_loaded('pdo_mysql') ? 'Yes' : 'No') . "</p>";
?>