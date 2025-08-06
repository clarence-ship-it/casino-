<?php
// Simple PHP test - no database connection yet
echo "<h1>PHP Test</h1>";
echo "<p>If you can see this, PHP is working!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";

// Test if we can include your database file
echo "<h2>Testing database.php include...</h2>";
try {
    if (file_exists('config/database.php')) {
        echo "<p>✅ database.php file found in config folder</p>";
        // Test including it
        require_once 'config/database.php';
        echo "<p>✅ database.php included successfully</p>";
    } else {
        echo "<p>❌ database.php file NOT found in config folder</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error checking for database.php: " . $e->getMessage() . "</p>";
}

// Show PHP info
echo "<h2>PHP Configuration</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>PDO available: " . (extension_loaded('pdo') ? 'Yes' : 'No') . "</p>";
echo "<p>PDO MySQL available: " . (extension_loaded('pdo_mysql') ? 'Yes' : 'No') . "</p>";
?>