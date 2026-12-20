<?php
session_start();

require 'file.php';

$USERSFILE = "../data/users.json";
$TEAMSFOLDER = "../data/userteams";
$ENTRYWEB = "../entry.html.php";
$TARGETWEB = "../builder.html.php";
//$TARGETWEB = "../home.html.php";
$ADMINWEB = "../admin.html.php";
?>

<h1>Login validation pending...</h1>

<?php
    error_log('.... Running validate.php');
    $usersList = readJSONFromFile($USERSFILE);

    $currentUsername = $_POST['username'];
    $currentPassword = $_POST['password'];
    $currentID = 0;

    if (is_dir($TEAMSFOLDER)) {
        // Find user with matching username and password
        foreach ($usersList as $user) {
            error_log(".... user: ".json_encode($user));
            if ($user -> username == $currentUsername) {
                if ($user -> password == $currentPassword) {
                    if (!is_file($TEAMSFOLDER . '/teams-' . $currentUsername . '.json')) {
                        error_log('.... user teams file does not exist, creating file');
                        
                        $filePath = $TEAMSFOLDER . '/teams-' . $newUsername . '.json';
                        $file = fopen($filePath, 'w');
                        fwrite($file, '[]');
                        fclose($file);
                        error_log('.... created file ' . $filePath);
                    }

                    $_SESSION['userID'] = $currentID;
                    $_SESSION['username'] = $currentUsername;
                    $_SESSION['userIsAdmin'] = $user -> ADMINUSER;

                    if ($user -> ADMINUSER) {
                        header('Location: ' . $ADMINWEB);
                    } else {
                        header('Location: ' . $TARGETWEB);
                    }
                    exit();
                } else {
                    error_log('.... incorrect password');
                    header("Location: " . $ENTRYWEB . "?loginstate=1");
                    exit();
                }
            }

            $currentID++;
        }

        error_log('.... incorrect username');
        header("Location: " . $ENTRYWEB . "?loginstate=1");
    } else {
        error_log('.... ERROR: Teams folder does not exist!');
    }
?>