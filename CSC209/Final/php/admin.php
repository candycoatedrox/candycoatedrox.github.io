<?php
function createAdminUsersListHTML() {
    global $HTMLTEMPLATES;
    global $POKEMONDATA;
    global $USERSLIST;
    $rowTemplate = $HTMLTEMPLATES -> adminUserRow;
    $favoriteTemplate = $HTMLTEMPLATES -> basicPokemonListItem;

    $html = '';
    for ($i = 0; $i < count($USERSLIST); $i++) {
        $user = $USERSLIST[$i];
        
        $adminClass = ($user -> ADMINUSER) ? 'adminUser' : '';

        $favoritesHTML = '';
        foreach ($user -> favorites as $id) {
            $pokemon = $POKEMONDATA[$id];

            $favoriteHTML = str_replace('DEXID', $pokemon['dexid'], $favoriteTemplate);
            $favoriteHTML = str_replace('SPECIESNAME', $pokemon['name'], $favoriteHTML);

            $favoritesHTML .= $favoriteHTML;
        }

        $rowHTML = str_replace('ADMINCLASS', $adminClass, $rowTemplate);
        $rowHTML = str_replace('_ID', $i, $rowHTML);
        $rowHTML = str_replace('USERNAME', $user -> username, $rowHTML);
        $rowHTML = str_replace('PASSWORD', $user -> password, $rowHTML);
        $rowHTML = str_replace('FAVORITES', $favoritesHTML, $rowHTML);
        
        $html .= $rowHTML;
    }

    return $html;
}
?>