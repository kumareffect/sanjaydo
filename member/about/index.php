<?php require('../../includes/config.php'); 

//if not logged in redirect to login page
if(!$user->is_logged_in()){ header('Location: http://localhost/sanjaydo/about'); exit(); }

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
        <title>About Us</title>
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
<meta property="og:title"              content="Life - One for all Welcomes you to it's about section Get to know about me." />
<meta property="og:description"        content="Life - One for all Welcomes you to it's about section Get to know about me." />
<meta property="fb:app_id" content="145289312628453" />
<meta property="og:image"   itemprop="image"   content="http://localhost/sanjaydo/about/icon/about_us.png" />
<meta itemprop="image" content="http://localhost/sanjaydo/about/icon/about_us.png">

    <script src="http://localhost/sanjaydo/js/plyr.js" type="text/javascript"></script>
<link rel="stylesheet" href="http://localhost/sanjaydo/css/plyr.css"></link>
      <link href="../../about/css/design.css" rel="stylesheet" type="text/css">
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


        button:focus {outline:0;}

        a.logout {text-decoration: none;}

        .button1:hover {
            background-color: #fffcf6;
            color: #67c5f1;
        }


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
            top: 20px;
            font-size: 40px;
            position: relative;
            color: #716d6d;
            text-align: center;
            font-family: 'Roboto-Light';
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

        </br></br>
           <div id="heading">About Section</div></div></br>

           <div align="center" id="largebox1">


               <div id="box1">
                   <img id="website" src="../../image/website.png"   alt="Website"/>
                   <div class="heading1" id="heading1">Why LIC Agent?</div>
                   <div class="inner1" id="inner1">Why to choose career as an LIC Agent? But first of all I would like to ask you whether you want to work for a company
                       <b>OR</b>
                       you want to work for yourself?</div>


                   <button class="btn1" id="btn1"><a href="../why_lic_agent">Click To Know</a></button>
               </div>

               <div id="box2">
                   <img id="hacking" src="../../image/hacking.png" alt="Hacking"/>
                   <div class="heading2" id="heading2">Agent Locator</div>

                   <div class="inner2" id="inner2">Are you finding it difficult to get in touch with an LIC Agent? Don't worry my friend, I got a list of LIC Agents almost of every area in Delhi.</div>


                   <button class="btn2" id="btn2">
                       <a href="../agent_locator">Click To Know</a>
                   </button>
               </div>


               <div id="box3">
                   <img id="software" src="../../image/software.png" alt="Software"/>
                   <div class="heading3" id="heading3">As An LIC Agent</div>
                   <div class="inner3" id="inner3">As an Lic Agent what will your responsibility, come to know about your Job profile as an LIC Agent and Attributes to become successful LIC Agent.  </div>

                   <button class="btn3" id="btn3">
                       <a href="../as_an_lic_agent">Click To Know</a>
                   </button>
               </div>
           </div>


           <div class="wantto" id="tolearn">Introductory Information Regarding LIC Agency</div></div>
           <div id="introductory">
               <div class="inter">Introduction</div></br>
               <div class="internal"><ul>
                       <li>LIC agent is the person who provides advice on Life Insurance Planning to people to protect their family from unexpected events of death, disability and retirement of the bread winner. It is a noble profession indeed.</li>
                       <li>LIC agent also contributes to economic development of the country. As the money collected towards life insurance premium goes towards Nation Building Activities e.g: Roads, Railways, Ports, Bridges, Water supply, Electricity, Housing etc.</li>
                       <li>Top LIC agents earn between 3 crores to 4 crores per annum.</li>
                       <li>The average gross income of top 20% of LIC agents is above 12 lakhs per annum.</li>
                   </ul>

                   <div class="heading">You will be trained in such a way that you will be among top 20% of agents within 3 years’ time, the only pre-requisites are Passion and Hard work.</div>

                   <div class="inter1">Procedure to become LIC Agent</div></br>
                   <div class="internal1">
                       <ul>
                           <li>Education Qualification : 12th (10th pass will be considered for exceptional Candidates only)</li>
                           <li>Mandatory Class room Training for 25 hours. ( About 05 days) OR Online Training.</li>
                           <li>Passing of IRDA Examination.</li>
                           <li>Issue of License by IRDA.</li>
                       </ul>
                   </div>

                   <div class="inter2">Fees</div></br>
                   <div class="internal2">
                       <ul>
                           <li>150 Registration Fees.</li>
                           <li>100/- Online Training Fees. No Charges for Classroom training.</li>
                           <li>100/- IC -33 Study Material.</li>
                           <li>501/- IRDA Examination Fee.</li></br>
                           Total: 851/-</ul>
                   </div>

                   <div class="inter3">Strong LIC Brand</div><br/>
                   <div class="internal3">
                       <ul>
                           <li>You will be associated with one of the leading Life Insurance Company of the world. The brand image of LIC of India is huge, people in India identifies life Insurance as LIC only.</li>
                           <li>Assets Value of LIC is 31.11 lakh Crores, and you will be using that brand on your card.</li>
                           <li>Thus selling life Insurance policies for LIC of India is much easier.</li>
                           <li>Market Share of LIC of India as on 31/07/2019 is 73.1%</li>
                       </ul>
                   </div>



                   <div class="inter6">Benefits of LIC Agency as a Career</div>
                   <div class="internal6">
                       <ul>
                           <li>LIC agency is considered today as the highest paid profession in the world.</li>
                           <li>It also provides you with the Royalty Income.</li>
                           <li>You can start your own Business with less Capital Investment.</li>
                           <li>You have freedom to set your own working hours.</li>
                           <li>You have the opportunity to earn as per your potential.</li>
                           <li>Your work gets easier and less demanding as your business grows.</li>
                       </ul>
                   </div>
               </div>
               <div class="inter7">Remuneration</div>
               <div class="headings3">The remuneration will be paid to you in the form of Commission as percentage of premium collected through the policies sold by you.</div></br>
               <div class="internal7">
                   <ul>
                       <li>It is not a one time commission on a sale made by you.</li>
                       <li>It provides you the royalty income through out the term of policy.</li>
                       <li>As long as policy holder pays the Premium you will get the commission.</li>

                   </ul>
               </div>
               <div class="inter8">The Commission rates on regular premium policies are as under</div>
               <div class="internal8">First year Commission : 25% depending up on the type & term of the policy
                   + Bonus Commission : 40% of first year commission.
               </div>

               <div class="inter9">Renewal Commission</div>
               <div class="internal9">2nd and 3rd year of policy: 7.5% depending up on the type and term of policy.
                   4th year onwards : 5% depending up on the</br> type and term of policy.
               </div>
               <div class="inter10">Example of Commission on Endowment type of policy of Term 15 years and above</div>
               <div class="internal10">1st Year Commission : 25% of Premium.
                   Bonus Commission : 40% of first year Commission (i.e. 10% of Premium)
                   Total 1st Year Commission : 35% of Premium
               </div>
               <div class="inter11">Renewal Commission</div>
               <div class="internal11">2nd & 3rd Year of policy : 7.5% of Premium
                   4th Year onwards: 5% of Premium
               </div>
               <div class="inter12">Your Expected Commission for Next 5 years</div>
               <div class="internal12">
                   <table id="two" border="1">
                       <tr>
                           <th colspan="6">Expected Commission</th>
                       </tr>

                       <tr>
                           <th>Expected Premium</th>
                           <th>1st year</th>
                           <th>2nd year</th>
                           <th>3rd year</th>
                           <th>4th year</th>
                           <th>5th year</th>
                       </tr>

                       <tr>
                           <td>12,00,000</td>
                           <td>4,20,000</td>
                           <td>90,000</td>
                           <td>90,000</td>
                           <td>60,000</td>
                           <td>60,000</td>
                       </tr>

                       <tr>
                           <td>24,00,000</td>
                           <td></td>
                           <td>8,40,000</td>
                           <td>1,80,000</td>
                           <td>1,80,000</td>
                           <td>1,20,000</td>
                       </tr>

                       <tr>
                           <td>36,00,000</td>
                           <td colspan="2"></td>
                           <td>12,60,000</td>
                           <td>2,70,000</td>
                           <td>2,70,000</td>
                       </tr>

                       <tr>
                           <td>48,00,000</td>
                           <td colspan="3"></td>
                           <td>16,80,000</td>
                           <td>3,60,000</td>
                       </tr>

                       <tr>
                           <td>60,00,000</td>
                           <td colspan="4"></td>
                           <td>21,00,000</td>
                       </tr>

                       <tr>
                           <td>Total</td>
                           <td>4,20,000</td>
                           <td>9,30,000</td>
                           <td>15,30,000</td>
                           <td>21,90,000</td>
                           <td>29,10,000</td>
                       </tr>
                   </table>
               </div>

               <div class="heading4">As Years pass by your Renewal Commission keeps on increasing thereby assuring you a pension for the next 20 to 25 years when you stop working or to your family on your death.</div>

               <div class="heading5">We will make sure through our meticulous training that your earnings should be as per above chart, but that requires willingness on your part to take</br> lot of physical pain.</div>

               <div class="inter13">Club Memberships</div>
               <div class="internal13">Club Membership is the recognition bestowed upon the agents to increase their status in the society and in the Corporation.</div>

               <div class="inter14">Following are the levels of club membership depending upon the Business performance</div></br>
               <div class="internal14">
                   <ul>
                       <li>Branch Manager’s Club Member.</li>
                       <li>Divisional Manager’s Club Member.</li>
                       <li>Zonal Manager’s Club Member.</li>
                       <li>Chairman’s Club Member.</li>
                       <li>Corporate Club Member.</li>
                   </ul>
               </div>
               <div class="inter15">Following additional benefits are given over and above the commissions’ payable</div></br>
               <div class="internal15">
                   <ul>
                       <li>Office Allowance to maintain your own office.</li>
                       <li>Reimbursement of Sales Promotional Gift items.</li>
                       <li>Interest free advance for purchase of Car/Motorbike.</li>
                       <li>Interest free advance for purchase of office equipments.</li>
                       <li>Interest free advance for Training.</li>
                       <li>Interest free Festival Advance.</li>
                       <li>Housing loan at concessional rate of interest.</li>
                       <li>Term Insurance and Mediclaim benefits.</li>
                       <li>Guest house facility throughout India at concessional rates as applicable to employees.</li>
                       <li>Annual Convention.</li>
                       <li>Attestation authority.</li>
                   </ul>
               </div>
               <div class="heading6">The total monetary equivalent of all above benefits ranges from 5,500 to 5,50,000, depending up on level of </br>Club Membership.</div>
               </br></br></div>


  
   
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
                       <script  src="../../js/script.js"></script>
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

