<?php require('../../includes/config.php');

//if not logged in redirect to login page
if(!$user->is_logged_in()){ header('Location: http://localhost/sanjaydo/form'); exit(); }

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
    <title>Form Sumbmition</title>
    <link rel="stylesheet" type="text/css" href="../../css/style.css">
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
<br/><br/></br></br>
<div style="font-size: 16px; text-align: center;" class="gridContainer clearfix">
Phone Pe: 9999999999<br/><br/>
<a href="https://paypal.me/kumareffect">Pay Pal</a>


  
  
 
  

  

</div>
<p>&nbsp; </p>
<p>&nbsp;</p>
    </div></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br>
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
