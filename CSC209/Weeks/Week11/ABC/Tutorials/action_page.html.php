<html>
<head>
<title>Login</title>
<?php include 'php/action.php'; ?>
</head>
<body>
Welcome <?php echo $_POST["uname"]; ?><br>
Your password is: <?php echo $_POST["psw"]; ?>

<?php writeOutput($_POST["uname"], $_POST["psw"]); ?>
</body>
</html>