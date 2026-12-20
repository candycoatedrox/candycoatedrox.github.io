<?php
function initUserFolders($usersFile, $allUsersFolder, $userTemplateFile){
	$userPageTemplate = file_get_contents($userTemplateFile);
    $jsonString = file_get_contents($usersFile); 
    $usersObject = json_decode($jsonString);
	$nrUsers = count($usersObject);
	$nrFolders = computeNrUserFolders($allUsersFolder);

	if ($nrUsers > $nrFolders) {
		for ($i = 0; $i < $nrUsers; $i++) {
			$username = $usersObject[$i]->username;
			$folder = $allUsersFolder . '/' . $username;
			if (!is_dir($folder)) {
				mkdir($folder);
				$file = fopen($folder . '/user.html.php', 'w');

				$page = str_replace('USERNAMEHERE', $username, $userPageTemplate);
				$page = str_replace('NUMBERHERE', $i+1, $page);
				fwrite($file, $page);

				fclose($file);

				error_log('initUserFolders: created folder ' . $username);
			}
		}
	} else if ($nrUsers < $nrFolders) {
		for ($i = $nrUsers; $i < $nrFolders; $i++) {
			$username = $usersObject[$i]->username;
			$folder = $allUsersFolder . '/' . $username;
			if (is_dir($folder)) {
				$files = glob($folder . '/*');
				foreach ($files as $file) {
					unlink($file);
				}
				rmdir($folder);
			}
		}
	}
}

function computeNrRegisteredUsers($usersFile){
    $jsonString = file_get_contents($usersFile); 
    $usersObject = json_decode($jsonString);
	return count($usersObject);
}

function computeNrUserFolders($allUsersFolder){
	return count(glob($allUsersFolder."/*"));
}

?>
