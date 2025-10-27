<?php
echo "<h1>Missing php.ini File - Diagnostic & Fix</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .warning { color: orange; font-weight: bold; }
    .info { background: #e7f3ff; padding: 15px; margin: 15px 0; border-left: 4px solid #007cba; }
    .critical { background: #ffebee; padding: 15px; margin: 15px 0; border-left: 4px solid #f44336; }
    pre { background: #f8f8f8; padding: 10px; border: 1px solid #ddd; overflow-x: auto; }
    code { background: #f0f0f0; padding: 2px 4px; border-radius: 3px; }
</style>";

echo "<div class='critical'>";
echo "<h2>🚨 CRITICAL ISSUE DETECTED</h2>";
echo "<p><strong>Problem:</strong> No php.ini file is being loaded by PHP!</p>";
echo "<p>This is why PDO MySQL and other extensions are not working.</p>";
echo "</div>";

echo "<h2>Current PHP Configuration Status</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Loaded php.ini file:</strong> " . (php_ini_loaded_file() ?: '<span class="error">NONE - This is the problem!</span>') . "</p>";
echo "<p><strong>Additional .ini files:</strong> " . (php_ini_scanned_files() ?: 'None') . "</p>";

// Try to find potential php.ini locations
echo "<h2>Searching for php.ini Files</h2>";
$potential_locations = [
    // Windows XAMPP locations
    'C:\\xampp\\php\\php.ini',
    'C:\\xampp\\php\\php.ini-development',
    'C:\\xampp\\php\\php.ini-production',
    // Linux XAMPP locations
    '/opt/lampp/etc/php.ini',
    '/opt/lampp/etc/php.ini-development',
    '/opt/lampp/etc/php.ini-production',
    // Standard PHP locations
    '/etc/php.ini',
    '/usr/local/etc/php.ini',
    '/etc/php/8.3/apache2/php.ini',
    '/etc/php/8.3/cli/php.ini',
    // Current directory
    './php.ini',
    '../php.ini'
];

$found_files = [];
foreach ($potential_locations as $location) {
    if (file_exists($location)) {
        $found_files[] = $location;
        echo "<p class='success'>✓ Found: $location</p>";
    }
}

if (empty($found_files)) {
    echo "<p class='error'>✗ No php.ini files found in common locations</p>";
} else {
    echo "<div class='info'>";
    echo "<h3>Found php.ini files:</h3>";
    foreach ($found_files as $file) {
        echo "<p>📁 $file</p>";
    }
    echo "</div>";
}

// Show PHP info about configuration
echo "<h2>PHP Configuration Information</h2>";
echo "<p><strong>PHP Binary:</strong> " . (defined('PHP_BINARY') ? PHP_BINARY : 'Unknown') . "</p>";
echo "<p><strong>PHP SAPI:</strong> " . php_sapi_name() . "</p>";
echo "<p><strong>Extension Directory:</strong> " . ini_get('extension_dir') . "</p>";

// Check if we're running under Apache
if (function_exists('apache_get_version')) {
    echo "<p><strong>Apache Version:</strong> " . apache_get_version() . "</p>";
}

echo "<h2>Current Extension Status</h2>";
$critical_extensions = ['pdo', 'pdo_mysql', 'mysqli', 'openssl', 'curl'];
foreach ($critical_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p class='success'>✓ $ext is loaded</p>";
    } else {
        echo "<p class='error'>✗ $ext is NOT loaded</p>";
    }
}

echo "<div class='critical'>";
echo "<h2>🔧 IMMEDIATE SOLUTIONS</h2>";
echo "<h3>Solution 1: Fix XAMPP Configuration (Recommended)</h3>";
echo "<ol>";
echo "<li><strong>Stop Apache</strong> in XAMPP Control Panel</li>";
echo "<li><strong>Locate your XAMPP installation:</strong>";
echo "<ul>";
echo "<li>Windows: Usually <code>C:\\xampp\\</code></li>";
echo "<li>Linux: Usually <code>/opt/lampp/</code></li>";
echo "</ul></li>";
echo "<li><strong>Find the PHP directory:</strong> <code>[XAMPP]/php/</code></li>";
echo "<li><strong>Look for php.ini files:</strong>";
echo "<ul>";
echo "<li><code>php.ini</code> (main config file)</li>";
echo "<li><code>php.ini-development</code> (template)</li>";
echo "<li><code>php.ini-production</code> (template)</li>";
echo "</ul></li>";
echo "<li><strong>If php.ini doesn't exist:</strong> Copy <code>php.ini-development</code> to <code>php.ini</code></li>";
echo "<li><strong>Edit php.ini</strong> and uncomment these lines:";
echo "<pre>";
echo "extension=pdo_mysql\n";
echo "extension=mysqli\n";
echo "extension=openssl\n";
echo "extension=curl";
echo "</pre></li>";
echo "<li><strong>Save the file</strong> and restart Apache</li>";
echo "</ol>";

echo "<h3>Solution 2: Check Apache Configuration</h3>";
echo "<p>Your Apache might not be configured to use the correct PHP or php.ini file.</p>";
echo "<ol>";
echo "<li>Open XAMPP Control Panel</li>";
echo "<li>Click <strong>Config</strong> next to Apache</li>";
echo "<li>Select <strong>httpd.conf</strong></li>";
echo "<li>Look for PHP module loading lines and verify paths</li>";
echo "</ol>";

echo "<h3>Solution 3: Environment Variables (Windows)</h3>";
echo "<p>On Windows, you might need to set the PHPRC environment variable:</p>";
echo "<ol>";
echo "<li>Right-click 'This PC' → Properties → Advanced System Settings</li>";
echo "<li>Click 'Environment Variables'</li>";
echo "<li>Add new system variable: <code>PHPRC</code> = <code>C:\\xampp\\php</code></li>";
echo "<li>Restart XAMPP</li>";
echo "</ol>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>🧪 Test After Fix</h3>";
echo "<p>After implementing a solution:</p>";
echo "<ol>";
echo "<li>Restart Apache in XAMPP</li>";
echo "<li>Refresh this page</li>";
echo "<li>Check if 'Loaded php.ini file' shows a path</li>";
echo "<li>Run your original PDO test</li>";
echo "</ol>";
echo "</div>";

// Create a simple test file content
echo "<h2>Quick Test File</h2>";
echo "<p>Save this as <code>quick_test.php</code> and run it after fixing:</p>";
echo "<pre>";
echo htmlspecialchars('<?php
echo "PHP Version: " . phpversion() . "\n";
echo "php.ini file: " . (php_ini_loaded_file() ?: "NONE") . "\n";
echo "PDO available: " . (extension_loaded("pdo") ? "YES" : "NO") . "\n";
echo "PDO MySQL available: " . (extension_loaded("pdo_mysql") ? "YES" : "NO") . "\n";
?>');
echo "</pre>";
?>