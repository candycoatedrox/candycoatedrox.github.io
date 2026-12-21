<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <link rel="stylesheet" href="css/pokemon.css">
    <link rel="stylesheet" href="css/entry.css">

	<script src="js/login.js"></script>
	<script src="js/pokemon.js"></script>
	<script src="js/utils.js"></script>

    <?php
    include 'php/pokemonData.php';

    $TEAMSFOLDER = 'data/userteams';
    $TEMPLATESFILE = 'data/htmlTemplates.json';
    $POKEMONFILE = 'data/pokemon/pokedex.json';

    $HTMLTEMPLATES = json_decode(file_get_contents($TEMPLATESFILE));
    $POKEMONDATA = formatPokemonData($POKEMONFILE);

    $LOGINSTATE = 0;
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        if (isset($_GET['loginstate'])) {
            $LOGINSTATE = (int) $_GET['loginstate'];
        }
    }

    // if user is logged in (userID is set), redirect user to home.html.php either automatically or if they click on the login/register buttons?
    ?>

    <script>
        const POKEMONCOUNT = Number(<?php echo count($POKEMONDATA); ?>);
    </script>
</head>
<body>
    <header>
        <h1>Pokémon Team Builder</h1>
    </header>

    <div class="buttonWrap">
        <button id="login" class="openModal">Login</button>
        <button id="register" class="openModal">Register</button>
    </div>

    <div class="blurb">
        <div class="blurbTitle">Create and edit teams of Pokémon!</div>
        <div class="blurbSubtitle">Preview an example team below...</div>
    </div>

    <div class="center">
        <div id="team" class="team">
        <?php
        // get thumbnail cards for a random team
        $teamids = getRandomTeamIDs();
        echo createThumbnailCards($teamids, true);
        ?>
        </div>

        <!-- CONSIDER: potentially create 6 thumbnail cards then just edit them when they're generated again? -->

        <br>

        <button id="randomize" class="randomize"><img id="randomTeam" class="buttonIcon" src="images/Bag_Loaded_Dice_SV_Sprite.png"></button>
        <!-- find a better dice icon I don't like this one -->
    </div>

    <footer>
        <p><a href='about.html.php'>About this site</a></p>
    </footer>


	<div id="modal" class="modal">
		<div class="modalContent">
            <div class="tabContainer">
                <button class="modalTab active" id="loginTab" data-tab="login">Login</button>
                <button class="modalTab" id="registerTab" data-tab="register">Register</button>
            </div>

			<div class="imgContainer">
				<span onclick="setLoginModal(null, MODAL)" class="close" title="Close Modal">&times;</span>
			</div>

			<div class="modalFormContent active" id="loginContent">
                <p><b>Sign in to view and edit your saved teams!</b></p>
				<form action="php/validate.php" method="post">
					Username: <input type="text" name="username"><br>
					Password: <input type="text" name="password"><br> <!-- change type to password once done testing -->
					<input type="submit">
				</form>

				<?php
                if ($LOGINSTATE === 1) {
                    echo "<p class='userNotice'>Incorrect username or password.</p>";
                } else if ($LOGINSTATE === 4) {
                    echo "<p class='userNotice'>User registered successfully!</p>";
                }
				?>
			</div>

			<div class="modalFormContent" id="registerContent">
                <p><b>Register an account to build and save teams!</b></p>
				<form action="php/registerUser.php" method="post">
					Username: <input type="text" name="username"><br>
					Password: <input type="text" name="password"><br> <!-- change type to password once done testing -->
					<input class="submitButton" type="submit">
				</form>
				<?php
                if ($LOGINSTATE === 2) {
                    echo "<p class='userNotice'>Please enter a username and password.</p>";
                } else if ($LOGINSTATE === 3) {
                    echo "<p class='userNotice'>A user with that username already exists.</p>";
                }
				?>
			</div>
		</div>
	</div>

	<script>
		const MODAL = document.getElementById("modal");

		window.addEventListener('load', e => {
			<?php
            switch ($LOGINSTATE) {
                case 1:
                case 4:
                    echo "setLoginModal('login', MODAL);";
                    break;

                case 2:
                case 3:
                    echo "setLoginModal('register', MODAL);";
                    break;
            }
			?>
		});

		// When the user clicks anywhere outside of the modal, close it
		window.addEventListener('click', e => {
			if (event.target == MODAL) {
				MODAL.style.display = "none";
			}
		});

        // Modal tabs
        document.querySelectorAll('.buttonWrap button').forEach(button => {
            button.addEventListener('click', () => setLoginModal(button.id, MODAL));
        });

        document.querySelectorAll('.modalTab').forEach(button => {
            button.addEventListener('click', () => setLoginModalTab(button.getAttribute('data-tab')));
        });

        // Randomize team button
        document.getElementById('randomize').addEventListener('click', () => {
            getRandomTeamThumbnailCards('team', POKEMONCOUNT, true);
        });
	</script>
</body>
</html>