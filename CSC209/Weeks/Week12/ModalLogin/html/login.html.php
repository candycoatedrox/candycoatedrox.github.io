<?php
	// $USERSFILE="../input/users.json";
?>

<html>
<head> 
	<title> Login </title>
	<link rel="stylesheet" href="../css/login.css">
	<script src="../js/login.js"></script>
</head>
<body>
    <h1>Login</h1>
	<h2>Back to <a href="../main.html">Main</a></h2>

	<button onclick="setModal(true, MODAL)">Login</button>

	<?php
	if(isset($_GET['registersuccess'])){
		if($_GET['registersuccess']=="true"){
			error_log("user created");
			echo "<p><i>User created successfully.</i></p>"; 
		}
	}
	?>

	<div id="modal" class="modal">
		<div class="modal-content">
			<div class="imgcontainer">
				<span onclick="setModal(false, MODAL)" class="close" title="Close Modal">&times;</span>
			</div>

			<p><b>Login</b></p>

			<div id="logInContent">
				<form action="../php/validate.php" method="post">
					Username: <input type="text" name="username"><br>
					Password: <input type="text" name="password"><br>
					<input type="submit">
				</form>
				<?php
				if(isset($_GET['loginfailed'])){
					if($_GET['loginfailed']=="true"){
						echo "Login attempt failed. Please try again."; 
					}
				}
				?>
			</div>
		</div>
	</div>

	<script>
		const MODAL = document.getElementById("modal");

		window.addEventListener('load', e => {
			<?php
			if(isset($_GET['loginfailed'])){
				if($_GET['loginfailed']=="true"){
					echo "setModal(true, MODAL);"; 
				}
			}
			?>
		});

		// When the user clicks anywhere outside of the modal, close it
		window.addEventListener('click', e => {
			if (event.target == MODAL) {
				MODAL.style.display = "none";
			}
		});
	</script>
	

	<br>
    <p><i><a href="../../../../main.html">Back to index</a></i></p>
</body>
</html>