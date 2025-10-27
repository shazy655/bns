<?php
echo "<h2>PDO Extension Test</h2>";

if (extension_loaded('pdo_mysql')) {
    echo "<p><strong>PDO MySQL is enabled.</strong></p>";
    echo "<p>Available PDO drivers:</p>";
    echo "<pre>";
    print_r(PDO::getAvailableDrivers());
    echo "</pre>";
} else {
    echo "<p style='color:red;'><strong>PDO MySQL is NOT enabled.</strong></p>";
}

// Check if PDO is loaded at all
if (extension_loaded('pdo')) {
    echo "<p style='color:green;'>PDO extension is loaded</p>";
} else {
    echo "<p style='color:red;'>PDO extension is NOT loaded</p>";
}

// Show loaded extensions
echo "<h3>Loaded Extensions:</h3>";
echo "<pre>";
$extensions = get_loaded_extensions();
sort($extensions);
foreach ($extensions as $ext) {
    if (strpos($ext, 'pdo') !== false) {
        echo "<strong>$ext</strong>\n";
    } else {
        echo "$ext\n";
    }
}
echo "</pre>";

// Show PHP configuration
echo "<h3>PHP Configuration Info:</h3>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Configuration File: " . php_ini_loaded_file() . "</p>";

try {
    $pdo = new PDO('mysql:host=localhost;dbname=magento', 'root', '');
    echo "<p style='color:green;'>Successfully connected to MySQL using PDO!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red;'>Connection failed: " . $e->getMessage() . "</p>";
}
?>