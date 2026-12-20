function initAdmin() {
    initAdminSavedTeams();
}

/* USERS LIST */

/* SAVED TEAMS LIST */

function initAdminSavedTeams() {
    showUserTeams(0);
}

function showUserTeams(userID = ACTIVEUSER) {
    userID = +userID; // make sure the ID is a number in case it's passed in as a string
    const username = USERSLIST[userID].username;
    const teams = USERSSAVEDTEAMS[userID];

    const rowTemplate = HTMLTEMPLATES.adminTeamRow, pokemonTemplate = HTMLTEMPLATES.basicPokemonListItem, deleteButtonTemplate = HTMLTEMPLATES.adminDeleteButton;

    ACTIVEUSER = userID;
    TEAMSUSERNAME.innerHTML = username;

    let html = TEAMSHEADER;

    if (teams.length == 0) {
        html += HTMLTEMPLATES.adminNoTeamsRow;
    } else {
        for (let i = 0; i < teams.length; i++) {
            let team = teams[i];

            let teamPokemon = team.pokemon.map(id => +id);
            let teamPokemonHTML = '';
            teamPokemon.forEach(id => {
                let pokemon = POKEMONDATA[id];
                let pokemonHTML = pokemonTemplate.replace('DEXID', pokemon.dexid);
                pokemonHTML = pokemonHTML.replace('SPECIESNAME', pokemon.name);
                teamPokemonHTML += pokemonHTML;
            });

            // I know I could technically replace both IDs in one line with regex, but I get DEEPLY confused by regex, so two lines it is
            let rowHTML = rowTemplate.replace('_ID', i);
            rowHTML = rowHTML.replace('_ID', i);
            rowHTML = rowHTML.replace('TEAMNAME', team.name);
            rowHTML = rowHTML.replace('TEAMTIME', team.userTime.replace(' ', '<br>'));
            rowHTML = rowHTML.replace('POKEMON', teamPokemonHTML);
            rowHTML = rowHTML.replace('DELETEBUTTON', deleteButtonTemplate);

            html += rowHTML;
        }
    }

    TEAMSTABLE.innerHTML = html;
}

function showDeleteConfirmation(deleteButton) {
    let parentRow = deleteButton.parentElement.parentElement;
    let id = +parentRow.getAttribute('data-id');

    DELETINGID = id;
    
    let username = USERSLIST[ACTIVEUSER].username;
    let teamName = USERSSAVEDTEAMS[ACTIVEUSER][id].name;
    DELETEELEMENTS.TARGET.innerHTML = `${username}'s<br>team <b>${teamName}</b>`;

    DELETEMODAL.style.display = "block";
}

function cancelDeletion() {
    DELETINGID = -1;
    DELETEMODAL.style.display = "none";
}

function confirmDeletion() {
    let userID = ACTIVEUSER;
    let teamID = DELETINGID;
    deleteSavedTeam(userID, teamID);

    cancelDeletion();
}

function deleteSavedTeam(userID, teamID) {
    let username = USERSLIST[userID].username;
    callAJAX('php/updateSavedTeams.php?updateType=delete&username=' + username + '&id=' + teamID, ajaxCallDebugMessage);

    USERSSAVEDTEAMS[userID].splice(teamID, 1);

    showUserTeams();
}