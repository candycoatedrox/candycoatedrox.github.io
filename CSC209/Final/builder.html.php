<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Team Builder</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/pokemon.css">
    <link rel="stylesheet" href="css/builder.css">
    
	<script src="js/builder.js"></script>
	<script src="js/constants.js"></script>
	<script src="js/draw.js"></script>
	<script src="js/pokemon.js"></script>
	<script src="js/statsScene.js"></script>
	<script src="js/utils.js"></script>

    <?php
    include 'php/file.php';
    include 'php/pokemonData.php';
    include 'php/savedTeamData.php';

    $TEAMSFOLDER = 'data/userteams';
    $TEMPLATESFILE = 'data/htmlTemplates.json';
    $POKEMONFILE = 'data/pokemon/pokedex.json';
	$USERSFILE = 'data/users.json';

    $HTMLTEMPLATES = json_decode(file_get_contents($TEMPLATESFILE));
    $POKEMONDATA = formatPokemonData($POKEMONFILE);

    $USERID = -1;
    $USERNAME = "ERROR";
    $ADMINENABLED = false;
    if (isset($_SESSION['userID'])) {
        $USERID = $_SESSION['userID'];
    }
    if (isset($_SESSION['username'])) {
        $USERNAME = $_SESSION['username'];
    }
    if (isset($_SESSION['userIsAdmin'])) {
        $ADMINENABLED = $_SESSION['userIsAdmin'] == 'true';
    }

    $LOADTEAMID = -1;
    $LOADEDTEAMJSON = '[]';
    if (isset($_POST['loadTeam'])) {
        $LOADTEAMID = (int) $_POST['loadTeam'];

        $userSavedTeams = getUserSavedTeams($USERNAME);
        if ($LOADTEAMID < 0 || $LOADTEAMID >= count($userSavedTeams)) {
            $LOADTEAMID = -1;
        }
        $LOADEDTEAMJSON = json_encode($userSavedTeams[$LOADTEAMID] -> pokemon);
    }
    ?>

    <script>
        const PAGEISBUILDER = true;

        const HTMLTEMPLATES = JSON.parse('<?php echo convertDataForJS($HTMLTEMPLATES) ?>');
        const POKEMONDATA = JSON.parse('<?php echo convertDataForJS($POKEMONDATA); ?>');
        const USERFAVORITES = JSON.parse('<?php echo getUserFavorites($USERID); ?>');
        const USERSAVEDTEAMS = JSON.parse('<?php echo getUserSavedTeamNames($USERNAME); ?>');

        const NPOKEMONGRIDPAGE = 9;
        const NPOKEMONLISTPAGE = 48;

        let MODALPOKEMON = 0;
        let CURRENTTEAM = [];

        let FILTERSHOWNPOKEMON = Array.from({ length: POKEMONDATA.length }, (_, i) => i);
        let FILTEREDPOKEMON = FILTERSHOWNPOKEMON.map(() => true);
        let FILTERS = {
            search: '',
            types: [],
            gens: [],
            favorites: false
        };

        let NPAGESGRID = 50;
        let NPAGESLIST = 50;

        let BROWSERDISPLAY = 'List';
        let CURRENTGRIDPAGE = -1;
        let CURRENTLISTPAGE = -1;

        console.log(USERFAVORITES);
    </script>
</head>
<body>
    <header>
        <h1>Team Builder</h1>
        <div class="headerBarRight">
            <p>Welcome, <?php echo $USERNAME ?>!</p>
            <a class="logoutButton" id="logout" href="php/logout.php">Logout</a>
        </div>
    </header>

    <ul class="navbar">
        <li><a class="current" href="#">Team Builder</a></li>
        <li><a href="savedTeams.html.php">Saved Teams</a></li>
        <?php if ($ADMINENABLED) echo '<li><a href="admin.html.php">ADMIN</a></li>' ?>
        <li><a href="about.html.php">About</a></li>
    </ul>

    <main>
        <div id="browser" class="browser">
            <div class="browserControls">
                <div id="searchDiv" class="searchDiv">
                    <input type="text" id="searchBar" class="searchBar" placeholder="Search by name...">
                    <button id="searchButton" class="searchButton">Search</button>
                </div>
                <div id="sortContainer" class="sortContainer">
                    <div class="favoritesDiv">
                        Favorites only: <input type="checkbox" id="favorites">
                    </div>
                    <div id="browserDisplayOptions" class="browserDisplayOptions">
                        <button id="displayGrid">Grid</button>
                        <button class="active" id="displayList">List</button>
                    </div>
                </div>
                <div id="sortFilterDiv" class="sortFilterDiv">
                    <!-- filters box pops up to the side when clicked? think Sims 4 clothing filters... -->
                    <details id="filterContainer" class="filterContainer">
                        <summary>Filter by...</summary>
                        <div class="filterCategories">
                            <div id="filterTypes" class="filterCategory">
                                <h3>Type</h3>
                                <div class="filterCheckboxesContainer">
                                    <div class="filterRow">
                                        <label class="filterAll"><input type="checkbox" checked id="filterTypeAll">ALL</label>
                                        <label><input type="checkbox" checked id="filterTypeNormal" data-filter="Normal" class="filter">Normal</label>
                                        <label><input type="checkbox" checked id="filterTypeGrass" data-filter="Grass" class="filter">Grass</label>
                                        <label><input type="checkbox" checked id="filterTypeFire" data-filter="Fire" class="filter">Fire</label>
                                        <label><input type="checkbox" checked id="filterTypeWater" data-filter="Water" class="filter">Water</label>
                                        <label><input type="checkbox" checked id="filterTypeElectric" data-filter="Electric" class="filter">Electric</label>
                                        <label><input type="checkbox" checked id="filterTypeBug" data-filter="Bug" class="filter">Bug</label>
                                        <label><input type="checkbox" checked id="filterTypeFlying" data-filter="Flying" class="filter">Flying</label>
                                        <label><input type="checkbox" checked id="filterTypeRock" data-filter="Rock" class="filter">Rock</label>
                                        <label><input type="checkbox" checked id="filterTypePoison" data-filter="Poison" class="filter">Poison</label>
                                    </div>
                                    <div class="filterRow">
                                        <label><input type="checkbox" checked id="filterTypeGround" data-filter="Ground" class="filter">Ground</label>
                                        <label><input type="checkbox" checked id="filterTypeIce" data-filter="Ice" class="filter">Ice</label>
                                        <label><input type="checkbox" checked id="filterTypeFighting" data-filter="Fighting" class="filter">Fighting</label>
                                        <label><input type="checkbox" checked id="filterTypePsychic" data-filter="Psychic" class="filter">Psychic</label>
                                        <label><input type="checkbox" checked id="filterTypeGhost" data-filter="Ghost" class="filter">Ghost</label>
                                        <label><input type="checkbox" checked id="filterTypeDragon" data-filter="Dragon" class="filter">Dragon</label>
                                        <label><input type="checkbox" checked id="filterTypeDark" data-filter="Dark" class="filter">Dark</label>
                                        <label><input type="checkbox" checked id="filterTypeSteel" data-filter="Steel" class="filter">Steel</label>
                                        <label><input type="checkbox" checked id="filterTypeFairy" data-filter="Fairy" class="filter">Fairy</label>
                                    </div>
                                </div>
                            </div>
                            <div id="filterGens" class="filterCategory">
                                <h3>Generation</h3>
                                <div class="filterCheckboxesContainer">
                                    <div class="filterRow">
                                        <label class="filterAll"><input type="checkbox" checked id="filterGenAll">ALL</label>
                                        <label><input type="checkbox" checked id="filterGen1" data-filter="1" class="filter">I</label>
                                        <label><input type="checkbox" checked id="filterGen2" data-filter="2" class="filter">II</label>
                                        <label><input type="checkbox" checked id="filterGen3" data-filter="3" class="filter">III</label>
                                        <label><input type="checkbox" checked id="filterGen4" data-filter="4" class="filter">IV</label>
                                        <label><input type="checkbox" checked id="filterGen5" data-filter="5" class="filter">V</label>
                                        <label><input type="checkbox" checked id="filterGen6" data-filter="6" class="filter">VI</label>
                                        <label><input type="checkbox" checked id="filterGen7" data-filter="7" class="filter">VII</label>
                                        <label><input type="checkbox" checked id="filterGen8" data-filter="8" class="filter">VIII</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="filterButtons">
                            <button id="filterButton" class="filterButton">Apply Filters</button>
                        </div>
                    </details>
                </div>
            </div>

            <?php $browserHTML = createBrowserPokemonHTML(); ?>

            <!-- add pages to browsers? -->

            <div id="browserBodyGrid" class="browserBody browserGrid">
                <?php echo $browserHTML['grid']; ?>
                <!-- <p id="browserBlankGrid" class="browserBlank">No Pokémon fall under the current filters. Change your filters, then try again!</p> -->

                <!-- TODO!! GRID LAYOUT -->
                <div class="pageNavbar">
                    <span onclick="setBrowserGridPage(0)" id="firstPageGrid" class="pageArrow"><<</span>
                    <span onclick="setBrowserGridPage(CURRENTGRIDPAGE-1)" id="prevPageGrid" class="pageArrow"><</span>
                    <span class="pageNumWrap">Page <input id="pageInputGrid" type="text" value="1">/<span id="pageCountGrid">50</span></span>
                    <span onclick="setBrowserGridPage(CURRENTGRIDPAGE+1)" id="nextPageGrid" class="pageArrow">></span>
                    <span onclick="setBrowserGridPage(150)" id="lastPageGrid" class="pageArrow">>></span>
                </div>
            </div>

            <div id="browserBodyList" class="browserBody browserList active">
                <?php echo $browserHTML['list']; ?>
                <!-- can show 48 pokemon at a time -->
                <!-- <ul>
                    <li><span class='browserListName' id="browserList0">
                        <img src="images/pokedex/sprites/001.png" class="listSprite">
                        #001 Bulbasaur
                        <span class="typeDot typeGrass">G</span>
                    </span></li>
                    <li><span class='browserListName'>
                        <img src="images/pokedex/sprites/002.png" class="listSprite">
                        #002 Ivysaur
                        <span class="typeDot typeGrass">G</span>
                    </span></li>
                    <li><span class='browserListName'>
                        <img src="images/pokedex/sprites/003.png" class="listSprite">
                        #003 Venusaur
                        <span class="typeDot typeGrass">G</span>
                        <span class="typeDot typePoison">P</span>
                    </span></li>
                    <li><span class='browserListName'>
                        <img src="images/pokedex/sprites/004.png" class="listSprite">
                        #004 Charmander
                        <span class="typeDot typeFire">F</span>
                    </span></li>
                    <li><span class='browserListName'>
                        <img src="images/pokedex/sprites/005.png" class="listSprite">
                        #005 Charmeleon
                        <span class="typeDot typeFire">F</span>
                    </span></li>
                    <li><span class='browserListName'>
                        <img src="images/pokedex/sprites/006.png" class="listSprite">
                        #004 Charizard
                        <span class="typeDot typeFire">F</span>
                        <span class="typeDot typeDragon">D</span>
                    </span></li>
                </ul> -->
                <!-- <p id="browserBlankList" class="browserBlank">No Pokémon fall under the current filters. Change your filters, then try again!</p> -->
                <div class="pageNavbar">
                    <span onclick="setBrowserListPage(0)" id="firstPageList" class="pageArrow"><<</span>
                    <span onclick="setBrowserListPage(CURRENTLISTPAGE-1)" id="prevPageList" class="pageArrow"><</span>
                    <span class="pageNumWrap">Page <input id="pageInputList" type="text" value="1">/<span id="pageCountList">50</span></span>
                    <span onclick="setBrowserListPage(CURRENTLISTPAGE+1)" id="nextPageList" class="pageArrow">></span>
                    <span onclick="setBrowserListPage(150)" id="lastPageList" class="pageArrow">>></span>
                </div>
            </div>

            <!-- allow display as thumbnail cards or text lists with sprites -->
            <!-- parse Pokemon JSON via JS, then handle it in JS! -->
        </div>

        <div id="currentTeam" class="currentTeam">
            <!-- show current team on JS canvas? -->
            <!-- save a team to a dropdown of "save slots" (prev teams)
                        on dropdown change -- update value of text input to name of team by default
                        also make a load option too -->
            <div class="saveTeamContainer">
                <span>Team Name: <input type="text" id="teamNameInput"></span>
                <button onclick="saveCurrentTeam()" id="saveTeamButton">Save Team</button>
                <select id="saveSlotSelect" name="saveSlotSelect">
                    <option value="new">+ New Team</option>
                    <span id="saveSlotsDynamicWrap">
                        <option value="aaa">aaaa</option>
                        <option value="bbb">bbbbbb</option>
                    </span>
                </select>
            </div>

            <div id="saveTeamMessage" class="saveTeamMessage">Team saved!</div>

            <br>

            <table id="currentTeamList"></table>

            <br>

            <div class="currentTeamButtons">
                <button id="addRandomPokemon">Add Random Pokemon</button>
                <button id="randomizeCurrentTeam">Randomize Team</button>
                <button id="resetCurrentTeam" class="warningButton">Reset Team</button>
            </div>
        </div>
    </main>


	<div id="infoModal" class="modal">
		<div class="pokeModelContent">
            <div id="pokeModalContentWrap" class="pokeModalContentWrap typeGrass">
                <div class="imgContainer">
                    <span class="close" title="Close Modal">&times;</span>
                </div>

                <div class="modalPokemonContent" id="pokemonInfoContent">
                    <div id="modalPokemonSideBox" class="modalPokemonBox leftBox typeGrass">
                        <div class="modalPokemonInnerContainer modalPokemonNameContainer">
                            <div class="modalPokemonTitle">
                                <span id="modalPokemonName" class="modalPokemonName">Bulbasaur</span>
                                <span id="modalPokemonSpecies" class="modalPokemonSpecies">Seed Pokémon</span>
                            </div>
                            <span id="modalPokemonDexID" class="modalPokemonDexID">#001</span>
                        </div>

                        <div class="modalPokemonInnerContainer modalPokemonImgContainer">
                            <img id="modalPokemonImg" class="modalPokemonImg" src="images/pokedex/hires/001.png">
                        </div>

                        <div id="modalPokemonTypeContainer" class="modalPokemonInnerContainer modalPokemonTypeContainer">
                            <span class="modalPokemonType typeGrass">Grass</span>
                            <span class="modalPokemonType typePoison">Poison</span>
                        </div>

                        <div class="modalPokemonOverviewContainer">
                            <div class="modalPokemonActionButtons">
                                <button id='modalPokemonFavoriteButton' class="modalPokemonFavoriteButton">☆ Favorite</button>
                                <button id='modalPokemonAddToTeamButton' class="modalPokemonAddToTeamButton">+ Add to Team</button>
                            </div>

                            <div class="modalPokemonOverviewInfo">
                                <div class="modalPokemonOverviewBox">
                                    <span class="modalPokemonOverviewHeader">Height:</span> 
                                    <span id="modalPokemonHeight" class="modalPokemonOverviewData">1 m</span>
                                </div>
                                
                                <div class="modalPokemonOverviewBox">
                                    <span class="modalPokemonOverviewHeader">Weight:</span> 
                                    <span id="modalPokemonWeight" class="modalPokemonOverviewData">1 kg</span>
                                </div>
                            </div>
                            
                            <div class="modalPokemonOverviewBox">
                                <div class="modalPokemonGenderRatio">
                                    <div id="modalPokemonGenderless" class="modalPokemonGenderless"></div>
                                    <div id="modalPokemonMaleRatio" class="modalPokemonMaleRatio"></div>
                                </div>
                                <span id="modalPokemonGenderCaption" class="modalPokemonGenderCaption">50% male — 50% female</span>
                            </div>
                        </div>
                    </div>
                    <div id="modalPokemonMainBox" class="modalPokemonBox mainBox typeGrass">
                        <div class="modalPokemonInnerContainer modalPokemonGenContainer">
                            This Pokémon was introduced in <b>Generation <span id="modalPokemonGen">III</span></b>.
                        </div>

                        <div class="modalPokemonInnerContainer modalPokemonHeaderContainer">
                            <div class="modalPokemonContainerHeader">Possible Abilities</div>
                            <div id="modalPokemonAbilitiesWrap" class="modalPokemonColumnsWrap">
                                <div class="modalPokemonAbility">
                                    <span>Overgrow</span>
                                </div>
                                <div class="modalPokemonAbility">
                                    <span>Chlorophyll</span>
                                    <span class="hiddenAbility">(Hidden)</span>
                                </div>
                            </div>
                        </div>

                        <div class="modalPokemonInnerContainer modalPokemonHeaderContainer">
                            <div class="modalPokemonContainerHeader">Base Stats</div>
                            <div id="modalPokemonStatsText" class="modalPokemonColumnsWrap modalPokemonStatsText"></div>
                            <canvas id="modalPokemonStatsCanvas" width="600" height="600" class="typeGrass"></canvas>
                        </div>

                        <div class="modalPokemonInnerContainer modalPokemonHeaderContainer">
                            <div class="modalPokemonContainerHeader">Pokédex Entry</div>
                            <div id="modalPokemonDescription" class="modalPokemonDescription">Bulbasaur can be seen napping in bright sunlight. There is a seed on its back. By soaking up the sun’s rays, the seed grows progressively larger.</div>
                        </div>

                        <div class="modalPokemonInnerContainer modalPokemonHeaderContainer">
                            <div class="modalPokemonContainerHeader">Evolution</div>
                            <div id="modalPokemonEvolutionWrap" class="modalPokemonColumnsWrap">
                                <div id="modalPokemonEvoListPrev" class="modalPokemonEvoList notCurrentPokemon">
                                    <ul>
                                        <li><span class='browserListName'><img src='images/pokedex/sprites/001.png' class='listSprite'>#001 Bulbasaur</span></li>
                                    </ul>
                                </div>
                                <div id="modalPokemonEvoArrowPrev" class="modalPokemonEvoArrow">➞</div>
                                <div id="modalPokemonEvoCurrent" class="modalPokemonEvoList currentPokemon">
                                    <ul>
                                        <li><span class='browserListName'><img src='images/pokedex/sprites/002.png' class='listSprite'>#002 Ivysaur</span></li>
                                    </ul>
                                </div>
                                <div id="modalPokemonEvoArrowNext" class="modalPokemonEvoArrow">➞</div>
                                <div id="modalPokemonEvoListNext" class="modalPokemonEvoList notCurrentPokemon">
                                    <ul>
                                        <li><span class='browserListName'><img src='images/pokedex/sprites/003.png' class='listSprite'>#003 Venusaur</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div>

    
    <div id="errorModal" class="modal errorModal">
        <div class="errorModalContent">
            <span id="errorModalText" class="errorModalText">test</span>
            <div id="errorButtons" class="errorModalButtons">
                <button id="errorModalButton">OK</button>
            </div>
        </div>
    </div>


    <script>
        const INPUT = {
            SEARCHBAR: document.getElementById('searchBar'),
            SEARCHBUTTON: document.getElementById('searchButton'),

            FAVORITES: document.getElementById('favorites'),
            DISPLAYBUTTONS: Array.from(document.querySelectorAll(".browserDisplayOptions button")),

            PAGEINPUTGRID: document.getElementById('pageInputGrid'),
            PAGECOUNTGRID: document.getElementById('pageCountGrid'),
            PAGEINPUTLIST: document.getElementById('pageInputList'),
            PAGECOUNTLIST: document.getElementById('pageCountList'),

            TYPEFILTERALL: document.getElementById('filterTypeAll'),
            TYPEFILTERS: Array.from(document.querySelectorAll('#filterTypes input.filter')),
            GENFILTERALL: document.getElementById('filterGenAll'),
            GENFILTERS: Array.from(document.querySelectorAll('#filterGens input.filter')),

            FILTERBUTTON: document.getElementById('filterButton')
        };

        const BROWSER = {
            GRID: document.getElementById('browserBodyGrid'),
            GRIDITEMS: Array.from(document.querySelectorAll('PLACEHOLDER')), // TODO
            GRIDBLANK: document.getElementById('browserBlankGrid'),

            LIST: document.getElementById('browserBodyList'),
            LISTITEMS: Array.from(document.querySelectorAll('.browserList li')),
            LISTBLANK: document.getElementById('browserBlankList')
        };

        const TEAMCONTROLS = {
            NAME: document.getElementById('teamNameInput'),
            SAVEBUTTON: document.getElementById('saveTeamButton'),
            TEAMSELECT: document.getElementById('saveSlotSelect'),
            SLOTS: document.getElementById('saveSlotsDynamicWrap'),
            
            MESSAGE: document.getElementById('saveTeamMessage'),

            ADDRANDOM: document.getElementById('addRandomPokemon'),
            RANDOMIZE: document.getElementById('randomizeCurrentTeam'),
            RESET: document.getElementById('resetCurrentTeam')
        };

        const POKEMONINFOMODAL = document.getElementById('infoModal');
        const MODALELEMENTS = {
            CONTENTWRAP: document.getElementById('pokeModalContentWrap'),
            SIDEBOX: document.getElementById('modalPokemonSideBox'),
            MAINBOX: document.getElementById('modalPokemonMainBox'),

            NAME: document.getElementById('modalPokemonName'),
            SPECIES: document.getElementById('modalPokemonSpecies'),
            DEXID: document.getElementById('modalPokemonDexID'),
            IMAGE: document.getElementById('modalPokemonImg'),
            TYPES: document.getElementById('modalPokemonTypeContainer'),
            
            HEIGHT: document.getElementById('modalPokemonHeight'),
            WEIGHT: document.getElementById('modalPokemonWeight'),
            GENDERLESS: document.getElementById('modalPokemonGenderless'),
            GENDERRATIOM: document.getElementById('modalPokemonMaleRatio'),
            RATIOCAPTION: document.getElementById('modalPokemonGenderCaption'),

            GENERATION: document.getElementById('modalPokemonGen'),
            ABILITIES: document.getElementById('modalPokemonAbilitiesWrap'),
            STATSTEXT: document.getElementById('modalPokemonStatsText'),
            DESCRIPTION: document.getElementById('modalPokemonDescription'),

            EVOPREV: document.getElementById('modalPokemonEvoListPrev'),
            EVOARROWPREV: document.getElementById('modalPokemonEvoArrowPrev'),
            EVOCURRENT: document.getElementById('modalPokemonEvoCurrent'),
            EVOARROWNEXT: document.getElementById('modalPokemonEvoArrowNext'),
            EVOLISTNEXT: document.getElementById('modalPokemonEvoListNext'),

            CANVAS: document.getElementById("modalPokemonStatsCanvas"),
            CTX: document.getElementById("modalPokemonStatsCanvas").getContext("2d"),

            CLOSE: document.querySelector('.close'),

            FAVORITE: document.getElementById('modalPokemonFavoriteButton'),
            ADDTEAM: document.getElementById('modalPokemonAddToTeamButton')
        };

        const ERRORMODAL = document.getElementById('errorModal');
        const ERRORELEMENTS = {
            TEXT: document.getElementById('errorModalText'),
            BUTTON: document.getElementById('errorModalButton')
        };

		window.addEventListener('click', e => {
            if (e.target == POKEMONINFOMODAL) {
				POKEMONINFOMODAL.style.display = "none";
			} else if (e.target == ERRORMODAL) {
                ERRORMODAL.style.display = "none";
            }
		});

        INPUT.SEARCHBUTTON.addEventListener('click', () => { updateBrowserFilters(); });
        INPUT.FAVORITES.addEventListener('change', () => { updateBrowserFilters(); });
        INPUT.TYPEFILTERALL.addEventListener('change', e => { toggleFilterAllBox(true, e.target.checked); });
        INPUT.GENFILTERALL.addEventListener('change', e => { toggleFilterAllBox(false, e.target.checked); });
        INPUT.FILTERBUTTON.addEventListener('click', () => { updateBrowserFilters(); });
        INPUT.TYPEFILTERS.forEach(cbox => {
            cbox.addEventListener('change', () => { updateFilterAllBox(true, cbox); });
        });
        INPUT.GENFILTERS.forEach(cbox => {
            cbox.addEventListener('change', () => { updateFilterAllBox(false, cbox); });
        });

        INPUT.DISPLAYBUTTONS.forEach(button => {
            button.addEventListener('click', () => {
                INPUT.DISPLAYBUTTONS.forEach(b => b.classList.remove('active'));
                button.classList.add('active');

                BROWSER.GRID.classList.remove('active');
                BROWSER.LIST.classList.remove('active');
                document.getElementById('browserBody' + button.innerHTML).classList.add('active');

                BROWSERDISPLAY = button.innerHTML;
            });
        });

        BROWSER.LISTITEMS.forEach((item, n) => {
            item.addEventListener('click', () => { changePokemonInfoModalBuilder(n, POKEMONINFOMODAL); });
        });

        TEAMCONTROLS.TEAMSELECT.addEventListener('change', e => { if (e.target.value != 'new') autoPopulateTeamName(e.target.value); });
        TEAMCONTROLS.ADDRANDOM.addEventListener('click', () => { addRandomPokemonToCurrentTeam(); });
        TEAMCONTROLS.RANDOMIZE.addEventListener('click', () => { randomizeCurrentTeam(); });
        TEAMCONTROLS.RESET.addEventListener('click', () => { resetCurrentTeam(); });

        ERRORELEMENTS.BUTTON.addEventListener('click', () => { ERRORMODAL.style.display = "none"; });

        MODALELEMENTS.CLOSE.addEventListener('click', () => { POKEMONINFOMODAL.style.display = "none" });
        MODALELEMENTS.FAVORITE.addEventListener('click', () => { togglePokemonFavorite(MODALPOKEMON); });
        MODALELEMENTS.ADDTEAM.addEventListener('click', () => { addToCurrentTeam(MODALPOKEMON); });

        initBuilderPage(<?php echo $LOADTEAMID ?>, JSON.parse('<?php echo $LOADEDTEAMJSON ?>'));
    </script>

    
</body>
</html>