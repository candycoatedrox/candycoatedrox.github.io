function convertToRomanNumerals(n) {
    // only really needs to go up to 9 because there are only 9 generations
    switch (n) {
        case 1: return 'I';
        case 2: return 'II';
        case 3: return 'III';
        case 4: return 'IV';
        case 5: return 'V';
        case 6: return 'VI';
        case 7: return 'VII';
        case 8: return 'VIII';
        case 9: return 'IX';
        case 10: return 'X';
        default: return n.toString();
    }
}

function getRandomTeamIDs(pokemonCount) {
    let ids = [];
    for (let i = 0; i < 6; i++) {
        let id = randInt(0, pokemonCount);
        if (ids.includes(id)) {
            i--; // generate a new non-duplicate id
        } else {
            ids.push(id);
        }
    }

    return ids;
}

function getTeamThumbnailCardsFromIDs(ids, containerElementID, largeCards = false) {
    let idsString = arrayToRequestString(ids);
    callAJAX('php/getThumbnailsFromIDs.php?ids=' + idsString + '&large=' + largeCards, ajaxCallThumbnailCardsFromIDs, containerElementID);
}

function ajaxCallThumbnailCardsFromIDs(xhttp, containerElementID) {
    document.getElementById(containerElementID).innerHTML = xhttp.responseText;
}

function getRandomTeamThumbnailCards(containerElementID, pokemonCount, largeCards = false) {
    let ids = getRandomTeamIDs(pokemonCount);
    getTeamThumbnailCardsFromIDs(ids, containerElementID, largeCards);
}

function changePokemonInfoModal(pokeID, modal) {
    let prevPokemon = POKEMONDATA[MODALPOKEMON];
    let prevTypeClass = "type" + prevPokemon.types[0];
    
    MODALPOKEMON = pokeID;
    let pokemon = POKEMONDATA[pokeID];
    let typeClass = "type" + pokemon.types[0];

    modal.querySelectorAll('.' + prevTypeClass).forEach(e => {
        e.classList.remove(prevTypeClass);
        e.classList.add(typeClass);
    });

    TYPECOLOR = window.getComputedStyle(document.querySelector('.pokeModalContentWrap')).getPropertyValue('border-color');
    TYPEACCENT = window.getComputedStyle(document.querySelector('.modalPokemonBox')).getPropertyValue('background-color');

    MODALELEMENTS.NAME.innerHTML = pokemon.name;
    MODALELEMENTS.SPECIES.innerHTML = pokemon.species;
    MODALELEMENTS.DEXID.innerHTML = '#' + pokemon.dexid;
    MODALELEMENTS.IMAGE.src = pokemon.images.hires;
    MODALELEMENTS.HEIGHT.innerHTML = pokemon.height;
    MODALELEMENTS.WEIGHT.innerHTML = pokemon.weight;
    MODALELEMENTS.GENERATION.innerHTML = convertToRomanNumerals(pokemon.generation);
    MODALELEMENTS.DESCRIPTION.innerHTML = pokemon.description;

    const typeTemplate = HTMLTEMPLATES.modalType;
    let typesHTML = '';
    pokemon.types.forEach(type => { typesHTML += typeTemplate.replaceAll('TYPE', type); });
    MODALELEMENTS.TYPES.innerHTML = typesHTML;

    if (USERFAVORITES.includes(pokeID)) MODALELEMENTS.FAVORITE.innerHTML = '★ Unfavorite';
    else MODALELEMENTS.FAVORITE.innerHTML = '☆ Favorite';
    
    if (pokemon.gender === null) {
        MODALELEMENTS.GENDERLESS.style.display = 'block';
        MODALELEMENTS.RATIOCAPTION.innerHTML = 'Gender unknown';
    } else {
        MODALELEMENTS.GENDERLESS.style.display = 'none';
        MODALELEMENTS.GENDERRATIOM.style.width = pokemon.gender[0] + '%';
        MODALELEMENTS.RATIOCAPTION.innerHTML = `${pokemon.gender[0]}% male — ${pokemon.gender[1]}% female`;
    }

    let abilitiesHTML = '';
    pokemon.abilities.forEach(ability => {
        let abilityHTML = '<div class="modalPokemonAbility">';
        abilityHTML += '<span>' + ability.name + '</span>';
        if (ability.hidden) abilityHTML += '<span class="hiddenAbility">(Hidden)</span>';
        abilityHTML += '</div>';

        abilitiesHTML += abilityHTML;
    });
    MODALELEMENTS.ABILITIES.innerHTML = abilitiesHTML;

    const statTemplate = HTMLTEMPLATES.modalStat;
    let statsHTML = '';
    console.log(pokemon.stats);
    STATNAMES.forEach((stat,i) => {
        let statHTML = statTemplate.replace('STATNAME', stat);
        statHTML = statHTML.replace('STATVALUE', pokemon.stats[i]);
        statsHTML += statHTML;
    });
    MODALELEMENTS.STATSTEXT.innerHTML = statsHTML;

    const evoPokemonTemplate = HTMLTEMPLATES.modalEvoPokemon;
    let evoOnclickTemplate = HTMLTEMPLATES.currentTeamOnclick;
    if (!PAGEISBUILDER) evoOnclickTemplate = evoOnclickTemplate.replace('Builder', '');
    let currentPokemonHTML = evoPokemonTemplate.replace('ONCLICK', '');
    currentPokemonHTML = currentPokemonHTML.replaceAll('DEXID', pokemon.dexid);
    currentPokemonHTML = currentPokemonHTML.replace('SPECIESNAME', pokemon.name);
    MODALELEMENTS.EVOCURRENT.innerHTML = '<ul>' + currentPokemonHTML + '</ul>';

    let prevEvolution = pokemon.evolution['prev'];
    console.log(prevEvolution);
    if (typeof prevEvolution == 'undefined') {
        MODALELEMENTS.EVOPREV.classList.add('inactive');
        MODALELEMENTS.EVOARROWPREV.classList.add('inactive');
    } else {
        MODALELEMENTS.EVOPREV.classList.remove('inactive');
        MODALELEMENTS.EVOARROWPREV.classList.remove('inactive');

        let prevEvoID = prevEvolution['id'];
        let prevEvo = POKEMONDATA[prevEvoID];
        let prevEvoHTML = evoPokemonTemplate.replace('ONCLICK', evoOnclickTemplate.replace('_ID', prevEvoID));
        prevEvoHTML = prevEvoHTML.replaceAll('DEXID', prevEvo.dexid);
        prevEvoHTML = prevEvoHTML.replace('SPECIESNAME', prevEvo.name);
        MODALELEMENTS.EVOPREV.innerHTML = '<ul>' + prevEvoHTML + '</ul>';
    }

    let nextEvolutions = pokemon.evolution['next'];
    if (typeof nextEvolutions == 'undefined') {
        MODALELEMENTS.EVOLISTNEXT.classList.add('inactive');
        MODALELEMENTS.EVOARROWNEXT.classList.add('inactive');
    } else {
        MODALELEMENTS.EVOLISTNEXT.classList.remove('inactive');
        MODALELEMENTS.EVOARROWNEXT.classList.remove('inactive');

        let nextEvosHTML = '';
        nextEvolutions.forEach(evoData => {
            let evoID = evoData['id'];
            let evolution = POKEMONDATA[evoID];
            let evoHTML = evoPokemonTemplate.replace('ONCLICK', evoOnclickTemplate.replace('_ID', evoID));
            evoHTML = evoHTML.replaceAll('DEXID', evolution.dexid);
            evoHTML = evoHTML.replace('SPECIESNAME', evolution.name);

            nextEvosHTML += evoHTML;
        });

        MODALELEMENTS.EVOLISTNEXT.innerHTML = '<ul>' + nextEvosHTML + '</ul>';
    }

    console.log('id: ' + pokeID);

    modal.style.display = "block";

    drawStatsScene(MODALELEMENTS.CANVAS, MODALELEMENTS.CTX, pokemon.stats);
}

function togglePokemonFavorite(pokeID) {
    console.log('pokemon id: ' + pokeID);
    console.log(USERFAVORITES);
    const favoritesIndex = USERFAVORITES.indexOf(pokeID);
    if (favoritesIndex === -1) { // add to favorites
        MODALELEMENTS.FAVORITE.innerHTML = '★ Unfavorite';
        USERFAVORITES.push(pokeID);
    } else { // remove from favorites
        MODALELEMENTS.FAVORITE.innerHTML = '☆ Favorite';
        USERFAVORITES.splice(favoritesIndex, 1);
    }

    console.log(USERFAVORITES);

    let favsString = arrayToRequestString(USERFAVORITES);
    callAJAX('php/writeUserFavorites.php?favorites=' + favsString, ajaxCallDebugMessage);
}