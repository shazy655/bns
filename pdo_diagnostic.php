<?php
echo "<h2>Complete PDO MySQL Diagnostic Report</h2>";
echo "<hr>";

// 1. PHP Version
echo "<h3>1. PHP Version</h3>";
echo "<p>Version: " . phpversion() . "</p>";
echo "<hr>";

// 2. Check if PDO extension is loaded
echo "<h3>2. PDO Extension Status</h3>";
if (extension_loaded('pdo')) {
    echo "<p style='color:green;'><strong>✓ PDO extension is loaded</strong></p>";
} else {
    echo "<p style='color:red;'><strong>✗ PDO extension is NOT loaded</strong></p>";
}
echo "<hr>";

// 3. Check if PDO MySQL driver is loaded
echo "<h3>3. PDO MySQL Driver Status</h3>";
if (extension_loaded('pdo_mysql')) {
    echo "<p style='color:green;'><strong>✓ PDO MySQL driver is loaded</strong></p>";
} else {
    echo "<p style='color:red;'><strong>✗ PDO MySQL driver is NOT loaded</strong></p>";
}
echo "<hr>";

// 4. Available PDO drivers
echo "<h3>4. Available PDO Drivers</h3>";
if (extension_loaded('pdo')) {
    $drivers = PDO::getAvailableDrivers();
    if (count($drivers) > 0) {
        echo "<p>Found " . count($drivers) . " driver(s):</p>";
        echo "<ul>";
        foreach ($drivers as $driver) {
            echo "<li>" . htmlspecialchars($driver) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:orange;'>No PDO drivers found!</p>";
    }
} else {
    echo "<p style='color:red;'>PDO not loaded, cannot check drivers.</p>";
}
echo "<hr>";

// 5. All loaded extensions
echo "<h3>5. All Loaded PHP Extensions</h3>";
$extensions = get_loaded_extensions();
sort($extensions);
echo "<p>Total extensions loaded: " . count($extensions) . "</p>";
echo "<details><summary>Click to see all extensions</summary>";
echo "<ul>";
foreach ($extensions as $ext) {
    $highlight = (stripos($ext, 'pdo') !== false || stripos($ext, 'mysql') !== false) ? " style='color:blue; font-weight:bold;'" : "";
    echo "<li$highlight>" . htmlspecialchars($ext) . "</li>";
}
echo "</ul>";
echo "</details>";
echo "<hr>";

// 6. PHP.ini file location
echo "<h3>6. PHP Configuration File</h3>";
echo "<p><strong>Loaded php.ini:</strong> " . php_ini_loaded_file() . "</p>";
$scanned = php_ini_scanned_files();
if ($scanned) {
    echo "<p><strong>Additional .ini files:</strong></p>";
    echo "<pre>" . $scanned . "</pre>";
} else {
    echo "<p>No additional .ini files scanned.</p>";
}
echo "<hr>";

// 7. Test MySQL connection
echo "<h3>7. MySQL Connection Test</h3>";
if (extension_loaded('pdo_mysql')) {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=magento', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color:green;'><strong>✓ Successfully connected to MySQL!</strong></p>";
        
        // Get MySQL version
        $version = $pdo->query('SELECT VERSION()')->fetchColumn();
        echo "<p>MySQL Version: " . htmlspecialchars($version) . "</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'><strong>✗ Connection failed:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    echo "<p style='color:red;'><strong>Cannot test connection - PDO MySQL driver not loaded</strong></p>";
}
echo "<hr>";

// 8. Recommendations
echo "<h3>8. Fix Instructions for XAMPP</h3>";
echo "<div style='background:#f0f0f0; padding:15px; border-left:4px solid #007bff;'>";
echo "<p><strong>To enable PDO MySQL extension in XAMPP:</strong></p>";
echo "<ol>";
echo "<li><strong>Locate your php.ini file:</strong><br>";
echo "Path shown above: <code>" . php_ini_loaded_file() . "</code><br>";
echo "Common locations:<br>";
echo "- <code>C:\\xampp\\php\\php.ini</code> (Windows)<br>";
echo "- <code>/opt/lampp/etc/php.ini</code> (Linux)<br>";
echo "</li>";
echo "<li><strong>Open php.ini in a text editor (as Administrator on Windows)</strong></li>";
echo "<li><strong>Find and uncomment these lines by removing the semicolon (;):</strong><br>";
echo "<code>extension=pdo_mysql</code><br>";
echo "Or on older PHP versions:<br>";
echo "<code>extension=php_pdo_mysql.dll</code> (Windows)<br>";
echo "<code>extension=php_pdo_mysql.so</code> (Linux)<br>";
echo "</li>";
echo "<li><strong>Also ensure PDO is enabled:</strong><br>";
echo "<code>extension=pdo</code><br>";
echo "</li>";
echo "<li><strong>Save the file and restart Apache from XAMPP Control Panel</strong></li>";
echo "<li><strong>Refresh this page to verify the fix</strong></li>";
echo "</ol>";

echo "<p><strong>Important Notes for PHP 8.3:</strong></p>";
echo "<ul>";
echo "<li>Make sure you're editing the correct php.ini file (check path above)</li>";
echo "<li>In PHP 8+, the syntax is just <code>extension=pdo_mysql</code> (no .dll or .so)</li>";
echo "<li>Verify the extension file exists in: <code>C:\\xampp\\php\\ext\\php_pdo_mysql.dll</code></li>";
echo "<li>If the file is missing, you may need to reinstall PHP 8.3 or restore it from XAMPP</li>";
echo "</ul>";

echo "<p><strong>Still not working? Try these:</strong></p>";
echo "<ul>";
echo "<li>Check if XAMPP is using multiple PHP installations</li>";
echo "<li>Verify Apache is using PHP 8.3 (check phpinfo())</li>";
echo "<li>Check Apache error logs for specific errors</li>";
echo "<li>Make sure the extension_dir in php.ini points to the correct folder</li>";
echo "</ul>";
echo "</div>";
?>
