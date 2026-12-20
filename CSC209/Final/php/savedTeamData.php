<?php
// SAVED TEAMS

function getAllUserSavedTeams() {
    global $USERSFILE;
    $allUserTeams = [];
    $usersList = readJSONFromFile($USERSFILE);
    foreach ($usersList as $user) {
        $allUserTeams[] = getUserSavedTeams($user -> username);
    }
    return $allUserTeams;
}

function convertAllUserSavedTeamsForJS() {
    $savedTeams = getAllUserSavedTeams();
    return convertDataForJS($savedTeams);
}

function getUserSavedTeams($user) {
    global $TEAMSFOLDER;
    $teamsFile = $TEAMSFOLDER . '/teams-' . $user . '.json';
    return readJSONFromFile($teamsFile);
}

function convertUserSavedTeamsForJS($user) {
    $savedTeams = getUserSavedTeams($user);
    return convertDataForJS($savedTeams);
}

function getUserSavedTeamNames($user) {
    global $TEAMSFOLDER;
    $teamsFile = $TEAMSFOLDER . '/teams-' . $user . '.json';
    $savedTeams = readJSONFromFile($teamsFile);

    $teamNames = [];
    foreach($savedTeams as $team) {
        $teamNames[] = $team -> name;
    }

    return convertDataForJS($teamNames);
}

function createSavedTeam($teamName, $pokemon, $user) {
    global $TEAMSFOLDER;
    $teamsFile = $TEAMSFOLDER . '/teams-' . $user . '.json';
    $userTeams = readJSONFromFile($teamsFile);
    editSavedTeam(count($userTeams), $teamName, $pokemon, $user);
}

function editSavedTeam($teamID, $teamName, $pokemon, $user) {
    global $TEAMSFOLDER;
    $teamsFile = $TEAMSFOLDER . '/teams-' . $user . '.json';
    $userTeams = readJSONFromFile($teamsFile);

    $time = time();
    $team = [
        'name' => $teamName,
        'timestamp' => $time,
        'userTime' => date('n/j/y H:i', $time) . ' UTC',
        'pokemon' => $pokemon
    ];

    $userTeams[$teamID] = $team;
    writeJSONToFile($userTeams, $teamsFile);
}

function renameSavedTeam($teamID, $teamName, $user) {
    global $TEAMSFOLDER;
    $teamsFile = $TEAMSFOLDER . '/teams-' . $user . '.json';
    $userTeams = readJSONFromFile($teamsFile);

    $time = time();
    $userTeams[$teamID] -> name = $teamName;
    $userTeams[$teamID] -> timestamp = $time;
    $userTeams[$teamID] -> userTime = date('n/j/y H:i', $time) . ' UTC';

    writeJSONToFile($userTeams, $teamsFile);
}

function deleteSavedTeam($teamID, $user) {
    global $TEAMSFOLDER;
    $teamsFile = $TEAMSFOLDER . '/teams-' . $user . '.json';
    $userTeams = readJSONFromFile($teamsFile);

    array_splice($userTeams, $teamID, 1);
    writeJSONToFile($userTeams, $teamsFile);
}

// USER FAVORITES

function getUserFavorites($user) {
    global $USERSFILE;
    $usersList = readJSONFromFile($USERSFILE);
    $favorites = $usersList[$user] -> favorites;
    return json_encode($favorites);
}

function writeUserFavorites($favorites, $user) {
    global $USERSFILE;
    $usersList = readJSONFromFile($USERSFILE);
    $usersList[$user] -> favorites = $favorites;
    writeJSONToFile($usersList, $USERSFILE);
}
?>