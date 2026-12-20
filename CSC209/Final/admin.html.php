<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/pokemon.css">
    
	<script src="js/pokemon.js"></script>
	<script src="js/utils.js"></script>
	<script src="js/admin.js"></script>

    <?php
    include 'php/file.php';
    include 'php/pokemonData.php';
    include 'php/savedTeamData.php';
    include 'php/admin.php';

    $TEAMSFOLDER = 'data/userteams';
    $TEMPLATESFILE = 'data/htmlTemplates.json';
    $POKEMONFILE = 'data/pokemon/pokedex.json';
	$USERSFILE = 'data/users.json';

    $BACKUPWEB = 'home.html.php'; // send the user to this page if they aren't an admin

    $HTMLTEMPLATES = json_decode(file_get_contents($TEMPLATESFILE));
    $POKEMONDATA = formatPokemonData($POKEMONFILE);
    $USERSLIST = readJSONFromFile($USERSFILE);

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

    if (!$ADMINENABLED) {
        header('Location: ' . $BACKUPWEB);
        exit();
    }
    ?>

    <script>
        const HTMLTEMPLATES = JSON.parse('<?php echo convertDataForJS($HTMLTEMPLATES) ?>');
        const POKEMONDATA = JSON.parse('<?php echo convertDataForJS($POKEMONDATA); ?>');
        const USERSLIST = JSON.parse('<?php echo convertDataForJS($USERSLIST); ?>');
        const USERSSAVEDTEAMS = JSON.parse('<?php echo convertAllUserSavedTeamsForJS(); ?>');

        let ACTIVEUSER = 0;
        // TODO: DELETE ALL REFERENCES TO DELETING USER!!!!!!!!!!!!
        let DELETINGID = -1;

        console.log(USERSSAVEDTEAMS);
    </script>
</head>
<body>
    <header>
        <h1>Admin</h1>
        <div class="headerBarRight">
            <p>Welcome, <?php echo $USERNAME ?>!</p>
            <a class="logoutButton" id="logout" href="php/logout.php">Logout</a>
        </div>
    </header>

    <ul class="navbar">
        <li><a href="home.html.php">Home</a></li>
        <li><a href="browse.html.php">Browse Teams</a></li>
        <li><a href="builder.html.php">Team Builder</a></li>
        <li><a href="savedTeams.html.php">Saved Teams</a></li>
        <li><a class="current" href="#">ADMIN</a></li>
    </ul>

    <main>
        <div id="usersListBox" class="usersListBox">
            <h2>Users</h2>
            <div class="usersDisclaimer">Highlighted users have admin privileges.</div>
            <br>

            <table id="usersTable" class="usersTable">
                <tr>
                    <th style="width: 20px;"></th>
                    <th>Username</th>
                    <th>Password</th>
                    <th style="width: 40%;">Favorite Pokémon</th>
                </tr>
                <?php echo createAdminUsersListHTML(); ?>
            </table>
        </div>
        
        <div id="userDetailsBox" class="userDetailsBox">
            <h2>User Saved Teams</h2>
            <div class="teamsUsernameDiv">User: <span id="teamsUsername" class="teamsUsername">ERROR</span></div>
            <br>

            <table id="teamsTable" class="teamsTable">
                <tr>
                    <th style="width: 20px;"></th>
                    <th style="width: 25%">Team Name</th>
                    <th style="width: 18%;">Last Edited</th>
                    <th>Pokémon</th>
                    <th style="width: 12px;"></th>
                </tr>
                <!--
                <tr>
                    <td>0</td>
                    <td class="teamName">Test Team</td>
                    <td class="teamTime">12/15/26<br>23:41 UTC</td>
                    <td><ol>
                        <li>#063 Abra</li>
                        <li>#139 Omastar</li>
                        <li>#045 Vileplume</li>
                        <li>#714 Noibat</li>
                        <li>#748 Toxapex</li>
                        <li>#896 Glastrier</li>
                    </ol></td>
                    <td><button onclick='showDeleteConfirmation(false, 0)' class='warningButton deleteButton'>&times;</button></td>
                </tr>
                -->
            </table>
        </div>
    </main>


    <div id="deleteModal" class="modal">
        <div class="errorModalContent">
            <span class="errorModalText deleteWarning">
                Are you sure you want to delete user <span id="deleteTarget">TARGET</span>?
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
        const USERSTABLE = document.getElementById('usersTable');
        const USERSHEADER = HTMLTEMPLATES.adminUsersHeader;
        const USERROWS = document.querySelectorAll('.userRow');

        const TEAMSTABLE = document.getElementById('teamsTable');
        const TEAMSHEADER = HTMLTEMPLATES.adminTeamsHeader;
        const TEAMSUSERNAME = document.getElementById('teamsUsername');

        const DELETEMODAL = document.getElementById('deleteModal');
        const DELETEELEMENTS = {
            TARGET: document.getElementById('deleteTarget'),
            CANCEL:document.getElementById('deleteModalCancel'),
            DELETE: document.getElementById('deleteModalConfirm')
        };
        
		window.addEventListener('click', e => {
            if (e.target == DELETEMODAL) {
                cancelDeletion();
            }
		});

        USERROWS.forEach(row => {
            row.addEventListener('click', e => {
                if (e.target.tagName == 'BUTTON') return;
                showUserTeams(row.getAttribute('data-id'));
            });
        });

        DELETEELEMENTS.CANCEL.addEventListener('click', () => { cancelDeletion(); });
        DELETEELEMENTS.DELETE.addEventListener('click', () => { confirmDeletion(); });

        initAdmin();
    </script>

</body>
</html>