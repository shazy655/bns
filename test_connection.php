<?php
echo "<h1>Database Connection Test</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .info { background: #e7f3ff; padding: 10px; margin: 10px 0; border-left: 4px solid #007cba; }
</style>";

echo "<h2>Testing Your Project's Database Connection</h2>";

// Test 1: Check if PDO MySQL is available
echo "<h3>1. PDO MySQL Extension Check</h3>";
if (extension_loaded('pdo_mysql')) {
    echo "<p class='success'>✓ PDO MySQL extension is loaded</p>";
    
    $drivers = PDO::getAvailableDrivers();
    if (in_array('mysql', $drivers)) {
        echo "<p class='success'>✓ MySQL driver is available</p>";
    } else {
        echo "<p class='error'>✗ MySQL driver is not available</p>";
    }
} else {
    echo "<p class='error'>✗ PDO MySQL extension is NOT loaded</p>";
    echo "<div class='info'>Please follow the troubleshooting guide to enable PDO MySQL extension.</div>";
}

// Test 2: Test connection to 'bns' database (from your existing connection.php)
echo "<h3>2. Connection to 'bns' Database</h3>";
try {
    $conn = new PDO("mysql:host=localhost;dbname=bns", 'root', '');   
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Successfully connected to 'bns' database</p>";
    
    // Test a simple query
    $stmt = $conn->query("SELECT DATABASE() as current_db, VERSION() as mysql_version");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Current Database:</strong> " . $result['current_db'] . "</p>";
    echo "<p><strong>MySQL Version:</strong> " . $result['mysql_version'] . "</p>";
    
    // Check if tables exist
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p><strong>Tables in database:</strong> " . (count($tables) > 0 ? implode(', ', $tables) : 'No tables found') . "</p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>✗ Connection to 'bns' database failed: " . $e->getMessage() . "</p>";
    
    // Try to connect without specifying database
    echo "<h4>Trying connection without database name...</h4>";
    try {
        $conn = new PDO("mysql:host=localhost", 'root', '');
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p class='success'>✓ Connected to MySQL server (without database)</p>";
        
        // Show available databases
        $stmt = $conn->query("SHOW DATABASES");
        $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "<p><strong>Available databases:</strong> " . implode(', ', $databases) . "</p>";
        
        // Check if 'bns' database exists
        if (in_array('bns', $databases)) {
            echo "<p class='success'>✓ 'bns' database exists</p>";
        } else {
            echo "<p class='error'>✗ 'bns' database does not exist</p>";
            echo "<div class='info'>You may need to create the 'bns' database or import your SQL file.</div>";
        }
        
    } catch (PDOException $e2) {
        echo "<p class='error'>✗ Cannot connect to MySQL server: " . $e2->getMessage() . "</p>";
    }
}

// Test 3: Test connection to other common databases
echo "<h3>3. Testing Other Common Databases</h3>";
$test_databases = ['test', 'mysql', 'information_schema'];

foreach ($test_databases as $db) {
    try {
        $test_conn = new PDO("mysql:host=localhost;dbname=$db", 'root', '');
        $test_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p class='success'>✓ Connected to '$db' database</p>";
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Cannot connect to '$db' database: " . $e->getMessage() . "</p>";
    }
}

echo "<h3>4. Next Steps</h3>";
echo "<div class='info'>";
echo "<p>If you're still having issues:</p>";
echo "<ol>";
echo "<li>Run the diagnostic script: <a href='pdo_diagnostic.php'>pdo_diagnostic.php</a></li>";
echo "<li>Check the troubleshooting guide: <a href='XAMPP_PDO_TROUBLESHOOTING.md'>XAMPP_PDO_TROUBLESHOOTING.md</a></li>";
echo "<li>Make sure XAMPP MySQL service is running</li>";
echo "<li>Import your database if it doesn't exist: <a href='bns.sql'>bns.sql</a></li>";
echo "</ol>";
echo "</div>";
?>