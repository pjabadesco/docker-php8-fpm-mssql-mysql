<?php
echo "<h1>PHP Extensions Test</h1>";

// Test SOAP extension
echo "<h2>SOAP Extension</h2>";
if (extension_loaded('soap')) {
    echo "✅ SOAP extension is loaded<br>";
    $soap_functions = get_extension_funcs('soap');
    echo "Available SOAP functions: " . count($soap_functions) . "<br>";
} else {
    echo "❌ SOAP extension is not loaded<br>";
}

// Test XML extension
echo "<h2>XML Extension</h2>";
if (extension_loaded('xml')) {
    echo "✅ XML extension is loaded<br>";
    $xml_functions = get_extension_funcs('xml');
    echo "Available XML functions: " . count($xml_functions) . "<br>";
} else {
    echo "❌ XML extension is not loaded<br>";
}

// Test XSL extension  
echo "<h2>XSL Extension</h2>";
if (extension_loaded('xsl')) {
    echo "✅ XSL extension is loaded<br>";
    // Test XSL functionality
    if (class_exists('XSLTProcessor')) {
        echo "✅ XSLTProcessor class is available<br>";
    }
} else {
    echo "❌ XSL extension is not loaded<br>";
}

// Test mbstring extension
echo "<h2>Mbstring Extension</h2>";
if (extension_loaded('mbstring')) {
    echo "✅ Mbstring extension is loaded<br>";
    $mbstring_functions = get_extension_funcs('mbstring');
    echo "Available mbstring functions: " . count($mbstring_functions) . "<br>";
    
    // Test mbstring functionality
    $test_string = "Hello 世界";
    echo "Test string: " . $test_string . "<br>";
    echo "String length (mbstring): " . mb_strlen($test_string) . "<br>";
    echo "String encoding: " . mb_detect_encoding($test_string) . "<br>";
} else {
    echo "❌ Mbstring extension is not loaded<br>";
}

// Test SimpleXML extension (usually bundled with XML)
echo "<h2>SimpleXML Extension</h2>";
if (extension_loaded('SimpleXML')) {
    echo "✅ SimpleXML extension is loaded<br>";
    
    // Test SimpleXML functionality
    $xml_string = '<?xml version="1.0"?><root><item>test</item></root>';
    try {
        $xml = simplexml_load_string($xml_string);
        echo "✅ SimpleXML parsing works: " . $xml->item . "<br>";
    } catch (Exception $e) {
        echo "❌ SimpleXML parsing failed: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ SimpleXML extension is not loaded<br>";
}

echo "<h2>All Loaded Extensions</h2>";
$extensions = get_loaded_extensions();
sort($extensions);
echo "<p>Total loaded extensions: " . count($extensions) . "</p>";
echo "<ul>";
foreach ($extensions as $extension) {
    echo "<li>" . $extension . "</li>";
}
echo "</ul>";
?>