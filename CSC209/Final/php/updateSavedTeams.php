<?php
session_start();

require 'file.php';
require 'savedTeamData.php';

$TEAMSFOLDER = '../data/userteams';

$username = '';
if (isset($_REQUEST['username'])) {
    $username = $_REQUEST['username'];
} else if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
}

if ($username != '') {
    $updateType = $_REQUEST['updateType'];
    $teamID = $teamName = $pokeString = '';
    if (isset($_REQUEST['id'])) {
        $teamID = (int) $_REQUEST['id'];
    }
    if (isset($_REQUEST['name'])) {
        $teamName = $_REQUEST['name'];
    }
    if (isset($_REQUEST['pokemon'])) {
        $pokeString = $_REQUEST['pokemon'];
    }

    $pokemon = [];
    if ($pokeString != '') {    
        $pokemon = explode('-', $pokeString);
        foreach ($pokemon as &$id) {
            $id = (int) $id;
        }
    }

    switch ($updateType) {
        case 'create':
            createSavedTeam($teamName, $pokemon, $username);
            echo "updateSavedTeams.php -- created team $teamName for user $username!";
            break;

        case 'edit':
            editSavedTeam($teamID, $teamName, $pokemon, $username);
            echo "updateSavedTeams.php -- edited team $teamID with new name $teamName for user $username!";
            break;

        case 'rename':
            renameSavedTeam($teamID, $teamName, $username);
            echo "updateSavedTeams.php -- renamed team $teamID to $teamName for user $username!";
            break;

        case 'delete':
            deleteSavedTeam($teamID, $username);
            echo "updateSavedTeams.php -- deleted team $teamID for user $username!";
            break;

        default:
            echo 'updateSavedTeams.php -- error: invalid updateType ' . $updateType;
    }
} else {
    echo 'updateSavedTeams.php -- error: no username set';
}
?>