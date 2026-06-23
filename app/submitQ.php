<?php
include 'sessionSecure.php';
$question = $_POST['question'];
$bannedWordsFile = "../data/banned_words.txt";
$bannedWords = loadBannedWords($bannedWordsFile); // Read banned words from JSON
//print_r($bannedWords);
if (filterBannedWord($question, $bannedWords)) {
    echo "Your question contains banned words";
} else
    submitQuestion($question);

//To load banned words from JSON
function loadBannedWords($bannedWordsFile)
{
    $bannedwords = [];
    if (!file_exists($bannedWordsFile))
        echo "File not found";
    $words = file($bannedWordsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($words as $line) {
        //removing spaces
        $line = trim($line);
        if (strpos($line, '#') !== 0)
            $bannedwords[] = strtolower($line);
    }
    return $bannedwords;
}

//To filter banned words
function filterBannedWord($question, $bannedWords)
{
    $question = strtolower($question);
    foreach ($bannedWords as $banned) {
        if (strpos($question, $banned) !== false) {
            return true;
        }
    }
    return false;
}

//Store Question to JSON
function submitQuestion($question)
{
    $questionFile = "../data/questions.json";
    //Get contents of JSON file
    $questionData = json_decode(file_get_contents($questionFile),true);
    //print_r($questionData);
   
    // // Determine the next Question ID for auto increment
    if (empty($questionData['Questions'])) {
        $nextId = 1;
    } else {
        $lastQuestion = end($questionData['Questions']);
        $lastID = $lastQuestion['questionID'];
        $nextId = $lastID + 1;
    }
    //Prepare new data as php array
    $newQuestion = ["questionID" => $nextId, "username" => $_SESSION['username'], "moduleCode" => $_POST['module'], "question" =>  $_POST['question'], "answer" => "", "totalVote" => 0];
    //Append data to existing JSON data
    $questionData['Questions'][] = $newQuestion;
    //Write the contents
    file_put_contents($questionFile, json_encode($questionData, JSON_PRETTY_PRINT));
    echo "success";
}
