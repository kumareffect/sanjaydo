<?php
ini_set('display_errors', 0);
error_reporting(E_ERROR | E_WARNING | E_PARSE);
require('../includes/config.php');
session_start();
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login");
    exit;
}


   $msg="";

require_once '../includes/config.php';

if (isset($_POST['submit']) && isset($_FILES['file'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $file = $_FILES['file'];

    if ($file['error'] !== 0) {
        $msg ="Failed File Upload";
        die("File upload error");
    }

    // ✅ allowed extensions (more reliable)
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        echo "<script>alert('Only JPG, PNG, GIF allowed');</script>";
        $msg ="File format not allowed";
        exit;
    }

    // ✅ double check MIME type (stronger)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMime = ['image/jpeg', 'image/png', 'image/gif'];

    if (!in_array($mime, $allowedMime)) {
        echo "<script>alert('Invalid file type');</script>";
        $msg ="Invalid file type!";
        exit;
    }

    // ✅ size limit
    if ($file['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('File too large');</script>";
        $msg ="File to large!";
        exit;
    }

    // ✅ safe filename
    $newFileName = uniqid() . '.' . $ext;
    $uploadPath = "../upload/" . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {

        $stmt = $db->prepare("INSERT INTO upload (username, email, image) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $newFileName]);

        echo "<script>alert('Uploaded successfully');</script>";
        $msg ="Uploaded Successfully ^~^";

    } else {
        echo "<script>alert('Upload failed');</script>";
        $msg ="Upload Failed!";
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
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">


    <meta name="theme-color" content="#0197f5" />
<meta name="description" content="Life - One for all Welcomes you to it's official website, here you gonna learn everything about how to live your life tension free. So get ready to walk with us on the same path to the very end."/>

<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<meta property="og:url"                content="http://localhost/sanjaydo" />
<meta property="og:type"               content="website" />
<meta property="og:title"              content="Life - One for all" />
<meta property="og:description"        content="Life - One for all Welcomes you to it's official website, here you gonna learn everything about how to live your life tension free. So get ready to walk with us on the same path to the very end." />
<meta property="fb:app_id" content="145289312628453" />
<meta property="og:image"   itemprop="../image"   content="http://localhost/sanjaydo/image/life.jpg" />
<meta itemprop="../image" content="http://localhost/sanjaydo/image/life.jpg">


      <link href="../css/style.css" rel="stylesheet" type="text/css">
          <link href="../css/design.css" rel="stylesheet" type="text/css">

<title>Member Logged in</title>
    <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../css/bootstrap3.3.4.css" rel="stylesheet" type="text/css">

<link rel="icon" type="title/png" href="../icon/life.png">
<script src="../js/validation.js"></script>
<script src="../SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="../SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">
    <link href="../css/two.css" rel="stylesheet" type="text/css">

<script>
function myFunction() {
    var x = document.getElementById("myTopnav");
    if (x.className === "topnav") {
        x.className += " responsive";
    } else {
        x.className = "topnav";
    }
}



function MM_validateForm() { //v4.0
  if (document.getElementById){
    var i,p,q,nm,test,num,min,max,errors='',args=MM_validateForm.arguments;
    for (i=0; i<(args.length-2); i+=3) { test=args[i+2]; val=document.getElementById(args[i]);
      if (val) { nm=val.name; if ((val=val.value)!="") {
        if (test.indexOf('isEmail')!=-1) { p=val.indexOf('@');
          if (p<1 || p==(val.length-1)) errors+='- '+nm+' must contain an e-mail address.\n';
        } else if (test!='R') { num = parseFloat(val);
          if (isNaN(val)) errors+='- '+nm+' must contain a number.\n';
          if (test.indexOf('inRange') != -1) { p=test.indexOf(':');
            min=test.substring(8,p); max=test.substring(p+1);
            if (num<min || max<num) errors+='- '+nm+' must contain a number between '+min+' and '+max+'.\n';
      } } } else if (test.charAt(0) == 'R') errors += '- '+nm+' is required.\n'; }
    } if (errors) alert('The following error(s) occurred:\n'+errors);
    document.MM_returnValue = (errors == '');
} }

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

     div#watchposition a:link { color: #ffffff; text-decoration:none;}
div#watchposition a:visited { color: #ffffff; text-decoration:none;}
div#watchposition a:hover { color: #ffffff; text-decoration:none;}
div#watchposition a:active { color: #ffffff; text-decoration:none;}

    button#btn1 a:link { color: #ffffff; text-decoration:none;}
button#btn1 a:visited { color: #ffffff; text-decoration:none;}
button#btn1 a:hover { color: #ffffff; text-decoration:none;}
button#btn1 a:active { color: #ffffff; text-decoration:none;}

         button#btn2 a:link { color: #ffffff; text-decoration:none;}
button#btn2 a:visited { color: #ffffff; text-decoration:none;}
button#btn2 a:hover { color: #ffffff; text-decoration:none;}
button#btn2 a:active { color: #ffffff; text-decoration:none;}

          button#btn3 a:link { color: #ffffff; text-decoration:none;}
button#btn3 a:visited { color: #ffffff; text-decoration:none;}
button#btn3 a:hover { color: #ffffff; text-decoration:none;}
button#btn3 a:active { color: #ffffff; text-decoration:none;}

    #heading {
        font-size: 50px;
        position: relative;
        color: #716d6d;
        font-family: 'Roboto-Light';
    }
button:focus {outline:0;}

a.logout {text-decoration: none;}

.button1:hover {
    background-color: #fffcf6;
    color: #67c5f1;
}
    .rainbowText {
        font-family:arial black;
        background-image:
                linear-gradient(to right, red,orange,green,blue,indigo,violet);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: move 3000s linear infinite;
    }

    @keyframes move {
        to {
            background-position: 4500vh;
        }
    }

</style>

                    <script src="http://localhost/sanjaydo/js/plyr.js"></script>
        <link rel="stylesheet" href="http://localhost/sanjaydo/css/plyr.css">


</head>
<body>
<div id="background">


    <div id="header">
        <ul class="topnav" id="myTopnav">
            <li class="title"><img id="icon" src="../icon/logo.png" alt="Bindapur Do"/></li>
            <li class="home"><a href="http://localhost/sanjaydo">Home</a></li>
            <li class="anime"><a href="http://localhost/sanjaydo/member/about">About</a></li>
            <li class="vocaloid"><a href="http://localhost/sanjaydo/member/our_mission">Our Mission</a></li>
            <li class="manga"><a href="http://localhost/sanjaydo/member/form">Apply</a></li>
            <li class="members"><a href="http://localhost/sanjaydo/member/contact">Contact</a></li>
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
    <div class="main" id="main">
        <div class="explore auto-typing" id="center"></div>
        <div class="adventure" id="adv"><b>Hello! <span class="rainbowText"><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>, </span><a class="logout" href="../php/logout.php">logout</a></b></div>


        <div class="twobtn" id="twobtn" align="center">
            <a class="smoothScroll" href="#top">
                <button type="button" id="enter" class="enter" data-dismiss="modal">LOOK AROUND</button></a>

            <a class="smoothScroll" href="#registernlogin"><button align="center" class="button button1">CLICK TO CONTACT</button></a>
        </div></div> </div>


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
        <input placeholder="Username" type="text" id="username" value="<?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>" name="username" onFocus="func(this)" onblur="return validateName(name)" readonly/>
        <span class="textfieldRequiredMsg">>_></span></span>

                    <span id="sprytextfield2">
      <input value="<?php echo htmlspecialchars($_SESSION['email'], ENT_QUOTES); ?>" type="text" placeholder="Enter Email" name="email" id="email" onFocus="functy(this)" onblur="validateEmail(value)" readonly/><span id="emailError" style="display: none; color: #d40000;">Enter a valid email address!!!</span>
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
                <iframe width="560" height="315" src="https://www.youtube.com/embed/s47pdfAfYAo" frameborder="0" allowfullscreen></iframe>
                <script>
                    plyr.setup("#plyr-youtube");
                </script>

            </div>
            <div class="modal-footer">
                <button type="button" id="close" class="btn btn-default fancybox-close" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



<div style="z-index: 8;" class="tooltip"><a class="smoothScroll" href="#" id="top"><button type="button" class="register" data-dismiss="modal">Register Here</button></a></div>
<br><br><br>
<div class="containerd">
    <div class="itemd">
<div id="heading">
    Airman
</div>
<font size="4px"> Hello! My name is Sanjay Kumar Prasad an ex- service man retired from Indian Air Force. During serving in IAF till Oct 2008, my nature of job was related to discipline office and fire department.</font></div>
<div class="itemdq">

    <img width="100%" src="../image/rafale.jpg" alt="Rafle" >
</div>
</div>
</br>
<div class="containers">
    <div class="items"> <img width="100%" src="../image/fire_engineering.jpg" alt="Fire Engineer"></div>
    <div class="itemsq">
        <div id="heading">
            Fire Engineer
        </div>
        <font size="4px">My intention was to gain some professional degree from fire side. So, I did Diploma in Fire Engineering and also Diploma in Fire Safety Management from Delhi.</font>
    </div>
</div>
</br>
<div class="containerm">
    <div class="itemm">
        <div id="heading">
            LIC DO
        </div>
        <font size="4px">Till Sept 2008 I was posted to Air HQ Vayu Bhavan, my intention was to join as a fire officer in civil. But meanwhile one of my best friends suggested me to join LIC Of India, I took the exam and got myself selected as an ADO in Oct 2008.</font></div>
    <div class="itemmq"><img width="100%" src="../image/lic.jpg" alt="LIC"></div>
</div>
<br>
<br>



</div>
</div>
<div align="center" id="contact">
    <div id="mail">Get in Touch !</div>
    <form id="form" action="http://localhost/sanjaydo/php/mail.php" method="POST" onSubmit="MM_validateForm('name','','R','usernames','','RisEmail','message','','R');return document.MM_returnValue">

        <input value="<?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>" name="name" type="text" id="name" placeholder="Name" readonly/>
        <input type="hidden" name="Phone" value="<?php echo htmlspecialchars($_SESSION['Phone'], ENT_QUOTES); ?>">

        <input  value="<?php echo htmlspecialchars($_SESSION['email'], ENT_QUOTES); ?>" name="usernames" type="text" id="usernames"  placeholder="Email" readonly/></br>

        <textarea style="margin-top: 5px;" name="message" class="comet" id="message" placeholder="Message"></textarea></br>

        <input type="submit" class="submit" value="Submit" />

    </form>
</div>
</br></br>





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
     <div class="scroll"><div class="tooltip"><a class="smoothScroll" href="#" id="registernlogin"><button type="button" class="regist" data-dismiss="modal">Register Here</button></a></div></div>
    <div class="copyright"><a href="http://localhost/sanjaydo/member"><img id="is" src="../icon/iktousama.png" alt="Iktou Sama"/></a><div class="year">&copy; 2021</div></div></div>

<div id="copyright"></div>
</div>
     <script src="../js/min.autoType.1.0.0.js"></script>
     <script>



         //documention :
         autoTyping({
             container : document.querySelector('.auto-typing'),
             text : ['Hello!' , 'My Name Is', 'Sanjay', 'Kumar' ,'Prasad'],
             loop : true, //optional
             typeSpeed : 150,
             loopSpeed : 700,
             color : ['#69a3dd'],
             blink : true, //optional
             blinkSpeed : 400,
             blinkType : 'default', // flatted;

         }).start();



     </script>
<script src="../js/ajax1.11.3.js"></script>
<script src="../js/bootstrap3.3.4.js"></script>
<script src="../js/video.js"></script>
<script src="../js/slide.js"></script>
<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {validateOn:["blur", "change"]});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "email", {validateOn:["blur", "change"]});
</script>
     <script src='../js/cloudflare.js'></script>

     <script  src="../js/script.js"></script>
<script>
    $(document).ready(function(){
        $('#nav-icon1').click(function(){
            $(this).toggleClass('open');
        });
    });
</script>
</body>
</html>

