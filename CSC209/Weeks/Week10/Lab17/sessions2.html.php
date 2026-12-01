<?php
// Start the session
session_start();
?>
<!DOCTYPE html>
<html>
<body>

<?php
// Set session variables
$_SESSION["favcolor"] = "yellow";
$_SESSION["favanimal"] = "dog";
echo "Session variables are set: yellow, dog.";
?>

<p><a href="sessions1.html.php">Input page 1</a></p>
<p><a href="sessionsOut.html.php">Output page</a></p>
<p><a href="sessionsLogout.html.php">Log out</a></p>

<br>

<p><i><a href="../../../main.html">Back to index</a></i></p>

</body>
</html>