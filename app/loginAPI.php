<?php
session_start();
$contents = file_get_contents('../data/users.json');
$userdata = json_decode($contents,true);
//For Login Validation Process
$inputUser = htmlspecialchars($_POST['username']);
$inputPass = htmlspecialchars($_POST['password']);;
$valid = false;

foreach ($userdata['users'] as $user) {
    if ($user['username'] === $inputUser && $user['password'] === $inputPass) {
        $valid = true;
        $response = ["status" => true , "role" => $user['role']];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] =$user['role'];
        echo json_encode($response);
        break;
    }
}

if (!$valid) {
    $response = ["status" => false];
        echo json_encode($response);
}
