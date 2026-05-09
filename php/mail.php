<?php 
if ($_POST["usernames"]<>'') { 
    $ToEmail = 'demo@gmail.com'; 
    $EmailSubject = 'Message For Agency.'; 
    $mailheader = "From: ".$_POST["usernames"]."\r\n"; 
    $mailheader .= "Reply-To: ".$_POST["email"]."\r\n"; 
    $mailheader .= "Content-type: text/html; charset=iso-8859-1\r\n"; 
    $MESSAGE_BODY = "Name: ".$_POST["name"].". "." "; 
    $MESSAGE_BODY .= "Email: ".$_POST["usernames"]." "." "; 
    $MESSAGE_BODY .= "Phone: ".$_POST["Phone"]." "." ";
    $MESSAGE_BODY .= "Comment: ".nl2br($_POST["message"]).""; 
    mail($ToEmail, $EmailSubject, $MESSAGE_BODY, $mailheader) or die ("Failure"); 

?> 
Your message was sent
<?php 
} else { 
    echo "Something went wrong.";
}
?>