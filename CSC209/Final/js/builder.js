function initBuilderPage(loadTeamID = -1, loadedTeamIDs = []) {
    initBrowsers();
    initBuilderSavedTeams(loadTeamID, loadedTeamIDs);
}

/* BROWSER */

function initBrowsers() {
    updatePageCounts();

    setBrowserGridPage(0);
    setBrowserListPage(0);
}

function toggleFilterAllBox(isType, isChecked) {
    let targetFilters = (isType) ? INPUT.TYPEFILTERS : INPUT.GENFILTERS;
    targetFilters.forEach(cbox => { cbox.checked = isChecked; });
}

function updateFilterAllBox(isType, changedBox) {
    let isChecked = changedBox.checked;
    let targetAllBox = (isType) ? INPUT.TYPEFILTERALL : INPUT.GENFILTERALL;
    let targetFilters = (isType) ? INPUT.TYPEFILTERS : INPUT.GENFILTERS;
    if (!isChecked) {
        if (targetFilters.some(cbox => cbox.checked)) {
            targetAllBox.checked = false;
        } else {
            changedBox.checked = true; // can't toggle off ALL filters
        }
    } else {
        targetAllBox.checked = targetFilters.every(cbox => cbox.checked);
    }
}

function getFiltersFromPage() {
    let filters = { search: INPUT.SEARCHBAR.value.toLowerCase(), types: [], gens: [], favorites: INPUT.FAVORITES.checked };

    if (!INPUT.TYPEFILTERALL.checked) {
        if (INPUT.TYPEFILTERS.some(cbox => cbox.checked)) {
            INPUT.TYPEFILTERS.forEach(cbox => { if (cbox.checked) filters.types.push(cbox.getAttribute('data-filter')); });
        } else {
            INPUT.TYPEFILTERALL.checked = true;
            toggleFilterAllBox(true, true);
        }
    }
    
    if (!INPUT.GENFILTERALL.checked) {
        if (INPUT.GENFILTERS.some(cbox => cbox.checked)) {
            INPUT.GENFILTERS.forEach(cbox => { if (cbox.checked) filters.gens.push(Number(cbox.getAttribute('data-filter'))); });
        } else {
            INPUT.GENFILTERALL.checked = true;
            toggleFilterAllBox(false, true);
        }
    }

    return filters;
}

function updateBrowserFilters() {
    let newFilters = getFiltersFromPage();

    // no filters have changed
    if (FILTERS.search == newFilters.search && arraysAreEqual(FILTERS.types, newFilters.types) && arraysAreEqual(FILTERS.gens, newFilters.gens) && FILTERS.favorites == newFilters.favorites) return;

    FILTERS.search = newFilters.search;
    FILTERS.types = newFilters.types;
    FILTERS.gens = newFilters.gens;
    FILTERS.favorites = newFilters.favorites;

    let filterBySearch = newFilters.search.length != 0;
    let filterByType = newFilters.types.length != 0;
    let filterByGen = newFilters.gens.length != 0;

    FILTERSHOWNPOKEMON.length = 0;
    for (let i = 0; i < POKEMONDATA.length; i++) {
        let pokemon = POKEMONDATA[i];

        if (filterBySearch && !pokemon.name.toLowerCase().includes(newFilters.search)) { // pokemon has been filtered out by search
            FILTEREDPOKEMON[i] = false;
        } else if (FILTERS.favorites && !USERFAVORITES.includes(i)) { // pokemon has been filtered out by favorites
            FILTEREDPOKEMON[i] = false;
        } else if (filterByType && !pokemon.types.some(type => newFilters.types.includes(type))) { // pokemon has been filtered out by type filters
            FILTEREDPOKEMON[i] = false;
        } else if (filterByGen && !newFilters.gens.includes(pokemon.generation)) { // pokemon has been filtered out by gen filters
            FILTEREDPOKEMON[i] = false;
        } else {
            FILTEREDPOKEMON[i] = true;
            FILTERSHOWNPOKEMON.push(i);
        }
    }

    updatePageCounts();
    setBrowserGridPage(CURRENTGRIDPAGE, true);
    setBrowserListPage(CURRENTLISTPAGE, true);
}

function updatePageCounts() {
    let nPokemon = FILTERSHOWNPOKEMON.length;

    NPAGESGRID = Math.ceil(nPokemon / NPOKEMONGRIDPAGE);
    INPUT.PAGECOUNTGRID.innerHTML = NPAGESGRID;

    NPAGESLIST = Math.ceil(nPokemon / NPOKEMONLISTPAGE);
    INPUT.PAGECOUNTLIST.innerHTML = NPAGESLIST;
}

function setBrowserGridPage(n, filtersChanged = false) {





}

function setBrowserListPage(n, filtersChanged = false) {
    if (n < 0) n = 0;
    else if (n >= NPAGESLIST) n = NPAGESLIST-1;

    if (!filtersChanged && CURRENTLISTPAGE === n) return; // page has not changed

    /*
    if (FILTERSHOWNPOKEMON.length == 0) {
        BROWSER.LISTBLANK.style.display = "block";
    } else {
        BROWSER.LISTBLANK.style.display = "none";
    }
    */

    // hide all pokemon on previous page
    let j = CURRENTLISTPAGE * NPOKEMONLISTPAGE;
    if (CURRENTLISTPAGE != -1) {
        if (!filtersChanged) {
            for (let i = 0; i < NPOKEMONLISTPAGE; i++) {
                if (j >= FILTERSHOWNPOKEMON.length) break;

                let id = FILTERSHOWNPOKEMON[j];
                BROWSER.LISTITEMS[id].classList.remove('currentPage');

                j++;
            }
        } else {
            for (let i = 0; i < POKEMONDATA.length; i++) {
                BROWSER.LISTITEMS[i].classList.remove('currentPage');
            }
        }
    }

    // show all pokemon on new page
    if (FILTERSHOWNPOKEMON.length != 0) {
        j = n * NPOKEMONLISTPAGE;
        for (let i = 0; i < NPOKEMONLISTPAGE; i++) {
            if (j >= FILTERSHOWNPOKEMON.length) break;

            let id = FILTERSHOWNPOKEMON[j];
            BROWSER.LISTITEMS[id].classList.add('currentPage');

            j++;
        }

        CURRENTLISTPAGE = n;
        INPUT.PAGEINPUTLIST.value = n+1;
    }
}

/* POKEMON INFO MODAL */

function changePokemonInfoModalBuilder(pokeID, modal) {
    if (CURRENTTEAM.includes(pokeID) || CURRENTTEAM.length >= 6) {
        MODALELEMENTS.ADDTEAM.classList.add('inactive');
    } else {
        MODALELEMENTS.ADDTEAM.classList.remove('inactive');
    }

    changePokemonInfoModal(pokeID, modal);
}

/* TEAM MANAGEMENT */

function addToCurrentTeam(pokeID) {
    if (CURRENTTEAM.includes(pokeID)) {
        showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "This Pokémon is already on your team.");
    } else if (CURRENTTEAM.length >= 6) {
        showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "You already have 6 Pokémon on your team.");
    } else {
        directAddToCurrentTeam(pokeID);
        MODALELEMENTS.ADDTEAM.classList.add('inactive');

        let name = POKEMONDATA[pokeID].name;
        showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "Added the Pokémon " + name + " to your team.");
    }
}

function directAddToCurrentTeam(pokeID) {
    CURRENTTEAM.push(pokeID);
    updateCurrentTeamDisplay();
}

function addRandomPokemonToCurrentTeam() {
    if (CURRENTTEAM.length >= 6) {
        showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "You already have 6 Pokémon on your team.");
    } else {
        const pokemonCount = POKEMONDATA.length;
        let id = -1;
        while (id == -1) {
            id = randInt(0, pokemonCount);
            if (CURRENTTEAM.includes(id)) {
                id = -1; // generate a new non-duplicate id
            }
        }
        
        directAddToCurrentTeam(id);
    }
}

function removeFromCurrentTeam(i) {
    CURRENTTEAM.splice(i, 1);
    updateCurrentTeamDisplay();
}

function resetCurrentTeam() {
    CURRENTTEAM.length = 0;
    updateCurrentTeamDisplay();
}

function randomizeCurrentTeam() {
    // TODO: make randomize obey filters?
    CURRENTTEAM = getRandomTeamIDs(POKEMONDATA.length);
    updateCurrentTeamDisplay();
}

function updateCurrentTeamDisplay() {
    const rowTemplate = HTMLTEMPLATES.currentTeamRow, pokemonTemplate = HTMLTEMPLATES.currentTeamPokemon;
    const onclickTemplate = HTMLTEMPLATES.currentTeamOnclick, removeButtonTemplate = HTMLTEMPLATES.currentTeamRemoveButton;
    let debug = 'Current team: ', html = '';
    for (let i = 0; i < 6; i++) {
        let linkClassHTML = '', onclickHTML = '', pokemonHTML = 'EMPTY', removeButtonHTML = '';
        if (i < CURRENTTEAM.length) {
            let id = CURRENTTEAM[i];
            let pokemon = POKEMONDATA[id];

            linkClassHTML = 'pokeLink';
            onclickHTML = onclickTemplate.replace('_ID', id);
            pokemonHTML = pokemonTemplate.replace('IMGSPRITE', pokemon.images.sprite);
            pokemonHTML = pokemonHTML.replace('DEXID', pokemon.dexid);
            pokemonHTML = pokemonHTML.replace('SPECIESNAME', pokemon.name);
            removeButtonHTML = removeButtonTemplate.replace('INDEX', i);

            debug += ' #' + (id+1) + ' ' + POKEMONDATA[id].name + ',';
        }
        
        let rowHTML = rowTemplate.replace('LINKCLASS', linkClassHTML);
        rowHTML = rowHTML.replace('ONCLICK', onclickHTML);
        rowHTML = rowHTML.replace('INDEX', i+1);
        rowHTML = rowHTML.replace('POKEINFO', pokemonHTML);
        rowHTML = rowHTML.replace('REMOVEBUTTON', removeButtonHTML);

        html += rowHTML;
    }

    console.log(debug);
    document.getElementById('currentTeamList').innerHTML = html;
}

/* SAVED TEAMS */

function initBuilderSavedTeams(loadTeamID, loadedTeamIDs) {
    let html = '';
    for (let i = 0; i < USERSAVEDTEAMS.length; i++) {
        let teamName = USERSAVEDTEAMS[i];
        let selected = (i === loadTeamID) ? ' selected' : '';
        html += '<option value="' + i + '"' + selected + '>' + teamName + '</option>';
    }
    TEAMCONTROLS.SLOTS.innerHTML = html;

    if (loadTeamID != -1) {
        CURRENTTEAM = loadedTeamIDs;
        autoPopulateTeamName(loadTeamID);
    }

    updateCurrentTeamDisplay();
}

function autoPopulateTeamName(teamID) {
    let id = +teamID;
    TEAMCONTROLS.NAME.value = USERSAVEDTEAMS[id];
}

function showTeamSaveMessage(message, duration = 3000) {
    TEAMCONTROLS.MESSAGE.innerHTML = message;
    TEAMCONTROLS.MESSAGE.style.visibility = "visible";
    setTimeout(() => { TEAMCONTROLS.MESSAGE.style.visibility = "hidden"; }, duration);
}

function saveCurrentTeam() {
    if (CURRENTTEAM.length == 0) {
        showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "You must add at least one Pokémon to save a team.");
        return;
    }

    let teamName = TEAMCONTROLS.NAME.value;
    if (teamName == "") {
        showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "Please enter a name for your team.");
        return;
    }

    let teamSlot = TEAMCONTROLS.TEAMSELECT.value;
    if (teamSlot == "new") {
        TEAMCONTROLS.NAME.value = '';
        TEAMCONTROLS.SLOTS.innerHTML += '<option value="' + USERSAVEDTEAMS.length + '">' + teamName + '</option>';
        USERSAVEDTEAMS.push(teamName);

        let pokemonStr = arrayToRequestString(CURRENTTEAM);
        callAJAX('php/updateSavedTeams.php?updateType=create&name=' + encodeURIComponent(teamName) + '&pokemon=' + pokemonStr, ajaxCallDebugMessage);

        showTeamSaveMessage('Team "' + teamName + '" successfully saved!');
    } else {
        let teamSlotNum = +teamSlot;
        if (teamSlotNum === NaN || teamSlotNum >= USERSAVEDTEAMS.length) {
            console.log("invalid team slot " + teamSlot);
            showErrorModal(ERRORMODAL, ERRORELEMENTS.TEXT, "ERROR: Saving to invalid team slot " + teamSlot + ".");
            return;
        }

        TEAMCONTROLS.NAME.value = '';

        USERSAVEDTEAMS[teamSlotNum] = teamName;
        
        let overwrittenName = TEAMCONTROLS.SLOTS.children[teamSlotNum].innerHTML;
        TEAMCONTROLS.SLOTS.children[teamSlotNum].innerHTML = teamName;

        let pokemonStr = arrayToRequestString(CURRENTTEAM);
        callAJAX('php/updateSavedTeams.php?updateType=edit&id=' + teamSlot + '&name=' + encodeURIComponent(teamName) + '&pokemon=' + pokemonStr, ajaxCallDebugMessage);

        showTeamSaveMessage('Team "' + teamName + '" successfully saved over team "' + overwrittenName + '"!');
    }
}