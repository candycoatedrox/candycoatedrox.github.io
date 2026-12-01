<?php
function initUserFolders($usersFile,$allUsersFolder){
	error_log("initUserFolders: YOU MUST IMPLEMENT THIS FUNCTION.");
}

function computeNrRegisteredUsers($usersFile){
    $jsonString = file_get_contents($usersFile); 
    $usersObject = json_decode($jsonString);
	return count($usersObject);
}

function computeNrUserFolders($allUsersFolder){
	return count(glob($allUsersFolder."/user*"));
}

?>
