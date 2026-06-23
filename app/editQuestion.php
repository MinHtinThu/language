<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo "You must be logged in to edit questions";
    exit;
}

// Check if required parameters are set
if (!isset($_POST['questionID']) || !isset($_POST['question'])) {
    echo "Missing required parameters";
    exit;
}

$questionID = $_POST['questionID'];
$newQuestion = trim($_POST['question']);

// Validate input
if (empty($newQuestion)) {
    echo "Question cannot be empty";
    exit;
}

// Load questions data
$jsonFile = '../data/questions.json';
if (!file_exists($jsonFile)) {
    echo "Questions database not found";
    exit;
}

try {
    $jsonData = file_get_contents($jsonFile);
    if ($jsonData === false) {
        throw new Exception("Could not read questions file");
    }

    $data = json_decode($jsonData, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Error decoding questions data: " . json_last_error_msg());
    }

    if (!isset($data['Questions']) || !is_array($data['Questions'])) {
        throw new Exception("Invalid questions data format");
    }

    // Find the question
    $questionFound = false;
    foreach ($data['Questions'] as &$question) {
        // Convert both IDs to strings for comparison
        if (strval($question['questionID']) === strval($questionID)) {
            // Verify that this is the user's own question
            if ($question['username'] !== $_SESSION['username']) {
                echo "You can only edit your own questions";
                exit;
            }

            // Verify that the question is unanswered
            if ($question['answer'] !== "") {
                echo "You cannot edit answered questions";
                exit;
            }

            // Update the question text
            $question['question'] = $newQuestion;
            $questionFound = true;
            break;
        }
    }

    if (!$questionFound) {
        echo "Question not found";
        exit;
    }

    // Save back to file
    $jsonData = json_encode($data, JSON_PRETTY_PRINT);
    if ($jsonData === false) {
        throw new Exception("Error encoding questions data: " . json_last_error_msg());
    }

    $result = file_put_contents($jsonFile, $jsonData);
    if ($result === false) {
        throw new Exception("Failed to write to questions file");
    }

    echo "success";

} catch (Exception $e) {
    error_log("Error in editQuestion.php: " . $e->getMessage());
    echo "An error occurred while saving your changes";
}
?>
