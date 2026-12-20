<?php
    require 'userInfoFunctions.php'; 
	require 'init.php';
	
	$USERSFILE="../input/users.json";
	$USERTEMPLATEFILE = "../input/templateUserPage.txt";
	$ALLUSERSFOLDER="../users/";
	$USERSFOLDER="../users/user";
	$USERWEB="../users/user";
	// $USERWEB="http://localhost:8888/Teaching/209WebProgr/F26/Midterm2Project/crt/users/user";
	$ADMINWEB="../html/admin.html.php";
	// $ADMINWEB="http://localhost:8888/Teaching/209WebProgr/F26/Midterm2Project/crt/html/admin.html.php";
	$LOGINWEB="../html/login.html.php";
	$REGISTERWEB="../html/register.html.php";
	// $LOGINWEB="http://localhost:8888/Teaching/209WebProgr/F26/Midterm2Project/crt/html/login.html.php";
?>

<h1>HELLO, I am validating the registration!</h1>

<?php	
	// error_log(".... In validate.php");
    $jsonString =file_get_contents($USERSFILE); 
    $usersObject = json_decode($jsonString);
	$nrRegisteredUsers = computeNrRegisteredUsers($USERSFILE);
	// error_log(".... nrRegisteredUsers: $nrRegisteredUsers");
	
	// error_log('... glob($ALLUSERSFOLDER."user*")'.json_encode(glob($ALLUSERSFOLDER."user*")));
	$nrUserfolders = computeNrUserFolders($ALLUSERSFOLDER);
	// error_log(".... nrUserfolders in $ALLUSERSFOLDER: $nrUserfolders");
	
    $currentUsername = $_POST["username"];
    $currentPassword = $_POST["password"];
    $currUserNumber = 1; 
	
	if (is_dir($ALLUSERSFOLDER)) {
		
		foreach ($usersObject as $user) {
			error_log(".... user: ".json_encode($user));
			if ($user -> username == $currentUsername) {
                header("Location: ".$REGISTERWEB."?registerfailed=true"); 
                exit();
			}
			$currUserNumber = $currUserNumber + 1; 
		}

        $usersObject[] = [
            "username" => $currentUsername,
            "password" => $currentPassword,
            "loggedtimes" => 0
        ];

        // write to users file
        file_put_contents($USERSFILE, json_encode($usersObject, JSON_PRETTY_PRINT));

        // create user folder
        $userPageTemplate = file_get_contents($USERTEMPLATEFILE);
        $folder = $ALLUSERSFOLDER . '/' . $currentUsername;
        if (!is_dir($folder)) {
            mkdir($folder);
            $file = fopen($folder . '/user.html.php', 'w');

            $page = str_replace('USERNAMEHERE', $currentUsername, $userPageTemplate);
            $page = str_replace('NUMBERHERE', $currUserNumber, $page);
            fwrite($file, $page);

            fclose($file);

            error_log('registerUser: created folder ' . $username);
        }

        
        header("Location: ".$LOGINWEB."?registersuccess=true"); 
        exit();

        
	} else {
		error_log(".... All-users folder does not exist.");	
	}
?>