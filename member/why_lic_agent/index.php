<?php require('../../includes/config.php'); 
//if not logged in redirect to login page
if(!$user->is_logged_in()){ header('Location: http://localhost/sanjaydo/why_lic_agent'); exit(); }


      $msg="";

require_once '../../includes/config.php';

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
    $uploadPath = "../../upload/" . $newFileName;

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
        <title>Why as an lic agent?</title>
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <link rel="stylesheet" type="text/css" href="css/lightbox.min.css">
        <script type="text/javascript" src="js/lightbox-plus-jquery.min.js"></script>
    <script src="../../js/validation.js"></script>
    <script src="../../SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="../../SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">
            <meta name="theme-color" content="#0197f5" />
<meta name="description" content="Life - One for all Welcomes you to it's about section Get to know about me."/>   
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<meta property="og:url"                content="http://localhost/sanjaydo/about" />
<meta property="og:type"               content="website" />
<meta property="og:title"              content="Life - One for all Welcomes you to it's our work section Get to know how do we work." />
<meta property="og:description"        content="Life - One for all Welcomes you to it's our work section Get to know how do we work." />
<meta property="fb:app_id" content="145289312628453" />
<meta property="og:image"   itemprop="image"   content="http://localhost/sanjaydo/about/icon/our_work.png" />
<meta itemprop="image" content="http://localhost/sanjaydo/about/icon/our_work.png">


      <link href="../../css/design.css" rel="stylesheet" type="text/css">
          <link href="../../why_lic_agent/css/design.css" rel="stylesheet" type="text/css">
    <link href="../../why_lic_agent/css/two.css" rel="stylesheet" type="text/css">
<meta name="description" content="Life one for all"/>   
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="../../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../../css/bootstrap3.3.4.css" rel="stylesheet" type="text/css">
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

        

</br></br>
            <div style="position: relative; text-align: justify;" id="introductory">


            <div class="become" style="top: 40px;" id="member">Why career as LIC Agent?</div></br>

                <div style="position: relative; top: 0px;" class="internal9"><b> you want to work for a Company?</b></br>
OR</br>
<b>Do you want to work for yourself?</b>
</div>

                <div style="font-size: 21px;" class="inter">"Our mission is to explore and enhance the quality of life of people through financial security by providing professional, healthy and ethical support."</div>

<div class="internal"><ul>
    	<li> Dear Future Entrepreneur,
As you are reading this, I probably don’t need to convince you that working for someone else really sucks.
You sacrifice your health, sleep, family time and best years of your life for a company that doesn’t appreciate you. This doesn’t seem like a winning strategy at all.</li></br>


                    <li>As per Dr S Ramadorai, adviser to the prime minister in the national council on skill development, Government of India, We are a young economy and we are only growing younger. In 2020, the average Indian will be only 29 years old – compare that with 37 in China and the US, 45 in West Europe and 48 in Japan. 65 per cent of our people will be in the working age group, and this age advantage for India is expected to continue for at least three decades till 2040.</li></br>

    <li>ACCORDING to an estimate, we need to create around 1 to 1.5 crore jobs per year for the next decade to provide gainful employment to India’s young population. Large businesses in India, both in the public and private sector, will not be able to generate employment at such a large scale.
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
</div>
        <script src="../../js/ajax1.11.3.js"></script>
<script src="../../js/bootstrap3.3.4.js"></script>
                <script src="../../js/video.js"></script>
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


