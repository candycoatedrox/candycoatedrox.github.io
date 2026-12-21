<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>About</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/pokemon.css">
    <link rel="stylesheet" href="css/about.css">

    <?php
    $LOGGEDIN = false;
    $USERID = -1;
    $USERNAME = "ERROR";
    $ADMINENABLED = false;
    if (isset($_SESSION['userID'])) {
        $LOGGEDIN = true;
        $USERID = $_SESSION['userID'];
    }
    if (isset($_SESSION['username'])) {
        $USERNAME = $_SESSION['username'];
    }
    if (isset($_SESSION['userIsAdmin'])) {
        $ADMINENABLED = $_SESSION['userIsAdmin'] == 'true';
    }
    ?>
</head>
<body>
    <header>
        <h1>About</h1>
        <?php if ($LOGGEDIN) echo "<div class='headerBarRight'><p>Welcome, $USERNAME!</p><a class='logoutButton' id='logout' href='php/logout.php'>Logout</a></div>"; ?>
    </header>

    <ul class="navbar">
        <?php
        if ($LOGGEDIN) {
            echo '<li><a href="builder.html.php">Team Builder</a></li><li><a href="savedTeams.html.php">Saved Teams</a></li>';
            if ($ADMINENABLED) echo '<li><a href="admin.html.php">ADMIN</a></li>';
        } else {
            echo '<li><a href="entry.html.php">Entry</a></li>';
        }
        ?>
        
        <li><a class="current" href="#">About</a></li>
    </ul>

    <main>
        <div id="usersListBox" class="usersListBox">
            <h2>Technical Information</h2>
            <p>
                <u>Admin login</u>
                <br>
                Username: <i>Admin</i>
                <br>
                Password: <i>admin</i>
            </p>

            <p><u>Requirements:</u></p>
            <ol>
                <li class="requirement">Works with files
                    <ul>
                        <li>The site uses JSON files for Pokémon data, HTML templates, and user data.</li>
                    </ul>
                </li>
                <li class="requirement">Coherent theme
                    <ul>
                        <li>The site is a Pokémon team builder!</li>
                    </ul>
                </li>
                <li class="requirement">Users system with login/register options
                    <ul>
                        <li>A users system is fully implemented.</li>
                    </ul>
                </li>
                <li class="requirement">Admin user/page
                    <ul>
                        <li>Admin functions like any other user, with the additional privilege of accessing admin.html.php.</li>
                    </ul>
                </li>
                <li class="requirement">Store data for each user
                    <ul>
                        <li>Saved teams are stored per user, and each user has their own list of favorite Pokémon. Users can view and edit these on the Team Builder and Saved Teams pages.</li>
                    </ul>
                </li>
                <li class="requirement">Dynamic (without hardwired limitations)
                    <ul>
                        <li>Both the Team Builder and Saved Teams pages are highly dynamic. The Team Builder in particular dynamically constructs the browser based solely on the Pokémon in pokedex.json and dynamically updates which Pokémon are visible based on filters chosen by the user.</li>
                    </ul>
                </li>
                <li class="requirement">Feature researched independently
                    <ul>
                        <li>User favorites and saved teams are handled via AJAX PHP calls, which we did not cover in class. I needed to run PHP code without reloading the page, so I looked on W3Schools for a solution. The callAJAX() function in utils.js works generically for all AJAX calls; it sends an AJAX request which calls a given function with an arbitrary number of additional parameters, as defined in the function call.</li>
                    </ul>
                </li>
                <li class="requirement">JavaScript graphics
                    <ul>
                        <li>In the Pokémon info modal, the base stats for the Pokémon are displayed using a canvas and JavaScript graphics.</li>
                    </ul>
                </li>
                <li class="requirement">Interactive local and server communication
                    <ul>
                        <li>The Team Builder browser, saved teams list, Pokémon info modal, etc. are all handled via local communication. Adding or removing Pokémon from a user's favorites, as well as management of saved teams (creating, editing, renaming, or deleting them), is handled via communication with the server.</li>
                    </ul>
                </li>
            </ol>

            <p>The random Pokémon team on entry.html.php is created and regenerated using PHP, with an AJAX call to getThumbnailsFromIDs.php. It was the first feature I implemented that dynamically generated HTML based on Pokémon data, and I realized later when creating the Team Builder page that it's much simpler to just use JavaScript instead. However, I didn't have the time to redo the entry page uses JavaScript, so it still uses PHP unnecessarily.</p>

            <p><u>Changes since the interview:</u></p>
            <ul>
                <li>Added a confirmation message when a Pokémon is added to the current team</li>
                <li>Added a confirmation message when the user saves a team</li>
                <li>Added Pokémon sprites to the current team and saved team lists</li>
                <li>The color of each team listed on Saved Teams now depends on the primary type of the first Pokémon on the team</li>
                <li>Removed empty Home and Browse Teams pages</li>
                <li>Removed the toggle for the unimplemented grid layout from the browser</li>
                <li>Added a short blurb about the website to the entry page</li>
                <li>Added this page!</li>
            </ul>

            <p><u>Features I didn't have time to add:</u></p>
            <ul>
                <li>Home page — view a little snippet from each of the other pages</li>
                <li>*Browse Teams page — view other users' saved/published teams and open them in the Team Builder</li>
                <li>A grid layout for the browser on the Team Builder page, displaying more information similar to the thumbnail cards on the entry page</li>
                <li>Options for sorting Pokémon in the browser by type and generation</li>
                <li>*More visually detailed evolution lines, with information about evolution methods</li>
                <li>*Adding data for the Pokémon introduced in the latest games to pokedex.json</li>
                <li>*Adding data for the missing regional Pokémon forms from Generations VII and VIII to pokedex.json</li>
            </ul>
            <p class="smallNote">*These features were always stretch goals, and I was only ever planning to implement them if I had plenty of additional time after finishing the core features.</p>
        </div>
        
        <div id="userDetailsBox" class="userDetailsBox">
            <h2>Resources</h2>
            <p><i>Files</i></p>
            <ul>
                <li>All Pokémon data and sprites are pulled from <a href='https://github.com/Purukitto/pokemon-data.json'>https://github.com/Purukitto/pokemon-data.json</a>.</li>
                <li><a href='https://archives.bulbagarden.net/wiki/File:Bag_Loaded_Dice_SV_Sprite.png'>Loaded Dice sprite</a> pulled from Bulbapedia, the free Pokémon encyclopedia.</li>
                <li>
                    All Pokémon type colors (as defined in pokemon.css) are <a href='https://bulbapedia.bulbagarden.net/wiki/Category:Type_color_templates'>pulled from Bulbapedia</a> as well.
                    <ul>
                        <li>For each type, the main color is pulled from <i>Template:[Type] color</i> and the accent color is pulled from <i>Template:[Type] color light</i>.</li>
                        <li>E.g. the variable "grass" is pulled from <a href='https://bulbapedia.bulbagarden.net/wiki/Template:Grass_color'>Template:Grass color</a> and "grassAccent" is pulled from <a href='https://bulbapedia.bulbagarden.net/wiki/Template:Grass_color_light'>Template:Grass color light</a>.</li>
                    </ul>
                </li>
            </ul>

            <p><i>Code</i></p>
            <ul>
                <li>The login page was built off of Midterm 2.</li>
                <li>Modal login tutorial from <a href='https://www.w3schools.com/howto/howto_css_login_form.asp'>W3Schools</a>.</li>
                <li>AJAX PHP tutorial from <a href='https://www.w3schools.com/js/js_ajax_php.asp'>W3Schools</a>.</li>
                <li>CSS Variables tutorial from <a href='https://www.w3schools.com/css/css3_variables.asp'>W3Schools</a>.</li>
                <li>encodeURIComponent function documentation from <a href='https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/encodeURIComponent'>MDN Web Docs</a>.</li>
                <li>Code for changing the opacity of a color in JS was pulled from our Computational Geometry project.</li>
            </ul>
        </div>
    </main>

</body>
</html>