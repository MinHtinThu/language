<?php
include 'sessionSecure.php';
$username = $_SESSION['username'];
$contents = file_get_contents('../data/questions.json');
$questiondata = json_decode($contents, true);
$sortedQData = getAllQuestions($questiondata); // Priority Sort
$votedQData = getAllVotedQuestions($username);

echo json_encode([
    "Questions" => $sortedQData,
    "Votes" => $votedQData
]);

function getAllQuestions($questiondata)
{
    usort($questiondata['Questions'], function ($a, $b) {
        return $b['totalVote'] <=> $a['totalVote'];
    });
    return $questiondata['Questions'];
}
//Get Questions ID for the questions current user voted
function getAllVotedQuestions($username)
{
    $voteFile = '../data/vote.json'; // adjust as needed

    if (!file_exists($voteFile)) {
       
        return []; // no votes yet
    }

    $voteData = json_decode(file_get_contents($voteFile), true);

    if (!isset($voteData['Votes'])) {
        
        return [];
    }

    $votedIDs = [];

    foreach ($voteData['Votes'] as $vote) {

        if ($vote['username'] == $username) {

            $votedIDs[] = $vote['questionID'];
        }
    }
    
    return array_values($votedIDs);
}
