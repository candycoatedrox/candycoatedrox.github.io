<?php
// Start the session
session_start();
?>
<!DOCTYPE html>
<html>
<body>

<?php
// Set session variables
$_SESSION["favcolor"] = "green";
$_SESSION["favanimal"] = "cat";
echo "Session variables are set: green, cat.";
?>

<p><a href="sessions2.html.php">Input page 2</a></p>
<p><a href="sessionsOut.html.php">Output page</a></p>
<p><a href="sessionsLogout.html.php">Log out</a></p>

<br>

<p><i><a href="../../../main.html">Back to index</a></i></p>

</body>
</html>