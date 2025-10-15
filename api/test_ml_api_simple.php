<?php
// Simple test to check if the ML insights API is working
session_start();

// Simulate admin session for testing
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';

echo "<h2>ML Insights API Test</h2>";

// Test 1: Check if API file exists
if (file_exists('get_ml_insights_enhanced.php')) {
    echo "<p>✅ get_ml_insights_enhanced.php exists</p>";
} else {
    echo "<p>❌ get_ml_insights_enhanced.php not found</p>";
    exit;
}

// Test 2: Check if ARIMA forecaster exists
if (file_exists('includes/arima_forecaster.php')) {
    echo "<p>✅ includes/arima_forecaster.php exists</p>";
} else {
    echo "<p>❌ includes/arima_forecaster.php not found</p>";
    exit;
}

// Test 3: Check database connection
include 'includes/conn.php';
if ($conn && !$conn->connect_error) {
    echo "<p>✅ Database connection successful</p>";
    echo "<p>Database: " . $conn->query("SELECT DATABASE()")->fetch_row()[0] . "</p>";
} else {
    echo "<p>❌ Database connection failed: " . ($conn->connect_error ?? 'Unknown error') . "</p>";
    exit;
}

// Test 4: Check required tables
$tables = ['transactions', 'livestock_poultry', 'pharmaceuticals'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result && $result->num_rows > 0) {
        $count = $conn->query("SELECT COUNT(*) as count FROM $table")->fetch_assoc()['count'];
        echo "<p>✅ Table '$table' exists with $count records</p>";
    } else {
        echo "<p>❌ Table '$table' does not exist</p>";
    }
}

// Test 5: Try to call the API
echo "<h3>Testing API Call:</h3>";
ob_start();
include 'get_ml_insights_enhanced.php';
$api_output = ob_get_clean();

$json_data = json_decode($api_output, true);

if ($json_data) {
    if (isset($json_data['success']) && $json_data['success']) {
        echo "<p>✅ API call successful!</p>";
        echo "<h4>Available Insights:</h4>";
        echo "<ul>";
        foreach ($json_data['insights'] as $key => $insight) {
            echo "<li>$key: " . (isset($insight['title']) ? $insight['title'] : 'Available') . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>❌ API returned error: " . ($json_data['error'] ?? 'Unknown error') . "</p>";
    }
} else {
    echo "<p>❌ API did not return valid JSON</p>";
    echo "<h4>Raw Output:</h4>";
    echo "<pre>" . htmlspecialchars($api_output) . "</pre>";
}

echo "<hr>";
echo "<p><a href='debug_ml_insights_live.php'>Run Full Diagnostics</a></p>";
echo "<p><a href='generate_ml_sample_data.php'>Generate Sample Data</a></p>";
?>
