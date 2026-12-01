<?php
session_start();
?>
<!DOCTYPE html>
<html>
<body>

<?php
// Echo session variables that were set on previous page
if(isset($_SESSION["favcolor"])) {
  echo "Favorite color is " . $_SESSION["favcolor"] . ".<br>";
  echo "Favorite animal is " . $_SESSION["favanimal"] . ".";
} else {
  echo "No session data found.";
}
?>

<p><a href="sessions1.html.php">Input page 1</a></p>
<p><a href="sessions2.html.php">Input page 2</a></p>
<p><a href="sessionsLogout.html.php">Log out</a></p>

<br>

<p><i><a href="../../../main.html">Back to index</a></i></p>

</body>
</html>