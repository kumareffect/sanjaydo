<?php require('../../includes/config.php'); 

//if not logged in redirect to login page
if(!$user->is_logged_in()){ header('Location: http://localhost/sanjaydo/form'); exit(); }

?>
<?php
//if not logged in redirect to login page



/* 
     if ($_POST["email"]<>'') { 
        $MESSAGE_BODY="";
    $ToEmail = 'demo@gmail.com'; 
    $EmailSubject = '10th & 12th Data from Client';
    $mailheader = "From: ".$_POST["email"]."\r\n"; 
    $mailheader .= "Reply-To: ".$_POST["email"]."\r\n"; 
    $mailheader .= "Content-type: text/html; charset=iso-8859-1\r\n";
    $MESSAGE_BODY .= "<table style='margin:auto;border:#dddddd 1px solid;border-collapse: collapse; width:100%;'\"><tr><th>Email </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>Name </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>10th Roll No </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>10th Board Name </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>10th Passing Year </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>12th Roll No </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>12th Board Name </th>"." "." ";
    $MESSAGE_BODY .= "<th style='border: 1px solid #dddddd;'>12th Passing Year </th></tr>"." "." ";
    $MESSAGE_BODY .= "<tr><td style='border: 1px solid #dddddd;'>".$_POST["email"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["username"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["tenth_roll_no"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["tenth_board_name"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["tenth_passing_year"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["twelfth_roll_no"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["twelfth_board_name"]." "." </td>";
    $MESSAGE_BODY .= "<td style='border: 1px solid #dddddd;'>".$_POST["twelfth_passing_year"]." "." </td></tr></table>";
      
    mail($ToEmail, $EmailSubject, $MESSAGE_BODY, $mailheader) or die ("Failure"); 
    }
 */
?>

<?php

include("../../includes/db.php");
extract($_REQUEST);

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $username = $_POST['username'];
    $tenth_roll_no = $_POST['tenth_roll_no'];
    $tenth_board_name = $_POST['tenth_board_name'];
    $tenth_passing_year = $_POST['tenth_passing_year'];
    $twelfth_roll_no = $_POST['twelfth_roll_no'];
    $twelfth_board_name = $_POST['twelfth_board_name'];
    $twelfth_passing_year = $_POST['twelfth_passing_year'];


	mysqli_query($db,"insert into tenth_twelfth(email, username, tenth_roll_no, tenth_board_name, tenth_passing_year, twelfth_roll_no, twelfth_board_name, twelfth_passing_year) values('$email','$username','$tenth_roll_no','$tenth_board_name','$tenth_passing_year', '$twelfth_roll_no','$twelfth_board_name','$twelfth_passing_year')");
	echo "<script>
				alert('Your Data has been submitted successfully');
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
    <title>10th & 12th form submitino</title>
    <link rel="stylesheet" type="text/css" href="../../css/style.css">
    <link rel="stylesheet" type="text/css" href="css/lightbox.min.css">
    <script type="text/javascript" src="js/lightbox-plus-jquery.min.js"></script>
    <meta name="theme-color" content="#0197f5" />
    <meta name="description" content="Life - One for all Welcomes you to it's about section Get to know about me."/>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <meta property="og:url"                content="http://localhost/sanjaydo/about" />
    <meta property="og:type"               content="website" />
    <meta property="og:title"              content="Life - One for all" />
    <meta property="og:description"        content="Submit your form here" />
    <meta property="fb:app_id" content="145289312628453" />
    <meta property="og:image"   itemprop="image"   content="http://localhost/sanjaydo/about/icon/about_us.png" />
    <meta itemprop="image" content="http://localhost/sanjaydo/about/icon/about_us.png">
    <script src="http://localhost/sanjaydo/js/plyr.js" type="text/javascript"></script>
    <link rel="stylesheet" href="http://localhost/sanjaydo/css/plyr.css"></link>

    <link href="../../form/css/design.css" rel="stylesheet" type="text/css">
    <link href="../../css/design.css" rel="stylesheet" type="text/css">
    <meta name="description" content="Life one for all"/>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="../../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../../css/bootstrap3.3.4.css" rel="stylesheet" type="text/css">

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
    input {
        height: 40px;
        width: 80%;
        margin-top: 10px;
        font-size: 25px;
        border-radius: 5px;
    }
    #LayoutDiv1 {
        text-align: center;
    }


</style>


</head>
<body>


<div id="header">
    <ul class="topnav" id="myTopnav">
        <li class="title"><img id="icon" src="icon/logo.png" alt="bindapurzone"/></li>
        <li class="home"><a href="http://localhost/sanjaydo/member">Home</a></li>
        <li class="anime"><a href="http://localhost/sanjaydo/member/about">About</a></li>
        <li class="vocaloid"><a href="http://localhost/sanjaydo/member/our_mission">Our Mission</a></li>
        <li class="manga"><a href="http://localhost/sanjaydo/member/form">Apply</a></li>
        <li class="members"><a href="http://localhost/sanjaydo/member/contact">Contact Us</a></li>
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




<div style="text-align: center;">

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
</div><br/><br/></br>
<div  style="font-size: 30px; text-align: center; font-weight: bold;" class="gridContainer clearfix">
    Data of class 10th & 12th</div><br/><br/>
<div id="LayoutDiv1">
    <form name="form1" method="post" action="">
        <div style="font-size: 22px; font-weight: bold;">10th Class</div>

         <input type = "hidden" style = "width: 220px;" value="<?php echo $_SESSION['email']; ?>" class = "form-control" name = "email" />
        <input type = "hidden" style = "width: 220px;" value="<?php echo $_SESSION['username']; ?>" class = "form-control" name = "username" />



      <input required="" placeholder="10th Pass Roll No." type="text" name="tenth_roll_no" class="tenth" id="10th roll no">
      <input required="" type="text" class="tntname" placeholder="Board Name" name="tenth_board_name" id="board name">
      <input required="" type="text" class="tnpass" placeholder="Year Of Passing" name="tenth_passing_year" id="passing year">

       <br/><br><div style="font-size: 22px; font-weight: bold;">12th Class</div>
      <input  placeholder="12th Pass Roll No." type="text" class="twelth" name="twelfth_roll_no" id="12th roll no">
      <input  placeholder="12th board name" type="text" class="twename" name="twelfth_board_name" id="12th board name">

      <input  placeholder="Year Of Passing" type="text" class="twpass" name="twelfth_passing_year" id="12th passing year">
      <br/>
<input type="submit" style="width: 80%;" name="submit" class="submit" id="SUBMIT" value="Submit">
  <br/>
  
  </form>


 
  

  

</div>
<p>&nbsp; </p>
<p>&nbsp;</p>
    </div></br></br>
    </br>
<div id="footer"><div id="social">
        <div class="youtube"><a href="https://www.youtube.com/channel/UCyp1kRxPirGDNdlLqEw6p5A"><img src="../../icon/youtube.png" alt="youtube"/></a></div>
        <div class="google"><a href="https://twitter.com/sanjaydoin"><img src="../../icon/twitter.png" alt="tiwitter"/></a></div>
        <div class="facebook"><a href="https://www.facebook.com/sanjaydevelopmentofficer"><img src="../../icon/facebook.png" alt="facebook"/></a></div>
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
    <script src="../../js/ajax1.11.3.js"></script>
    <script src="../../js/bootstrap3.3.4.js"></script>



<script>
$(document).ready(function(){
    $('#nav-icon1').click(function(){
        $(this).toggleClass('open');
    });
});
</script>

</body>
</html>
