<?php
ini_set('display_errors', 0);
error_reporting(E_ERROR | E_WARNING | E_PARSE);
//include config
require_once('../includes/config.php');

//check if already logged in move to home page
if( $user->is_logged_in() ){ header('Location: ../index.php'); }

//process login form if submitted
if(isset($_POST['submit'])){

	$username = $_POST['username'];
	$password = $_POST['password'];
	
	if($user->login($username,$password)){ 
		$_SESSION['username'] = $username;
		header('Location: ../memberpage.php');
		exit;
	
	} else {
		$error[] = 'Wrong username or password or your account has not been activated.';
	}

}//end if submit

//define page title
$title = 'Login';

//include header template

?>

<link href="layout/bootstrap.css" rel="stylesheet" type="text/css">	
<link rel="icon" type="logo/png" href="images/logo.png">
<div class="container">

	<div class="row">

	    <div class="col-xs-12 col-sm-8 col-md-6 col-sm-offset-2 col-md-offset-3">
			<form role="form" method="post" action="" autocomplete="off">
				<div id="just"><h2>Please Login</h2></div>
				<p><a href='./'>Back to home page</a></p>
				<hr>

				<?php
				//check for any errors
				if(isset($error)){
					foreach($error as $error){
						echo '<p class="bg-danger">'.$error.'</p>';
					}
				}

				if(isset($_GET['action'])){

					//check the action
					switch ($_GET['action']) {
						case 'active':
							echo "<h2 class='bg-success'>Your account is now active you may now log in.</h2>";
							break;
						case 'reset':
							echo "<h2 class='bg-success'>Please check your inbox for a reset link.</h2>";
							break;
						case 'resetAccount':
							echo "<h2 class='bg-success'>Password changed, you may now login.</h2>";
							break;
					}

				}

				
				?>
                <hr>

                <link href="layout/bootstrap.css" rel="stylesheet" type="text/css">

                 <div id="login">
<h2><font color="#ffffff"><u>Login Form</u></font></h2>
<form action="1865.php" name="logins" method="post">
<label><font color="white">Username :</font></label>
<input id="usernames" name="username" type="text" placeholder="Username">
<label><font color="white">Password :</font></label>
<input id="passwords" name="password" type="password" placeholder="Password">
<input name="submit" id="sub" type="submit" value=" Login">
</form>
<div align="left"> <a href='php/reset.php'>Forgot your Password?</a></div>
</div>
  
		</div>
        </div>
				
				
	



</div>


<?php 
//include header template
require('layout/footer.php'); 
?>
