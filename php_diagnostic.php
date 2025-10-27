<?php
echo "<h1>PHP PDO MySQL Diagnostic Tool</h1>";

// Basic PHP info
echo "<h2>PHP Information</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>PHP SAPI:</strong> " . php_sapi_name() . "</p>";
echo "<p><strong>Configuration File:</strong> " . (php_ini_loaded_file() ?: 'Not found') . "</p>";

// Check PDO
echo "<h2>PDO Status</h2>";
if (extension_loaded('pdo')) {
    echo "<p style='color:green;'>✓ PDO extension is loaded</p>";
} else {
    echo "<p style='color:red;'>✗ PDO extension is NOT loaded</p>";
}

// Check PDO MySQL
if (extension_loaded('pdo_mysql')) {
    echo "<p style='color:green;'>✓ PDO MySQL extension is loaded</p>";
} else {
    echo "<p style='color:red;'>✗ PDO MySQL extension is NOT loaded</p>";
}

// Show all PDO-related extensions
echo "<h2>PDO Related Extensions</h2>";
$extensions = get_loaded_extensions();
$pdo_extensions = array_filter($extensions, function($ext) {
    return strpos($ext, 'pdo') !== false;
});

if (empty($pdo_extensions)) {
    echo "<p style='color:red;'>No PDO-related extensions found</p>";
} else {
    echo "<ul>";
    foreach ($pdo_extensions as $ext) {
        echo "<li>$ext</li>";
    }
    echo "</ul>";
}

// Show available PDO drivers
echo "<h2>Available PDO Drivers</h2>";
if (extension_loaded('pdo')) {
    $drivers = PDO::getAvailableDrivers();
    if (empty($drivers)) {
        echo "<p style='color:red;'>No PDO drivers available</p>";
    } else {
        echo "<ul>";
        foreach ($drivers as $driver) {
            echo "<li>$driver</li>";
        }
        echo "</ul>";
    }
} else {
    echo "<p style='color:red;'>PDO not loaded, cannot check drivers</p>";
}

// Check extension directory
echo "<h2>Extension Directory</h2>";
$ext_dir = ini_get('extension_dir');
echo "<p><strong>Extension Directory:</strong> $ext_dir</p>";

if ($ext_dir && is_dir($ext_dir)) {
    echo "<p style='color:green;'>✓ Extension directory exists</p>";
    
    // Check for PDO MySQL extension files
    $pdo_mysql_files = glob($ext_dir . '/*pdo_mysql*');
    if (!empty($pdo_mysql_files)) {
        echo "<p style='color:green;'>✓ PDO MySQL extension files found:</p>";
        echo "<ul>";
        foreach ($pdo_mysql_files as $file) {
            echo "<li>" . basename($file) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:red;'>✗ No PDO MySQL extension files found in extension directory</p>";
    }
} else {
    echo "<p style='color:red;'>✗ Extension directory does not exist or is not accessible</p>";
}

// Show relevant php.ini settings
echo "<h2>Relevant PHP.ini Settings</h2>";
$settings = [
    'extension_dir',
    'pdo_mysql.default_socket',
    'mysqli.default_socket',
    'mysql.default_socket'
];

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Setting</th><th>Value</th></tr>";
foreach ($settings as $setting) {
    $value = ini_get($setting);
    echo "<tr><td>$setting</td><td>" . ($value ?: 'Not set') . "</td></tr>";
}
echo "</table>";

// Test database connection
echo "<h2>Database Connection Test</h2>";
try {
    $pdo = new PDO('mysql:host=localhost;dbname=magento', 'root', '');
    echo "<p style='color:green;'>✓ Successfully connected to MySQL using PDO!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red;'>✗ Connection failed: " . $e->getMessage() . "</p>";
    
    // Try alternative connection methods
    echo "<h3>Alternative Connection Tests</h3>";
    
    // Test with different host
    try {
        $pdo = new PDO('mysql:host=127.0.0.1;dbname=magento', 'root', '');
        echo "<p style='color:green;'>✓ Connected using 127.0.0.1</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'>✗ 127.0.0.1 failed: " . $e->getMessage() . "</p>";
    }
    
    // Test with port specification
    try {
        $pdo = new PDO('mysql:host=localhost;port=3306;dbname=magento', 'root', '');
        echo "<p style='color:green;'>✓ Connected with port 3306</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'>✗ Port 3306 failed: " . $e->getMessage() . "</p>";
    }
}

// Show all loaded extensions (for debugging)
echo "<h2>All Loaded Extensions</h2>";
echo "<p><em>This can help identify if PDO extensions are loaded with different names</em></p>";
$all_extensions = get_loaded_extensions();
sort($all_extensions);
echo "<div style='max-height: 300px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px;'>";
echo implode(', ', $all_extensions);
echo "</div>";
?>