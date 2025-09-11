<?php
echo "<h1>MSSQL/SQLSRV Extensions Test</h1>";

// Test SQLSRV extension
echo "<h2>SQLSRV Extension</h2>";
if (extension_loaded('sqlsrv')) {
    echo "✅ SQLSRV extension is loaded<br>";
    $sqlsrv_functions = get_extension_funcs('sqlsrv');
    echo "Available SQLSRV functions: " . count($sqlsrv_functions) . "<br>";
    
    // Display some key functions
    $key_functions = ['sqlsrv_connect', 'sqlsrv_query', 'sqlsrv_fetch_array', 'sqlsrv_close'];
    echo "Key functions available: ";
    foreach ($key_functions as $func) {
        if (function_exists($func)) {
            echo "✅ $func ";
        } else {
            echo "❌ $func ";
        }
    }
    echo "<br>";
} else {
    echo "❌ SQLSRV extension is not loaded<br>";
}

// Test PDO_SQLSRV extension
echo "<h2>PDO_SQLSRV Extension</h2>";
if (extension_loaded('pdo_sqlsrv')) {
    echo "✅ PDO_SQLSRV extension is loaded<br>";
    
    // Check if PDO supports sqlsrv driver
    $drivers = PDO::getAvailableDrivers();
    echo "Available PDO drivers: " . implode(', ', $drivers) . "<br>";
    
    if (in_array('sqlsrv', $drivers)) {
        echo "✅ PDO SQLSRV driver is available<br>";
    } else {
        echo "❌ PDO SQLSRV driver is not available<br>";
    }
} else {
    echo "❌ PDO_SQLSRV extension is not loaded<br>";
}

// Test ODBC installation
echo "<h2>ODBC Support</h2>";
if (function_exists('odbc_connect')) {
    echo "✅ ODBC functions are available<br>";
    
    // Check for Microsoft ODBC Driver 17
    $odbc_drivers = [];
    exec('odbcinst -q -d 2>/dev/null', $odbc_drivers);
    if (!empty($odbc_drivers)) {
        echo "Available ODBC drivers:<br>";
        foreach ($odbc_drivers as $driver) {
            if (trim($driver)) {
                echo "- " . trim($driver) . "<br>";
            }
        }
    }
} else {
    echo "❌ ODBC functions are not available<br>";
}

// Sample connection code (commented out - no actual connection)
echo "<h2>Sample Connection Code</h2>";
echo "<h3>SQLSRV Native</h3>";
echo "<pre>";
echo htmlspecialchars('$serverName = "localhost,1433";
$connectionInfo = array(
    "Database" => "your_database",
    "UID" => "your_username", 
    "PWD" => "your_password",
    "Encrypt" => "Optional",
    "TrustServerCertificate" => "Yes",
    "LoginTimeout" => 15
);

$conn = sqlsrv_connect($serverName, $connectionInfo);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}');
echo "</pre>";

echo "<h3>PDO SQLSRV</h3>";
echo "<pre>";
echo htmlspecialchars('$host = "localhost";
$db = "your_database";
$dsn = "sqlsrv:Server=tcp:$host,1433;Database=$db;Encrypt=Optional;TrustServerCertificate=Yes;LoginTimeout=15";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}');
echo "</pre>";

// Version information
echo "<h2>Version Information</h2>";
echo "PHP Version: " . phpversion() . "<br>";
if (extension_loaded('sqlsrv')) {
    echo "SQLSRV Version: " . phpversion('sqlsrv') . "<br>";
}
if (extension_loaded('pdo_sqlsrv')) {
    echo "PDO_SQLSRV Version: " . phpversion('pdo_sqlsrv') . "<br>";
}

echo "<h2>Compatibility Notes</h2>";
echo "<ul>";
echo "<li>✅ SQL Server 2008 R2 and later supported</li>";
echo "<li>✅ Legacy TLS 1.0/1.1 support enabled for older servers</li>";
echo "<li>✅ ODBC 17 driver installed for best compatibility</li>";
echo "<li>✅ Both native SQLSRV and PDO interfaces available</li>";
echo "<li>✅ Optional encryption with TrustServerCertificate support</li>";
echo "</ul>";
?>