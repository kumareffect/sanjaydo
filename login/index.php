<?php
//include config
require_once('includes/config.php');

//if logged in redirect to members page
if( $user->is_logged_in() ){ header('Location: http://localhost/sanjaydo/member'); }

//process login form if submitted
if(isset($_POST['submit'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($user->login($username,$password)){
        $_SESSION['username'] = $username;
        header('Location: http://localhost/sanjaydo/member');
        exit;

    } else {
        $error[] = '<span style="color:#ffffff;text-align:center;font-size:18px;">Wrong username or password or your account has not been activated.</span>';
    }

}//end if submit

//define page title
$title = 'Login';

//include header template

?>



<!doctype html>
<!--[if lt IE 7]> <html class="ie6 oldie"> <![endif]-->
<!--[if IE 7]>    <html class="ie7 oldie"> <![endif]-->
<!--[if IE 8]>    <html class="ie8 oldie"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="">
<!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In</title>
    <link href="css/style.css" rel="stylesheet" type="text/css">

    <!--
    To learn more about the conditional comments around the html tags at the top of the file:
    paulirish.com/2008/conditional-stylesheets-vs-css-hacks-answer-neither/

    Do the following if you're using your customized build of modernizr (http://www.modernizr.com/):
    * insert the link to your js here
    * remove the link below to the html5shiv
    * add the "no-js" class to the html tags at the top
    * you can also remove the link to respond.min.js if you included the MQ Polyfill in your modernizr build
    -->
    <!--[if lt IE 9]>
    <script src="//html5shiv.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
    <link rel="icon" type="title/png" href="icon/life.png">
    <link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">
    <link href="SpryAssets/SpryValidationPassword.css" rel="stylesheet" type="text/css">
    <script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
    <script src="SpryAssets/SpryValidationPassword.js" type="text/javascript"></script>
</head>
<body>
<div id="header">

    <img src="icon/logo.png" height="36" style="position: relative; left: 10px; top: 12px;" alt="bindapurzone"/>

    <div id="background">

        </br> </br>

        </br> </br>

        </br>

        </br> </br>
        <div id="login">LOGIN</div>


        <div id="getregistered">
            <form action="" method="post" name="login" autocomplete="off">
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
                            echo '<span style="color:#ffffff;text-align:center;font-size:18px;">Your account is now active you may now log in.</span>';
                            break;
                        case 'reset':
                            echo '<span style="color:#ffffff;text-align:center;font-size:18px;">Please check your inbox for a reset link.</span>';
                            break;
                        case 'resetAccount':
                            echo '<span style="color:#ffffff;text-align:center;font-size:18px;">Password changed, you may now login.</span>';
                            break;
                    }

                }


                ?>
                <br>
                <span id="sprytextfield1">
        <input placeholder="Username" type="text" id="username" name="username" onFocus="func(this)" onBlur="return validateName(name)"/>
        <span class="textfieldRequiredMsg">Enter your username!!!</span></span>
                <script type="text/javascript">
                    function func(x) {
                        x.style.background = "linear-gradient(to right, #0280cf, #063355)";
                        x.style.color = "#e6e6e6";
                    }
                </script>

                <br>
                <span id="sprypassword1">
           <input placeholder="Password" type="Password" id="password" name="password" onFocus="funct(this)" onBlur="return validateName1(name)"/>
           <span class="passwordRequiredMsg">Enter your password!!!</span></span>
                <script type="text/javascript">
                    function funct(x) {
                        x.style.background = "linear-gradient(to right, #0280cf, #063355)";
                        x.style.color = "#e6e6e6";
                    }
                </script>

                <br/><br/>

                Not Registered!?<a href="http://localhost/sanjaydo/register"> Cick Here to Register First</a>
                <br/><br/>


                <input type="submit" class="submit" id="submit" name="submit" value="Submit"/>
                <input type="reset" class="reset" name="reset" value="Reset"/>

            </form>
        </div>
    </div>






    <div id="footer">
        <div class="copyright"><a href="http://localhost/sanjaydo"><img id="life" src="icon/li.png" alt="Life"/></a><div class="year">&copy; 2020</div>
        </div>
    </div>
    <script type="text/javascript">
        var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {validateOn:["blur", "change"]});
        var sprypassword1 = new Spry.Widget.ValidationPassword("sprypassword1", {validateOn:["blur", "change"]});
    </script>
</body>
</html>



