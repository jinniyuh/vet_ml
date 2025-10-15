<?php
session_start();
include 'includes/conn.php';
include 'includes/arima_forecaster.php';

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized access - Please login as admin first");
}

header('Content-Type: application/json');

$diagnostics = [
    'database_connection' => false,
    'database_name' => '',
    'required_tables' => [],
    'table_data_counts' => [],
    'arima_forecaster' => false,
    'api_file_exists' => false,
    'sample_data_check' => [],
    'errors' => [],
    'recommendations' => []
];

try {
    // Test database connection
    if ($conn && !$conn->connect_error) {
        $diagnostics['database_connection'] = true;
        $diagnostics['database_name'] = $conn->query("SELECT DATABASE()")->fetch_row()[0];
    } else {
        $diagnostics['errors'][] = "Database connection failed: " . ($conn->connect_error ?? 'Unknown error');
    }
    
    // Check required tables for ML Insights
    $required_tables = ['transactions', 'livestock_poultry', 'pharmaceuticals'];
    
    foreach ($required_tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            $diagnostics['required_tables'][$table] = true;
            
            // Count records in each table
            $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
            if ($count_result) {
                $count_data = $count_result->fetch_assoc();
                $diagnostics['table_data_counts'][$table] = $count_data['count'];
            }
        } else {
            $diagnostics['required_tables'][$table] = false;
            $diagnostics['errors'][] = "Table '$table' does not exist";
        }
    }
    
    // Check if get_ml_insights_enhanced.php exists
    if (file_exists('get_ml_insights_enhanced.php')) {
        $diagnostics['api_file_exists'] = true;
    } else {
        $diagnostics['errors'][] = "get_ml_insights_enhanced.php file not found";
    }
    
    // Test ARIMA forecaster initialization
    try {
        $forecaster = new VeterinaryForecaster($conn);
        $diagnostics['arima_forecaster'] = true;
        
        // Test pharmaceutical demand forecast
        $pharma_test = $forecaster->forecastPharmaceuticalDemand(null, 3);
        if (isset($pharma_test['error'])) {
            $diagnostics['errors'][] = "Pharmaceutical forecast error: " . $pharma_test['error'];
        } else {
            $diagnostics['sample_data_check']['pharmaceutical'] = [
                'historical_count' => count($pharma_test['historical'] ?? []),
                'forecast_count' => count($pharma_test['forecast'] ?? []),
                'has_data' => !empty($pharma_test['historical'])
            ];
        }
        
        // Test livestock population forecast
        $livestock_test = $forecaster->forecastLivestockPopulation('Livestock', 3);
        if (isset($livestock_test['error'])) {
            $diagnostics['errors'][] = "Livestock forecast error: " . $livestock_test['error'];
        } else {
            $diagnostics['sample_data_check']['livestock'] = [
                'historical_count' => count($livestock_test['historical'] ?? []),
                'forecast_count' => count($livestock_test['forecast'] ?? []),
                'has_data' => !empty($livestock_test['historical'])
            ];
        }
        
    } catch (Exception $e) {
        $diagnostics['arima_forecaster'] = false;
        $diagnostics['errors'][] = "ARIMA forecaster error: " . $e->getMessage();
    }
    
    // Check data sufficiency
    $transactions_count = $diagnostics['table_data_counts']['transactions'] ?? 0;
    $livestock_count = $diagnostics['table_data_counts']['livestock_poultry'] ?? 0;
    $pharma_count = $diagnostics['table_data_counts']['pharmaceuticals'] ?? 0;
    
    if ($transactions_count < 10) {
        $diagnostics['errors'][] = "Insufficient transaction data for forecasting (need at least 10 records, found $transactions_count)";
        $diagnostics['recommendations'][] = "Generate sample transaction data";
    }
    
    if ($livestock_count < 5) {
        $diagnostics['errors'][] = "Insufficient livestock data for forecasting (need at least 5 records, found $livestock_count)";
        $diagnostics['recommendations'][] = "Add more livestock/poultry records";
    }
    
    if ($pharma_count < 3) {
        $diagnostics['errors'][] = "Insufficient pharmaceutical data (found $pharma_count records)";
        $diagnostics['recommendations'][] = "Add pharmaceutical inventory";
    }
    
    // Check for recent data
    if ($transactions_count > 0) {
        $recent_transactions = $conn->query("SELECT COUNT(*) as count FROM transactions WHERE request_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)");
        if ($recent_transactions) {
            $recent_count = $recent_transactions->fetch_assoc()['count'];
            if ($recent_count < 5) {
                $diagnostics['recommendations'][] = "Add more recent transaction data (last 6 months)";
            }
        }
    }
    
} catch (Exception $e) {
    $diagnostics['errors'][] = "General error: " . $e->getMessage();
}

// Add overall status
$diagnostics['overall_status'] = empty($diagnostics['errors']) ? 'HEALTHY' : 'NEEDS_ATTENTION';
$diagnostics['can_generate_insights'] = $diagnostics['arima_forecaster'] && 
                                       $diagnostics['table_data_counts']['transactions'] >= 10 &&
                                       $diagnostics['table_data_counts']['livestock_poultry'] >= 5;

echo json_encode($diagnostics, JSON_PRETTY_PRINT);
?>
