   function validateName(username){

var re = /[A-Za-z -']$/;

if(re.test(document.getElementById(username).value)){

document.getElementById(username).style.background ='linear-gradient(to right, #25507b, #651f28)';        

document.getElementById(username + 'Error').style.display = "none";
        return true;
      }else{

document.getElementById(username).style.background ='linear-gradient(to bottom right, #bf3d4e, #3778b9)';

document.getElementById(username + 'Error').style.display = "block";
        return false; 
      }
    }

       function validateName1(password){

var re = /[0-9-a-z-A-Z]/;

if(re.test(document.getElementById(password).value)){

document.getElementById(password).style.background ='linear-gradient(to right, #25507b, #651f28)';

document.getElementById(password+ 'Error').style.display = "none";
        return true;
      }else{

document.getElementById(password).style.background ='linear-gradient(to bottom right, #bf3d4e, #3778b9)';

document.getElementById(password + 'Error').style.display = "block";
        return false; 
      }
    }

    function validateEmail(email){ 
      var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      if(re.test(email)){
        document.getElementById('email').style.background ='linear-gradient(to right, #25507b, #651f28)';
        document.getElementById('emailError').style.display = "none";
        return true;
      }else{
        document.getElementById('email').style.background ='linear-gradient(to bottom right, #bf3d4e, #3778b9)';
        return false;
      }
    }

        function validateEmail1(Phone){ 
      var re =  /^[0-9]+$/;  
      if(re.test(Phone)){
        document.getElementById('Phone').style.background ='linear-gradient(to right, #25507b, #651f28)';
        document.getElementById('PhoneError').style.display = "none";
        return true;
      }else{
        document.getElementById('Phone').style.background ='linear-gradient(to bottom right, #bf3d4e, #3778b9)';
        return false;
      }
    }


        function validateSelect(x){
      if(document.getElementById(x).selectedIndex !== 0){
        document.getElementById(x).style.background ='linear-gradient(to right, #25507b, #651f28)';
        document.getElementById(x + 'Error').style.display = "none";
        return true;
        }else{
        document.getElementById(x).style.background ='linear-gradient(to bottom right, #bf3d4e, #3778b9)';
        return false; 
      }
    }

    function validateRadio(x){
      if(document.getElementById(x).checked){
        return true;
      }else{
        return false;
      }
    }

    function validateCheckbox(x){
      if(document.getElementById(x).checked){
        return true;
      }
      return false;
    }   

    function validateForm(){
    var error = 0;

    if(!validateName('username')){
        document.getElementById('usernameError').style.display = "block";
        error++;
      }


    if(!validateName1('password')){
        document.getElementById('passwordError').style.display = "block";
        error++;
      }

    if(!validateEmail(document.getElementById('email').value)){
        document.getElementById('emailError').style.display = "block";
        error++;
      }

    if(!validateEmail1(document.getElementById('Phone').value)){
        document.getElementById('PhoneError').style.display = "block";
        error++;
      }

    if(validateRadio('Male')){
    }else if(validateRadio('Female')){
    }else{
        document.getElementById('sexError').style.display = "block";
        error++;
      }

    if(!validateSelect('Country')){
        document.getElementById('CountryError').style.display = "block";
        error++;
      }

      if(!validateSelect('Day')){
        document.getElementById('DayError').style.display = "block";
        error++;
      }

      if(!validateSelect('Month')){
        document.getElementById('MonthError').style.display = "block";
        error++;
      }

       if(!validateSelect('Year')){
        document.getElementById('YearError').style.display = "block";
        error++;
      }

    if(error > 0){
        return false;
      }
    }