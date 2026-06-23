<?php
// File to manage modules (add, update)
session_start();

// Check if user is staff
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    $response = ["status" => false, "message" => "Unauthorized access"];
    echo json_encode($response);
    exit;
}

// Store the current user for permission checks
$currentUser = $_SESSION['username'];

// Log POST data for debugging
error_log("manageModule.php POST data: " . print_r($_POST, true));

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response = ["status" => false, "message" => "Invalid request method"];
    echo json_encode($response);
    exit;
}

// Check if action is set
if (!isset($_POST['action'])) {
    $response = ["status" => false, "message" => "No action specified"];
    echo json_encode($response);
    exit;
}

$action = $_POST['action'];

// Handle different actions
switch ($action) {
    case 'add':
        addModule();
        break;
    case 'update':
        updateModule();
        break;
    default:
        $response = ["status" => false, "message" => "Invalid action"];
        echo json_encode($response);
        break;
}

// Function to add a new module
function addModule() {
    global $currentUser;
    
    // Check required parameters
    if (!isset($_POST['code']) || !isset($_POST['name'])) {
        $response = ["status" => false, "message" => "Missing required parameters"];
        echo json_encode($response);
        exit;
    }
    
    $moduleCode = htmlspecialchars(trim($_POST['code']));
    $moduleName = htmlspecialchars(trim($_POST['name']));
    $moduleTutor = isset($_POST['tutor']) ? htmlspecialchars(trim($_POST['tutor'])) : '';
    
    // Force tutor to be the current user for security
    $moduleTutor = $currentUser;
    
    // Basic validation
    if (empty($moduleCode) || empty($moduleName)) {
        $response = ["status" => false, "message" => "Module code and name cannot be empty"];
        echo json_encode($response);
        exit;
    }
    
    // Load existing modules
    $jsonFile = '../data/modules.json';
    if (!file_exists($jsonFile)) {
        $response = ["status" => false, "message" => "Modules database not found at: $jsonFile"];
        echo json_encode($response);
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
        
        error_log("Current modules: " . json_encode($data['modules']));
        
        // Check if module code already exists
        $moduleExists = false;
        foreach ($data['modules'] as $module) {
            if ($module['code'] === $moduleCode) {
                $moduleExists = true;
                break;
            }
        }
        
        if ($moduleExists) {
            $response = ["status" => false, "message" => "Module code already exists: $moduleCode"];
            echo json_encode($response);
            exit;
        }
        
        // Add new module
        $newModule = [
            "code" => $moduleCode,
            "name" => $moduleName,
            "tutor" => $moduleTutor
        ];
        
        $data['modules'][] = $newModule;
        
        // Save back to file
        $jsonData = json_encode($data, JSON_PRETTY_PRINT);
        if ($jsonData === false) {
            throw new Exception("Error encoding modules data: " . json_last_error_msg());
        }
        
        $result = file_put_contents($jsonFile, $jsonData);
        if ($result === false) {
            throw new Exception("Failed to write to modules file");
        }
        
        error_log("Successfully saved modules file. Bytes written: $result");
        $response = ["status" => true, "message" => "Module added successfully"];
        
    } catch (Exception $e) {
        error_log("Error in manageModule.php: " . $e->getMessage());
        $response = ["status" => false, "message" => "Server error: " . $e->getMessage()];
    }
    
    echo json_encode($response);
}

// Function to update an existing module
function updateModule() {
    global $currentUser;
    
    // Check required parameters
    if (!isset($_POST['code']) || !isset($_POST['name'])) {
        $response = ["status" => false, "message" => "Missing required parameters"];
        echo json_encode($response);
        exit;
    }
    
    $moduleCode = htmlspecialchars(trim($_POST['code']));
    $moduleName = htmlspecialchars(trim($_POST['name']));
    $moduleTutor = isset($_POST['tutor']) ? htmlspecialchars(trim($_POST['tutor'])) : '';
    
    // Basic validation
    if (empty($moduleCode) || empty($moduleName)) {
        $response = ["status" => false, "message" => "Module code and name cannot be empty"];
        echo json_encode($response);
        exit;
    }
    
    // Load existing modules
    $jsonFile = '../data/modules.json';
    if (!file_exists($jsonFile)) {
        $response = ["status" => false, "message" => "Modules database not found at: $jsonFile"];
        echo json_encode($response);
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
        
        error_log("Current modules: " . json_encode($data['modules']));
        
        // Find the module to update
        $moduleFound = false;
        $isAuthorized = false;
        
        foreach ($data['modules'] as &$module) {
            if ($module['code'] === $moduleCode) {
                $moduleFound = true;
                
                // Check if current user is the tutor of this module
                if (isset($module['tutor']) && $module['tutor'] === $currentUser) {
                    $isAuthorized = true;
                    
                    // Update module data
                    $module['name'] = $moduleName;
                    $module['tutor'] = $moduleTutor; // Allow tutor to be updated
                    
                    error_log("Updated module: $moduleCode to name: $moduleName and tutor: $moduleTutor");
                }
                break;
            }
        }
        
        if (!$moduleFound) {
            $response = ["status" => false, "message" => "Module not found: $moduleCode"];
            echo json_encode($response);
            exit;
        }
        
        if (!$isAuthorized) {
            $response = ["status" => false, "message" => "Permission denied: You can only edit modules where you are the tutor"];
            echo json_encode($response);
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
        
        error_log("Successfully saved modules file. Bytes written: $result");
        $response = ["status" => true, "message" => "Module updated successfully"];
        
    } catch (Exception $e) {
        error_log("Error in manageModule.php: " . $e->getMessage());
        $response = ["status" => false, "message" => "Server error: " . $e->getMessage()];
    }
    
    echo json_encode($response);
}
?>
