<?php
require 'pokemonData.php';

$TEMPLATESFILE = '../data/htmlTemplates.json';
$POKEMONFILE = '../data/pokemon/pokedex.json';

$HTMLTEMPLATES = json_decode(file_get_contents($TEMPLATESFILE));
$POKEMONDATA = formatPokemonData($POKEMONFILE);

$idsString = $_REQUEST['ids'];
$ids = explode('-', $idsString);
foreach ($ids as &$id) {
    $id = (int) $id;
}
$largeCards = false;
if (isset($_REQUEST['large'])) {
    $largeCards = $_REQUEST['large'] == 'true';
}

echo createThumbnailCards($ids, $largeCards);

// consider doing this on client?
?>