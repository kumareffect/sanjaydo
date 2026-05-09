<?php 
require('includes/config.php');

// if logged in redirect
if($user->is_logged_in()){
    header('Location: http://localhost/sanjaydo/member');
    exit;
}

// form submitted
if(isset($_POST['submit'])){

    // Initialize variables safely
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['Phone'] ?? '';
    $day = $_POST['Day'] ?? '';
    $month = $_POST['Month'] ?? '';
    $year = $_POST['Year'] ?? '';
    $country = $_POST['Country'] ?? '';
    $sex = $_POST['sex'] ?? '';
    $agency_yes = $_POST['Agency_Yes'] ?? '';
    $agency_no = $_POST['Agency_No'] ?? '';
    $agency_not_sure = $_POST['Agency_Not_Sure'] ?? '';
    $agency_future = $_POST['Agency_May_be_in_future'] ?? '';

    // ---------------- VALIDATION ----------------

    if(strlen($username) < 3){
        $error[] = "Username too short";
    }

    if(strlen($password) < 3){
        $error[] = "Password too short";
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error[] = "Invalid email";
    }

    // check username exists
    $stmt = $db->prepare('SELECT username FROM members WHERE username = :username');
    $stmt->execute([':username' => $username]);
    if($stmt->fetch()){
        $error[] = "Username already exists";
    }

    // check email exists
    $stmt = $db->prepare('SELECT email FROM members WHERE email = :email');
    $stmt->execute([':email' => $email]);
    if($stmt->fetch()){
        $error[] = "Email already exists";
    }

    // ---------------- INSERT ----------------

    if(empty($error)){

        $hashedpassword = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $db->prepare('INSERT INTO members 
            (username, password, email, Phone, Day, Month, Year, Country, sex, Agency_Yes, Agency_No, Agency_Not_Sure, Agency_May_be_in_future, active) 
            VALUES 
            (:username, :password, :email, :Phone, :Day, :Month, :Year, :Country, :sex, :Agency_Yes, :Agency_No, :Agency_Not_Sure, :Agency_May_be_in_future, :active)');

            $stmt->execute([
                ':username' => $username,
                ':password' => $hashedpassword,
                ':email' => $email,
                ':Phone' => $phone,
                ':Day' => $day,
                ':Month' => $month,
                ':Year' => $year,
                ':Country' => $country,
                ':sex' => $sex,
                ':Agency_Yes' => $agency_yes,
                ':Agency_No' => $agency_no,
                ':Agency_Not_Sure' => $agency_not_sure,
                ':Agency_May_be_in_future' => $agency_future,
                ':active' => 'Yes'
            ]);

            // ---------------- MAIL (optional) ----------------
            $MESSAGE_BODY = ""; // FIXED

            $MESSAGE_BODY .= "Username: $username <br>";
            $MESSAGE_BODY .= "Email: $email <br>";
            $MESSAGE_BODY .= "Phone: $phone <br>";

            // ⚠️ comment this if XAMPP
            // mail($email, "Registration", $MESSAGE_BODY);
            echo "<script>alert("User Registered Successfully");</script>";
            header('Location: ../login/index.php');
            exit;

        } catch(PDOException $e){
            $error[] = $e->getMessage();
        }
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


    <meta charset="utf-8">
    <meta name="theme-color" content="#0197f5" />
    <meta name="description" content="Life - One for all Get registered for full axis to our community."/>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <meta property="og:url"                content="http://localhost/sanjaydo/register" />
    <meta property="og:type"               content="website" />
    <meta property="og:title"              content="Life - One for all" />
    <meta property="og:description"        content="Life - One for all Get registered for full axis to our community." />
    <meta property="fb:app_id" content="145289312628453" />
    <meta property="og:image"   itemprop="image"   content="https://www.kumarproject.in/sanjaydoregister/icon/register.png" />
    <meta itemprop="image" content="https://www.kumarproject.in/sanjaydoregister/icon/register.png">


    <title>Registration</title>
    <link href="css/bootstrap3.3.4.css" rel="stylesheet" type="text/css">
    <link href="css/style.css" rel="stylesheet" type="text/css">
    <script src="js/validation.js"></script>
    <script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
    <script src="SpryAssets/SpryValidationPassword.js" type="text/javascript"></script>
    <script src="SpryAssets/SpryValidationSelect.js" type="text/javascript"></script>
    <script src="SpryAssets/SpryValidationRadio.js" type="text/javascript"></script>

    <link href="css/spryasset.css" rel="stylesheet" type="text/css">
    <script src="js/spryasset.js" type="text/javascript"></script>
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
    <link href="SpryAssets/SpryValidationSelect.css" rel="stylesheet" type="text/css">
    <link href="SpryAssets/SpryValidationRadio.css" rel="stylesheet" type="text/css">

    <script src="js/Script.js"></script>
</head>
<body>
<div id="header">

    <img src="icon/logo.png" height="36" style="position: relative; left: 10px; top: 12px;" alt="Life"/>

    <div id="background">

        </br> </br>




        <div id="register">REGISTER</div>


        <div style="position: relative; top: -20px;" id="getregistered">
            <form action="" method="post" name="registration" autocomplete="off">


                <?php
                //check for any errors
                if(isset($error)){
                    foreach($error as $error){
                        echo '<p class="bg-danger">'.$error.'</p>';
                    }
                }

                //if action is joined show sucess
                if(isset($_GET['action']) && $_GET['action'] == 'joined'){
                    echo '<span style="color:#ffffff;text-align:center;font-size:20px;">Registration successful, please check your email to activate your account.</span>';
                }
                ?>
                <br> <br> <br>
                <span id="sprytextfield1">
        <input placeholder="Username" type="text" id="username" name="username" onFocus="func(this)" onblur="return validateName(name)"/>
        <span class="textfieldRequiredMsg">Username can't be blank!!!</span></span>
                <script type="text/javascript">
                    function func(x) {
                        x.style.background = "linear-gradient(to right, #0280cf, #063355)";
                        x.style.color = "#e6e6e6";
                    }
                </script>

                <br>
                <span id="sprypassword1">
           <input placeholder="Password" type="Password" id="password" name="password" onFocus="funct(this)" onblur="return validateName1(name)"/>
           <span class="passwordRequiredMsg">Password can't be blank!!!</span></span>
                <script type="text/javascript">
                    function funct(x) {
                        x.style.background = "linear-gradient(to right, #0280cf, #063355)";
                        x.style.color = "#e6e6e6";
                    }
                </script>


                <br>
                <span id="sprytextfield2">
      <input type="text" placeholder="Enter Email" name="email" id="email" onFocus="functy(this)" onblur="validateEmail(value)"/><span id="emailError" style="display: none; color: #d40000;">Enter a valid email address!!!</span>
      <span class="textfieldRequiredMsg">Email address can't be blank!!!</span><span class="textfieldInvalidFormatMsg">Invalid format >_></span></span>
                <script type="text/javascript">
                    function functy(x) {
                        x.style.background = "linear-gradient(to right, #0280cf, #063355)";
                        x.style.color = "#e6e6e6";
                    }
                </script>
                <br>
                <span id="sprytextfield3">
      <input type="text" placeholder="Phone" name="Phone" size="15" id="Phone" onFocus="functl(this)" onblur="validateEmail1(value)"/>
            <span id="PhoneError" style="display: none; color: #d40000;">Enter Your 10 Digit Mobile No.</span>
      <span class="textfieldInvalidFormatMsg">Invalid format >_></span><span class="textfieldRequiredMsg">Enter your mobile no!!!</span><span class="textfieldMinCharsMsg">To Small >_> </span><span class="textfieldMinValueMsg">The entered value is less than the minimum required.</span></span>
                <script type="text/javascript">
                    function functl(x) {
                        x.style.background = "linear-gradient(to right, #0280cf, #063355)";
                        x.style.color = "#e6e6e6";
                    }
                </script>
                <br>
                <span id="spryselect1">
      <select name="Day" id="Day" onFocus="functa(this)" onBlur="validateSelect(name) ">
        <option value="">Day </option>
        <option value="1">01 </option>
        <option value="2">02 </option>
        <option value="3">03 </option>
        <option value="4">04 </option>
        <option value="5">05 </option>
        <option value="6">06 </option>
        <option value="7">07 </option>
        <option value="8">08 </option>
        <option value="9">09 </option>
        <option value="10">10 </option>
        <option value="11">11 </option>
        <option value="12">12 </option>
        <option value="13">13 </option>
        <option value="14">14 </option>
        <option value="15">15 </option>
        <option value="16">16 </option>
        <option value="17">17 </option>
        <option value="18">18 </option>
        <option value="19">19 </option>
        <option value="20">20 </option>
        <option value="21">21 </option>
        <option value="22">22 </option>
        <option value="23">23 </option>
        <option value="24">24 </option>
        <option value="25">25 </option>
        <option value="26">26 </option>
        <option value="27">27 </option>
        <option value="28">28 </option>
        <option value="29">29 </option>
        <option value="30">30 </option>
        <option value="31">31 </option>
      </select>
      <span class="selectRequiredMsg">Day of Birth!!!</span></fieldset>
                    <script type="text/javascript">
                   function functa(x) {
                       x.style.background = "#0197f5";
                       x.style.color = "#191840";
                   }
               </script>
      <span id="spryselect2">
      <select name="Month" id="Month" onFocus="functe(this)" onBlur="validateSelect(name)">
        <option value="">Month </option>
        <option value="1">January </option>
        <option value="2">February </option>
        <option value="3">March </option>
        <option value="4">April </option>
        <option value="5">May </option>
        <option value="6">June </option>
        <option value="7">July </option>
        <option value="8">August </option>
        <option value="9">September </option>
        <option value="10">October </option>
        <option value="11">November </option>
        <option value="12">December </option>
      </select>
      <span class="selectRequiredMsg">Month of Birth!!!</span></fieldset>
          <script type="text/javascript">
                   function functe(x) {
                       x.style.background = "#0197f5";
                       x.style.color = "#191840";
                   }
               </script>
      <span id="spryselect3">
                <select name="Year" id="Year" onFocus="functi(this)" onBlur="validateSelect(name)">
                  <option value="">Year </option>
                    <option value="1950">1950 </option>
                  <option value="1950">1950 </option>
                  <option value="1951">1951 </option>
                  <option value="1952">1952 </option>
                  <option value="1953">1953 </option>
                  <option value="1954">1954 </option>
                  <option value="1955">1955 </option>
                  <option value="1956">1956 </option>
                  <option value="1957">1957 </option>
                  <option value="1958">1958 </option>
                  <option value="1959">1959 </option>
                  <option value="1960">1960 </option>
                  <option value="1961">1961 </option>
                  <option value="1962">1962 </option>
                  <option value="1963">1963 </option>
                  <option value="1964">1964 </option>
                  <option value="1965">1965 </option>
                  <option value="1966">1966 </option>
                  <option value="1967">1967 </option>
                  <option value="1968">1968 </option>
                  <option value="1969">1969 </option>
                  <option value="1970">1970 </option>
                  <option value="1971">1971 </option>
                  <option value="1972">1972 </option>
                  <option value="1973">1973 </option>
                  <option value="1974">1974 </option>
                  <option value="1975">1975 </option>
                  <option value="1976">1976 </option>
                  <option value="1977">1977 </option>
                  <option value="1978">1978 </option>
                  <option value="1979">1979 </option>
                  <option value="1980">1980 </option>
                  <option value="1981">1981 </option>
                  <option value="1982">1982 </option>
                  <option value="1983">1983 </option>
                  <option value="1984">1984 </option>
                  <option value="1985">1985 </option>
                  <option value="1986">1986 </option>
                  <option value="1987">1987 </option>
                  <option value="1988">1988 </option>
                  <option value="1989">1989 </option>
                  <option value="1990">1990 </option>
                  <option value="1991">1991 </option>
                  <option value="1992">1992 </option>
                  <option value="1993">1993 </option>
                  <option value="1994">1994 </option>
                  <option value="1995">1995 </option>
                  <option value="1996">1996 </option>
                  <option value="1997">1997 </option>
                  <option value="1998">1998 </option>
                  <option value="1999">1999 </option>
                  <option value="2000">2000 </option>
                  <option value="2001">2001 </option>
                  <option value="2002">2002 </option>
                  <option value="2003">2003 </option>
                  <option value="2004">2004 </option>
                  <option value="2005">2005 </option>
                  <option value="2006">2006 </option>
                  <option value="2007">2007 </option>
                  <option value="2008">2008 </option>
                  <option value="2009">2009 </option>
                  <option value="2010">2010 </option>
                </select>
                <span class="selectRequiredMsg">Year of Birth</span></span><span class="YearError" id="YearError" style="display: none; color: #d40000;">>_></span></fieldset>
          <script type="text/javascript">
                   function functi(x) {
                       x.style.background = "#0197f5";
                       x.style.color = "#191840";
                   }
               </script>
	<br>
	<span id="spryselect4">
	<select name="Country" id="Country" onFocus="functo(this)" onblur="validateSelect(name)">
	  <option value="" selected>District</option>
	  <option value="New Delhi">New Delhi</option>
	  <option value="North Delhi">North Delhi</option>
	  <option value="North West Delhi">North West Delhi</option>
	  <option value="West Delhi Samoa">West Delhi Samoa</option>
	  <option value="South West Delhi">South West Delhi</option>
	  <option value="South Delhi">South Delhi</option>
	  <option value="South East Delhi">South East Delhi</option>
	  <option value="Central Delhi">Central Delhi</option>
	  <option value="North East Delhi">North East Delhi</option>
	  <option value="Shahdara">Shahdara</option>
	  <option value="East Delhi">East Delhi</option>
	  </select>
	<span class="selectRequiredMsg">Select your country!!!</span></span></fieldset>
          <script type="text/javascript">
                   function functo(x) {
                       x.style.background = "#0197f5";
                       x.style.color = "#191840";
                   }
               </script>
	<br>
            <br>

       <font color="#0197f5" face="Modern No. 20" size="4px">Select Your Sex:</font><br>
           <span id="spryradio1">
        <label>
          <input type="radio" name="sex" value="male" id="RadioGroup1_0">
          <font color="#004f81"> Male</font></label>
        <label>
          <input type="radio" name="sex" value="female" id="RadioGroup1_1">
          <font color="#004f81"> Female</font></label>
        <br>
        <span class="radioRequiredMsg">Select your gender!!!</span></span> <br>

          <font color="#0197f5" face="Modern No. 20" size="4px">Are you interested in LIC agency?</font><br>
          <span id="sprycheckbox1">
            <input type="checkbox" name="Agency_Yes" value="Yes I want" id="124">
            <label for="Agency_Yes">Yes</label>
            <input type="checkbox" name="Agency_No" value="No I don't" id="124">
            <label for="Agency_No">No</label><br>
            <input type="checkbox" name="Agency_Not_Sure" value="I am not sure" id="124">
            <label for="Agency_Not_Sure">Not Sure</label>
            <input type="checkbox" name="Agency_May_be_in_future" value="I will think about it" id="124">
            <label for="Agency_May_be_in_future">May be in future</label>

          <span class="checkboxRequiredMsg">Please Select One!!!</span></span><span id="spryradio2"></br>

              <br/>

                  Already Registered!?<a href="http://localhost/sanjaydo/login"> Cick Here to login</a>
                <br/><br/>

               <input type="submit" class="submit" id="submit" name="submit" value="Submit"/>
                <input type="reset" class="reset" name="reset" value="Reset"/>

            </form>
            <br/><br/>         <br/><br/>
        </div>
    </div>






    <div id="footer">
        <div class="copyright"><a href="http://localhost/sanjaydo"><img id="life" src="icon/li.png" alt="Life"/></a><div class="year">&copy; 2020</div>
        </div>

    </div>
    <script src="js/ajax1.11.3.js"></script>
    <script type="text/javascript">
        var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {validateOn:["blur", "change"]});
        var sprypassword1 = new Spry.Widget.ValidationPassword("sprypassword1", {validateOn:["blur", "change"]});
        var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "email", {validateOn:["blur", "change"]});
        var spryselect1 = new Spry.Widget.ValidationSelect("spryselect1", {validateOn:["change"]});
        var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3", "integer", {validateOn:["blur", "change"], minChars:5, minValue:5});
        var spryselect2 = new Spry.Widget.ValidationSelect("spryselect2", {validateOn:["change"]});
        var spryselect3 = new Spry.Widget.ValidationSelect("spryselect3", {validateOn:["change", "blur"]});
        var spryselect4 = new Spry.Widget.ValidationSelect("spryselect4", {validateOn:["change", "blur"]});
        var spryradio1 = new Spry.Widget.ValidationRadio("spryradio1", {validateOn:["blur", "change"]});

        var sprycheckbox1 = new Spry.Widget.ValidationCheckbox("sprycheckbox1");
        var spryselect1 = new Spry.Widget.ValidationSelect("spryselect1");
    </script>
</body>
</html>