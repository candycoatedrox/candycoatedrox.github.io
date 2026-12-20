<?php
session_start();

$ENTRYWEB = "../entry.html.php";
?>

<h1>Logging you out...</h1>

<?php
session_unset();
session_destroy();

header("Location: " . $ENTRYWEB . "?loggedout=true");
exit();
?>