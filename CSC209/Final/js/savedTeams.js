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

        const teamTemplate = HTMLTEMPLATES.teamDetails, pokemonTemplate = HTMLTEMPLATES.teamDetailsPokemon, typeTemplate = HTMLTEMPLATES.browserListItemType;

        const team = USERSAVEDTEAMS[i];

        let listHTML = '';
        for (let i = 0; i < 6; i++) {
            let pokemonHTML = 'EMPTY';
            if (i < team.pokemon.length) {
                let id = team.pokemon[i];
                let pokemon = POKEMONDATA[id];

                let typesHTML = '';
                pokemon.types.forEach(type => {
                    let typeHTML = typeTemplate.replace('TYPENAME', type);
                    typeHTML = typeHTML.replace('TYPELETTER', type.slice(0,1));
                    typesHTML += typeHTML;
                });

                pokemonHTML = pokemonTemplate.replace('_ID', id);
                pokemonHTML = pokemonHTML.replace('IMGSPRITE', pokemon.images.sprite);
                pokemonHTML = pokemonHTML.replace('DEXID', pokemon.dexid);
                pokemonHTML = pokemonHTML.replace('SPECIESNAME', pokemon.name);
                pokemonHTML = pokemonHTML.replace('TYPEDOTS', typesHTML);
            }

            listHTML += '<li>' + pokemonHTML + '</li>';
        }

        let html = teamTemplate.replace('TEAMNAME', team.name);
        html = html.replace('TEAMTIME', team.userTime);
        html = html.replace('POKEMON', listHTML);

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