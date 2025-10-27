
<?php 
//Database connection, replace with your connection string.. Used PDO

// Check if PDO MySQL extension is loaded
if (!extension_loaded('pdo_mysql')) {
    die('Error: PDO MySQL extension is not loaded. Please enable it in php.ini and restart Apache.');
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=bns", 'root', '');   
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Database Connection Failed: ' . $e->getMessage() . '<br>Please check your database configuration and ensure MySQL is running.');
}
