<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Teams</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <link rel="stylesheet" href="css/pokemon.css">
    <link rel="stylesheet" href="css/main.css">
    
	<script src="js/pokemon.js"></script>
	<script src="js/utils.js"></script>

    <?php
    include 'php/file.php';
    include 'php/pokemonData.php';
    include 'php/savedTeamData.php';

    $TEAMSFOLDER = 'data/userteams';
    $TEMPLATESFILE = 'data/htmlTemplates.json';
    $POKEMONFILE = 'data/pokemon/pokedex.json';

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
        const POKEMONDATA = JSON.parse('<?php echo convertDataForJS($POKEMONDATA); ?>');
    </script>
</head>
<body>
    <header>
        <h1>Browse Teams</h1>
        <div class="headerBarRight">
            <p>Welcome, <?php echo $USERNAME ?>!</p>
            <a class="logoutButton" id="logout" href="php/logout.php">Logout</a>
        </div>
    </header>

    <ul class="navbar">
        <li><a href="home.html.php">Home</a></li>
        <li><a class="current" href="#">Browse Teams</a></li>
        <li><a href="builder.html.php">Team Builder</a></li>
        <li><a href="savedTeams.html.php">Saved Teams</a></li>
        <?php if ($ADMINENABLED) echo '<li><a href="admin.html.php">ADMIN</a></li>' ?>
    </ul>

    <br>

    
</body>
</html>