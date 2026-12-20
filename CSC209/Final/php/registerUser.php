<?php
require 'file.php';

$USERSFILE = "../data/users.json";
$TEAMSFOLDER = "../data/userteams";
$ENTRYWEB = "../entry.html.php";
?>

<h1>Registration pending...</h1>

<?php
    error_log('.... Running registerUser.php');
    $usersList = readJSONFromFile($USERSFILE);

    $newUsername = $_POST['username'];
    $newPassword = $_POST['password'];

    if (empty($newUsername) || empty($newPassword)) {
        header("Location: " . $ENTRYWEB . "?loginstate=2");
        exit();
    }

    if (is_dir($TEAMSFOLDER)) {
        // Check no user exists with this username
        foreach ($usersList as $user) {
            if ($user -> username == $newUsername) {
                header("Location: " . $ENTRYWEB . "?loginstate=3");
                exit();
            }
        }

        $usersList[] = [
            "ADMINUSER" => false,
            "username" => $newUsername,
            "password" => $newPassword,
            "loggedTimes" => 0,
            "favorites" => []
        ];

        // Write to users file
        writeJSONToFile($usersList, $USERSFILE);

        // Create user teams file
        $filePath = $TEAMSFOLDER . '/teams-' . $newUsername . '.json';
        $file = fopen($filePath, 'w');
        fwrite($file, '[]');
        fclose($file);
        error_log('.... created file ' . $filePath);

        header("Location: " . $ENTRYWEB . "?loginstate=4");
        exit();
    } else {
        error_log('.... ERROR: Teams folder does not exist!');
    }
?>