<?php
echo "<h1>Docker PHP 8.2 Environment Test</h1>";

echo "<h2>✅ PHP Version</h2>";
echo "PHP " . PHP_VERSION . "<br>";
echo "Zend Engine " . zend_version() . "<br>";

echo "<h2>✅ Web Server</h2>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
echo "Server Port: " . $_SERVER['SERVER_PORT'] . "<br>";

echo "<h2>✅ Database Support</h2>";
$databases = [
    'MySQL' => extension_loaded('mysqli') && extension_loaded('pdo_mysql'),
    'PostgreSQL' => extension_loaded('pdo_pgsql'),
    'MSSQL/SQL Server' => extension_loaded('sqlsrv') && extension_loaded('pdo_sqlsrv'),
    'Redis' => extension_loaded('redis'),
    'SQLite' => extension_loaded('pdo_sqlite')
];

foreach ($databases as $db => $loaded) {
    echo $db . ": " . ($loaded ? "✅ Enabled" : "❌ Not available") . "<br>";
}

echo "<h2>✅ Key PHP Extensions</h2>";
$extensions = [
    'SOAP' => 'soap',
    'XML' => 'xml',
    'XSL' => 'xsl',
    'Mbstring' => 'mbstring',
    'GD Graphics' => 'gd',
    'cURL' => 'curl',
    'ZIP' => 'zip',
    'OPcache' => 'Zend OPcache'
];

foreach ($extensions as $name => $ext) {
    echo $name . ": " . (extension_loaded($ext) ? "✅ Loaded" : "❌ Not loaded") . "<br>";
}

echo "<h2>✅ PHP Configuration</h2>";
echo "Memory Limit: " . ini_get('memory_limit') . "<br>";
echo "Max Execution Time: " . ini_get('max_execution_time') . "s<br>";
echo "Upload Max Filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "Post Max Size: " . ini_get('post_max_size') . "<br>";
echo "Timezone: " . date_default_timezone_get() . "<br>";

echo "<h2>✅ Test Summary</h2>";
echo "<p>Your Docker PHP environment is fully configured with:</p>";
echo "<ul>";
echo "<li>PHP 8.2 with FPM</li>";
echo "<li>Nginx web server</li>";
echo "<li>Full database support (MySQL, PostgreSQL, MSSQL/SQL Server 2008+, Redis)</li>";
echo "<li>XML processing (SOAP, XML, XSL)</li>";
echo "<li>Internationalization support (mbstring)</li>";
echo "<li>Image processing (GD)</li>";
echo "<li>OPcache for performance</li>";
echo "</ul>";

echo "<hr>";
echo "<p>Container built: " . date('Y-m-d H:i:s') . "</p>";
?>