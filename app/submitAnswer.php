<?php
session_start();
// Check if user is staff and logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'staff') {
    $response = ["status" => false, "message" => "Unauthorized access"];
    echo json_encode($response);
    exit;
}

// Log request data to help with debugging
error_log("Submit Answer Request: " . json_encode($_POST));

// Check if the request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response = ["status" => false, "message" => "Invalid request method"];
    echo json_encode($response);
    exit;
}

// Check if required parameters are provided
if (!isset($_POST['questionId']) || !isset($_POST['answer'])) {
    $response = ["status" => false, "message" => "Missing required parameters"];
    echo json_encode($response);
    exit;
}

$questionId = htmlspecialchars($_POST['questionId']);
$answer = htmlspecialchars($_POST['answer']);

// Read questions data
$questionsFile = '../data/questions.json';
if (!file_exists($questionsFile)) {
    $response = ["status" => false, "message" => "Questions database not found"];
    echo json_encode($response);
    exit;
}

try {
    $questionsData = json_decode(file_get_contents($questionsFile), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Error decoding questions data: " . json_last_error_msg());
    }
    
    // Check if Questions array exists - note the capital Q to match the JSON structure
    if (!isset($questionsData['Questions']) || !is_array($questionsData['Questions'])) {
        throw new Exception("Invalid questions data format");
    }
    
    $questionUpdated = false;
    
    // Loop through questions to find the one to update - use 'Questions' with capital Q
    foreach ($questionsData['Questions'] as &$question) {
        if ($question['questionID'] == $questionId) {
            $question['answer'] = $answer;
            $question['answeredBy'] = $_SESSION['username'];
            $question['answerDate'] = date('Y-m-d H:i:s');
            $questionUpdated = true;
            break;
        }
    }
    
    // If question was found and updated
    if ($questionUpdated) {
        // Save the updated questions back to the file
        $result = file_put_contents($questionsFile, json_encode($questionsData, JSON_PRETTY_PRINT));
        if ($result === false) {
            throw new Exception("Failed to write to questions file");
        }
        $response = ["status" => true, "message" => "Answer submitted successfully"];
    } else {
        $response = ["status" => false, "message" => "Question not found"];
    }
} catch (Exception $e) {
    error_log("Error in submitAnswer.php: " . $e->getMessage());
    $response = ["status" => false, "message" => "Server error: " . $e->getMessage()];
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
