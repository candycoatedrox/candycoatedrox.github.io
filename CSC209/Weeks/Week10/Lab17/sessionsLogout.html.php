<?php
// Resume the session
session_start();
?>

<!DOCTYPE html>
<html>
<body>

<?php
// Unset all session variables
session_unset();

// Destroy the session
session_destroy();

echo "You have been logged out."
?>

<p><a href="sessions1.html.php">Input page 1</a></p>
<p><a href="sessions2.html.php">Input page 2</a></p>
<p><a href="sessionsOut.html.php">Output page</a></p>

<br>

<p><i><a href="../../../main.html">Back to index</a></i></p>

</body>
</html>