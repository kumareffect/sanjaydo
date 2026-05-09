<?php require('../../includes/config.php');

//if not logged in redirect to login page
if(!$user->is_logged_in()){ header('Location: http://localhost/sanjaydo/form'); exit(); }


// ✅ FIXED createDirectory (using ../../upload)
function createDirectory() {
    if(isset($_POST["email"])){
        $email = $_POST["email"];

        // sanitize email
        $safeEmail = str_replace(['@', '.'], '_', $email);

        // correct main upload directory
        $dir = "../../upload/".$safeEmail;

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }
}
?>

<?php
if (isset($_POST['submit'])) {
    createDirectory();
}
?>


<?php

include("../../includes/db.php");
extract($_REQUEST);

if(isset($_POST['submit'])){

    $email = $_POST['email'];
    $safeEmail = str_replace(['@', '.'], '_', $email);
    $name = $_POST['name'];

    $photo = $_FILES['photo']['name'];
    $signature = $_FILES['signature']['name'];
    $tenth_certificate = $_FILES['tenth_certificate']['name'];
    $twelfth_certificate = $_FILES['twelfth_certificate']['name'];
    $pan_card = $_FILES['pan_card']['name'];
    $aadhar_card = $_FILES['aadhar_card']['name'];


    $exten = pathinfo($photo,PATHINFO_EXTENSION);
    $ran=rand(0,100000);
    $re='doc'.date('Ymd').$ran;
    $pic=$re.'.'.$exten;

    $extens = pathinfo($signature,PATHINFO_EXTENSION);
    $rand=rand(0,100000);
    $ren='doc'.date('Ymd').$rand;
    $sign=$ren.'.'.$extens;

    $extensi = pathinfo($tenth_certificate,PATHINFO_EXTENSION);
    $rando=rand(0,100000);
    $rena='doc'.date('Ymd').$rando;
    $tenth=$rena.'.'.$extensi;

    $extensio = pathinfo($twelfth_certificate,PATHINFO_EXTENSION);
    $random=rand(0,100000);
    $renam='doc'.date('Ymd').$random;
    $twelfth=$renam.'.'.$extensio;

    $extension = pathinfo($pan_card,PATHINFO_EXTENSION);
    $randomn=rand(0,100000);
    $rename='doc'.date('Ymd').$randomn;
    $pan=$rename.'.'.$extension;

    $extensions = pathinfo($aadhar_card,PATHINFO_EXTENSION);
    $randomno=rand(0,100000);
    $renames='doc'.date('Ymd').$randomno;
    $aadhar=$renames.'.'.$extensions;


    // ✅ SAME PATH USED HERE
    $uploadDir = "../../upload/".$safeEmail;

    move_uploaded_file($_FILES['photo']['tmp_name'],$uploadDir."/".$pic);
    move_uploaded_file($_FILES['signature']['tmp_name'],$uploadDir."/".$sign);
    move_uploaded_file($_FILES['tenth_certificate']['tmp_name'],$uploadDir."/".$tenth);
    move_uploaded_file($_FILES['twelfth_certificate']['tmp_name'],$uploadDir."/".$twelfth);
    move_uploaded_file($_FILES['pan_card']['tmp_name'],$uploadDir."/".$pan);
    move_uploaded_file($_FILES['aadhar_card']['tmp_name'],$uploadDir."/".$aadhar);


    mysqli_query($db,"insert into doc_upload(email, photo, signature, tenth_certificate, twelfth_certificate, pan_card, aadhar_card) 
    values('$email','$pic','$sign','$tenth','$twelfth','$pan','$aadhar')");
    
    echo "<script>
        alert('Your file has been uploaded successfully');
    </script>";

    $msg= "Uploaded Successfully ^~^";
}

?>

<?php

if (isset($_POST['submit']) && !empty($_POST['email'])) {
    $MESSAGE_BODY="";
    $ToEmail = 'demo@gmail.com';
    $EmailSubject = 'New Document For Agency';
    $mailheader = "From: ".$_POST["email"]."\r\n";
    $mailheader .= "Reply-To: ".$_POST["email"]."\r\n";
    $mailheader .= "Content-type: text/html; charset=iso-8859-1\r\n";
    $MESSAGE_BODY .= "<b><h3>Name:</b> ".$_POST["name"].". "." ".'</h3><br/><br/>';
    $MESSAGE_BODY .= "<b><h3>Email:</b> ".$_POST["email"].". "." ".'</h3><br/><br/>'.". "." ";
    $MESSAGE_BODY .= '<b><h3>Photo:</h3></b><br/><img src='.$_POST["image"].$pic.' alt="Photo" /><br/>'.". ";
    $MESSAGE_BODY .= '<b><h3>Signature:</h3></b><br/><img src='.$_POST["signs"].$sign.' alt="Photo" /><br/>'.". ";
    $MESSAGE_BODY .= '<b><h3>10th Certificate:</h3></b><br/><img src='.$_POST["tenthcertificate"].$tenth.' alt="10th Certificate"/><br/>'.". ";
    $MESSAGE_BODY .= '<b><h3>12th Certificate:</h3></b><br/><img src='.$_POST["twefthcertificate"].$twelfth.' alt="12th Certificate"/><br/>'.". ";
    $MESSAGE_BODY .= '<b><h3>Pan Card:</h3></b><br/><img src='.$_POST["pancard"].$pan.' alt="Pan Card"/><br/>'.". ";
    $MESSAGE_BODY .= '<b><h3>Aadhar Card:</h3></b><br/><img src='.$_POST["aadharcard"].$aadhar.' alt="Aadhar Card"/><br/><br/>'.". ";
    mail($ToEmail, $EmailSubject, $MESSAGE_BODY, $mailheader) or die ("Failure");
}
?>



<html class="">
<!--<![endif]-->
<head>
    <meta charset="utf-8" />
    <title>Upload your documents</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>

    <link href="css/style.css" rel="stylesheet" type="text/css">
    <link href="../../css/style.css" rel="stylesheet" type="text/css">
    <link href="../../css/design.css.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" type="text/css" href="css/lightbox.min.css">
    <script type="text/javascript" src="js/lightbox-plus-jquery.min.js"></script>
    <script src="../../js/validation.js"></script>
    <script src="../../SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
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


    <link href="css/design.css" rel="stylesheet" type="text/css">

    <meta name="description" content="Life one for all"/>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="../../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="css/bootstrap3.3.4.css" rel="stylesheet" type="text/css">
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
        .form {
            color: black;
            font-size: 14px;
            border-radius: 15px/15px;
            margin-top: 1px;
            cursor: pointer;
            outline: none;
            background: linear-gradient(to right , #0197f5, #1e73be);
            margin-top: 10px;
            display: inline;
            text-align: center;
        }

        file {
            position: relative;
            display: inline;
        }
    </style>

</head>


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

<body alignment="center" ></br></br></br></br></br>


<div style="font-size: 22px; color: #128de6; text-align:center;">Upload Your Document</div></br>
<div class="gridContainer clearfix">
    <div style="text-align: center;" id="LayoutDiv1"><form id="form1" name="form1" enctype="multipart/form-data" method="post" action="">

            <input type = "hidden" style = "width: 220px;" value="<?php echo $_SESSION['email']; ?>" class = "form-control" name = "email" />
            <input type = "hidden" style = "width: 220px;" value="<?php echo $_SESSION['username']; ?>" class = "form-control" name = "name" />
            <script>
                $('#photo').on('change', function() {
                    var numb = $(this)[0].files[0].size/1024/1024;
                    numb = numb.toFixed(2);
                    if(numb > 2){
                        alert('to big, maximum is 2MB. You file size is: ' + numb +' MB');
                    } else {
                        alert('it okey, your file has ' + numb + 'MB')
                    }
                });
            </script>
            <div class="form"></div>
            <br/><label for="photo">1. Passport Size Photograph</label>
            <input class="form" required accept=".png, .jpg, .jpeg, .gif" type="file" name="photo" id="photo"  onchange="updateFileName()" />
            <br/><label for="signature">2. Signature Of Candidate</label>
            <input class="form" required accept=".png, .jpg, .jpeg, .gif" type="file" name="signature" id="signature" onchange="updateFileNames()" />
            <br/><label for="10th certificate">3. 10TH Certificate (which has DOB)</label>
            <input class="form" required accept=".png, .jpg, .jpeg, .gif" type="file" name="tenth_certificate" id="tenth_certificate" onchange="updateFileNam()" />

            <br/><label for="12th certificate">4. 12TH Certificate </label>
            <input class="form" accept=".png, .jpg, .jpeg, .gif" type="file" name="twelfth_certificate" id="twelfth_certificate" onchange="updateFileNami()"/>
            <br/><label for="pan card">5. Pan Card </label>
            <input class="form" required accept=".png, .jpg, .jpeg, .gif" type="file" name="pan_card" id="pan_card" onchange="updateFileNamu()"/>

            <br/><label for="aadhar card">6. Aadhar Card </label><input style="text-align: center;" class="form" required accept=".png, .jpg, .jpeg, .gif" type="file" name="aadhar_card" id="aadhar_card" onchange="updateFileNamhh()"/>


            <script type="text/javascript">
                $('#photo').on('change', function() {
                    var numb = $(this)[0].files[0].size/1024/1024;
                    numb = numb.toFixed(1);
                    if(numb > 1){
                        document.getElementById("photo").value = null;
                        alert('to big, maximum is 1MB. Your file size is: ' + numb +' MB');
                    } else {

                    }
                });
            </script>

            <script type="text/javascript">
                $('#signature').on('change', function() {
                    var numb = $(this)[0].files[0].size/1024/1024;
                    numb = numb.toFixed(1);
                    if(numb > 1){
                        document.getElementById("signature").value = null;
                        alert('to big, maximum is 1MB. Your file size is: ' + numb +' MB');
                    } else {

                    }
                });
            </script>

            <script type="text/javascript">
                $('#tenth_certificate').on('change', function() {
                    var numb = $(this)[0].files[0].size/1024/1024;
                    numb = numb.toFixed(1);
                    if(numb > 1){
                        document.getElementById("tenth_certificate").value = null;
                        alert('to big, maximum is 1MB. Your file size is: ' + numb +' MB');
                    } else {

                    }
                });
            </script>

            <script type="text/javascript">
                $('#twelfth_certificate').on('change', function() {
                    var numb = $(this)[0].files[0].size/1024/1024;
                    numb = numb.toFixed(1);
                    if(numb > 1){
                        document.getElementById("twelfth_certificate").value = null;
                        alert('to big, maximum is 1MB. Your file size is: ' + numb +' MB');
                    } else {

                    }
                });
            </script>

            <script type="text/javascript">
                $('#pan_card').on('change', function() {
                    var numb = $(this)[0].files[0].size/1024/1024;
                    numb = numb.toFixed(1);
                    if(numb > 1){
                        document.getElementById("pan_card").value = null;
                        alert('to big, maximum is 1MB. Your file size is: ' + numb +' MB');
                    } else {

                    }
                });
            </script>

            <script type="text/javascript">
                $('#aadhar_card').on('change', function() {
                    var numb = $(this)[0].files[0].size/1024/1024;
                    numb = numb.toFixed(1);
                    if(numb > 1){
                        document.getElementById("aadhar_card").value = null;
                        alert('to big, maximum is 1MB. Your file size is: ' + numb +' MB');
                    } else {

                    }
                });
            </script>


            <script>
                function updateFileName() {
                    var photo = document.getElementById('photo');
                    var image = document.getElementById('image');


                    image.value = photo.value.replace();

                    image.value = ("C:\\fakepath\\", "http://localhost/sanjaydo/upload/<?php echo $_SESSION['email']; ?>/");


                }
            </script>



            <script>
                function updateFileNames() {
                    var signature = document.getElementById('signature');
                    var signs = document.getElementById('signs');
                    var fileNameIndex = signature.value.lastIndexOf("\\");

                    signs.value = signature.value.replace();

                    signs.value = ("C:\\fakepath\\", "http://localhost/sanjaydo/upload/<?php echo $_SESSION['email']; ?>/");

                }
            </script>


            <script>
                function updateFileNam() {
                    var tenth_certificate = document.getElementById('tenth_certificate');
                    var tenthcertificate = document.getElementById('tenthcertificate');
                    var fileNameIndex = tenth_certificate.value.lastIndexOf("\\");

                    tenthcertificate.value = tenth_certificate.value.replace();

                    tenthcertificate.value = ("C:\\fakepath\\", "http://localhost/sanjaydo/upload/<?php echo $_SESSION['email']; ?>/");

                }
            </script>


            <script>
                function updateFileNami() {
                    var twelfth_certificate = document.getElementById('twelfth_certificate');
                    var twefthcertificate = document.getElementById('twefthcertificate');
                    var fileNameIndex = twelfth_certificate.value.lastIndexOf("\\");

                    twefthcertificate.value = twelfth_certificate.value.replace();

                    twefthcertificate.value = ("C:\\fakepath\\", "http://localhost/sanjaydo/upload/<?php echo $_SESSION['email']; ?>/");

                }
            </script>

            <script>
                function updateFileNamu() {
                    var pan_card = document.getElementById('pan_card');
                    var pancard = document.getElementById('pancard');
                    var fileNameIndex = pan_card.value.lastIndexOf("\\");

                    pancard.value = pan_card.value.replace();

                    pancard.value = ("C:\\fakepath\\", "http://localhost/sanjaydo/upload/<?php echo $_SESSION['email']; ?>/");

                }
            </script>



            <script>
                function updateFileNamhh() {
                    var aadhar_card = document.getElementById('aadhar_card');
                    var aadharcard = document.getElementById('aadharcard');
                    var fileNameIndex = aadhar_card.value.lastIndexOf("\\");

                    aadharcard.value = aadhar_card.value.replace();

                    aadharcard.value = ("C:\\fakepath\\", "http://localhost/sanjaydo/upload/<?php echo $_SESSION['email']; ?>/");

                }
            </script>










            <input type="hidden" id="image" name="image" value=""/>
            <input type="hidden" name="signs" id="signs" value=""/>
            <input type="hidden" name="tenthcertificate" id="tenthcertificate" value=""/>
            <input type="hidden" name="twefthcertificate" id="twefthcertificate" value=""/>
            <input type="hidden" name="pancard" id="pancard" value=""/>
            <input type="hidden" name="aadharcard" id="aadharcard" value=""/>



            <input type="hidden" "/>



            </br></br></br></br>

            <input type="submit" class="submit" name="submit" id="submit" value="Submit" />

    </div>






    </form>

</div>
</div>

</div></br></br></br></br>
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
    <script src="../../js/video.js"></script>
    <script>
        $(document).ready(function(){
            $('#nav-icon1').click(function(){
                $(this).toggleClass('open');
            });
        });
    </script>
</body>
</html>
