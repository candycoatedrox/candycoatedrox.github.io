<?php
function readJSONFromFile($path) {
    $jsonString = file_get_contents($path);
    return json_decode($jsonString);
}

function convertDataForJS($data) {
    $jsonString = json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    return str_replace("'", "\'", $jsonString);
}

function writeJSONToFile($data, $path) {
    $jsonString = json_encode($data, JSON_PRETTY_PRINT);
    file_put_contents($path, $jsonString);
}

function updateLoggedTimes($usersFile, $userID) {
    
}
?>