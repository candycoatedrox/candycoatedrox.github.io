<?php
session_start();

require 'file.php';
require 'savedTeamData.php';

$USERSFILE = '../data/users.json';
if (isset($_SESSION['userID'])) {
    $userid = $_SESSION['userID'];
    $favsString = $_REQUEST['favorites'];
    $favorites = [];
    if ($favsString != '') {    
        $favorites = explode('-', $favsString);
        foreach ($favorites as &$fav) {
            $fav = (int) $fav;
        }
    }

    writeUserFavorites($favorites, $userid);

    echo 'writeUserFavorites.php -- wrote favorites ' . json_encode($favorites) . ' to user ' . $userid . '!';
} else {
    echo 'writeUserFavorites.php -- error: no user id set';
}
?>