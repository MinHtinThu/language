<?php
session_start();

// Check if user is logged in and is staff
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'staff') {
    echo "You must be logged in as staff to delete modules";
    exit;
}

// Check if required parameter is set
if (!isset($_POST['moduleCode'])) {
    echo "Missing required parameter";
    exit;
}

$moduleCode = $_POST['moduleCode'];

// Load modules data
$jsonFile = '../data/modules.json';
if (!file_exists($jsonFile)) {
    echo "Modules database not found";
    exit;
}

try {
    $jsonData = file_get_contents($jsonFile);
    if ($jsonData === false) {
        throw new Exception("Could not read modules file");
    }

    $data = json_decode($jsonData, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Error decoding modules data: " . json_last_error_msg());
    }

    if (!isset($data['modules']) || !is_array($data['modules'])) {
        throw new Exception("Invalid modules data format");
    }

    // Find the module
    $moduleFound = false;
    foreach ($data['modules'] as $index => $module) {
        if ($module['code'] === $moduleCode) {
            // Verify that the current user is the tutor of this module
            if ($module['tutor'] !== $_SESSION['username']) {
                echo "You can only delete modules you are tutoring";
                exit;
            }

            // Remove the module
            unset($data['modules'][$index]);
            $data['modules'] = array_values($data['modules']); // Re-index the array
            $moduleFound = true;
            break;
        }
    }

    if (!$moduleFound) {
        echo "Module not found";
        exit;
    }

    // Save back to file
    $jsonData = json_encode($data, JSON_PRETTY_PRINT);
    if ($jsonData === false) {
        throw new Exception("Error encoding modules data: " . json_last_error_msg());
    }

    $result = file_put_contents($jsonFile, $jsonData);
    if ($result === false) {
        throw new Exception("Failed to write to modules file");
    }

    // Also remove all questions associated with this module
    $questionsFile = '../data/questions.json';
    if (file_exists($questionsFile)) {
        $questionsData = json_decode(file_get_contents($questionsFile), true);
        if (isset($questionsData['Questions'])) {
            $questionsData['Questions'] = array_filter($questionsData['Questions'], function($q) use ($moduleCode) {
                return $q['moduleCode'] !== $moduleCode;
            });
            
            $questionsJson = json_encode($questionsData, JSON_PRETTY_PRINT);
            if ($questionsJson !== false) {
                file_put_contents($questionsFile, $questionsJson);
            }
        }
    }

    echo "success";

} catch (Exception $e) {
    error_log("Error in deleteModule.php: " . $e->getMessage());
    echo "An error occurred while deleting the module";
}
?>
