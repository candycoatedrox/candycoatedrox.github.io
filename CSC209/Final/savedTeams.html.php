<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Saved Teams</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/savedTeams.css">
    <link rel="stylesheet" href="css/pokemon.css">
    
	<script src="js/constants.js"></script>
	<script src="js/draw.js"></script>
	<script src="js/pokemon.js"></script>
	<script src="js/savedTeams.js"></script>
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
    ?>

    <script>
        const PAGEISBUILDER = false;

        const HTMLTEMPLATES = JSON.parse('<?php echo convertDataForJS($HTMLTEMPLATES) ?>');
        const POKEMONDATA = JSON.parse('<?php echo convertDataForJS($POKEMONDATA); ?>');
        const USERFAVORITES = JSON.parse('<?php echo getUserFavorites($USERID); ?>');
        const USERSAVEDTEAMS = JSON.parse('<?php echo convertUserSavedTeamsForJS($USERNAME); ?>');
        const USERSAVEDTEAMNAMES = JSON.parse('<?php echo getUserSavedTeamNames($USERNAME); ?>');

        let MODALPOKEMON = 0;
        let ACTIVETEAM = -1;

        console.log(USERSAVEDTEAMS);
    </script>
</head>
<body>
    <header>
        <h1>Saved Teams</h1>
        <div class="headerBarRight">
            <p>Welcome, <?php echo $USERNAME ?>!</p>
            <a class="logoutButton" id="logout" href="php/logout.php">Logout</a>
        </div>
    </header>

    <ul class="navbar">
        <li><a href="home.html.php">Home</a></li>
        <li><a href="browse.html.php">Browse Teams</a></li>
        <li><a href="builder.html.php">Team Builder</a></li>
        <li><a class="current" href="#">Saved Teams</a></li>
        <?php if ($ADMINENABLED) echo '<li><a href="admin.html.php">ADMIN</a></li>' ?>
    </ul>

    <br>

    <main>
        <div id="teamsListBox" class="teamsListBox">
            <div id="noTeamsNotice" class="noTeamsNotice">You haven't saved any teams yet. Once you've created a team using the <a href="builder.html.php">Team Builder</a>, you'll be able to view it here!</div>
            <?php echo createSavedTeamsListHTML($USERNAME); ?>

            <!--
            <div class="listTeamContainer">
                <div class="listTeamInfo">
                    <span class="listTeamName">Test Team</span>
                    <span class="listTeamTime">12/14/26 10:00 UTC</span>
                </div>
                <div class="listTeamSpriteContainer">
                    <img src="images/pokedex/sprites/001.png">
                    <img src="images/pokedex/sprites/002.png">
                    <img src="images/pokedex/sprites/003.png">
                    <img src="images/pokedex/sprites/004.png">
                    <img src="images/pokedex/sprites/005.png">
                    <img src="images/pokedex/sprites/006.png">
                </div>
            </div>
            -->
        </div>

        <div id="teamDetailsBox" class="teamDetailsBox">
            <div id="noTeamSelectedNotice" class="noTeamSelectedNotice">Select a saved team from the list on the left to view and edit here.</div>

            <div id="teamDetails" class="teamDetails">
                <div id="teamDetailsWrap" class="teamDetailsWrap">h</div>

                <form action="builder.html.php" method="post">
                    <input type="hidden" name="loadTeam" id="loadTeamID">
                    <button type="submit" id="loadInBuilder" class="loadInBuilder">Load in Team Builder</button>
                </form>
                
                <br><br>
                <div class="renameTeamContainer">
                    <input type="text" id="renameTeamInput">
                    <button id="renameTeamButton">Rename Team</button>
                    <!-- TODO!! RENAME TEAMS! -->
                </div>
                <br>
                <button id="deleteTeamButton" class="warningButton">Delete Team</button>
            </div>
            <!-- make the user confirm using DELETECONFIRMATIONSTATE variable -->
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
                                        <li><span class='browserListName'><img src='images/pokedex/sprites/001.png' class='browserSprite'>#001 Bulbasaur</span></li>
                                    </ul>
                                </div>
                                <div id="modalPokemonEvoArrowPrev" class="modalPokemonEvoArrow">➞</div>
                                <div id="modalPokemonEvoCurrent" class="modalPokemonEvoList currentPokemon">
                                    <ul>
                                        <li><span class='browserListName'><img src='images/pokedex/sprites/002.png' class='browserSprite'>#002 Ivysaur</span></li>
                                    </ul>
                                </div>
                                <div id="modalPokemonEvoArrowNext" class="modalPokemonEvoArrow">➞</div>
                                <div id="modalPokemonEvoListNext" class="modalPokemonEvoList notCurrentPokemon">
                                    <ul>
                                        <li><span class='browserListName'><img src='images/pokedex/sprites/003.png' class='browserSprite'>#003 Venusaur</span></li>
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

    
    <div id="deleteModal" class="modal">
        <div class="errorModalContent">
            <span class="errorModalText deleteWarning">
                Are you sure you want to delete <span id="deleteTeamName" class="bold">TEAMNAME</span>?
                <br>
                <i class="bold">This change cannot be undone.</i>
            </span>
            <div id="deleteConfirmationButtons" class="errorModalButtons">
                <button id="deleteModalCancel">Cancel</button>
                <button id="deleteModalConfirm" class="warningButton">Delete</button>
            </div>
        </div>
    </div>


    <script>
        const TEAMLISTITEMS = document.querySelectorAll('.listTeamContainer');
        const NOTEAMSNOTICE = document.getElementById('noTeamsNotice');

        const TEAMDETAILS = {
            NONESELECTED: document.getElementById('noTeamSelectedNotice'),
            DETAILS: document.getElementById('teamDetails'),
            DETAILSWRAP: document.getElementById('teamDetailsWrap'),

            LOADID: document.getElementById('loadTeamID'),
            LOADBUTTON: document.getElementById('loadInBuilder'),

            RENAMEINPUT: document.getElementById('renameTeamInput'),
            RENAMEBUTTON: document.getElementById('renameTeamButton'),
            DELETE: document.getElementById('deleteTeamButton'),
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

            FAVORITE: document.getElementById('modalPokemonFavoriteButton')
        };

        const ERRORMODAL = document.getElementById('errorModal');
        const ERRORELEMENTS = {
            TEXT: document.getElementById('errorModalText'),
            BUTTON: document.getElementById('errorModalButton')
        };

        const DELETEMODAL = document.getElementById('deleteModal');
        const DELETEELEMENTS = {
            TEAMNAME: document.getElementById('deleteTeamName'),
            CANCEL:document.getElementById('deleteModalCancel'),
            DELETE: document.getElementById('deleteModalConfirm')
        };
        
		window.addEventListener('click', e => {
            if (e.target == POKEMONINFOMODAL) {
				POKEMONINFOMODAL.style.display = "none";
			} else if (e.target == ERRORMODAL) {
                ERRORMODAL.style.display = "none";
            } else if (e.target == DELETEMODAL) {
                DELETEMODAL.style.display = "none";
            }
		});

        TEAMDETAILS.RENAMEBUTTON.addEventListener('click', () => { renameSavedTeam(ACTIVETEAM, TEAMDETAILS.RENAMEINPUT.value); });

        ERRORELEMENTS.BUTTON.addEventListener('click', () => { ERRORMODAL.style.display = "none"; });

        TEAMDETAILS.DELETE.addEventListener('click', () => { showDeleteConfirmation(); });
        DELETEELEMENTS.CANCEL.addEventListener('click', () => { DELETEMODAL.style.display = "none"; });
        DELETEELEMENTS.DELETE.addEventListener('click', () => { deleteSavedTeam(ACTIVETEAM); });

        MODALELEMENTS.CLOSE.addEventListener('click', () => { POKEMONINFOMODAL.style.display = "none"; });
        MODALELEMENTS.FAVORITE.addEventListener('click', () => { togglePokemonFavorite(MODALPOKEMON); });

        initSavedTeams();
    </script>
    
</body>
</html>