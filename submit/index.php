<?php require('../includes/config.php');

//if not logged in redirect to login page
if($user->is_logged_in()){ header('Location: http://localhost/sanjaydo/form'); exit(); }

     if ($_POST["name"]<>'') {
    $ToEmail = 'demo@gmail.com';
    $EmailSubject = 'New Agency Bio Data from Client';
    $mailheader = "From: ".$_POST["sanjaydo"]."\r\n";
    $mailheader .= "Reply-To: ".$_POST["sanjaydo"]."\r\n";
    $mailheader .= "Content-type: text/html; charset=iso-8859-1\r\n";
    $MESSAGE_BODY .= "<table style='margin:auto;border:#dddddd 1px solid;border-collapse: collapse; width:100%;'\"><tr><th>Name </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Date Of Birth </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Phone </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Email Id </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Local Address </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Number of years living on this address </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Name of the organisation </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Designation </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Length Of Service </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Language</b> </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Wish to take training </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Name of father</b> </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Occupation of father </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Name of the witness 1 </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Address of witness 1 </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Name of the witness 2 </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Address of witness 2 </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>10th Roll No </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>10th Board Name </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>10th Passing Year </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>12th Roll No </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>12th Board Name "." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>12th Passing Year </th></tr>"." "." ";
    $MESSAGE_BODY .= "<tr><td style='border: 1px solid #dddddd;'>".$_POST["name"].". "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["dob"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["contact"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["email"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["local_address"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["since_when_residence"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["organisation_name"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["designation"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["length_of_service"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["language"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["wish_to_take_training"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["father_name"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["father_occuptaion"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["witness_1_name"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["witness_1_address"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["witness_2_name"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["witness_2_address"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["tenth_roll_no"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["tenth_board_name"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["tenth_passing_year"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["twelfth_roll_no"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["twelfth_board_name"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["twelfth_passing_year"]." "." </td></tr></table>";

         mail($ToEmail, $EmailSubject, $MESSAGE_BODY, $mailheader) or die ("Failure");
    }

?>

<?php

include("../includes/db.php");
extract($_REQUEST);

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $local_address = $_POST['local_address'];
    $since_when_residence = $_POST['since_when_residence'];
    $organisation_name = $_POST['organisation_name'];
    $designation = $_POST['designation'];
    $length_of_service = $_POST['length_of_service'];
    $language = $_POST['language'];
    $wish_to_take_training = $_POST['wish_to_take_training'];
    $father_name = $_POST['father_name'];
    $father_occuptaion = $_POST['father_occuptaion'];
    $witness_1_name = $_POST['witness_1_name'];
    $witness_1_address = $_POST['witness_1_address'];
    $witness_2_name = $_POST['witness_2_name'];
    $witness_2_address = $_POST['witness_2_address'];
    $tenth_roll_no = $_POST['tenth_roll_no'];
    $tenth_board_name = $_POST['tenth_board_name'];
    $tenth_passing_year = $_POST['tenth_passing_year'];
    $twelfth_roll_no = $_POST['twelfth_roll_no'];
    $twelfth_board_name = $_POST['twelfth_board_name'];
    $twelfth_passing_year = $_POST['twelfth_passing_year'];
    $sanjaydo = $_POST['sanjaydo'];


	mysqli_query($db,"insert into submitted(name, dob, contact, email, local_address, since_when_residence, organisation_name, designation, length_of_service, language, wish_to_take_training, father_name, father_occuptaion, witness_1_name, witness_1_address, witness_2_name, witness_2_address,tenth_roll_no, tenth_board_name, tenth_passing_year, twelfth_roll_no, twelfth_board_name, twelfth_passing_year) values('$name', '$dob','$contact','$email', '$local_address','$since_when_residence','$organisation_name', '$designation','$length_of_service','$language', '$wish_to_take_training','$father_name','$father_occuptaion', '$witness_1_name','$witness_1_address','$witness_2_name', '$witness_2_address','$tenth_roll_no','$tenth_board_name','$tenth_passing_year', '$twelfth_roll_no','$twelfth_board_name','$twelfth_passing_year')");
	echo "<script>
				alert('Your Bio Data has been submitted successfully');
			</script>";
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
        <title>Submit your biodata form</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <link rel="stylesheet" type="text/css" href="css/lightbox.min.css">
        <script type="text/javascript" src="js/lightbox-plus-jquery.min.js"></script>
    <script src="../js/validation.js"></script>
            <meta name="theme-color" content="#0197f5" />
<meta name="description" content="Life - One for all Welcomes you to it's Contact Us Page So You can contact me here."/>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<meta property="og:url"                content="http://localhost/sanjaydo/about" />
<meta property="og:type"               content="website" />
<meta property="og:title"              content="Life - One for all Welcomes you to it's Contact Us Page So You can contact me here." />
<meta property="og:description"        content="Life - One for all Welcomes you to it's Contact Us Page So You can contact me here." />
<meta property="fb:app_id" content="145289312628453" />
<meta property="og:image"   itemprop="image"   content="http://localhost/sanjaydo/about/icon/contact_us.png" />
<meta itemprop="image" content="http://localhost/sanjaydo/about/icon/contact_us.png">

<script src="http://localhost/sanjaydo/js/plyr.js" type="text/javascript"></script>
<link rel="stylesheet" href="http://localhost/sanjaydo/css/plyr.css"></link>
    <link href="css/design.css" rel="stylesheet" type="text/css">
<meta name="description" content="Life one for all"/>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../css/bootstrap3.3.4.css" rel="stylesheet" type="text/css">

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
<link href="css/boilerplate.css" rel="stylesheet" type="text/css">
<link href="css/Untitled-1.css" rel="stylesheet" type="text/css">
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">
<link href="SpryAssets/SpryValidationSelect.css" rel="stylesheet" type="text/css">
<link href="SpryAssets/SpryValidationRadio.css" rel="stylesheet" type="text/css">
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
<script src="js/respond.min.js"></script>
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationSelect.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationRadio.js" type="text/javascript"></script>
    <title>Sign Up Form</title>
<link rel="icon" type="title/jpg" href="css/train.jpg">

<style>
    #email::-webkit-input-placeholder{
        color: #838383;
    }

    #email:-moz-placeholder {
        color: #838383;
    }

</style>
</head>
<body>

<div id="header">
  <ul class="topnav" id="myTopnav">
   <li class="title"><img id="icon" src="icon/logo.png" alt="bindapurzone"/></li>
    <li class="home"><a href="http://localhost/sanjaydo">Home</a></li>
    <li class="anime"><a href="http://localhost/sanjaydo/member/about">About</a></li>
    <li class="vocaloid"><a href="http://localhost/sanjaydo/member/our_mission">Our Mission</a></li>
    <li class="manga"><a href="http://localhost/sanjaydo/member/form">Apply</a></li>
    <li class="members"><a href="http://localhost/sanjaydo/member/contact">Contact Us</a></li>
      <li class="data"><a href="#btn" class="btn btn-info btn-lg" style="z-index: 8;" data-toggle="modal" data-target="#124">Submit</a></li>
    <li class="video"><a href="#btn" class="btn btn-info btn-lg" style="z-index: 8;" data-toggle="modal" data-target="#html5Video">Video</a></li>

      <li style="padding-top: 12px; z-index: 8;" class="icon">
          <a5 style="z-index: 8;" href="javascript:void(0);" style="font-size:20px;" onclick="myFunction()"><div id="nav-icon1">
                  <span></span>
                  <span></span>
                  <span></span>
              </div></a5>
      </li>
</ul></div>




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

    <div class='Form'>
<div class="gridContainer clearfix"></br>
<div style="font-size: 25px; color: #1e73be;">Bio Data</div><br/><br/>
<div id="LayoutDiv1">
    <form name="form1" method="post" action="">
      <span id="sprytextfield1">
      <input placeholder="NAME OF CANDIDATE" value="<?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>" type="text" name="name" id="dob">
      <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span><span class="textfieldMaxCharsMsg">Exceeded maximum number of characters.</span></span><br/>
  <span id="sprytextfield2">
  <input placeholder="DATE OF BIRTH" type="text" name="dob"  id="dob">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span><span class="textfieldMaxCharsMsg">Exceeded maximum number of characters.</span></span><br/>
  <span id="sprytextfield3">
  <input placeholder="CONTACT NO." value="<?php echo htmlspecialchars($_SESSION['Phone'], ENT_QUOTES); ?>" type="text" name="contact" id="contact">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span><span class="textfieldMaxCharsMsg">Exceeded maximum number of characters.</span></span><br/>
  <span id="sprytextfield4">
  <input placeholder="EMAIL ID" type="text"  name="email" id="email">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldInvalidFormatMsg">Invalid format.</span></span><br/>
        <input type="text" name="sanjaydo" id="sanjaydo" hidden value="agency@sanjaydo.link">
        <span id="sprytextfield5">
  <input placeholder="LOCAL (DELHI) ADDRESS" type="text" name="local_address" class="local" id="local address">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span></span><br/>
  <span id="spryselect1">
  <select name="since_when_residence" class="residence" id="since when residence">
      <option selected>RESIDING AT GIVEN ADDRESS FOR</option>
      <option value="1">1 Year</option>
    <?php
    for ($i=2; $i<=100; $i++)
    {
        ?>
    <option value="<?php echo $i;?>"><?php echo $i;?> Years</option>
    <?php 
    }
?>
  </select>
  <span class="selectInvalidMsg">Please select a valid item.</span><span class="selectRequiredMsg">Please select an item.</span></span><br/>
  <span id="sprytextfield6">
  <input placeholder="Organisation/Company name" type="text" name="organisation_name" class="organisation" id="organisation name">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span></span><br/>
  <span id="sprytextfield7">
  <input placeholder="Nature of duty/Designation" type="text" name="designation" id="designation">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span></span><br/>
  <span id="sprytextfield8">
  <input placeholder="Length of service" type="text" name="length_of_service" class="length" id="length of service">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span></span>
  <br/>
  <span id="spryselect2">
  <select name="language" id="language">
      <option value="">LANGUAGE OF EXAMINATION</option>
    <option value="hindi">Hindi</option>
    <option value="english">English</option>
  </select>
  <span class="selectRequiredMsg">Please select an item.</span></span><br><br><br>
  <p>9. DO YOU WISH TO TAKE TRAINING BY LIC OF INDIA FOR PASSING THE TEST :-<br/>
    <span id="spryradio1">
    <label>
      <input type="radio" name="wish_to_take_training" value="yes" id="wish to take training_0">
      Yes</label>
    <br>
    <label>
      <input type="radio" name="wish_to_take_training" value="no" id="wish to take training_1">
      No</label>

    <span class="radioRequiredMsg">Please make a selection.</span></span><br>
  </p>

  <span id="sprytextfield9">
  <input placeholder="FATHER’S NAME" type="text" name="father_name" class="father" id="father name">
  <span class="textfieldRequiredMsg">A value is required.</span></span><br/>
  <span id="sprytextfield10">
  <input placeholder="FATHER’S OCCUPATION" type="text" name="father_occuptaion" class="faoccupation" id="father occuptaion">
  <span class="textfieldRequiredMsg">A value is required.</span></span><br/><br/>
  12.	TWO WITNESS WITH ADDRESS (Not related to your blood relation and LIC of India) :-</br>

  <span id="sprytextfield11">
  <input placeholder="FIRST WITNESS NAME" type="text" name="witness_1_name" class="witnessaname" id="witness 1 name">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span></span>
  <span id="sprytextfield12">
  <input placeholder="FIRST WITNESS ADDRESS" type="text" name="witness_1_address" class="witnessaaddress" id="witness 1 address">
  <span class="textfieldRequiredMsg">A value is required.</span></span></br>
  <span id="sprytextfield13">
  <input placeholder="SECOND WITNESS NAME" type="text" name="witness_2_name" class="witnessbname" id="witness 2 name">
  <span class="textfieldRequiredMsg">A value is required.</span><span class="textfieldMinCharsMsg">Minimum number of characters not met.</span></span>
  <span id="sprytextfield14">
  <input placeholder="SECOND WITNESS ADDRESS" type="text" name="witness_2_address" class="witnessbaddress" id="witness 2 address">
  <span class="textfieldRequiredMsg">A value is required.</span></span><br/>
        <br/><br><div style="font-size: 18px; font-weight: bold;">10th Class</div>
        <input required="" placeholder="10th Pass Roll No." type="text" name="tenth_roll_no" class="tenth" id="10th roll no">
        <input required="" type="text" class="tntname" placeholder="Board Name" name="tenth_board_name" id="board name">
        <input required="" type="text" class="tnpass" placeholder="Year Of Passing" name="tenth_passing_year" id="passing year">

        <br/><br><div style="font-size: 18px; font-weight: bold;">12th Class</div>
        <input  placeholder="12th Pass Roll No." type="text" class="twelth" name="twelfth_roll_no" id="12th roll no">
        <input  placeholder="12th board name" type="text" class="twename" name="twelfth_board_name" id="12th board name">

        <input  placeholder="Year Of Passing" type="text" class="twpass" name="twelfth_passing_year" id="12th passing year">
        <br/>

  <input style="width: 80%;" type="submit" class="submit" name="submit" id="submit" value="SUBMIT">
  <br/>
  
  </form>
  
  </div>

</div>
 
  

  

</div></br></br></br>

    <div id="footer"><div id="social">
<div class="youtube"><a href="https://www.youtube.com/channel/UCyp1kRxPirGDNdlLqEw6p5A"><img src="../icon/youtube.png" alt="youtube"/></a></div>
<div class="google"><a href="https://twitter.com/sanjaydoin"><img src="../icon/twitter.png" alt="tiwitter"/></a></div>
<div class="facebook"><a href="https://www.facebook.com/sanjaydevelopmentofficer"><img src="../icon/facebook.png" alt="facebook"/></a></div>
    <div align="cetner" id="bottom">
    <ul class="bottomnav">
    <li class="home"><a href="http://localhost/sanjaydo/member">Home</a></li>
    <li class="anime"><a href="http://localhost/sanjaydo/member/about">About</a></li>
    <li class="vocaloid"><a href="http://localhost/sanjaydo/member/gallery">Image</a></li>
    <li class="manga"><a href="http://localhost/sanjaydo/member/credit">Credit</a></li>

</ul>
        </div>

    <div class="copyright"><a href="http://localhost/sanjaydo/member"><img id="is" src="icon/iktousama.png" alt="Iktou Sama"/></a><div class="year">&copy; 2021</div></div></div>
    
<div id="copyright"></div>

        <script src="../js/ajax1.11.3.js"></script>
<script src="../js/bootstrap3.3.4.js"></script>
                <script src="../js/video.js"></script>
      


<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {minChars:3, maxChars:40});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "none", {minChars:6, maxChars:50});
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3", "none", {minChars:10, maxChars:15});
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4", "email");
var sprytextfield5 = new Spry.Widget.ValidationTextField("sprytextfield5", "none", {minChars:20});
var spryselect1 = new Spry.Widget.ValidationSelect("spryselect1", {invalidValue:"-1"});
var sprytextfield6 = new Spry.Widget.ValidationTextField("sprytextfield6", "none", {minChars:1});
var sprytextfield7 = new Spry.Widget.ValidationTextField("sprytextfield7", "none", {minChars:5});
var sprytextfield8 = new Spry.Widget.ValidationTextField("sprytextfield8", "none", {minChars:1});
var spryselect2 = new Spry.Widget.ValidationSelect("spryselect2");
var spryradio1 = new Spry.Widget.ValidationRadio("spryradio1");
var sprytextfield9 = new Spry.Widget.ValidationTextField("sprytextfield9");
var sprytextfield10 = new Spry.Widget.ValidationTextField("sprytextfield10");
var sprytextfield11 = new Spry.Widget.ValidationTextField("sprytextfield11", "none", {minChars:3});
var sprytextfield12 = new Spry.Widget.ValidationTextField("sprytextfield12");
var sprytextfield13 = new Spry.Widget.ValidationTextField("sprytextfield13", "none", {minChars:3});
var sprytextfield14 = new Spry.Widget.ValidationTextField("sprytextfield14");
</script>
        <script>
            $(document).ready(function(){
                $('#nav-icon1').click(function(){
                    $(this).toggleClass('open');
                });
            });
        </script>
    </br></br>
</body>
</html>
