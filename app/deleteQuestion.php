<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo "You must be logged in to delete questions";
    exit;
}

// Check if required parameter is set
if (!isset($_POST['questionID'])) {
    echo "Missing required parameter";
    exit;
}

$questionID = $_POST['questionID'];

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
    foreach ($data['Questions'] as $index => $question) {
        if (strval($question['questionID']) === strval($questionID)) {
            // Verify that this is the user's own question
            if ($question['username'] !== $_SESSION['username']) {
                echo "You can only delete your own questions";
                exit;
            }

            // Verify that the question is unanswered
            if ($question['answer'] !== "") {
                echo "You cannot delete answered questions";
                exit;
            }

            // Remove the question
            unset($data['Questions'][$index]);
            $data['Questions'] = array_values($data['Questions']); // Re-index the array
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
    error_log("Error in deleteQuestion.php: " . $e->getMessage());
    echo "An error occurred while deleting the question";
}
?>
