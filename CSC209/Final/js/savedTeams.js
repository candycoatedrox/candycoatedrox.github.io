function initSavedTeams() {
    updateNoTeamsNotice();
    showTeamDetails(-1);
}

function updateNoTeamsNotice() {
    if (USERSAVEDTEAMS.length == 0) {
        NOTEAMSNOTICE.style.display = 'block';
    } else {
        NOTEAMSNOTICE.style.display = 'none';
    }
}

function showTeamDetails(i) {
    ACTIVETEAM = i;
    TEAMDETAILS.LOADID.value = i;

    if (ACTIVETEAM == -1) {
        TEAMDETAILS.NONESELECTED.style.display = "block";
        TEAMDETAILS.DETAILS.style.display = "none";
    } else {
        TEAMDETAILS.NONESELECTED.style.display = "none";
        TEAMDETAILS.DETAILS.style.display = "block";

        const team = USERSAVEDTEAMS[i];


        // PLACEHOLDER
        let html = '<span class="teamDetailsName">' + team.name + '</span><br>edited ' + team.userTime + '<ul>';
        team.pokemon.forEach(id => {
            let pokemon = POKEMONDATA[id];
            html += '<li class="pokeLink" onclick="changePokemonInfoModal(' + id + ', POKEMONINFOMODAL)">#' + pokemon.dexid + ' ' + pokemon.name + '</li>';
        });
        html += '</ul>';
        
        


        TEAMDETAILS.DETAILSWRAP.innerHTML = html;
    }
}

function renameSavedTeam(i, newName) {
    if (newName == "") {
        showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "The new team name can't be empty.");
        return;
    }

    callAJAX('php/updateSavedTeams.php?updateType=rename&id=' + i + '&name=' + encodeURIComponent(newName), ajaxCallDebugMessage);

    TEAMLISTITEMS[i].querySelector('.listTeamName').innerHTML = newName;
    TEAMDETAILS.DETAILSWRAP.querySelector('.teamDetailsName').innerHTML = newName;
    TEAMDETAILS.RENAMEINPUT.value = "";

    // TODO: figure out how to update the userTime in both the list and details!!
}

function showDeleteConfirmation() {
    if (ACTIVETEAM == -1) {
        showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "You have not selected a team to delete.");
        return;
    }

    DELETEELEMENTS.TEAMNAME.innerHTML = USERSAVEDTEAMNAMES[ACTIVETEAM];
    DELETEMODAL.style.display = "block";
}

function deleteSavedTeam(i) {
    callAJAX('php/updateSavedTeams.php?updateType=delete&id=' + i, ajaxCallDebugMessage);

    TEAMLISTITEMS[i].remove();
    USERSAVEDTEAMS.splice(i,1);
    USERSAVEDTEAMNAMES.splice(i,1);

    if (i >= USERSAVEDTEAMS.length) {
        i = USERSAVEDTEAMS.length - 1;
    }

    updateNoTeamsNotice();
    showTeamDetails(i);
    DELETEMODAL.style.display = "none";

    // TODO: delete team from the HTML list too
}