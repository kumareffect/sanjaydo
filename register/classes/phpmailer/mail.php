<?php
include('phpmailer.php');
class Mail extends PhpMailer


{
    // Set default variables for all new objects
    public $From     = 'iktou@bindapurzone.com';
    public $FromName = SITETITLE;
    public $SMTP = 25;


    public function subject($subject)
    {
        $this->Subject = $subject;
    }

    public function body($body)
    {
        $this->Body = $body;
    }

    public function send()
    {
        $this->AltBody = strip_tags(stripslashes($this->Body))."\n\n";
        $this->AltBody = str_replace("&nbsp;", "\n\n", $this->AltBody);
        return parent::send();
    }
}
?>