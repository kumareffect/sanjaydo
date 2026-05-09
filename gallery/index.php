<?php
ini_set('display_errors', 0);
error_reporting(E_ERROR | E_WARNING | E_PARSE);
require('../includes/config.php');
//if logged in redirect to members page
if( $user->is_logged_in() ){ header('Location: http://localhost/sanjaydo/member/gallery'); }
$username = $_POST['username'];
$password = $_POST['password'];
if($user->login($username,$password)) {
    $_SESSION['username'] = $username;
    header('Location: http://localhost/sanjaydo/member/gallery');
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
<head>
            <meta charset="utf-8" />
        <title>Our Gallery</title>
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <link rel="stylesheet" type="text/css" href="css/lightbox.min.css">
        <script type="text/javascript" src="js/lightbox-plus-jquery.min.js"></script>
    <script src="../SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="../SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">
            <meta name="theme-color" content="#0197f5" />
<meta name="description" content="Life - One for all Welcomes you to it's Contact Us Page So You can contact me here."/>   
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<meta property="og:url"                content="http://localhost/sanjaydo/about" />
<meta property="og:type"               content="website" />
<meta property="og:title"              content="Life - One for all" />
<meta property="og:description"        content="Welcome at Our Gallery, you can see me in the pictures with my agents at meeting and functions we do together." />
<meta property="fb:app_id" content="145289312628453" />
<meta property="og:image"   itemprop="image"   content="http://localhost/sanjaydo/gallery/images/small/7s.jpg" />
<meta itemprop="image" content="http://localhost/sanjaydo/gallery/images/small/7s.jpg">


      <link href="css/design.css" rel="stylesheet" type="text/css">
          <link href="../css/design.css" rel="stylesheet" type="text/css">
<meta name="description" content="Life one for all"/>   
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="http://localhost/sanjaydo/js/plyr.js" type="text/javascript"></script>
<link rel="stylesheet" href="http://localhost/sanjaydo/css/plyr.css"></link>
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


        <div align="center">

    
         
        
        
            <h1 style="color: #716d6d; font-family: 'Roboto-Light';">images Gallery</h1></br>
        <div class="gallerya">
        <a href="images/large/10bl.jpg" data-lightbox="gallery"><img src="images/small/1s.jpg" alt="1"></a>
        <a href="images/large/11bl.jpg" data-lightbox="gallery"><img src="images/small/2s.jpg" alt="1"></a>
        <a href="images/large/12bl.jpg" data-lightbox="gallery"><img src="images/small/3s.jpg" alt="1"></a>
        <a href="images/large/13bl.jpg" data-lightbox="gallery"><img src="images/small/4s.jpg" alt="1"></a>
        <a href="images/large/14bl.jpg" data-lightbox="gallery"><img src="images/small/5s.jpg" alt="1"></a>
        <a href="images/large/15bl.jpeg" data-lightbox="gallery"><img src="images/small/6s.jpg" alt="1"></a>
        <a href="images/large/16bl.jpeg" data-lightbox="gallery"><img src="images/small/7s.jpg" alt="1"></a>
        <a href="images/large/17bl.jpeg" data-lightbox="gallery"><img src="images/small/8s.jpg" alt="1"></a>
        <a href="images/large/18bl.jpeg" data-lightbox="gallery"><img src="images/small/9s.jpg" alt="1"></a>
        <a href="images/large/19bl.jpeg" data-lightbox="gallery"><img src="images/small/10s.jpg" alt="1"></a>
               </div>
               
                           <div class="galleryb">
        <a href="images/large/1bl.jpeg" data-lightbox="gallery"><img src="images/small/1bs.jpeg" alt="1"></a>
        <a href="images/large/2bl.jpeg" data-lightbox="gallery"><img src="images/small/2bs.jpeg" alt="1"></a>
        <a href="images/large/3bl.jpeg" data-lightbox="gallery"><img src="images/small/3bs.jpeg" alt="1"></a>
        <a href="images/large/4bl.jpeg" data-lightbox="gallery"><img src="images/small/4bs.jpeg" alt="1"></a>
        <a href="images/large/5bl.jpeg" data-lightbox="gallery"><img src="images/small/5bs.jpeg" alt="1"></a>
        <a href="images/large/6bl.jpeg" data-lightbox="gallery"><img src="images/small/6bs.jpeg" alt="1"></a>
        <a href="images/large/7bl.jpeg" data-lightbox="gallery"><img src="images/small/7bs.jpeg" alt="1"></a>
        <a href="images/large/8bl.jpeg" data-lightbox="gallery"><img src="images/small/8bs.jpeg" alt="1"></a>
        <a href="images/large/9bl.jpg" data-lightbox="gallery"><img src="images/small/9bs.jpg" alt="1"></a>
    </div>
               
               
               
</div>
        </br></br>



         </br></br>

   <div class="become" id="member">get registered and become one of us</div>

    <div align="center" id="largebox2">

 <div id="box4"></br><div class="regester" id="regester">Get Registerd </div>
   <div class="rigis"><div class="membership" id="membership">Do register and get a membership with us.</div></div></div> 
  <div align="center" id="box">

    <div id="box5"></div> 

   <div id="box6">
      <div id="logreg"><a href="http://localhost/sanjaydo/login">
       <div class="loggedin" id="loggedin">
     <button id="getlogged" class="getlogged">
     GET LOGGED IN
     </button>
    </div></a>

          <a href="http://localhost/sanjaydo/register"><div class="regestered" id="regestered">
    <button id="logeen" class="logeen"> 
   GET REGISTERD
    </button></div></a></div>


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
                <script  src="../js/script.js"></script>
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

