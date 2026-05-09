<?php
ini_set('display_errors', 0);
error_reporting(E_ERROR | E_WARNING | E_PARSE);
require('../includes/config.php');
//if logged in redirect to members page
if( $user->is_logged_in() ){ header('Location: http://localhost/sanjaydo/member/why_lic_agent'); }
$username = $_POST['username'];
$password = $_POST['password'];
if($user->login($username,$password)) {
    $_SESSION['username'] = $username;
    header('Location: http://localhost/sanjaydo/member/why_lic_agent');
    exit;
}
?>

<?php

include("../includes/db.php");
extract($_REQUEST);

if(isset($_POST['submit'])){

	
    $file = $_FILES['file']['name'];

	$que1=mysqli_query($db,"select * from upload where image='$file'");
    $count1=mysqli_num_rows($que1);

    if($count1>0)
	{
		echo "<script>
				alert('There is already a file with same name');
			</script>";
            $msg= "Upload Failed >~>";
	}
	else
	{
    $username = $_POST['username'];
    $email = $_POST['email'];
	
		
	move_uploaded_file($_FILES['file']['tmp_name'],"../upload/".$file);
	
	mysqli_query($db,"insert into upload(username, email, image) values('$username', '$email','$file')");
	echo "<script>
				alert('Your file has been uploaded successfully');
			</script>";
	$msg= "Uploaded Successfully ^~^";
    }	
}

?>

<!doctype html>
<!--[if lt IE 7]> <html class="ie6 oldie"> <![endif]-->
<!--[if IE 7]>    <html class="ie7 oldie"> <![endif]-->
<!--[if IE 8]>    <html class="ie8 oldie"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="">
<!--<![endif]-->
<head>

            <meta charset="utf-8" />
        <title>Why as an lic agent?</title>
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <link rel="stylesheet" type="text/css" href="css/lightbox.min.css">
        <script type="text/javascript" src="js/lightbox-plus-jquery.min.js"></script>
    <script src="../js/validation.js"></script>
    <script src="../SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="../SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">
            <meta name="theme-color" content="#0197f5" />
<meta name="description" content="Life - One for all Welcomes you to it's about section Get to know about me."/>   
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<meta property="og:url"                content="http://localhost/sanjaydo/about" />
<meta property="og:type"               content="website" />
<meta property="og:title"              content="Life - One for all" />
<meta property="og:description"        content="Why to choose career as an lic agent? but first let me know- you want to work for a Company? OR Do you want to work for yourself? Click on the link to read more" />
<meta property="fb:app_id" content="145289312628453" />
<meta property="og:image"   itemprop="image"   content="http://localhost/sanjaydo/why_lic_agent/images/why_lic_agent.jpg" />
<meta itemprop="image" content="http://localhost/sanjaydo/why_lic_agent/images/why_lic_agent.jpg">

<script src="http://localhost/sanjaydo/js/plyr.js" type="text/javascript"></script>
<link rel="stylesheet" href="http://localhost/sanjaydo/css/plyr.css"></link>

      <link href="css/design.css" rel="stylesheet" type="text/css">
          <link href="../css/design.css" rel="stylesheet" type="text/css">
<meta name="description" content="Life one for all"/>   
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/two.css" rel="stylesheet" type="text/css">
    <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../css/bootstrap3.3.4.css" rel="stylesheet" type="text/css">
  <script src="http://localhost/sanjaydo/js/plyr.js" type="text/javascript"></script>
<link rel="stylesheet" href="http://localhost/sanjaydo/css/plyr.css"></link>

<link rel="icon" type="title/png" href="icon/life.png">
<script>
function myFunction() {
    var x = document.getElementById("myTopnav");
    if (x.className === "topnav") {
        x.className += " responsive";
    } else {
        x.className = "topnav";
    }
}

</script>


 

<style>
    button.logeen a:link { color: #0f5289; text-decoration:none;}
button.logeen a:visited { color: #0f5289; text-decoration:none;}
button.logeen a:hover { color: #0f5289; text-decoration:none;}
button.logeen a:active { color: #0f5289; text-decoration:none;}
    
     button.getlogged a:link { color: #ffffff; text-decoration:none;}
button.getlogged a:visited { color: #ffffff; text-decoration:none;}
button.getlogged a:hover { color: #ffffff; text-decoration:none;}
button.getlogged a:active { color: #ffffff; text-decoration:none;}
    
    #member {
    top: 0px;
}
    #member {
    margin-top: 0px;
}

    
    #largebox2 {
    top: 0px;

}
    
    #footer {
    margin-top: 0px;
}
    
       
button:focus {outline:0;}


.button1:hover {
    background-color: #fffcf6;
    color: #67c5f1;
}
    #heading {
        font-size: 32px;
        text-align: center;
        color: #0197f5;
    }

</style>

</head>
    <body>
  
         
           <div id="header">
  <ul class="topnav" id="myTopnav">
   <li class="title"><img id="icon" src="icon/logo.png" alt="bindapurzone"/></li>
    <li class="home"><a href="http://localhost/sanjaydo">Home</a></li>
    <li class="anime"><a href="http://localhost/sanjaydo/about">About</a></li>
    <li class="vocaloid"><a href="http://localhost/sanjaydo/our_mission">Our Mission</a></li>
    <li class="manga"><a href="http://localhost/sanjaydo/gallery">Gallery</a></li>
    <li class="members"><a href="http://localhost/sanjaydo/contact">Contact</a></li>

      <li class="data"><a href="#btn" class="btn btn-info btn-lg" style="z-index: 8;" data-toggle="modal" data-target="#data124">Submit</a></li>
    <li class="video"><a href="#btn" class="btn btn-info btn-lg" style="z-index: 8;" data-toggle="modal" data-target="#html5Video">Video</a></li>

      <li style="padding-top: 12px; z-index: 8;" class="icon">
          <a5 style="z-index: 8;" href="javascript:void(0);" style="font-size:20px;" onclick="myFunction()"><div id="nav-icon1">
                  <span></span>
                  <span></span>
                  <span></span>
              </div></a5>
      </li>
</ul></div>



                          <!-- Modal 1 -->
<div class="modal fade" id="data124" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" style="color: #0197f5" id="myModalLabel">Friend: Kindly Submit Your Document Here</h4>
      </div>
      <div align="center" class="modal-body">
          
<p id="headline" style="color: #0197f5">Upload Image</p>
  <form action="" method="post" enctype="multipart/form-data" name="form">
     <span id="sprytextfield1">
        <input placeholder="Username" type="text" id="username" name="username" onFocus="func(this)" onblur="return validateName(name)"/>
        <span class="textfieldRequiredMsg">>_></span></span>

     <span id="sprytextfield2">
      <input type="text" placeholder="Enter Email" name="email" id="email" onFocus="functy(this)" onblur="validateEmail(value)"/><span id="emailError" style="display: none; color: #d40000;">Enter a valid email address!!!</span>
      <span class="textfieldRequiredMsg">>_></span><span class="textfieldInvalidFormatMsg">Invalid format >_></span></span>
   <input type="file" name="file" id="file" required accept=".png, .jpg, .jpeg, .gif, .mp4, .3gp, .avi, .wmv"/>
    <br>
<br>
    <input type="submit" name="submit" id="submit" value="Submit">
  </form>

      </div>
      <div class="modal-footer">
          <font size="4px" color="#1e73be"><span><?php echo $msg?></span></font>
<button type="button" id="close" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


         <!-- Modal -->
<div class="modal fade" id="html5Video" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" style="color: #0197f5" id="myModalLabel">LIC - Ek Nai Uraan</h4>
      </div>
      <div class="modal-body">
<div  id='plyr-youtube' data-type="youtube" data-video-id="s47pdfAfYAo"></div>
<script>
        plyr.setup("#plyr-youtube");
        </script>

      </div>
      <div class="modal-footer">
        <button type="button" id="close" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


           <br>
            <div style="position: relative; text-align: justify;" id="introductory">


            <div class="become" style="top: 40px;" id="member">Why career as LIC Agent?</div></br>

                <div style="position: relative; top: 0px;" class="internal9"><b> you want to work for a Company?</b></br>
OR</br>
<b>Do you want to work for yourself?</b>
</div>
<br>
                <div style="color:#1b1b1b; font-size: 21px;" class="inter">"Our mission is to explore and enhance the quality of life of people through financial security by providing professional, healthy and ethical support."</div>
<br>
<div class="internal"><ul>
    	<li> Dear Future Entrepreneur,
As you are reading this, I probably don’t need to convince you that working for someone else really sucks.
You sacrifice your health, sleep, family time and best years of your life for a company that doesn’t appreciate you. This doesn’t seem like a winning strategy at all.</li></br>


                    <li>As per Dr S Ramadorai, adviser to the prime minister in the national council on skill development, Government of India, We are a young economy and we are only growing younger. In 2020, the average Indian will be only 29 years old – compare that with 37 in China and the US, 45 in West Europe and 48 in Japan. 65 per cent of our people will be in the working age group, and this age advantage for India is expected to continue for at least three decades till 2040.</li></br>

    <li>According to an estimate, we need to create around 1 to 1.5 crore jobs per year for the next decade to provide gainful employment to India’s young population. Large businesses in India, both in the public and private sector, will not be able to generate employment at such a large scale.
There is a need to actively focus on being entrepreneur, which can help in creating sufficient jobs to absorb our large young population.</li></br>

        <li>So how do you get started to work for yourself?
We provide you a Business Idea that guarantees your success from the very start. i.e. “Career as LIC Agent”.
</br>• LIC agent is the person who provides advice on Life Insurance Planning to people to protect their family from unexpected events of death, disability and retirement of the bread winner. It is a noble profession indeed.
</br>• LIC agent also contributes to economic development of the country. As the money collected towards life insurance premium goes towards Nation Building Activities e.g: Roads, Railways, Ports, Bridges, Water supply, Electricity, Housing etc.
</br>• Top LIC agents earn between ₹3 crores to ₹4 crores per annum.
</br>• The average gross income of top 20% of LIC agents is above `12 lakhs per annum.
</li></br>

    <li>This is not an ordinary LIC Agency offer. Through our meticulous training and guidance we make sure that you will be among top 20% of LIC agents.
For that we want people who are not looking for where a path may lead, but who are looking for where there is no path, so that they can leave a trail.
Are you that kind of a person, if yes then fill in the application form or call for appointment.
Please act fast as we have opening for only 30 people.</li></br>

    </ul></div>
            </br></br>
                             <div style="color: #444444; position: relative; top: 0px;" class="internal9">
             With regards,</br>
Mr. Sanjay Kumar Prasad. </br>Development Officer</br>
LIC of India.
             </div>
            
            </div>



</div>
        </br>

        </br>
              </br>
        </br>



         </br></br></br</br>

   <div class="become" id="member">get registered and become one of us</div>

    <div align="center" id="largebox2">

 <div id="box4"></br><div class="regester" id="regester">Get Registerd </div>
   <div class="rigis"><div class="membership" id="membership">Do register and get a membership with us.</div></div></div> 
  <div align="center" id="box">

    <div id="box5"></div> 

   <div id="box6">
      <div id="logreg">
       <div class="loggedin" id="loggedin">
     <button id="getlogged" class="getlogged">
     <a href="http://localhost/sanjaydo/login">GET LOGGED IN</a>
     </button>
    </div>
       
<div class="regestered" id="regestered">
    <button id="logeen" class="logeen"> 
   <a href="http://localhost/sanjaydo/register">GET REGISTERD</a>
    </button></div></div>


    </div></div>
    <div class="fb-like" data-href="http://bindapurzone.com" data-layout="standard" data-width="300" data-action="like" data-size="small" data-show-faces="true" data-share="true"></div>
    </div>
   
<div id="footer"><div id="social">
<div class="youtube"><a href="https://www.youtube.com/channel/UCyp1kRxPirGDNdlLqEw6p5A"><img src="../icon/youtube.png" alt="youtube"/></a></div>
<div class="google"><a href="https://twitter.com/sanjaydoin"><img src="../icon/twitter.png" alt="tiwitter"/></a></div>
<div class="facebook"><a href="https://www.facebook.com/sanjaydevelopmentofficer"><img src="../icon/facebook.png" alt="facebook"/></a></div>
    <div align="cetner" id="bottom">
    <ul class="bottomnav">
    <li class="home"><a href="http://localhost/sanjaydo">Home</a></li>
    <li class="anime"><a href="http://localhost/sanjaydo/about">About</a></li>
    <li class="vocaloid"><a href="http://localhost/sanjaydo/form">Apply</a></li>
    <li class="manga"><a href="http://localhost/sanjaydo/credit">Credit</a></li>
</ul>
        </div>

    <div class="copyright"><a href="http://localhost/sanjaydo"><img id="is" src="icon/iktousama.png" alt="Iktou Sama"/></a><div class="year">&copy; 2021</div></div></div>
    
<div id="copyright"></div>
</div>
        <script src="../js/ajax1.11.3.js"></script>
<script src="../js/bootstrap3.3.4.js"></script>
                <script src="../js/video.js"></script>
        <script>
            var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {validateOn:["blur", "change"]});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "email", {validateOn:["blur", "change"]});
        </script>
           <script>
               $(document).ready(function(){
                   $('#nav-icon1').click(function(){
                       $(this).toggleClass('open');
                   });
               });
           </script>
</body>
</html>


