<?php
include 'sessionSecure.php';
$questionID = $_POST['questionID'];
$voter = $_SESSION["username"];
voteQuestion($questionID,$voter);
//Vote Question
function voteQuestion($questionID,$voter)
{
    $voteFile = "../data/vote.json";
    $questionFile = "../data/questions.json";
    //Get contents of Question JSON file
    $questionData = json_decode(file_get_contents($questionFile),true);
    //Get contents of Vote JSON file
    $voteData = json_decode(file_get_contents($voteFile),true);
    //Prepare new data as to update Question files as total vote 
    foreach ($questionData['Questions'] as &$question) {
        if ($question['questionID'] == $questionID) {
            $question['totalVote']++;
            break;
        }
    }
    //Update Question JSON for totalVote
    file_put_contents($questionFile, json_encode($questionData, JSON_PRETTY_PRINT));
    //Prepare new data for Vote Entry 
    $newVote = ["questionID" => $questionID, "username" =>$voter];
    //Append data to existing JSON data
    $voteData['Votes'][] = $newVote;
    //Write the contents
    file_put_contents($voteFile, json_encode($voteData, JSON_PRETTY_PRINT));
    echo 'success';
}
