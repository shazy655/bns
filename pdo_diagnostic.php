<?php
echo "<h1>XAMPP PDO MySQL Diagnostic Tool</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .warning { color: orange; font-weight: bold; }
    .info { background: #f0f0f0; padding: 10px; margin: 10px 0; border-left: 4px solid #007cba; }
    pre { background: #f8f8f8; padding: 10px; border: 1px solid #ddd; overflow-x: auto; }
    table { border-collapse: collapse; width: 100%; margin: 10px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
</style>";

echo "<h2>1. PHP Version and Configuration</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>PHP Configuration File (php.ini):</strong> " . php_ini_loaded_file() . "</p>";
echo "<p><strong>Additional .ini files:</strong> " . (php_ini_scanned_files() ?: 'None') . "</p>";

echo "<h2>2. PDO Extension Status</h2>";
if (extension_loaded('pdo')) {
    echo "<p class='success'>✓ PDO extension is loaded</p>";
    
    // Check available PDO drivers
    $drivers = PDO::getAvailableDrivers();
    echo "<p><strong>Available PDO drivers:</strong></p>";
    echo "<pre>";
    print_r($drivers);
    echo "</pre>";
    
    if (in_array('mysql', $drivers)) {
        echo "<p class='success'>✓ MySQL driver is available</p>";
    } else {
        echo "<p class='error'>✗ MySQL driver is NOT available</p>";
    }
} else {
    echo "<p class='error'>✗ PDO extension is NOT loaded</p>";
}

echo "<h2>3. MySQL-related Extensions</h2>";
$mysql_extensions = ['pdo_mysql', 'mysqli', 'mysql'];
foreach ($mysql_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p class='success'>✓ $ext is loaded</p>";
    } else {
        echo "<p class='error'>✗ $ext is NOT loaded</p>";
    }
}

echo "<h2>4. Loaded Extensions</h2>";
$loaded_extensions = get_loaded_extensions();
sort($loaded_extensions);
echo "<p>Total loaded extensions: " . count($loaded_extensions) . "</p>";
echo "<details><summary>Click to view all loaded extensions</summary>";
echo "<pre>";
foreach ($loaded_extensions as $ext) {
    echo $ext . "\n";
}
echo "</pre></details>";

echo "<h2>5. PHP Configuration Directives</h2>";
$important_directives = [
    'extension_dir',
    'enable_dl',
    'auto_prepend_file',
    'auto_append_file'
];

echo "<table>";
echo "<tr><th>Directive</th><th>Value</th></tr>";
foreach ($important_directives as $directive) {
    $value = ini_get($directive);
    echo "<tr><td>$directive</td><td>" . ($value ?: 'Not set') . "</td></tr>";
}
echo "</table>";

echo "<h2>6. Connection Test</h2>";
$test_configs = [
    ['host' => 'localhost', 'dbname' => 'test', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'dbname' => 'test', 'user' => 'root', 'pass' => ''],
    ['host' => 'localhost', 'dbname' => 'bns', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'dbname' => 'bns', 'user' => 'root', 'pass' => '']
];

foreach ($test_configs as $config) {
    echo "<h3>Testing connection to {$config['host']}:{$config['dbname']}</h3>";
    try {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']}";
        $pdo = new PDO($dsn, $config['user'], $config['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p class='success'>✓ Successfully connected to MySQL database '{$config['dbname']}' on {$config['host']}</p>";
        
        // Test a simple query
        $stmt = $pdo->query("SELECT VERSION() as version");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p><strong>MySQL Version:</strong> " . $result['version'] . "</p>";
        
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Connection failed: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>7. Environment Information</h2>";
echo "<p><strong>Server Software:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</p>";
echo "<p><strong>Document Root:</strong> " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "</p>";
echo "<p><strong>Script Path:</strong> " . __FILE__ . "</p>";

echo "<div class='info'>";
echo "<h3>Troubleshooting Steps:</h3>";
echo "<ol>";
echo "<li><strong>Check php.ini file:</strong> Look for the line <code>extension=pdo_mysql</code> and make sure it's not commented out (no semicolon at the beginning)</li>";
echo "<li><strong>Verify extension directory:</strong> Make sure the extension_dir points to the correct directory containing PHP extensions</li>";
echo "<li><strong>Check file permissions:</strong> Ensure PHP has read access to the extension files</li>";
echo "<li><strong>Restart Apache:</strong> After making changes to php.ini, restart Apache server</li>";
echo "<li><strong>Check XAMPP version compatibility:</strong> Make sure you're using compatible versions of PHP and MySQL</li>";
echo "</ol>";
echo "</div>";
?>