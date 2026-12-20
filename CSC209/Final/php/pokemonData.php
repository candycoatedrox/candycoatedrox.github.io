<?php
/*
The JSON file does not list which generation each Pokemon
was introduced in, but they're grouped by generation in
the list. Here I've hardcoded the IDs of the first Pokemon
in each generation, which allows each Pokemon to be
assigned a generation within the code.
*/
$GENSTARTIDS = [0, 152, 252, 387, 494, 650, 722, 810, 906, 1050]; // gen ix included in case I get around to adding it

// TODO: figure out how to handle regional forms??

function formatPokemonData($filePath) {
    $rawJSON = json_decode(file_get_contents($filePath));
    $data = [];
    foreach ($rawJSON as $pokemon) {
        $data[] = extractPokemonDataForSite($pokemon);
    }
    return $data;
}

// Return relevant data about a Pokemon, formatted for use by the site
function extractPokemonDataForSite($pokemonJSONData) {
    $dexid = $pokemonJSONData -> id;
    $idStr = ($dexid < 10) ? "00$dexid" : (($dexid < 100) ? "0$dexid" : (string) $dexid);

    global $GENSTARTIDS;
    $gen = 0;
    for ($i = 0; $i < count($GENSTARTIDS); $i++) {
        if ($dexid < $GENSTARTIDS[$i]) {
            $gen = $i;
            break;
        }
    }

    $statsData = $pokemonJSONData -> base;
    $stats = [$statsData->HP, $statsData->Attack, $statsData->Defense, $statsData->SpAttack, $statsData->SpDefense, $statsData->Speed];

    $evoData = $pokemonJSONData -> evolution;
    $evoLine = [];
    if (isset($evoData -> prev)) {
        $evoLine['prev'] = [
            "id" => ((int) $evoData -> prev[0]) - 1,
            "method" => $evoData -> prev[1]
        ];
    }
    if (isset($evoData -> next)) {
        $evoNext = [];
        foreach ($evoData -> next as $info) {
            $evoNext[] = [
                "id" => ((int) $info[0]) - 1,
                "method" => $info[1]
            ];
        }
        $evoLine['next'] = $evoNext;
    }

    $abilityData = $pokemonJSONData -> profile -> ability;
    $abilities = [];
    foreach ($abilityData as $ability) {
        $abilities[] = [
            "name" => $ability[0],
            "hidden" => count($ability) == 2 && $ability[1] == "true"
        ];
    }

    $genderData = $pokemonJSONData -> profile -> gender;
    $genderRatio = ($genderData == 'Genderless') ? null : explode(":", $genderData);

    $data = [
        "dexid" => $idStr,
        "generation" => $gen,
        "name" => $pokemonJSONData -> name -> english,

        "types" => $pokemonJSONData -> type,
        "stats" => $stats,
        "evolution" => $evoLine,
        "abilities" => $abilities,

        "species" => $pokemonJSONData -> species,
        "description" => $pokemonJSONData -> description,

        "height" => $pokemonJSONData -> profile -> height,
        "weight" => $pokemonJSONData -> profile -> weight,
        "gender" => $genderRatio,

        "images" => $pokemonJSONData -> image
    ];

    return $data;
}

function getPokemonData($id) {
    global $POKEMONDATA;
    return $POKEMONDATA[$id];
}

function getRandomPokemonData() {
    global $POKEMONDATA;
    $maxID = count($POKEMONDATA);
    $id = rand(0, $maxID-1);
    return $POKEMONDATA[$id];
}

function getNRandomPokemonData($count) {
    global $POKEMONDATA;
    
    $maxID = count($POKEMONDATA);
    $usedIDs = [];
    $pokemon = [];
    for ($i = 0; $i < $count; $i++) {
        $id = rand(0, $maxID-1);
        if (in_array($id, $usedIDs)) {
            $i--; // generate a new pokemon
        } else {
            $usedIDs[] = $id;
            $pokemon[] = $POKEMONDATA[$id];
        }
    }

    return $pokemon;
}

function getRandomTeamIDs() {
    global $POKEMONDATA;
    
    $maxID = count($POKEMONDATA);
    $pokemon = [];
    for ($i = 0; $i < 6; $i++) {
        $id = rand(0, $maxID-1);
        if (in_array($id, $pokemon)) {
            $i--; // generate a new pokemon
        } else {
            $pokemon[] = $id;
        }
    }

    return $pokemon;
}

function createThumbnailCard($id, $large = false) {
    global $POKEMONDATA;
    global $HTMLTEMPLATES;
    $pokemon = $POKEMONDATA[$id];

    $typeClass = 'type' . $pokemon['types'][0];

    $typesHTML = '';
    $typeTemplate = $HTMLTEMPLATES -> thumbnailCardType;
    foreach ($pokemon['types'] as $type) {
        $typesHTML .= str_replace('TYPENAME', $type, $typeTemplate);
    }

    $size = $large ? 'largeCard' : '';

    $html = str_replace('SIZE', $size, $HTMLTEMPLATES -> thumbnailCard);
    $html = str_replace('TYPECLASS', $typeClass, $html);
    $html = str_replace('IMGHIRES', $pokemon['images'] -> hires, $html);
    $html = str_replace('SPECIESNAME', $pokemon['name'], $html);
    $html = str_replace('DEXID', $pokemon['dexid'], $html);
    $html = str_replace('TYPEPILLS', $typesHTML, $html);

    return $html;
}

function createThumbnailCards($ids, $large = false) {
    $html = '';
    foreach ($ids as $id) {
        $html .= createThumbnailCard($id, $large);
    }
    return $html;
}

function createBrowserPokemonHTML() {
    global $POKEMONDATA;
    global $HTMLTEMPLATES;
    $gridItemTemplate = ''; // TODO
    $gridItemTypeTemplate = ''; // TODO
    $listItemTemplate = $HTMLTEMPLATES -> browserListItem;
    $listTypeTemplate = $HTMLTEMPLATES -> browserListItemType;

    $html = ['grid' => '', 'list' => '<ul>'];

    for ($i = 0; $i < count($POKEMONDATA); $i++) {
        $pokemon = $POKEMONDATA[$i];
        
        $gridTypesHTML = '';
        $gridHTML = '';
        // TODO: get grid HTML, append to $html['grid']
        //$html['grid'] .= $gridHTML;



        $listTypesHTML = '';
        foreach ($pokemon['types'] as $type) {
            $typeHTML = str_replace('TYPENAME', $type, $listTypeTemplate);
            $typeHTML = str_replace('TYPELETTER', substr($type, 0, 1), $typeHTML);
            $listTypesHTML .= $typeHTML;
        }

        $listHTML = str_replace('_ID', $i, $listItemTemplate);
        $listHTML = str_replace('IMGSPRITE', $pokemon['images'] -> sprite, $listHTML);
        $listHTML = str_replace('DEXID', $pokemon['dexid'], $listHTML);
        $listHTML = str_replace('SPECIESNAME', $pokemon['name'], $listHTML);
        $listHTML = str_replace('TYPEDOTS', $listTypesHTML, $listHTML);
        
        $html['list'] .= $listHTML;
    }

    $html['list'] .= '</ul>';

    return $html;
}

function createSavedTeamsListHTML($user) {
    if ($user == 'ERROR') return 'Not logged in';

    global $TEAMSFOLDER;
    $teamsFile = $TEAMSFOLDER . '/teams-' . $user . '.json';
    $savedTeams = readJSONFromFile($teamsFile);

    global $POKEMONDATA;
    global $HTMLTEMPLATES;
    $teamTemplate = $HTMLTEMPLATES -> teamsListItem;
    $spriteTemplate = $HTMLTEMPLATES -> teamsListItemSprite;

    $html = '';
    for ($i = 0; $i < count($savedTeams); $i++) {
        $team = $savedTeams[$i];

        $spritesHTML = '';
        foreach ($team -> pokemon as $pokeID) {
            $pokemon = $POKEMONDATA[$pokeID];
            $spriteHTML = str_replace('TYPE', $pokemon['types'][0], $spriteTemplate);
            $spriteHTML = str_replace('IMGSPRITE', $pokemon['images'] -> sprite, $spriteHTML);
            $spritesHTML .= $spriteHTML;
        }

        $teamType = 'typeNormal';
        if (count($team -> pokemon) != 0) {
            $id = $team -> pokemon[0];
            $pokemon = $POKEMONDATA[$id];
            $teamType = $pokemon['types'][0];
        }

        $teamHTML = str_replace('TYPE', $teamType, $teamTemplate);
        $teamHTML = str_replace('INDEX', $i, $teamHTML);
        $teamHTML = str_replace('TEAMNAME', $team -> name, $teamHTML);
        $teamHTML = str_replace('TEAMTIME', $team -> userTime, $teamHTML);
        $teamHTML = str_replace('SPRITES', $spritesHTML, $teamHTML);

        $html .= $teamHTML;
    }

    return $html;
}
?>